<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/guru/exams')->assertRedirect('/login');
        $this->get('/admin/classrooms')->assertRedirect('/login');
        $this->get('/user/exams')->assertRedirect('/login');
    }

    public function test_setiap_role_bisa_membuka_dashboard_sendiri(): void
    {
        foreach (['admin', 'guru', 'user'] as $role) {
            $this->actingAs($this->userWithRole($role))
                ->get("/{$role}/dashboard")
                ->assertOk();
        }
    }

    public function test_siswa_tidak_bisa_membuka_halaman_guru_dan_admin(): void
    {
        $this->actingAs($this->userWithRole('user'));

        $this->get('/guru/exams')->assertForbidden();
        $this->get('/guru/questions')->assertForbidden();
        $this->get('/admin/classrooms')->assertForbidden();
    }

    public function test_guru_tidak_bisa_membuka_halaman_admin_dan_siswa(): void
    {
        $this->actingAs($this->userWithRole('guru'));

        $this->get('/admin/classrooms')->assertForbidden();
        $this->get('/user/exams')->assertForbidden();
    }

    public function test_admin_tidak_bisa_membuka_halaman_guru(): void
    {
        $this->actingAs($this->userWithRole('admin'));

        $this->get('/guru/exams')->assertForbidden();
    }
}
