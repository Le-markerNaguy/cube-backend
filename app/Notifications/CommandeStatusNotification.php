<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommandeStatusNotification extends Notification
{
    use Queueable;

    private $commande;

    /**
     * Create a new notification instance.
     */
    public function __construct($commande)
    {
        $this->commande = $commande;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database']; // pour in-app notification
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'commande_id' => $this->commande->id,
            'statut' => $this->commande->statut_commande,
            'message' => $this->message()
        ];
    }

    /**
     * Get the mail representation of the notification (optionnel).
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line($this->message())
            ->action('Voir la commande', url('/commandes/' . $this->commande->id));
    }

    /**
     * Get the array representation of the notification.
     */
    private function message(): string
    {
        return match ($this->commande->statut_commande) {
            'en_preparation' => "Votre commande #{$this->commande->id} est en préparation.",
            'en_livraison' => "Votre commande #{$this->commande->id} est en livraison 🚚.",
            'livree' => "Votre commande #{$this->commande->id} a été livrée 🎉.",
            default => "Mise à jour de votre commande."
        };
    }
}
