<?php

namespace App\Http\Controllers\Master\Bom;

use App\Helpers\Global\AgGridHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Global\AgGridRequest;
use App\Http\Requests\Master\Bom\BomDetailRequest;
use App\Http\Requests\Master\Bom\BomRequest;
use App\Models\Master\Bom\Bom;
use App\Models\Master\Bom\BomDetail;
use App\Models\Master\Item;
use App\Services\Master\Bom\BomDetailService;
use App\Services\Master\Bom\BomService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class BomDetailController extends Controller
{
    public function __construct(
        private BomDetailService $bomDetailService,
    ) {}

    public function index()
    {
        $page = 'admin_master_bom';
        $title = strtoupper(__('global.bom'));

        return view('master.bom.index', compact('title', 'page'));
    }

    public function datatable(AgGridRequest $agGridRequest)
    {
        $params = AgGridHelper::parameters(
            $agGridRequest->validated()
        );

        return $this->bomDetailService->datagrid($params);
    }

    public function crup(BomDetailRequest $request)
    {
        $attr = $request->validated();
        $form = array_merge($attr, [
            'created_by' => Auth::user()->nik,
        ]);

        $consumptionPerPcs = (float) str_replace(
            ',',
            '.',
            str_replace('.', '', $attr['consumption_per_pcs'])
        );

        try {
            $item = Item::where('id', $attr['item_id'])->first();
            $form['unit_code'] = $item->unit_code;
            $form['consumption'] = $consumptionPerPcs;
            if ($attr['mode'] == 'edit') {
                $data = BomDetail::findOrFail($attr['id']);
                $data->update($form);
            } else {
                BomDetail::create($form);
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
        $s = BomDetail::with('item')->find($id);
        $s->consumption = number_format($s->consumption, 2, ',', '.');
        return response()->json($s, 200);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        try {
            DB::beginTransaction();

            $data = BomDetail::find($id);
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
