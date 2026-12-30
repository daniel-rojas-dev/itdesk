@php
    $isEditing = $user !== null;
    $isSelf = $isEditing && $user->id === auth()->id();
@endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="name" class="form-label small fw-semibold">
            Full Name <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name', $user?->name) }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="e.g. Jordan Smith"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="email" class="form-label small fw-semibold">
            Email Address <span class="text-danger">*</span>
        </label>
        <input
            type="email"
            name="email"
            id="email"
            value="{{ old('email', $user?->email) }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="name@itdesk.local"
            required
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="role" class="form-label small fw-semibold">
            Role <span class="text-danger">*</span>
        </label>
        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
            @foreach(\App\Enums\UserRole::cases() as $role)
                <option
                    value="{{ $role->value }}"
                    {{ old('role', $user?->role?->value ?? 'employee') === $role->value ? 'selected' : '' }}
                >
                    {{ $role->label() }}
                </option>
            @endforeach
        </select>
        @error('role')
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
                    {{ (string) old('department_id', $user?->department_id) === (string) $department->id ? 'selected' : '' }}
                >
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="password" class="form-label small fw-semibold">
            Password
            @if($isEditing)
                <span class="text-muted fw-normal">(leave blank to keep current)</span>
            @else
                <span class="text-danger">*</span>
            @endif
        </label>
        <input
            type="password"
            name="password"
            id="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Minimum 8 characters"
            {{ $isEditing ? '' : 'required' }}
        >
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="password_confirmation" class="form-label small fw-semibold">
            Confirm Password
            @if(! $isEditing)
                <span class="text-danger">*</span>
            @endif
        </label>
        <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            class="form-control"
            placeholder="Repeat password"
            {{ $isEditing ? '' : 'required' }}
        >
    </div>

    <div class="col-12">
        <div class="form-check form-switch mt-1">
            <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_active"
                name="is_active"
                value="1"
                {{ old('is_active', $user?->is_active ?? true) ? 'checked' : '' }}
            >
            <label class="form-check-label small fw-medium" for="is_active">
                Account is active <span class="text-muted fw-normal">(inactive users are immediately signed out)</span>
            </label>
        </div>

        @if($isSelf)
            <div class="form-text text-warning-emphasis mt-1">
                <i class="bi bi-shield-exclamation me-1"></i>
                Note: You cannot deactivate or remove Administrator privileges from your own account.
            </div>
        @endif
    </div>
</div>