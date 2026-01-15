<?php

namespace App\Console\Commands;

use App\Jobs\StoreMarketTickJob;
use Illuminate\Console\Command;

class InitializeMarketTickCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'market-tick:initialize';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Initialize the market tick';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dispatch_sync(new StoreMarketTickJob());
    }
}
