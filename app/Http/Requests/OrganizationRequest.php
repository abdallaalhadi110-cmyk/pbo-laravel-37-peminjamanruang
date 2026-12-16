<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrganizationRequest extends FormRequest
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
        $orgId = $this->route('organization')?->id;

        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('organizations', 'code')->ignore($orgId)],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(['BEM', 'Himpunan', 'UKM', 'Fakultas'])],
            'advisor_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'is_verified' => ['sometimes', 'boolean'],
        ];
    }
}
