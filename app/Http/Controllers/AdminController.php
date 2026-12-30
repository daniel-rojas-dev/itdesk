<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Enums\AssetCategory;
use App\Enums\AssetStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Asset;
use App\Models\Ticket;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;


class AdminController extends Controller
{
    // -------------------------------------------------------------------------
    // Users
    // -------------------------------------------------------------------------

    public function users(Request $request): View
    {
        $roleFilter = $request->string('role')->toString();
        $departmentFilter = $request->integer('department_id');
        $search = trim($request->string('search')->toString());

        $users = User::with('department')
            ->withCount(['assets', 'reportedTickets'])
            ->when(
                UserRole::tryFrom($roleFilter),
                fn (Builder $query, UserRole $role) => $query->where('role', $role)
            )
            ->when($departmentFilter > 0, fn (Builder $query) => $query->where('department_id', $departmentFilter))
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view('admin.users.index', compact(
            'users',
            'departments',
            'roleFilter',
            'departmentFilter',
            'search'
        ));
    }

    public function createUser(): View
    {
        $departments = Department::orderBy('name')->get();

        return view('admin.users.create', compact('departments'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'department_id' => ['nullable', 'exists:departments,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // Automatically hashed by User model cast
            'role' => $validated['role'],
            'department_id' => $validated['department_id'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User {$validated['name']} created.");
    }

    public function editUser(User $user): View
    {
        $departments = Department::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'departments'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'department_id' => ['nullable', 'exists:departments,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('is_active');
        $newRole = UserRole::from($validated['role']);

        if ($user->id === $request->user()->id && (! $isActive || $newRole !== UserRole::Admin)) {
            return back()
                ->with('error', 'You cannot deactivate or remove administrator privileges from your own account.')
                ->withInput();
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $newRole,
            'department_id' => $validated['department_id'] ?? null,
            'is_active' => $isActive,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User {$user->name} updated.");
    }

    public function toggleUserStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $state = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User {$user->name} {$state}.");
    }

    // -------------------------------------------------------------------------
    // Departments
    // -------------------------------------------------------------------------

    public function departments(): View
    {
        $departments = Department::withCount(['users', 'assets'])
            ->orderBy('name')
            ->get();

        return view('admin.departments.index', compact('departments'));
    }

    public function storeDepartment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:departments,name'],
            'location' => ['nullable', 'string', 'max:150'],
        ]);

        Department::create($validated);

        return back()->with('success', "Department {$validated['name']} created.");
    }

    public function updateDepartment(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('departments', 'name')->ignore($department->id),
            ],
            'location' => ['nullable', 'string', 'max:150'],
        ]);

        $department->update($validated);

        return back()->with('success', "Department {$department->name} updated.");
    }

    public function destroyDepartment(Department $department): RedirectResponse
    {
        $name = $department->name;
        $department->delete();

        return back()->with('success', "Department {$name} deleted.");
    }

    // -------------------------------------------------------------------------
    // PDF Reports
    // -------------------------------------------------------------------------

    public function reports(): View
    {
        $counts = [
            'tickets' => Ticket::count(),
            'open_tickets' => Ticket::where('status', TicketStatus::Open)->count(),
            'assets' => Asset::count(),
            'maintenance_assets' => Asset::where('status', AssetStatus::Maintenance)->count(),
        ];

        $assets = Asset::orderBy('serial_number')->get(['id', 'serial_number', 'name']);

        return view('admin.reports.index', compact('counts', 'assets'));
    }

    public function ticketsReport(Request $request): Response
    {
        $statusFilter = $request->string('status')->toString();
        $priorityFilter = $request->string('priority')->toString();

        $tickets = Ticket::with(['asset', 'reporter', 'assignee'])
            ->when(
                TicketStatus::tryFrom($statusFilter),
                fn (Builder $query, TicketStatus $status) => $query->where('status', $status)
            )
            ->when(
                TicketPriority::tryFrom($priorityFilter),
                fn (Builder $query, TicketPriority $priority) => $query->where('priority', $priority)
            )
            ->latest()
            ->get();

        $summary = [
            'total' => $tickets->count(),
            'open' => $tickets->where('status', TicketStatus::Open)->count(),
            'in_progress' => $tickets->where('status', TicketStatus::InProgress)->count(),
            'critical' => $tickets->where('priority', TicketPriority::Critical)->count(),
            'resolved' => $tickets->whereIn('status', [TicketStatus::Resolved, TicketStatus::Closed])->count(),
        ];

        $filters = [
            'status' => TicketStatus::tryFrom($statusFilter)?->label() ?? 'All',
            'priority' => TicketPriority::tryFrom($priorityFilter)?->label() ?? 'All',
        ];

        $pdf = Pdf::loadView('pdf.tickets-report', [
            'tickets' => $tickets,
            'summary' => $summary,
            'filters' => $filters,
            'generatedBy' => $request->user()->name,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('it-desk-tickets-report.pdf');
    }

    public function assetsReport(Request $request): Response
    {
        $categoryFilter = $request->string('category')->toString();
        $statusFilter = $request->string('status')->toString();

        $assets = Asset::with(['assignedUser', 'department'])
            ->withCount('tickets')
            ->when(
                AssetCategory::tryFrom($categoryFilter),
                fn (Builder $query, AssetCategory $category) => $query->where('category', $category)
            )
            ->when(
                AssetStatus::tryFrom($statusFilter),
                fn (Builder $query, AssetStatus $status) => $query->where('status', $status)
            )
            ->orderBy('serial_number')
            ->get();

        $summary = [
            'total' => $assets->count(),
            'available' => $assets->where('status', AssetStatus::Available)->count(),
            'assigned' => $assets->where('status', AssetStatus::Assigned)->count(),
            'maintenance' => $assets->where('status', AssetStatus::Maintenance)->count(),
            'retired' => $assets->where('status', AssetStatus::Retired)->count(),
        ];

        $filters = [
            'category' => AssetCategory::tryFrom($categoryFilter)?->label() ?? 'All',
            'status' => AssetStatus::tryFrom($statusFilter)?->label() ?? 'All',
        ];

        $pdf = Pdf::loadView('pdf.assets-report', [
            'assets' => $assets,
            'summary' => $summary,
            'filters' => $filters,
            'generatedBy' => $request->user()->name,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('it-desk-assets-inventory.pdf');
    }
}