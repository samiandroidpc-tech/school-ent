<div x-data="{ showGuidance: false }">
    <div class="page-header">
        <div class="page-header-info">
            <h2>إحصائيات المدارس</h2>
            <p class="text-muted">نظرة عامة على توزيع المدارس حسب المحافظة والنوع</p>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-secondary" @click="showGuidance = !showGuidance">
                <i class="fas fa-lightbulb"></i> <span x-text="showGuidance ? 'إخفاء الإرشادات' : 'إرشادات الصفحة'"></span>
            </button>
        </div>
    </div>

    <div class="guidance-panel" x-show="showGuidance" x-transition style="display: none;">
        <div class="guidance-header">
            <h3><i class="fas fa-chart-line"></i> تحليل انتشار الفروع المدرسية</h3>
            <button class="btn-icon" @click="showGuidance = false"><i class="fas fa-times"></i></button>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <h4>التوزيع الجغرافي</h4>
                    <p>يساعدك تحليل الفروع حسب المحافظة في فهم مدى انتشار المؤسسة وتحديد المناطق الجغرافية التي قد تحتاج لزيادة عدد الفروع مستقبلاً.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-school"></i></div>
                    <h4>نوع التعليم</h4>
                    <p>يوضح الرسم البياني التوازن بين أنواع المدارس المختلفة (ابتدائي، ثانوي، مجمع) مما يسهل اتخاذ قرارات التوسع الأكاديمي.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-user-graduate"></i></div>
                    <h4>الكثافة الطلابية</h4>
                    <p>تتم مقارنة عدد الطلاب الفعلي مع عدد طلبات القبول لكل مدرسة، مما يعكس مدى الإقبال والقدرة الاستيعابية لكل فرع مدرسي.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary"><i class="fas fa-school"></i></div>
            <div class="stat-info">
                <p>إجمالي المدارس</p>
                <h3>{{ number_format($totalSchools) }}</h3>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="card" wire:ignore>
            <div class="card-header">
                <h3><i class="fas fa-map-marker-alt"></i> المدارس حسب المحافظة</h3>
            </div>
            <div class="chart-container">
                <canvas id="governorateChart"></canvas>
            </div>
        </div>
        <div class="card" wire:ignore>
            <div class="card-header">
                <h3><i class="fas fa-tags"></i> المدارس حسب النوع</h3>
            </div>
            <div class="chart-container">
                <canvas id="typeChart"></canvas>
            </div>
        </div>
    </div>

    <div class="dashboard-full-grid mt-4">
        <div class="card" wire:ignore>
            <div class="card-header">
                <h3><i class="fas fa-chart-line"></i> نشاط المدارس (الطلاب والطلبات)</h3>
            </div>
            <div class="chart-container" style="height: 350px;">
                <canvas id="activityChart"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:navigated', () => { initSchoolCharts(); });
        document.addEventListener('DOMContentLoaded', () => { initSchoolCharts(); });

        function initSchoolCharts() {
            const chartData = @json($chartData);
            
            // Governorate Chart
            const govCtx = document.getElementById('governorateChart');
            if (govCtx) {
                new Chart(govCtx, {
                    type: 'bar',
                    data: {
                        labels: chartData.governorates.labels,
                        datasets: [{
                            label: 'عدد المدارس',
                            data: chartData.governorates.data,
                            backgroundColor: '#3b82f6'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 } }
                        }
                    }
                });
            }

            // Type Chart
            const typeCtx = document.getElementById('typeChart');
            if (typeCtx) {
                new Chart(typeCtx, {
                    type: 'pie',
                    data: {
                        labels: chartData.types.labels,
                        datasets: [{
                            data: chartData.types.data,
                            backgroundColor: ['#10b981', '#f59e0b', '#8b5cf6']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' }
                        }
                    }
                });
            }

            // Activity Chart (Students & Submissions)
            const activityCtx = document.getElementById('activityChart');
            if (activityCtx) {
                new Chart(activityCtx, {
                    type: 'bar',
                    data: {
                        labels: chartData.activity.labels,
                        datasets: [
                            {
                                label: 'عدد الطلاب',
                                data: chartData.activity.students,
                                backgroundColor: '#10b981'
                            },
                            {
                                label: 'عدد طلبات القبول',
                                data: chartData.activity.submissions,
                                backgroundColor: '#3b82f6'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 } }
                        }
                    }
                });
            }
        }
    </script>
    @endpush
</div>
