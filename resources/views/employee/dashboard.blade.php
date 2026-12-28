@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="text-muted small mb-0">View your assigned hardware and track the status of your IT support requests.</p>
        </div>
        <a href="{{ route('employee.tickets.create') }}" class="btn btn-itd-primary">
            <i class="bi bi-plus-circle me-1"></i> Report an Issue
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-medium">My Assets</div>
                        <div class="fs-3 fw-bold mt-1">{{ $stats['my_assets'] }}</div>
                    </div>
                    <i class="bi bi-laptop fs-3 text-secondary"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-medium">Open</div>
                        <div class="fs-3 fw-bold mt-1 text-primary">{{ $stats['open_tickets'] }}</div>
                    </div>
                    <i class="bi bi-ticket-detailed fs-3 text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-medium">In Progress</div>
                        <div class="fs-3 fw-bold mt-1 text-warning-emphasis">{{ $stats['in_progress_tickets'] }}</div>
                    </div>
                    <i class="bi bi-hourglass-split fs-3 text-warning"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-medium">Resolved</div>
                        <div class="fs-3 fw-bold mt-1 text-success">{{ $stats['resolved_tickets'] }}</div>
                    </div>
                    <i class="bi bi-check-circle fs-3 text-success"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Tickets --}}
    <div class="itd-card overflow-hidden">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">My Recent Tickets</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('employee.assets.index') }}" class="btn btn-sm btn-outline-dark">My Assets</a>
                <a href="{{ route('employee.tickets.index') }}" class="btn btn-sm btn-outline-secondary">All Tickets</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">Code</th>
                        <th>Issue &amp; Asset</th>
                        <th>Assigned Tech</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="pe-3 text-end">Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTickets as $ticket)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('employee.tickets.show', $ticket) }}" class="fw-semibold text-decoration-none text-dark">
                                    {{ $ticket->ticket_code }}
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('employee.tickets.show', $ticket) }}" class="fw-medium text-decoration-none text-dark d-block">
                                    {{ $ticket->title }}
                                </a>
                                <small class="text-muted">{{ $ticket->asset->serial_number }} &mdash; {{ $ticket->asset->name }}</small>
                            </td>
                            <td class="small">{{ $ticket->assignee?->name ?? 'Waiting assignment' }}</td>
                            <td><span class="badge {{ $ticket->priority->badgeClass() }}">{{ $ticket->priority->label() }}</span></td>
                            <td><span class="badge {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span></td>
                            <td class="pe-3 text-end small text-muted">{{ $ticket->updated_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                You haven't reported any issues yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection