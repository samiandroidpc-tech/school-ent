<?php

namespace App\Livewire\SchoolManagement;

use Livewire\Component;
use App\Models\School;
use Illuminate\Support\Facades\DB;

class SchoolsStatistics extends Component
{
    public function render()
    {
        $totalSchools = School::count();
        
        $governorateStats = School::select('governorate', DB::raw('count(*) as count'))
            ->whereNotNull('governorate')
            ->groupBy('governorate')
            ->get();

        $typeStats = School::select('type', DB::raw('count(*) as count'))
            ->whereNotNull('type')
            ->groupBy('type')
            ->get();

        // Get all schools for chart data
        $allSchools = School::withCount(['students', 'submissions'])->get();

        $chartData = [
            'governorates' => [
                'labels' => $governorateStats->pluck('governorate')->toArray(),
                'data' => $governorateStats->pluck('count')->toArray(),
            ],
            'types' => [
                'labels' => $typeStats->map(fn($item) => $this->translateType($item->type))->toArray(),
                'data' => $typeStats->pluck('count')->toArray(),
            ],
            'activity' => [
                'labels' => $allSchools->pluck('name')->toArray(),
                'students' => $allSchools->pluck('students_count')->toArray(),
                'submissions' => $allSchools->pluck('submissions_count')->toArray(),
            ]
        ];

        return view('livewire.SchoolManagement.schools-statistics', [
            'totalSchools' => $totalSchools,
            'chartData' => $chartData,
            'governorateStats' => $governorateStats,
            'typeStats' => $typeStats,
        ]);
    }

    private function translateType($type)
    {
        $types = [
            'primary' => 'ابتدائي',
            'secondary' => 'إعدادي',
            'high' => 'ثانوي',
            'all' => 'مجمع',
            'kindergarten' => 'رياض أطفال',
            'جميع المراحل' => 'جميع المراحل',
        ];

        return $types[$type] ?? $type ?? 'غير محدد';
    }
}
