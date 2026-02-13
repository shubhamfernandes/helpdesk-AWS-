<?php

namespace App\Domain\Tickets\DTOs;

use App\Domain\Tickets\Enums\TicketPriority;
use App\Models\User;
use Illuminate\Http\UploadedFile;

final class CreateTicketData
{
    /**
     * @param UploadedFile[] $attachments
     */
    public function __construct(
        public User $user,
        public string $subject,
        public string $description,
        public TicketPriority $priority,
        public array $attachments = [],
    ) {}
}
