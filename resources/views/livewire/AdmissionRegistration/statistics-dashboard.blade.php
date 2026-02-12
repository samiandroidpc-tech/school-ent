<div wire:poll.30s 
     x-data="{ showGuidance: false }" 
     x-init="initStatisticsCharts(@js($chartData))"
     x-on:stats-updated.window="updateStatisticsCharts($event.detail.chartData)">
    <div class="page-header">
        <div class="page-header-info">
            <h2>{{ $isSchoolStats ? 'إحصائيات المدارس' : 'إحصائيات القبول والتسجيل' }}</h2>
            <p class="text-muted">{{ $isSchoolStats ? 'نظرة عامة على توزيع الطلبات والحالات حسب المدرسة' : 'نظرة عامة على طلبات التحاق الطلاب وتوزيع الحالات' }}</p>
        </div>
        <div class="page-header-actions">
            <button class="btn btn-secondary" @click="showGuidance = !showGuidance">
                <i class="fas fa-lightbulb"></i> <span x-text="showGuidance ? 'إخفاء الإرشادات' : 'إرشادات الصفحة'"></span>
            </button>
            @can('submissions.create')
            <a href="{{ url('/students/submissions/create') }}" class="btn"><i class="fas fa-plus"></i> إضافة طلب جديد</a>
            @endcan
        </div>
    </div>

    <div class="filters-section mb-4">
        <div class="filters-grid">
            <div class="filter-group">
                <label>المدرسة</label>
                <select wire:model.live="schoolId" class="elegant-select">
                    <option value="">جميع المدارس</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->id }}">{{ $school->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>من تاريخ</label>
                <input type="date" wire:model.live="fromDate" class="elegant-input">
            </div>
            <div class="filter-group">
                <label>إلى تاريخ</label>
                <input type="date" wire:model.live="toDate" class="elegant-input">
            </div>
            <div class="filter-actions">
                <button type="button" wire:click="resetFilters" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> إعادة تعيين</button>
            </div>
        </div>
    </div>

    <div class="guidance-panel" x-show="showGuidance" x-transition style="display: none;">
        <div class="guidance-header">
            <h3><i class="fas fa-chart-bar"></i> دليل تحليل المؤشرات الرقمية</h3>
            <button class="btn-icon" @click="showGuidance = false"><i class="fas fa-times"></i></button>
        </div>
        <div class="guidance-body">
            <div class="guidance-grid">
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-chart-pie"></i></div>
                    <h4>توزيع الحالات</h4>
                    <p>يوضح الرسم الدائري نسبة كل حالة (مقبول، انتظار، إلخ) من إجمالي الطلبات، مما يساعد في رصد كفاءة سير العمل.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-chart-line"></i></div>
                    <h4>نمو الطلبات</h4>
                    <p>الرسم البياني الخطي يراقب حجم التقديم اليومي؛ الارتفاع المفاجئ قد يتطلب زيادة موارد المراجعة والمقابلات.</p>
                </div>
                <div class="instruction-card">
                    <div class="instruction-icon"><i class="fas fa-dollar-sign"></i></div>
                    <h4>المؤشرات المالية</h4>
                    <p>تتابع الرسوم المحصلة فعلياً مقابل الطلاب المقبولين، وهي مؤشر حيوي لمدى جدية الالتحاق النهائي بالمدرسة.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Row 1: General & Start of Flow -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary"><i class="fas fa-users"></i></div>
            <div class="stat-info"><p>اجمالي الطلبات</p><h3>{{ number_format($stats['total']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-violet"><i class="fas fa-bolt"></i></div>
            <div class="stat-info"><p>طلبات اليوم</p><h3>{{ number_format($stats['today']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-warning"><i class="fas fa-clock"></i></div>
            <div class="stat-info"><p>قائمة الانتظار</p><h3>{{ number_format($stats['waiting']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-cyan"><i class="fas fa-undo"></i></div>
            <div class="stat-info"><p>اعادة المقابلة</p><h3>{{ number_format($stats['re_interview']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-info"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-info"><p>المقابلة</p><h3>{{ number_format($stats['interview']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-sky"><i class="fas fa-search"></i></div>
            <div class="stat-info"><p>المراجعة</p><h3>{{ number_format($stats['review']) }}</h3></div>
        </div>
    </div>

    <!-- Stats Row 2: Completion & Financial -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon stat-icon-indigo"><i class="fas fa-certificate"></i></div>
            <div class="stat-info"><p>الاعتماد</p><h3>{{ number_format($stats['accreditation']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-success"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info"><p>المقبولين</p><h3>{{ number_format($stats['accepted']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-emerald"><i class="fas fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><p>تم تحصيل الرسوم</p><h3>{{ number_format($stats['accepted_paid']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-rose"><i class="fas fa-hand-holding-dollar"></i></div>
            <div class="stat-info"><p>لم يتم التحصيل</p><h3>{{ number_format($stats['accepted_pending']) }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-danger"><i class="fas fa-times-circle"></i></div>
            <div class="stat-info"><p>استنفاذ المحاولات</p><h3>{{ number_format($stats['rejected']) }}</h3></div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="dashboard-grid">
        <div class="card" wire:ignore>
            <div class="card-header"><h3><i class="fas fa-chart-line"></i> نمو الطلبات (آخر 14 يوم)</h3></div>
            <div class="chart-container"><canvas id="timelineChart"></canvas></div>
        </div>
        <div class="card" wire:ignore>
            <div class="card-header"><h3><i class="fas fa-chart-pie"></i> توزيع حالات الطلبات</h3></div>
            <div class="chart-container"><canvas id="statusChart"></canvas></div>
        </div>
    </div>

    <!-- Charts Row 2 - School Chart Full Width -->
    <div class="dashboard-full-grid">
        <div class="card" wire:ignore>
            <div class="card-header"><h3><i class="fas fa-school"></i> الطلبات حسب المدرسة</h3></div>
            <div class="chart-container"><canvas id="schoolChart"></canvas></div>
        </div>
    </div>

    <style>
        .elegant-select {
            display: inline-block;
            width: auto;
            min-width: 200px;
            padding: 0.4rem 2rem 0.4rem 1rem;
            font-size: 0.85rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 0.5rem center;
            background-size: 1rem;
        }
        .elegant-select:hover {
            border-color: #cbd5e1;
            background-color: #ffffff;
        }
        .elegant-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .elegant-input {
            padding: 0.4rem 0.75rem;
            font-size: 0.85rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            color: #334155;
            transition: all 0.2s;
        }
        .elegant-input:hover {
            border-color: #cbd5e1;
            background-color: #ffffff;
        }
        .elegant-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        [dir="rtl"] .elegant-select {
            padding: 0.4rem 1rem 0.4rem 2rem;
            background-position: left 0.5rem center;
        }
    </style>

    <!-- Charts Row 3 -->
    <div class="dashboard-secondary-grid">
        <div class="card" wire:ignore>
            <div class="card-header"><h3><i class="fas fa-graduation-cap"></i> الطلبات حسب المرحلة</h3></div>
            <div class="chart-container"><canvas id="gradeChart"></canvas></div>
        </div>
        <div class="card" wire:ignore>
            <div class="card-header"><h3><i class="fas fa-layer-group"></i> توزيع مراحل التقديم</h3></div>
            <div class="chart-container"><canvas id="stageChart"></canvas></div>
        </div>
        <div class="card" wire:ignore>
            <div class="card-header"><h3><i class="fas fa-money-bill-wave"></i> حالة تحصيل الرسوم</h3></div>
            <div class="chart-container"><canvas id="paymentChart"></canvas></div>
        </div>
    </div>
</div>
