<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BuildingRequest extends FormRequest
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
        $buildingId = $this->route('building')?->id;

        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('buildings', 'code')->ignore($buildingId)],
            'name' => ['required', 'string', 'max:255'],
            'floor_count' => ['required', 'integer', 'min:1', 'max:50'],
            'area_zone' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode gedung wajib diisi.',
            'code.unique' => 'Kode gedung sudah terdaftar.',
            'name.required' => 'Nama gedung wajib diisi.',
            'floor_count.min' => 'Jumlah lantai minimal 1.',
            'area_zone.required' => 'Zona lokasi gedung wajib diisi.',
        ];
    }
}
