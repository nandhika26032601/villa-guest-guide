<?php

namespace Database\Seeders;

use App\Helpers\UserManagement\RoleHelper;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['name' => RoleHelper::AdministratorText, 'description' => RoleHelper::AdministratorText],
            ['name' => RoleHelper::Merchandiser, 'description' => RoleHelper::MerchandiserText],
            ['name' => RoleHelper::Purchase, 'description' => RoleHelper::Purchase],
            ['name' => RoleHelper::Warehouse, 'description' => RoleHelper::Warehouse],
            ['name' => RoleHelper::Exim, 'description' => RoleHelper::Exim],
        ];

        foreach ($data as $key => $v) {
            Role::firstOrCreate([
                'name' => $v['name'],
                'guard_name' => 'web',
                'description' => $v['description'],
            ]);
        }
    }
}
