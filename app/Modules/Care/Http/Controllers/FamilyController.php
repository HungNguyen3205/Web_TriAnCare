<?php

namespace App\Modules\Care\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Models\ConsentGrant;
use App\Modules\Care\Models\EmergencyContact;
use App\Modules\Care\Models\FamilyGroup;
use App\Modules\Care\Models\FamilyInvitation;
use App\Modules\Care\Models\FamilyMembership;
use App\Modules\Care\Services\CareAccess;
use App\Modules\Care\Services\CareProfileService;
use App\Modules\Care\Services\ConsentService;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FamilyController extends Controller
{
    public function __construct(private CareAccess $access, private ConsentService $consent) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = current_profile();

        $groups = FamilyGroup::whereIn('id', FamilyMembership::where('user_id', $user->id)->where('status', 'active')->pluck('family_group_id'))
            ->get();
        $memberships = FamilyMembership::whereIn('family_group_id', $groups->pluck('id'))->where('status', 'active')
            ->with('user:id,name,email,phone')->orderBy('id')->get()->groupBy('family_group_id');

        $canManage = $profile && $this->access->canManageConsent($user, $profile);
        $grants = collect();
        $invitations = collect();
        if ($profile) {
            // "Ai đang có quyền" — chủ/đại diện thấy đầy đủ; người khác chỉ thấy tên và quan hệ (tránh chia sẻ vô hình).
            $grants = ConsentGrant::where('care_profile_id', $profile->id)->where('status', 'active')
                ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->with(['granteeUser:id,name', 'granteeOrganization:id,name'])
                ->orderByRaw('is_primary_recipient desc, COALESCE(alert_priority, 999), id')->get();
            $scopeMap = DB::table('consent_grant_scopes')->whereIn('consent_grant_id', $grants->pluck('id'))->get()->groupBy('consent_grant_id');
            $grants->each(fn ($g) => $g->setAttribute('scope_list', ($scopeMap[$g->id] ?? collect())->pluck('scope')->all()));

            if ($canManage) {
                FamilyInvitation::where('care_profile_id', $profile->id)->where('status', 'pending')->where('expires_at', '<', now())->update(['status' => 'expired']);
                $invitations = FamilyInvitation::where('care_profile_id', $profile->id)->whereIn('status', ['pending'])->latest('id')->get();
            }
        }

        return view('app.family.index', [
            'profile' => $profile,
            'groups' => $groups,
            'memberships' => $memberships,
            'grants' => $grants,
            'invitations' => $invitations,
            'canManage' => $canManage,
            'myScopes' => $profile ? $this->access->scopes($user, $profile) : [],
            'myVia' => $profile ? $this->access->via($user, $profile) : null,
            'myGrant' => $profile ? $grants->firstWhere('grantee_user_id', $user->id) : null,
            'owner' => $profile?->owner_user_id ? User::find($profile->owner_user_id, ['id', 'name']) : null,
            'creator' => $profile?->created_by_user_id ? User::find($profile->created_by_user_id, ['id', 'name']) : null,
            'newInvite' => $request->session()->get('new_invite'),
        ]);
    }

    public function invite(Request $request, CareProfileService $profiles): RedirectResponse
    {
        $user = $request->user();
        $profile = current_profile();
        abort_unless($profile && $this->access->canManageConsent($user, $profile), 403);

        $data = $request->validate([
            'kind' => ['required', Rule::in(['share', 'owner_claim'])],
            'relationship' => ['nullable', 'string', 'max:60'],
            'channel' => ['required', Rule::in(['link', 'qr', 'phone', 'email'])],
            'target' => ['nullable', 'string', 'max:190'],
            'scopes' => ['nullable', 'array'],
            'scopes.*' => ['string', Rule::in(CareAccess::allScopes())],
        ], [], ['relationship' => 'mối quan hệ', 'scopes' => 'quyền chia sẻ']);

        $groupId = DB::table('family_group_profiles')->where('care_profile_id', $profile->id)->value('family_group_id')
            ?? $profiles->familyGroupFor($user)->id;
        DB::table('family_group_profiles')->insertOrIgnore(['family_group_id' => $groupId, 'care_profile_id' => $profile->id]);

        [$invitation, $token] = $this->consent->invite($user, $profile, (int) $groupId, $data);

        $url = route('invitations.show', $token);
        $writer = new Writer(new ImageRenderer(new RendererStyle(220, 1), new SvgImageBackEnd));

        return redirect()->route('app.family.index')->with('new_invite', [
            'url' => $url,
            'qr' => $writer->writeString($url),
            'expires_at' => $invitation->expires_at->toIso8601String(),
            'channel' => $invitation->channel,
            'kind' => $data['kind'],
        ])->with('success', 'Đã tạo lời mời. Hãy gửi đường dẫn hoặc mã QR cho người được mời — mã chỉ hiển thị một lần.');
    }

    public function revokeInvitation(Request $request, FamilyInvitation $invitation): RedirectResponse
    {
        $profile = CareProfile::findOrFail($invitation->care_profile_id);
        abort_unless($this->access->canManageConsent($request->user(), $profile), 403);
        $invitation->update(['status' => 'revoked', 'responded_at' => now()]);
        audit('family.invitation_revoked', $invitation, [], $profile->id);

        return back()->with('success', 'Đã thu hồi lời mời.');
    }

    // ----- Trang nhận lời mời (cần đăng nhập) -----

    public function showInvitation(Request $request, string $token): View
    {
        $invitation = $this->consent->findInvitation($token);
        $valid = $invitation && $invitation->status === 'pending' && $invitation->expires_at->isFuture();

        return view('app.family.invitation', [
            'token' => $token,
            'invitation' => $valid ? $invitation : null,
            'profile' => $valid ? CareProfile::find($invitation->care_profile_id) : null,
            'inviter' => $valid ? User::find($invitation->invited_by_user_id, ['id', 'name']) : null,
            'ownerClaim' => $valid && $invitation->scopes === [ConsentService::OWNER_CLAIM],
        ]);
    }

    public function respondInvitation(Request $request, string $token): RedirectResponse
    {
        $data = $request->validate(['decision' => ['required', Rule::in(['accept', 'decline'])]]);

        if ($data['decision'] === 'decline') {
            $invitation = $this->consent->findInvitation($token);
            if ($invitation && $invitation->status === 'pending') {
                $invitation->update(['status' => 'declined', 'responded_at' => now()]);
            }

            return redirect()->route('app.dashboard')->with('info', 'Bạn đã từ chối lời mời.');
        }

        $invitation = $this->consent->accept($request->user(), $token);
        $profile = CareProfile::find($invitation->care_profile_id);
        $request->user()->forceFill(['active_profile_id' => $profile->id])->save();

        return redirect()->route('app.family.index')->with('success', 'Bạn đã tham gia chăm sóc '.$profile->displayName().'.');
    }

    // ----- Chi tiết người theo dõi / scope / consent -----

    public function showGrant(Request $request, ConsentGrant $grant): View
    {
        $user = $request->user();
        $profile = $grant->careProfile;
        $canManage = $this->access->canManageConsent($user, $profile);
        abort_unless($canManage || $grant->grantee_user_id === $user->id, 403);

        return view('app.family.grant', [
            'grant' => $grant->load(['granteeUser:id,name,email,phone', 'granteeOrganization:id,name', 'grantedByUser:id,name']),
            'profile' => $profile,
            'scopes' => $this->consent->scopesOf($grant),
            'canManage' => $canManage,
            'grantable' => collect(CareAccess::allScopes())->mapWithKeys(fn ($s) => [$s => $this->access->canGrantScope($user, $profile, $s)])->all(),
            'events' => DB::table('consent_events as e')->leftJoin('users as u', 'u.id', '=', 'e.actor_user_id')
                ->where('e.consent_grant_id', $grant->id)->orderByDesc('e.id')->limit(20)->get(['e.action', 'e.details', 'e.created_at', 'u.name as actor']),
        ]);
    }

    public function updateGrant(Request $request, ConsentGrant $grant): RedirectResponse
    {
        $data = $request->validate([
            'scopes' => ['required', 'array', 'min:1'],
            'scopes.*' => ['string', Rule::in(CareAccess::allScopes())],
            'relationship' => ['nullable', 'string', 'max:60'],
            'expires_at' => ['nullable', 'date', 'after:today'],
            'is_primary_recipient' => ['nullable', 'boolean'],
            'alert_priority' => ['nullable', 'integer', 'between:1,20'],
        ], [], ['scopes' => 'quyền chia sẻ', 'expires_at' => 'ngày hết hạn']);

        $this->consent->update($request->user(), $grant, $data['scopes'], $data);

        return back()->with('success', 'Đã cập nhật quyền. Thay đổi có hiệu lực ngay ở lần truy cập kế tiếp của người này.');
    }

    public function revokeGrant(Request $request, ConsentGrant $grant): RedirectResponse
    {
        $self = $grant->grantee_user_id === $request->user()->id;
        $this->consent->revoke($request->user(), $grant);

        return redirect()->route($self ? 'app.dashboard' : 'app.family.index')
            ->with('success', $self ? 'Bạn đã ngừng theo dõi hồ sơ này.' : 'Đã thu hồi quyền. Người này không còn xem được hồ sơ từ lần truy cập kế tiếp.');
    }

    // ----- Thành viên nhóm -----

    public function updateMember(Request $request, FamilyMembership $membership): RedirectResponse
    {
        $group = FamilyGroup::findOrFail($membership->family_group_id);
        abort_unless($group->owner_user_id === $request->user()->id, 403);
        $data = $request->validate(['action' => ['required', Rule::in(['make_admin', 'make_member', 'remove', 'transfer_owner'])]]);
        abort_if($membership->user_id === $group->owner_user_id, 422, 'Không thể thay đổi vai trò của chủ nhóm tại đây.');

        match ($data['action']) {
            'make_admin' => $membership->update(['role' => 'admin']),
            'make_member' => $membership->update(['role' => 'member']),
            'remove' => $membership->update(['status' => 'removed', 'left_at' => now()]),
            'transfer_owner' => DB::transaction(function () use ($group, $membership) {
                FamilyMembership::where('family_group_id', $group->id)->where('user_id', $group->owner_user_id)->update(['role' => 'admin']);
                $membership->update(['role' => 'owner']);
                $group->update(['owner_user_id' => $membership->user_id]);
            }),
        };
        audit('family.member_'.$data['action'], $membership);

        // Rời/bị gỡ khỏi nhóm KHÔNG tự xóa consent: quyền hồ sơ do chủ hồ sơ quyết định riêng, hiển thị nhắc.
        return back()->with('success', 'Đã cập nhật thành viên.'.($data['action'] === 'remove' ? ' Lưu ý: quyền xem hồ sơ (nếu có) cần thu hồi riêng ở danh sách bên dưới.' : ''));
    }

    public function leave(Request $request, FamilyGroup $group): RedirectResponse
    {
        $user = $request->user();
        abort_if($group->owner_user_id === $user->id, 422, 'Chủ nhóm cần chuyển vai trò cho người khác trước khi rời nhóm.');
        FamilyMembership::where('family_group_id', $group->id)->where('user_id', $user->id)->update(['status' => 'left', 'left_at' => now()]);

        // Rời nhóm: tự thu hồi các quyền hồ sơ thuộc nhóm của chính mình.
        $profileIds = DB::table('family_group_profiles')->where('family_group_id', $group->id)->pluck('care_profile_id');
        ConsentGrant::whereIn('care_profile_id', $profileIds)->where('grantee_user_id', $user->id)->where('status', 'active')->get()
            ->each(fn ($grant) => $this->consent->revoke($user, $grant));

        return redirect()->route('app.dashboard')->with('success', 'Bạn đã rời nhóm gia đình.');
    }

    // ----- Liên hệ khẩn cấp & thứ tự nhận cảnh báo -----

    public function contacts(Request $request): View|RedirectResponse
    {
        $profile = current_profile();
        if (! $profile) {
            return redirect()->route('app.profiles.create');
        }

        return view('app.family.contacts', [
            'profile' => $profile,
            'contacts' => EmergencyContact::where('care_profile_id', $profile->id)->orderBy('priority')->orderBy('id')->get(),
            'recipients' => $this->access->granteesWithScope($profile->id, 'alerts.receive')
                ->map(fn ($r) => (object) ((array) $r + ['name' => User::whereKey($r->user_id)->value('name')])),
            'canEdit' => $this->access->can($request->user(), $profile, 'profile.manage'),
        ]);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $profile = current_profile();
        abort_unless($profile, 404);
        $this->access->authorize($request->user(), $profile, 'profile.manage');
        $data = $this->contactData($request);

        EmergencyContact::create($data + [
            'care_profile_id' => $profile->id,
            'priority' => (int) EmergencyContact::where('care_profile_id', $profile->id)->max('priority') + 1,
        ]);
        audit('emergency_contact.created', $profile);

        return back()->with('success', 'Đã thêm liên hệ khẩn cấp.');
    }

    public function updateContact(Request $request, EmergencyContact $contact): RedirectResponse
    {
        $this->access->authorize($request->user(), $contact->care_profile_id, 'profile.manage');

        if ($request->has('move')) {
            $direction = $request->validate(['move' => [Rule::in(['up', 'down'])]])['move'];
            $ordered = EmergencyContact::where('care_profile_id', $contact->care_profile_id)->orderBy('priority')->orderBy('id')->get()->values();
            $index = $ordered->search(fn ($c) => $c->id === $contact->id);
            $swap = $direction === 'up' ? $index - 1 : $index + 1;
            if (isset($ordered[$swap])) {
                $items = $ordered->all();
                [$items[$index], $items[$swap]] = [$items[$swap], $items[$index]];
                foreach ($items as $position => $item) {
                    $item->update(['priority' => $position + 1]);
                }
            }

            return back()->with('success', 'Đã đổi thứ tự liên hệ.');
        }

        $contact->update($this->contactData($request));
        audit('emergency_contact.updated', $contact);

        return back()->with('success', 'Đã lưu liên hệ.');
    }

    public function destroyContact(Request $request, EmergencyContact $contact): RedirectResponse
    {
        $this->access->authorize($request->user(), $contact->care_profile_id, 'profile.manage');
        $contact->delete();
        audit('emergency_contact.deleted', null, [], $contact->care_profile_id);

        return back()->with('success', 'Đã xóa liên hệ.');
    }

    private function contactData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'relationship' => ['nullable', 'string', 'max:60'],
            'availability_note' => ['nullable', 'string', 'max:255'],
        ], [], ['name' => 'tên', 'phone' => 'số điện thoại']);

        $phone = phone_e164($data['phone']);
        if (! $phone) {
            abort(back()->withErrors(['phone' => 'Số điện thoại chưa đúng định dạng.'])->withInput());
        }

        return ['phone' => $phone] + $data;
    }
}
