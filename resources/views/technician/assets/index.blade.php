@extends('layouts.app')

@section('title', 'Hardware Assets')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Hardware Inventory</h1>
            <p class="text-muted small mb-0">Manage registered devices, serial numbers, assignments, and lifecycle statuses.</p>
        </div>
        <a href="{{ route('tech.assets.create') }}" class="btn btn-sm btn-itd-primary">
            <i class="bi bi-plus-lg me-1"></i> Register Asset
        </a>
    </div>

    {{-- Filters --}}
    <div class="itd-card p-3 mb-4">
        <form action="{{ route('tech.assets.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small text-muted mb-1">Search</label>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    placeholder="Serial, name, brand, or model..."
                >
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted mb-1">Category</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach(\App\Enums\AssetCategory::cases() as $category)
                        <option value="{{ $category->value }}" {{ $categoryFilter === $category->value ? 'selected' : '' }}>
                            {{ $category->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(\App\Enums\AssetStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ $statusFilter === $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-dark flex-grow-1">Filter</button>
                <a href="{{ route('tech.assets.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Assets Table --}}
    <div class="itd-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-3">Serial</th>
                        <th>Asset</th>
                        <th>Category</th>
                        <th>Assigned To</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th class="text-center">Tickets</th>
                        <th class="pe-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('tech.serial-lookup', ['serial' => $asset->serial_number]) }}" class="text-decoration-none">
                                    <code class="fw-semibold text-dark">{{ $asset->serial_number }}</code>
                                </a>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $asset->name }}</div>
                                <small class="text-muted">{{ trim(($asset->brand ?? '') . ' ' . ($asset->model ?? '')) ?: '—' }}</small>
                            </td>
                            <td class="small">{{ $asset->category->label() }}</td>
                            <td class="small">{{ $asset->assignedUser?->name ?? 'Unassigned' }}</td>
                            <td class="small">{{ $asset->department?->name ?? '—' }}</td>
                            <td><span class="badge {{ $asset->status->badgeClass() }}">{{ $asset->status->label() }}</span></td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $asset->tickets_count }}</span>
                            </td>
                            <td class="pe-3 text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('tech.serial-lookup', ['serial' => $asset->serial_number]) }}" class="btn btn-outline-secondary" title="Lookup History">
                                        <i class="bi bi-upc-scan"></i>
                                    </a>
                                    <a href="{{ route('tech.assets.edit', $asset) }}" class="btn btn-outline-dark" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form
                                        action="{{ route('tech.assets.destroy', $asset) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Delete asset {{ $asset->serial_number }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-hdd-stack fs-2 d-block mb-2 opacity-50"></i>
                                No assets match your current filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($assets->hasPages())
            <div class="p-3 border-top">
                {{ $assets->links() }}
            </div>
        @endif
    </div>
@endsection