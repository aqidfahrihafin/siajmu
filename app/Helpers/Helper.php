<?php
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;


function sendWa($target, $message)
{
    try {
        $token = config('services.fonnte.api_key'); // akses yang benar
        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
            'delay' => 2,
            'countryCode' => '62',
        ]);

        return $response->json();
    } catch (\Exception $e) {
        \Log::error("Gagal mengirim WA ke {$target}: " . $e->getMessage());
        return null;
    }
}

