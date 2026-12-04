<?php

namespace App\Http\Controllers\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Helpers\MealIconHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Global\AgGridRequest;
use App\Http\Requests\VillaManager\VillaBeverageRequest;
use App\Models\VillaManager\VillaBeverage;
use App\Services\VillaManager\VillaBeverageDatagridService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class VillaBeverageController extends Controller
{
    public function __construct(
        protected VillaBeverageDatagridService $villaBeverageDatagridService
    ) {}

    public function index()
    {
        $page = 'villa-beverage';
        $title = strtoupper(__('global.villa-beverage'));


        return view(
            'villa-beverages.index',
            compact('page', 'title')
        );
    }

    public function datatable(AgGridRequest $agGridRequest)
    {
        $params = AgGridHelper::parameters(
            $agGridRequest->validated()
        );

        return $this->villaBeverageDatagridService->datagrid($params);
    }

    public function crup(VillaBeverageRequest $request)
    {
        $attr = $request->validated();
        try {
            if ($attr['mode'] == 'edit') {
                $data = VillaBeverage::findOrFail($attr['id']);
                $data->update($attr);
            } else {
                VillaBeverage::create($attr);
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
        $s = VillaBeverage::find($id);
        return response()->json($s, 200);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        try {
            DB::beginTransaction();

            $data = VillaBeverage::find($id);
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
