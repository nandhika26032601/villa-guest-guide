<?php

namespace App\Services\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Models\VillaManager\VillaMeal;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;

class VillaMealDatagridService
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
            ->count('meals.id');

        AgGridHelper::applySorting(
            $query,
            $sortModel,
            $this->allowedColumns()
        );

        if (empty($sortModel)) {
            $query
                ->orderBy('meals.sort_order')
                ->orderBy('meals.meal_time')
                ->orderByDesc('meals.created_at');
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
        ?bool $isActive = null
    ): Builder {
        return VillaMeal::leftJoin(
            'users as creator',
            'creator.nik',
            '=',
            'meals.created_by'
        )
            ->select([
                'meals.id',
                'meals.key',
                'meals.name_en',
                'meals.name_id',
                'meals.description_en',
                'meals.description_id',
                'meals.meal_time',
                'meals.icon',
                'meals.approximate',
                'meals.sort_order',
                'meals.is_active',
                'meals.created_by',
                'meals.created_at',
                'meals.updated_at',
                'creator.name as creator_name',
            ])
            ->when(
                $isActive !== null,
                fn(Builder $query) => $query
                    ->where('meals.is_active', $isActive)
            );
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
                ->where('meals.key', 'like', "%{$search}%")
                ->orWhere('meals.name_en', 'like', "%{$search}%")
                ->orWhere('meals.name_id', 'like', "%{$search}%")
                ->orWhere('meals.description_en', 'like', "%{$search}%")
                ->orWhere('meals.description_id', 'like', "%{$search}%")
                ->orWhere('meals.meal_time', 'like', "%{$search}%")
                ->orWhere('creator.name', 'like', "%{$search}%");
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id'                => 'meals.id',
            'key'               => 'meals.key',
            'name_en'           => 'meals.name_en',
            'name_id'           => 'meals.name_id',
            'description_en'    => 'meals.description_en',
            'description_id'    => 'meals.description_id',
            'meal_time'         => 'meals.meal_time',
            'icon'              => 'meals.icon',
            'approximate'       => 'meals.approximate',
            'sort_order'        => 'meals.sort_order',
            'is_active'         => 'meals.is_active',
            'created_by'        => 'meals.created_by',
            'creator_name'      => 'creator.name',
            'created_at'        => 'meals.created_at',
            'updated_at'        => 'meals.updated_at',
        ];
    }
}
