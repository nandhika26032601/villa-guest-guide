<?php

namespace Database\Seeders;

use App\Helpers\UserManagement\RoleHelper;
use App\Models\Hrips\UserHrips;
use App\Models\User;
use App\Services\Hrips\HripsService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            ['nik' => '26032601'],
            ['nik' => '24011505'],
            ['nik' => '23030602'],
        ];
        foreach ($datas as $data) {
            $userHrips = (new HripsService())->getCurrentUser($data['nik']);
            $existedUser = User::where('nik', $data['nik'])->first();
            if (!$existedUser) {
                $user = User::firstOrCreate([
                    'nik' => $data['nik'],
                    'rfid' => null,
                    'name' => $userHrips->name,
                    'division' => $userHrips->name_division,
                    'email' => $userHrips->email,
                    'status' => 'aktif',
                    'last_locale' => 'en',
                ]);

                DB::table('model_has_roles')->insert(
                    array(
                        'role_id' => RoleHelper::Administrator,
                        // 'role_id' => $user['nik'] == '26032601' ? RoleHelper::Management : RoleHelper::Administrator,
                        'model_type' => 'App\Models\User',
                        'model_id' => $user['id'],
                    )
                );
            }
        }
    }
}
