<?php

namespace App\Http\Controllers;

use App\Models\MarketTick;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GenerateMarketTickReportController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $result = [
            'lowest_bid' => $this->getLowestBid($validated['start_date'], $validated['end_date']),
            'lowest_market_price' => $this->getLowestMarketPrice($validated['start_date'], $validated['end_date']),
            'highest_market_price' => $this->getHighestMarketPrice($validated['start_date'], $validated['end_date']),
            'highest_ask' => $this->getHighestAsk($validated['start_date'], $validated['end_date']),
        ];

        return response()->json($result);
    }

    private function getLowestBid($startDate, $endDate)
    {
        return MarketTick::select('bid', 'time')->whereBetween('time', [$startDate, $endDate])->orderBy('bid', 'asc')->first();
    }

    private function getLowestMarketPrice($startDate, $endDate)
    {
        return MarketTick::select('price', 'time')->whereBetween('time', [$startDate, $endDate])->orderBy('price', 'asc')->first();
    }

    private function getHighestMarketPrice($startDate, $endDate)
    {
        return MarketTick::select('price', 'time')->whereBetween('time', [$startDate, $endDate])->orderBy('price', 'desc')->first();
    }

    private function getHighestAsk($startDate, $endDate)
    {
        return MarketTick::select('ask', 'time')->whereBetween('time', [$startDate, $endDate])->orderBy('ask', 'desc')->first();
    }
}
