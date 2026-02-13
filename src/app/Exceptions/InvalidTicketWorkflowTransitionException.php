<?php

namespace App\Exceptions;

use Exception;

class InvalidTicketWorkflowTransitionException extends Exception
{
    public static function status(string $from, string $to): self
    {
        return new self("Cannot change status from '{$from}' to '{$to}'.");
    }

    public static function priorityWhileClosed(): self
    {
        return new self("Cannot change priority when ticket is closed.");
    }
}
