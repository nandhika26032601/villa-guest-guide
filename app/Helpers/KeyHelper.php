<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class KeyHelper
{
    public static function generate(
        Model $model,
        string $name,
        string $column = 'key'
    ): string {

        $name = preg_replace('/\band\b/i', '', $name);

        $baseKey = Str::slug($name) ?: 'item';

        $key = $baseKey;
        $counter = 2;

        while (
            $model->newQuery()
            ->withoutGlobalScope(SoftDeletingScope::class)
            ->where($column, $key)
            ->when($model->exists, function ($query) use ($model) {
                $query->where(
                    $model->getKeyName(),
                    '!=',
                    $model->getKey()
                );
            })
            ->exists()
        ) {
            $key = $baseKey . '-' . $counter++;
        }

        return $key;
    }
}
