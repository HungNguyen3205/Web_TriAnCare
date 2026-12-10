<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCoreDemo;
use Tests\TestCase;

/** Các trang lõi render được với dữ liệu demo (không thay thế kiểm thử trình duyệt). */
class SmokeTest extends TestCase
{
    use RefreshDatabase, SeedsCoreDemo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedCore();
    }

    public function test_public_and_auth_pages_render(): void
    {
        foreach (['home', 'public.terms', 'public.privacy', 'pwa.offline', 'login', 'register', 'password.recover'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get('/manifest.webmanifest')->assertOk()->assertJsonPath('theme_color', '#D9103E');
    }

    public function test_core_app_pages_render_for_caregiver(): void
    {
        $this->actingAsDemo('caregiver', 'hoa');
        foreach (['app.dashboard', 'app.more', 'app.family.index', 'app.family.contacts', 'app.settings.index', 'app.profiles.create', 'account.mfa.show'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('app.profiles.edit', $this->demoProfile('hoa')))->assertOk();
    }

    public function test_password_login_and_demo_switch(): void
    {
        $this->post(route('login.store'), ['identifier' => 'thanh@demo.danava.test', 'password' => 'sai-mat-khau'])->assertSessionHasErrors('identifier');
        $this->post(route('login.store'), ['identifier' => 'thanh@demo.danava.test', 'password' => 'Demo@2026!'])->assertRedirect(route('app.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_invitation_grants_only_selected_scopes_and_is_single_use(): void
    {
        // Anh Thành chỉ là người được chia sẻ ở hồ sơ Bà Hoa (không quản lý consent); ở hồ sơ Ông Bình anh là người tạo.
        $this->actingAsDemo('caregiver', 'hoa');
        $this->post(route('app.family.invite'), ['kind' => 'share', 'channel' => 'link', 'scopes' => ['metrics.view']])->assertForbidden();
        $this->actingAsDemo('caregiver', 'binh');
        $this->post(route('app.family.invite'), ['kind' => 'share', 'channel' => 'link', 'relationship' => 'Cháu', 'scopes' => ['metrics.view']])
            ->assertRedirect(route('app.family.index'));
        $url = session('new_invite')['url'];
        $token = basename(parse_url($url, PHP_URL_PATH));

        $guest = $this->actingAsDemo('other_caregiver');
        $this->post(route('invitations.respond', $token), ['decision' => 'accept'])->assertRedirect(route('app.family.index'));
        care_access()->flush();
        $this->assertSame(['metrics.view'], care_access()->scopes($guest, $this->demoProfile('binh')));

        $this->actingAsDemo('sister');
        $this->post(route('invitations.respond', $token), ['decision' => 'accept'])->assertSessionHasErrors('invitation');
    }
}
