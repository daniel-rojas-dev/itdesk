@extends('layouts.app')

@section('title', 'New User')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to Users &amp; Roles
        </a>
        <h1 class="h4 fw-bold mt-2 mb-1">Create New User</h1>
        <p class="text-muted small mb-0">Register an account and assign its role and department.</p>
    </div>

    <div class="itd-card p-4" style="max-width: 780px;">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            @include('admin.users._form', ['user' => null])

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-itd-primary px-4">
                    <i class="bi bi-person-plus me-1"></i> Create User
                </button>
            </div>
        </form>
    </div>
@endsection