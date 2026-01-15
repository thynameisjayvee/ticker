<?php

namespace App\Jobs;

use App\Models\MarketTick;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class StoreMarketTickJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $response = Http::get('https://api.exchange.coinbase.com/products/BTC-USDT/ticker');

        if ($response->failed()) {
            return;
        }

        $data = $response->json();

        MarketTick::create([
            'ask' => $data['ask'],
            'bid' => $data['bid'],
            'volume' => $data['volume'],
            'trade_id' => $data['trade_id'],
            'price' => $data['price'],
            'size' => $data['size'],
            'time' => $data['time'],
            'rfq_volume' => $data['rfq_volume'],
        ]);
    }
}
