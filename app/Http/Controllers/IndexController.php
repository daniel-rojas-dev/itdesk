<?php

namespace App\Http\Controllers;

use App\Enums\AssetStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Asset;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return match ($user->role) {
            UserRole::Admin => $this->adminDashboard(),
            UserRole::Technician => $this->technicianDashboard($user),
            UserRole::Employee => $this->employeeDashboard($user),
        };
    }

    private function adminDashboard(): View
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_departments' => Department::count(),
            'total_assets' => Asset::count(),
            'assets_in_maintenance' => Asset::where('status', AssetStatus::Maintenance)->count(),
            'open_tickets' => Ticket::where('status', TicketStatus::Open)->count(),
            'in_progress_tickets' => Ticket::where('status', TicketStatus::InProgress)->count(),
            'critical_tickets' => Ticket::where('priority', TicketPriority::Critical)
                ->whereIn('status', [TicketStatus::Open, TicketStatus::InProgress])
                ->count(),
            'resolved_tickets' => Ticket::whereIn('status', [TicketStatus::Resolved, TicketStatus::Closed])->count(),
        ];

        $recentTickets = Ticket::with(['asset', 'reporter', 'assignee'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTickets'));
    }

    private function technicianDashboard(User $user): View
    {
        $stats = [
            'open_tickets' => Ticket::where('status', TicketStatus::Open)->count(),
            'in_progress_tickets' => Ticket::where('status', TicketStatus::InProgress)->count(),
            'critical_tickets' => Ticket::where('priority', TicketPriority::Critical)
                ->whereIn('status', [TicketStatus::Open, TicketStatus::InProgress])
                ->count(),
            'my_assigned' => Ticket::where('assigned_to_id', $user->id)
                ->whereIn('status', [TicketStatus::Open, TicketStatus::InProgress])
                ->count(),
            'assets_in_maintenance' => Asset::where('status', AssetStatus::Maintenance)->count(),
        ];

        $queueTickets = Ticket::with(['asset', 'reporter', 'assignee'])
            ->whereIn('status', [TicketStatus::Open, TicketStatus::InProgress])
            ->orderByRaw("CASE priority WHEN 'critical' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->latest()
            ->take(8)
            ->get();

        return view('technician.dashboard', compact('stats', 'queueTickets'));
    }

    private function employeeDashboard(User $user): View
    {
        $stats = [
            'my_assets' => $user->assets()->count(),
            'open_tickets' => $user->reportedTickets()->where('status', TicketStatus::Open)->count(),
            'in_progress_tickets' => $user->reportedTickets()->where('status', TicketStatus::InProgress)->count(),
            'resolved_tickets' => $user->reportedTickets()
                ->whereIn('status', [TicketStatus::Resolved, TicketStatus::Closed])
                ->count(),
        ];

        $recentTickets = $user->reportedTickets()
            ->with(['asset', 'assignee'])
            ->latest()
            ->take(5)
            ->get();

        return view('employee.dashboard', compact('stats', 'recentTickets'));
    }
}