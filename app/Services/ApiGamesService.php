<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiGamesService
{
    public function checkMlbbNickname(string $userId, string $zoneId): array
    {
        $merchantId = config('services.apigames.merchant_id');
        $secretKey = config('services.apigames.secret_key');
        $signature = md5($merchantId . $secretKey);

        $response = Http::get("https://v1.apigames.id/merchant/{$merchantId}/cek-username/mobilelegend", [
            'user_id' => "{$userId}({$zoneId})",
            'signature' => $signature,
        ]);

        $data = $response->json();

        if (($data['data']['is_valid'] ?? false) === true) {
            return [
                'valid' => true,
                'nickname' => $data['data']['username'],
            ];
        }

        return ['valid' => false, 'nickname' => null];
    }
}