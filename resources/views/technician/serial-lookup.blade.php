@extends('layouts.app')

@section('title', 'Serial Number Lookup')

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1"><i class="bi bi-upc-scan me-2 text-danger"></i>Serial Number Lookup</h1>
        <p class="text-muted small mb-0">Trace any hardware asset by its unique serial number to see assignment, department, and full incident history.</p>
    </div>

    {{-- Search Box --}}
    <div class="itd-card p-3 p-md-4 mb-4 text-white border-0" style="background: linear-gradient(135deg, #09090b 0%, #1c1c21 100%);">
        <form action="{{ route('tech.serial-lookup') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white border-0 text-secondary">
                            <i class="bi bi-upc-scan"></i>
                        </span>
                        <input
                            type="text"
                            name="serial"
                            value="{{ $serial }}"
                            class="form-control border-0 font-monospace"
                            placeholder="Enter serial number (e.g. PC-DELL-001)"
                            autocomplete="off"
                            autofocus
                        >
                    </div>
                </div>
                <div class="col-12 col-md-auto">
                    <button type="submit" class="btn btn-itd-primary btn-lg w-100 px-4">
                        <i class="bi bi-search me-1"></i> Lookup
                    </button>
                </div>
            </div>
        </form>

        <div class="small text-secondary mt-3">
            Quick examples:
            <a href="{{ route('tech.serial-lookup', ['serial' => 'PC-DELL-001']) }}" class="link-light text-decoration-underline ms-1">PC-DELL-001</a>
            <span class="mx-1">&bull;</span>
            <a href="{{ route('tech.serial-lookup', ['serial' => 'MON-LG-003']) }}" class="link-light text-decoration-underline">MON-LG-003</a>
            <span class="mx-1">&bull;</span>
            <a href="{{ route('tech.serial-lookup', ['serial' => 'PRT-CAN-005']) }}" class="link-light text-decoration-underline">PRT-CAN-005</a>
            <span class="mx-1">&bull;</span>
            <a href="{{ route('tech.serial-lookup', ['serial' => 'PC-LEN-006']) }}" class="link-light text-decoration-underline">PC-LEN-006</a>
        </div>
    </div>

    @if($serial === '')
        <div class="itd-card p-5 text-center text-muted">
            <i class="bi bi-upc-scan fs-1 d-block mb-2 opacity-50"></i>
            <div class="fw-semibold text-dark mb-1">Ready to scan or search</div>
            <p class="small mb-0">Enter an asset serial number above or pick one of the quick examples to inspect its complete record.</p>
        </div>
    @elseif(! $asset)
        <div class="itd-card p-5 text-center">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3" style="width: 56px; height: 56px;">
                <i class="bi bi-search fs-4"></i>
            </span>
            <h2 class="h5 fw-bold mb-1">No asset found for <code>{{ $serial }}</code></h2>
            <p class="text-muted small mb-3">Double-check the serial number or register this device in the hardware inventory.</p>
            <a href="{{ route('tech.assets.create') }}" class="btn btn-sm btn-itd-primary">
                <i class="bi bi-plus-lg me-1"></i> Register New Asset
            </a>
        </div>
    @else
        {{-- Asset Result --}}
        <div class="row g-4">
            {{-- Left Column: Asset Details & Assignment --}}
            <div class="col-12 col-lg-4 d-flex flex-column gap-4">
                <div class="itd-card p-4">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <span class="badge bg-dark font-monospace fs-6">{{ $asset->serial_number }}</span>
                        <span class="badge {{ $asset->status->badgeClass() }}">{{ $asset->status->label() }}</span>
                    </div>

                    <h2 class="h5 fw-bold mb-1">{{ $asset->name }}</h2>
                    <p class="small text-muted mb-3">{{ $asset->category->label() }}</p>

                    <dl class="row small mb-3 gy-2">
                        <dt class="col-5 text-muted fw-normal">Brand</dt>
                        <dd class="col-7 mb-0 text-end text-dark">{{ $asset->brand ?? '—' }}</dd>

                        <dt class="col-5 text-muted fw-normal">Model</dt>
                        <dd class="col-7 mb-0 text-end text-dark">{{ $asset->model ?? '—' }}</dd>

                        <dt class="col-5 text-muted fw-normal">Total Tickets</dt>
                        <dd class="col-7 mb-0 text-end fw-semibold text-dark">{{ $asset->tickets->count() }}</dd>

                        <dt class="col-5 text-muted fw-normal">Registered</dt>
                        <dd class="col-7 mb-0 text-end text-dark">{{ $asset->created_at->format('M d, Y') }}</dd>
                    </dl>

                    @if($asset->notes)
                        <div class="small bg-light border rounded p-2 mb-3 text-muted">
                            <i class="bi bi-sticky me-1"></i>{{ $asset->notes }}
                        </div>
                    @endif

                    <a href="{{ route('tech.assets.edit', $asset) }}" class="btn btn-sm btn-outline-dark w-100">
                        <i class="bi bi-pencil-square me-1"></i> Edit Asset
                    </a>
                </div>

                <div class="itd-card p-4">
                    <h3 class="h6 fw-bold mb-3"><i class="bi bi-person-badge me-2"></i>Assignment &amp; Location</h3>
                    <dl class="row small mb-0 gy-2">
                        <dt class="col-5 text-muted fw-normal">Assigned User</dt>
                        <dd class="col-7 mb-0 text-end fw-semibold text-dark">
                            @if($asset->assignedUser)
                                {{ $asset->assignedUser->name }}
                                <div class="text-muted fw-normal" style="font-size: 0.75rem;">{{ $asset->assignedUser->email }}</div>
                            @else
                                <span class="badge bg-info-subtle text-info-emphasis">Unassigned / Shared</span>
                            @endif
                        </dd>

                        <dt class="col-5 text-muted fw-normal">Department</dt>
                        <dd class="col-7 mb-0 text-end text-dark fw-medium">
                            {{ $asset->department?->name ?? '—' }}
                        </dd>

                        <dt class="col-5 text-muted fw-normal">Location</dt>
                        <dd class="col-7 mb-0 text-end text-dark">
                            {{ $asset->department?->location ?? '—' }}
                        </dd>
                    </dl>
                </div>
            </div>

            {{-- Right Column: Full Ticket History --}}
            <div class="col-12 col-lg-8">
                <div class="itd-card overflow-hidden h-100">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                        <h3 class="h6 fw-bold mb-0">
                            <i class="bi bi-clock-history me-2"></i>Incident History
                        </h3>
                        <span class="badge bg-light text-dark border">{{ $asset->tickets->count() }} records</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-muted text-uppercase">
                                <tr>
                                    <th class="ps-3">Code</th>
                                    <th>Issue</th>
                                    <th>Reporter</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="pe-3 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($asset->tickets as $ticket)
                                    <tr>
                                        <td class="ps-3 fw-semibold">{{ $ticket->ticket_code }}</td>
                                        <td>
                                            <div class="fw-medium">{{ $ticket->title }}</div>
                                            <small class="text-muted">Assigned: {{ $ticket->assignee?->name ?? 'Unassigned' }}</small>
                                        </td>
                                        <td class="small">{{ $ticket->reporter->name }}</td>
                                        <td><span class="badge {{ $ticket->priority->badgeClass() }}">{{ $ticket->priority->label() }}</span></td>
                                        <td><span class="badge {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span></td>
                                        <td class="small text-muted">{{ $ticket->created_at->format('M d, Y') }}</td>
                                        <td class="pe-3 text-end">
                                            <a href="{{ route('tech.tickets.show', $ticket) }}" class="btn btn-sm btn-outline-dark">
                                                Open
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-5">
                                            <i class="bi bi-shield-check fs-2 d-block mb-2 text-success opacity-75"></i>
                                            Clean record! No tickets have ever been reported for this asset.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection