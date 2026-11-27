<?php

namespace App\Helpers\Master;

use App\Helpers\Global\ConfigSelect2Helper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryHelper
{
    static function listCategories()
    {
        return [
            '01' => 'BAHAN BAKU',
            '02' => 'BAHAN PENOLONG',
            '55' => 'BARANG JADI',
            '05' => 'BARANG MODAL',
            '78' => 'HEAT TRANSFER',
            '77' => 'INVENTARIS',
            '83' => 'MACHINE',
            '03' => 'REJECT',
            '79' => 'RIVET',
            '82' => 'SAMPAH',
            '54' => 'SEMI FINISHED GOODS',
            '04' => 'SPAREPART',
            '80' => 'STRIPE FOAM',
            '81' => 'TISSUE PAPER'

        ];
    }

    public static function select2Response(
        Request $request,
        int $perPage = 20,
        bool $showCode = true
    ): JsonResponse {
        return ConfigSelect2Helper::response(
            request: $request,
            items: self::listCategories(),
            perPage: $perPage,
            showCode: $showCode
        );
    }

    public static function getCode(string $name): ?string
    {
        return array_flip(self::listCategories())[$name] ?? null;
    }
}
