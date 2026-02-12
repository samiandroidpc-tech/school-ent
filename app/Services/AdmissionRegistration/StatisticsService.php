<?php

namespace App\Services\AdmissionRegistration;

use App\Models\Submission;
use App\Models\School;
use App\Models\Grade;

class StatisticsService
{
    /**
     * Get all dashboard statistics and chart data.
     */
    public function getDashboardStats($schoolId = null, $fromDate = null, $toDate = null)
    {
        $statusQuery = Submission::query();
        $stageQuery = Submission::query();
        $paymentQuery = Submission::where('status', 'accepted');
        $timelineQuery = Submission::where('created_at', '>=', now()->subDays(13)->startOfDay());

        if ($schoolId) {
            $statusQuery->where('school_id', $schoolId);
            $stageQuery->where('school_id', $schoolId);
            $paymentQuery->where('school_id', $schoolId);
            $timelineQuery->where('school_id', $schoolId);
        }

        if ($fromDate) {
            $statusQuery->whereDate('created_at', '>=', $fromDate);
            $stageQuery->whereDate('created_at', '>=', $fromDate);
            $paymentQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $statusQuery->whereDate('created_at', '<=', $toDate);
            $stageQuery->whereDate('created_at', '<=', $toDate);
            $paymentQuery->whereDate('created_at', '<=', $toDate);
        }

        $statusCounts = $statusQuery->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $stageCounts = $stageQuery->selectRaw('submission_stage, count(*) as count')
            ->groupBy('submission_stage')
            ->pluck('count', 'submission_stage')
            ->toArray();

        $paymentCounts = $paymentQuery->selectRaw('payment_status, count(*) as count')
            ->groupBy('payment_status')
            ->pluck('count', 'payment_status')
            ->toArray();

        $stats = [
            'total' => array_sum($statusCounts),
            're_interview' => $statusCounts['re-interview'] ?? 0,
            'waiting' => $statusCounts['waiting'] ?? 0,
            'interview' => $statusCounts['interview'] ?? 0,
            'review' => $statusCounts['review'] ?? 0,
            'accreditation' => $statusCounts['accreditation'] ?? 0,
            'accepted' => $statusCounts['accepted'] ?? 0,
            'accepted_paid' => $paymentCounts['paid'] ?? 0,
            'accepted_pending' => $paymentCounts['pending'] ?? 0,
            'rejected' => $statusCounts['rejected'] ?? 0,
            'today' => ($schoolId ? Submission::where('school_id', $schoolId) : Submission::query())->where('created_at', '>=', today())->count(),
        ];

        $statusLabels = [
            'waiting' => 'قائمة الانتظار',
            're-interview' => 'اعادة المقابلة',
            'interview' => 'المقابلة',
            'review' => 'المراجعة',
            'accreditation' => 'الاعتماد',
            'accepted' => 'المقبولين',
            'rejected' => 'استنفاذ المحاولات',
        ];

        $stageLabels = [
            'stage_1' => 'مرحلة أولى',
            'stage_2' => 'مرحلة ثانية',
            'stage_3' => 'مرحلة ثالثة',
        ];
        
        $schoolQuery = School::with(['submissions' => function($query) use ($fromDate, $toDate) {
            $query->select('school_id', 'status');
            if ($fromDate) $query->whereDate('created_at', '>=', $fromDate);
            if ($toDate) $query->whereDate('created_at', '<=', $toDate);
        }]);

        if ($schoolId) {
            $schoolQuery->where('id', $schoolId);
        }

        $schoolData = $schoolQuery->get();

        $schoolsChart = [
            'labels' => $schoolData->pluck('name')->toArray(),
            'datasets' => []
        ];

        foreach ($statusLabels as $status => $label) {
            $schoolsChart['datasets'][] = [
                'label' => $label,
                'status' => $status,
                'data' => $schoolData->map(function($school) use ($status) {
                    return $school->submissions->where('status', $status)->count();
                })->values()->toArray()
            ];
        }

        $chartData = [
            'status' => [
                'labels' => array_values($statusLabels),
                'data' => array_map(fn($status) => $statusCounts[$status] ?? 0, array_keys($statusLabels))
            ],
            'stages' => [
                'labels' => array_values($stageLabels),
                'data' => array_map(fn($stage) => $stageCounts[$stage] ?? 0, array_keys($stageLabels))
            ],
            'schools' => $schoolsChart,
            'grades' => [
                'labels' => Grade::pluck('name')->toArray(),
                'data' => Grade::withCount(['submissions' => function($query) use ($schoolId, $fromDate, $toDate) {
                    if ($schoolId) {
                        $query->where('school_id', $schoolId);
                    }
                    if ($fromDate) {
                        $query->whereDate('created_at', '>=', $fromDate);
                    }
                    if ($toDate) {
                        $query->whereDate('created_at', '<=', $toDate);
                    }
                }])->pluck('submissions_count')->toArray()
            ],
            'payment' => [
                'labels' => ['تم تحصيل الرسوم', 'لم يتم التحصيل'],
                'data' => [
                    $stats['accepted_paid'],
                    $stats['accepted_pending']
                ]
            ],
            'timeline' => [
                'labels' => [],
                'data' => []
            ]
        ];

        $timelineData = $timelineQuery
            ->selectRaw('DATE(created_at) as date, count(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartData['timeline']['labels'][] = $date;
            $chartData['timeline']['data'][] = $timelineData[$date] ?? 0;
        }

        return [
            'stats' => $stats,
            'chartData' => $chartData
        ];
    }
}
