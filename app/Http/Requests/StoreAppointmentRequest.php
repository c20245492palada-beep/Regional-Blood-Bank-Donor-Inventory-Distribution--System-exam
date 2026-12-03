<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && ! $user->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        foreach (['service', 'appointment_date'] as $field) {
            $value = $this->input($field);

            if (is_string($value)) {
                $this->merge([
                    $field => trim(strip_tags($value)),
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'hospital_id' => [
                'required',
                'integer',
                Rule::exists('hospitals', 'id')->where(
                    fn ($query) => $query
                        ->where('province', 'Negros Occidental')
                        ->where('visible_to_patients', true)
                ),
            ],
            'service' => ['required', 'string', Rule::in(array_keys(config('appointments.services')))],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
        ];
    }
}
