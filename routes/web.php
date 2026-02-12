<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;
use Laravel\Fortify\Http\Controllers\NewPasswordController;

use App\Livewire\AdmissionRegistration\StatisticsDashboard;
use App\Livewire\AdmissionRegistration\SchoolStudents;
use App\Livewire\AdmissionRegistration\SubmissionsIndex;
use App\Livewire\AdmissionRegistration\CreateSubmission;
use App\Livewire\AdmissionRegistration\AdmissionReview;
use App\Livewire\SchoolManagement\SchoolsIndex;
use App\Livewire\SchoolManagement\SchoolsCreate;
use App\Livewire\SchoolManagement\SchoolsEdit;
use App\Livewire\SchoolManagement\SchoolsStatistics;
use App\Livewire\SchoolManagement\GradesIndex;
use App\Livewire\SchoolManagement\GradesCreate;
use App\Livewire\SchoolManagement\GradesEdit;
use App\Livewire\SchoolManagement\InstructionsIndex;
use App\Livewire\UserManagement\RolesIndex;
use App\Livewire\UserManagement\UsersIndex;
use App\Livewire\UserManagement\UsersCreate;
use App\Livewire\UserManagement\UsersEdit;
use App\Livewire\UserManagement\UsersStatistics;
use App\Livewire\UserManagement\SettingsIndex;
use App\Livewire\UserManagement\RolePermissions;
use App\Livewire\UserManagement\UserProfile;
use App\Http\Controllers\SchoolManagement\SchoolsController;
use App\Http\Controllers\AdmissionRegistration\AdmissionController;

// Authentication Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store']);

/* 
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [RegisteredUserController::class, 'store']);
 */

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->name('password.email');

Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->name('password.update');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/dashboard', StatisticsDashboard::class);

    // Students & Submissions - Accessible by anyone with the permission
    Route::middleware(['can:students.view'])->group(function () {
        Route::get('/students', SchoolStudents::class);
        Route::get('/students/statistics', StatisticsDashboard::class);

        // Grades (Semesters)
        Route::middleware(['can:grades.view'])->group(function () {
            Route::get('/students/semesters', GradesIndex::class)->name('grades.index');
            Route::get('/students/semesters/create', GradesCreate::class)->middleware('can:grades.create')->name('grades.create');
            Route::get('/students/semesters/{id}/edit', GradesEdit::class)->middleware('can:grades.edit')->name('grades.edit');
        });

        // Submissions (Admissions)
        Route::middleware(['can:submissions.view'])->group(function () {
            Route::get('/students/submissions', SubmissionsIndex::class);
            Route::get('/students/submissions/export', [AdmissionController::class, 'export']);
            Route::post('/students/submissions/import', [AdmissionController::class, 'import'])->middleware('can:submissions.create');
            Route::get('/students/submissions/create', CreateSubmission::class)->middleware('can:submissions.create');
            Route::get('/students/submissions/{id}/review', AdmissionReview::class);
            Route::delete('/students/submissions/{id}', [AdmissionController::class, 'destroy'])->middleware('can:submissions.delete');
        });
    });

    // Schools - Anyone with schools.view
    Route::middleware(['can:schools.view'])->group(function () {
        Route::get('/schools', SchoolsIndex::class)->name('schools.index');
        Route::get('/schools/export', [SchoolsController::class, 'export']);
        Route::post('/schools/import', [SchoolsController::class, 'import'])->middleware('can:schools.create');
        Route::get('/schools/create', SchoolsCreate::class)->middleware('can:schools.create')->name('schools.create');
        Route::get('/schools/{id}/edit', SchoolsEdit::class)->middleware('can:schools.edit')->name('schools.edit');
        Route::get('/schools/statistics', SchoolsStatistics::class)->name('schools.statistics');
    });

    // Users
    Route::middleware(['auth'])->group(function () {
        Route::get('/profile', UserProfile::class)->name('profile');
        Route::get('/profile/{id}', UserProfile::class)->name('profile.view');
        
        Route::middleware(['can:users.view'])->group(function () {
            Route::get('/users', UsersIndex::class)->name('users.index');
            Route::get('/users/create', UsersCreate::class)->middleware('can:users.create')->name('users.create');
            Route::get('/users/{id}/edit', UsersEdit::class)->middleware('can:users.edit')->name('users.edit');
            Route::get('/users/statistics', UsersStatistics::class)->name('users.statistics');
        });
    });

    // Roles
    Route::middleware(['can:roles.view'])->group(function () {
        Route::get('/users/roles', RolesIndex::class);
        Route::get('/users/roles/{id}/permissions', RolePermissions::class)->middleware('can:roles.edit')->name('roles.permissions');
    });

    // Settings - Anyone with settings.view
    Route::middleware(['can:settings.view'])->group(function () {
        Route::get('/settings', SettingsIndex::class)->name('settings.index');
    });

    // Instructions - Anyone with instructions.view
    Route::middleware(['can:instructions.view'])->group(function () {
        Route::get('/instructions', InstructionsIndex::class)->name('instructions.index');
    });
});
