<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsersEdit extends Component
{
    public $userId;
    public $user;
    public $name = '';
    public $email = '';
    public $username = '';
    public $password = '';
    public $password_confirmation = '';
    public $status = 'Active';
    public $selectedRoles = [];

    public function mount($id)
    {
        $this->userId = $id;
        $this->loadUser();
    }

    public function loadUser()
    {
        $this->user = User::with('roles')->findOrFail($this->userId);
        
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->username = $this->user->username;
        $this->status = $this->user->status;
        $this->selectedRoles = $this->user->roles->pluck('name')->toArray();
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->userId,
            'username' => 'required|string|max:255|unique:users,username,' . $this->userId,
            'status' => 'required|string|in:Active,Inactive',
            'selectedRoles' => 'required|array|min:1',
        ];
    }

    protected $validationAttributes = [
        'name' => 'اسم المستخدم',
        'email' => 'البريد الإلكتروني',
        'username' => 'اسم الدخول',
        'status' => 'الحالة',
        'selectedRoles' => 'الأدوار',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        if (!auth()->user()->can('users.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل بيانات المستخدم.');
            return;
        }
        $validatedData = $this->validate();

        // إعادة تحميل المستخدم للتأكد من الحصول على أحدث نسخة
        $user = User::findOrFail($this->userId);

        // Determine user_type based on roles
        $userType = !empty($this->selectedRoles) ? $this->selectedRoles[0] : 'User';
        if (in_array('Super Admin', $this->selectedRoles)) {
            $userType = 'Super Admin';
        }

        $updateData = [
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'username' => $validatedData['username'],
            'user_type' => $userType,
            'status' => $validatedData['status'],
        ];

        if (!empty($this->password)) {
            $this->validate([
                'password' => 'string|min:8|confirmed',
            ]);
            $updateData['password'] = Hash::make($this->password);
        }

        $user->update($updateData);

        $user->syncRoles($validatedData['selectedRoles']);

        session()->flash('success', 'تم تحديث المستخدم بنجاح');

        return redirect('/users');
    }

    public function render()
    {
        return view('livewire.UserManagement.users-edit', [
            'roles' => Role::all()
        ]);
    }
}
