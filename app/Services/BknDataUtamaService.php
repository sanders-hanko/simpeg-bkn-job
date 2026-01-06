<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class BknDataUtamaService
{
    public function getByNip(string $nip): array
    {
        $url = config('services.bkn.base_url') . "/pns/data-utama/{$nip}";

        $response = Http::withHeaders([
            'Accept'        => 'application/json',
            'Auth'          => 'bearer ' . config('services.bkn.token_sso'),
            'Authorization' => 'Bearer ' . config('services.bkn.token_apim'),
        ])->timeout(30)->get($url);

        if ($response->failed()) {
            throw new \Exception("BKN API Error {$response->status()}");
        }

        if ($response->json('code') != 1) {
            throw new \Exception('Response BKN tidak valid');
        }

        return $response->json('data');
    }
}
