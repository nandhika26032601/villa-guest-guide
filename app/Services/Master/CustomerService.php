<?php

namespace App\Services\Master;

use App\Helpers\Global\AgGridHelper;
use App\Models\Master\Customer;
use App\Models\Master\Supplier;
use App\Models\ProjectRequest\ProjectRequest;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CustomerService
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
            ->count('customers.id');

        AgGridHelper::applySorting($query, $sortModel, $this->allowedColumns());

        if (empty($sortModel)) {
            $query
                ->orderByDesc('customers.created_at');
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
        return Customer::leftJoin(
            'users as creator',
            'creator.nik',
            '=',
            'customers.created_by'
        )->select([
            'customers.*'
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
                    'customers.name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'customers.address',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'customers.contact_person',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'customers.phone',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'customers.fax',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'customers.email',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'customers.country_code',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'customers.account_code',
                    'like',
                    "%{$search}%"
                )
            ;
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id' => 'customers.id',
            'code' => 'customers.code',
            'name' => 'customers.name',
            'address' => 'customers.address',
            'contact_person' => 'customers.contact_person',
            'phone' => 'customers.phone',
            'fax' => 'customers.fax',
            'email' => 'customers.email',
            'country_code' => 'customers.country_code',
            'account_code' => 'customers.account_code',

            'created_by' => 'customers.created_by',
            'created_by_name' => 'creator.name',
        ];
    }
}
