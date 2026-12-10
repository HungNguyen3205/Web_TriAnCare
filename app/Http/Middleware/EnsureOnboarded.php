<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboarded
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->status !== 'active' && $user->status !== 'deletion_pending') {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login')->withErrors(['identifier' => 'Tài khoản đang bị tạm khóa. Vui lòng liên hệ hỗ trợ.']);
        }

        if ($user && $user->onboarded_at === null && ! $request->routeIs('onboarding.*', 'logout')) {
            return redirect()->route('onboarding.show');
        }

        return $next($request);
    }
}
