<?php

namespace App\Http\Controllers\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Helpers\MealIconHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Global\AgGridRequest;
use App\Http\Requests\VillaManager\VillaMealRequest;
use App\Models\VillaManager\VillaMeal;
use App\Services\VillaManager\VillaMealDatagridService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class VillaMealController extends Controller
{
    public function __construct(
        private readonly VillaMealDatagridService $villaMealDatagridService,
    ) {}

    public function index()
    {
        $page = 'villa-meal';
        $title = strtoupper(__('global.villa-meal'));
        $mealIcons = MealIconHelper::options();

        return view('villa-meal.index', compact('title', 'page', 'mealIcons'));
    }

    public function datatable(AgGridRequest $agGridRequest)
    {
        $params = AgGridHelper::parameters(
            $agGridRequest->validated()
        );

        return $this->villaMealDatagridService->datagrid($params);
    }

    public function crup(VillaMealRequest $request)
    {
        $attr = $request->validated();
        try {
            if ($attr['mode'] == 'edit') {
                $data = VillaMeal::findOrFail($attr['id']);
                $data->update($attr);
            } else {
                VillaMeal::create($attr);
            }
            return response()->json(__('global.saved-success'), 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json($e->getMessage(), 422);
        }
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $s = VillaMeal::find($id);
        return response()->json($s, 200);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        try {
            DB::beginTransaction();

            $data = VillaMeal::find($id);
            $data->delete();

            DB::commit();
            return response()->json(__('global.delete-success'), 200);
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            return response()->json(__('global.delete-failed'), 422);
        }
    }
}
