<?php

namespace App\Http\Requests\VillaManager;

use Illuminate\Foundation\Http\FormRequest;

class NearestHospitalRequest extends FormRequest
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

            'name' => [
                'required',
                'string',
                'max:200',
            ],
            'address' => [
                'required',
                'string',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],
            'distance_km' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999.99',
            ],
            'estimated_minutes' => [
                'nullable',
                'integer',
                'min:0',
                'max:65535',
            ],
            'google_maps_url' => [
                'nullable',
                'url:http,https',
                'max:2048',
            ],
            'description_en' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'description_id' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }
}
