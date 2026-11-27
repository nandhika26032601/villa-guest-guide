<?php

namespace Database\Seeders;

use App\Helpers\UserManagement\PermissionHelper;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['id' => PermissionHelper::MenuDashboard, 'name' => PermissionHelper::MenuDashboardText, 'description' => 'Dashboard'],
            ['id' => PermissionHelper::MenuDataMaster, 'name' => PermissionHelper::MenuDataMasterText, 'description' => 'Data Master'],
            ['id' => PermissionHelper::MenuUserManagement, 'name' => PermissionHelper::MenuUserManagementText, 'description' => 'User Management'],
            ['id' => PermissionHelper::MenuActivityLog, 'name' => PermissionHelper::MenuActivityLogText, 'description' => 'Activity Log'],

            ['id' => PermissionHelper::MenuMasterPemasok, 'name' => PermissionHelper::MenuMasterPemasokText, 'description' => 'Pengaturan Pemasok'],
            ['id' => PermissionHelper::MenuMasterPelanggan, 'name' => PermissionHelper::MenuMasterPelangganText, 'description' => 'Pengaturan Pelanggan'],
            ['id' => PermissionHelper::MenuMasterBarang, 'name' => PermissionHelper::MenuMasterBarangText, 'description' => 'Pengaturan Barang'],
            ['id' => PermissionHelper::MenuMasterBom, 'name' => PermissionHelper::MenuMasterBomText, 'description' => 'Pengaturan Bahan Baku'],
            ['id' => PermissionHelper::MenuMdPerformaInvoice, 'name' => PermissionHelper::MenuMdPerformaInvoiceText, 'description' => 'Performa Invoice'],
            ['id' => PermissionHelper::MenuMdPrf, 'name' => PermissionHelper::MenuMdPrfText, 'description' => 'Purchase Request Form'],
            ['id' => PermissionHelper::MenuMdPrfApproval, 'name' => PermissionHelper::MenuMdPrfApprovalText, 'description' => 'PRF Approval'],
            ['id' => PermissionHelper::MenuMdSga, 'name' => PermissionHelper::MenuMdSgaText, 'description' => 'Perencanaan Produksi (SGA)'],
            ['id' => PermissionHelper::MenuMdApproveSga, 'name' => PermissionHelper::MenuMdApproveSgaText, 'description' => 'SGA Approval'],
            ['id' => PermissionHelper::MenuMdDeliveryApproval, 'name' => PermissionHelper::MenuMdDeliveryApprovalText, 'description' => 'Delivery Approval'],
            ['id' => PermissionHelper::MenuPurchasePoRequest, 'name' => PermissionHelper::MenuPurchasePoRequestText, 'description' => 'Purchase Order Request'],
            ['id' => PermissionHelper::MenuPurchasePoForecast, 'name' => PermissionHelper::MenuPurchasePoForecastText, 'description' => 'Purchase Order Forecast'],
            ['id' => PermissionHelper::MenuPurchasePoReceive, 'name' => PermissionHelper::MenuPurchasePoReceiveText, 'description' => 'Purchase Order Receive'],
            ['id' => PermissionHelper::MenuPurchaseCekPesananPembelian, 'name' => PermissionHelper::MenuPurchaseCekPesananPembelianText, 'description' => 'Cek Pesanan Pembelian'],

            ['id' => PermissionHelper::MenuEximBcMasuk23, 'name' => PermissionHelper::MenuEximBcMasuk23Text, 'description' => 'BC 2.3 (Masuk)'],
            ['id' => PermissionHelper::MenuEximBcMasuk262, 'name' => PermissionHelper::MenuEximBcMasuk262Text, 'description' => 'BC 2.6.2 (Masuk)'],
            ['id' => PermissionHelper::MenuEximBcMasuk27, 'name' => PermissionHelper::MenuEximBcMasuk27Text, 'description' => 'BC 2.7 (Masuk)'],
            ['id' => PermissionHelper::MenuEximBcMasuk40, 'name' => PermissionHelper::MenuEximBcMasuk40Text, 'description' => 'BC 4.0 (Masuk)'],

            ['id' => PermissionHelper::MenuEximBcKeluar30, 'name' => PermissionHelper::MenuEximBcKeluar30Text, 'description' => 'BC 3.0 (Keluar)'],
            ['id' => PermissionHelper::MenuEximBcKeluar261, 'name' => PermissionHelper::MenuEximBcKeluar261Text, 'description' => 'BC 2.6.1 (Keluar)'],
            ['id' => PermissionHelper::MenuEximBcKeluar27, 'name' => PermissionHelper::MenuEximBcKeluar27Text, 'description' => 'BC 2.7 (Keluar)'],
            ['id' => PermissionHelper::MenuEximBcKeluar41, 'name' => PermissionHelper::MenuEximBcKeluar41Text, 'description' => 'BC 4.1 (Keluar)'],
            ['id' => PermissionHelper::MenuEximBcKeluar25, 'name' => PermissionHelper::MenuEximBcKeluar25Text, 'description' => 'BC 2.5 (Keluar)'],

            ['id' => PermissionHelper::MenuWhMaterialPenerimaanBarang, 'name' => PermissionHelper::MenuWhMaterialPenerimaanBarangText, 'description' => 'Penerimaan Barang'],
            ['id' => PermissionHelper::MenuWhMaterialMis, 'name' => PermissionHelper::MenuWhMaterialMisText, 'description' => 'Material Issued (MIS)'],
            ['id' => PermissionHelper::MenuWhMaterialRejectMaterial, 'name' => PermissionHelper::MenuWhMaterialRejectMaterialText, 'description' => 'Reject Material'],
            ['id' => PermissionHelper::MenuWhMaterialKartuStockBahanBaku, 'name' => PermissionHelper::MenuWhMaterialKartuStockBahanBakuText, 'description' => 'Kartu Stock Bahan Baku'],
            ['id' => PermissionHelper::MenuWhMaterialKartuStockBahanReject, 'name' => PermissionHelper::MenuWhMaterialKartuStockBahanRejectText, 'description' => 'Kartu Stock Material Reject'],

            ['id' => PermissionHelper::MenuProdOrderBahanBaku, 'name' => PermissionHelper::MenuProdOrderBahanBakuText, 'description' => 'Order Bahan Baku'],
            ['id' => PermissionHelper::MenuProdReturKeGudang, 'name' => PermissionHelper::MenuProdReturKeGudangText, 'description' => 'Retur ke Gudang'],
            ['id' => PermissionHelper::MenuProdCuttingFabric, 'name' => PermissionHelper::MenuProdCuttingFabricText, 'description' => 'Cutting Fabric'],
            ['id' => PermissionHelper::MenuProdSewing, 'name' => PermissionHelper::MenuProdSewingText, 'description' => 'Sewing'],
            ['id' => PermissionHelper::MenuProdRejectBarangJadi, 'name' => PermissionHelper::MenuProdRejectBarangJadiText, 'description' => 'Reject Barang Jadi'],
            ['id' => PermissionHelper::MenuProdFinishing, 'name' => PermissionHelper::MenuProdFinishingText, 'description' => 'Finishing'],
            ['id' => PermissionHelper::MenuProdPacking, 'name' => PermissionHelper::MenuProdPackingText, 'description' => 'Packing'],
            ['id' => PermissionHelper::MenuProdLacakWip, 'name' => PermissionHelper::MenuProdLacakWipText, 'description' => 'Lacak WIP'],
            ['id' => PermissionHelper::MenuProdProductionConfirmation, 'name' => PermissionHelper::MenuProdProductionConfirmationText, 'description' => 'Production Confirmation'],
            ['id' => PermissionHelper::MenuProdKartuStockBarangJadi, 'name' => PermissionHelper::MenuProdKartuStockBarangJadiText, 'description' => 'Kartu Stock Barang Jadi'],
            ['id' => PermissionHelper::MenuProdKartuStockBarangJadiReject, 'name' => PermissionHelper::MenuProdKartuStockBarangJadiRejectText, 'description' => 'Kartu Stock Barang Jadi + Reject'],
            ['id' => PermissionHelper::MenuProdPemakaianProduksi, 'name' => PermissionHelper::MenuProdPemakaianProduksiText, 'description' => 'Pemakaian Produksi'],

            ['id' => PermissionHelper::MenuWhFgReceive, 'name' => PermissionHelper::MenuWhFgReceiveText, 'description' => 'Receive FG'],
            ['id' => PermissionHelper::MenuWhFgDelivery, 'name' => PermissionHelper::MenuWhFgDeliveryText, 'description' => 'Delivery'],

            ['id' => PermissionHelper::MenuBahanSisaMesinRejectMasukGudang, 'name' => PermissionHelper::MenuBahanSisaMesinRejectMasukGudangText, 'description' => 'Scrap & Reject Masuk Gudang'],
            ['id' => PermissionHelper::MenuBahanSisaMesinKeluarGudang, 'name' => PermissionHelper::MenuBahanSisaMesinKeluarGudangText, 'description' => 'Scrap & Reject Keluar Gudang'],
            ['id' => PermissionHelper::MenuBahanSisaMesinKartuStockScrap, 'name' => PermissionHelper::MenuBahanSisaMesinKartuStockScrapText, 'description' => 'Kartu Stock Scrap'],
            ['id' => PermissionHelper::MenuBahanSisaMesinPeralatanMasukKaber, 'name' => PermissionHelper::MenuBahanSisaMesinPeralatanMasukKaberText, 'description' => 'Mesin/Peralatan Masuk Kaber'],
            ['id' => PermissionHelper::MenuBahanSisaMesinPeralatanKeluarKaber, 'name' => PermissionHelper::MenuBahanSisaMesinPeralatanKeluarKaberText, 'description' => 'Mesin/Peralatan Keluar Kaber'],
            ['id' => PermissionHelper::MenuBahanSisaMesinKartuStockMesinPeralatan, 'name' => PermissionHelper::MenuBahanSisaMesinKartuStockMesinPeralatanText, 'description' => 'Kartu Stock Mesin/Peralatan'],

            ['id' => PermissionHelper::MenuSubkonKontrakSubkon, 'name' => PermissionHelper::MenuSubkonKontrakSubkonText, 'description' => 'Kontrak Subkon'],
            ['id' => PermissionHelper::MenuSubkonHasilBarangSetengahJadi, 'name' => PermissionHelper::MenuSubkonHasilBarangSetengahJadiText, 'description' => 'Hasil Barang Setengah Jadi'],
            ['id' => PermissionHelper::MenuSubkonPengeluaranBahanBaku, 'name' => PermissionHelper::MenuSubkonPengeluaranBahanBakuText, 'description' => 'Pengeluaran Bahan Baku'],
            ['id' => PermissionHelper::MenuSubkonPengeluaranBarangSetengahJadi, 'name' => PermissionHelper::MenuSubkonPengeluaranBarangSetengahJadiText, 'description' => 'Pengeluaran Barang Setengah Jadi'],
            ['id' => PermissionHelper::MenuSubkonPenerimaanSubkon, 'name' => PermissionHelper::MenuSubkonPenerimaanSubkonText, 'description' => 'Penerimaan Subkon'],
            ['id' => PermissionHelper::MenuSubkonMonitoringKontrak, 'name' => PermissionHelper::MenuSubkonMonitoringKontrakText, 'description' => 'Monitoring Kontrak'],
            ['id' => PermissionHelper::MenuSubkonMonitoringBarangSubkon, 'name' => PermissionHelper::MenuSubkonMonitoringBarangSubkonText, 'description' => 'Monitoring Barang Subkon'],

            ['id' => PermissionHelper::MenuLapBcPemasukanBarangPerDokPabean, 'name' => PermissionHelper::MenuLapBcPemasukanBarangPerDokPabeanText, 'description' => 'Laporan Pemasukan Barang Per Dok Pabean'],
            ['id' => PermissionHelper::MenuLapBcPengeluaranBarangPerDokPabean, 'name' => PermissionHelper::MenuLapBcPengeluaranBarangPerDokPabeanText, 'description' => 'Laporan Pengeluaran Barang Per Dok Pabean'],
            ['id' => PermissionHelper::MenuLapBcPertanggungJawabanBahanBaku, 'name' => PermissionHelper::MenuLapBcPertanggungJawabanBahanBakuText, 'description' => 'Laporan Pertanggungjawaban Bahan Baku'],
            ['id' => PermissionHelper::MenuLapBcPertanggungJawabanWip, 'name' => PermissionHelper::MenuLapBcPertanggungJawabanWipText, 'description' => 'Laporan Pertanggungjawaban WIP'],
            ['id' => PermissionHelper::MenuLapBcPertanggungJawabanBarangJadi, 'name' => PermissionHelper::MenuLapBcPertanggungJawabanBarangJadiText, 'description' => 'Laporan Pertanggungjawaban Barang Jadi'],
            ['id' => PermissionHelper::MenuLapBcPertanggungJawabanMesinDanPeralatan, 'name' => PermissionHelper::MenuLapBcPertanggungJawabanMesinDanPeralatanText, 'description' => 'Laporan Pertanggungjawaban Mesin dan Peralatan'],
            ['id' => PermissionHelper::MenuLapBcPertanggungJawabanScrap, 'name' => PermissionHelper::MenuLapBcPertanggungJawabanScrapText, 'description' => 'Laporan Pertanggungjawaban Scrap'],

            ['id' => PermissionHelper::MenuRencanaProduksi, 'name' => PermissionHelper::MenuRencanaProduksiText, 'description' => 'Rencana Produksi'],
            ['id' => PermissionHelper::MenuStatusProduksiHarian, 'name' => PermissionHelper::MenuStatusProduksiHarianText, 'description' => 'Status Produksi Harian'],
            ['id' => PermissionHelper::MenuBarangJadi, 'name' => PermissionHelper::MenuBarangJadiText, 'description' => 'Barang Jadi'],
        ];
        foreach ($data as $key => $v) {
            $key++;
            $v = [
                'id' => $v['id'],
                'name' => $v['name'],
                'guard_name' => 'web',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'description' => $v['description'],
            ];
            DB::table('permissions')->insert($v);
        }
    }
}
