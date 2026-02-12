<div x-data="{ showGuidance: false }" x-init="initUserStatisticsCharts(@js($chartData))">
    <div class="page-header">
        <div class="page-header-info">
            <h2>إحصائيات المستخدمين</h2>
            <p class="text-muted">تحليلات متقدمة لتوزيع المستخدمين، الأدوار، والنشاط عبر النظام</p>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-secondary" @click="showGuidance = !showGuidance">
                <i class="fas fa-lightbulb"></i> <span x-text="showGuidance ? 'إخفاء الإرشادات' : 'إرشادات الصفحة'"></span>
            </button>
            <a href="{{ route('users.index') }}" class="btn"><i class="fas fa-users"></i> إدارة المستخدمين</a>
        </div>
    </div>

    <div class="guidance-panel" x-show="showGuidance" x-transition style="display: none;">
        <div class="guidance-header">
            <h3><i class="fas fa-info-circle"></i> دليل تحليل القوى البشرية</h3>
            <button class="btn-icon" @click="showGuidance = false"><i class="fas fa-times"></i></button>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-chart-pie"></i></div>
                    <h4>توزيع الأدوار</h4>
                    <p>يوضح نسبة كل دور وظيفي في النظام، مما يساعد في التأكد من عدم وجود فائض في الصلاحيات الحساسة مثل "مدير النظام".</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-school"></i></div>
                    <h4>المستخدمين حسب المدرسة</h4>
                    <p>يقيس حجم التفاعل لكل فرع مدرسي؛ المدرسة ذات العدد الأكبر من المستخدمين قد تحتاج لدعم فني أكثر كثافة.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-chart-line"></i></div>
                    <h4>منحنى النمو</h4>
                    <p>يراقب معدل انضمام المستخدمين الجدد شهرياً، مما يعكس وتيرة توسع النظام في المؤسسة واعتماد الموظفين عليه.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary"><i class="fas fa-users"></i></div>
            <div class="stat-info"><p>إجمالي المستخدمين</p><h3>{{ number_format($stats['total_users']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-success"><i class="fas fa-user-check"></i></div>
            <div class="stat-info"><p>حسابات نشطة</p><h3>{{ number_format($stats['active_users']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-danger"><i class="fas fa-user-slash"></i></div>
            <div class="stat-info"><p>حسابات معطلة</p><h3>{{ number_format($stats['inactive_users']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-warning"><i class="fas fa-user-shield"></i></div>
            <div class="stat-info"><p>مدراء النظام</p><h3>{{ number_format($stats['admins']) }}</h3></div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="dashboard-grid mt-4">
        <div class="card" wire:ignore>
            <div class="card-header"><h3><i class="fas fa-chart-pie"></i> هيكل الأدوار الوظيفية</h3></div>
            <div class="chart-container"><canvas id="rolesChart"></canvas></div>
        </div>
        <div class="card" wire:ignore>
            <div class="card-header"><h3><i class="fas fa-chart-line"></i> نمو عدد المستخدمين (آخر 6 أشهر)</h3></div>
            <div class="chart-container"><canvas id="usersTimelineChart"></canvas></div>
        </div>
    </div>

    <!-- Charts Row 2 - School Distribution -->
    <div class="dashboard-full-grid mt-4">
        <div class="card" wire:ignore>
            <div class="card-header"><h3><i class="fas fa-school"></i> توزيع المستخدمين عبر الفروع المدرسية</h3></div>
            <div class="chart-container" style="height: 350px;"><canvas id="usersSchoolChart"></canvas></div>
        </div>
    </div>

    <!-- Detailed Role Table -->
    <div class="card mt-4">
        <div class="card-header">
            <h3><i class="fas fa-table"></i> تفاصيل توزيع الأدوار</h3>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>اسم الدور</th>
                        <th>عدد المستخدمين</th>
                        <th>النسبة من الإجمالي</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roleCounts as $role)
                    <tr>
                        <td><strong>{{ $role['name'] }}</strong></td>
                        <td>{{ number_format($role['count']) }}</td>
                        <td>
                            <div class="progress-wrapper" style="display: flex; align-items: center; gap: 10px;">
                                <div class="progress" style="flex: 1; height: 8px; background: #eee; border-radius: 4px; overflow: hidden;">
                                    @php $percent = $stats['total_users'] > 0 ? ($role['count'] / $stats['total_users'] * 100) : 0; @endphp
                                    <div class="progress-bar" style="width: {{ $percent }}%; height: 100%; background: #3b82f6;"></div>
                                </div>
                                <span class="text-xs">{{ round($percent, 1) }}%</span>
                            </div>
                        </td>
                        <td><span class="status-badge status-success">مفعل</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
