<?php

namespace App\Listeners;

use App\Events\TicketWorkflowUpdated;
use App\Models\Ticket;
use App\Models\TicketAudit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;

class WriteTicketWorkflowAudit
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
        $ticket = Ticket::find($event->ticketId);

        // If the ticket was deleted or somehow not found, don’t blow up the queue.
        if (! $ticket) {
            return;
        }

        TicketAudit::create([
            'ticket_id'  => $event->ticketId,
            'actor_id'   => Auth::id(),
            'type'       => 'workflow_updated',

            // For now we log what the event tells us (status/priority).
            // In the *next* step, we’ll upgrade this to old/new values properly.
            'changes' => $event->changes ?: [
                'status' => $event->status,
                'priority' => $event->priority,
            ],

            'ip'         => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
