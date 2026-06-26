<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OngkirService
{
    protected $apiUrl = 'https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost';
    protected $apiKey = '25ac07716543d70bee96175bd541c2b5'; // bisa pindah ke .env

    /**
     * Hitung biaya pengiriman domestik
     */
    public function biaya($origin, $destination, $weight)
    {
        $data = [
            'origin' => $origin,
            'destination' => $destination,
            'weight' => $weight,
            'courier' => 'jne',
            'price' => 'lowest',
        ];

        try {
            $response = Http::withHeaders([
                'accept' => 'application/json',
                'key' => $this->apiKey,
            ])->asForm()->post($this->apiUrl, $data);

            // Log untuk debugging
            Log::info('OngkirService raw response:', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if ($response->successful()) {
                $json = $response->json();

                // Tambahkan log hasil parsing
                Log::info('OngkirService parsed response:', ['json' => $json]);

                // Pastikan data berupa array
                if (isset($json['data']) && is_array($json['data'])) {
                    return $json['data'];
                } else {
                    Log::warning('OngkirService: data tidak ditemukan atau bukan array');
                    return [];
                }
            }

            Log::warning('OngkirService gagal: ' . $response->status());
            return [];
        } catch (\Exception $e) {
            Log::error('OngkirService error: ' . $e->getMessage());
            return [];
        }
    }
}
