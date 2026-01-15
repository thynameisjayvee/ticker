<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('market_ticks', function (Blueprint $table) {
            $table->id();
            $table->string('ask');
            $table->string('bid');
            $table->string('volume');
            $table->integer('trade_id');
            $table->string('price');
            $table->string('size');
            $table->string('rfq_volume');
            $table->string('ask_bid_difference')->nullable();
            $table->string('ask_price_difference')->nullable();
            $table->string('bid_price_difference')->nullable();
            $table->string('time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('market_ticks');
    }
};
