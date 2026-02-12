/**
 * Main Application JS - Refactored for Livewire 3 & Alpine.js
 * Unified Sidebar, Navigation, Dropdowns, and Statistics logic
 */

// Global Sidebar and Navigation logic
function initNavigation() {
    // Navigation initialization logic handled by Alpine.js in Layout
}

// Global chart instances tracker
window.AppCharts = window.AppCharts || {
    instances: {},
    
    destroyAll: function() {
        Object.keys(this.instances).forEach(key => {
            if (this.instances[key]) {
                this.instances[key].destroy();
                delete this.instances[key];
            }
        });
    },

    destroy: function(id) {
        if (this.instances[id]) {
            this.instances[id].destroy();
            delete this.instances[id];
        }
    },

    getCommonConfig: function() {
        return {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { family: 'Cairo', size: 11 } }
                },
                datalabels: { display: false },
                tooltip: {
                    padding: 10,
                    bodyFont: { family: 'Cairo' },
                    titleFont: { family: 'Cairo', weight: 'bold' }
                }
            }
        };
    }
};

// Initialize on load and on Livewire navigation
document.addEventListener('DOMContentLoaded', initNavigation);
document.addEventListener('livewire:navigated', initNavigation);

// Unified Dropdown logic
window.addEventListener('click', function(e) {
    if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.remove('show'));
    }
    if (!e.target.closest('.user-dropdown')) {
        document.querySelectorAll('.user-dropdown-menu').forEach(menu => menu.classList.remove('show'));
    }
});

/**
 * Statistics Charts Management - Enhanced
 */
window.initStatisticsCharts = function(chartData) {
    if (typeof Chart === 'undefined') return;
    
    // Cleanup existing instances first
    window.AppCharts.destroyAll();

    const commonConfig = window.AppCharts.getCommonConfig();
    
    // Register Plugins
    try {
        if (typeof ChartDataLabels !== 'undefined' && !Chart.registry.getPlugin('datalabels')) {
            Chart.register(ChartDataLabels);
        }
    } catch (e) {}

    // 1. Timeline Chart
    const timelineCtx = document.getElementById('timelineChart');
    if (timelineCtx && chartData?.timeline) {
        window.AppCharts.instances.timeline = new Chart(timelineCtx, {
            type: 'line',
            data: {
                labels: chartData.timeline.labels || [],
                datasets: [{
                    label: 'عدد الطلبات',
                    data: chartData.timeline.data || [],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: commonConfig
        });
    }

    // 2. Status Chart
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx && chartData?.status) {
        window.AppCharts.instances.status = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: chartData.status.labels || [],
                datasets: [{
                    data: chartData.status.data || [],
                    backgroundColor: ['#06b6d4', '#f59e0b', '#8b5cf6', '#0ea5e9', '#10b981', '#ef4444']
                }]
            },
            options: commonConfig
        });
    }

    // 3. School Chart
    const schoolCtx = document.getElementById('schoolChart');
    if (schoolCtx && chartData?.schools?.datasets) {
        const schoolColors = ['#06b6d4', '#f59e0b', '#8b5cf6', '#0ea5e9', '#10b981', '#ef4444'];
        window.AppCharts.instances.school = new Chart(schoolCtx, {
            type: 'bar',
            data: {
                labels: chartData.schools.labels || [],
                datasets: chartData.schools.datasets.map((ds, i) => ({
                    label: ds.label,
                    data: ds.data || [],
                    backgroundColor: schoolColors[i % schoolColors.length]
                }))
            },
            options: {
                ...commonConfig,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }

    // 4. Grade Chart
    const gradeCtx = document.getElementById('gradeChart');
    if (gradeCtx && chartData?.grades) {
        window.AppCharts.instances.grade = new Chart(gradeCtx, {
            type: 'bar',
            data: {
                labels: chartData.grades.labels || [],
                datasets: [{
                    label: 'عدد الطلبات',
                    data: chartData.grades.data || [],
                    backgroundColor: '#10b981'
                }]
            },
            options: {
                ...commonConfig,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }

    // 5. Stage Chart
    const stageCtx = document.getElementById('stageChart');
    if (stageCtx && chartData?.stages) {
        window.AppCharts.instances.stage = new Chart(stageCtx, {
            type: 'pie',
            data: {
                labels: chartData.stages.labels || [],
                datasets: [{
                    data: chartData.stages.data || [],
                    backgroundColor: ['#3b82f6', '#6366f1', '#8b5cf6']
                }]
            },
            options: commonConfig
        });
    }

    // 6. Payment Chart
    const paymentCtx = document.getElementById('paymentChart');
    if (paymentCtx && chartData?.payment) {
        window.AppCharts.instances.payment = new Chart(paymentCtx, {
            type: 'pie',
            data: {
                labels: chartData.payment.labels || [],
                datasets: [{
                    data: chartData.payment.data || [],
                    backgroundColor: ['#10b981', '#f43f5e']
                }]
            },
            options: commonConfig
        });
    }
};

window.updateStatisticsCharts = function(data) {
    if (!data) return;
    const instances = window.AppCharts.instances;
    
    if (instances.timeline && data.timeline) {
        instances.timeline.data.labels = data.timeline.labels;
        instances.timeline.data.datasets[0].data = data.timeline.data;
        instances.timeline.update('none');
    }
    if (instances.status && data.status) {
        instances.status.data.labels = data.status.labels;
        instances.status.data.datasets[0].data = data.status.data;
        instances.status.update('none');
    }
    if (instances.school && data.schools) {
        instances.school.data.labels = data.schools.labels;
        data.schools.datasets.forEach((ds, i) => {
            if (instances.school.data.datasets[i]) {
                instances.school.data.datasets[i].data = ds.data;
            }
        });
        instances.school.update('none');
    }
    // ... other updates as needed
};

// Unified Chart Initialization for Users Statistics
window.initUserStatisticsCharts = function(chartData) {
    if (typeof Chart === 'undefined' || !chartData) return;
    
    window.AppCharts.destroyAll();
    const commonConfig = window.AppCharts.getCommonConfig();

    // Roles Chart
    const rolesCtx = document.getElementById('rolesChart');
    if (rolesCtx && chartData.roles) {
        window.AppCharts.instances.roles = new Chart(rolesCtx, {
            type: 'doughnut',
            data: {
                labels: chartData.roles.labels,
                datasets: [{
                    data: chartData.roles.data,
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#06b6d4']
                }]
            },
            options: commonConfig
        });
    }

    // Timeline Chart
    const usersTimelineCtx = document.getElementById('usersTimelineChart');
    if (usersTimelineCtx && chartData.timeline) {
        window.AppCharts.instances.usersTimeline = new Chart(usersTimelineCtx, {
            type: 'line',
            data: {
                labels: chartData.timeline.labels,
                datasets: [{
                    label: 'مستخدمين جدد',
                    data: chartData.timeline.data,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                ...commonConfig,
                plugins: { ...commonConfig.plugins, legend: { display: false } }
            }
        });
    }

    // School Distribution
    const usersSchoolCtx = document.getElementById('usersSchoolChart');
    if (usersSchoolCtx && chartData.schools) {
        window.AppCharts.instances.usersSchool = new Chart(usersSchoolCtx, {
            type: 'bar',
            data: {
                labels: chartData.schools.labels,
                datasets: [{
                    label: 'عدد المستخدمين',
                    data: chartData.schools.data,
                    backgroundColor: '#8b5cf6'
                }]
            },
            options: {
                ...commonConfig,
                plugins: { ...commonConfig.plugins, legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }
};

/**
 * Schools Statistics Initialization
 */
window.initSchoolStatisticsCharts = function(chartData) {
    if (typeof Chart === 'undefined' || !chartData) return;
    
    window.AppCharts.destroyAll();
    const commonConfig = window.AppCharts.getCommonConfig();

    const govCtx = document.getElementById('governorateChart');
    if (govCtx && chartData.governorates) {
        window.AppCharts.instances.governorate = new Chart(govCtx, {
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
                ...commonConfig,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }

    const typeCtx = document.getElementById('typeChart');
    if (typeCtx && chartData.types) {
        window.AppCharts.instances.type = new Chart(typeCtx, {
            type: 'pie',
            data: {
                labels: chartData.types.labels,
                datasets: [{
                    data: chartData.types.data,
                    backgroundColor: ['#10b981', '#f59e0b', '#8b5cf6']
                }]
            },
            options: commonConfig
        });
    }

    const activityCtx = document.getElementById('activityChart');
    if (activityCtx && chartData.activity) {
        window.AppCharts.instances.activity = new Chart(activityCtx, {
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
                ...commonConfig,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }
};

