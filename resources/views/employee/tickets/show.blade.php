@extends('layouts.app')

@section('title', $ticket->ticket_code)

@section('content')
    <div class="mb-4">
        <a href="{{ route('employee.tickets.index') }}" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to My Tickets
        </a>
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mt-2">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-dark">{{ $ticket->ticket_code }}</span>
                    <span class="badge {{ $ticket->priority->badgeClass() }}">{{ $ticket->priority->label() }}</span>
                    <span class="badge {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span>
                </div>
                <h1 class="h4 fw-bold mb-0">{{ $ticket->title }}</h1>
            </div>
            <div class="small text-muted">
                Reported {{ $ticket->created_at->format('M d, Y H:i') }}
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Main Column: Description & Public Conversation --}}
        <div class="col-12 col-lg-8 d-flex flex-column gap-4">
            <div class="itd-card p-4">
                <h2 class="h6 fw-bold text-uppercase text-muted small mb-2">Issue Description</h2>
                <p class="mb-0" style="white-space: pre-line;">{{ $ticket->description }}</p>
            </div>

            <div class="itd-card overflow-hidden">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-chat-left-text me-2"></i>Conversation
                    </h2>
                    <span class="badge bg-light text-dark border">{{ $ticket->publicComments->count() }} messages</span>
                </div>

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
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis" style="font-size: 0.65rem;">You</span>
                                    @endif
                                </div>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="small mb-0" style="white-space: pre-line;">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3 small">
                            <i class="bi bi-chat-dots fs-4 d-block mb-1 opacity-50"></i>
                            No replies yet. IT Support will respond here soon.
                        </div>
                    @endforelse
                </div>

                <div class="p-3 border-top bg-light">
                    @if($ticket->status === \App\Enums\TicketStatus::Closed)
                        <div class="small text-muted text-center py-1">
                            <i class="bi bi-lock me-1"></i> This ticket is closed and no longer accepts new replies.
                        </div>
                    @else
                        <form action="{{ route('employee.tickets.comments.store', $ticket) }}" method="POST">
                            @csrf
                            <label for="body" class="form-label small fw-semibold mb-1">Add a Reply</label>
                            <textarea
                                name="body"
                                id="body"
                                rows="3"
                                maxlength="2000"
                                class="form-control mb-2 @error('body') is-invalid @enderror"
                                placeholder="Write an update or question for IT Support..."
                                required
                            >{{ old('body') }}</textarea>
                            @error('body')
                                <div class="invalid-feedback mb-2">{{ $message }}</div>
                            @enderror
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-sm btn-itd-primary px-3">
                                    <i class="bi bi-send me-1"></i> Send Reply
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column: Details & Linked Asset --}}
        <div class="col-12 col-lg-4 d-flex flex-column gap-4">
            <div class="itd-card p-4">
                <h2 class="h6 fw-bold mb-3">Ticket Details</h2>
                <dl class="row small mb-0 gy-2">
                    <dt class="col-5 text-muted fw-normal">Status</dt>
                    <dd class="col-7 mb-0 text-end">
                        <span class="badge {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span>
                    </dd>

                    <dt class="col-5 text-muted fw-normal">Priority</dt>
                    <dd class="col-7 mb-0 text-end">
                        <span class="badge {{ $ticket->priority->badgeClass() }}">{{ $ticket->priority->label() }}</span>
                    </dd>

                    <dt class="col-5 text-muted fw-normal">Assigned To</dt>
                    <dd class="col-7 mb-0 text-end fw-medium text-dark">
                        {{ $ticket->assignee?->name ?? 'Waiting assignment' }}
                    </dd>

                    <dt class="col-5 text-muted fw-normal">Last Updated</dt>
                    <dd class="col-7 mb-0 text-end text-dark">{{ $ticket->updated_at->diffForHumans() }}</dd>

                    @if($ticket->resolved_at)
                        <dt class="col-5 text-muted fw-normal">Resolved On</dt>
                        <dd class="col-7 mb-0 text-end text-success fw-medium">{{ $ticket->resolved_at->format('M d, Y') }}</dd>
                    @endif
                </dl>
            </div>

            <div class="itd-card p-4">
                <h2 class="h6 fw-bold mb-3">Linked Hardware</h2>
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="fw-semibold text-dark">{{ $ticket->asset->name }}</div>
                        <small class="text-muted">{{ $ticket->asset->category->label() }}</small>
                    </div>
                    <span class="badge {{ $ticket->asset->status->badgeClass() }}">{{ $ticket->asset->status->label() }}</span>
                </div>
                <dl class="row small mb-0 gy-2">
                    <dt class="col-5 text-muted fw-normal">Serial Number</dt>
                    <dd class="col-7 mb-0 text-end"><code class="fw-semibold text-dark">{{ $ticket->asset->serial_number }}</code></dd>

                    <dt class="col-5 text-muted fw-normal">Brand / Model</dt>
                    <dd class="col-7 mb-0 text-end text-dark">
                        {{ trim(($ticket->asset->brand ?? '') . ' ' . ($ticket->asset->model ?? '')) ?: '—' }}
                    </dd>

                    <dt class="col-5 text-muted fw-normal">Department</dt>
                    <dd class="col-7 mb-0 text-end text-dark">{{ $ticket->asset->department?->name ?? '—' }}</dd>

                    @if($ticket->asset->department?->location)
                        <dt class="col-5 text-muted fw-normal">Location</dt>
                        <dd class="col-7 mb-0 text-end text-dark">{{ $ticket->asset->department->location }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
@endsection