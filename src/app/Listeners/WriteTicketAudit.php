<?php

namespace App\Listeners;

use App\Events\TicketCreated;
use App\Models\TicketAudit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;

class WriteTicketAudit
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
        TicketAudit::create([
            'ticket_id'  => $event->ticketId,
            'actor_id'   => Auth::id(),
            'type'       => 'created',
            'changes'    => [
                'priority' => $event->priority,
            ],
            'ip'         => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
