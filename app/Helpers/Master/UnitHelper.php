<?php

namespace App\Helpers\Master;

use App\Helpers\Global\ConfigSelect2Helper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UnitHelper
{
    static function listUnits()
    {
        return [
            'DRUM' => 'DRUM',
            'BG' => 'BG',
            'BL' => 'BL',
            'BOX' => 'BOX',
            'BTL' => 'BTL',
            'CAN' => 'CAN',
            'CASE' => 'CASE',
            'CBM' => 'CBM',
            'CJ' => 'CJ',
            'CM' => 'CM',
            'CNS' => 'CNS',
            'CR' => 'CR',
            'CT' => 'CT',
            'DPR' => 'DPR',
            'DZN' => 'DZN',
            'EA' => 'EA',
            'GRM' => 'GRM',
            'GRO' => 'GRO',
            'ITEM' => 'ITEM',
            'KARUNG' => 'KARUNG',
            'KdSat' => 'KdSat',
            'KG' => 'KG',
            'KGM' => 'KGM',
            'KGS' => 'KGS',
            'KIT' => 'KIT',
            'KRJG' => 'KRJG',
            'LBR' => 'LBR',
            'LM' => 'LM',
            'MTR' => 'MTR',
            'MTS' => 'MTS',
            'NIU' => 'NIU',
            'PACK' => 'PACK',
            'PAIL' => 'PAIL',
            'PAIRS' => 'PAIRS',
            'PCE' => 'PCE',
            'PCS' => 'PCS',
            'PCS/SET' => 'PCS/SET',
            'PK' => 'PK',
            'RIM' => 'RIM',
            'RO' => 'RO',
            'ROLL' => 'ROLL',
            'SET' => 'SET',
            'TNE' => 'TNE',
            'TRUCK' => 'TRUCK',
            'UNIT' => 'UNIT',
            'Y' => 'Y',
            'YDS' => 'YDS',
            'YRD' => 'YRD',
        ];
    }

    public static function select2Response(
        Request $request,
        int $perPage = 20,
        bool $showCode = false
    ): JsonResponse {
        return ConfigSelect2Helper::response(
            request: $request,
            items: self::listUnits(),
            perPage: $perPage,
            showCode: $showCode
        );
    }
}
