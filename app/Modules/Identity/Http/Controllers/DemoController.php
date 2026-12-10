<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Demo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/**
 * Demo switcher: chỉ đăng ký route và chỉ hoạt động khi Demo::enabled() (không bao giờ ở production).
 */
class DemoController extends Controller
{
    public function switch(Request $request, string $persona): RedirectResponse
    {
        abort_unless(Demo::enabled() && isset(Demo::PERSONAS[$persona]), 404);

        $user = Demo::user($persona);
        abort_unless($user, 404, 'Chưa có dữ liệu demo. Hãy chạy: php artisan db:seed');

        Auth::login($user);
        $request->session()->regenerate();
        care_access()->flush();

        $target = Demo::PERSONAS[$persona][2];

        return redirect()->route(Route::has($target) ? $target : 'app.dashboard')
            ->with('info', 'Bạn đang xem với vai trò demo: '.Demo::PERSONAS[$persona][1].'.');
    }
}
