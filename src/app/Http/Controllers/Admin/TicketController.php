<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Tickets\Actions\UpdateTicketWorkflowAction;
use App\Domain\Tickets\DTOs\UpdateTicketWorkflowData;
use App\Domain\Tickets\Enums\TicketPriority;
use App\Domain\Tickets\Enums\TicketStatus;
use App\Exceptions\InvalidTicketWorkflowTransitionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTicketWorkflowRequest;
use App\Http\Resources\TicketWorkflowResource;
use App\Models\Ticket;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::query()
                        ->with(['user', 'files'])
                        ->latest()
                        ->paginate(10);

        return view('admin.tickets.index', compact('tickets'));
    }

   public function updateWorkflow(
    UpdateTicketWorkflowRequest $request,
    Ticket $ticket,
    UpdateTicketWorkflowAction $action
) {
        try {
            $data = new UpdateTicketWorkflowData(
                ticket: $ticket,
                status: TicketStatus::from($request->string('status')->toString()),
                priority: TicketPriority::from($request->string('priority')->toString())
            );

            $action->execute($data);

            $ticket->refresh()->load('files');

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'ticket' => new TicketWorkflowResource($ticket),
                    'message' => 'Workflow updated',
                ]);
            }

            return back()->with('success', 'Workflow updated');
        } catch (InvalidTicketWorkflowTransitionException $e) {

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withErrors(['workflow' => $e->getMessage()]);
        }
    }
}
