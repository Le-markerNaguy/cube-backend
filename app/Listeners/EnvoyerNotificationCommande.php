<?php

namespace App\Listeners;

use App\Events\CommandeStatutChange;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class EnvoyerNotificationCommande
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
    public function handle(CommandeStatutChange $event)
    {
        $commande = $event->commande;

        $commande->user->notify(
            new CommandeStatusNotification($commande)
        );
    }
}
