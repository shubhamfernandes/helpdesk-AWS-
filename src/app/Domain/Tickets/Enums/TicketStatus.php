<?php

namespace App\Domain\Tickets\Enums;

enum TicketStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::InProgress => 'In Progress',
            self::Resolved => 'Resolved',
            self::Closed => 'Closed',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Open       => 'bg-blue-100 text-blue-800 ring-1 ring-inset ring-blue-200',
            self::InProgress => 'bg-amber-100 text-amber-800 ring-1 ring-inset ring-amber-200',
            self::Resolved   => 'bg-orange-100 text-orange-800 ring-1 ring-inset ring-orange-200',
            self::Closed     => 'bg-red-100 text-red-800 ring-1 ring-inset ring-red-200',
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    /**
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Open => [self::InProgress, self::Closed],
            self::InProgress => [self::Resolved, self::Closed],
            self::Resolved => [self::Closed, self::InProgress], // allow “reopen”
            self::Closed => [self::InProgress], // allow “reopen”
        };
    }

}
