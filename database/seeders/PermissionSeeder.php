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

            ['id' => PermissionHelper::MenuVillaManager, 'name' => PermissionHelper::MenuVillaManagerText, 'description' => 'Manager Villa'],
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
