<?php

namespace App\Services\Master\Bom;

use App\Helpers\Global\AgGridHelper;
use App\Models\Master\Bom\Bom;
use App\Models\Master\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;

class BomService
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
            tahun: $params['tahun'],
            bulan: $params['bulan'] !== 'all' ? (int) $params['bulan'] : null,
            status: $params['status']
        );

        $this->applyGlobalSearch($query, $search);
        AgGridHelper::applyFilters($query, $filterModel, $this->allowedColumns());

        $totalRows = (clone $query)
            ->distinct()
            ->count('boms.id');

        AgGridHelper::applySorting($query, $sortModel, $this->allowedColumns());

        if (empty($sortModel)) {
            $query
                ->orderByDesc('boms.created_at');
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
        $tahun = null,
        $bulan = null,
        ?string $status = null
    ): Builder {
        return Bom::leftJoin(
            'users as creator',
            'creator.nik',
            '=',
            'boms.created_by'
        )->select([
            'boms.*'
        ]);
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
                    'boms.name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'boms.address',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'boms.contact_person',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'boms.phone',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'boms.fax',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'boms.email',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'boms.country_code',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'boms.account_code',
                    'like',
                    "%{$search}%"
                )
            ;
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id' => 'boms.id',
            'code' => 'boms.code',
            'name' => 'boms.name',
            'address' => 'boms.address',
            'contact_person' => 'boms.contact_person',
            'phone' => 'boms.phone',
            'fax' => 'boms.fax',
            'email' => 'boms.email',
            'country_code' => 'boms.country_code',
            'account_code' => 'boms.account_code',

            'created_by' => 'boms.created_by',
            'created_by_name' => 'creator.name',
        ];
    }
}
