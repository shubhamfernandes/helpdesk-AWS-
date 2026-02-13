<?php

namespace App\Jobs;

use App\Domain\Tickets\Enums\TicketPriority;
use App\Domain\Tickets\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\HighPriorityOpenTicketsReminderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendHighPriorityOpenTicketsReminderJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
       public function handle(): void
        {
            $count = Ticket::query()
                ->where('priority', TicketPriority::High)
                ->where('status', TicketStatus::Open)
                ->count();

            // Get the single meta row (or create it)
            $meta = DB::table('ticket_reminder_meta')->first();

            if (!$meta) {
                DB::table('ticket_reminder_meta')->insert([
                    'last_sent_at' => null,
                    'last_high_priority_count' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $meta = DB::table('ticket_reminder_meta')->first();
            }

            // If count hasn't changed, do nothing
            if ($meta->last_high_priority_count === $count) {
                return;
            }

            if ($count === 0) {
                return;
            }

            $admins = User::query()
                ->where('is_admin', true)
                ->get();

            foreach ($admins as $admin) {
                $admin->notify(
                    new HighPriorityOpenTicketsReminderNotification($count)
                );
            }

            // Update meta after successful send
            DB::table('ticket_reminder_meta')
                ->where('id', $meta->id)
                ->update([
                    'last_sent_at' => now(),
                    'last_high_priority_count' => $count,
                    'updated_at' => now(),
                ]);
        }



}
