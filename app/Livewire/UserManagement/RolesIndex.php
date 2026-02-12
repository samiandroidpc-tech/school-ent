<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class RolesIndex extends Component
{
    use WithPagination;
    
    public $search = '';
    public $perPage = 10;
    
    // Properties for creating/editing roles
    public $roleId;
    public $name = '';
    public $order = 0;
    public $showRoleModal = false;
    public $isEditMode = false;
    public $roleIdToDelete = null;

    protected $rules = [
        'name' => 'required|string|max:255|unique:roles,name',
        'order' => 'required|integer|min:0',
    ];

    public function createRole()
    {
        if (!auth()->user()->can('roles.create')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لإضافة أدوار جديدة.');
            return;
        }
        $this->reset(['name', 'roleId', 'isEditMode', 'order']);
        $this->showRoleModal = true;
    }

    public function editRole($id)
    {
        if (!auth()->user()->can('roles.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل الأدوار.');
            return;
        }
        $role = Role::findOrFail($id);
        $this->roleId = $id;
        $this->name = $role->name;
        $this->order = $role->order ?? 0;
        $this->isEditMode = true;
        $this->showRoleModal = true;
    }

    public function saveRole()
    {
        if ($this->isEditMode) {
            if (!auth()->user()->can('roles.edit')) {
                session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل الأدوار.');
                return;
            }
        } else {
            if (!auth()->user()->can('roles.create')) {
                session()->flash('error', 'عذراً، لا تملك الصلاحية لإضافة أدوار جديدة.');
                return;
            }
        }

        $rules = $this->rules;
        if ($this->isEditMode) {
            $rules['name'] = 'required|string|max:255|unique:roles,name,' . $this->roleId;
        }

        $this->validate($rules);

        if ($this->isEditMode) {
            $role = Role::findOrFail($this->roleId);
            $role->update([
                'name' => $this->name,
                'order' => $this->order
            ]);
            session()->flash('success', 'تم تحديث الدور بنجاح');
        } else {
            Role::create([
                'name' => $this->name,
                'order' => $this->order
            ]);
            session()->flash('success', 'تم إضافة الدور بنجاح');
        }

        $this->showRoleModal = false;
        $this->reset(['name', 'roleId', 'isEditMode', 'order']);
    }

    public function confirmDeleteRole($id)
    {
        $this->roleIdToDelete = $id;
    }

    public function deleteRole()
    {
        if (!auth()->user()->can('roles.delete')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لحذف الأدوار.');
            return;
        }

        if ($this->roleIdToDelete) {
            $role = Role::findOrFail($this->roleIdToDelete);
            if ($role->users()->count() > 0) {
                $this->roleIdToDelete = null;
                session()->flash('error', 'لا يمكن حذف الدور لأنه مرتبط بمستخدمين');
                return;
            }
            $role->delete();
            $this->roleIdToDelete = null;
            session()->flash('success', 'تم حذف الدور بنجاح');
        }
    }

    public function getRolesProperty()
    {
        return Role::query()
            ->withCount('permissions')
            ->withCount('users')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.UserManagement.roles-index', [
            'roles' => $this->roles
        ])->layout('layouts.app');
    }
}
