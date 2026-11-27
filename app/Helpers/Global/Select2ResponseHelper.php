<?php

namespace App\Helpers\Global;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Select2ResponseHelper
{
    public static function select2Response(
        Request $request,
        Builder $query,
        array $searchColumns,
        callable $textFormatter,
        int $perPage = 20
    ): JsonResponse {
        /*
     * Digunakan untuk menampilkan selected option saat edit.
     */
        if ($request->filled('id')) {
            $item = (clone $query)->find($request->input('id'));

            return response()->json([
                'results' => $item
                    ? [[
                        'id' => $item->id,
                        'text' => trim($textFormatter($item)),
                    ]]
                    : [],

                'pagination' => [
                    'more' => false,
                ],
            ]);
        }

        $search = trim((string) $request->input('q', ''));
        $page = max((int) $request->input('page', 1), 1);

        $query->when(
            $search !== '',
            function (Builder $query) use (
                $search,
                $searchColumns
            ) {
                $query->where(function (Builder $builder) use (
                    $search,
                    $searchColumns
                ) {
                    foreach ($searchColumns as $index => $column) {
                        $method = $index === 0
                            ? 'where'
                            : 'orWhere';

                        $builder->{$method}(
                            $column,
                            'like',
                            "%{$search}%"
                        );
                    }
                });
            }
        );

        $data = $query->paginate(
            $perPage,
            ['*'],
            'page',
            $page
        );

        return response()->json([
            'results' => collect($data->items())
                ->map(function ($item) use ($textFormatter) {
                    return [
                        'id' => $item->id,
                        'text' => trim($textFormatter($item)),
                    ];
                })
                ->values()
                ->all(),

            'pagination' => [
                'more' => $data->hasMorePages(),
            ],
        ]);
    }
}
