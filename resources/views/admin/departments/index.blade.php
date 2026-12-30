@extends('layouts.app')

@section('title', 'Departments')

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Departments</h1>
        <p class="text-muted small mb-0">Organize employees and hardware assets by department and building location.</p>
    </div>

    <div class="row g-4">
        {{-- Create Form --}}
        <div class="col-12 col-lg-4">
            <div class="itd-card p-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-plus-circle me-2 text-danger"></i>Add Department</h2>
                <form action="{{ route('admin.departments.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">
                            Department Name <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="e.g. Engineering"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label small fw-semibold">Location</label>
                        <input
                            type="text"
                            name="location"
                            id="location"
                            value="{{ old('location') }}"
                            class="form-control @error('location') is-invalid @enderror"
                            placeholder="e.g. Building C - Floor 1"
                        >
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-itd-primary w-100">
                        <i class="bi bi-check-lg me-1"></i> Create Department
                    </button>
                </form>
            </div>
        </div>

        {{-- Departments Table --}}
        <div class="col-12 col-lg-8">
            <div class="itd-card overflow-hidden">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Registered Departments</h2>
                    <span class="badge bg-light text-dark border">{{ $departments->count() }} total</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th class="ps-3">Department</th>
                                <th>Location</th>
                                <th class="text-center">Users</th>
                                <th class="text-center">Assets</th>
                                <th class="pe-3 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $department)
                                <tr>
                                    <td class="ps-3 fw-semibold text-dark">{{ $department->name }}</td>
                                    <td class="small text-muted">{{ $department->location ?? '—' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border">{{ $department->users_count }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border">{{ $department->assets_count }}</span>
                                    </td>
                                    <td class="pe-3 text-end">
                                        <div class="btn-group btn-group-sm">
                                            <button
                                                type="button"
                                                class="btn btn-outline-dark"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editDepartmentModal{{ $department->id }}"
                                                title="Edit"
                                            >
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form
                                                action="{{ route('admin.departments.destroy', $department) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Delete department {{ $department->name }}? Users and assets linked to it will be unassigned.')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="bi bi-building fs-2 d-block mb-2 opacity-50"></i>
                                        No departments created yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modals --}}
    @foreach($departments as $department)
        <div class="modal fade" id="editDepartmentModal{{ $department->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form action="{{ route('admin.departments.update', $department) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title h6 fw-bold">Edit Department</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">
                                    Department Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ $department->name }}"
                                    class="form-control"
                                    required
                                >
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-semibold">Location</label>
                                <input
                                    type="text"
                                    name="location"
                                    value="{{ $department->location }}"
                                    class="form-control"
                                    placeholder="e.g. Building A - Floor 2"
                                >
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-sm btn-itd-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection