<?php

namespace App\Helpers\Global;

use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;

class AgGridHelper
{
    public static function parameters(
        array $request,
        int $defaultLimit = 100,
        int $maximumLimit = 500
    ): array {
        $startRow = max(
            (int) data_get($request, 'startRow', 0),
            0
        );

        $endRow = max(
            (int) data_get(
                $request,
                'endRow',
                $startRow + $defaultLimit
            ),
            $startRow + 1
        );

        $limit = min(
            max($endRow - $startRow, 1),
            $maximumLimit
        );

        return [
            'startRow' => $startRow,
            'endRow' => $endRow,
            'limit' => $limit,
            'sortModel' => data_get($request, 'sortModel', []),
            'filterModel' => data_get($request, 'filterModel', []),
            'search' => trim(
                (string) data_get($request, 'search', '')
            ),
            'tahun' => data_get($request, 'tahun', null),
            'bulan' => data_get($request, 'bulan', null),
            'status' => data_get($request, 'status', null),
            'category_id' => data_get($request, 'category_id', null),
            'id' => data_get($request, 'id', null),
        ];
    }

    public static function response(
        iterable $rows,
        int $totalRows
    ): JsonResponse {
        return response()->json([
            'rows' => $rows,
            'lastRow' => $totalRows,
        ]);
    }

    public static function applySorting(
        Builder $query,
        array $sortModel,
        array $allowedColumns
    ): void {
        /*
     * Gunakan whitelist untuk mencegah SQL injection.
     */
        $appliedColumns = [];

        foreach ($sortModel as $sort) {
            $columnId = $sort['colId'] ?? null;
            $direction = strtolower($sort['sort'] ?? 'asc');

            if (!isset($allowedColumns[$columnId])) {
                continue;
            }

            if (!in_array($direction, ['asc', 'desc'], true)) {
                $direction = 'asc';
            }

            $column = $allowedColumns[$columnId];

            $query->orderBy($column, $direction);

            $appliedColumns[] = $column;
        }


        if (!empty($sortModel)) {
            $fallbackColumn = $allowedColumns['created_at']
                ?? $allowedColumns['id']
                ?? null;

            if (
                $fallbackColumn !== null &&
                !in_array($fallbackColumn, $appliedColumns, true)
            ) {
                $query->orderByDesc($fallbackColumn);
            }
        }
    }


    public static function applyFilters(
        Builder $query,
        array $filterModel,
        array $allowedColumns
    ): void {
        foreach ($filterModel as $field => $filter) {
            if (!isset($allowedColumns[$field])) {
                continue;
            }

            $column = $allowedColumns[$field];
            $filterType = $filter['filterType'] ?? 'text';

            if ($filterType === 'multi') {
                self::applyMultiFilter(
                    $query,
                    $column,
                    $filter['filterModels'] ?? []
                );

                continue;
            }

            if (
                isset($filter['operator']) &&
                isset($filter['conditions'])
            ) {
                self::applyCombinedFilter(
                    $query,
                    $column,
                    $filter
                );

                continue;
            }

            self::applySingleFilter(
                $query,
                $column,
                $filter
            );
        }
    }

    private static function applyMultiFilter(
        Builder $query,
        string $column,
        array $filterModels
    ): void {
        foreach ($filterModels as $filter) {
            if (!$filter) {
                continue;
            }

            self::applySingleFilter(
                $query,
                $column,
                $filter
            );
        }
    }

    private static function applyCombinedFilter(
        Builder $query,
        string $column,
        array $filter
    ): void {
        $operator = strtoupper($filter['operator'] ?? 'AND');
        $conditions = array_filter($filter['conditions'] ?? []);

        if (empty($conditions)) {
            return;
        }

        $query->where(function (Builder $builder) use (
            $column,
            $conditions,
            $operator
        ) {
            foreach ($conditions as $index => $condition) {
                $boolean = $index === 0 || $operator === 'AND'
                    ? 'and'
                    : 'or';

                $builder->where(function (Builder $nested) use (
                    $column,
                    $condition
                ) {
                    self::applySingleFilter(
                        $nested,
                        $column,
                        $condition
                    );
                }, null, null, $boolean);
            }
        });
    }

    private static function applySingleFilter(
        Builder $query,
        string $column,
        array $filter
    ): void {
        $filterType = $filter['filterType'] ?? 'text';

        match ($filterType) {
            'text' => self::applyTextFilter(
                $query,
                $column,
                $filter
            ),

            'number' => self::applyNumberFilter(
                $query,
                $column,
                $filter
            ),

            'date' => self::applyDateFilter(
                $query,
                $column,
                $filter
            ),

            'set' => self::applySetFilter(
                $query,
                $column,
                $filter
            ),

            default => null,
        };
    }

    private static function applyTextFilter(
        Builder $query,
        string $column,
        array $filter
    ): void {
        $type = $filter['type'] ?? 'contains';
        $value = trim((string) ($filter['filter'] ?? ''));

        if (
            $value === '' &&
            !in_array($type, ['blank', 'notBlank'], true)
        ) {
            return;
        }

        $escapedValue = self::escapeLike($value);

        match ($type) {
            'equals' => $query->where($column, '=', $value),

            'notEqual' => $query->where($column, '!=', $value),

            'contains' => $query->where(
                $column,
                'like',
                "%{$escapedValue}%"
            ),

            'notContains' => $query->where(
                $column,
                'not like',
                "%{$escapedValue}%"
            ),

            'startsWith' => $query->where(
                $column,
                'like',
                "{$escapedValue}%"
            ),

            'endsWith' => $query->where(
                $column,
                'like',
                "%{$escapedValue}"
            ),

            'blank' => $query->where(function (Builder $builder) use ($column) {
                $builder
                    ->whereNull($column)
                    ->orWhere($column, '');
            }),

            'notBlank' => $query
                ->whereNotNull($column)
                ->where($column, '!=', ''),

            default => null,
        };
    }

    private static function applyNumberFilter(
        Builder $query,
        string $column,
        array $filter
    ): void {
        $type = $filter['type'] ?? 'equals';
        $value = $filter['filter'] ?? null;
        $valueTo = $filter['filterTo'] ?? null;

        if (
            $value === null &&
            !in_array($type, ['blank', 'notBlank'], true)
        ) {
            return;
        }

        match ($type) {
            'equals' => $query->where($column, '=', $value),

            'notEqual' => $query->where($column, '!=', $value),

            'lessThan' => $query->where($column, '<', $value),

            'lessThanOrEqual' => $query->where(
                $column,
                '<=',
                $value
            ),

            'greaterThan' => $query->where(
                $column,
                '>',
                $value
            ),

            'greaterThanOrEqual' => $query->where(
                $column,
                '>=',
                $value
            ),

            'inRange' => $valueTo !== null
                ? $query->whereBetween(
                    $column,
                    [$value, $valueTo]
                )
                : null,

            'blank' => $query->whereNull($column),

            'notBlank' => $query->whereNotNull($column),

            default => null,
        };
    }

    private static function applyDateFilter(
        Builder $query,
        string $column,
        array $filter
    ): void {
        $type = $filter['type'] ?? 'equals';
        $dateFrom = $filter['dateFrom'] ?? null;
        $dateTo = $filter['dateTo'] ?? null;

        if (
            !$dateFrom &&
            !in_array($type, ['blank', 'notBlank'], true)
        ) {
            return;
        }

        /*
         * AG Grid kadang mengirim:
         * 2026-07-16 00:00:00
         *
         * Untuk whereDate, ambil bagian tanggalnya saja.
         */
        $dateFrom = $dateFrom
            ? substr($dateFrom, 0, 10)
            : null;

        $dateTo = $dateTo
            ? substr($dateTo, 0, 10)
            : null;

        match ($type) {
            'equals' => $query->whereDate(
                $column,
                '=',
                $dateFrom
            ),

            'notEqual' => $query->whereDate(
                $column,
                '!=',
                $dateFrom
            ),

            'lessThan' => $query->whereDate(
                $column,
                '<',
                $dateFrom
            ),

            'greaterThan' => $query->whereDate(
                $column,
                '>',
                $dateFrom
            ),

            'inRange' => $dateTo
                ? $query
                ->whereDate($column, '>=', $dateFrom)
                ->whereDate($column, '<=', $dateTo)
                : null,

            'blank' => $query->whereNull($column),

            'notBlank' => $query->whereNotNull($column),

            default => null,
        };
    }

    private static function applySetFilter(
        Builder $query,
        string $column,
        array $filter
    ): void {
        $values = $filter['values'] ?? [];

        if (empty($values)) {
            return;
        }

        $query->whereIn($column, $values);
    }

    public static function escapeLike(string $value): string
    {
        return addcslashes($value, '%_\\');
    }
}
