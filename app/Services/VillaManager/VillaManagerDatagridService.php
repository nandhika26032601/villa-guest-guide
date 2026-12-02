<?php

namespace App\Services\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Models\Master\Supplier;
use App\Models\Master\ViolationCategory;
use App\Models\VillaManager\VillaManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class VillaManagerDatagridService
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
            status: $params['status'],
            isActive: $params['is_active'] ?? null,
            isPublic: $params['is_public'] ?? null,
        );

        $this->applyGlobalSearch($query, $search);
        AgGridHelper::applyFilters($query, $filterModel, $this->allowedColumns());

        $totalRows = (clone $query)
            ->distinct()
            ->count('villa_managers.id');
        // dd($totalRows);

        AgGridHelper::applySorting($query, $sortModel, $this->allowedColumns());

        if (empty($sortModel)) {
            $query
                ->orderByDesc('villa_managers.created_at');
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
        ?string $status = null,
        ?bool $isActive = null,
        ?bool $isPublic = null
    ): Builder {
        return VillaManager::leftJoin(
            'users as creator',
            'creator.nik',
            '=',
            'villa_managers.created_by'
        )
            ->select([
                'villa_managers.id',
                'villa_managers.name',
                'villa_managers.position',
                'villa_managers.photo',
                'villa_managers.phone_number',
                'villa_managers.whatsapp_number',
                'villa_managers.email',
                'villa_managers.description',
                'villa_managers.status',
                DB::raw("DATE_FORMAT(villa_managers.status_updated_at, '%Y-%m-%d %H:%i:%s') as status_updated_at"),
                'villa_managers.is_active',
                'villa_managers.is_public',
                'villa_managers.sort_order',
                'villa_managers.created_by',
                'villa_managers.created_at',
                'villa_managers.updated_at',
                'creator.name as created_by_name',
            ])
            ->when($status !== null, function ($query) use ($status) {
                $query->where('villa_managers.status', $status);
            })
            ->when($isActive !== null, function ($query) use ($isActive) {
                $query->where('villa_managers.is_active', $isActive);
            })
            ->when($isPublic !== null, function ($query) use ($isPublic) {
                $query->where('villa_managers.is_public', $isPublic);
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
                    'villa_managers.name',
                    'like',
                    "%{$search}%"
                );
        });
    }

    private function allowedColumns(): array
    {
        return [
            'id'                => 'villa_managers.id',
            'name'              => 'villa_managers.name',
            'position'          => 'villa_managers.position',
            'photo'             => 'villa_managers.photo',
            'phone_number'      => 'villa_managers.phone_number',
            'whatsapp_number'   => 'villa_managers.whatsapp_number',
            'email'             => 'villa_managers.email',
            'description'       => 'villa_managers.description',
            'status'            => 'villa_managers.status',
            'status_updated_at' => 'villa_managers.status_updated_at',
            'is_active'         => 'villa_managers.is_active',
            'is_public'         => 'villa_managers.is_public',
            'sort_order'        => 'villa_managers.sort_order',
            'created_by'        => 'villa_managers.created_by',
            'created_by_name'   => 'creator.name',
            'created_at'        => 'villa_managers.created_at',
            'updated_at'        => 'villa_managers.updated_at',
        ];
    }
}
