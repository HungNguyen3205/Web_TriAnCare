<?php

namespace App\Modules\Care\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Services\CareAccess;
use App\Modules\Care\Services\CareProfileService;
use App\Modules\Health\Models\RecordRevision;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private CareAccess $access) {}

    public function create(): View
    {
        return view('app.profiles.form', ['profile' => new CareProfile, 'mode' => 'create']);
    }

    public function store(Request $request, CareProfileService $service): RedirectResponse
    {
        $data = $this->validated($request) + $request->validate([
            'for_self' => ['nullable', 'boolean'],
        ]);
        $user = $request->user();
        $forSelf = (bool) ($data['for_self'] ?? false);

        if ($forSelf && $user->ownedProfiles()->where('status', 'active')->exists()) {
            return back()->withErrors(['for_self' => 'Bạn đã có hồ sơ của chính mình.'])->withInput();
        }

        $profile = $service->create($user, $data, $forSelf);
        $profile->update($this->extra($data));
        $user->forceFill(['active_profile_id' => $profile->id])->save();

        return redirect()->route('app.dashboard')->with('success', 'Đã tạo hồ sơ '.$profile->displayName().'.');
    }

    public function switch(Request $request, CareProfile $profile): RedirectResponse
    {
        $this->access->authorize($request->user(), $profile);
        $request->user()->forceFill(['active_profile_id' => $profile->id])->save();

        return redirect()->route($request->user()->elder_mode ? 'app.today' : 'app.dashboard');
    }

    public function edit(Request $request, CareProfile $profile): View
    {
        $this->access->authorize($request->user(), $profile, 'profile.manage');

        return view('app.profiles.form', [
            'profile' => $profile,
            'mode' => 'edit',
            'via' => $this->access->via($request->user(), $profile),
            'revisions' => RecordRevision::where('subject_type', 'care_profiles')->where('subject_id', $profile->id)->latest('id')->limit(10)->with('actorUser:id,name')->get(),
        ]);
    }

    public function update(Request $request, CareProfile $profile): RedirectResponse
    {
        $this->access->authorize($request->user(), $profile, 'profile.manage');
        $data = $this->validated($request);

        $profile->fill([
            'full_name' => $data['full_name'],
            'preferred_name' => $data['preferred_name'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'gender' => $data['gender'] ?? null,
            'phone' => phone_e164($data['phone'] ?? null),
            'address' => $data['address'] ?? null,
            'avatar_tone' => $data['avatar_tone'] ?? $profile->avatar_tone,
        ] + $this->extra($data));

        $dirty = array_keys($profile->getDirty());
        if ($dirty) {
            $profile->save();
            // Lịch sử thay đổi: chỉ ghi TÊN trường đã đổi, không sao chép nội dung hồ sơ.
            RecordRevision::create([
                'subject_type' => 'care_profiles',
                'subject_id' => $profile->id,
                'care_profile_id' => $profile->id,
                'actor_user_id' => $request->user()->id,
                'action' => 'updated',
                'changes' => ['fields' => $dirty],
            ]);
            audit('care_profile.updated', $profile, ['fields' => $dirty]);
        }

        return back()->with('success', 'Đã lưu hồ sơ.');
    }

    /** Người tạo hồ sơ khai nhận tư cách đại diện (ghi nhận căn cứ + audit). */
    public function attest(Request $request, CareProfile $profile): RedirectResponse
    {
        $user = $request->user();
        abort_unless($this->access->via($user, $profile) === CareAccess::REPRESENTATIVE_PENDING, 403);

        $data = $request->validate([
            'basis' => ['required', Rule::in(['consented', 'legal_guardian'])],
            'confirm' => ['accepted'],
        ], ['confirm.accepted' => 'Bạn cần xác nhận nội dung khai nhận.']);

        $profile->update(['representation_status' => 'confirmed_representative', 'representation_confirmed_at' => now()]);
        $this->access->flush($user->id);
        audit('care_profile.representation_attested', $profile, ['basis' => $data['basis']]);

        return back()->with('success', 'Đã ghi nhận tư cách đại diện. Việc khai nhận này được lưu trong lịch sử hồ sơ.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:100'],
            'preferred_name' => ['nullable', 'string', 'max:60'],
            'date_of_birth' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
            'gender' => ['nullable', Rule::in(['female', 'male', 'other'])],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'height_cm' => ['nullable', 'numeric', 'between:50,250'],
            'weight_kg' => ['nullable', 'numeric', 'between:10,300'],
            'care_goals' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'avatar_tone' => ['nullable', Rule::in(['rose', 'plum', 'charcoal', 'amber'])],
        ], [], [
            'full_name' => 'họ tên', 'date_of_birth' => 'ngày sinh', 'phone' => 'số điện thoại',
            'height_cm' => 'chiều cao', 'weight_kg' => 'cân nặng',
        ]);

        if (! empty($data['phone']) && ! phone_e164($data['phone'])) {
            abort(back()->withErrors(['phone' => 'Số điện thoại chưa đúng định dạng.'])->withInput());
        }

        return $data;
    }

    private function extra(array $data): array
    {
        return [
            'height_cm' => $data['height_cm'] ?? null,
            'weight_kg' => $data['weight_kg'] ?? null,
            'care_goals' => $data['care_goals'] ?? null,
            'notes' => $data['notes'] ?? null,
        ];
    }
}
