<?php

namespace App\Http\Controllers;

use App\Models\TicketFile;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

final class TicketFileController extends Controller
{
    public function download(TicketFile $file)
    {
        Gate::authorize('download', $file);

        // If your DB stores disk names like "local" and "ticket_attachments" (s3),
        // treat these as cloud disks that should use signed URLs:
        $cloudDisks = ['s3', 'ticket_attachments'];

        // 1) Local files: keep the current behavior
        if (!in_array($file->disk, $cloudDisks, true)) {
            return Storage::disk($file->disk)->download($file->path, $file->original_name);
        }

        // 2) S3/private bucket: generate a temporary signed URL and redirect to it
        $url = Storage::disk($file->disk)->temporaryUrl(
            $file->path,
            now()->addMinutes(10),
            [
                // This makes the downloaded filename nice in the browser
                'ResponseContentDisposition' => 'attachment; filename="'.$file->original_name.'"',
            ]
        );

        return redirect()->away($url);
    }
}
