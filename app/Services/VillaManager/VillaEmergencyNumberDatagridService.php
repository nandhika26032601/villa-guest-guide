<?php

namespace App\Services\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Models\VillaManager\VillaEmergencyNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;

class VillaEmergencyNumberDatagridService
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
            ->count('emergency_numbers.id');

        AgGridHelper::applySorting(
            $query,
            $sortModel,
            $this->allowedColumns()
        );

        if (empty($sortModel)) {
            $query
                ->orderBy('emergency_numbers.sort_order')
                ->orderBy('emergency_numbers.beverage_time')
                ->orderByDesc('emergency_numbers.created_at');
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
        return VillaEmergencyNumber::query()
            ->select([
                'emergency_numbers.id',
                'emergency_numbers.key',
                'emergency_numbers.name_en',
                'emergency_numbers.name_id',
                'emergency_numbers.phone_number',
                // 'emergency_numbers.dial_number',
                'emergency_numbers.icon',
                'emergency_numbers.description_en',
                'emergency_numbers.description_id',
                'emergency_numbers.sort_order',
                'emergency_numbers.is_active',
                'emergency_numbers.created_at',
                'emergency_numbers.updated_at',
            ])
            ->when(
                $isActive !== null,
                fn(Builder $query) => $query
                    ->where('emergency_numbers.is_active', $isActive)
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
                ->where('emergency_numbers.key', 'like', "%{$search}%")
                ->orWhere('emergency_numbers.name_en', 'like', "%{$search}%")
                ->orWhere('emergency_numbers.name_id', 'like', "%{$search}%")
                ->orWhere('emergency_numbers.description_en', 'like', "%{$search}%")
                ->orWhere('emergency_numbers.description_id', 'like', "%{$search}%")
                ->orWhere('emergency_numbers.beverage_time', 'like', "%{$search}%")
                ->orWhere('creator.name', 'like', "%{$search}%");
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id'                => 'emergency_numbers.id',
            'key'               => 'emergency_numbers.key',
            'name_en'           => 'emergency_numbers.name_en',
            'name_id'           => 'emergency_numbers.name_id',
            'phone_number'      => 'emergency_numbers.phone_number',
            'dial_number'       => 'emergency_numbers.dial_number',
            'icon'              => 'emergency_numbers.icon',
            'description_en'    => 'emergency_numbers.description_en',
            'description_id'    => 'emergency_numbers.description_id',
            'sort_order'        => 'emergency_numbers.sort_order',
            'is_active'         => 'emergency_numbers.is_active',
            'created_by'        => 'emergency_numbers.created_by',
            'creator_name'      => 'creator.name',
            'created_at'        => 'emergency_numbers.created_at',
            'updated_at'        => 'emergency_numbers.updated_at',
        ];
    }
}
