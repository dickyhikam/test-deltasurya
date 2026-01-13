<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExaminationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'dokter';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_name'      => ['required', 'string', 'max:255'],
            'examination_time'  => ['required', 'date'],

            'height'            => ['required', 'integer', 'min:1'],
            'weight'            => ['required', 'integer', 'min:1'],
            'systole'           => ['required', 'integer', 'min:1'],
            'diastole'          => ['required', 'integer', 'min:1'],
            'heart_rate'        => ['required', 'integer', 'min:1'],
            'respiration_rate'  => ['required', 'integer', 'min:1'],
            'body_temp'         => ['required', 'numeric', 'between:30,45'],

            'notes'             => ['required', 'string'],
            'document'          => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

            'medicines'       => ['required', 'array', 'min:1'],
            'medicines.*.id'  => ['required', 'string'],
            'medicines.*.qty' => ['required', 'integer', 'min:1'],
        ];
    }
}
