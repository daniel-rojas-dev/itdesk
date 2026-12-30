@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Reports &amp; Exports</h1>
        <p class="text-muted small mb-0">Generate downloadable PDF reports for support tickets, hardware inventory, and individual assets.</p>
    </div>

    <div class="row g-4">
        {{-- 1. Tickets Report --}}
        <div class="col-12 col-lg-6">
            <div class="itd-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="rounded-3 p-2 bg-danger-subtle text-danger">
                            <i class="bi bi-ticket-detailed fs-4"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold mb-0">Support Tickets Report</h2>
                            <small class="text-muted">{{ $counts['tickets'] }} total &bull; {{ $counts['open_tickets'] }} open</small>
                        </div>
                    </div>
                    <span class="badge bg-light text-dark border">Landscape PDF</span>
                </div>

                <p class="small text-muted mb-3">
                    Includes KPI summary counters and a full table of support incidents with assigned assets, technicians, priorities, and statuses.
                </p>

                <form action="{{ route('admin.reports.tickets') }}" method="GET" target="_blank" class="mt-auto">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="ticket_status" class="form-label small text-muted mb-1">Status Filter</label>
                            <select name="status" id="ticket_status" class="form-select form-select-sm">
                                <option value="">All Statuses</option>
                                @foreach(\App\Enums\TicketStatus::cases() as $status)
                                    <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="ticket_priority" class="form-label small text-muted mb-1">Priority Filter</label>
                            <select name="priority" id="ticket_priority" class="form-select form-select-sm">
                                <option value="">All Priorities</option>
                                @foreach(\App\Enums\TicketPriority::cases() as $priority)
                                    <option value="{{ $priority->value }}">{{ $priority->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-itd-primary w-100">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Generate Tickets PDF
                    </button>
                </form>
            </div>
        </div>

        {{-- 2. Hardware Inventory Report --}}
        <div class="col-12 col-lg-6">
            <div class="itd-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="rounded-3 p-2 bg-dark-subtle text-dark">
                            <i class="bi bi-hdd-stack fs-4"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold mb-0">Hardware Inventory Report</h2>
                            <small class="text-muted">{{ $counts['assets'] }} assets &bull; {{ $counts['maintenance_assets'] }} in maintenance</small>
                        </div>
                    </div>
                    <span class="badge bg-light text-dark border">Landscape PDF</span>
                </div>

                <p class="small text-muted mb-3">
                    Includes inventory lifecycle totals and a detailed list of serial numbers, categories, assigned users, departments, and ticket counts.
                </p>

                <form action="{{ route('admin.reports.assets') }}" method="GET" target="_blank" class="mt-auto">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="asset_category" class="form-label small text-muted mb-1">Category Filter</label>
                            <select name="category" id="asset_category" class="form-select form-select-sm">
                                <option value="">All Categories</option>
                                @foreach(\App\Enums\AssetCategory::cases() as $category)
                                    <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="asset_status" class="form-label small text-muted mb-1">Status Filter</label>
                            <select name="status" id="asset_status" class="form-select form-select-sm">
                                <option value="">All Statuses</option>
                                @foreach(\App\Enums\AssetStatus::cases() as $status)
                                    <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Generate Inventory PDF
                    </button>
                </form>
            </div>
        </div>

        {{-- 3. Single Asset Technical Sheet --}}
        <div class="col-12">
            <div class="itd-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="rounded-3 p-2 bg-warning-subtle text-warning-emphasis">
                            <i class="bi bi-upc-scan fs-4"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold mb-0">Asset Technical Sheet &amp; Incident History</h2>
                            <small class="text-muted">Export a single device dossier including specifications, assignment, and full ticket log (Portrait PDF).</small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2" style="min-width: 320px;">
                        <select id="asset_sheet_select" class="form-select form-select-sm flex-grow-1">
                            @forelse($assets as $asset)
                                <option value="{{ route('tech.assets.pdf', $asset) }}">
                                    {{ $asset->serial_number }} — {{ $asset->name }}
                                </option>
                            @empty
                                <option value="">No assets available</option>
                            @endforelse
                        </select>
                        <button
                            type="button"
                            id="openAssetSheetBtn"
                            class="btn btn-sm btn-outline-danger text-nowrap"
                            {{ $assets->isEmpty() ? 'disabled' : '' }}
                        >
                            <i class="bi bi-file-earmark-pdf me-1"></i> Export Sheet
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const exportBtn = document.getElementById('openAssetSheetBtn');
        const assetSelect = document.getElementById('asset_sheet_select');

        if (exportBtn && assetSelect) {
            exportBtn.addEventListener('click', () => {
                if (assetSelect.value) {
                    window.open(assetSelect.value, '_blank', 'noopener');
                }
            });
        }
    </script>
@endpush