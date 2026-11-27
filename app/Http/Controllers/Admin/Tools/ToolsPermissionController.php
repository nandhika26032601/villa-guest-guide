<?php

namespace App\Http\Controllers\Admin\Tools;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HelperController;
use App\Models\Permission;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ToolsPermissionController extends Controller
{
    public function index(Request $request)
    {
        $page = 'admin_tools_permission';
        $title = 'ADMIN ' . strtoupper(__('global.tools') . ' ' . strtoupper(__('global.permission')));

        return view('Admin.Tools.Permission.index', compact('title', 'page'));
    }

    public function data()
    {
        $data = Permission::orderBy('updated_at', 'DESC');
        return datatables()->of($data)
            ->addColumn('action', function ($data) {
                return view('includes.admin.action', [
                    'edit' => route('admin.tools.permission.edit', ['id' => $data->id, 'locale' => app()->getLocale()]),
                    'hapus' => route('admin.tools.permission.hapus', ['id' => $data->id, 'locale' => app()->getLocale()]),
                ]);
            })
            ->make(true);
    }

    public function crup(Request $request)
    {
        $id = $request->id;
        $name = strtolower(trim($request->name));
        $description = ucwords(trim($request->description));
        try {
            DB::beginTransaction();
            if ($id == 0) {
                if (Permission::where('name', $name)->exists()) {
                    return response()->json(__('global.permission-name-exists'), 422);
                }
                Permission::create([
                    'name' => $name,
                    'display_name' => $name,
                    'description' => $description,
                    'created_by' => Auth::user()->nik,
                ]);
            } else {
                if (Permission::where('name', $name)->where('id', '!=', $id)->exists()) {
                    return response()->json(__('global.permission-name-exists'), 422);
                }
                Permission::where('id', $id)->update([
                    'name' => $name,
                    'display_name' => $name,
                    'description' => $description,
                    'updated_by' => Auth::user()->nik,
                ]);
            }
            DB::commit();
            return response()->json(__('global.saved-success'), 200);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json($e->getMessage(), 422);
        }
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $data = Permission::find($id);

        return response()->json($data, 200);
    }

    public function hapus(Request $request)
    {
        $id = $request->id;
        $permission = Permission::findOrFail($id);
        $roles = $permission->roles;
        if ($roles->isNotEmpty()) {
            return response()->json(__('global.permission-used'), 422);
        }
        $permission = Permission::findorFail($id)->delete();

        return response()->json(200);
    }
}
