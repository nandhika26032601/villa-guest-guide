<?php

namespace App\Imports\Label;

use App\Models\Label\Label;
use App\Models\Master\Category;
use App\Models\Master\PoStatus;
use App\Services\Label\LabelService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class LabelImport
{

    public function handle($filePath, $labelDocumentId): void
    {
        $spreadsheet = IOFactory::load($filePath);

        $rows = $spreadsheet
            ->getActiveSheet()
            ->toArray();

        $first = true;

        foreach ($rows as $row) {

            // skip header
            if ($first) {
                $first = false;
                continue;
            }

            if (empty(array_filter([
                $row[0],
                $row[1],
                $row[2],
                $row[3],
                $row[4],
                $row[5],
                $row[6],
                $row[7],
            ]))) {
                continue;
            }

            $categoryName = strtoupper($row[0]);
            $statusPoName = strtoupper($row[1]);
            $deliveryDate = $row[2];
            $cuttingDate = $row[3];
            $itemDesc = strtoupper($row[4]);
            $noPo = $row[5];
            $qtyPo = (int) $row[6];
            $codeFabric = $row[7];

            $validateDate = function ($date, $format = 'Y-m-d') {

                $date = trim($date);

                return
                    Carbon::hasFormat($date, $format) &&
                    Carbon::createFromFormat($format, $date)->format($format) === $date;
            };

            if (
                !$validateDate($row[2]) ||
                !$validateDate($row[3])
            ) {
                continue;
            }

            // data tervalidasi
            $category = Category::where('name', $categoryName)->first();

            if (!$category) {
                continue;
            }

            $categoryId = $category->id;

            $statusPo = PoStatus::where('name', $statusPoName)->first();

            if (!$statusPo) {
                continue;
            }

            $statusPoId = $statusPo->id;

            $deliveryDateValid = Carbon::createFromFormat('Y-m-d', $deliveryDate);
            $cuttingDateValid = Carbon::createFromFormat('Y-m-d', $cuttingDate);

            // code cutting
            $labelService = app(LabelService::class);
            $codeCutting = $labelService->generateCodeCutting(
                $noPo,
                $deliveryDateValid,
                $cuttingDateValid
            );

            Label::firstOrCreate(
                [
                    'no_po' => trim($noPo),
                    'code_fabric' => trim($codeFabric),
                    'category_id' => $categoryId,
                    'po_status_id' => $statusPoId,
                    'delivery_date' => $deliveryDateValid->format('Y-m-d'),
                    'cutting_date' => $cuttingDateValid->format('Y-m-d'),
                    'item_desc' => trim($itemDesc),
                    'qty_po' => (int) $qtyPo,
                ],
                [
                    'label_document_id' => $labelDocumentId,
                    'code_cutting' => $codeCutting['code_cutting'],
                    'order' => $codeCutting['order'],
                ]
            );
        }
    }
}
