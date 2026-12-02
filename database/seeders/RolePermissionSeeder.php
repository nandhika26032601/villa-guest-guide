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
            ['role_id' => RoleHelper::Administrator, 'permission_id' => PermissionHelper::MenuVillaManager],
        ];
        $data = array_merge(
            $administrator,
        );
        DB::table('role_has_permissions')->insert($data);
    }
}
