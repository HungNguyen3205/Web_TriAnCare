<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cổng theo vai trò: ->middleware('area:doctor'). Kiểm ở server, không dựa vào việc ẩn menu.
 */
class RequireArea
{
    public static function allowed(?User $user, string $area): bool
    {
        if ($user === null) {
            return false;
        }

        return match ($area) {
            'doctor' => $user->hasOrgRole('doctor'),
            'dispatch' => $user->hasOrgRole('dispatcher'),
            'partner' => $user->hasOrgRole('partner'),
            'org' => $user->hasOrgRole('org_admin'),
            'admin' => $user->platform_role !== null || $user->hasOrgRole('org_admin'),
            'platform' => $user->isPlatformAdmin(),
            default => false,
        };
    }

    public function handle(Request $request, Closure $next, string $area): Response
    {
        if (! self::allowed($request->user(), $area)) {
            abort(403, 'Tài khoản của bạn không có quyền vào khu vực này.');
        }

        // Tài khoản quyền cao phải bật xác thực hai lớp ở production.
        $user = $request->user();
        if (in_array($area, ['admin', 'platform'], true)
            && app()->environment('production')
            && $user->mfa_confirmed_at === null
            && ! $request->routeIs('account.mfa.*')) {
            return redirect()->route('account.mfa.show')->with('warning', 'Hãy bật xác thực hai lớp trước khi vào khu vực quản trị.');
        }

        return $next($request);
    }
}
