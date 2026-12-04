<?php

namespace App\Http\Requests\VillaManager;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Helpers\MealIconHelper;

class VillaMealRequest extends FormRequest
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
            'name_en' => 'required|string|max:150',
            'name_id' => 'required|string|max:150',
            'description_en' => 'nullable|string',
            'description_id' => 'nullable|string',
            'meal_time' => 'required|date_format:H:i',
            'approximate' => 'required|boolean',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
            'icon' => [
                'required',
                Rule::in(MealIconHelper::keys()),
            ],
        ];
    }
}
