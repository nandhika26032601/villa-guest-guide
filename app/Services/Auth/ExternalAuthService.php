<?php

namespace App\Services\Auth;

use Exception;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Psr7\Request as Psr7Request;
use GuzzleHttp\Client;

class ExternalAuthService
{

    public function login(string $username, string $password)
    {
        $data = [
            'multipart' => [
                [
                    'name' => 'nik',
                    'contents' => $username,
                ],
                [
                    'name' => 'password',
                    'contents' => $password,
                ],
            ],
        ];

        return $this->sendRequest($data, config('hrips.url_login'));
    }

    public function sendRequest($data, $url)
    {
        $client = new Client();

        try {
            $request = new Psr7Request('POST', "$url");
            $options = $data;
            if (env('APP_ENV') == 'local') {
                $options['verify'] = false;
            }
            $res = $client->sendAsync($request, $options)->wait();
            $res->getHeader('content-type');
            if ($res->getStatusCode() == 200) {
                $response = json_decode($res->getBody());
                return $response;
            } else {
                return 'Data Sending Failed';
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
}
