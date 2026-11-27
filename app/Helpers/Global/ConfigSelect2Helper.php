<?php

namespace App\Helpers\Global;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConfigSelect2Helper
{
    /**
     * Mengubah array associative menjadi response Select2.
     *
     * Contoh array:
     * [
     *     'ID' => 'Indonesia',
     *     'MY' => 'Malaysia',
     * ]
     */
    public static function response(
        Request $request,
        array $items,
        int $perPage = 20,
        bool $showCode = true
    ): JsonResponse {
        $search = mb_strtolower(
            trim((string) $request->input('q', ''))
        );

        $page = max(
            (int) $request->input('page', 1),
            1
        );

        $collection = collect($items)
            ->filter(function ($name, $code) use ($search) {
                if ($search === '') {
                    return true;
                }

                return str_contains(
                    mb_strtolower((string) $code),
                    $search
                ) || str_contains(
                    mb_strtolower((string) $name),
                    $search
                );
            })
            ->map(function ($name, $code) use ($showCode) {
                return [
                    'id' => $code,
                    'code' => $code,
                    'name' => $name,
                    'text' => $showCode
                        ? "{$code} - {$name}"
                        : $name,
                ];
            })
            ->sortBy('name')
            ->values();

        $total = $collection->count();

        return response()->json([
            'results' => $collection
                ->forPage($page, $perPage)
                ->values(),

            'pagination' => [
                'more' => ($page * $perPage) < $total,
            ],
        ]);
    }
}
