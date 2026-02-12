<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UsersIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $role = '';
    public $userIdToDelete = null;

    protected $queryString = ['search', 'role'];

    public function getUsersProperty()
    {
        return User::query()
            ->with('roles')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('username', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->role, function ($query) {
                $query->role($this->role);
            })
            ->paginate(10);
    }

    public function getRolesProperty()
    {
        return Role::all();
    }

    public function confirmDelete($id)
    {
        $this->userIdToDelete = $id;
    }

    public function deleteUser()
    {
        if (!auth()->user()->can('users.delete')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لحذف المستخدمين.');
            return;
        }

        if ($this->userIdToDelete) {
            $user = User::findOrFail($this->userIdToDelete);
            $user->delete();
            $this->userIdToDelete = null;
            session()->flash('success', 'تم حذف المستخدم بنجاح');
        }
    }

    public function render()
    {
        return view('livewire.UserManagement.users-index', [
            'users' => $this->users,
            'roles' => Role::all()
        ]);
    }
}
