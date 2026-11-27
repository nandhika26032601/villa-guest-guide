<?php

namespace Database\Seeders;

use App\Helpers\UserManagement\PermissionHelper;
use App\Helpers\UserManagement\RoleHelper;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $administrator = [
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuDashboard],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuDataMaster],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuUserManagement],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuActivityLog],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuMasterPemasok],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuMasterPelanggan],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuMasterBarang],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuMasterBom],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuMdPerformaInvoice],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuMdPrf],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuMdSga],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuMdApproveSga],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuMdDeliveryApproval],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuPurchasePoRequest],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuPurchasePoForecast],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuPurchasePoReceive],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuPurchaseCekPesananPembelian],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuEximBcMasuk23],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuEximBcMasuk262],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuEximBcMasuk27],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuEximBcMasuk40],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuEximBcKeluar30],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuEximBcKeluar261],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuEximBcKeluar27],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuEximBcKeluar41],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuEximBcKeluar25],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuWhMaterialPenerimaanBarang],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuWhMaterialMis],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuWhMaterialRejectMaterial],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuWhMaterialKartuStockBahanBaku],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuWhMaterialKartuStockBahanReject],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdOrderBahanBaku],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdReturKeGudang],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdCuttingFabric],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdSewing],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdRejectBarangJadi],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdFinishing],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdPacking],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdLacakWip],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdProductionConfirmation],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdKartuStockBarangJadi],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdKartuStockBarangJadiReject],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuProdPemakaianProduksi],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuWhFgReceive],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuWhFgDelivery],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuBahanSisaMesinRejectMasukGudang],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuBahanSisaMesinKeluarGudang],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuBahanSisaMesinKartuStockScrap],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuBahanSisaMesinPeralatanMasukKaber],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuBahanSisaMesinPeralatanKeluarKaber],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuBahanSisaMesinKartuStockMesinPeralatan],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuSubkonKontrakSubkon],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuSubkonHasilBarangSetengahJadi],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuSubkonPengeluaranBahanBaku],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuSubkonPengeluaranBarangSetengahJadi],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuSubkonPenerimaanSubkon],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuSubkonMonitoringKontrak],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuSubkonMonitoringBarangSubkon],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuLapBcPemasukanBarangPerDokPabean],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuLapBcPengeluaranBarangPerDokPabean],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuLapBcPertanggungJawabanBahanBaku],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuLapBcPertanggungJawabanWip],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuLapBcPertanggungJawabanBarangJadi],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuLapBcPertanggungJawabanMesinDanPeralatan],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuLapBcPertanggungJawabanScrap],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuRencanaProduksi],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuStatusProduksiHarian],
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuBarangJadi],
        ];
        $data = array_merge(
            $administrator,
        );
        DB::table('role_has_permissions')->insert($data);
    }
}
