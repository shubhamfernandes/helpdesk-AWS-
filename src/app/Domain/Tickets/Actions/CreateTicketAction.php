<?php

namespace App\Domain\Tickets\Actions;

use App\Domain\Tickets\DTOs\CreateTicketData;
use App\Domain\Tickets\Enums\TicketStatus;
use App\Events\TicketCreated;
use App\Models\Ticket;
use App\Models\TicketFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Throwable;

final class CreateTicketAction
{

    public function execute(CreateTicketData $data): Ticket
    {
        $storedPaths = []; // track files we actually wrote to disk

        try {
            return DB::transaction(function () use ($data, &$storedPaths) {
                $ticket = Ticket::create([
                    'user_id' => $data->user->id,
                    'subject' => $data->subject,
                    'description' => $data->description,
                    'status' => TicketStatus::Open,
                    'priority' => $data->priority,
                ]);

                foreach ($data->attachments as $uploadedFile) {
                    if (! $uploadedFile->isValid()) {
                        continue;
                    }

                    $filename = (string) Str::uuid() . '.' . $uploadedFile->getClientOriginalExtension();
                    $directory = "ticket-files/{$ticket->id}";
                    $path = "{$directory}/{$filename}";

                    Storage::disk('ticket_attachments')->putFileAs($directory, $uploadedFile, $filename);

                    // track for cleanup if the DB transaction fails
                    $storedPaths[] = $path;

                    TicketFile::create([
                        'ticket_id'     => $ticket->id,
                        'uploaded_by'   => $data->user->id,
                        'disk'          => 'ticket_attachments',
                        'path'          => $path,
                        'original_name' => $uploadedFile->getClientOriginalName(),
                        'mime_type'     => $uploadedFile->getClientMimeType(),
                        'size'          => $uploadedFile->getSize(),
                    ]);
                }

                event(new TicketCreated(
                    ticketId: $ticket->id,
                    priority: $ticket->priority->value,
                ));

                return $ticket;
            });
        } catch (Throwable $e) {
            // If DB rolled back but files were already written, delete them
            foreach ($storedPaths as $path) {
                Storage::disk('ticket_attachments')->delete($path);
            }

            throw $e; // let Laravel handle/report it
        }
    }


}
