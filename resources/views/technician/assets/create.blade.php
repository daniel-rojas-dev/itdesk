@extends('layouts.app')

@section('title', 'Register Asset')

@section('content')
    <div class="mb-4">
        <a href="{{ route('tech.assets.index') }}" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to Hardware Inventory
        </a>
        <h1 class="h4 fw-bold mt-2 mb-1">Register New Asset</h1>
        <p class="text-muted small mb-0">Add a hardware device with its unique serial number to the inventory.</p>
    </div>

    <div class="itd-card p-4" style="max-width: 820px;">
        <form action="{{ route('tech.assets.store') }}" method="POST">
            @csrf

            @include('technician.assets._form', ['asset' => null])

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('tech.assets.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-itd-primary px-4">
                    <i class="bi bi-check-lg me-1"></i> Register Asset
                </button>
            </div>
        </form>
    </div>
@endsection