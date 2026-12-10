<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Identity\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private OtpService $otp) {}

    // ---------- Đăng nhập bằng mật khẩu ----------

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'identifier' => ['required', 'string', 'max:190'],
            'password' => ['required', 'string'],
        ], [], ['identifier' => 'email hoặc số điện thoại', 'password' => 'mật khẩu']);

        $identifier = OtpService::normalizeIdentifier($data['identifier']);
        $key = 'login:'.sha1(($identifier ?? $data['identifier']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages(['identifier' => "Bạn đã thử quá nhiều lần. Vui lòng thử lại sau {$seconds} giây."]);
        }

        $user = $identifier ? $this->findUser($identifier) : null;

        if (! $user || ! $user->password || ! Hash::check($data['password'], $user->password) || $user->status === 'deleted') {
            RateLimiter::hit($key, 300);
            // Thông báo chung để không lộ tài khoản nào tồn tại.
            throw ValidationException::withMessages(['identifier' => 'Thông tin đăng nhập chưa đúng.']);
        }

        RateLimiter::clear($key);

        return $this->completeLogin($request, $user, $request->boolean('remember'));
    }

    // ---------- Đăng nhập / xác minh bằng OTP ----------

    public function sendLoginOtp(Request $request): RedirectResponse
    {
        $data = $request->validate(['identifier' => ['required', 'string', 'max:190']], [], ['identifier' => 'email hoặc số điện thoại']);
        $identifier = OtpService::normalizeIdentifier($data['identifier']);
        if (! $identifier) {
            throw ValidationException::withMessages(['identifier' => 'Email hoặc số điện thoại chưa đúng định dạng.']);
        }

        $demoCode = null;
        // Chỉ gửi khi tài khoản tồn tại, nhưng phản hồi giống nhau để chống dò tài khoản.
        if ($this->findUser($identifier)) {
            $demoCode = $this->otp->send($identifier, 'login', $request->ip());
        }

        $request->session()->put('otp_flow', ['identifier' => $identifier, 'purpose' => 'login']);

        return redirect()->route('otp.show')
            ->with('status', 'Nếu tài khoản tồn tại, mã xác thực đã được gửi.')
            ->with('demo_otp', $demoCode);
    }

    public function showOtp(Request $request): View|RedirectResponse
    {
        $flow = $request->session()->get('otp_flow');
        if (! $flow) {
            return redirect()->route('login');
        }

        return view('auth.otp', ['flow' => $flow]);
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $flow = $request->session()->get('otp_flow');
        abort_unless($flow, 419);

        $demoCode = null;
        if ($flow['purpose'] === 'register' || $this->findUser($flow['identifier'])) {
            $demoCode = $this->otp->send($flow['identifier'], $flow['purpose'], $request->ip());
        }

        return back()->with('status', 'Mã mới đã được gửi.')->with('demo_otp', $demoCode);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $flow = $request->session()->get('otp_flow');
        abort_unless($flow, 419);

        $data = $request->validate(['code' => ['required', 'digits:6']], [], ['code' => 'mã xác thực']);
        $this->otp->verify($flow['identifier'], $flow['purpose'], $data['code']);

        $verifiedColumn = OtpService::isEmail($flow['identifier']) ? 'email_verified_at' : 'phone_verified_at';

        if ($flow['purpose'] === 'register') {
            $pending = $request->session()->pull('pending_registration');
            abort_unless($pending && $pending['identifier'] === $flow['identifier'], 419);
            if ($this->findUser($flow['identifier'])) {
                throw ValidationException::withMessages(['code' => 'Email hoặc số điện thoại này đã có tài khoản. Vui lòng đăng nhập.']);
            }
            $user = new User([
                'name' => $pending['name'],
                OtpService::isEmail($flow['identifier']) ? 'email' : 'phone' => $flow['identifier'],
                'locale' => $request->session()->get('locale', 'vi'),
            ]);
            $user->password = $pending['password_hash']; // đã hash; cast "hashed" không hash lại chuỗi đã hash
            $user->{$verifiedColumn} = now();
            $user->save();
            $request->session()->forget('otp_flow');
            audit('auth.registered', $user);

            return $this->completeLogin($request, $user);
        }

        if ($flow['purpose'] === 'recover') {
            $request->session()->put('otp_flow.verified', true);

            return redirect()->route('password.new');
        }

        $user = $this->findUser($flow['identifier']);
        abort_unless($user && $user->status !== 'deleted', 419);
        if ($user->{$verifiedColumn} === null) {
            $user->forceFill([$verifiedColumn => now()])->save();
        }
        $request->session()->forget('otp_flow');

        return $this->completeLogin($request, $user);
    }

    // ---------- Đăng ký ----------

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'identifier' => ['required', 'string', 'max:190'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'terms' => ['accepted'],
        ], ['terms.accepted' => 'Bạn cần đồng ý với điều khoản và chính sách quyền riêng tư.'], [
            'name' => 'họ tên', 'identifier' => 'email hoặc số điện thoại', 'password' => 'mật khẩu',
        ]);

        $identifier = OtpService::normalizeIdentifier($data['identifier']);
        if (! $identifier) {
            throw ValidationException::withMessages(['identifier' => 'Email hoặc số điện thoại chưa đúng định dạng.']);
        }

        $request->session()->put('pending_registration', [
            'name' => $data['name'],
            'identifier' => $identifier,
            'password_hash' => Hash::make($data['password']),
        ]);
        $request->session()->put('otp_flow', ['identifier' => $identifier, 'purpose' => 'register']);

        $demoCode = $this->otp->send($identifier, 'register', $request->ip());

        return redirect()->route('otp.show')->with('status', 'Mã xác thực đã được gửi.')->with('demo_otp', $demoCode);
    }

    // ---------- Khôi phục tài khoản ----------

    public function showRecover(): View
    {
        return view('auth.recover');
    }

    public function recover(Request $request): RedirectResponse
    {
        $data = $request->validate(['identifier' => ['required', 'string', 'max:190']], [], ['identifier' => 'email hoặc số điện thoại']);
        $identifier = OtpService::normalizeIdentifier($data['identifier']);
        if (! $identifier) {
            throw ValidationException::withMessages(['identifier' => 'Email hoặc số điện thoại chưa đúng định dạng.']);
        }

        $demoCode = null;
        if ($this->findUser($identifier)) {
            $demoCode = $this->otp->send($identifier, 'recover', $request->ip());
        }
        $request->session()->put('otp_flow', ['identifier' => $identifier, 'purpose' => 'recover']);

        return redirect()->route('otp.show')
            ->with('status', 'Nếu tài khoản tồn tại, mã xác thực đã được gửi.')
            ->with('demo_otp', $demoCode);
    }

    public function showNewPassword(Request $request): View|RedirectResponse
    {
        if (! $request->session()->get('otp_flow.verified')) {
            return redirect()->route('password.recover');
        }

        return view('auth.new-password');
    }

    public function storeNewPassword(Request $request): RedirectResponse
    {
        $flow = $request->session()->get('otp_flow');
        abort_unless($flow && ($flow['verified'] ?? false) && $flow['purpose'] === 'recover', 419);

        $data = $request->validate(['password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()]], [], ['password' => 'mật khẩu']);

        $user = $this->findUser($flow['identifier']);
        abort_unless($user, 419);

        $user->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();
        // Đăng xuất mọi phiên khác sau khi đổi mật khẩu.
        \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $user->id)->delete();
        $request->session()->forget('otp_flow');
        audit('auth.password_reset', $user);

        return redirect()->route('login')->with('status', 'Mật khẩu đã được đặt lại. Vui lòng đăng nhập.');
    }

    // ---------- Đăng xuất ----------

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Trang đích yêu cầu trình duyệt xóa bộ nhớ đệm phía client của phiên vừa rồi.
        return redirect()->route('login')->with('status', 'Bạn đã đăng xuất.')->with('clear_client_state', true);
    }

    public function setLocale(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, ['vi', 'en'], true), 404);
        $request->session()->put('locale', $locale);
        $request->user()?->forceFill(['locale' => $locale])->save();

        return back();
    }

    // ---------- Xác thực hai lớp khi đăng nhập ----------

    public function showMfaChallenge(Request $request): View|RedirectResponse
    {
        return $request->session()->has('mfa_pending') ? view('auth.mfa') : redirect()->route('login');
    }

    public function verifyMfaChallenge(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('mfa_pending');
        abort_unless($pending && time() - $pending['at'] < 600, 419);
        $data = $request->validate(['code' => ['required', 'digits:6']], [], ['code' => 'mã xác thực']);

        $user = User::find($pending['user_id']);
        abort_unless($user && $user->mfa_secret, 419);
        if (! \App\Modules\Identity\Services\Totp::verify($user->mfa_secret, $data['code'])) {
            throw ValidationException::withMessages(['code' => 'Mã chưa đúng.']);
        }
        $request->session()->forget('mfa_pending');
        $request->session()->put('mfa_passed', true);

        return $this->completeLogin($request, $user, (bool) $pending['remember']);
    }

    // ---------- Helpers ----------

    private function findUser(string $identifier): ?User
    {
        return User::where(OtpService::isEmail($identifier) ? 'email' : 'phone', $identifier)
            ->where('status', '!=', 'deleted')
            ->first();
    }

    private function completeLogin(Request $request, User $user, bool $remember = false): RedirectResponse
    {
        if ($user->status === 'suspended') {
            throw ValidationException::withMessages(['identifier' => 'Tài khoản đang bị tạm khóa. Vui lòng liên hệ hỗ trợ.']);
        }

        // Tài khoản đã bật xác thực hai lớp phải qua bước nhập mã trước khi có phiên đăng nhập.
        if ($user->mfa_confirmed_at !== null && ! $request->session()->pull('mfa_passed')) {
            $request->session()->put('mfa_pending', ['user_id' => $user->id, 'remember' => $remember, 'at' => time()]);

            return redirect()->route('mfa.challenge');
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->saveQuietly();
        audit('auth.login', $user);

        return redirect()->intended(route('app.dashboard'));
    }
}
