<?php

namespace App\Http\Controllers;

use App\Enums\AssetStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Asset;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function assets(Request $request): View
    {
        $user = $request->user();

        $assets = $this->accessibleAssetsQuery($user->id, $user->department_id)
            ->with('department')
            ->latest()
            ->get();

        return view('employee.assets.index', compact('assets'));
    }

    public function tickets(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();

        $tickets = $request->user()
            ->reportedTickets()
            ->with(['asset', 'assignee'])
            ->when(
                TicketStatus::tryFrom($statusFilter),
                fn (Builder $query, TicketStatus $status) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('employee.tickets.index', compact('tickets', 'statusFilter'));
    }

    public function createTicket(Request $request): View
    {
        $user = $request->user();

        $assets = $this->accessibleAssetsQuery($user->id, $user->department_id)
            ->where('status', '!=', AssetStatus::Retired)
            ->orderBy('name')
            ->get();

        return view('employee.tickets.create', compact('assets'));
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'asset_id' => ['required', 'integer', 'exists:assets,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
        ]);

        // Ensure the selected asset belongs to this employee or is shared in their department
        $assetAllowed = $this->accessibleAssetsQuery($user->id, $user->department_id)
            ->where('status', '!=', AssetStatus::Retired)
            ->where('id', $validated['asset_id'])
            ->exists();

        if (! $assetAllowed) {
            return back()
                ->withErrors(['asset_id' => 'You can only report issues for your assigned or department-shared assets.'])
                ->withInput();
        }

        $ticket = Ticket::create([
            'ticket_code' => Ticket::generateCode(),
            'asset_id' => $validated['asset_id'],
            'reporter_id' => $user->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => TicketStatus::Open,
        ]);

        return redirect()
            ->route('employee.tickets.show', $ticket)
            ->with('success', "Ticket {$ticket->ticket_code} created successfully.");
    }

    public function showTicket(Request $request, Ticket $ticket): View
    {
        abort_unless($ticket->reporter_id === $request->user()->id, 403);

        $ticket->load([
            'asset.department',
            'assignee',
            'publicComments.user',
        ]);

        return view('employee.tickets.show', compact('ticket'));
    }

    public function storeComment(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_unless($ticket->reporter_id === $request->user()->id, 403);

        if ($ticket->status === TicketStatus::Closed) {
            return back()->with('error', 'Cannot add comments to a closed ticket.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $ticket->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_internal' => false, // Always forced public for employees
        ]);

        return back()->with('success', 'Reply added.');
    }

    private function accessibleAssetsQuery(int $userId, ?int $departmentId): Builder
    {
        return Asset::query()->where(function (Builder $query) use ($userId, $departmentId) {
            $query->where('assigned_user_id', $userId);

            if ($departmentId !== null) {
                $query->orWhere(function (Builder $subQuery) use ($departmentId) {
                    $subQuery->whereNull('assigned_user_id')
                        ->where('department_id', $departmentId);
                });
            }
        });
    }
}