<?php

namespace App\Livewire\AdmissionRegistration;

use Livewire\Component;
use App\Services\AdmissionRegistration\StatisticsService;
use App\Models\School;

class StatisticsDashboard extends Component
{
    public $schoolId = null;
    public $fromDate;
    public $toDate;

    protected $queryString = [
        'schoolId' => ['except' => null],
        'fromDate' => ['except' => ''],
        'toDate' => ['except' => ''],
    ];

    public function mount()
    {
        $this->fromDate = now()->startOfYear()->format('Y-m-d');
        $this->toDate = now()->endOfYear()->format('Y-m-d');
    }

    public function resetFilters()
    {
        $this->reset(['schoolId']);
        $this->fromDate = now()->startOfYear()->format('Y-m-d');
        $this->toDate = now()->endOfYear()->format('Y-m-d');
    }

    public function render(StatisticsService $service)
    {
        $data = $service->getDashboardStats($this->schoolId, $this->fromDate, $this->toDate);

        $this->dispatch('stats-updated', chartData: $data['chartData']);

        return view('livewire.AdmissionRegistration.statistics-dashboard', [
            'stats' => $data['stats'],
            'chartData' => $data['chartData'],
            'schools' => School::all(),
            'isSchoolStats' => request()->is('schools*')
        ]);
    }
}
