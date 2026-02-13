<?php

namespace App\Domain\Tickets\DTOs;

use App\Domain\Tickets\Enums\TicketPriority;
use App\Models\Ticket;

final class UpdateTicketData
{
    public function __construct(
        public Ticket $ticket,
        public string $subject,
        public string $description
    ) {}
}
