<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingsIndex extends Component
{
    use WithFileUploads;

    // Tab Navigation
    public $activeTab = 'general';

    // Header Settings
    public $header_subtitle = 'نظام إدارة المدارس';
    public $logo_icon = 'fas fa-graduation-cap';
    public $logo_image;
    public $current_logo_image;

    // General Settings
    public $school_name = 'نظام مدرستي المتكامل';
    public $admin_email = 'admin@school.com';
    public $language = 'ar';
    public $timezone = 'Africa/Cairo';
    public $theme = 'light';
    public $font_size = 'medium';
    public $email_notifications = true;
    public $push_notifications = true;

    protected $rules = [
        'header_subtitle' => 'required|string|max:255',
        'logo_icon' => 'required|string|max:255',
        'logo_image' => 'nullable|file|max:2048|mimes:webp',
        'school_name' => 'required|string|max:255',
        'admin_email' => 'required|email|max:255',
        'language' => 'required|string',
        'timezone' => 'required|string',
        'theme' => 'required|string',
        'font_size' => 'required|string',
    ];

    public function mount()
    {
        // Load settings from database
        $this->header_subtitle = Setting::get('header_subtitle', 'نظام إدارة المدارس');
        $this->logo_icon = Setting::get('logo_icon', 'fas fa-graduation-cap');
        $this->current_logo_image = Setting::get('logo_image');
        $this->school_name = Setting::get('school_name', 'نظام مدرستي المتكامل');
        $this->admin_email = Setting::get('admin_email', 'admin@school.com');
        $this->language = Setting::get('language', 'ar');
        $this->timezone = Setting::get('timezone', 'Africa/Cairo');
        $this->theme = Setting::get('theme', 'light');
        $this->font_size = Setting::get('font_size', 'medium');
        $this->email_notifications = (bool) Setting::get('email_notifications', true);
        $this->push_notifications = (bool) Setting::get('push_notifications', true);
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function updatedLogoImage()
    {
        $this->validate([
            'logo_image' => 'file|max:2048|mimes:webp',
        ]);
    }

    public function save()
    {
        if (!auth()->user()->can('settings.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل إعدادات النظام.');
            return;
        }
        $this->validate();

        // Handle logo image upload
        if ($this->logo_image) {
            // Delete old image if exists
            if ($this->current_logo_image) {
                Storage::disk('public')->delete($this->current_logo_image);
            }
            // Store new image with custom name
            $filename = 'logo-' . time() . '.webp';
            $path = $this->logo_image->storeAs('logos', $filename, 'public');
            Setting::set('logo_image', $path);
            $this->current_logo_image = $path;
            $this->logo_image = null;
        }

        // Save settings to database
        Setting::set('header_subtitle', $this->header_subtitle);
        Setting::set('logo_icon', $this->logo_icon);
        Setting::set('school_name', $this->school_name);
        Setting::set('admin_email', $this->admin_email);
        Setting::set('language', $this->language);
        Setting::set('timezone', $this->timezone);
        Setting::set('theme', $this->theme);
        Setting::set('font_size', $this->font_size);
        Setting::set('email_notifications', $this->email_notifications ? '1' : '0');
        Setting::set('push_notifications', $this->push_notifications ? '1' : '0');
        
        session()->flash('success', 'تم حفظ الإعدادات بنجاح');
    }

    public function removeLogoImage()
    {
        if ($this->current_logo_image) {
            Storage::disk('public')->delete($this->current_logo_image);
            Setting::set('logo_image', null);
            $this->current_logo_image = null;
        }
    }

    public function fixStorageLink()
    {
        if (!auth()->user()->can('settings.edit')) {
            session()->flash('error', 'عذراً، لا تملك الصلاحية لتعديل إعدادات النظام.');
            return;
        }

        try {
            $targetPath = storage_path('app/public');
            $linkPath = public_path('storage');
            
            // Check if link already exists
            if (is_link($linkPath)) {
                unlink($linkPath);
            } elseif (is_dir($linkPath)) {
                // Remove existing directory
                $this->deleteDirectory($linkPath);
            }
            
            // Create symbolic link
            if (PHP_OS_FAMILY === 'Windows') {
                // Windows requires special handling
                $targetPath = str_replace('/', '\\', $targetPath);
                $linkPath = str_replace('/', '\\', $linkPath);
                exec("mklink /J \"{$linkPath}\" \"{$targetPath}\"");
            } else {
                symlink($targetPath, $linkPath);
            }
            
            session()->flash('success', 'تم إنشاء الرابط الرمزي بنجاح. الملفات الآن متاحة بشكل صحيح.');
        } catch (\Exception $e) {
            session()->flash('error', 'حدث خطأ أثناء إنشاء الرابط الرمزي: ' . $e->getMessage());
        }
    }

    private function deleteDirectory($dir)
    {
        if (!is_dir($dir)) {
            return;
        }
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = "$dir/$file";
            is_dir($path) ? $this->deleteDirectory($path) : unlink($path);
        }
        rmdir($dir);
    }

    public function render()
    {
        return view('livewire.UserManagement.settings-index');
    }
}
