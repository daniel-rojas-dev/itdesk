@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">System Overview</h1>
            <p class="text-muted small mb-0">Global metrics across users, hardware inventory, and support tickets.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('tech.assets.create') }}" class="btn btn-sm btn-outline-dark">
                <i class="bi bi-plus-lg me-1"></i> New Asset
            </a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-itd-primary">
                <i class="bi bi-person-plus me-1"></i> New User
            </a>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-medium">Open / Active Tickets</div>
                        <div class="fs-3 fw-bold mt-1">{{ $stats['open_tickets'] + $stats['in_progress_tickets'] }}</div>
                        <div class="small text-muted">
                            {{ $stats['open_tickets'] }} open &bull; {{ $stats['in_progress_tickets'] }} in progress
                        </div>
                    </div>
                    <span class="rounded-3 p-2 bg-primary-subtle text-primary">
                        <i class="bi bi-inboxes fs-5"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-medium">Critical Tickets</div>
                        <div class="fs-3 fw-bold mt-1 text-danger">{{ $stats['critical_tickets'] }}</div>
                        <div class="small text-muted">{{ $stats['resolved_tickets'] }} resolved / closed</div>
                    </div>
                    <span class="rounded-3 p-2 bg-danger-subtle text-danger">
                        <i class="bi bi-exclamation-octagon fs-5"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-medium">Hardware Assets</div>
                        <div class="fs-3 fw-bold mt-1">{{ $stats['total_assets'] }}</div>
                        <div class="small text-muted">{{ $stats['assets_in_maintenance'] }} in maintenance</div>
                    </div>
                    <span class="rounded-3 p-2 bg-warning-subtle text-warning-emphasis">
                        <i class="bi bi-hdd-stack fs-5"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-medium">Users &amp; Departments</div>
                        <div class="fs-3 fw-bold mt-1">{{ $stats['active_users'] }}<span class="fs-6 text-muted fw-normal"> / {{ $stats['total_users'] }}</span></div>
                        <div class="small text-muted">{{ $stats['total_departments'] }} departments</div>
                    </div>
                    <span class="rounded-3 p-2 bg-dark-subtle text-dark">
                        <i class="bi bi-people fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Tickets --}}
    <div class="itd-card overflow-hidden">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">Recent Tickets</h2>
            <a href="{{ route('tech.tickets.index') }}" class="btn btn-sm btn-outline-secondary">
                View All
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">Code</th>
                        <th>Title &amp; Asset</th>
                        <th>Reporter</th>
                        <th>Assigned To</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="pe-3 text-end">Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTickets as $ticket)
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
                                    <i class="bi bi-upc me-1"></i>{{ $ticket->asset->serial_number }} &mdash; {{ $ticket->asset->name }}
                                </small>
                            </td>
                            <td class="small">{{ $ticket->reporter->name }}</td>
                            <td class="small">{{ $ticket->assignee?->name ?? 'Unassigned' }}</td>
                            <td>
                                <span class="badge {{ $ticket->priority->badgeClass() }}">{{ $ticket->priority->label() }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span>
                            </td>
                            <td class="pe-3 text-end small text-muted">{{ $ticket->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No tickets registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection