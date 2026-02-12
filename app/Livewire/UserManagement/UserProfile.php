<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserProfile extends Component
{
    use WithFileUploads;

    public $user;
    public $userId;
    public $name = '';
    public $email = '';
    public $username = '';
    public $phone = '';
    public $bio = '';
    public $newAvatar;
    public $currentPassword = '';
    public $newPassword = '';
    public $newPasswordConfirmation = '';
    public $avatarVersion = 0;

    // Tabs
    public $activeTab = 'profile';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'username' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'bio' => 'nullable|string|max:1000',
        'newAvatar' => 'nullable|image|max:2048',
    ];

    protected $validationAttributes = [
        'name' => 'اسم المستخدم',
        'email' => 'البريد الإلكتروني',
        'username' => 'اسم الدخول',
        'phone' => 'رقم الهاتف',
        'bio' => 'النبذة الشخصية',
        'newAvatar' => 'الصورة الشخصية',
        'currentPassword' => 'كلمة المرور الحالية',
        'newPassword' => 'كلمة المرور الجديدة',
        'newPasswordConfirmation' => 'تأكيد كلمة المرور',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $this->userId = $id;
        } else {
            $this->userId = auth()->id();
        }
        
        $this->loadUser();
    }

    public function loadUser()
    {
        $this->user = User::with(['roles', 'school'])->findOrFail($this->userId);
        
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->username = $this->user->username;
        $this->phone = $this->user->phone ?? '';
        $this->bio = $this->user->bio ?? '';
        $this->avatarVersion = $this->user->updated_at ? $this->user->updated_at->timestamp : time();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function saveProfile()
    {
        // Validate profile fields first
        $profileData = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'username' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
        ]);

        // Handle avatar upload separately
        $updateData = $profileData;
        $avatarName = null;

        if ($this->newAvatar) {
            // Validate avatar - only allow webp and svg
            $this->validate([
                'newAvatar' => 'nullable|file|mimes:webp,svg|max:2048',
            ]);
            
            // Use public disk to make files accessible
            $disk = Storage::disk('public');
            
            // Ensure directory exists
            if (!$disk->exists('avatars')) {
                $disk->makeDirectory('avatars');
            }
            
            // Delete old avatar if exists
            if ($this->user->avatar && $disk->exists('avatars/' . $this->user->avatar)) {
                $disk->delete('avatars/' . $this->user->avatar);
            }
            
            // Store new avatar
            $avatarName = 'avatar_' . $this->user->id . '_' . time() . '.' . $this->newAvatar->getClientOriginalExtension();
            $this->newAvatar->storeAs('avatars', $avatarName, 'public');
            $updateData['avatar'] = $avatarName;
        }

        // Update user
        $this->user->update($updateData);

        // Reload user to refresh data
        $this->loadUser();

        // Increment avatar version to force cache refresh
        if ($avatarName) {
            $this->avatarVersion = time();
        }

        session()->flash('success', 'تم تحديث الملف الشخصي بنجاح');
        $this->reset(['newAvatar', 'currentPassword', 'newPassword', 'newPasswordConfirmation']);
    }

    public function changePassword()
    {
        $this->validate([
            'currentPassword' => 'required|string',
            'newPassword' => 'required|string|min:8',
            'newPasswordConfirmation' => 'required|string|same:newPassword',
        ]);

        if (!Hash::check($this->currentPassword, $this->user->password)) {
            $this->addError('currentPassword', 'كلمة المرور الحالية غير صحيحة');
            return;
        }

        $this->user->update([
            'password' => Hash::make($this->newPassword)
        ]);

        session()->flash('success', 'تم تغيير كلمة المرور بنجاح');
        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
    }

    public function render()
    {
        return view('livewire.UserManagement.user-profile', [
            'roles' => $this->user->roles,
            'permissions' => $this->user->getAllPermissions()->pluck('name'),
        ]);
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->user->avatar) {
            return Storage::url('avatars/' . $this->user->avatar);
        }
        
        // Return default avatar with initials
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->user->name) . '&background=random&color=fff&size=200';
    }
}
