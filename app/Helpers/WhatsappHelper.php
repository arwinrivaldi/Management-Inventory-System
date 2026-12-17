<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappHelper
{
    public static function kirim($pesan)
    {
        $token = env('FONNTE_TOKEN');
        $target = env('FONNTE_GROUP');

        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $pesan,
            'countryCode' => '62',
        ]);

        Log::info('FONNTE RESPONSE');
        Log::info($response->body());

        return $response->body();
    }
}
