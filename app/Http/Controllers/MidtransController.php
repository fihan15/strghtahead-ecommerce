<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;

class MidtransController extends Controller
{
    public function callback(Request $request)
    {
        Log::info('MIDTRANS REAL CALLBACK', $request->all());

        $orderId = $request->order_id;
        $transactionStatus = $request->transaction_status;
        $fraudStatus = $request->fraud_status;

        if ($transactionStatus == 'settlement') {
            DB::table('transactions')
                ->where('kode_transaksi', $orderId)
                ->update([
                    'status_transaksi' => 'Dibayar',
                    'bayar_transaksi'  => $request->gross_amount,
                ]);
        }

        if ($transactionStatus == 'expire') {
            DB::table('transactions')
                ->where('kode_transaksi', $orderId)
                ->update([
                    'status_transaksi' => 'Expired',
                ]);
        }

        if ($transactionStatus == 'cancel') {
            DB::table('transactions')
                ->where('kode_transaksi', $orderId)
                ->update([
                    'status_transaksi' => 'Batal',
                ]);
        }

        return response()->json(['status' => 'ok'], 200);
    }
}
