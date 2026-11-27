<?php

namespace App\Http\Controllers\Reference;

use App\Helpers\Master\CountryHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function list(Request $request): JsonResponse
    {
        return CountryHelper::select2Response($request);
    }
}
