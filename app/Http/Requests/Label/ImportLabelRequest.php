<?php

namespace App\Http\Requests\Label;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class ImportLabelRequest extends FormRequest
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
            'excel' => [
                'required',
                'file',
                'mimes:xlsx,xls',
            ],
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'excel.required' => 'Excel file must be uploaded',
            'excel.file' => 'Invalid file',
            'excel.mimes' => 'File must be in xlsx or xls format',
        ];
    }
}
