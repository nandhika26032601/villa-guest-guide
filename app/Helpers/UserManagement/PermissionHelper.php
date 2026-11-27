<?php

namespace App\Helpers\UserManagement;

interface PermissionHelper
{
    const MenuDashboard = 1;
    const MenuDashboardText = 'MenuDashboard';
    const MenuDataMaster = 2;
    const MenuDataMasterText = 'MenuDataMaster';
    const MenuUserManagement = 3;
    const MenuUserManagementText = 'MenuUserManagement';
    const MenuActivityLog = 4;
    const MenuActivityLogText = 'MenuActivityLog';

    const MenuMasterPemasok = 5;
    const MenuMasterPemasokText = 'MenuMasterPemasok';
    const MenuMasterPelanggan = 6;
    const MenuMasterPelangganText = 'MenuMasterPelanggan';
    const MenuMasterBarang = 7;
    const MenuMasterBarangText = 'MenuMasterBarang';
    const MenuMasterBom = 8;
    const MenuMasterBomText = 'MenuMasterBom';

    const MenuMdPerformaInvoice = 9;
    const MenuMdPerformaInvoiceText = 'MenuMdPerformaInvoice';
    const MenuMdPrf = 10;
    const MenuMdPrfText = 'MenuMdPrf';
    const MenuMdPrfApproval = 11;
    const MenuMdPrfApprovalText = 'MenuMdPrfApproval';
    const MenuMdSga = 12;
    const MenuMdSgaText = 'MenuMdSga';
    const MenuMdApproveSga = 13;
    const MenuMdApproveSgaText = 'MenuMdApproveSga';
    const MenuMdDeliveryApproval = 14;
    const MenuMdDeliveryApprovalText = 'MenuMdDeliveryApproval';

    const MenuPurchasePoRequest = 15;
    const MenuPurchasePoRequestText = 'MenuPurchasePoRequest';
    const MenuPurchasePoForecast = 16;
    const MenuPurchasePoForecastText = 'MenuPurchasePoForecast';
    const MenuPurchasePoReceive = 17;
    const MenuPurchasePoReceiveText = 'MenuPurchasePoReceive';
    const MenuPurchaseCekPesananPembelian = 18;
    const MenuPurchaseCekPesananPembelianText = 'MenuPurchaseCekPesananPembelian';

    const MenuEximBcMasuk23 = 19;
    const MenuEximBcMasuk23Text = 'MenuEximBcMasuk2.3';
    const MenuEximBcMasuk262 = 20;
    const MenuEximBcMasuk262Text = 'MenuEximBcMasuk2.6.2';
    const MenuEximBcMasuk27 = 21;
    const MenuEximBcMasuk27Text = 'MenuEximBcMasuk2.7';
    const MenuEximBcMasuk40 = 22;
    const MenuEximBcMasuk40Text = 'MenuEximBcMasuk4.0';

    const MenuEximBcKeluar30 = 23;
    const MenuEximBcKeluar30Text = 'MenuEximBcKeluar3.0';
    const MenuEximBcKeluar261 = 24;
    const MenuEximBcKeluar261Text = 'MenuEximBcKeluar2.6.1';
    const MenuEximBcKeluar27 = 25;
    const MenuEximBcKeluar27Text = 'MenuEximBcKeluar2.7';
    const MenuEximBcKeluar41 = 26;
    const MenuEximBcKeluar41Text = 'MenuEximBcKeluar4.1';
    const MenuEximBcKeluar25 = 27;
    const MenuEximBcKeluar25Text = 'MenuEximBcKeluar2.5';

    const MenuWhMaterialPenerimaanBarang = 28;
    const MenuWhMaterialPenerimaanBarangText = 'MenuWhMaterialPenerimaanBarang';
    const MenuWhMaterialMis = 29;
    const MenuWhMaterialMisText = 'MenuWhMaterialMis';
    const MenuWhMaterialRejectMaterial = 30;
    const MenuWhMaterialRejectMaterialText = 'MenuWhMaterialRejectMaterial';
    const MenuWhMaterialKartuStockBahanBaku = 31;
    const MenuWhMaterialKartuStockBahanBakuText = 'MenuWhMaterialKartuStockBahanBaku';
    const MenuWhMaterialKartuStockBahanReject = 32;
    const MenuWhMaterialKartuStockBahanRejectText = 'MenuWhMaterialKartuStockBahanReject';

    const MenuProdOrderBahanBaku = 33;
    const MenuProdOrderBahanBakuText = 'MenuProdOrderBahanBaku';
    const MenuProdReturKeGudang = 34;
    const MenuProdReturKeGudangText = 'MenuProdReturKeGudang';
    const MenuProdCuttingFabric = 35;
    const MenuProdCuttingFabricText = 'MenuProdCuttingFabric';
    const MenuProdSewing = 36;
    const MenuProdSewingText = 'MenuProdSewing';
    const MenuProdRejectBarangJadi = 37;
    const MenuProdRejectBarangJadiText = 'MenuProdRejectBarangJadi';
    const MenuProdFinishing = 38;
    const MenuProdFinishingText = 'MenuProdFinishing';
    const MenuProdPacking = 39;
    const MenuProdPackingText = 'MenuProdPacking';
    const MenuProdLacakWip = 40;
    const MenuProdLacakWipText = 'MenuProdLacakWip';
    const MenuProdProductionConfirmation = 41;
    const MenuProdProductionConfirmationText = 'MenuProdProductionConfirmation';
    const MenuProdKartuStockBarangJadi = 42;
    const MenuProdKartuStockBarangJadiText = 'MenuProdKartuStockBarangJadi';
    const MenuProdKartuStockBarangJadiReject = 43;
    const MenuProdKartuStockBarangJadiRejectText = 'MenuProdKartuStockBarangJadiReject';
    const MenuProdPemakaianProduksi = 44;
    const MenuProdPemakaianProduksiText = 'MenuProdPemakaianProduksi';

    const MenuWhFgReceive = 45;
    const MenuWhFgReceiveText = 'MenuWhFgReceive';
    const MenuWhFgDelivery = 46;
    const MenuWhFgDeliveryText = 'MenuWhFgDelivery';

    const MenuBahanSisaMesinRejectMasukGudang = 47;
    const MenuBahanSisaMesinRejectMasukGudangText = 'MenuScrapRejectMasukGudang';
    const MenuBahanSisaMesinKeluarGudang = 48;
    const MenuBahanSisaMesinKeluarGudangText = 'MenuScrapKeluarGudang';
    const MenuBahanSisaMesinKartuStockScrap = 49;
    const MenuBahanSisaMesinKartuStockScrapText = 'MenuKartuStockScrap';
    const MenuBahanSisaMesinPeralatanMasukKaber = 50;
    const MenuBahanSisaMesinPeralatanMasukKaberText = 'MenuMesinPeralatanMasukKaber';
    const MenuBahanSisaMesinPeralatanKeluarKaber = 51;
    const MenuBahanSisaMesinPeralatanKeluarKaberText = 'MenuMesinPeralatanKeluarKaber';
    const MenuBahanSisaMesinKartuStockMesinPeralatan = 52;
    const MenuBahanSisaMesinKartuStockMesinPeralatanText = 'MenuKartuStockMesinPeralatan';

    const MenuSubkonKontrakSubkon = 53;
    const MenuSubkonKontrakSubkonText = 'MenuSubkonKontrakSubkon';
    const MenuSubkonHasilBarangSetengahJadi = 54;
    const MenuSubkonHasilBarangSetengahJadiText = 'MenuSubkonHasilBarangSetengahJadi';
    const MenuSubkonPengeluaranBahanBaku = 55;
    const MenuSubkonPengeluaranBahanBakuText = 'MenuSubkonPengeluaranBahanBaku';
    const MenuSubkonPengeluaranBarangSetengahJadi = 56;
    const MenuSubkonPengeluaranBarangSetengahJadiText = 'MenuSubkonPengeluaranBarangSetengahJadi';
    const MenuSubkonPenerimaanSubkon = 57;
    const MenuSubkonPenerimaanSubkonText = 'MenuSubkonPenerimaanSubkon';
    const MenuSubkonMonitoringKontrak = 58;
    const MenuSubkonMonitoringKontrakText = 'MenuSubkonMonitoringKontrak';
    const MenuSubkonMonitoringBarangSubkon = 59;
    const MenuSubkonMonitoringBarangSubkonText = 'MenuSubkonMonitoringBarangSubkon';

    const MenuLapBcPemasukanBarangPerDokPabean = 60;
    const MenuLapBcPemasukanBarangPerDokPabeanText = 'MenuLapBcPemasukanBarangPerDokPabean';
    const MenuLapBcPengeluaranBarangPerDokPabean = 61;
    const MenuLapBcPengeluaranBarangPerDokPabeanText = 'MenuLapBcPengeluaranBarangPerDokPabean';
    const MenuLapBcPertanggungJawabanBahanBaku = 62;
    const MenuLapBcPertanggungJawabanBahanBakuText = 'MenuLapBcPertanggungJawabanBahanBaku';
    const MenuLapBcPertanggungJawabanWip = 63;
    const MenuLapBcPertanggungJawabanWipText = 'MenuLapBcPertanggungJawabanWip';
    const MenuLapBcPertanggungJawabanBarangJadi = 64;
    const MenuLapBcPertanggungJawabanBarangJadiText = 'MenuLapBcPertanggungJawabanBarangJadi';
    const MenuLapBcPertanggungJawabanMesinDanPeralatan = 65;
    const MenuLapBcPertanggungJawabanMesinDanPeralatanText = 'MenuLapBcPertanggungJawabanMesinDanPeralatan';
    const MenuLapBcPertanggungJawabanScrap = 66;
    const MenuLapBcPertanggungJawabanScrapText = 'MenuLapBcPertanggungJawabanScrap';

    const MenuRencanaProduksi = 67;
    const MenuRencanaProduksiText = 'MenuRencanaProduksi';
    const MenuStatusProduksiHarian = 68;
    const MenuStatusProduksiHarianText = 'MenuStatusProduksiHarian';
    const MenuBarangJadi = 69;
    const MenuBarangJadiText = 'MenuBarangJadi';
}
