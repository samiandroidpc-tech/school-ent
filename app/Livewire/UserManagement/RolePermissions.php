<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissions extends Component
{
    public $role;
    public $selectedPermissions = [];
    public $activeTab = 'users';

    public function mount($id)
    {
        $this->role = Role::findOrFail($id);
        $this->selectedPermissions = $this->role->permissions->pluck('name')->toArray();
    }

    public function save()
    {
        if (!auth()->user()->can('roles.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل صلاحيات الأدوار.');
            return;
        }
        $this->role->syncPermissions($this->selectedPermissions);
        session()->flash('success', 'تم تحديث صلاحيات الدور بنجاح');
        return redirect()->to('/users/roles');
    }

    public function getPermissionsProperty()
    {
        return Permission::all()->map(function($permission) {
            $permission->label = $this->getPermissionLabel($permission->name);
            return $permission;
        })->groupBy(function($permission) {
            return explode('.', $permission->name)[0];
        });
    }

    private function getPermissionLabel($name)
    {
        $map = [
            // Users
            'users.view' => 'عرض المستخدمين',
            'users.create' => 'إضافة مستخدم',
            'users.edit' => 'تعديل مستخدم',
            'users.delete' => 'حذف مستخدم',
            
            // Roles
            'roles.view' => 'عرض الأدوار والصلاحيات',
            'roles.create' => 'إضافة دور جديد',
            'roles.edit' => 'تعديل دور',
            'roles.delete' => 'حذف دور',

            // Schools
            'schools.view' => 'عرض الفروع/المدارس',
            'schools.create' => 'إضافة فرع',
            'schools.edit' => 'تعديل فرع',
            'schools.delete' => 'حذف فرع',

            // Students
            'students.view' => 'عرض بيانات الطلاب',
            'students.create' => 'إضافة طالب',
            'students.edit' => 'تعديل طالب',
            'students.delete' => 'حذف طالب',

            // Submissions
            'submissions.view' => 'عرض قائمة الطلبات',
            'submissions.create' => 'تقديم طلب جديد',
            'submissions.edit' => 'تعديل بيانات طلب',
            'submissions.delete' => 'حذف طلب',
            'submissions.tabs.re-interview' => 'رؤية تاب: إعادة مقابلة',
            'submissions.tabs.waiting' => 'رؤية تاب: قائمة الانتظار',
            'submissions.tabs.interview' => 'رؤية تاب: المقابلات',
            'submissions.tabs.review' => 'رؤية تاب: المراجعة',
            'submissions.tabs.accreditation' => 'رؤية تاب: الاعتماد',
            'submissions.tabs.accepted' => 'رؤية تاب: المقبولين',
            'submissions.tabs.rejected' => 'رؤية تاب: استنفاذ المحاولات',
            'submissions.move.re-interview' => 'نقل الطالب إلى: إعادة مقابلة',
            'submissions.move.waiting' => 'نقل الطالب إلى: قائمة الانتظار',
            'submissions.move.interview' => 'نقل الطالب إلى: المقابلات',
            'submissions.move.review' => 'نقل الطالب إلى: المراجعة',
            'submissions.move.accreditation' => 'نقل الطالب إلى: الاعتماد',
            'submissions.move.accepted' => 'نقل الطالب إلى: قبول الطالب',
            'submissions.move.rejected' => 'نقل الطالب إلى: استنفاذ المحاولات',

            // Grades
            'grades.view' => 'عرض المراحل الدراسية',
            'grades.create' => 'إضافة مرحلة',
            'grades.edit' => 'تعديل مرحلة',
            'grades.delete' => 'حذف مرحلة',

            // Others
            'settings.view' => 'عرض الإعدادات',
            'settings.edit' => 'تعديل الإعدادات',
            'instructions.view' => 'عرض التعليمات',
            'instructions.edit' => 'تعديل التعليمات',
            'reports.view' => 'عرض التقارير',
            'reports.export' => 'تصدير التقارير',
        ];

        return $map[$name] ?? $name;
    }

    public function getGroupLabel($group)
    {
        $groups = [
            'users' => ['label' => 'إدارة المستخدمين', 'icon' => 'fas fa-users-cog'],
            'roles' => ['label' => 'الأدوار والصلاحيات', 'icon' => 'fas fa-shield-alt'],
            'schools' => ['label' => 'إدارة الفروع', 'icon' => 'fas fa-school'],
            'students' => ['label' => 'بيانات الطلاب', 'icon' => 'fas fa-user-graduate'],
            'submissions' => ['label' => 'طلبات الالتحاق', 'icon' => 'fas fa-file-signature'],
            'grades' => ['label' => 'المراحل الدراسية', 'icon' => 'fas fa-layer-group'],
            'settings' => ['label' => 'إعدادات النظام', 'icon' => 'fas fa-cogs'],
            'instructions' => ['label' => 'التعليمات والإرشادات', 'icon' => 'fas fa-info-circle'],
            'reports' => ['label' => 'التقارير والإحصائيات', 'icon' => 'fas fa-chart-pie'],
        ];

        return $groups[$group] ?? ['label' => $group, 'icon' => 'fas fa-folder'];
    }

    public function toggleGroup($group)
    {
        $groupPermissions = $this->permissions[$group]->pluck('name')->toArray();
        $allSelected = collect($groupPermissions)->every(fn($p) => in_array($p, $this->selectedPermissions));

        if ($allSelected) {
            $this->selectedPermissions = array_diff($this->selectedPermissions, $groupPermissions);
        } else {
            $this->selectedPermissions = array_unique(array_merge($this->selectedPermissions, $groupPermissions));
        }
    }

    public function render()
    {
        return view('livewire.UserManagement.role-permissions', [
            'allPermissions' => $this->permissions
        ])->layout('layouts.app');
    }
}
