<?php

namespace App\Listeners;

use App\Domain\Tickets\Enums\TicketStatus;
use App\Events\TicketWorkflowUpdated;
use App\Models\Ticket;
use App\Notifications\TicketClosedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendTicketWorkflowNotification implements ShouldQueue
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
    public function handle(TicketWorkflowUpdated $event): void
    {
        // Keep your log (optional, nice for debugging)
        Log::info('Ticket workflow updated', [
            'ticket_id' => $event->ticketId,
            'status' => $event->status,
            'priority' => $event->priority,
        ]);

        // Only email when status becomes Closed OR Resolved
        if (! in_array($event->status, [
            TicketStatus::Closed->value,
            TicketStatus::Resolved->value,
        ], true)) {
            return;
        }

        $ticket = Ticket::query()
            ->with('user')
            ->findOrFail($event->ticketId);

        $ticket->user->notify(
        new TicketClosedNotification($ticket, $event->status)
        );
    }

}
