<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RajaOngkirController extends Controller
{
    public function cariDistrik(Request $request)
    {
        $keyword = $request->input('keyword');
        if (!$keyword || strlen($keyword) < 3) {
            return response()->json([]);
        }

        $url = "https://rajaongkir.komerce.id/api/v1/destination/domestic-destination?search=" . urlencode($keyword) . "&limit=10&offset=0";

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => [
                "key: iHICn0Fid6b1b1e033c3508ffHHsLM1F"
            ]
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $data = json_decode($response, true);

        if (isset($data['data'])) {
            return response()->json($data['data']);
        } else {
            return response()->json([]);
        }
    }
}
