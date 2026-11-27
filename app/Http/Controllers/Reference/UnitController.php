<?php

namespace App\Http\Controllers\Reference;

use App\Helpers\Master\CategoryHelper;
use App\Helpers\Master\CountryHelper;
use App\Helpers\Master\UnitHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function list(Request $request): JsonResponse
    {
        return UnitHelper::select2Response($request);
    }
}
