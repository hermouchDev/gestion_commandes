<?php

namespace App\Listeners;

use App\Events\CommandeStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogCommandeHistory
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
    public function handle(CommandeStatusChanged $event): void
    {
        \Illuminate\Support\Facades\Log::info("Commande #{$event->commande->id} status changed from {$event->oldStatus} to {$event->commande->statut}");
    }
}
