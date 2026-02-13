<?php

namespace App\Domain\Tickets\DTOs;

use App\Domain\Tickets\Enums\TicketPriority;
use App\Domain\Tickets\Enums\TicketStatus;
use App\Models\Ticket;

final readonly class UpdateTicketWorkflowData
{
    public function __construct(
        public Ticket $ticket,
        public TicketStatus $status,
        public TicketPriority $priority,
    ) {}
}
