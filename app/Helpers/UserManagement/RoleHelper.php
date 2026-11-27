<?php

namespace App\Helpers\UserManagement;

interface RoleHelper
{
    const Administrator = 1;
    const AdministratorText = 'Administrator';
    const Merchandiser = 2;
    const MerchandiserText = 'Merchandiser';
    const Purchase = 3;
    const PurchaseText = 'Purchase';
    const Exim = 4;
    const EximText = 'Exim';
    const WhMaterial = 5;
    const WhMaterialText = 'WhMaterial';
    const Production = 6;
    const ProductionText = 'Production';
    const Warehouse = 7;
    const WarehouseText = 'Warehouse';
}
