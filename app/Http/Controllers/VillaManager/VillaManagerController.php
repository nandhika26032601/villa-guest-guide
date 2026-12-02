<?php

namespace App\Http\Controllers\VillaManager;

use App\Helpers\Global\AgGridHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Global\AgGridRequest;
use App\Http\Requests\VillaManager\VillaManagerRequest;
use App\Models\VillaManager\VillaManager;
use App\Services\VillaManager\VillaManagerDatagridService;
use App\Services\VillaManager\VillaManagerService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use Codedge\Fpdf\Fpdf\Fpdf;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class VillaManagerController extends Controller
{
    public function __construct(
        private VillaManagerService $villaManagerService,
        private readonly VillaManagerDatagridService $villaManagerDatagridService
    ) {}

    public function index()
    {
        $page = 'villa-manager';
        $title = strtoupper(__('global.villa-manager'));

        return view('villa-manager.index', compact('title', 'page'));
    }

    public function datatable(AgGridRequest $agGridRequest)
    {
        $params = AgGridHelper::parameters(
            $agGridRequest->validated()
        );

        return $this->villaManagerDatagridService->datagrid($params);
    }

    public function crup(VillaManagerRequest $request)
    {
        $validated = $request->validated();

        $managerData = Arr::except($validated, [
            'id',
            'mode',
            'shifts',
        ]);

        $shifts = $validated['shifts'];
        try {
            $manager = DB::transaction(function () use ($request, $validated) {

                $userNik = auth()->user()->nik;

                $data = Arr::except($validated, ['shifts']);

                $data['sort_order'] = $data['sort_order'] ?? 0;

                // Ensure consistency between status and active flag.
                if (
                    !$data['is_active'] ||
                    $data['status'] === VillaManager::STATUS_INACTIVE
                ) {
                    $data['is_active'] = false;
                    $data['status'] = VillaManager::STATUS_INACTIVE;
                }

                if ($request->filled('id') && $validated['mode'] !== 'add') {

                    $manager = VillaManager::findOrFail(
                        $request->id
                    );

                    if ($manager->status !== $data['status']) {
                        $data['status_updated_at'] = now();
                    }

                    $data['updated_by'] = $userNik;

                    $manager->update($data);
                } else {

                    $data['created_by'] = $userNik;
                    $data['status_updated_at'] = now();

                    $manager = VillaManager::create($data);
                }

                $this->villaManagerService->saveShifts(
                    $manager,
                    $validated['shifts'],
                    $userNik
                );

                return $manager;
            });

            // Synchronize duty status after successful commit.
            $this->villaManagerService->syncStatus();
            return response()->json(__('global.saved-success'), 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json($e->getMessage(), 422);
        }
    }

    public function edit(Request $request)
    {
        $manager = VillaManager::findOrFail($request->id);
        $data = $manager->toArray();
        $data['shifts'] = app(VillaManagerService::class)
            ->getGroupedShifts($manager);

        return response()->json($data);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        try {
            DB::beginTransaction();

            $data = VillaManager::find($id);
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
