<?php

namespace App\Domain\Facilities;

use App\Models\Facility;
use InvalidArgumentException;

/**
 * Static Factory untuk memetakan Model Eloquent Facility atau array menjadi objek polimorfik CampusFacility.
 * Pertemuan 10 & 12: Static Factory + Relasi Objek & Database.
 */
final class FacilityFactory
{
    public static function fromModel(Facility $facility): CampusFacility
    {
        $facility->loadMissing('building');

        return self::createFromArray([
            'facility_type' => $facility->facility_type,
            'code' => $facility->code,
            'name' => $facility->name,
            'building_name' => $facility->building?->name ?? '-',
            'capacity' => $facility->capacity,
            'floor' => $facility->floor,
            'hourly_operational_cost' => $facility->hourly_operational_cost,
            'status' => $facility->status,
            'requires_tech_approval' => $facility->requires_tech_approval,
            'specifications' => $facility->specifications ?? [],
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function createFromArray(array $attributes): CampusFacility
    {
        $type = $attributes['facility_type'] ?? '';
        $specs = is_array($attributes['specifications'] ?? null) ? $attributes['specifications'] : [];

        return match ($type) {
            'auditorium' => new AuditoriumHall(
                facilityCode: (string) ($attributes['code'] ?? 'AUD-00'),
                name: (string) ($attributes['name'] ?? 'Auditorium'),
                buildingName: (string) ($attributes['building_name'] ?? '-'),
                capacity: (int) ($attributes['capacity'] ?? 100),
                floor: (int) ($attributes['floor'] ?? 1),
                hourlyOperationalCost: (float) ($attributes['hourly_operational_cost'] ?? 250000),
                status: (string) ($attributes['status'] ?? 'available'),
                requiresTechApproval: (bool) ($attributes['requires_tech_approval'] ?? true),
                specifications: $specs,
                hasStageAudio: (bool) ($specs['has_stage_audio'] ?? true),
                stageAreaSqm: (float) ($specs['stage_area_sqm'] ?? 30.0),
                microphoneCount: (int) ($specs['microphone_count'] ?? 4),
                projectorCount: (int) ($specs['projector_count'] ?? 2),
            ),
            'computer_lab' => new ComputerLab(
                facilityCode: (string) ($attributes['code'] ?? 'LAB-00'),
                name: (string) ($attributes['name'] ?? 'Lab Komputer'),
                buildingName: (string) ($attributes['building_name'] ?? '-'),
                capacity: (int) ($attributes['capacity'] ?? 40),
                floor: (int) ($attributes['floor'] ?? 2),
                hourlyOperationalCost: (float) ($attributes['hourly_operational_cost'] ?? 150000),
                status: (string) ($attributes['status'] ?? 'available'),
                requiresTechApproval: (bool) ($attributes['requires_tech_approval'] ?? true),
                specifications: $specs,
                pcUnitCount: (int) ($specs['pc_unit_count'] ?? ($attributes['capacity'] ?? 40)),
                osStack: (string) ($specs['os_stack'] ?? 'Windows 11 / Ubuntu Dual-Boot'),
                hasProjector: (bool) ($specs['has_projector'] ?? true),
                hasLocalServer: (bool) ($specs['has_local_server'] ?? false),
                installedSoftware: is_array($specs['installed_software'] ?? null)
                    ? $specs['installed_software']
                    : ['VS Code', 'XAMPP', 'Git', 'Docker'],
            ),
            default => throw new InvalidArgumentException("Tipe fasilitas tidak dikenal: {$type}"),
        };
    }
}
