<?php

namespace App\Services\Hrips;

use App\Models\Hrips\MasterDepartementHrips;
use App\Models\Hrips\MasterDivisionHrips;
use App\Models\Hrips\UserHrips;
use App\Services\Auth\ExternalAuthService;
use Exception;
use Illuminate\Support\Facades\DB;

class HripsService
{

    public function getCurrentUser(string $nik)
    {
        $user = UserHrips::select('users.nik', 'users.name', 'md.name as name_division')
            ->leftJoin('master_divisions as md', 'md.code', 'users.code_division')
            ->where('users.nik', $nik)
            ->whereNull('users.resign')
            ->first();
        if (!$user) {
            throw new Exception("User with this NIK $nik not found.");
        }

        return $user;
    }

    public function updateToken(string $nik, $token)
    {
        UserHrips::where('nik', $nik)
            ->update([
                'token_website' => $token
            ]);
    }

    public function getMasterDivisions()
    {
        return MasterDivisionHrips::select('code', 'name')->get();
    }

    public function getCurrentMasterDivision(string $code)
    {
        $division = MasterDivisionHrips::where('code', $code)->first();
        if (!$division) {
            throw new Exception("Division with this CODE $code not found.");
        }

        return $division;
    }

    public function getCurrentUserIncludeResign(string $nik)
    {
        $user = UserHrips::select('users.nik', 'users.name', 'md.name as name_division', 'users.rfid')
            ->leftJoin('master_divisions as md', 'md.code', 'users.code_division')
            ->where('users.nik', $nik)
            ->first();
        if (!$user) {
            throw new Exception("User with this NIK $nik not found.");
        }

        return $user;
    }

    public function getUserHrips($request)
    {
        $term = trim(strtoupper($request->q));

        if (empty($term)) {
            return response()->json([]);
        }

        try {
            $x =  config('hrips.url_list_employee');

            $externalAuthService = app(ExternalAuthService::class);
            $balikan = $externalAuthService->sendRequest([], "$x");

            if ($balikan->success == 200) {
                foreach ($balikan->data as $k => $c) {
                    if (stripos($c, $term) !== false) {
                        $data[$k] = $c;
                    }
                }
                return $data;
            } else {
                return response()->json($balikan->message, 422);
            }
        } catch (Exception $e) {
            report($e);
        }
    }
}
