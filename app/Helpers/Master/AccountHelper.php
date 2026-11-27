<?php

namespace App\Helpers\Master;

use App\Helpers\Global\ConfigSelect2Helper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountHelper
{
    public static function listAccount(): array
    {
        return config('accounts');
    }

    public static function select2Response(
        Request $request,
        int $perPage = 20,
        bool $showCode = false
    ): JsonResponse {
        return ConfigSelect2Helper::response(
            request: $request,
            items: self::listAccount(),
            perPage: $perPage,
            showCode: $showCode
        );
    }
}
