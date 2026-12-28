@extends('layouts.app')

@section('title', 'My Assets')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">My Hardware Assets</h1>
            <p class="text-muted small mb-0">Devices assigned to you and shared equipment available in your department.</p>
        </div>
        <a href="{{ route('employee.tickets.create') }}" class="btn btn-sm btn-itd-primary">
            <i class="bi bi-plus-circle me-1"></i> Report an Issue
        </a>
    </div>

    <div class="row g-3">
        @forelse($assets as $asset)
            @php
                $isShared = is_null($asset->assigned_user_id);
                $isRetired = $asset->status === \App\Enums\AssetStatus::Retired;
            @endphp
            <div class="col-12 col-md-6 col-xl-4">
                <div class="itd-card p-3 p-md-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-3 p-2 bg-light border text-dark">
                                @switch($asset->category->value)
                                    @case('pc') <i class="bi bi-laptop fs-5"></i> @break
                                    @case('monitor') <i class="bi bi-display fs-5"></i> @break
                                    @case('mouse') <i class="bi bi-mouse fs-5"></i> @break
                                    @case('printer') <i class="bi bi-printer fs-5"></i> @break
                                    @default <i class="bi bi-hdd fs-5"></i>
                                @endswitch
                            </span>
                            <div>
                                <div class="fw-bold text-dark lh-sm">{{ $asset->name }}</div>
                                <small class="text-muted">{{ $asset->category->label() }}</small>
                            </div>
                        </div>
                        <span class="badge {{ $asset->status->badgeClass() }}">{{ $asset->status->label() }}</span>
                    </div>

                    <div class="small mb-3 flex-grow-1">
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Serial Number</span>
                            <code class="fw-semibold text-dark">{{ $asset->serial_number }}</code>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Assignment</span>
                            @if($isShared)
                                <span class="badge bg-info-subtle text-info-emphasis">Department Shared</span>
                            @else
                                <span class="fw-medium text-dark">Assigned to me</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">Brand / Model</span>
                            <span class="text-dark text-end">
                                {{ trim(($asset->brand ?? '') . ' ' . ($asset->model ?? '')) ?: '—' }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Department</span>
                            <span class="text-dark text-end">{{ $asset->department?->name ?? '—' }}</span>
                        </div>
                    </div>

                    @if($asset->notes)
                        <p class="small text-muted bg-light rounded p-2 mb-3">
                            <i class="bi bi-info-circle me-1"></i>{{ $asset->notes }}
                        </p>
                    @endif

                    @if(! $isRetired)
                        <a href="{{ route('employee.tickets.create', ['asset_id' => $asset->id]) }}" class="btn btn-sm btn-outline-dark w-100 mt-auto">
                            <i class="bi bi-tools me-1"></i> Report Issue with this Asset
                        </a>
                    @else
                        <button type="button" class="btn btn-sm btn-outline-secondary w-100 mt-auto" disabled>
                            Asset Retired
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="itd-card p-5 text-center text-muted">
                    <i class="bi bi-laptop fs-1 d-block mb-2 opacity-50"></i>
                    <div class="fw-semibold text-dark mb-1">No hardware assigned yet</div>
                    <p class="small mb-0">Once IT Support assigns equipment to you or your department, it will appear here.</p>
                </div>
            </div>
        @endforelse
    </div>
@endsection