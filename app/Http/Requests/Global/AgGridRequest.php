<?php

namespace App\Http\Requests\Global;

use App\Models\Master\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AgGridRequest extends FormRequest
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
            'startRow' => ['nullable', 'integer', 'min:0'],
            'endRow' => ['nullable', 'integer', 'min:1'],
            'search' => ['nullable', 'string', 'max:255'],
            'sortModel' => ['nullable', 'array'],
            'filterModel' => ['nullable', 'array'],
            'tahun' => ['nullable'],
            'bulan' => ['nullable'],
            'status' => ['nullable'],
            'category_id' => [
                'nullable',
                Rule::when(
                    request('category_id') !== 'all',
                    ['exists:categories,id']
                ),
            ],
            'id' => ['nullable']
        ];
    }
}
