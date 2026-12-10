<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Identity\Services\Totp;
use App\Modules\Platform\Models\DeletionRequest;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $sessions = config('session.driver') === 'database'
            ? DB::table('sessions')->where('user_id', $user->id)->orderByDesc('last_activity')->limit(20)->get()
                ->map(fn ($s) => (object) [
                    'id' => $s->id,
                    'current' => $s->id === $request->session()->getId(),
                    'ip' => $s->ip_address,
                    'agent' => $this->describeAgent((string) $s->user_agent),
                    'last_activity' => \Illuminate\Support\Carbon::createFromTimestamp($s->last_activity),
                ])
            : collect();

        return view('app.settings.index', [
            'user' => $user,
            'sessions' => $sessions,
            'deletion' => DeletionRequest::where('user_id', $user->id)->whereIn('status', ['requested', 'cooling_off'])->latest('id')->first(),
        ]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'min:2', 'max:100']], [], ['name' => 'họ tên']);
        $request->user()->update($data);

        return back()->with('success', 'Đã lưu thông tin tài khoản.');
    }

    public function updatePreferences(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'font_scale' => ['required', Rule::in(['normal', 'large', 'xlarge'])],
            'elder_mode' => ['nullable', 'boolean'],
            'reduce_motion' => ['nullable', 'boolean'],
            'locale' => ['required', Rule::in(['vi', 'en'])],
            'timezone' => ['required', 'timezone:all'],
        ]);
        $request->user()->update([
            'font_scale' => $data['font_scale'],
            'elder_mode' => (bool) ($data['elder_mode'] ?? false),
            'reduce_motion' => (bool) ($data['reduce_motion'] ?? false),
            'locale' => $data['locale'],
            'timezone' => $data['timezone'],
        ]);

        return back()->with('success', 'Đã lưu thiết lập hiển thị.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'current_password' => [$user->password ? 'required' : 'nullable', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [], ['current_password' => 'mật khẩu hiện tại', 'password' => 'mật khẩu mới']);

        if ($user->password && ! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages(['current_password' => 'Mật khẩu hiện tại chưa đúng.']);
        }
        $user->forceFill(['password' => $data['password']])->save();
        $this->revokeOtherSessions($request);
        audit('auth.password_changed', $user);

        return back()->with('success', 'Đã đổi mật khẩu và đăng xuất các thiết bị khác.');
    }

    public function revokeSession(Request $request, string $session): RedirectResponse
    {
        abort_if($session === $request->session()->getId(), 422, 'Hãy dùng Đăng xuất cho phiên hiện tại.');
        DB::table('sessions')->where('id', $session)->where('user_id', $request->user()->id)->delete();

        return back()->with('success', 'Đã đăng xuất thiết bị đó.');
    }

    public function revokeAllSessions(Request $request): RedirectResponse
    {
        $this->revokeOtherSessions($request);

        return back()->with('success', 'Đã đăng xuất tất cả thiết bị khác.');
    }

    // ----- Xác thực hai lớp -----

    public function showMfa(Request $request): View
    {
        $user = $request->user();
        $secret = null;
        $qr = null;
        if ($user->mfa_confirmed_at === null) {
            $secret = $request->session()->get('mfa_setup_secret') ?? Totp::generateSecret();
            $request->session()->put('mfa_setup_secret', $secret);
            $uri = Totp::uri($secret, $user->email ?? $user->phone ?? 'user-'.$user->id, brand('product_name'));
            $qr = (new Writer(new ImageRenderer(new RendererStyle(200, 1), new SvgImageBackEnd)))->writeString($uri);
        }

        return view('app.settings.mfa', ['user' => $user, 'secret' => $secret, 'qr' => $qr]);
    }

    public function enableMfa(Request $request): RedirectResponse
    {
        $secret = $request->session()->get('mfa_setup_secret');
        abort_unless($secret, 419);
        $data = $request->validate(['code' => ['required', 'digits:6']], [], ['code' => 'mã xác thực']);
        if (! Totp::verify($secret, $data['code'])) {
            throw ValidationException::withMessages(['code' => 'Mã chưa đúng. Kiểm tra đồng hồ trên điện thoại và thử lại.']);
        }
        $request->user()->forceFill(['mfa_secret' => $secret, 'mfa_confirmed_at' => now()])->save();
        $request->session()->forget('mfa_setup_secret');
        audit('auth.mfa_enabled', $request->user());

        return redirect()->route('app.settings.index')->with('success', 'Đã bật xác thực hai lớp.');
    }

    public function disableMfa(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate(['code' => ['required', 'digits:6']]);
        if (! $user->mfa_secret || ! Totp::verify($user->mfa_secret, $data['code'])) {
            throw ValidationException::withMessages(['code' => 'Mã chưa đúng.']);
        }
        $user->forceFill(['mfa_secret' => null, 'mfa_confirmed_at' => null])->save();
        audit('auth.mfa_disabled', $user);

        return back()->with('success', 'Đã tắt xác thực hai lớp.');
    }

    // ----- Xóa tài khoản -----

    public function requestDeletion(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
            'confirm' => ['accepted'],
        ], ['confirm.accepted' => 'Bạn cần xác nhận đã hiểu phạm vi xóa.']);

        DeletionRequest::firstOrCreate(
            ['user_id' => $user->id, 'status' => 'cooling_off'],
            ['scope' => 'account', 'reason' => $data['reason'] ?? null, 'scheduled_for' => now()->addDays(7)],
        );
        $user->forceFill(['status' => 'deletion_pending'])->save();
        audit('privacy.deletion_requested', $user);

        return back()->with('warning', 'Đã ghi nhận yêu cầu xóa tài khoản. Tài khoản sẽ được xử lý sau 7 ngày; bạn có thể hủy yêu cầu trong thời gian này.');
    }

    public function cancelDeletion(Request $request): RedirectResponse
    {
        $user = $request->user();
        DeletionRequest::where('user_id', $user->id)->whereIn('status', ['requested', 'cooling_off'])->update(['status' => 'cancelled']);
        $user->forceFill(['status' => 'active'])->save();
        audit('privacy.deletion_cancelled', $user);

        return back()->with('success', 'Đã hủy yêu cầu xóa tài khoản.');
    }

    private function revokeOtherSessions(Request $request): void
    {
        DB::table('sessions')->where('user_id', $request->user()->id)->where('id', '!=', $request->session()->getId())->delete();
        Auth::user()?->forceFill(['remember_token' => \Illuminate\Support\Str::random(60)])->save();
    }

    private function describeAgent(string $agent): string
    {
        $device = match (true) {
            str_contains($agent, 'iPhone') => 'iPhone',
            str_contains($agent, 'iPad') => 'iPad',
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Macintosh') => 'Mac',
            str_contains($agent, 'Linux') => 'Linux',
            default => 'Thiết bị khác',
        };
        $browser = match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'Chrome/') => 'Chrome',
            str_contains($agent, 'Firefox/') => 'Firefox',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'Trình duyệt',
        };

        return "{$browser} trên {$device}";
    }
}
