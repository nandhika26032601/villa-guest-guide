<?php

namespace App\Http\Controllers\Reference;

use App\Helpers\Master\CategoryHelper;
use App\Helpers\Master\CountryHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function list(Request $request): JsonResponse
    {
        return CategoryHelper::select2Response($request);
    }
}
