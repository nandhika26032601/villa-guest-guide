<?php

namespace App\Http\Controllers\Admin\Tools;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HelperController;
use App\Models\Role;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class ToolsRoleController extends Controller
{

    public function index(Request $request)
    {
        $page = 'admin_tools_role';
        $title = 'ADMIN ' . strtoupper(__('global.tools')) . ' ' . strtoupper(__('global.role'));

        return view('Admin.Tools.Role.index', compact('title', 'page'));
    }

    public function data()
    {
        $data = Role::orderBy('created_at', 'DESC');
        return datatables()->of($data)
            ->addColumn('action', function ($data) {
                return view('includes.admin.action', [
                    'detail' => route('admin.tools.role.detail', ['id' => $data->id, 'name' => $data->name, 'locale' => app()->getLocale()]),
                    'edit' => route('admin.tools.role.edit', ['id' => $data->id, 'locale' => app()->getLocale()]),
                    'hapus' => route('admin.tools.role.hapus', ['id' => $data->id, 'locale' => app()->getLocale()]),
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
                if (Role::where('name', $name)->exists()) {
                    return response()->json(__('global.role-name-exists'), 422);
                }
                Role::create([
                    'name' => $name,
                    'description' => $description,
                    'created_by' => Auth::user()->nik,
                ]);
            } else {
                if (Role::where('name', $name)->where('id', '!=', $id)->exists()) {
                    return response()->json(__('global.role-name-exists'), 422);
                }
                Role::where('id', $id)->update([
                    'name' => $name,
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
        $data = Role::find($id);

        return response()->json($data, 200);
    }

    public function hapus(Request $request)
    {
        $id = $request->id;
        $role = Role::find($id);
        if ($role->name == 'developer') {
            return response()->json('CANNOT DELETE ROLE DEVELOPER', 422);
        } else {
            if ($role->users->count() > 0) {
                return response()->json(__('global.role-used'), 422);
            }
            $role = Role::findorFail($id)->delete();
            return response()->json(200);
        }
    }

    public function detail(Request $request)
    {
        $name = $request->name;
        $id = $request->id;
        return response(['name' => $name, 'role_id' => $id], 200);
    }

    public function spinner(Request $request)
    {
        $role_id = $request->role_id;
        $term = trim(strtoupper($request->q));
        $data = Permission::whereNotIn('id', function ($q) use ($role_id) {
            $q->select('p.id')
                ->from('roles as r')
                ->join('role_has_permissions as rhp', 'r.id', 'rhp.role_id')
                ->join('permissions as p', 'p.id', 'rhp.permission_id')
                ->when($role_id != 0, function ($q) use ($role_id) {
                    $q->where('r.id', $role_id);
                });
        })
            ->where('name', 'like', "%$term%")
            ->orderBy('name')
            ->get();

        return $data;
    }

    public function data_permission(Request $request)
    {
        $role_id = $request->role_id;
        $data = Role::selectRaw('p.id as id, p.name as name, p.description as ket')
            ->join('role_has_permissions as rhp', 'roles.id', 'rhp.role_id')
            ->join('permissions as p', 'p.id', 'rhp.permission_id')
            ->when($role_id != 0, function ($q) use ($role_id) {
                $q->where('roles.id', $role_id);
            })->orderBy('p.name');

        return datatables()->of($data)
            ->addColumn('action', function ($data) use ($role_id) {
                return view('includes.admin.action', [
                    'hapusDetail' => route('admin.tools.role.hapus-permission', ['role_id' => $role_id, 'id' => $data->id, 'locale' => app()->getLocale()]),
                ]);
            })
            ->make(true);
    }

    public function crup_permission(Request $request)
    {
        $role = Role::find($request->role_id);
        $role->givePermissionTo([(int) $request->permission_id]);

        return response()->json(__('global.success'), 200);
    }

    public function hapus_permission(Request $request)
    {
        $role_id = $request->role_id;
        $id = $request->id;
        $role = Role::find($role_id);
        if ($role->name == 'developer') {
            return response()->json('CANNOT DELETE PERMISSION FROM DEVELOPER', 422);
        } else {
            $permission_name = Permission::where('id', $id)->first();
            $permissions = $role->permissions()->where('permission_id', '!=', $id)->get();
            $array = [];
            foreach ($permissions as $key => $permission) {
                $array[] = $permission->id;
            }

            $role->revokePermissionTo($permission_name->name);

            return response()->json(__('global.success'), 200);
        }
    }
}
