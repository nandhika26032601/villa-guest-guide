<?php

namespace App\Http\Requests\Label;

use Illuminate\Foundation\Http\FormRequest;

class LabelRequest extends FormRequest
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
            "item_desc" => ['required'],
            "no_po" => ['required'],
            "qty_po" => ['required'],
            "fabric" => ['required'],
            "delivery_date" => ['required'],
            "cutting_date" => ['required'],
            "category_id" => ['required', 'exists:categories,id'],
            "po_status_id" => ['required', 'exists:po_statuses,id'],
        ];
    }
}
