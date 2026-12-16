<?php

namespace Tests\Unit;

use App\Domain\Borrowing\AuditSessionTracker;
use App\Domain\Borrowing\BorrowingPolicy;
use App\Domain\Facilities\AuditoriumHall;
use App\Domain\Facilities\CampusFacility;
use App\Domain\Facilities\ComputerLab;
use App\Domain\Facilities\FacilityFactory;
use App\Domain\Scheduling\TimeSlot;
use App\Exceptions\FacilityCapacityExceededException;
use App\Exceptions\FacilityMaintenanceException;
use App\Exceptions\InvalidBorrowingRuleException;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class CampusFacilityOopTest extends TestCase
{
    public function test_campus_facility_is_abstract_and_cannot_be_instantiated(): void
    {
        $reflection = new ReflectionClass(CampusFacility::class);

        $this->assertTrue($reflection->isAbstract());
        $this->assertTrue($reflection->getMethod('getFacilityCode')->isFinal());
    }

    public function test_time_slot_is_final_class(): void
    {
        $reflection = new ReflectionClass(TimeSlot::class);

        $this->assertTrue($reflection->isFinal());
    }

    public function test_factory_creates_polymorphic_subclasses_with_inheritance(): void
    {
        $auditorium = FacilityFactory::createFromArray([
            'facility_type' => 'auditorium',
            'code' => 'AUD-01',
            'name' => 'Auditorium Utama',
            'building_name' => 'Gedung A',
            'capacity' => 200,
            'hourly_operational_cost' => 300000,
            'specifications' => ['has_stage_audio' => true],
        ]);

        $lab = FacilityFactory::createFromArray([
            'facility_type' => 'computer_lab',
            'code' => 'LAB-01',
            'name' => 'Lab RPL',
            'building_name' => 'Gedung TI',
            'capacity' => 40,
            'hourly_operational_cost' => 150000,
            'specifications' => ['pc_unit_count' => 40, 'has_local_server' => true],
        ]);

        $this->assertInstanceOf(CampusFacility::class, $auditorium);
        $this->assertInstanceOf(AuditoriumHall::class, $auditorium);
        $this->assertInstanceOf(CampusFacility::class, $lab);
        $this->assertInstanceOf(ComputerLab::class, $lab);

        // Polymorphism: setup buffer, operational fee, dan checklist berbeda
        $slot = new TimeSlot('2026-12-20 09:00:00', '2026-12-20 11:00:00');
        $this->assertSame(60, $auditorium->calculateSetupBufferMinutes());
        $this->assertSame(30, $lab->calculateSetupBufferMinutes());
        $this->assertSame(700000.0, $auditorium->calculateOperationalFee($slot)); // 2*300k + 100k stage audio
        $this->assertSame(350000.0, $lab->calculateOperationalFee($slot)); // 2*150k + 50k local server
        $this->assertNotSame($auditorium->getDefaultChecklist(), $lab->getDefaultChecklist());
    }

    public function test_encapsulation_rejects_invalid_capacity_and_negative_cost(): void
    {
        $lab = new ComputerLab('LAB-99', 'Lab Uji', 'Gedung TI', 30);

        $this->expectException(InvalidArgumentException::class);
        $lab->setCapacity(0);
    }

    public function test_encapsulation_rejects_negative_operational_cost(): void
    {
        $aud = new AuditoriumHall('AUD-99', 'Aula Uji', 'Gedung A', 100);

        $this->expectException(InvalidArgumentException::class);
        $aud->setHourlyOperationalCost(-5000);
    }

    public function test_auditorium_and_lab_enforce_polymorphic_domain_exceptions(): void
    {
        $aud = new AuditoriumHall('AUD-01', 'Graha', 'Gedung A', 200);
        $slot = new TimeSlot('2026-12-20 09:00:00', '2026-12-20 11:00:00');

        try {
            $aud->validateBorrowingRules(10, $slot);
            $this->fail('Expected InvalidBorrowingRuleException for low auditorium participants.');
        } catch (InvalidBorrowingRuleException $e) {
            $this->assertStringContainsString('minimal 40 peserta', $e->getMessage());
        }

        $lab = new ComputerLab('LAB-01', 'Lab Komputasi', 'Gedung TI', 40, pcUnitCount: 35);
        $longSlot = new TimeSlot('2026-12-20 08:00:00', '2026-12-20 14:00:00');

        try {
            $lab->validateBorrowingRules(38, $slot);
            $this->fail('Expected FacilityCapacityExceededException when exceeding PC count.');
        } catch (FacilityCapacityExceededException $e) {
            $this->assertStringContainsString('35 unit PC', $e->getMessage());
        }

        try {
            $lab->validateBorrowingRules(30, $longSlot);
            $this->fail('Expected InvalidBorrowingRuleException when exceeding 240 minutes.');
        } catch (InvalidBorrowingRuleException $e) {
            $this->assertStringContainsString('maksimal 4 jam', $e->getMessage());
        }

        $maintenanceLab = new ComputerLab('LAB-03', 'Lab AI', 'Gedung TI', 30, status: 'maintenance');
        $this->expectException(FacilityMaintenanceException::class);
        $maintenanceLab->validateBorrowingRules(20, $slot);
    }

    public function test_constructor_destructor_and_static_trait_behavior(): void
    {
        $beforeCount = count(AuditSessionTracker::getCompletedSessions());

        $scope = function (): void {
            $tracker = new AuditSessionTracker('unit_test');
            $tracker->record('step_one');
        };
        $scope();

        $afterSessions = AuditSessionTracker::getCompletedSessions();
        $this->assertCount($beforeCount + 1, $afterSessions);
        $this->assertStringContainsString('unit_test_', end($afterSessions));

        $code = BorrowingPolicy::generateBookingCode(7);
        $this->assertMatchesRegularExpression('/^PMJ-\d{8}-007$/', $code);
    }
}
