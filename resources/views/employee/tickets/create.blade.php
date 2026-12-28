@extends('layouts.app')

@section('title', 'Report an Issue')

@section('content')
    <div class="mb-4">
        <a href="{{ route('employee.tickets.index') }}" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to My Tickets
        </a>
        <h1 class="h4 fw-bold mt-2 mb-1">Report a Hardware Issue</h1>
        <p class="text-muted small mb-0">Select the affected device and describe what is happening so IT Support can help faster.</p>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="itd-card p-4">
                @if($assets->isEmpty())
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        You do not have any active hardware assets assigned to you or your department. Please contact IT Support directly.
                    </div>
                @else
                    <form action="{{ route('employee.tickets.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="asset_id" class="form-label fw-semibold small">
                                Affected Hardware Asset <span class="text-danger">*</span>
                            </label>
                            <select
                                name="asset_id"
                                id="asset_id"
                                class="form-select @error('asset_id') is-invalid @enderror"
                                required
                            >
                                <option value="">Select an asset...</option>
                                @foreach($assets as $asset)
                                    <option
                                        value="{{ $asset->id }}"
                                        {{ (string) old('asset_id', request('asset_id')) === (string) $asset->id ? 'selected' : '' }}
                                    >
                                        [{{ $asset->serial_number }}] {{ $asset->name }}
                                        @if(is_null($asset->assigned_user_id)) (Department Shared) @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('asset_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold small">
                                Summary / Title <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="title"
                                id="title"
                                value="{{ old('title') }}"
                                class="form-control @error('title') is-invalid @enderror"
                                maxlength="150"
                                placeholder="e.g. Laptop screen flickers when unplugged"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="priority" class="form-label fw-semibold small">
                                Priority <span class="text-danger">*</span>
                            </label>
                            <select
                                name="priority"
                                id="priority"
                                class="form-select @error('priority') is-invalid @enderror"
                                required
                            >
                                @foreach(\App\Enums\TicketPriority::cases() as $priority)
                                    <option
                                        value="{{ $priority->value }}"
                                        {{ old('priority', 'medium') === $priority->value ? 'selected' : '' }}
                                    >
                                        {{ $priority->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold small">
                                Detailed Description <span class="text-danger">*</span>
                            </label>
                            <textarea
                                name="description"
                                id="description"
                                rows="5"
                                maxlength="2000"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Describe when the issue started, any error messages, and what you already tried..."
                                required
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('employee.tickets.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-itd-primary px-4">
                                <i class="bi bi-send me-1"></i> Submit Ticket
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="itd-card p-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Tips for faster support</h2>
                <ul class="small text-muted ps-3 mb-0 d-grid gap-2">
                    <li>Pick the exact asset so technicians immediately see its serial number and past history.</li>
                    <li>Use <strong>Critical</strong> only when the issue completely blocks your work.</li>
                    <li>Include any error codes or when the problem started occurring.</li>
                    <li>Once submitted, you can reply with extra details inside the ticket page.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection