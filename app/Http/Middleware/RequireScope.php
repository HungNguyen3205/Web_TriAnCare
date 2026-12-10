<?php

namespace App\Http\Middleware;

use App\Modules\Care\Services\CareAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dùng: ->middleware('scope:metrics.view'). Yêu cầu có hồ sơ đang hoạt động và scope tương ứng.
 * Không truyền scope => chỉ cần có quyền truy cập hồ sơ.
 */
class RequireScope
{
    public function __construct(private CareAccess $access) {}

    public function handle(Request $request, Closure $next, ?string $scope = null): Response
    {
        $profile = $request->attributes->get('care_profile');

        if ($profile === null) {
            if ($request->expectsJson()) {
                abort(409, 'Chưa có hồ sơ chăm sóc nào đang hoạt động.');
            }

            return redirect()->route('app.profiles.create')->with('info', 'Hãy tạo hồ sơ chăm sóc đầu tiên để bắt đầu.');
        }

        if ($scope !== null && ! $this->access->can($request->user(), $profile, $scope)) {
            if ($request->expectsJson()) {
                abort(403, 'Bạn không có quyền thực hiện thao tác này với hồ sơ đang chọn.');
            }

            return response()->view('errors.permission-denied', [
                'scope' => $scope,
                'scopeLabel' => config('danava.scopes')[$scope]['label'] ?? null,
                'profile' => $profile,
            ], 403);
        }

        return $next($request);
    }
}
