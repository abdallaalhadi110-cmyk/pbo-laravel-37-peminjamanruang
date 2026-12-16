<?php

namespace Tests\Unit;

use App\Domain\Facilities\AuditoriumHall;
use App\Domain\Facilities\ComputerLab;
use App\Domain\Scheduling\TimeSlot;
use App\Exceptions\InvalidBorrowingRuleException;
use App\Exceptions\ScheduleConflictException;
use App\Interfaces\ConflictCheckerInterface;
use App\Services\Scheduling\ScheduleConflictChecker;
use PHPUnit\Framework\TestCase;

class TimeSlotAndConflictCheckerTest extends TestCase
{
    public function test_invalid_time_slot_throws_custom_exception(): void
    {
        $this->expectException(InvalidBorrowingRuleException::class);
        new TimeSlot('2026-12-20 14:00:00', '2026-12-20 12:00:00');
    }

    public function test_buffer_aware_conflict_checker_implements_interface_and_suggests_alternatives(): void
    {
        $auditorium = new AuditoriumHall('AUD-01', 'Graha Utama', 'Gedung A', 250);

        $checker = new ScheduleConflictChecker([
            1 => [
                [
                    'id' => 10,
                    'booking_code' => 'PMJ-20261220-001',
                    'event_title' => 'Kuliah Umum',
                    'organization' => 'BEM-U',
                    'status' => 'approved',
                    'start_datetime' => '2026-12-20 09:00:00',
                    'end_datetime' => '2026-12-20 11:00:00',
                ],
            ],
        ]);

        $this->assertInstanceOf(ConflictCheckerInterface::class, $checker);

        // 11:30 berada dalam buffer 60 menit setelah 11:00 -> harus bentrok!
        $bufferedSlot = new TimeSlot('2026-12-20 11:30:00', '2026-12-20 13:30:00');
        $this->assertTrue($checker->hasConflict($auditorium, 1, $bufferedSlot));

        // 12:00 tepat setelah buffer 60 menit selesai -> tidak bentrok!
        $freeSlot = new TimeSlot('2026-12-20 12:00:00', '2026-12-20 14:00:00');
        $this->assertFalse($checker->hasConflict($auditorium, 1, $freeSlot));

        try {
            $checker->ensureNoConflict($auditorium, 1, 100, $bufferedSlot);
            $this->fail('Expected ScheduleConflictException to be thrown.');
        } catch (ScheduleConflictException $e) {
            $this->assertSame(60, $e->getBufferMinutes());
            $this->assertNotEmpty($e->getConflictingBookings());
            $this->assertNotEmpty($e->getAlternativeSlots());
        }

        // ComputerLab buffer hanya 30 menit -> 11:30 bebas setelah jadwal selesai 11:00
        $lab = new ComputerLab('LAB-01', 'Lab RPL', 'Gedung TI', 40);
        $this->assertFalse($checker->hasConflict($lab, 1, $bufferedSlot));
    }
}
