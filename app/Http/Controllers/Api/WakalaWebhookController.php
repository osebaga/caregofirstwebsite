<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WakalaTransaction;
use App\Models\WakalaProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WakalaWebhookController extends Controller
{
    public function receiveSms(Request $request)
    {
        Log::info('SMS Imepokelewa: ' . json_encode($request->all()));
        // 1. Validating incoming data kutoka kwenye Android App
        $request->validate([
            'sender' => 'required|string', // Mfano: "M-PESA" au "TIGOPESA"
            'message' => 'required|string', // Ujumbe mzima wa SMS
            'timestamp' => 'nullable'
        ]);

        $sender = strtoupper($request->sender);
        $message = $request->message;


        // Log ujumbe unaoingia kwa ajili ya usalama na debugging
        // Log::info("SMS Imepokelewa kutoka {$sender}: {$message}");

        // 2. Kuchambua data (Parsing Logic) kulingana na Mtandao
        $txId = null;
        $amount = 0;
        $type = null;
        $expected_commission = 0;
        $providerName = null;
        // return response()->json([$request->all()], 200);
        // exit;
        if (str_contains($sender, 'M-PESA') || str_contains($sender, 'VODACOM')) {
            $providerName = 'Vodacom M-Pesa';

            // Mfano wa SMS ya M-Pesa: "LHI814F567 Imethibitishwa. Umepokea Sh150,000 kutoka..."
            // Tunatumia Regular Expressions (Regex) kukamata TxID na Kiasi
            if (preg_match('/([A-Z0-9]{10})\s/i', $message, $matches)) {
                $txId = strtoupper($matches[1]);
            }
            if (preg_match('/Umepokea Sh([\d,]+)/i', $message, $matches)) {
                $amount = (float) str_replace(',', '', $matches[1]);
                $type = 'withdraw'; // Mteja akitoa, wakala anapokea pesa kwenye simu
            } elseif (preg_match('/Umetuma Sh([\d,]+)/i', $message, $matches)) {
                $amount = (float) str_replace(',', '', $matches[1]);
                $type = 'deposit'; // Wakala akimwekea mteja, float inapungua
            }
        } elseif (str_contains($sender, 'MIXX BY YAS') || str_contains($sender, 'TIGO') || str_contains($sender, 'TIGOPESA')) {
            $providerName = 'Mixx by YAS';

            // 1. Kutoa Namba ya Muamala (TxID)
            // Inasoma: "Kumbukumbu No:", "Kumbukumbu No.:", na "TxnID:"
            if (preg_match('/(?:Kumbukumbu\s+No[:\.]*|TxnID:)\s*(\d+)/i', $message, $matches)) {
                $txId = $matches[1]; // Matokeo: "26607572581705"
            }

            // 2. Kutoa Kiasi (Amount)
            // Inatafuta "kiasi Tsh X" au "Umepokea pesa Tsh X"
            if (preg_match('/(?:kiasi|Umepokea pesa)\s+Tsh\s*([\d,]+(\.\d+)?)/i', $message, $matches)) {
                $amount = (float) str_replace(',', '', $matches[1]); // Matokeo: 800.00
            }

            // Kutambua aina ya muamala kulingana na maneno yaliyomo kwenye ujumbe
            if (str_contains($message, 'kuweka fedha') || str_contains($message, 'Umetuma')) {
                $type = 'deposit'; // Float inapungua
            } elseif (str_contains($message, 'kutoa fedha') || str_contains($message, 'Umepokea') || str_contains($message, 'Umepokea pesa') || str_contains($message, 'imeingizwa')) {
                $type = 'withdraw'; // Float inaongezeka (Mteja ametoa pesa)
            }

            // 3. Kutoa Kamisheni / Mrejaa (Commission)
            if (preg_match('/Mrejaa\s+Tsh\s*([\d,]+(\.\d+)?)/i', $message, $matches)) {
                $expected_commission = (float) str_replace(',', '', $matches[1]); // Matokeo: 48.00
            }
        } elseif (str_contains($sender, 'HALOPESA') || str_contains($sender, 'HALOTEL') || str_contains($sender, 'HaloPesa')) {
            $providerName = 'Halo Pesa';

            // 1. Kutoa Namba ya Muamala (TxID) - Inatafuta namba ndefu mbele ya "Tnx"
            if (preg_match('/Tnx\s+(\d+)/i', $message, $matches)) {
                $txId = $matches[1]; // Matokeo: "6173559166412180"
            }

            // 2. Kutoa Kiasi (Amount) na Aina ya Muamala (Type)
            if (preg_match('/Umeweka\s+([\d,]+)\s+TZS/i', $message, $matches)) {
                $amount = (float) str_replace(',', '', $matches[1]); // Matokeo: 10000.00
                $type = 'deposit'; // Wakala amemwekea mteja (Float inapungua, Cash inaongezeka)
            } elseif (preg_match('/Umepokea\s+([\d,]+)\s+TZS/i', $message, $matches)) {
                $amount = (float) str_replace(',', '', $matches[1]);
                $type = 'withdraw'; // Wakala amepokea kutoka kwa mteja (Float inaongezeka, Cash inapungua)
            }

            // 3. Kutoa Kamisheni ya Halopesa (Preview Commission)
            if (preg_match('/Preview Commission:\s+([\d,]+)\s+TZS/i', $message, $matches)) {
                // Hapa tunasafisha koma kama ipo na kuihifadhi kwenye variable
                $expected_commission = (float) str_replace(',', '', $matches[1]); // Matokeo: 180.00
            }
        } elseif (str_contains($sender, 'AIRTEL') || str_contains($sender, 'AIRTELMONEY')) {
            $providerName = 'Airtel Money';

            // 1. Kutoa Namba ya Muamala (TxID)
            // Inasoma: TID:, Muamala:, Muamala No:, Muamala No.
            if (preg_match('/(?:TID:|Muamala:|Muamala\s+No[:\.]+)\s*([A-Z0-9\.]+)/i', $message, $matches)) {
                $txId = rtrim($matches[1], '.,'); // Inasafisha alama za vituo zilizobaki mwishoni
            }

            // 2. Kutoa Kiasi (Amount) na Aina ya Muamala (Type)
            if (preg_match('/Umepokea\s+Tsh\s*([\d,]+(\.\d+)?)/i', $message, $matches)) {
                $amount = (float) str_replace(',', '', $matches[1]);
                $type = 'withdraw';
            } elseif (preg_match('/Umetuma\s+([\d,]+(\.\d+)?)\s+Tsh/i', $message, $matches)) {
                $amount = (float) str_replace(',', '', $matches[1]);
                $type = 'deposit';
            } elseif (preg_match('/Umetoa\s+([\d,]+(\.\d+)?)\s+Tsh/i', $message, $matches)) {
                $amount = (float) str_replace(',', '', $matches[1]);
                $type = 'deposit'; // Wakala amemwekea mteja (Float inapungua, Cash inaongezeka)
            }

            // 3. Kutoa Kamisheni (Commission)
            if (preg_match('/(?:Kamisheni kabla ya kodi ni|Kamisheni)\s+Tsh\s*([\d,]+(\.\d+)?)/i', $message, $matches)) {
                $expected_commission = (float) str_replace(',', '', $matches[1]);
            }
        }


        // 3. Kama tumefanikiwa kusoma TxID na Kiasi, tunaingiza kwenye Database
        if ($txId && $amount > 0) {

            // Angalia kama muamala ushaingizwa mwanzo kuzuia double entry
            $exists = WakalaTransaction::where('transaction_id', $txId)->exists();
            if ($exists) {
                return response()->json(['status' => 'ignored', 'message' => 'Muamala tayari upo'], 200);
            }
            Log::info("nene: {$txId}, Kiasi: {$amount}, Aina: {$type}, Kamisheni: {$expected_commission}, Provider: {$providerName}");

            // Tafuta provider husika kwenye database
            $provider = WakalaProvider::where('name', 'LIKE', "%{$providerName}%")->first();
        //             return response()->json([
        //     'txId' => $txId,
        //     'amount' => $amount,
        //     'type' => $type,
        //     'expected_commission' => $expected_commission,
        //     'providerName' => $providerName
        // ], 200);

            if ($provider) {
                DB::transaction(function () use ($provider, $txId, $amount, $type, $message, $expected_commission) {
                    // Rekodi Muamala
                    WakalaTransaction::create([
                        'provider_id' => $provider->id,
                        'transaction_id' => $txId,
                        'transaction_type' => $type,
                        'amount' => $amount,
                        'expected_commission' => $expected_commission,
                        'description' => 'Imeingizwa kiotomatiki kutoka SMS: ' . substr($message, 0, 50),
                        'user_id' => null // Hakuna cashier aliyeandika kwa mkono, imetoka kwenye simu
                    ]);

                    // Rekebisha Salio la Kadi za Float na Cash papo hapo
                    if ($type === 'deposit') {
                        $provider->decrement('current_float', $amount);
                        $provider->increment('current_cash', $amount);
                    } elseif ($type === 'withdraw') {
                        $provider->increment('current_float', $amount);
                        $provider->decrement('current_cash', $amount);
                    }
                });

                return response()->json(['status' => 'success', 'message' => 'Muamala umerekodiwa kikamilifu'], 201);
            }
        }

        return response()->json(['status' => 'failed', 'message' => 'Ujumbe haukueleweka au mtandao haujasajiliwa'], 400);
    }
}
