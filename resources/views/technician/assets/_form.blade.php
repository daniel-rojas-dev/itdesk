<div class="row g-3">
    <div class="col-12 col-md-4">
        <label for="serial_number" class="form-label small fw-semibold">
            Serial Number <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            name="serial_number"
            id="serial_number"
            value="{{ old('serial_number', $asset?->serial_number) }}"
            class="form-control font-monospace text-uppercase @error('serial_number') is-invalid @enderror"
            placeholder="e.g. PC-DELL-008"
            required
        >
        @error('serial_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-8">
        <label for="name" class="form-label small fw-semibold">
            Asset Name <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name', $asset?->name) }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="e.g. Dell Latitude 5540"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="category" class="form-label small fw-semibold">
            Category <span class="text-danger">*</span>
        </label>
        <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
            <option value="">Select category...</option>
            @foreach(\App\Enums\AssetCategory::cases() as $category)
                <option
                    value="{{ $category->value }}"
                    {{ old('category', $asset?->category?->value) === $category->value ? 'selected' : '' }}
                >
                    {{ $category->label() }}
                </option>
            @endforeach
        </select>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="status" class="form-label small fw-semibold">
            Status <span class="text-danger">*</span>
        </label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach(\App\Enums\AssetStatus::cases() as $status)
                <option
                    value="{{ $status->value }}"
                    {{ old('status', $asset?->status?->value ?? 'available') === $status->value ? 'selected' : '' }}
                >
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="brand" class="form-label small fw-semibold">Brand</label>
        <input
            type="text"
            name="brand"
            id="brand"
            value="{{ old('brand', $asset?->brand) }}"
            class="form-control @error('brand') is-invalid @enderror"
            placeholder="e.g. Dell, HP, Lenovo"
        >
        @error('brand')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="model" class="form-label small fw-semibold">Model</label>
        <input
            type="text"
            name="model"
            id="model"
            value="{{ old('model', $asset?->model) }}"
            class="form-control @error('model') is-invalid @enderror"
            placeholder="e.g. Latitude 5540"
        >
        @error('model')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="assigned_user_id" class="form-label small fw-semibold">Assigned User</label>
        <select name="assigned_user_id" id="assigned_user_id" class="form-select @error('assigned_user_id') is-invalid @enderror">
            <option value="">Unassigned / Shared</option>
            @foreach($users as $user)
                <option
                    value="{{ $user->id }}"
                    {{ (string) old('assigned_user_id', $asset?->assigned_user_id) === (string) $user->id ? 'selected' : '' }}
                >
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
        @error('assigned_user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="department_id" class="form-label small fw-semibold">Department</label>
        <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror">
            <option value="">None</option>
            @foreach($departments as $department)
                <option
                    value="{{ $department->id }}"
                    {{ (string) old('department_id', $asset?->department_id) === (string) $department->id ? 'selected' : '' }}
                >
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label small fw-semibold">Technical Notes</label>
        <textarea
            name="notes"
            id="notes"
            rows="3"
            maxlength="1000"
            class="form-control @error('notes') is-invalid @enderror"
            placeholder="Specs, IP address, warranty notes, or physical condition..."
        >{{ old('notes', $asset?->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>