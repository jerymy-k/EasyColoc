<?php

namespace App\Notifications;

use App\Models\Colocation;
use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class InvitationNotification extends Notification 
{
    use Queueable;

    protected $invitation;
    protected $colocation;
    protected $needsAccount;

    public function __construct(Invitation $invitation, Colocation $colocation, $needsAccount = false)
    {
        $this->invitation = $invitation;
        $this->colocation = $colocation;
        $this->needsAccount = $needsAccount;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $acceptUrl = route('colocations.invitations.accept', $this->invitation->token);
        
        $mailMessage = (new MailMessage)
            ->subject("Invitation à rejoindre {$this->colocation->name} sur ColocManager")
            ->greeting("Bonjour !")
            ->line("**{$this->invitation->inviter->name}** vous invite à rejoindre la colocation **{$this->colocation->name}** sur ColocManager.")
            ->line("---");

        if ($this->needsAccount) {
            $mailMessage->line("Pour accepter cette invitation, vous devez d'abord créer un compte.");
            $registerUrl = route('register', ['email' => $this->invitation->email, 'invitation' => $this->invitation->token]);
            $mailMessage->action('Créer un compte et rejoindre', $registerUrl);
        } else {
            $mailMessage->line("Connectez-vous à votre compte pour rejoindre cette colocation.");
            $mailMessage->action('Accepter l\'invitation', $acceptUrl);
        }

        $mailMessage->line("---")
            ->line("Si vous n'êtes pas intéressé, vous pouvez ignorer cet email")
            ->line("---");
        
        return $mailMessage;
    }
}