@extends('layouts.guest')

@section('title', 'Sign In')

@section('content')
    <div class="itd-auth-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <div
                class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
                style="width: 52px; height: 52px; background-color: #FF2D20; color: #fff; font-size: 1.5rem;"
            >
                <i class="bi bi-pc-display-horizontal"></i>
            </div>
            <h1 class="h4 fw-bold text-white mb-1">IT Desk Manager</h1>
            <p class="small text-secondary mb-0">Sign in to access the Help Desk &amp; Asset Portal</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 px-3 small border-0 mb-3" style="background-color: rgba(255, 45, 32, 0.15); color: #fca5a5;">
                <i class="bi bi-exclamation-circle me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" autocomplete="on">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small text-secondary fw-medium">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control itd-auth-input"
                    placeholder="name@itdesk.local"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small text-secondary fw-medium">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control itd-auth-input"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-secondary" for="remember">
                        Remember me
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-itd-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
            </button>
        </form>

        {{-- Quick Demo Access (Portfolio Friendly) --}}
        <div class="mt-4 pt-4 border-top" style="border-color: #27272a !important;">
            <div class="text-center small text-secondary mb-2">
                Demo accounts <span class="text-light-emphasis">(click to fill)</span>
            </div>
            <div class="d-grid gap-2">
                <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary text-start d-flex justify-content-between align-items-center demo-fill"
                    data-email="admin@itdesk.local"
                    data-password="password"
                >
                    <span><i class="bi bi-shield-lock me-2 text-danger"></i>Admin</span>
                    <small class="text-secondary">admin@itdesk.local</small>
                </button>
                <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary text-start d-flex justify-content-between align-items-center demo-fill"
                    data-email="tech@itdesk.local"
                    data-password="password"
                >
                    <span><i class="bi bi-tools me-2 text-warning"></i>IT Technician</span>
                    <small class="text-secondary">tech@itdesk.local</small>
                </button>
                <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary text-start d-flex justify-content-between align-items-center demo-fill"
                    data-email="john.doe@itdesk.local"
                    data-password="password"
                >
                    <span><i class="bi bi-person me-2 text-info"></i>Employee</span>
                    <small class="text-secondary">john.doe@itdesk.local</small>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.demo-fill').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById('email').value = button.dataset.email;
                document.getElementById('password').value = button.dataset.password;
            });
        });
    </script>
@endpush