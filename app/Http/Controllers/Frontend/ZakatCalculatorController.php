<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ZakatRates;
use App\Exceptions\ApiStatusZeroException;

class ZakatCalculatorController extends Controller
{
    function zakatRates(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $zakatRates = ZakatRates::get();
            $this->response['data'] = $zakatRates;
            return response()->json($this->response);
        });
    }

    public function calculateZakat(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            // --- Input ---
            $goldWeight24k = $request->gold_weight_24k ?? 0;
            $goldWeight22k = $request->gold_weight_22k ?? 0;
            $goldWeight18k = $request->gold_weight_18k ?? 0;
            $goldPrice24k  = $request->gold_value_24k  ?? 0;
            $goldPrice22k  = $request->gold_value_22k  ?? 0;
            $goldPrice18k  = $request->gold_value_18k  ?? 0;

            $silverWeight  = $request->silver_weight   ?? 0;
            $silverPrice   = $request->silver_value    ?? 0;

            $cash          = $request->cash            ?? 0;
            $bankBalance   = $request->bank_balance    ?? 0;
            $investments   = $request->investments     ?? 0;
            $business      = $request->business        ?? 0;
            $liabilities   = $request->liabilities     ?? 0;

            // --- Rates ---
            $zakatRates  = ZakatRates::get();
            $goldRate24k = $zakatRates->where('id', 2)->first()->rate;
            $goldRate22k = $zakatRates->where('id', 1)->first()->rate;
            $goldRate18k = $zakatRates->where('id', 3)->first()->rate;
            $silverRate  = $zakatRates->where('id', 4)->first()->rate;

            // ============================================================
            // GOLD
            // ============================================================

            // Pure 24K equivalent weight
            $pureGoldWeight = ($goldWeight24k * 1.000)
                + ($goldWeight22k * 0.916)
                + ($goldWeight18k * 0.750);

            // Market value (weight-based if weight given, else manual price)
            $goldValue24k   = $goldWeight24k ? $goldWeight24k * $goldRate24k : $goldPrice24k;
            $goldValue22k   = $goldWeight22k ? $goldWeight22k * $goldRate22k : $goldPrice22k;
            $goldValue18k   = $goldWeight18k ? $goldWeight18k * $goldRate18k : $goldPrice18k;
            $totalGoldValue = $goldValue24k + $goldValue22k + $goldValue18k;

            // Gold nisab = 85g pure gold
            $goldNisabMet = $pureGoldWeight >= 85;
            $goldZakat    = $goldNisabMet ? round($totalGoldValue * 0.025, 2) : 0;

            // ============================================================
            // SILVER
            // ============================================================

            $silverValue    = $silverWeight ? $silverWeight * $silverRate : $silverPrice;
            $silverNisabMet = $silverWeight >= 595;
            $silverZakat    = $silverNisabMet ? round($silverValue * 0.025, 2) : 0;

            // ============================================================
            // CASH / ASSETS
            // ============================================================

            $silverNisabValue = 595 * $silverRate;
            $netCashAssets    = $cash + $bankBalance + $investments + $business - $liabilities;
            $cashNisabMet     = $netCashAssets >= $silverNisabValue;
            $cashZakat        = $cashNisabMet ? round($netCashAssets * 0.025, 2) : 0;

            // ============================================================
            // TOTALS
            // ============================================================

            $totalAssets  = $totalGoldValue + $silverValue + $cash + $bankBalance + $investments + $business;
            $netAmount    = $totalAssets - $liabilities;
            $nisab        = min(85 * $goldRate24k, 595 * $silverRate);
            $zakatPayable = $goldZakat + $silverZakat + $cashZakat;

            if ($zakatPayable <= 0) {
                throw new ApiStatusZeroException('Net amount is less than nisab');
            }

            $this->response['data'] = [
                'zakat_payable' => $zakatPayable,
                'nisab_amount'  => round($nisab, 2),
                'total_assets'  => round($totalAssets, 2),
                'net_amount'    => round($netAmount, 2),
            ];

            return response()->json($this->response);
        });
    }

    // public function calculateZakat(Request $request)
    // {
    //     return handleApiRequest(function () use ($request) {
    //         $goldWeight18k = $request->gold_weight_18k ?? 0;
    //         $goldWeight22k = $request->gold_weight_22k ?? 0;
    //         $goldWeight24k = $request->gold_weight_24k ?? 0;
    //         $goldPrice18k = $request->gold_value_18k ?? 0;
    //         $goldPrice22k = $request->gold_value_22k ?? 0;
    //         $goldPrice24k = $request->gold_value_24k ?? 0;
    //         $silverWeight = $request->silver_weight ?? 0;
    //         $silverPrice = $request->silver_value ?? 0;
    //         $cash = $request->cash ?? 0;
    //         $bankBalance = $request->bank_balance ?? 0;
    //         $investments = $request->investments ?? 0;
    //         $business = $request->business ?? 0;
    //         $liabilities = $request->liabilities ?? 0;

    //         $zakatRates = ZakatRates::get();
    //         $goldRate18k = $zakatRates->where('id', 3)->first()->rate;
    //         $goldRate22k = $zakatRates->where('id', 1)->first()->rate;
    //         $goldRate24k = $zakatRates->where('id', 2)->first()->rate;
    //         $silverRate = $zakatRates->where('id', 4)->first()->rate;

    //         // Asset values
    //         $goldValue18k = $goldWeight18k ? $goldWeight18k * $goldRate18k : $goldPrice18k;
    //         $goldValue22k = $goldWeight22k ? $goldWeight22k * $goldRate22k : $goldPrice22k;
    //         $goldValue24k = $goldWeight24k ? $goldWeight24k * $goldRate24k : $goldPrice24k;
    //         $silverValue = $silverWeight ? $silverWeight * $silverRate : $silverPrice;

    //         // Total zakatable assets
    //         $totalAssets = $goldValue18k + $goldValue22k + $goldValue24k + $silverValue + $cash + $investments + $business + $bankBalance;

    //         // Net zakatable amount
    //         $netAmount = $totalAssets - $liabilities;

    //         // Nisab based on silver (595g)
    //         $nisab = 595 * $silverRate;

    //         // If below nisab, no zakat
    //         if ($netAmount < $nisab) {
    //             throw new ApiStatusZeroException('Net amount is less than nisab');
    //         }

    //         // Zakat is 2.5%
    //         $zakatPayable = round($netAmount * 0.025, 2);

    //         $this->response['data'] = [
    //             'zakat_payable' => $zakatPayable,
    //             'nisab_amount' => $nisab,
    //             'total_assets' => $totalAssets,
    //             'net_amount' => $netAmount,
    //         ];
    //         return response()->json($this->response);
    //     });
    // }
}
