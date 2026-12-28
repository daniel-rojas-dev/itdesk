@extends('layouts.app')

@section('title', 'IT Support Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">IT Support Workspace</h1>
            <p class="text-muted small mb-0">Track incoming issues, prioritize critical tickets, and look up hardware instantly.</p>
        </div>
        <a href="{{ route('tech.assets.create') }}" class="btn btn-sm btn-itd-primary">
            <i class="bi bi-plus-lg me-1"></i> Register Asset
        </a>
    </div>

    {{-- Killer Feature Highlight: Quick Serial Lookup --}}
    <div class="itd-card p-3 p-md-4 mb-4 text-white border-0" style="background: linear-gradient(135deg, #09090b 0%, #1c1c21 100%);">
        <div class="row align-items-center g-3">
            <div class="col-lg-6">
                <span class="badge mb-2" style="background-color: #FF2D20;">Quick Tool</span>
                <h2 class="h5 fw-bold mb-1"><i class="bi bi-upc-scan me-2"></i>Serial Number Lookup</h2>
                <p class="small text-secondary mb-0">
                    Instantly check asset assignment, department location, and full incident history.
                </p>
            </div>
            <div class="col-lg-6">
                <form action="{{ route('tech.serial-lookup') }}" method="GET">
                    <div class="input-group">
                        <input
                            type="text"
                            name="serial"
                            class="form-control border-0"
                            placeholder="Enter serial number (e.g. PC-DELL-001)"
                            autocomplete="off"
                            required
                        >
                        <button type="submit" class="btn btn-itd-primary px-4">
                            <i class="bi bi-search me-1"></i> Search
                        </button>
                    </div>
                </form>
                <div class="small text-secondary mt-2">
                    Try:
                    <a href="{{ route('tech.serial-lookup', ['serial' => 'PC-DELL-001']) }}" class="link-light text-decoration-underline">PC-DELL-001</a>
                    &bull;
                    <a href="{{ route('tech.serial-lookup', ['serial' => 'MON-LG-003']) }}" class="link-light text-decoration-underline">MON-LG-003</a>
                    &bull;
                    <a href="{{ route('tech.serial-lookup', ['serial' => 'PRT-CAN-005']) }}" class="link-light text-decoration-underline">PRT-CAN-005</a>
                </div>
            </div>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="text-muted small fw-medium">Open Tickets</div>
                <div class="fs-3 fw-bold mt-1 text-primary">{{ $stats['open_tickets'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="text-muted small fw-medium">In Progress</div>
                <div class="fs-3 fw-bold mt-1 text-warning-emphasis">{{ $stats['in_progress_tickets'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="text-muted small fw-medium">Critical Active</div>
                <div class="fs-3 fw-bold mt-1 text-danger">{{ $stats['critical_tickets'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="itd-card p-3 h-100">
                <div class="text-muted small fw-medium">Assigned to Me</div>
                <div class="fs-3 fw-bold mt-1">{{ $stats['my_assigned'] }}</div>
                <div class="small text-muted">{{ $stats['assets_in_maintenance'] }} assets in maintenance</div>
            </div>
        </div>
    </div>

    {{-- Active Queue --}}
    <div class="itd-card overflow-hidden">
        <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h6 fw-bold mb-0">Priority Queue</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('tech.tickets.index', ['assigned' => 'me']) }}" class="btn btn-sm btn-outline-dark">My Queue</a>
                <a href="{{ route('tech.tickets.index') }}" class="btn btn-sm btn-outline-secondary">All Tickets</a>
            </div>
        </div>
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
                        <th class="pe-3 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($queueTickets as $ticket)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $ticket->ticket_code }}</td>
                            <td>
                                <div class="fw-medium">{{ $ticket->title }}</div>
                                <small class="text-muted">
                                    <i class="bi bi-upc me-1"></i>{{ $ticket->asset->serial_number }} &mdash; {{ $ticket->asset->name }}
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
                            <td class="pe-3 text-end">
                                <a href="{{ route('tech.tickets.show', $ticket) }}" class="btn btn-sm btn-outline-dark">
                                    Open
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-check2-circle fs-4 d-block mb-1 text-success"></i>
                                All caught up! No active tickets in queue.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection