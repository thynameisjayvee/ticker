<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketTick extends Model
{
    protected $fillable = [
        'ask',
        'bid',
        'volume',
        'trade_id',
        'price',
        'size',
        'rfq_volume',
        'ask_bid_difference',
        'ask_price_difference',
        'bid_price_difference',
        'time',
    ];

    protected $casts = [
        'time' => 'datetime:jS M Y H:i',
    ];

    protected static function booted()
    {
        static::creating(function (MarketTick $marketTick) {
            $marketTick->calculateAskBidDifference();
            $marketTick->calculateAskPriceDifference();
            $marketTick->calculateBidPriceDifference();
        });
    }

    public function calculateAskBidDifference()
    {
        $this->ask_bid_difference = bcsub($this->ask, $this->bid, 8);
    }

    public function calculateAskPriceDifference()
    {
        $this->ask_price_difference = bcsub($this->ask, $this->price, 8);
    }
    
    public function calculateBidPriceDifference()
    {
        $this->bid_price_difference = bcsub($this->bid, $this->price, 8);
    }
}
