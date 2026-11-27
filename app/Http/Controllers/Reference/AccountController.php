<?php

namespace App\Http\Controllers\Reference;

use App\Helpers\Master\AccountHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function list(Request $request): JsonResponse
    {
        return AccountHelper::select2Response($request);
    }
}
