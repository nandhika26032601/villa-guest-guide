<?php

namespace App\Traits;

use App\Helpers\KeyHelper;
use Illuminate\Database\Eloquent\Model;

trait HasAutoKeyTrait
{
    protected static function bootHasAutoKeyTrait(): void
    {
        static::saving(function (Model $model) {

            $source = $model->getAutoKeySource();
            $column = $model->getAutoKeyColumn();

            if (
                !$model->exists ||
                $model->isDirty($source) ||
                empty($model->{$column})
            ) {
                $model->{$column} = KeyHelper::generate(
                    $model,
                    $model->{$source},
                    $column
                );
            }
        });
    }

    protected function getAutoKeySource(): string
    {
        return 'name_en';
    }

    protected function getAutoKeyColumn(): string
    {
        return 'key';
    }
}
