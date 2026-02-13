<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Ticket Details
                </h2>
                <p class="text-sm text-gray-500">#{{ $ticket->id }}</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('tickets.index') }}">
                    <x-secondary-button>
                        Back
                    </x-secondary-button>
                </a>

                @can('update', $ticket)
                    <a href="{{ route('tickets.edit', $ticket) }}">
                        <x-primary-button>Edit</x-primary-button>
                    </a>
                @endcan

                @cannot('update', $ticket)
                    <div class="text-sm text-gray-500">
                        This ticket is {{ $ticket->status->label() }} and can’t be edited.
                    </div>
                @endcannot
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200">

                <div class="px-8 p-6 border-b border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">
                        {{ $ticket->subject }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-3">
                        <td class="px-6 p-6 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $ticket->status->badgeClasses() }}">
                                                {{ $ticket->status->label() }}
                                            </span>
                        </td>

                        <td class="px-6 text-center p-6 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $ticket->priority->badgeClasses() }}">
                                                <span class="mr-1">{{ $ticket->priority->icon() }}</span>
                                                {{ $ticket->priority->label() }}
                                            </span>
                         </td>

                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 text-sm text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Created {{ $ticket->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>

                <div class="px-8 p-6">
                    <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wide mb-4">
                        Description
                    </h3>
                    <div class="text-base text-gray-700 whitespace-pre-line leading-relaxed">
                        {{ $ticket->description }}
                    </div>
                </div>

                <div class="px-8 p-6 border-t border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wide mb-4">
                        Attachments
                    </h3>

                    @if($ticket->files->isEmpty())
                        <p class="text-sm text-gray-500">No attachments uploaded.</p>
                    @else
                        <ul class="space-y-2">
                            @foreach($ticket->files as $file)
                                <li class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-lg px-4 py-3">
                                    <div class="min-w-0">
                                        <div class="font-medium text-gray-900 truncate">
                                            {{ $file->original_name }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $file->mime_type }} • {{ number_format($file->size / 1024, 1) }} KB • Uploaded {{ $file->created_at->diffForHumans() }}
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @can('download', $file)
                                            <a href="{{ route('ticket-files.download', $file) }}">
                                                <x-primary-button>Download</x-primary-button>
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">No access</span>
                                        @endcan
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>


            </div>
        </div>
    </div>
</x-app-layout>
