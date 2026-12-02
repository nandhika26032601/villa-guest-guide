<?php

namespace App\Http\Controllers;

use App\Helpers\UserManagement\RoleHelper;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {

        $page = 'dashboard';
        $title = 'USER ' . strtoupper(__('global.dashboard'));
        $mode = session('mode', 'user'); // default user

        // dd(
        //     auth()->user()->getAllPermissions()->pluck('name'),
        //     auth()->user()->can('MenuFindingReview'),
        //     auth()->user()->hasPermissionTo('MenuFindingReview')
        // );
        if ($mode === 'admin' && !auth()->user()->hasRole(RoleHelper::Administrator)) {
            abort(403);
        }

        if ($mode === 'admin') {
            return view('dashboard.admin', compact('title', 'page'));
        }

        return view('dashboard.user', compact('title', 'page'));
    }
}
