<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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
}