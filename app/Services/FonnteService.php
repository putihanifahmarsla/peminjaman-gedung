<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FonnteService
{
    public function send($phone, $message)
    {
        return Http::withHeaders([
            'Authorization' => config('fonnte.token'),
        ])->post('https://api.fonnte.com/send', [
            'target'  => $this->formatPhone($phone),
            'message' => $message,
        ]);
    }

    /**
     * Format nomor menjadi format internasional (62xxxx)
     */
    private function formatPhone($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }
}
