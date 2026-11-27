<?php

namespace App\Services\Master;

use App\Helpers\Global\AgGridHelper;
use App\Models\Master\Supplier;
use App\Models\ProjectRequest\ProjectRequest;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SupplierService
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
            ->count('suppliers.id');

        AgGridHelper::applySorting($query, $sortModel, $this->allowedColumns());

        if (empty($sortModel)) {
            $query
                ->orderByDesc('suppliers.created_at');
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
        return Supplier::leftJoin(
            'users as creator',
            'creator.nik',
            '=',
            'suppliers.created_by'
        )->select([
            'suppliers.*'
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
                    'suppliers.name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'suppliers.address',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'suppliers.contact_person',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'suppliers.phone',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'suppliers.fax',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'suppliers.email',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'suppliers.country_code',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'suppliers.account_code',
                    'like',
                    "%{$search}%"
                )
            ;
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id' => 'suppliers.id',
            'code' => 'suppliers.code',
            'name' => 'suppliers.name',
            'address' => 'suppliers.address',
            'contact_person' => 'suppliers.contact_person',
            'phone' => 'suppliers.phone',
            'fax' => 'suppliers.fax',
            'email' => 'suppliers.email',
            'country_code' => 'suppliers.country_code',
            'account_code' => 'suppliers.account_code',

            'created_by' => 'suppliers.created_by',
            'created_by_name' => 'creator.name',
        ];
    }
}
