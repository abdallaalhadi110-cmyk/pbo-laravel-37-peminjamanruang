<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'organization_id' => ['required', 'exists:organizations,id'],
            'facility_id' => ['required', 'exists:facilities,id'],
            'event_title' => ['required', 'string', 'min:5', 'max:255'],
            'event_description' => ['nullable', 'string', 'max:1500'],
            'participant_count' => ['required', 'integer', 'min:1', 'max:5000'],
            'start_datetime' => ['required', 'date'],
            'end_datetime' => ['required', 'date', 'after:start_datetime'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'organization_id.required' => 'Organisasi peminjam wajib dipilih.',
            'facility_id.required' => 'Ruangan/fasilitas wajib dipilih.',
            'event_title.required' => 'Nama kegiatan wajib diisi.',
            'event_title.min' => 'Nama kegiatan minimal 5 karakter.',
            'participant_count.min' => 'Jumlah peserta minimal 1 orang.',
            'end_datetime.after' => 'Waktu selesai harus lebih akhir daripada waktu mulai.',
        ];
    }
}
