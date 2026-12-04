<?php

namespace App\Services\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Models\VillaManager\VillaBeverage;
use App\Models\VillaManager\VillaMeal;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;

class VillaBeverageDatagridService
{
    public function datagrid(array $params): JsonResponse
    {
        $startRow = $params['startRow'];
        $limit = $params['limit'];
        $sortModel = $params['sortModel'];
        $filterModel = $params['filterModel'];
        $search = $params['search'];

        $query = $this->baseQuery(
            isActive: $params['is_active'] ?? null,
        );

        $this->applyGlobalSearch($query, $search);

        AgGridHelper::applyFilters(
            $query,
            $filterModel,
            $this->allowedColumns()
        );

        $totalRows = (clone $query)
            ->distinct()
            ->count('beverages.id');

        AgGridHelper::applySorting(
            $query,
            $sortModel,
            $this->allowedColumns()
        );

        if (empty($sortModel)) {
            $query
                ->orderBy('beverages.sort_order')
                ->orderBy('beverages.beverage_time')
                ->orderByDesc('beverages.created_at');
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

    protected function baseQuery($isActive = null)
    {
        return VillaBeverage::query()
            ->leftJoin('users as creator', 'beverages.created_by', '=', 'creator.nik')
            ->select([
                'beverages.id',
                'beverages.key',
                'beverages.name_en',
                'beverages.name_id',
                'beverages.description_en',
                'beverages.description_id',
                'beverages.icon',
                'beverages.sort_order',
                'beverages.is_active',
                'beverages.created_at',
                'beverages.updated_at',
                'beverages.beverage_time',
                'beverages.approximate',
            ])
            ->when(
                $isActive !== null,
                fn(Builder $query) => $query
                    ->where('beverages.is_active', $isActive)
            );;
    }

    private function applyGlobalSearch(
        Builder $query,
        string $search
    ): void {
        if (trim($search) === '') {
            return;
        }

        $search = AgGridHelper::escapeLike($search);

        $query->where(function (Builder $builder) use ($search) {
            $builder
                ->where('beverages.key', 'like', "%{$search}%")
                ->orWhere('beverages.name_en', 'like', "%{$search}%")
                ->orWhere('beverages.name_id', 'like', "%{$search}%")
                ->orWhere('beverages.description_en', 'like', "%{$search}%")
                ->orWhere('beverages.description_id', 'like', "%{$search}%")
                ->orWhere('beverages.beverage_time', 'like', "%{$search}%")
                ->orWhere('creator.name', 'like', "%{$search}%");
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id'                => 'beverages.id',
            'key'               => 'beverages.key',
            'name_en'           => 'beverages.name_en',
            'name_id'           => 'beverages.name_id',
            'description_en'    => 'beverages.description_en',
            'description_id'    => 'beverages.description_id',
            'beverage_time'         => 'beverages.beverage_time',
            'approximate'       => 'beverages.approximate',
            'sort_order'        => 'beverages.sort_order',
            'is_active'         => 'beverages.is_active',
            'created_by'        => 'beverages.created_by',
            'creator_name'      => 'creator.name',
            'created_at'        => 'beverages.created_at',
            'updated_at'        => 'beverages.updated_at',
        ];
    }
}
