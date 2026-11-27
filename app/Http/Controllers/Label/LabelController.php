<?php

namespace App\Http\Controllers\Label;

use App\Http\Controllers\Controller;
use App\Http\Requests\Label\ImportLabelRequest;
use App\Http\Requests\Label\LabelRequest;
use App\Models\Label\Label;
use App\Models\Label\LabelDocument;
use App\Models\Master\Category;
use App\Models\Master\PoStatus;
use App\Services\Label\LabelService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use Codedge\Fpdf\Fpdf\Fpdf;

class LabelController extends Controller
{
    public function __construct(private LabelService $labelService) {}

    public function index()
    {
        $page = 'label';
        $title = strtoupper(__('global.label'));
        $categories = Category::select('id', 'name')->get();
        $statusesPo = PoStatus::select('id', 'name')->get();

        return view('label.index', compact('title', 'page', 'categories', 'statusesPo'));
    }

    public function datatable(Request $request)
    {
        return $this->labelService->datatables([
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
        ]);
    }

    public function import(ImportLabelRequest $request)
    {
        $file = $request->validated('excel');
        try {
            $this->labelService->storeImport($file);
            return response()->json('Import Success', 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json('Import Failed', 422);
        }
    }

    public function detail(Request $request)
    {
        $data = LabelDocument::find($request->id);
        return response()->json($data, 200);
    }

    public function detailLabel(Request $request)
    {
        $data = Label::find($request->id);
        $data->qty_po = number_format($data->qty_po, 0, ',', '.');
        return response()->json($data, 200);
    }

    public function datatableLabel(Request $request)
    {
        return $this->labelService->datatablesLabel([
            'delivery_date' => $request->delivery_date,
            'cutting_date' => $request->cutting_date,
            'label_document_id' => $request->label_document_id,
        ]);
    }

    public function crup(LabelRequest $request)
    {
        $arr = $request->validated();

        try {

            DB::transaction(function () use ($arr) {

                $form = array_merge($arr, []);

                $deliveryDateValid = Carbon::createFromFormat(
                    'Y-m-d',
                    $arr['delivery_date']
                );

                $cuttingDateValid = Carbon::createFromFormat(
                    'Y-m-d',
                    $arr['cutting_date']
                );

                if ($arr['mode'] == 'edit') {

                    $label = Label::where('id', $form['id'])->first();

                    $oldDeliveryDate = Carbon::parse($label->delivery_date)
                        ->format('Y-m-d');

                    $oldCuttingDate = Carbon::parse($label->cutting_date)
                        ->format('Y-m-d');

                    $oldNoPo = $label->no_po;

                    $newDeliveryDate = Carbon::parse($arr['delivery_date'])
                        ->format('Y-m-d');

                    $newCuttingDate = Carbon::parse($arr['cutting_date'])
                        ->format('Y-m-d');
                    $newNoPo = $arr['no_po'];

                    $isDateChanged =
                        $oldDeliveryDate != $newDeliveryDate ||
                        $oldCuttingDate != $newCuttingDate ||
                        $oldNoPo != $newNoPo;

                    /**
                     * Generate ulang jika tanggal berubah
                     */
                    if ($isDateChanged) {

                        $codeCutting = $this->labelService->generateCodeCutting(
                            $arr['no_po'],
                            $deliveryDateValid,
                            $cuttingDateValid
                        );

                        $form['code_cutting'] = $codeCutting['code_cutting'];
                        $form['order'] = $codeCutting['order'];
                    } else {

                        $form['code_cutting'] = $label->code_cutting;
                        $form['order'] = $label->order;
                    }

                    $label->update($form);
                } else {

                    $codeCutting = $this->labelService->generateCodeCutting(
                        $arr['no_po'],
                        $deliveryDateValid,
                        $cuttingDateValid
                    );

                    $form['code_cutting'] = $codeCutting['code_cutting'];
                    $form['order'] = $codeCutting['order'];

                    Label::create($form);
                }
            });
            return response()->json(__('global.saved-success'), 200);
        } catch (Throwable $e) {
            report($e);
            return response()->json($e->getMessage(), 422);
        }
        // 1719009
    }

    public function print(Request $request)
    {
        $id = $request->id;

        $label = Label::findOrFail($id);

        $pdf = new Fpdf('L', 'mm', [80, 30]);

        /**
         * Margin
         * left, top, right
         */
        $pdf->SetMargins(1, 3, 1);

        /**
         * Auto page break
         * true, bottom margin
         */
        $pdf->SetAutoPageBreak(true, 3);

        $pdf->AddPage();

        /**
         * Font
         */
        $pdf->SetFont('Arial', 'B', 16);

        /**
         * Content
         */
        $pdf->Cell(0, 5, 'No. PO ' . $label->code_cutting . ' ' . $label->statusPo->name, 1, 1, 'C');

        $pdf->Ln(1);

        // $pdf->SetFont('Arial', '', 8);

        // $pdf->Cell(20, 4, 'No PO', 1);
        // $pdf->Cell(2, 4, ':');
        // $pdf->Cell(50, 4, $label->no_po, 1, 1);

        // $pdf->Cell(20, 4, 'Code Cutting');
        // $pdf->Cell(2, 4, ':');
        // $pdf->Cell(50, 4, $label->code_cutting, 0, 1);

        // $pdf->Cell(20, 4, 'Qty PO');
        // $pdf->Cell(2, 4, ':');
        // $pdf->Cell(50, 4, number_format($label->qty_po), 0, 1);

        /**
         * Output
         */
        return response(
            $pdf->Output('S'),
            200
        )->header('Content-Type', 'application/pdf');
    }
}
