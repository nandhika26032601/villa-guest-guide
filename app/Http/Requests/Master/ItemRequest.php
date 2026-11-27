<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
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
            'item_code' => ['nullable'],
            'mode' => ['required'],
            'id' => [
                'required_if:mode,edit',
                'nullable'
            ],
            'name' => ['required'],
            'category_code' => ['required'],
            'unit_code' => ['required'],
            'account_code' => ['required'],
            'existing_status' => ['required'],
        ];
    }
}
