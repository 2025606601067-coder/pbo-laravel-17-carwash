<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWashOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $rawPlate = $this->input('plate_number');
        $rawName = $this->input('customer_name');
        $rawMembership = $this->input('membership_id');
        $rawNotes = $this->input('notes');

        $updates = [];

        if (is_string($rawPlate)) {
            $updates['plate_number'] = strtoupper((string) preg_replace('/\s+/', ' ', trim($rawPlate)));
        }

        if (is_string($rawName)) {
            $updates['customer_name'] = trim($rawName);
        }

        if ($rawMembership === '') {
            $updates['membership_id'] = null;
        }

        if (is_string($rawNotes)) {
            $trimmedNotes = trim($rawNotes);
            $updates['notes'] = $trimmedNotes === '' ? null : $trimmedNotes;
        }

        if ($updates !== []) {
            $this->merge($updates);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'plate_number' => ['required', 'string', 'min:4', 'max:20', 'regex:/^[A-Z0-9\s-]+$/'],
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'vehicle_type_id' => ['required', 'exists:vehicle_types,id'],
            'service_package_id' => [
                'required',
                Rule::exists('service_packages', 'id')->where('is_active', true),
            ],
            'wash_bay_id' => ['required', 'exists:wash_bays,id'],
            'membership_id' => ['nullable', 'exists:memberships,id'],
            'staff_id' => ['required', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'plate_number.regex' => 'Plat nomor hanya boleh berisi huruf, angka, spasi, atau tanda hubung.',
            'service_package_id.exists' => 'Paket layanan yang dipilih tidak ditemukan atau sedang tidak aktif.',
        ];
    }
}
