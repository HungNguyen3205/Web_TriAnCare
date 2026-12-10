<?php

namespace Tests\Feature\Care;

use App\Modules\Care\Models\ConsentGrant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsCoreDemo;
use Tests\TestCase;

class CareAccessTest extends TestCase
{
    use RefreshDatabase, SeedsCoreDemo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedCore();
    }

    public function test_owner_has_every_scope_and_family_only_granted_scopes(): void
    {
        $hoa = $this->demoProfile('hoa');

        $this->assertTrue(care_access()->can($this->demoUser('elder'), $hoa, 'data.export'));
        $this->assertTrue(care_access()->can($this->demoUser('elder'), $hoa, 'location.view'));

        $sister = $this->demoUser('sister');
        $this->assertTrue(care_access()->can($sister, $hoa, 'metrics.view'));
        $this->assertFalse(care_access()->can($sister, $hoa, 'records.view'), 'Vào nhóm gia đình không mặc nhiên xem bệnh án');
        $this->assertFalse(care_access()->can($sister, $hoa, 'location.view'), 'Vị trí là quyền riêng');

        $neighbor = $this->demoUser('neighbor');
        $this->assertSame(['alerts.receive'], care_access()->scopes($neighbor, $hoa));
    }

    public function test_pending_representative_cannot_export_or_grant_sensitive_scopes(): void
    {
        $thanh = $this->demoUser('caregiver');
        $binh = $this->demoProfile('binh');

        $this->assertTrue(care_access()->can($thanh, $binh, 'metrics.view'));
        $this->assertFalse(care_access()->can($thanh, $binh, 'data.export'));
        $this->assertFalse(care_access()->canGrantScope($thanh, $binh, 'records.view'));
        $this->assertTrue(care_access()->canGrantScope($thanh, $binh, 'metrics.view'));
    }

    public function test_doctor_needs_both_consent_and_active_assignment(): void
    {
        $doctor = $this->demoUser('doctor');
        $hoa = $this->demoProfile('hoa');
        $this->assertTrue(care_access()->can($doctor, $hoa, 'records.view'));

        DB::table('care_assignments')->where('assignee_user_id', $doctor->id)->update(['status' => 'ended']);
        care_access()->flush();
        $this->assertFalse(care_access()->hasAccess($doctor, $hoa), 'Hết phân công thì consent không còn tác dụng');

        // Bác sĩ thứ hai cùng tổ chức nhưng không được phân công/đồng ý.
        $this->assertFalse(care_access()->hasAccess($this->demoUser('doctor2'), $hoa));
    }

    public function test_tenant_isolation_between_organizations_and_families(): void
    {
        $sau = $this->demoProfile('sau');
        $hoa = $this->demoProfile('hoa');

        $this->assertFalse(care_access()->hasAccess($this->demoUser('doctor'), $sau));
        $this->assertFalse(care_access()->hasAccess($this->demoUser('dispatch'), $sau));
        $this->assertFalse(care_access()->hasAccess($this->demoUser('caregiver'), $sau));
        $this->assertFalse(care_access()->hasAccess($this->demoUser('other_doctor'), $hoa));
        $this->assertFalse(care_access()->hasAccess($this->demoUser('other_caregiver'), $hoa));
        // Quản trị nền tảng và quản trị thương mại không mặc định đọc hồ sơ sức khỏe.
        $this->assertFalse(care_access()->hasAccess($this->demoUser('admin'), $hoa));
        $this->assertFalse(care_access()->hasAccess($this->demoUser('commerce_admin'), $hoa));
        // CTV không có dữ liệu sức khỏe.
        $this->assertSame([], care_access()->profileIds($this->demoUser('partner')));
    }

    public function test_dispatcher_gets_only_scopes_granted_to_their_organization(): void
    {
        $this->assertSame(['alerts.receive'], care_access()->scopes($this->demoUser('dispatch'), $this->demoProfile('hoa')));
        // Quản trị tổ chức không tự động có quyền của điều phối.
        $this->assertFalse(care_access()->hasAccess($this->demoUser('org_admin'), $this->demoProfile('hoa')));
    }

    public function test_revoked_or_expired_grant_stops_access_on_next_request(): void
    {
        $sister = $this->actingAsDemo('sister', 'hoa');
        $hoa = $this->demoProfile('hoa');

        $this->get(route('app.dashboard'))->assertOk();

        ConsentGrant::where('care_profile_id', $hoa->id)->where('grantee_user_id', $sister->id)
            ->update(['status' => 'revoked', 'revoked_at' => now()]);
        care_access()->flush();

        // Phiên vẫn còn nhưng server tính lại quyền: hồ sơ đang chọn bị gỡ.
        $this->get(route('app.dashboard'))->assertOk();
        $this->assertNotSame($hoa->id, $sister->fresh()->active_profile_id);
        $this->post(route('app.profiles.switch', $hoa))->assertForbidden();

        // Grant hết hạn cũng không còn hiệu lực.
        $this->assertFalse(care_access()->hasAccess($this->demoUser('sister'), $hoa));
    }

    public function test_guest_is_redirected_and_profile_ids_in_url_are_not_trusted(): void
    {
        $this->get(route('app.dashboard'))->assertRedirect(route('login'));

        $this->actingAsDemo('other_caregiver', 'sau');
        $hoa = $this->demoProfile('hoa');
        $this->post(route('app.profiles.switch', $hoa))->assertForbidden();
        $this->get(route('app.profiles.edit', $hoa))->assertForbidden();
        $this->put(route('app.profiles.update', $hoa), ['full_name' => 'Bị sửa trái phép'])->assertForbidden();
        $this->assertSame('Nguyễn Thị Hoa', $hoa->fresh()->full_name);
    }
}
