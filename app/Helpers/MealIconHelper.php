<?php

namespace App\Helpers;

class MealIconHelper
{
    public const BREAKFAST = 'breakfast';
    public const LUNCH = 'lunch';
    public const DINNER = 'dinner';
    public const SNACK = 'snack';
    public const TEA_TIME = 'tea-time';
    public const OTHER = 'other';

    public static function all(): array
    {
        return [
            self::BREAKFAST => [
                'label' => __('global.breakfast'),
                'icon' => 'sunrise',
            ],
            self::LUNCH => [
                'label' => __('global.lunch'),
                'icon' => 'sun',
            ],
            self::DINNER => [
                'label' => __('global.dinner'),
                'icon' => 'moon',
            ],
            self::SNACK => [
                'label' => __('global.snack'),
                'icon' => 'sandwich',
            ],
            self::TEA_TIME => [
                'label' => __('global.tea-time'),
                'icon' => 'coffee',
            ],
            self::OTHER => [
                'label' => __('global.other'),
                'icon' => 'utensils',
            ],
        ];
    }

    public static function keys(): array
    {
        return array_keys(static::all());
    }

    public static function options(): array
    {
        return collect(static::all())
            ->map(fn($item) => $item['label'])
            ->toArray();
    }

    public static function getIcon(?string $key): string
    {
        return static::all()[$key]['icon']
            ?? static::all()[self::OTHER]['icon'];
    }

    public static function getLabel(?string $key): string
    {
        return static::all()[$key]['label']
            ?? static::all()[self::OTHER]['label'];
    }
}
