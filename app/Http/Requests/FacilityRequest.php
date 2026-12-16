<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $facilityId = $this->route('facility')?->id;

        return [
            'building_id' => ['required', 'exists:buildings,id'],
            'code' => ['required', 'string', 'max:25', Rule::unique('facilities', 'code')->ignore($facilityId)],
            'name' => ['required', 'string', 'max:255'],
            'facility_type' => ['required', Rule::in(['auditorium', 'computer_lab'])],
            'capacity' => ['required', 'integer', 'min:1', 'max:5000'],
            'floor' => ['required', 'integer', 'min:1', 'max:50'],
            'hourly_operational_cost' => ['required', 'numeric', 'min:0'],
            'requires_tech_approval' => ['sometimes', 'boolean'],
            'status' => ['required', Rule::in(['available', 'maintenance'])],
            'description' => ['nullable', 'string', 'max:1000'],
            // Spesifikasi khusus AuditoriumHall & ComputerLab
            'has_stage_audio' => ['sometimes', 'boolean'],
            'stage_area_sqm' => ['nullable', 'numeric', 'min:0'],
            'microphone_count' => ['nullable', 'integer', 'min:0'],
            'projector_count' => ['nullable', 'integer', 'min:0'],
            'pc_unit_count' => ['nullable', 'integer', 'min:1'],
            'os_stack' => ['nullable', 'string', 'max:150'],
            'has_projector' => ['sometimes', 'boolean'],
            'has_local_server' => ['sometimes', 'boolean'],
            'installed_software' => ['nullable', 'string', 'max:500'],
        ];
    }
}
