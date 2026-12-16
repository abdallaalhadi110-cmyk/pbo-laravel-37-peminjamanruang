<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use App\Models\BorrowingLog;
use App\Models\Facility;
use App\Models\Organization;
use App\Models\PermitLetter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $hmtiUser = User::where('email', 'hmti@kampus.ac.id')->firstOrFail();
        $bemUser = User::where('email', 'bem@kampus.ac.id')->firstOrFail();
        $roboUser = User::where('email', 'robotika@kampus.ac.id')->firstOrFail();

        $hmti = Organization::where('code', 'HMTI')->firstOrFail();
        $bem = Organization::where('code', 'BEM-U')->firstOrFail();
        $robo = Organization::where('code', 'UKM-ROBO')->firstOrFail();

        $aud01 = Facility::where('code', 'AUD-01')->firstOrFail();
        $aud02 = Facility::where('code', 'AUD-02')->firstOrFail();
        $lab01 = Facility::where('code', 'LAB-01')->firstOrFail();
        $lab02 = Facility::where('code', 'LAB-02')->firstOrFail();

        $tomorrow = Carbon::now()->addDays(2)->startOfDay();
        $nextWeek = Carbon::now()->addDays(5)->startOfDay();
        $yesterday = Carbon::now()->subDays(3)->startOfDay();

        $records = [
            [
                'booking_code' => 'PMJ-SEED-001',
                'user_id' => $hmtiUser->id,
                'organization_id' => $hmti->id,
                'facility_id' => $lab01->id,
                'event_title' => 'Bootcamp Pemrograman Web Laravel & PBO',
                'event_description' => 'Pelatihan intensif arsitektur OOP dan Service Layer pada framework Laravel untuk anggota HMTI.',
                'participant_count' => 36,
                'start_datetime' => $tomorrow->copy()->setTime(9, 0),
                'end_datetime' => $tomorrow->copy()->setTime(12, 0),
                'status' => 'approved',
                'estimated_fee' => 500000,
                'buffer_minutes' => 30,
                'reviewed_by' => $admin->id,
                'reviewed_at' => Carbon::now()->subHours(5),
                'permit_number' => 'SI/KAMPUS/2026/001',
            ],
            [
                'booking_code' => 'PMJ-SEED-002',
                'user_id' => $bemUser->id,
                'organization_id' => $bem->id,
                'facility_id' => $aud01->id,
                'event_title' => 'Seminar Nasional Kepemimpinan Mahasiswa 2026',
                'event_description' => 'Seminar kepemimpinan dan tata kelola organisasi kampus dengan pembicara alumni nasional.',
                'participant_count' => 240,
                'start_datetime' => $tomorrow->copy()->setTime(13, 0),
                'end_datetime' => $tomorrow->copy()->setTime(16, 0),
                'status' => 'approved',
                'estimated_fee' => 1150000,
                'buffer_minutes' => 60,
                'reviewed_by' => $admin->id,
                'reviewed_at' => Carbon::now()->subHours(4),
                'permit_number' => 'SI/KAMPUS/2026/002',
            ],
            [
                'booking_code' => 'PMJ-SEED-003',
                'user_id' => $roboUser->id,
                'organization_id' => $robo->id,
                'facility_id' => $lab02->id,
                'event_title' => 'Workshop Jaringan IoT & Embedded Telemetry',
                'event_description' => 'Praktikum komunikasi MQTT dan manajemen paket jaringan lokal.',
                'participant_count' => 28,
                'start_datetime' => $nextWeek->copy()->setTime(10, 0),
                'end_datetime' => $nextWeek->copy()->setTime(13, 0),
                'status' => 'pending',
                'estimated_fee' => 530000,
                'buffer_minutes' => 30,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ],
            [
                'booking_code' => 'PMJ-SEED-004',
                'user_id' => $hmtiUser->id,
                'organization_id' => $hmti->id,
                'facility_id' => $aud02->id,
                'event_title' => 'Tech Talk AI & Software Architecture',
                'event_description' => 'Diskusi panel praktisi industri teknologi bersama dosen pembina.',
                'participant_count' => 85,
                'start_datetime' => $nextWeek->copy()->setTime(14, 0),
                'end_datetime' => $nextWeek->copy()->setTime(16, 30),
                'status' => 'pending',
                'estimated_fee' => 600000,
                'buffer_minutes' => 60,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ],
            [
                'booking_code' => 'PMJ-SEED-005',
                'user_id' => $bemUser->id,
                'organization_id' => $bem->id,
                'facility_id' => $aud02->id,
                'event_title' => 'Rapat Koordinasi Awal Tahun Organisasi',
                'event_description' => 'Sinkronisasi kalender kegiatan seluruh UKM dan Himpunan.',
                'participant_count' => 70,
                'start_datetime' => $yesterday->copy()->setTime(9, 0),
                'end_datetime' => $yesterday->copy()->setTime(12, 0),
                'status' => 'completed',
                'estimated_fee' => 700000,
                'buffer_minutes' => 60,
                'reviewed_by' => $admin->id,
                'reviewed_at' => $yesterday->copy()->subDays(2),
                'permit_number' => 'SI/KAMPUS/2026/003',
            ],
            [
                'booking_code' => 'PMJ-SEED-006',
                'user_id' => $roboUser->id,
                'organization_id' => $robo->id,
                'facility_id' => $aud01->id,
                'event_title' => 'Pameran Internal Robotika (Dibatalkan/Ditolak)',
                'event_description' => 'Rencana pameran prototipe namun berbenturan dengan jadwal renovasi panggung.',
                'participant_count' => 110,
                'start_datetime' => $yesterday->copy()->setTime(13, 0),
                'end_datetime' => $yesterday->copy()->setTime(16, 0),
                'status' => 'rejected',
                'estimated_fee' => 1150000,
                'buffer_minutes' => 60,
                'reviewed_by' => $admin->id,
                'reviewed_at' => $yesterday->copy()->subDay(),
                'rejection_reason' => 'Jadwal bertepatan dengan pemeliharaan berkala tata suara auditorium.',
            ],
        ];

        foreach ($records as $item) {
            $permitNumber = $item['permit_number'] ?? null;
            unset($item['permit_number']);

            $borrowing = Borrowing::updateOrCreate(
                ['booking_code' => $item['booking_code']],
                $item
            );

            if ($permitNumber !== null) {
                $domainFacility = $borrowing->facility->toDomainObject();

                PermitLetter::updateOrCreate(
                    ['borrowing_id' => $borrowing->id],
                    [
                        'permit_number' => $permitNumber,
                        'issued_by' => $admin->id,
                        'issued_at' => $borrowing->reviewed_at ?? Carbon::now(),
                        'verification_token' => hash('sha256', $permitNumber . '|' . $borrowing->booking_code),
                        'special_notes' => 'Harap menjaga kebersihan fasilitas dan berkoordinasi dengan petugas gedung 30 menit sebelum acara.',
                        'equipment_checklist' => $domainFacility->getDefaultChecklist(),
                    ]
                );
            }

            if ($borrowing->logs()->count() === 0) {
                BorrowingLog::create([
                    'borrowing_id' => $borrowing->id,
                    'actor_id' => $borrowing->user_id,
                    'action' => 'SUBMITTED',
                    'description' => "Pengajuan peminjaman {$borrowing->booking_code} dikirim ke sistem.",
                    'metadata' => ['status' => $borrowing->status],
                ]);
            }
        }
    }
}
