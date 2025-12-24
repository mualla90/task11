<?php

namespace App\Http\Requests\Api\MedicalFile;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicalFileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'blood_type'=>['required','in:A+,A-,B+,B-,AB+,AB-,O+,O-',],
            'emergency_phone_number'=>['required','string','max:10'],
        ];
    }
}
