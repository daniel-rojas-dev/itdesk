@extends('layouts.app')

@section('title', 'Edit ' . $asset->serial_number)

@section('content')
    <div class="mb-4">
        <a href="{{ route('tech.assets.index') }}" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to Hardware Inventory
        </a>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
            <div>
                <h1 class="h4 fw-bold mb-1">Edit Asset <code class="fs-5">{{ $asset->serial_number }}</code></h1>
                <p class="text-muted small mb-0">Update assignment, lifecycle status, or technical notes.</p>
            </div>
            <a href="{{ route('tech.serial-lookup', ['serial' => $asset->serial_number]) }}" class="btn btn-sm btn-outline-dark">
                <i class="bi bi-upc-scan me-1"></i> View History
            </a>
        </div>
    </div>

    <div class="itd-card p-4" style="max-width: 820px;">
        <form action="{{ route('tech.assets.update', $asset) }}" method="POST">
            @csrf
            @method('PUT')

            @include('technician.assets._form', ['asset' => $asset])

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('tech.assets.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-itd-primary px-4">
                    <i class="bi bi-save me-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection