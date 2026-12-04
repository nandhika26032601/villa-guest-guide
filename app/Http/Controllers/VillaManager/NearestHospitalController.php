<?php

namespace App\Http\Controllers\VillaManager;

use App\Http\Controllers\Controller;
use App\Http\Requests\VillaManager\NearestHospitalRequest;
use App\Models\VillaManager\NearestHospital;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class NearestHospitalController extends Controller
{
    public function index(): View
    {
        $page = 'nearest-hospital';
        $title = strtoupper(__('global.nearest-hospital'));

        $hospital = NearestHospital::current();

        return view(
            'nearest-hospital.index',
            compact('page', 'title', 'hospital')
        );
    }

    public function crup(NearestHospitalRequest $request)
    {
        $attr = $request->validated();
        try {
            $attr['record_key'] = NearestHospital::KEY_MAIN;
            if ($attr['mode'] == 'edit') {
                $data = NearestHospital::findOrFail($attr['id']);
                $data->update($attr);
            } else {
                NearestHospital::create($attr);
            }
            return response()->json(__('global.saved-success'), 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json($e->getMessage(), 422);
        }
    }
}
