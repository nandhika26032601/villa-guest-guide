<?php

namespace App\Http\Controllers\Admin\Tools;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HelperController;
use App\Models\Role;
use App\Models\User;
use App\Services\Auth\ExternalAuthService;
use App\Services\Hrips\HripsService;
use Carbon\Carbon;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\BadResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ToolsUserController extends Controller
{
    public function __construct(private ExternalAuthService $externalAuthService, private HripsService $hripsService) {}

    public function index(Request $request)
    {
        $page = 'admin_tools_user';
        $title = 'ADMIN ' . strtoupper(__('global.tools')) . ' ' . strtoupper(__('global.data-user'));

        return view('Admin.Tools.User.index', compact('title', 'page'));
    }

    public function data(Request $request)
    {
        $data = User::get();
        return datatables()->of($data)
            ->editColumn('role', function ($q) {
                $r = Role::selectRaw('roles.name as name, roles.description as ket')
                    ->join('model_has_roles as mhr', 'roles.id', 'mhr.role_id')
                    ->where('mhr.model_type', User::class)
                    ->where('mhr.model_id', $q->id)
                    ->get();
                $k = "";
                foreach ($r as $r) {
                    $k .= $r->ket;
                    $k .= ' ';
                }

                return $k;
            })
            ->addColumn('action', function ($q) {
                return view('includes.admin.action', [
                    'detail' => route('admin.tools.user.detail', ['id' => $q->id, 'name' => $q->name, 'locale' => app()->getLocale()]),
                    'sync' => route('admin.tools.user.sync', ['id' => $q->id, 'locale' => app()->getLocale()]),
                    'hapus' => route('admin.tools.user.hapus', ['id' => $q->id, 'locale' => app()->getLocale()]),
                ]);
            })
            ->make(true);
    }

    public function data_nik(Request $request)
    {
        return $this->hripsService->getUserHrips($request);
    }

    public function crup(Request $request)
    {
        try {
            $nik = explode('-', $request->nik);

            $x = config('hrips.url_get_employee');

            $kirim = [
                'multipart' => [
                    [
                        'name' => 'nik',
                        'contents' => $nik[0],
                    ],
                ],
            ];
            $balikan = $this->externalAuthService->sendRequest($kirim, "$x");

            if ($balikan->success == 200) {
                $u = User::onlyTrashed()->where('nik', $balikan->data->nik)->first();
                if ($u) {
                    $u->restore();
                } else {
                    $x = [];
                    $x['nik'] = $balikan->data->nik;
                    $x['rfid'] = $balikan->data->rfid;
                    $x['name'] = $balikan->data->name;
                    $x['division'] = $balikan->data->division;
                    $x['email'] = $balikan->data->email;
                    $x['last_locale'] = 'en';
                    $x['created_by'] = Auth::user()->nik;
                    $x['created_at'] = Carbon::now();
                    User::create($x);
                }

                return response()->json(__('global.saved-success'), 200);
            } else {
                return response()->json($balikan->message, 422);
            }
        } catch (Exception $e) {
            return response()->json($e->getMessage(), 422);
        }
    }

    public function sync(Request $request)
    {
        $id = $request->id;
        $u = User::where('id', $id)->first();

        try {
            $x = config('hrips.url_get_employee');


            $kirim = [
                'multipart' => [
                    [
                        'name' => 'nik',
                        'contents' => $u->nik,
                    ],
                ],
            ];
            $balikan = $this->externalAuthService->sendRequest($kirim, "$x");
            if ($balikan->success == 200) {
                User::where('id', $id)->update([
                    'rfid' => $balikan->data->rfid,
                    'name' => $balikan->data->name,
                    'division' => $balikan->data->division,
                    'email' => $balikan->data->email,
                ]);
                return response()->json(__('global.sync-success'), 200);
            } else {
                return response()->json($balikan->message, 422);
            }
        } catch (Exception $e) {
            return response()->json($e->getMessage(), 422);
        }
    }

    public function hapus(Request $request)
    {
        $id = $request->id;
        $u = User::where('id', $id)->first();
        if ($u->nik == '24011505' || $u->nik == '26032601') {
            return response()->json('DEVELOPER CANNOT DELETED', 422);
        }
        User::where('id', $id)->update([
            'deleted_at' => Carbon::now(),
        ]);
        return response()->json(__('global.delete-success'), 200);
    }

    public function detail(Request $request)
    {
        $id = $request->id;
        $name = $request->name;
        return response(['name' => $name, 'user_id' => $id], 200);
    }

    public function data_role(Request $request)
    {
        $user_id = $request->user_id;
        $data = Role::selectRaw('roles.id as id, roles.name as name, roles.description as ket')
            ->join('model_has_roles as mhr', 'roles.id', 'mhr.role_id')
            ->where('mhr.model_type', User::class)
            ->when($user_id != 0, function ($q) use ($user_id) {
                $q->where('mhr.model_id', $user_id);
            });

        return datatables()->of($data)
            ->addColumn('action', function ($data) use ($user_id) {
                return view('includes.admin.action', [
                    'hapusDetail' => route('admin.tools.user.hapus-role', ['user_id' => $user_id, 'id' => $data->id, 'locale' => app()->getLocale()]),
                ]);
            })
            ->make(true);
    }

    public function spinner(Request $request)
    {
        $user_id = $request->user_id;
        $term = trim(strtoupper($request->q));
        $data = Role::whereNotIn('id', function ($q) use ($user_id) {
            $q->select('r.id')
                ->from('roles as r')
                ->join('model_has_roles as mhr', 'r.id', 'mhr.role_id')
                ->where('mhr.model_type', User::class)
                ->when($user_id != 0, function ($q) use ($user_id) {
                    $q->where('mhr.model_id', $user_id);
                });
        })
            ->where('name', 'like', "%$term%")
            ->where('name', '!=', 'developer')
            ->orderBy('name')
            ->get();

        return $data;
    }

    public function crup_role(Request $request)
    {
        $user = User::find($request->user_id);
        if ($user->nik == '24011505') {
            return response()->json('Cannot edit role from developer master', 422);
        } else {
            $role_name = Role::find($request->role_id);
            $user->assignRole([$role_name->name]);

            return response()->json('Success', 200);
        }
    }

    public function hapus_role(Request $request)
    {
        $user_id = $request->user_id;
        $id = $request->id;
        $user = User::find($user_id);
        if ($user->nik == '24011505') {
            return response()->json('Cannot remove role developer from developer master', 422);
        } else {
            $role_name = Role::find($id);
            $roles = $user->roles()->where('id', '!=', $id)->get();
            $array = [];
            foreach ($roles as $key => $role) {
                $array[] = $role->id;
            }

            $user->removeRole($role_name->name);

            return response()->json('Success', 200);
        }
    }
}
