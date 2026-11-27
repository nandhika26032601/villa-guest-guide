<?php

namespace App\Http\Controllers\Master;

use App\Helpers\Global\AgGridHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Global\AgGridRequest;
use App\Http\Requests\Master\ItemRequest;
use App\Models\Master\Item;
use App\Services\Master\ItemService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class ItemController extends Controller
{
    public function __construct(
        private ItemService $itemService,
    ) {}

    public function index()
    {
        $page = 'admin_master_item';
        $title = strtoupper(__('global.item'));

        return view('master.item.index', compact('title', 'page'));
    }

    public function datatable(AgGridRequest $agGridRequest)
    {
        $params = AgGridHelper::parameters(
            $agGridRequest->validated()
        );

        return $this->itemService->datagrid($params);
    }

    public function crup(ItemRequest $request)
    {
        $attr = $request->validated();
        $form = array_merge($attr, [
            'created_by' => Auth::user()->nik,
        ]);
        try {
            if ($attr['mode'] == 'edit') {
                $data = Item::findOrFail($attr['id']);
                $data->update($attr);
            } else {
                Item::create($form);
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
        $s = Item::find($id);
        return response()->json($s, 200);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        try {
            DB::beginTransaction();

            $data = Item::find($id);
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
