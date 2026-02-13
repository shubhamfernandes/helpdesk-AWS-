<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketClosedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly Ticket $ticket,
        public readonly string $status
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
     {
        return (new MailMessage)
            ->subject("Your ticket #{$this->ticket->id} has been closed")
            ->greeting("Hi {$notifiable->name},")
            ->line("Your support ticket has been marked as " . ucfirst(str_replace('_', ' ', $this->status)) . ".")
            ->line("Subject: {$this->ticket->subject}")
            ->action('View ticket', route('tickets.show', $this->ticket))
            ->line('If you think this was closed by mistake, reply to this email or reopen the ticket.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
