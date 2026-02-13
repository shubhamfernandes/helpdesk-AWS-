<x-modal name="ticket-workflow" maxWidth="2xl" focusable>
    <div class="px-6 py-4 border-b flex items-start justify-between gap-4">
        <div class="min-w-0">
            <h3 class="text-lg font-semibold text-gray-900 truncate" x-text="ticket?.subject"></h3>

            <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm text-gray-500">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 min-w-0">
                    <span class="font-medium text-gray-700" x-text="ticket?.creator_name"></span>
                    <span class="text-gray-400">•</span>
                    <span class="break-all" x-text="ticket?.creator_email"></span>
                </div>

                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-gray-500">
                    <span x-text="ticket?.created_at"></span>
                    <span class="text-gray-400">•</span>
                    <span x-text="ticket?.created_human"></span>
                </div>
            </div>
        </div>

        <button
            type="button"
            class="shrink-0 inline-flex items-center justify-center w-9 h-9 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100"
            @click="close()"
            aria-label="Close"
        >
            ✕
        </button>
    </div>

    <div class="px-6 py-4 space-y-4">
        <form
            x-ref="workflowForm"
            method="POST"
            :action="`{{ url('/admin/tickets') }}/${ticket?.id}/workflow`"
            class="grid grid-cols-1 gap-4"
            @submit.prevent="save()"
        >
            @csrf
            @method('PATCH')

            {{-- AJAX error --}}
            <template x-if="error">
                <div class="rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700" x-text="error"></div>
            </template>

            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Description</h4>
                <div class="text-sm text-gray-700 whitespace-pre-line" x-text="ticket?.description"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">
                        Status
                    </label>

                    {{-- keep name=status so it submits --}}
                    <x-select-input
                        name="status"
                        x-model="ticket.status"
                        class="w-full rounded-lg text-sm shadow-sm"
                    >
                        @foreach(\App\Domain\Tickets\Enums\TicketStatus::cases() as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </x-select-input>

                    <p class="mt-2 text-xs text-gray-500">
                        Tip: closing a ticket locks priority until you reopen it.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">
                        Priority
                    </label>

                    {{-- disabled selects don't submit --}}
                    <input type="hidden" name="priority" x-bind:value="ticket ? ticket.priority : ''">

                    <x-select-input
                        x-model="ticket.priority"
                        x-bind:disabled="ticket && ticket.status === 'closed'"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm shadow-sm disabled:bg-gray-100 disabled:text-gray-500 disabled:cursor-not-allowed"
                    >
                        @foreach(\App\Domain\Tickets\Enums\TicketPriority::cases() as $priority)
                            <option value="{{ $priority->value }}">{{ $priority->label() }}</option>
                        @endforeach
                    </x-select-input>

                    <p class="mt-2 text-xs text-gray-500" x-show="ticket && ticket.status === 'closed'">
                        Priority is locked while the ticket is closed.
                    </p>
                </div>
            </div>

                <div>
                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Attachments</h4>

                    <template x-if="!ticket?.files || ticket.files.length === 0">
                        <div class="text-sm text-gray-500">No attachments uploaded.</div>
                    </template>

                    <template x-if="ticket?.files && ticket.files.length > 0">
                        <ul class="space-y-2">
                            <template x-for="file in ticket.files" :key="file.id">
                                <li class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-lg px-3 py-2">
                                    <div class="min-w-0">
                                        <div class="font-medium text-gray-900 truncate" x-text="file.original_name"></div>
                                        <div class="text-xs text-gray-500" x-text="`${file.mime_type} • ${file.size_kb} KB • ${file.created_human}`"></div>
                                    </div>

                                    <a
                                        class="px-3 py-2 rounded bg-blue-600 text-white text-sm hover:bg-blue-700"
                                        :href="file.download_url"
                                    >
                                        Download
                                    </a>
                                </li>
                            </template>
                        </ul>
                    </template>
                </div>



            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" class="px-4 py-2 rounded border" @click="close()">
                    Close
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-60"
                    :disabled="saving"
                >
                    <span x-text="saving ? 'Saving...' : 'Save'"></span>
                </button>
            </div>
        </form>
    </div>
</x-modal>
