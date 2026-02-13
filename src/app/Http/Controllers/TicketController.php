<?php

namespace App\Http\Controllers;

use App\Domain\Tickets\Actions\CreateTicketAction;
use App\Domain\Tickets\Actions\UpdateTicketAction;
use App\Domain\Tickets\Actions\UploadTicketFilesAction;
use App\Domain\Tickets\DTOs\CreateTicketData;
use App\Domain\Tickets\DTOs\UpdateTicketData;
use App\Domain\Tickets\Enums\TicketPriority;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

final class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::query()
            ->where('user_id', request()->user()->id)
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        return view('tickets.create');
    }

    public function store(
        StoreTicketRequest $request,
        CreateTicketAction $action
    ): RedirectResponse {
        $data = new CreateTicketData(
            user: $request->user(),
            subject: $request->string('subject')->toString(),
            description: $request->string('description')->toString(),
            priority: TicketPriority::from($request->string('priority')->toString()),
            attachments: $request->file('attachments', [])
        );

        $ticket = $action->execute($data);

        return redirect()->route('tickets.show', $ticket);
    }

    public function show(Ticket $ticket): View
    {
        Gate::authorize('view', $ticket);

        $ticket->load('files');

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket): View
    {
        Gate::authorize('update', $ticket);

        return view('tickets.edit', [
            'ticket' => $ticket,
            'priorities' => TicketPriority::cases(),
        ]);
    }

    public function update(
        UpdateTicketRequest $request,
        Ticket $ticket,
        UpdateTicketAction $action,
        UploadTicketFilesAction $uploadFiles
    ): RedirectResponse {
        Gate::authorize('update', $ticket);

        $data = new UpdateTicketData(
            ticket: $ticket,
            subject: $request->string('subject')->toString(),
            description: $request->string('description')->toString(),
        );

        $action->execute($data);
        $uploadFiles->execute(
            ticket: $ticket,
            attachments: $request->file('attachments', []),
            userId: $request->user()->id
        );

        return redirect()->route('tickets.show', $ticket);
    }
}
