<?php

namespace App\Helpers\Master;

use App\Helpers\Global\ConfigSelect2Helper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class CountryHelper
{
    public static function listCountries(): array
    {
        return config('countries');
    }

    public static function select2Response(
        Request $request,
        int $perPage = 20,
        bool $showCode = true
    ): JsonResponse {
        return ConfigSelect2Helper::response(
            request: $request,
            items: self::listCountries(),
            perPage: $perPage,
            showCode: $showCode
        );
    }
}
