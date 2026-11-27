<?php

namespace App\Services\Master;

use App\Helpers\Global\AgGridHelper;
use App\Models\Master\Customer;
use App\Models\Master\Item;
use App\Models\Master\Supplier;
use App\Models\ProjectRequest\ProjectRequest;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ItemService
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
            ->count('items.id');

        AgGridHelper::applySorting($query, $sortModel, $this->allowedColumns());

        if (empty($sortModel)) {
            $query
                ->orderByDesc('items.created_at');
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
        return Item::leftJoin(
            'users as creator',
            'creator.nik',
            '=',
            'items.created_by'
        )->select([
            'items.*'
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
                    'items.name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'items.address',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'items.contact_person',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'items.phone',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'items.fax',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'items.email',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'items.country_code',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'items.account_code',
                    'like',
                    "%{$search}%"
                )
            ;
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id' => 'items.id',
            'code' => 'items.code',
            'name' => 'items.name',
            'address' => 'items.address',
            'contact_person' => 'items.contact_person',
            'phone' => 'items.phone',
            'fax' => 'items.fax',
            'email' => 'items.email',
            'country_code' => 'items.country_code',
            'account_code' => 'items.account_code',

            'created_by' => 'items.created_by',
            'created_by_name' => 'creator.name',
        ];
    }
}
