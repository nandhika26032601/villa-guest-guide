<?php

namespace App\Http\Controllers\Reference;

use App\Helpers\Global\Select2ResponseHelper;
use App\Helpers\Master\AccountHelper;
use App\Helpers\Master\CategoryHelper;
use App\Http\Controllers\Controller;
use App\Models\Master\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReferenceController extends Controller
{
    public function listItem(Request $request): JsonResponse
    {
        $codes = array_map(
            fn($name) => CategoryHelper::getCode($name),
            [
                'BARANG MODAL',
                'INVENTARIS',
                'MACHINE',
                'SAMPAH',
                'SEMI FINISHED GOODS',
                'SPAREPART',
            ]
        );

        $query = Item::query()
            ->select([
                'id',
                'unit_code',
                'item_code',
                'name',
            ])
            ->whereNotIn('category_code', $codes)
            ->orderBy('name');

        return Select2ResponseHelper::select2Response(
            request: $request,
            query: $query,
            searchColumns: [
                'name',
                'item_code',
                'unit_code',
            ],
            textFormatter: fn($item) =>
            "[{$item->item_code}] - {$item->name} | {$item->unit_code}"
        );
    }
}
