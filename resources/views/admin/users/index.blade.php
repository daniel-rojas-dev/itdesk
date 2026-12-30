@extends('layouts.app')

@section('title', 'Users & Roles')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Users &amp; Roles</h1>
            <p class="text-muted small mb-0">Manage user accounts, role permissions, departments, and account access.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-itd-primary">
            <i class="bi bi-person-plus me-1"></i> New User
        </a>
    </div>

    {{-- Filters --}}
    <div class="itd-card p-3 mb-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small text-muted mb-1">Search</label>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    placeholder="Name or email..."
                >
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted mb-1">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    @foreach(\App\Enums\UserRole::cases() as $role)
                        <option value="{{ $role->value }}" {{ $roleFilter === $role->value ? 'selected' : '' }}>
                            {{ $role->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted mb-1">Department</label>
                <select name="department_id" class="form-select form-select-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ $departmentFilter === $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-dark flex-grow-1">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="itd-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">User</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th class="text-center">Assets</th>
                        <th class="text-center">Tickets</th>
                        <th>Status</th>
                        <th class="pe-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        @php
                            $isSelf = $user->id === auth()->id();
                        @endphp
                        <tr class="{{ ! $user->is_active ? 'table-light text-muted' : '' }}">
                            <td class="ps-3">
                                <div class="fw-semibold {{ $user->is_active ? 'text-dark' : 'text-muted' }}">
                                    {{ $user->name }}
                                    @if($isSelf)
                                        <span class="badge bg-light text-dark border ms-1" style="font-size: 0.65rem;">You</span>
                                    @endif
                                </div>
                                <small class="text-muted">{{ $user->email }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $user->role->badgeClass() }}">{{ $user->role->label() }}</span>
                            </td>
                            <td class="small">{{ $user->department?->name ?? '—' }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $user->assets_count }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $user->reported_tickets_count }}</span>
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success-subtle text-success-emphasis">Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Inactive</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-dark" title="Edit User">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    @if(! $isSelf)
                                        <form
                                            action="{{ route('admin.users.toggle-status', $user) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('{{ $user->is_active ? 'Deactivate' : 'Activate' }} {{ $user->name }}\'s account?')"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                title="{{ $user->is_active ? 'Deactivate Account' : 'Activate Account' }}"
                                            >
                                                <i class="bi {{ $user->is_active ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="You cannot deactivate your own account">
                                            <i class="bi bi-shield-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-people fs-2 d-block mb-2 opacity-50"></i>
                                No users match your current filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-3 border-top">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection