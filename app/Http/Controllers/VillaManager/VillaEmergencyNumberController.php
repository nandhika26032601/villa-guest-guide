<?php

namespace App\Http\Controllers\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Global\AgGridRequest;
use App\Http\Requests\VillaManager\VillaEmergencyNumberRequest;
use App\Models\VillaManager\VillaEmergencyNumber;
use Illuminate\Http\Request;
use App\Services\VillaManager\VillaEmergencyNumberDatagridService;
use Exception;
use Illuminate\Support\Facades\DB;
use Throwable;

class VillaEmergencyNumberController extends Controller
{
    public function __construct(
        protected VillaEmergencyNumberDatagridService $villaEmergencyNumberDatagridService
    ) {}

    public function index()
    {
        $page = 'villa-emergency-number';
        $title = strtoupper(__('global.villa-emergency-number'));

        return view(
            'emergency-numbers.index',
            compact('page', 'title')
        );
    }

    public function datatable(AgGridRequest $agGridRequest)
    {
        $params = AgGridHelper::parameters(
            $agGridRequest->validated()
        );

        return $this->villaEmergencyNumberDatagridService->datagrid($params);
    }

    public function crup(VillaEmergencyNumberRequest $request)
    {
        $attr = $request->validated();
        try {
            if ($attr['mode'] == 'edit') {
                $data = VillaEmergencyNumber::findOrFail($attr['id']);
                $data->update($attr);
            } else {
                VillaEmergencyNumber::create($attr);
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
        $s = VillaEmergencyNumber::find($id);
        return response()->json($s, 200);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        try {
            DB::beginTransaction();

            $data = VillaEmergencyNumber::find($id);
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
