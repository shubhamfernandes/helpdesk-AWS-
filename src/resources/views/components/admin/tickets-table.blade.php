<div class="bg-white overflow-hidden shadow-lg sm:rounded-xl">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px]">
            <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="text-center  px-4 sm:px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Creator</th>
                <th class="text-center px-4 sm:px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Subject</th>
                <th class="text-center px-4 sm:px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                <th class="text-center px-4 sm:px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Priority</th>
                <th class="text-center px-4 sm:px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Created</th>
                <th class="text-right px-4 sm:px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Action</th>
            </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
            @forelse($tickets as $ticket)
                @php
                    $ticketPayload = [
                        'id' => $ticket->id,
                        'subject' => $ticket->subject,
                        'description' => $ticket->description,
                        'status' => $ticket->status->value,
                        'priority' => $ticket->priority->value,
                        'creator_name' => $ticket->user->name,
                        'creator_email' => $ticket->user->email,
                        'created_at' => $ticket->created_at->format('M d, Y'),
                        'created_human' => $ticket->created_at->diffForHumans(),
                        'files' => $ticket->files->map(fn ($file) => [
                        'id' => $file->id,
                        'original_name' => $file->original_name,
                        'mime_type' => $file->mime_type,
                        'size_kb' => round($file->size / 1024, 1),
                        'created_human' => $file->created_at->diffForHumans(),
                        'download_url' => route('ticket-files.download', $file),
                    ])->values(),
                    ];
                @endphp

                <tr
                    x-data="{
                        payload: @js($ticketPayload),

                        rowStatus: @js($ticket->status->value),
                        rowPriority: @js($ticket->priority->value),

                        statusMeta: @js(collect(\App\Domain\Tickets\Enums\TicketStatus::cases())
                            ->mapWithKeys(fn($s) => [$s->value => ['label' => $s->label(), 'badge' => $s->badgeClasses()]])
                            ->all()),

                        priorityMeta: @js(collect(\App\Domain\Tickets\Enums\TicketPriority::cases())
                            ->mapWithKeys(fn($p) => [$p->value => ['label' => $p->label(), 'badge' => $p->badgeClasses(), 'icon' => $p->icon()]])
                            ->all()),
                    }"
                    x-on:ticket-updated.window="
                        if ($event.detail.id === {{ $ticket->id }}) {
                            rowStatus = $event.detail.status;
                            rowPriority = $event.detail.priority;

                            //  keep modal payload updated too
                            payload.status = $event.detail.status;
                            payload.priority = $event.detail.priority;
                        }
                    "
                    class="hover:bg-gray-50 transition-colors duration-150"
                >
                    <!-- Creator -->
                    <td class="px-4 text-center sm:px-6 py-4 whitespace-nowrap">
                        <button
                            type="button"
                            class="text-sm font-medium text-gray-900 hover:underline text-left"
                            x-on:click="$dispatch('open-ticket', payload)"
                        >
                            {{ $ticket->user->name }}
                        </button>
                        <div class="text-xs text-gray-500 hidden sm:block">{{ $ticket->user->email }}</div>
                    </td>

                    <!-- Subject -->
                    <td class="px-4 text-center sm:px-6 py-4">
                        <button
                            type="button"
                            class="text-sm font-medium text-gray-900 truncate hover:underline text-center w-full"
                            title="{{ $ticket->subject }}"
                            x-on:click="$dispatch('open-ticket', payload)"
                        >
                            {{ \Illuminate\Support\Str::limit($ticket->subject, 50) }}
                        </button>
                        <div class="text-xs text-gray-500 mt-1">#{{ $ticket->id }}</div>
                    </td>

                    <!-- Status (reactive) -->
                    <td class="px-4 text-center sm:px-6 py-4 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                            :class="statusMeta[rowStatus].badge"
                            x-text="statusMeta[rowStatus].label"
                        ></span>
                    </td>

                    <!-- Priority (reactive) -->
                    <td class="px-4 text-center sm:px-6 py-4 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                            :class="priorityMeta[rowPriority].badge"
                        >
                            <span class="mr-1" x-text="priorityMeta[rowPriority].icon"></span>
                            <span x-text="priorityMeta[rowPriority].label"></span>
                        </span>
                    </td>

                    <!-- Created -->
                    <td class="px-4 text-center sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <div class="flex flex-col">
                            <span class="font-medium text-gray-700">{{ $ticket->created_at->format('M d, Y') }}</span>
                            <span class="text-xs text-gray-400">{{ $ticket->created_at->diffForHumans() }}</span>
                        </div>
                    </td>

                    <!-- Action -->
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-right">
                        <button
                            type="button"
                            class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium"
                            x-on:click="$dispatch('open-ticket', payload)"
                        >
                            View
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-gray-500">
                        No tickets found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($tickets->hasPages())
        <div class="px-4 sm:px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $tickets->links() }}
        </div>
    @endif
</div>
