<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WahaService
{
    public static function sendText(array $payload)
    {
        return Http::withHeaders([
            'X-Api-Key' => config('waha.api_key'),
            'accept' => 'application/json',
            'Content-Type' => 'application/json',
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
        ])->post(
            config('waha.url') . '/api/sendText',
            $payload
        );
    }
}
