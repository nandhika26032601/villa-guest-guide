<?php

namespace App\Services\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Models\VillaManager\VillaWifi;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class VillaWifiDatagridService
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
            isActive: $params['is_active'] ?? null,
            isPublic: $params['is_public'] ?? null,
        );

        $this->applyGlobalSearch($query, $search);
        AgGridHelper::applyFilters($query, $filterModel, $this->allowedColumns());

        $totalRows = (clone $query)
            ->distinct()
            ->count('villa_wifis.id');
        // dd($totalRows);

        AgGridHelper::applySorting($query, $sortModel, $this->allowedColumns());

        if (empty($sortModel)) {
            $query
                ->orderByDesc('villa_wifis.created_at');
        }

        $rows = $query
            ->offset($startRow)
            ->limit($limit)
            ->get();

        // dd($rows);

        return AgGridHelper::response(
            $rows,
            $totalRows
        );
    }

    private function baseQuery(
        ?bool $isActive = null,
        ?bool $isPublic = null
    ): Builder {
        return VillaWifi::leftJoin(
            'users as creator',
            'creator.nik',
            '=',
            'villa_wifis.created_by'
        )
            ->select([
                'villa_wifis.id',
                'villa_wifis.ssid',
                'villa_wifis.password',
                'villa_wifis.is_active',
                'villa_wifis.sort_order',
                'villa_wifis.created_by',
                'villa_wifis.created_at',
                'villa_wifis.updated_at',
                'villa_wifis.connection_type',
                'creator.name as created_by_name',
            ])
            ->when($isActive !== null, function ($query) use ($isActive) {
                $query->where('villa_wifis.is_active', $isActive);
            })
            ->when($isPublic !== null, function ($query) use ($isPublic) {
                $query->where('villa_wifis.is_public', $isPublic);
            });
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
                    'villa_wifis.ssid',
                    'like',
                    "%{$search}%"
                );
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id'                => 'villa_wifis.id',
            'ssid'              => 'villa_wifis.ssid',
            'password'          => 'villa_wifis.password',
            'is_active'         => 'villa_wifis.is_active',
            'sort_order'        => 'villa_wifis.sort_order',
            'created_by'        => 'villa_wifis.created_by',
            'connection_type' => 'villa_wifis.connection_type',
        ];
    }
}
