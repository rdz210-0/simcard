<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    public static function sendOtp($phone, $otp)
    {
        $message = "🔐 *Kode Verifikasi Akun*\n\n"
            . "OTP kamu: *{$otp}*\n"
            . "Berlaku 5 menit.\n\n"
            . "Jangan bagikan kode ini.";

        $url = "https://api.maytapi.com/api/"
            . config('services.maytapi.product_id') . "/"
            . config('services.maytapi.phone_id') . "/sendMessage";

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'x-maytapi-key' => config('services.maytapi.api_key'),
        ])->post($url, [
                    'to_number' => $phone,
                    'type' => 'text',
                    'message' => $message,
                ]);

        // Log kalau gagal (penting buat debug)
        if ($response->successful()) {
            Log::info('Maytapi OTP sent', [
                'phone' => $phone,
                'msg_id' => data_get($response->json(), 'data.msgId'),
                'chat_id' => data_get($response->json(), 'data.chatId'),
            ]);

            return true;
        }

        // === ERROR LOG ===
        Log::error('Maytapi OTP failed', [
            'phone' => $phone,
            'url' => $url,
            'status' => $response->status(),
            'response' => $response->json(),
        ]);

        return false;
    }
}
