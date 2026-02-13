<?php

namespace App\Listeners;

use App\Domain\Tickets\Enums\TicketPriority;
use App\Events\TicketCreated;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\HighPriorityTicketCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyAdminsOnHighPriorityTicket implements ShouldQueue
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
    public function handle(TicketCreated $event): void
    {
        // Only alert admins for HIGH priority
        if ($event->priority !== TicketPriority::High->value) {
            return;
        }

        $ticket = Ticket::query()
            ->with('user')
            ->findOrFail($event->ticketId);

        $admins = User::query()
            ->where('is_admin', true)
            ->get();

        foreach ($admins as $admin) {
            $admin->notify(new HighPriorityTicketCreatedNotification($ticket));
        }
    }
}
