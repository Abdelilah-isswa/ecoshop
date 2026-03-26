<?php

namespace App\Listeners;

use App\Events\orderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class sendorderconfirmationemail
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(orderPlaced $event): void
    {
        //
    }
}
