<?php

namespace App\Domain\Tickets\Actions;

use App\Models\Ticket;
use App\Models\TicketFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

final class UploadTicketFilesAction
{
    /**
     * @param UploadedFile[] $attachments
     */
    public function execute(Ticket $ticket, array $attachments, int $userId): void
    {
        if (empty($attachments)) {
            return;
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use ($ticket, $attachments, $userId, &$storedPaths) {
                foreach ($attachments as $uploadedFile) {
                    if (! $uploadedFile instanceof UploadedFile || ! $uploadedFile->isValid()) {
                        continue;
                    }

                    $filename = (string) Str::uuid() . '.' . $uploadedFile->getClientOriginalExtension();
                    $directory = "ticket-files/{$ticket->id}";
                    $path = "{$directory}/{$filename}";

                    Storage::disk('ticket_attachments')->putFileAs($directory, $uploadedFile, $filename);

                    // Track for cleanup if the DB transaction fails
                    $storedPaths[] = $path;

                    TicketFile::create([
                        'ticket_id'     => $ticket->id,
                        'uploaded_by'   => $userId,
                        'disk'          => 'ticket_attachments',
                        'path'          => $path,
                        'original_name' => $uploadedFile->getClientOriginalName(),
                        'mime_type'     => $uploadedFile->getClientMimeType(),
                        'size'          => $uploadedFile->getSize(),
                    ]);
                }
            });
        } catch (Throwable $e) {
            // Best-effort cleanup for files already written if DB rolls back
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            throw $e;
        }
    }
}
