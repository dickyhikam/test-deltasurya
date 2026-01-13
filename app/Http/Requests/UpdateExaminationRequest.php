<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExaminationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $exam = $this->route('examination');
        return auth()->user()->id === $exam->doctor_id;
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

            'height'            => ['required', 'integer'],
            'weight'            => ['required', 'integer'],
            'systole'           => ['required', 'integer'],
            'diastole'          => ['required', 'integer'],
            'heart_rate'        => ['required', 'integer'],
            'respiration_rate'  => ['required', 'integer'],
            'body_temp'         => ['required', 'numeric'],

            'notes'             => ['required', 'string'],
            'document'          => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

            'medicines'         => ['required', 'array', 'min:1'],
            'medicines.*.id'  => ['required', 'string'],
            'medicines.*.qty'   => ['required', 'integer', 'min:1'],
        ];
    }
}
