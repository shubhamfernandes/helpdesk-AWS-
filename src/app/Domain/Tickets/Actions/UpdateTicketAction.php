<?php

namespace App\Domain\Tickets\Actions;

use App\Domain\Tickets\DTOs\UpdateTicketData;
use App\Models\Ticket;

final class UpdateTicketAction
{
    public function execute(UpdateTicketData $data): Ticket
    {
        $ticket = $data->ticket;

        $ticket->update([
            'subject' => $data->subject,
            'description' => $data->description
        ]);

        return $ticket->refresh();
    }
}
