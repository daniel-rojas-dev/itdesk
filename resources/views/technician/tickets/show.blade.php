@extends('layouts.app')

@section('title', $ticket->ticket_code)

@section('content')
    <div class="mb-4">
        <a href="{{ route('tech.tickets.index') }}" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to Ticket Queue
        </a>
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mt-2">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="badge bg-dark">{{ $ticket->ticket_code }}</span>
                    <span class="badge {{ $ticket->priority->badgeClass() }}">{{ $ticket->priority->label() }}</span>
                    <span class="badge {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span>
                </div>
                <h1 class="h4 fw-bold mb-0">{{ $ticket->title }}</h1>
            </div>
            <div class="small text-muted">
                Opened {{ $ticket->created_at->format('M d, Y H:i') }}
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Description + Dual Tabs (Public vs Internal Notes) --}}
        <div class="col-12 col-lg-8 d-flex flex-column gap-4">
            <div class="itd-card p-4">
                <h2 class="h6 fw-bold text-uppercase text-muted small mb-2">Issue Description</h2>
                <p class="mb-0" style="white-space: pre-line;">{{ $ticket->description }}</p>
            </div>

            <div class="itd-card overflow-hidden">
                <div class="px-3 pt-3 border-bottom bg-light">
                    <ul class="nav nav-tabs border-bottom-0" id="ticketCommentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link active fw-semibold small text-dark"
                                id="public-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#public-pane"
                                type="button"
                                role="tab"
                            >
                                <i class="bi bi-chat-left-text me-1"></i> Public Conversation
                                <span class="badge bg-secondary ms-1">{{ $ticket->publicComments->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link fw-semibold small text-warning-emphasis"
                                id="internal-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#internal-pane"
                                type="button"
                                role="tab"
                            >
                                <i class="bi bi-lock-fill me-1"></i> Internal Notes
                                <span class="badge bg-warning text-dark ms-1">{{ $ticket->internalNotes->count() }}</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content" id="ticketCommentTabsContent">
                    {{-- Tab 1: Public Conversation --}}
                    <div class="tab-pane fade show active" id="public-pane" role="tabpanel">
                        <div class="p-4 d-flex flex-column gap-3">
                            @forelse($ticket->publicComments as $comment)
                                @php
                                    $isSupport = $comment->user->hasRole('technician', 'admin');
                                @endphp
                                <div class="p-3 rounded-3 border {{ $isSupport ? 'bg-light border-dark-subtle' : 'bg-white' }}">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-semibold small text-dark">{{ $comment->user->name }}</span>
                                            @if($isSupport)
                                                <span class="badge bg-dark" style="font-size: 0.65rem;">IT Support</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary-emphasis" style="font-size: 0.65rem;">Reporter</span>
                                            @endif
                                        </div>
                                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="small mb-0" style="white-space: pre-line;">{{ $comment->body }}</p>
                                </div>
                            @empty
                                <div class="text-center text-muted py-3 small">
                                    No public replies yet. Send the first response below.
                                </div>
                            @endforelse
                        </div>

                        <div class="p-3 border-top bg-light">
                            <form action="{{ route('tech.tickets.comments.store', $ticket) }}" method="POST">
                                @csrf
                                <input type="hidden" name="is_internal" value="0">
                                <label for="public_body" class="form-label small fw-semibold mb-1">
                                    Public Reply <span class="text-muted fw-normal">(visible to the employee)</span>
                                </label>
                                <textarea
                                    name="body"
                                    id="public_body"
                                    rows="3"
                                    maxlength="2000"
                                    class="form-control mb-2"
                                    placeholder="Write a public response to {{ $ticket->reporter->name }}..."
                                    required
                                ></textarea>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-sm btn-itd-primary px-3">
                                        <i class="bi bi-send me-1"></i> Send Public Reply
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Tab 2: Internal Technician Notes --}}
                    <div class="tab-pane fade" id="internal-pane" role="tabpanel" style="background-color: #fffbeb;">
                        <div class="px-4 pt-3">
                            <div class="alert alert-warning py-2 px-3 small mb-0 d-flex align-items-center gap-2">
                                <i class="bi bi-shield-lock-fill"></i>
                                <span>Internal workspace: notes posted here are visible <strong>only to IT Technicians and Admins</strong>.</span>
                            </div>
                        </div>

                        <div class="p-4 d-flex flex-column gap-3">
                            @forelse($ticket->internalNotes as $note)
                                <div class="p-3 rounded-3 border border-warning-subtle bg-white shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-semibold small text-dark">{{ $note->user->name }}</span>
                                            <span class="badge bg-warning text-dark" style="font-size: 0.65rem;">Internal Note</span>
                                        </div>
                                        <small class="text-muted">{{ $note->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="small mb-0" style="white-space: pre-line;">{{ $note->body }}</p>
                                </div>
                            @empty
                                <div class="text-center text-muted py-3 small">
                                    No internal notes yet. Document diagnostics, warranties, or handoff details here.
                                </div>
                            @endforelse
                        </div>

                        <div class="p-3 border-top border-warning-subtle" style="background-color: #fef3c7;">
                            <form action="{{ route('tech.tickets.comments.store', $ticket) }}" method="POST">
                                @csrf
                                <input type="hidden" name="is_internal" value="1">
                                <label for="internal_body" class="form-label small fw-semibold text-warning-emphasis mb-1">
                                    <i class="bi bi-lock-fill me-1"></i> Add Internal Note
                                </label>
                                <textarea
                                    name="body"
                                    id="internal_body"
                                    rows="3"
                                    maxlength="2000"
                                    class="form-control mb-2 border-warning-subtle"
                                    placeholder="Add technical diagnostics, RMA info, or internal instructions..."
                                    required
                                ></textarea>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-sm btn-warning text-dark fw-semibold px-3">
                                        <i class="bi bi-sticky me-1"></i> Save Internal Note
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Controls, Reporter & Linked Asset --}}
        <div class="col-12 col-lg-4 d-flex flex-column gap-4">
            <div class="itd-card p-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-sliders me-2"></i>Ticket Controls</h2>
                <form action="{{ route('tech.tickets.update', $ticket) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status" class="form-label small fw-semibold mb-1">Status</label>
                        <select name="status" id="status" class="form-select form-select-sm" required>
                            @foreach(\App\Enums\TicketStatus::cases() as $status)
                                <option value="{{ $status->value }}" {{ $ticket->status === $status ? 'selected' : '' }}>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="priority" class="form-label small fw-semibold mb-1">Priority</label>
                        <select name="priority" id="priority" class="form-select form-select-sm" required>
                            @foreach(\App\Enums\TicketPriority::cases() as $priority)
                                <option value="{{ $priority->value }}" {{ $ticket->priority === $priority ? 'selected' : '' }}>
                                    {{ $priority->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="assigned_to_id" class="form-label small fw-semibold mb-1">Assigned Technician</label>
                        <select name="assigned_to_id" id="assigned_to_id" class="form-select form-select-sm">
                            <option value="">Unassigned</option>
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->id }}" {{ $ticket->assigned_to_id === $tech->id ? 'selected' : '' }}>
                                    {{ $tech->name }} ({{ $tech->role->label() }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-sm btn-dark w-100">
                        <i class="bi bi-check2-circle me-1"></i> Update Ticket
                    </button>
                </form>

                @if($ticket->resolved_at)
                    <div class="mt-3 pt-3 border-top small text-muted d-flex justify-content-between">
                        <span>Resolved at</span>
                        <span class="text-success fw-medium">{{ $ticket->resolved_at->format('M d, Y H:i') }}</span>
                    </div>
                @endif
            </div>

            <div class="itd-card p-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-person me-2"></i>Reporter</h2>
                <div class="fw-semibold text-dark">{{ $ticket->reporter->name }}</div>
                <div class="small text-muted mb-2">{{ $ticket->reporter->email }}</div>
                <div class="small">
                    <span class="text-muted">Department:</span>
                    <span class="text-dark fw-medium">{{ $ticket->reporter->department?->name ?? '—' }}</span>
                </div>
            </div>

            <div class="itd-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-hdd me-2"></i>Linked Asset</h2>
                    <span class="badge {{ $ticket->asset->status->badgeClass() }}">{{ $ticket->asset->status->label() }}</span>
                </div>

                <div class="fw-semibold text-dark">{{ $ticket->asset->name }}</div>
                <div class="small text-muted mb-3">{{ $ticket->asset->category->label() }}</div>

                <dl class="row small mb-3 gy-2">
                    <dt class="col-5 text-muted fw-normal">Serial</dt>
                    <dd class="col-7 mb-0 text-end">
                        <a href="{{ route('tech.serial-lookup', ['serial' => $ticket->asset->serial_number]) }}" class="fw-semibold text-decoration-none">
                            <code>{{ $ticket->asset->serial_number }}</code>
                        </a>
                    </dd>

                    <dt class="col-5 text-muted fw-normal">Department</dt>
                    <dd class="col-7 mb-0 text-end text-dark">{{ $ticket->asset->department?->name ?? '—' }}</dd>

                    @if($ticket->asset->department?->location)
                        <dt class="col-5 text-muted fw-normal">Location</dt>
                        <dd class="col-7 mb-0 text-end text-dark">{{ $ticket->asset->department->location }}</dd>
                    @endif
                </dl>

                <div class="d-flex gap-2">
                    <a href="{{ route('tech.serial-lookup', ['serial' => $ticket->asset->serial_number]) }}" class="btn btn-sm btn-outline-dark flex-grow-1">
                        <i class="bi bi-clock-history me-1"></i> History
                    </a>
                    <a href="{{ route('tech.assets.edit', $ticket->asset) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-pencil"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection