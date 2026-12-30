<?php

namespace App\Http\Controllers;

use App\Enums\AssetCategory;
use App\Enums\AssetStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Asset;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;


class TechnicianController extends Controller
{
    // -------------------------------------------------------------------------
    // Tickets
    // -------------------------------------------------------------------------

    public function tickets(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();
        $priorityFilter = $request->string('priority')->toString();
        $assignedFilter = $request->string('assigned')->toString();
        $search = trim($request->string('search')->toString());

        $tickets = Ticket::with(['asset', 'reporter', 'assignee'])
            ->when(
                TicketStatus::tryFrom($statusFilter),
                fn (Builder $query, TicketStatus $status) => $query->where('status', $status)
            )
            ->when(
                TicketPriority::tryFrom($priorityFilter),
                fn (Builder $query, TicketPriority $priority) => $query->where('priority', $priority)
            )
            ->when($assignedFilter === 'me', fn (Builder $query) => $query->where('assigned_to_id', $request->user()->id))
            ->when($assignedFilter === 'unassigned', fn (Builder $query) => $query->whereNull('assigned_to_id'))
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $sub) use ($search) {
                    $sub->where('ticket_code', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('technician.tickets.index', compact(
            'tickets',
            'statusFilter',
            'priorityFilter',
            'assignedFilter',
            'search'
        ));
    }

    public function showTicket(Ticket $ticket): View
    {
        $ticket->load([
            'asset.department',
            'asset.assignedUser',
            'reporter.department',
            'assignee',
            'publicComments.user',
            'internalNotes.user',
        ]);

        $technicians = User::whereIn('role', [UserRole::Technician, UserRole::Admin])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('technician.tickets.show', compact('ticket', 'technicians'));
    }

    public function updateTicket(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(TicketStatus::class)],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
            'assigned_to_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->whereIn('role', [UserRole::Technician->value, UserRole::Admin->value])
                    ->where('is_active', true)),
            ],
        ]);

        $newStatus = TicketStatus::from($validated['status']);

        $resolvedAt = match (true) {
            in_array($newStatus, [TicketStatus::Resolved, TicketStatus::Closed], true) => $ticket->resolved_at ?? now(),
            default => null,
        };

        $ticket->update([
            'status' => $newStatus,
            'priority' => $validated['priority'],
            'assigned_to_id' => $validated['assigned_to_id'] ?? null,
            'resolved_at' => $resolvedAt,
        ]);

        return back()->with('success', "Ticket {$ticket->ticket_code} updated.");
    }

    public function storeComment(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        $isInternal = $request->boolean('is_internal');

        $ticket->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_internal' => $isInternal,
        ]);

        $message = $isInternal ? 'Internal note added.' : 'Public reply sent.';

        return back()->with('success', $message);
    }

    // -------------------------------------------------------------------------
    // Hardware Assets CRUD
    // -------------------------------------------------------------------------

    public function assets(Request $request): View
    {
        $categoryFilter = $request->string('category')->toString();
        $statusFilter = $request->string('status')->toString();
        $search = trim($request->string('search')->toString());

        $assets = Asset::with(['assignedUser', 'department'])
            ->withCount('tickets')
            ->when(
                AssetCategory::tryFrom($categoryFilter),
                fn (Builder $query, AssetCategory $category) => $query->where('category', $category)
            )
            ->when(
                AssetStatus::tryFrom($statusFilter),
                fn (Builder $query, AssetStatus $status) => $query->where('status', $status)
            )
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $sub) use ($search) {
                    $sub->where('serial_number', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('technician.assets.index', compact('assets', 'categoryFilter', 'statusFilter', 'search'));
    }

    public function createAsset(): View
    {
        $users = User::where('is_active', true)->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('technician.assets.create', compact('users', 'departments'));
    }

    public function storeAsset(Request $request): RedirectResponse
    {
        $request->merge([
            'serial_number' => strtoupper(trim($request->string('serial_number')->toString())),
        ]);

        $validated = $request->validate([
            'serial_number' => ['required', 'string', 'max:100', 'unique:assets,serial_number'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::enum(AssetCategory::class)],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::enum(AssetStatus::class)],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Asset::create($validated);

        return redirect()
            ->route('tech.assets.index')
            ->with('success', "Asset {$validated['serial_number']} registered.");
    }

    public function editAsset(Asset $asset): View
    {
        $users = User::where('is_active', true)->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('technician.assets.edit', compact('asset', 'users', 'departments'));
    }

    public function updateAsset(Request $request, Asset $asset): RedirectResponse
    {
        $request->merge([
            'serial_number' => strtoupper(trim($request->string('serial_number')->toString())),
        ]);

        $validated = $request->validate([
            'serial_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('assets', 'serial_number')->ignore($asset->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::enum(AssetCategory::class)],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::enum(AssetStatus::class)],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $asset->update($validated);

        return redirect()
            ->route('tech.assets.index')
            ->with('success', "Asset {$asset->serial_number} updated.");
    }

    public function destroyAsset(Asset $asset): RedirectResponse
    {
        if ($asset->tickets()->exists()) {
            return back()->with(
                'error',
                'Cannot delete an asset that has ticket history. Change its status to Retired instead.'
            );
        }

        $serial = $asset->serial_number;
        $asset->delete();

        return redirect()
            ->route('tech.assets.index')
            ->with('success', "Asset {$serial} deleted.");
    }

    // -------------------------------------------------------------------------
    // Killer Feature: Serial Number Lookup
    // -------------------------------------------------------------------------

    public function lookupSerial(Request $request): View
    {
        $serial = strtoupper(trim($request->string('serial')->toString()));
        $asset = null;

        if ($serial !== '') {
            $asset = Asset::with([
                'assignedUser.department',
                'department',
                'tickets' => fn ($query) => $query->with(['reporter', 'assignee'])->latest(),
            ])
                ->whereRaw('UPPER(serial_number) = ?', [$serial])
                ->first();
        }

        return view('technician.serial-lookup', compact('serial', 'asset'));
    }

    // -------------------------------------------------------------------------
    // PDF Report
    // -------------------------------------------------------------------------

    public function assetSheetPdf(Request $request, Asset $asset): Response
    {
        $asset->load([
            'assignedUser.department',
            'department',
            'tickets' => fn ($query) => $query->with(['reporter', 'assignee'])->latest(),
        ]);

        $pdf = Pdf::loadView('pdf.asset-sheet', [
            'asset' => $asset,
            'generatedBy' => $request->user()->name,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream("it-desk-asset-{$asset->serial_number}.pdf");
    }
}