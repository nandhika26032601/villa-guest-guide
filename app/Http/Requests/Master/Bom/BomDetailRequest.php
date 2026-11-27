<?php

namespace App\Http\Requests\Master\Bom;

use Illuminate\Foundation\Http\FormRequest;

class BomDetailRequest extends FormRequest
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
            'mode' => ['required'],
            'id' => [
                'required_if:mode,edit',
                'nullable'
            ],
            'item_id' => ['required'],
            'consumption_per_pcs' => ['required'],
            'bom_id' => ['required', 'exists:boms,id'],
        ];
    }
}
