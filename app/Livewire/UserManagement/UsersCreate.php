<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsersCreate extends Component
{
    public $name = '';
    public $email = '';
    public $username = '';
    public $password = '';
    public $password_confirmation = '';
    public $status = 'Active';
    public $selectedRoles = [];

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'status' => 'required|string|in:Active,Inactive',
            'selectedRoles' => 'required|array|min:1',
        ];
    }

    protected $validationAttributes = [
        'name' => 'اسم المستخدم',
        'email' => 'البريد الإلكتروني',
        'username' => 'اسم الدخول',
        'password' => 'كلمة المرور',
        'status' => 'الحالة',
        'selectedRoles' => 'الأدوار',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        if (!auth()->user()->can('users.create')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لإنشاء مستخدمين جدد.');
            return;
        }
        $validatedData = $this->validate();

        // Determine user_type based on roles
        $userType = !empty($this->selectedRoles) ? $this->selectedRoles[0] : 'User';
        if (in_array('Super Admin', $this->selectedRoles)) {
            $userType = 'Super Admin';
        }

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'username' => $validatedData['username'],
            'password' => Hash::make($validatedData['password']),
            'user_type' => $userType,
            'status' => $validatedData['status'],
        ]);

        $user->syncRoles($validatedData['selectedRoles']);

        session()->flash('success', 'تم إنشاء المستخدم بنجاح');

        redirect()->to('/users');
    }

    public function render()
    {
        return view('livewire.UserManagement.users-create', [
            'roles' => Role::all()
        ]);
    }
}
