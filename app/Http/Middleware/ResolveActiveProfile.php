<?php

namespace App\Http\Middleware;

use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Services\CareAccess;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Xác định "đang xem hồ sơ của ai" cho mỗi request và kiểm lại quyền ở server.
 * Nếu quyền với hồ sơ đang chọn đã bị thu hồi, tự chuyển về hồ sơ còn quyền (hoặc không có hồ sơ).
 */
class ResolveActiveProfile
{
    public function __construct(private CareAccess $access) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $profile = null;

        if ($user) {
            $ids = $this->access->profileIds($user);
            $activeId = (int) $user->active_profile_id;

            if ($activeId && in_array($activeId, $ids, true)) {
                $profile = CareProfile::find($activeId);
            } elseif ($ids) {
                $lostAccess = $activeId !== 0;
                $profile = CareProfile::find($ids[0]);
                $user->forceFill(['active_profile_id' => $profile?->id])->saveQuietly();
                if ($lostAccess) {
                    $request->session()->flash('warning', 'Quyền truy cập hồ sơ trước đó không còn hiệu lực. Bạn đang xem hồ sơ khác.');
                }
            } elseif ($activeId) {
                $user->forceFill(['active_profile_id' => null])->saveQuietly();
                $request->session()->flash('warning', 'Quyền truy cập hồ sơ trước đó không còn hiệu lực.');
            }
        }

        $request->attributes->set('care_profile', $profile);
        View::share('activeProfile', $profile);

        return $next($request);
    }
}
