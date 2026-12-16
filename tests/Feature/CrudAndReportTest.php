<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Building;
use App\Models\Facility;
use App\Models\Organization;
use App\Models\PermitLetter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudAndReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_perform_crud_on_buildings_facilities_and_organizations(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/buildings', [
            'code' => 'GD-Z',
            'name' => 'Gedung Pascasarjana',
            'floor_count' => 6,
            'area_zone' => 'Zona Selatan',
            'is_active' => true,
        ])->assertRedirect('/buildings');

        $building = Building::where('code', 'GD-Z')->firstOrFail();

        $this->actingAs($admin)->post('/facilities', [
            'building_id' => $building->id,
            'code' => 'LAB-Z1',
            'name' => 'Lab Data Science',
            'facility_type' => 'computer_lab',
            'capacity' => 32,
            'floor' => 2,
            'hourly_operational_cost' => 175000,
            'status' => 'available',
            'pc_unit_count' => 32,
            'os_stack' => 'Ubuntu 24.04',
            'installed_software' => 'Python, Jupyter, RStudio',
        ])->assertRedirect('/facilities');

        $this->assertDatabaseHas('facilities', ['code' => 'LAB-Z1']);

        $this->actingAs($admin)->post('/organizations', [
            'code' => 'UKM-IT',
            'name' => 'UKM Pengembangan Software',
            'category' => 'UKM',
            'advisor_name' => 'Ir. Adi Nugroho',
            'contact_email' => 'ukmit@kampus.ac.id',
            'contact_phone' => '081999888777',
            'is_verified' => true,
        ])->assertRedirect('/organizations');

        $this->assertDatabaseHas('organizations', ['code' => 'UKM-IT']);
    }

    public function test_facilities_filter_and_reports_csv_export_work(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/facilities?facility_type=computer_lab&min_capacity=38')
            ->assertStatus(200)
            ->assertSee('Lab Rekayasa Perangkat Lunak')
            ->assertDontSee('Auditorium Graha Utama');

        $this->actingAs($admin)
            ->get('/reports')
            ->assertStatus(200)
            ->assertSee('Rekapitulasi per Fasilitas');

        $csvResponse = $this->actingAs($admin)->get('/reports/export-csv');
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('PMJ-SEED-001', $csvResponse->streamedContent());
    }

    public function test_all_main_pages_render_without_errors_for_admin_and_user(): void
    {
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $user = User::where('email', 'hmti@kampus.ac.id')->firstOrFail();
        $building = Building::firstOrFail();
        $facility = Facility::firstOrFail();
        $organization = Organization::firstOrFail();
        $hmtiBorrowing = Borrowing::where('user_id', $user->id)->firstOrFail();
        $permit = PermitLetter::firstOrFail();

        $adminPages = [
            '/dashboard',
            '/buildings',
            "/buildings/{$building->id}",
            "/buildings/{$building->id}/edit",
            '/facilities',
            "/facilities/{$facility->id}",
            "/facilities/{$facility->id}/edit",
            '/organizations',
            "/organizations/{$organization->id}",
            "/organizations/{$organization->id}/edit",
            '/borrowings',
            '/borrowings/create',
            "/borrowings/{$hmtiBorrowing->id}",
            '/permits',
            "/permits/{$permit->id}",
            '/reports',
        ];

        foreach ($adminPages as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }

        $userPages = [
            '/dashboard',
            '/buildings',
            "/buildings/{$building->id}",
            '/facilities',
            "/facilities/{$facility->id}",
            '/organizations',
            "/organizations/{$organization->id}",
            '/borrowings',
            '/borrowings/create',
            "/borrowings/{$hmtiBorrowing->id}",
            '/permits',
            '/reports',
        ];

        foreach ($userPages as $url) {
            $this->actingAs($user)->get($url)->assertStatus(200);
        }
    }
}
