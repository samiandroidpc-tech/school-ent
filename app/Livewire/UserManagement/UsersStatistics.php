<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UsersStatistics extends Component
{
    public $showGuidance = false;
    public $stats = [];
    public $roleCounts = [];
    public $chartData = [];

    public function mount()
    {
        $this->stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'inactive_users' => User::where('status', 'inactive')->count(),
            'admins' => User::whereHas('roles', function($q) { $q->where('name', 'Super Admin'); })->count(),
        ];

        // Get role distribution
        $roles = Role::withCount('users')->get();
        $this->roleCounts = $roles->map(function($role){
            return [
                'name' => $role->name,
                'count' => $role->users_count,
            ];
        })->toArray();

        // Prepare Chart Data
        $this->chartData = [
            'roles' => [
                'labels' => $roles->pluck('name')->toArray(),
                'data' => $roles->pluck('users_count')->toArray(),
            ],
            'schools' => $this->getUsersBySchoolData(),
            'timeline' => $this->getUsersTimelineData(),
        ];
    }

    private function getUsersBySchoolData()
    {
        $data = User::select('schools.name', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->join('schools', 'users.school_id', '=', 'schools.id')
            ->groupBy('schools.name')
            ->get();

        return [
            'labels' => $data->pluck('name')->toArray(),
            'data' => $data->pluck('count')->toArray(),
        ];
    }

    private function getUsersTimelineData()
    {
        $data = User::select(\Illuminate\Support\Facades\DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->take(6)
            ->get();

        return [
            'labels' => $data->pluck('month')->toArray(),
            'data' => $data->pluck('count')->toArray(),
        ];
    }

    public function render()
    {
        return view('livewire.UserManagement.users-statistics', [
            'stats' => $this->stats,
            'roleCounts' => $this->roleCounts,
            'chartData' => $this->chartData
        ]);
    }
}
