@extends('layouts.app')

@section('title', 'Edit ' . $user->name)

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Back to Users &amp; Roles
        </a>
        <h1 class="h4 fw-bold mt-2 mb-1">Edit User: {{ $user->name }}</h1>
        <p class="text-muted small mb-0">Update profile details, role permissions, department, or password.</p>
    </div>

    <div class="itd-card p-4" style="max-width: 780px;">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.users._form', ['user' => $user])

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-itd-primary px-4">
                    <i class="bi bi-save me-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection