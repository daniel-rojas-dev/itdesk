@extends('layouts.app')

@section('title', 'My Tickets')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">My Support Tickets</h1>
            <p class="text-muted small mb-0">Follow updates and replies from the IT Support team.</p>
        </div>
        <a href="{{ route('employee.tickets.create') }}" class="btn btn-sm btn-itd-primary">
            <i class="bi bi-plus-circle me-1"></i> Report an Issue
        </a>
    </div>

    {{-- Status Filter Pills --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a
            href="{{ route('employee.tickets.index') }}"
            class="btn btn-sm {{ $statusFilter === '' ? 'btn-dark' : 'btn-outline-secondary bg-white' }}"
        >
            All
        </a>
        @foreach(\App\Enums\TicketStatus::cases() as $status)
            <a
                href="{{ route('employee.tickets.index', ['status' => $status->value]) }}"
                class="btn btn-sm {{ $statusFilter === $status->value ? 'btn-dark' : 'btn-outline-secondary bg-white' }}"
            >
                {{ $status->label() }}
            </a>
        @endforeach
    </div>

    <div class="itd-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">Code</th>
                        <th>Issue &amp; Asset</th>
                        <th>Assigned Tech</th>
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
                                <a href="{{ route('employee.tickets.show', $ticket) }}" class="fw-semibold text-decoration-none text-dark">
                                    {{ $ticket->ticket_code }}
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('employee.tickets.show', $ticket) }}" class="fw-medium text-decoration-none text-dark d-block">
                                    {{ $ticket->title }}
                                </a>
                                <small class="text-muted">
                                    <i class="bi bi-upc me-1"></i>{{ $ticket->asset->serial_number }} &mdash; {{ $ticket->asset->name }}
                                </small>
                            </td>
                            <td class="small">{{ $ticket->assignee?->name ?? 'Waiting assignment' }}</td>
                            <td><span class="badge {{ $ticket->priority->badgeClass() }}">{{ $ticket->priority->label() }}</span></td>
                            <td><span class="badge {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span></td>
                            <td class="small text-muted">{{ $ticket->updated_at->diffForHumans() }}</td>
                            <td class="pe-3 text-end">
                                <a href="{{ route('employee.tickets.show', $ticket) }}" class="btn btn-sm btn-outline-dark">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-ticket-detailed fs-2 d-block mb-2 opacity-50"></i>
                                @if($statusFilter !== '')
                                    No tickets found with this status.
                                @else
                                    You haven't reported any issues yet.
                                @endif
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