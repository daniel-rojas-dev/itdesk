@extends('layouts.app')

@section('title', 'Ticket Queue')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Ticket Queue</h1>
            <p class="text-muted small mb-0">Filter, assign, and resolve support incidents across the organization.</p>
        </div>
        <a href="{{ route('tech.serial-lookup') }}" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-upc-scan me-1"></i> Serial Lookup
        </a>
    </div>

    {{-- Filters --}}
    <div class="itd-card p-3 mb-4">
        <form action="{{ route('tech.tickets.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label small text-muted mb-1">Search</label>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    placeholder="Code or title..."
                >
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(\App\Enums\TicketStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ $statusFilter === $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Priority</label>
                <select name="priority" class="form-select form-select-sm">
                    <option value="">All Priorities</option>
                    @foreach(\App\Enums\TicketPriority::cases() as $priority)
                        <option value="{{ $priority->value }}" {{ $priorityFilter === $priority->value ? 'selected' : '' }}>
                            {{ $priority->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Assignment</label>
                <select name="assigned" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="me" {{ $assignedFilter === 'me' ? 'selected' : '' }}>Assigned to Me</option>
                    <option value="unassigned" {{ $assignedFilter === 'unassigned' ? 'selected' : '' }}>Unassigned</option>
                </select>
            </div>
            <div class="col-6 col-md-2 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-dark flex-grow-1">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <a href="{{ route('tech.tickets.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Tickets Table --}}
    <div class="itd-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">Code</th>
                        <th>Issue &amp; Asset</th>
                        <th>Reporter</th>
                        <th>Assignee</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="pe-3 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('tech.tickets.show', $ticket) }}" class="fw-semibold text-decoration-none text-dark">
                                    {{ $ticket->ticket_code }}
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('tech.tickets.show', $ticket) }}" class="fw-medium text-decoration-none text-dark d-block">
                                    {{ $ticket->title }}
                                </a>
                                <small class="text-muted">
                                    <a href="{{ route('tech.serial-lookup', ['serial' => $ticket->asset->serial_number]) }}" class="text-decoration-none text-muted">
                                        <i class="bi bi-upc me-1"></i>{{ $ticket->asset->serial_number }}
                                    </a>
                                    &mdash; {{ $ticket->asset->name }}
                                </small>
                            </td>
                            <td class="small">{{ $ticket->reporter->name }}</td>
                            <td class="small">
                                @if($ticket->assignee)
                                    {{ $ticket->assignee->name }}
                                @else
                                    <span class="text-danger fw-medium">Unassigned</span>
                                @endif
                            </td>
                            <td><span class="badge {{ $ticket->priority->badgeClass() }}">{{ $ticket->priority->label() }}</span></td>
                            <td><span class="badge {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span></td>
                            <td class="small text-muted">{{ $ticket->updated_at->diffForHumans() }}</td>
                            <td class="pe-3 text-end">
                                <a href="{{ route('tech.tickets.show', $ticket) }}" class="btn btn-sm btn-outline-dark">
                                    Open
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inboxes fs-2 d-block mb-2 opacity-50"></i>
                                No tickets match your current filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tickets->hasPages())
            <div class="p-3 border-top">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
@endsection