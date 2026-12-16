<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Facility;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_login_and_logout(): void
    {
        $org = Organization::create([
            'code' => 'HMTI',
            'name' => 'Himpunan Mahasiswa Informatika',
            'category' => 'Himpunan',
            'advisor_name' => 'Dosen Pembina',
            'contact_email' => 'hmti@kampus.ac.id',
            'contact_phone' => '08123456789',
            'is_verified' => true,
        ]);

        $registerResponse = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@kampus.ac.id',
            'phone' => '081200001111',
            'organization_id' => $org->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'baru@kampus.ac.id',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_role_middleware_restricts_admin_crud_from_regular_user(): void
    {
        $org = Organization::create([
            'code' => 'BEM',
            'name' => 'BEM Universitas',
            'category' => 'BEM',
            'advisor_name' => 'Dr. Pembina',
            'contact_email' => 'bem@kampus.ac.id',
            'contact_phone' => '0811111111',
            'is_verified' => true,
        ]);

        $user = User::factory()->create([
            'role' => 'user',
            'organization_id' => $org->id,
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($user)->get('/buildings/create')->assertStatus(403);
        $this->actingAs($user)->get('/facilities/create')->assertStatus(403);
        $this->actingAs($user)->get('/organizations/create')->assertStatus(403);

        $this->actingAs($admin)->get('/buildings/create')->assertStatus(200);
        $this->actingAs($admin)->get('/facilities/create')->assertStatus(200);
        $this->actingAs($admin)->get('/organizations/create')->assertStatus(200);
    }

    public function test_user_cannot_view_other_organizations_borrowing(): void
    {
        $this->seed();

        $hmtiUser = User::where('email', 'hmti@kampus.ac.id')->firstOrFail();
        $bemUser = User::where('email', 'bem@kampus.ac.id')->firstOrFail();
        $bemBorrowing = $bemUser->borrowings()->firstOrFail();

        $this->actingAs($hmtiUser)
            ->get(route('borrowings.show', $bemBorrowing))
            ->assertStatus(403);
    }
}
