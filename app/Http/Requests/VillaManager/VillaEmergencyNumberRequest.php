<?php

namespace App\Http\Requests\VillaManager;

use Illuminate\Foundation\Http\FormRequest;

class VillaEmergencyNumberRequest extends FormRequest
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
            'mode' => [
                'required',
                'string',
            ],

            'id' => [
                'required_if:mode,edit',
                'nullable',
            ],
            'name_en' => 'required|string|max:255',
            'name_id' => 'required|string|max:255',

            'phone_number' => 'required|string|max:50',

            'dial_number' => [
                'nullable',
                'string',
                'max:50',
                'regex:/^\+?[0-9]+$/',
            ],

            'icon' => 'nullable|string|max:100',

            'description_en' => 'nullable|string',
            'description_id' => 'nullable|string',

            'sort_order' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ];
    }
}
