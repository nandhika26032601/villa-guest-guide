<?php

namespace App\Http\Controllers\Master;

use App\Helpers\Global\AgGridHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Global\AgGridRequest;
use App\Http\Requests\Master\SupplierRequest;
use App\Models\Master\Supplier;
use App\Services\Master\SupplierService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class SupplierController extends Controller
{
    public function __construct(
        private SupplierService $supplierService,
    ) {}

    public function index()
    {
        $page = 'admin_master_supplier';
        $title = strtoupper(__('global.supplier'));

        return view('master.supplier.index', compact('title', 'page'));
    }

    public function datatable(AgGridRequest $agGridRequest)
    {
        $params = AgGridHelper::parameters(
            $agGridRequest->validated()
        );

        return $this->supplierService->datagrid($params);
    }

    public function crup(SupplierRequest $request)
    {
        $attr = $request->validated();
        $form = array_merge($attr, [
            'created_by' => Auth::user()->nik,
        ]);
        try {
            if ($attr['mode'] == 'edit') {

                $data = Supplier::findOrFail($attr['id']);
                $data->update($attr);
            } else {
                Supplier::create($form);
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
        $s = Supplier::find($id);
        return response()->json($s, 200);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        try {
            DB::beginTransaction();

            $data = Supplier::find($id);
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
