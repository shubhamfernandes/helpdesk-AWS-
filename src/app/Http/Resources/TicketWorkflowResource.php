<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class TicketWorkflowResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var \App\Models\Ticket $ticket */
        $ticket = $this->resource;

        return [
            'id' => $ticket->id,

            'status' => $ticket->status->value,
            'status_label' => $ticket->status->label(),
            'status_badge' => $ticket->status->badgeClasses(),

            'priority' => $ticket->priority->value,
            'priority_label' => $ticket->priority->label(),
            'priority_badge' => $ticket->priority->badgeClasses(),
            'priority_icon' => $ticket->priority->icon(),
            'files' => $ticket->relationLoaded('files')
                ? $ticket->files->map(fn ($file) => [
                    'id' => $file->id,
                    'original_name' => $file->original_name,
                    'mime_type' => $file->mime_type,
                    'size_kb' => round($file->size / 1024, 1),
                    'created_human' => $file->created_at->diffForHumans(),
                    'download_url' => route('ticket-files.download', $file),
                ])
                : [],
        ];
    }
}
