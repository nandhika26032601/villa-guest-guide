<?php

namespace App\Http\Controllers\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Global\AgGridRequest;
use App\Http\Requests\VillaManager\VillaWifiRequest;
use App\Models\VillaManager\VillaWifi;
use Illuminate\Http\Request;
use App\Services\VillaManager\VillaWifiDatagridService;
use Exception;
use Illuminate\Support\Facades\DB;
use Throwable;

class VillaWifisController extends Controller
{
    public function __construct(
        private readonly VillaWifiDatagridService $villaWifiDatagridService,
    ) {}

    public function index()
    {
        $page = 'villa-wifis';
        $title = strtoupper(__('global.villa-wifis'));
        return view('villa-wifis.index', compact('title', 'page'));
    }

    public function datatable(AgGridRequest $agGridRequest)
    {
        $params = AgGridHelper::parameters(
            $agGridRequest->validated()
        );

        return $this->villaWifiDatagridService->datagrid($params);
    }

    public function crup(VillaWifiRequest $request)
    {
        $attr = $request->validated();
        try {
            if ($attr['mode'] == 'edit') {
                $data = VillaWifi::findOrFail($attr['id']);
                if (!isset($attr['password']) && empty($attr['password'])) {
                    unset($attr['password']);
                }
                $data->update($attr);
            } else {
                VillaWifi::create($attr);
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
        $s = VillaWifi::find($id);
        return response()->json($s, 200);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        try {
            DB::beginTransaction();

            $data = VillaWifi::find($id);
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
