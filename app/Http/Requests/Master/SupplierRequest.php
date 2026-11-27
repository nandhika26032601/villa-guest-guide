<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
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
            'code' => ['nullable'],
            'mode' => ['required'],
            'id' => [
                'required_if:mode,edit',
                'nullable'
            ],
            'name' => ['required'],
            'address' => ['required'],
            'contact_person' => ['required'],
            'phone' => ['required'],
            'fax' => ['nullable'],
            'email' => ['required'],
            'country_code' => ['required'],
            'account_code' => ['required'],
        ];
    }
}
