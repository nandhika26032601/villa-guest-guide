<?php

namespace App\Http\Requests\VillaManager;

use App\Models\VillaManager\VillaManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VillaManagerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $shifts = $this->input('shifts');

        if (is_string($shifts)) {
            $this->merge([
                'shifts' => json_decode($shifts, true),
            ]);
        }
    }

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
                // 'uuid',
                // Rule::exists('villa_managers', 'id')
                //     ->whereNull('deleted_at'),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'position' => [
                'required',
                'string',
                'max:255',
            ],

            'phone_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'whatsapp_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in([
                    VillaManager::STATUS_ON_DUTY,
                    VillaManager::STATUS_OFF_DUTY,
                    VillaManager::STATUS_ON_LEAVE,
                    VillaManager::STATUS_UNAVAILABLE,
                    VillaManager::STATUS_INACTIVE,
                ]),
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

            'is_public' => [
                'required',
                'boolean',
            ],

            // WORKING SHIFTS
            'shifts' => [
                'present',
                'array',
            ],

            'shifts.*' => [
                'required',
                'array:days,start_time,end_time,is_active',
            ],

            'shifts.*.days' => [
                'required',
                'array',
                'min:1',
                'max:7',
            ],

            'shifts.*.days.*' => [
                'required',
                'integer',
                'between:1,7',
            ],

            'shifts.*.start_time' => [
                'required',
                'date_format:H:i',
            ],

            'shifts.*.end_time' => [
                'required',
                'date_format:H:i',
                'different:shifts.*.start_time',
            ],

            'shifts.*.is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'shifts.present' => __('global.shift-data-required'),

            'shifts.array' => __('global.invalid-shift-data'),

            'shifts.*.days.required' =>
            __('global.p-select-working-days'),

            'shifts.*.days.min' =>
            __('global.p-select-working-days'),

            'shifts.*.start_time.required' =>
            __('global.p-insert-start-time'),

            'shifts.*.end_time.required' =>
            __('global.p-insert-end-time'),

            'shifts.*.end_time.different' =>
            __('global.shift-time-must-be-different'),
        ];
    }
}
