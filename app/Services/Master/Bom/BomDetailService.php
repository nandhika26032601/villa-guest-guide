<?php

namespace App\Services\Master\Bom;

use App\Helpers\Global\AgGridHelper;
use App\Models\Master\Bom\Bom;
use App\Models\Master\Bom\BomDetail;
use App\Models\Master\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;

class BomDetailService
{
    public function datagrid(array $params): JsonResponse
    {
        $startRow = $params['startRow'];
        $endRow = $params['endRow'];
        $limit = $params['limit'];
        $sortModel = $params['sortModel'];
        $filterModel = $params['filterModel'];
        $search = $params['search'];

        $query = $this->baseQuery(
            $params['id']
        );

        $this->applyGlobalSearch($query, $search);
        AgGridHelper::applyFilters($query, $filterModel, $this->allowedColumns());

        $totalRows = (clone $query)
            ->distinct()
            ->count('bom_details.id');

        AgGridHelper::applySorting($query, $sortModel, $this->allowedColumns());

        if (empty($sortModel)) {
            $query
                ->orderByDesc('bom_details.created_at');
        }

        $rows = $query
            ->offset($startRow)
            ->limit($limit)
            ->get();

        return AgGridHelper::response(
            $rows,
            $totalRows
        );
    }

    private function baseQuery(
        ?string $id
    ): Builder {
        return BomDetail::leftJoin(
            'users as creator',
            'creator.nik',
            '=',
            'bom_details.created_by'
        )
            ->leftJoin('boms', 'boms.id', '=', 'bom_details.bom_id')
            ->leftJoin('items', 'items.id', '=', 'bom_details.item_id')
            ->select([
                'bom_details.*',
                'items.item_code',
                'items.name as item_name',
            ])
            ->where('bom_details.bom_id', $id);
    }

    private function applyGlobalSearch(
        Builder $query,
        string $search
    ): void {
        if ($search === '') {
            return;
        }

        $search = AgGridHelper::escapeLike($search);

        $query->where(function (Builder $builder) use ($search) {
            $builder
                ->where(
                    'bom_details.name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'bom_details.address',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'bom_details.contact_person',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'bom_details.phone',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'bom_details.fax',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'bom_details.email',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'bom_details.country_code',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'bom_details.account_code',
                    'like',
                    "%{$search}%"
                )
            ;
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id' => 'bom_details.id',
            'code' => 'bom_details.code',
            'name' => 'bom_details.name',
            'address' => 'bom_details.address',
            'contact_person' => 'bom_details.contact_person',
            'phone' => 'bom_details.phone',
            'fax' => 'bom_details.fax',
            'email' => 'bom_details.email',
            'country_code' => 'bom_details.country_code',
            'account_code' => 'bom_details.account_code',

            'created_by' => 'bom_details.created_by',
            'created_by_name' => 'creator.name',
        ];
    }
}
