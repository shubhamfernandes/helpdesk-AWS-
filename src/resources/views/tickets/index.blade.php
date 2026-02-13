<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Support Tickets
        </h2>

        <x-primary-button onclick="window.location='{{ route('tickets.create') }}'">
            Create Ticket
        </x-primary-button>
    </div>
</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl">

                @if($tickets->count() === 0)
                    <!-- Empty State -->
                    <div class="text-center py-16 px-6">
                        <svg class="mx-auto h-24 w-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="mt-4 text-lg font-semibold text-gray-900">No tickets yet</h3>
                        <p class="mt-2 text-sm text-gray-500 max-w-sm mx-auto">
                            Get started by creating your first support ticket. Our team is here to help!
                        </p>
                        <div class="mt-6 mb-6">
                            <a href="{{ route('tickets.create') }}">
                            <x-primary-button>
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Create Your First Ticket
                                </x-primary-button>
                            </a>
                        </div>
                    </div>
                @else
                    <!-- Tickets Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="text-center px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        ID
                                    </th>
                                    <th class="text-center px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Subject
                                    </th>
                                    <th class="text-center px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="text-center px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Priority
                                    </th>
                                    <th class="text-center px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Created
                                    </th>
                                    <th class="text-right px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($tickets as $ticket)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <!-- ID -->
                                        <td class="px-6 text-center py-4 whitespace-nowrap">
                                            <span class="text-sm font-mono text-gray-900">#{{ $ticket->id }}</span>
                                        </td>

                                        <!-- Subject -->
                                        <td class="px-6 text-center py-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ Str::limit($ticket->subject, 50) }}
                                            </div>
                                        </td>

                                        <!-- Status -->
                                        <td class="px-6 text-center py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $ticket->status->badgeClasses() }}">
                                                {{ $ticket->status->label() }}
                                            </span>
                                        </td>

                                        <!-- Priority -->
                                        <td class="px-6 text-center py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $ticket->priority->badgeClasses() }}">
                                                <span class="mr-1">{{ $ticket->priority->icon() }}</span>
                                                {{ $ticket->priority->label() }}
                                            </span>
                                        </td>

                                        <!-- Created -->
                                        <td class="px-6 text-center py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">
                                                {{ $ticket->created_at->diffForHumans() }}
                                            </div>
                                            <div class="text-xs text-gray-400">
                                                {{ $ticket->created_at->format('M d, Y') }}
                                            </div>
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a
                                                href="{{ route('tickets.show', $ticket) }}"
                                                class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition"
                                            >
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($tickets->hasPages())
                        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                            {{ $tickets->links() }}
                        </div>
                    @endif
                @endif

            </div>

            <!-- Stats Cards (Optional) -->
            @if($tickets->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Tickets</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $tickets->total() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
