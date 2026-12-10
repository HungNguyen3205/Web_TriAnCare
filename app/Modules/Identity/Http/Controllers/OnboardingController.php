<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Care\Services\CareProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->onboarded_at) {
            return redirect()->route('app.dashboard');
        }

        return view('onboarding.show', ['user' => $request->user()]);
    }

    public function store(Request $request, CareProfileService $profiles): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'locale' => ['required', Rule::in(['vi', 'en'])],
            'purpose' => ['required', Rule::in(['self', 'caregiver', 'doctor'])],
            'font_scale' => ['required', Rule::in(['normal', 'large', 'xlarge'])],
            'full_name' => ['nullable', 'required_unless:purpose,doctor', 'string', 'min:2', 'max:100'],
            'preferred_name' => ['nullable', 'string', 'max:60'],
            'date_of_birth' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
            'emergency_name' => ['nullable', 'string', 'max:100'],
            'emergency_phone' => ['nullable', 'string', 'max:20'],
            'emergency_relationship' => ['nullable', 'string', 'max:60'],
        ], [], [
            'full_name' => 'họ tên người được chăm sóc', 'date_of_birth' => 'ngày sinh',
            'emergency_phone' => 'số điện thoại liên hệ', 'emergency_name' => 'tên người liên hệ',
        ]);

        if (! empty($data['emergency_phone']) && ! phone_e164($data['emergency_phone'])) {
            return back()->withErrors(['emergency_phone' => 'Số điện thoại liên hệ chưa đúng định dạng.'])->withInput();
        }

        $user->forceFill([
            'locale' => $data['locale'],
            'purpose' => $data['purpose'],
            'font_scale' => $data['font_scale'],
            // Người tự chăm sóc và chọn chữ lớn được gợi ý giao diện đơn giản; đổi lại được trong Cài đặt.
            'elder_mode' => $data['purpose'] === 'self' && $data['font_scale'] !== 'normal',
            'onboarded_at' => now(),
        ])->save();

        if ($data['purpose'] !== 'doctor') {
            $profiles->create($user, $data, forSelf: $data['purpose'] === 'self');
        }

        audit('onboarding.completed', $user, ['purpose' => $data['purpose']]);

        if ($data['purpose'] === 'doctor') {
            return redirect()->route('app.dashboard')->with('info', 'Tài khoản đã sẵn sàng. Để hành nghề trên DANAVA Care, hồ sơ chuyên môn của bạn cần được xác minh — xem mục Cá nhân › Đăng ký bác sĩ.');
        }

        return redirect()->route($user->elder_mode ? 'app.today' : 'app.dashboard')
            ->with('success', 'Chào mừng bạn đến với '.brand('product_name').'. Bạn có thể mời người thân và kết nối thiết bị bất cứ lúc nào.');
    }
}
