<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Facility;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BorrowingConflictAndPermitTest extends TestCase
{
    use RefreshDatabase;

    public function test_borrowing_approval_generates_permit_letter_and_public_qr_verification(): void
    {
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $hmtiUser = User::where('email', 'hmti@kampus.ac.id')->firstOrFail();
        $hmtiOrg = Organization::where('code', 'HMTI')->firstOrFail();
        $lab01 = Facility::where('code', 'LAB-01')->firstOrFail();

        $date = Carbon::now()->addDays(4)->startOfDay();

        $response = $this->actingAs($hmtiUser)->post('/borrowings', [
            'organization_id' => $hmtiOrg->id,
            'facility_id' => $lab01->id,
            'event_title' => 'Pelatihan Git & CI/CD Kampus',
            'event_description' => 'Pelatihan otomasi testing untuk mahasiswa.',
            'participant_count' => 30,
            'start_datetime' => $date->copy()->setTime(9, 0)->format('Y-m-d\TH:i'),
            'end_datetime' => $date->copy()->setTime(11, 0)->format('Y-m-d\TH:i'),
        ]);

        $borrowing = Borrowing::where('event_title', 'Pelatihan Git & CI/CD Kampus')->firstOrFail();
        $response->assertRedirect(route('borrowings.show', $borrowing));
        $this->assertSame('pending', $borrowing->status);

        $this->actingAs($admin)
            ->post(route('borrowings.approve', $borrowing), ['special_notes' => 'Gunakan proyektor HDMI 1'])
            ->assertRedirect(route('borrowings.show', $borrowing));

        $borrowing->refresh();
        $this->assertSame('approved', $borrowing->status);
        $this->assertNotNull($borrowing->permitLetter);

        $permit = $borrowing->permitLetter;

        $this->actingAs($hmtiUser)
            ->get(route('permits.show', $permit))
            ->assertStatus(200)
            ->assertSee($permit->permit_number)
            ->assertSee('<svg', false);

        // Verifikasi publik QR tanpa login
        auth()->logout();
        $this->get(route('permits.verify', $permit->verification_token))
            ->assertStatus(200)
            ->assertSee('SURAT IZIN SAH &amp; TERVERIFIKASI', false)
            ->assertSee($permit->permit_number);
    }

    public function test_overlapping_borrowing_triggers_conflict_exception_with_alternatives(): void
    {
        $this->seed();

        $hmtiUser = User::where('email', 'hmti@kampus.ac.id')->firstOrFail();
        $hmtiOrg = Organization::where('code', 'HMTI')->firstOrFail();
        $aud01 = Facility::where('code', 'AUD-01')->firstOrFail();

        // PMJ-SEED-002 meminjam AUD-01 besok+2 hari pukul 13:00 - 16:00 (buffer 60 menit!)
        $seededAud = Borrowing::where('booking_code', 'PMJ-SEED-002')->firstOrFail();
        $conflictStart = $seededAud->start_datetime->copy()->subMinutes(30);
        $conflictEnd = $seededAud->start_datetime->copy()->addHour();

        $response = $this->actingAs($hmtiUser)
            ->from('/borrowings/create')
            ->post('/borrowings', [
                'organization_id' => $hmtiOrg->id,
                'facility_id' => $aud01->id,
                'event_title' => 'Konser Akustik Kampus Bentrok',
                'participant_count' => 100,
                'start_datetime' => $conflictStart->format('Y-m-d\TH:i'),
                'end_datetime' => $conflictEnd->format('Y-m-d\TH:i'),
            ]);

        $response->assertRedirect('/borrowings/create');
        $response->assertSessionHas('conflict_alert');
        $conflictAlert = session('conflict_alert');
        $this->assertNotEmpty($conflictAlert['conflicts']);
        $this->assertNotEmpty($conflictAlert['alternative_slots']);
        $this->assertNotEmpty($conflictAlert['alternative_facilities']);
    }

    public function test_maintenance_facility_triggers_domain_error(): void
    {
        $this->seed();

        $hmtiUser = User::where('email', 'hmti@kampus.ac.id')->firstOrFail();
        $hmtiOrg = Organization::where('code', 'HMTI')->firstOrFail();
        $maintenanceLab = Facility::where('code', 'LAB-03')->firstOrFail();

        $date = Carbon::now()->addDays(4)->startOfDay();

        $response = $this->actingAs($hmtiUser)
            ->from('/borrowings/create')
            ->post('/borrowings', [
                'organization_id' => $hmtiOrg->id,
                'facility_id' => $maintenanceLab->id,
                'event_title' => 'Uji Coba Lab Maintenance',
                'participant_count' => 20,
                'start_datetime' => $date->copy()->setTime(9, 0)->format('Y-m-d\TH:i'),
                'end_datetime' => $date->copy()->setTime(11, 0)->format('Y-m-d\TH:i'),
            ]);

        $response->assertRedirect('/borrowings/create');
        $response->assertSessionHas('domain_error');
    }
}
