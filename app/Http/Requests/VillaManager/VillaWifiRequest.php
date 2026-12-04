<?php

namespace App\Http\Requests\VillaManager;

use App\Models\VillaManager\VillaWifi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VillaWifiRequest extends FormRequest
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
            'ssid' => [
                'required',
                'string',
                'max:32',
            ],
            'password' => [
                'required_unless:mode,edit',
                'nullable',
                'string',
                // 'min:8',
                'max:63',
            ],
            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],

            'connection_type' => [
                'required',
                Rule::in(VillaWifi::CONNECTION_TYPES),
            ],
        ];
    }
}
