<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MgiCbuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MgiCbuSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_passenger_is_forbidden_from_admin_panel(): void
    {
        $passenger = User::where('email', 'passenger@cbu.test')->firstOrFail();

        $this->actingAs($passenger)->get('/admin')->assertStatus(403);
    }

    public function test_admin_can_access_dashboard_and_management_pages(): void
    {
        $admin = User::where('email', 'admin@cbu.test')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard M-CBU Apps');
        $this->actingAs($admin)->get('/admin/buses')->assertOk()->assertSee('MGI-01');
        $this->actingAs($admin)->get('/admin/routes')->assertOk()->assertSee('Bandung');
        $this->actingAs($admin)->get('/admin/schedules')->assertOk()->assertSee('Jadwal Keberangkatan');
        $this->actingAs($admin)->get('/admin/bookings')->assertOk()->assertSee('Transaksi Tiket');
    }
}
