<?php

namespace App\Domain\Tickets\Actions;

use App\Domain\Tickets\DTOs\UpdateTicketWorkflowData;
use App\Events\TicketWorkflowUpdated;
use App\Exceptions\InvalidTicketWorkflowTransitionException;

final class UpdateTicketWorkflowAction
{
    public function execute(UpdateTicketWorkflowData $data): void
    {
        $currentStatus = $data->ticket->status;

        // Rule 1: Validate status transition
        if (! $currentStatus->canTransitionTo($data->status)) {
            throw InvalidTicketWorkflowTransitionException::status(
                from: $currentStatus->value,
                to: $data->status->value
            );
        }

        // Rule 2: If ticket is closed, you cannot change priority
        // (unless you're reopening in the same request)
        $isCurrentlyClosed = $currentStatus->value === 'closed';
        $isReopening = $isCurrentlyClosed && $data->status->value !== 'closed';

        if ($isCurrentlyClosed && ! $isReopening) {
            // status stayed closed -> priority change is not allowed
            if ($data->ticket->priority->value !== $data->priority->value) {
                throw InvalidTicketWorkflowTransitionException::priorityWhileClosed();
            }
        }

        $old = [
            'status' => $data->ticket->status->value,
            'priority' => $data->ticket->priority->value,
        ];

        $data->ticket->update([
            'status' => $data->status,
            'priority' => $data->priority,
        ]);

        $new = [
            'status' => $data->ticket->status->value,
            'priority' => $data->ticket->priority->value,
        ];

        event(new TicketWorkflowUpdated(
            ticketId: $data->ticket->id,
            status: $data->status->value,
            priority: $data->priority->value,
            changes: [
                'old' => $old,
                'new' => $new,
            ],
        ));
    }
}
