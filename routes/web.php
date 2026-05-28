<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\FeePaymentController;
use App\Http\Controllers\FeeReceiptController;
use App\Http\Controllers\GradeSheetController;
use App\Http\Controllers\SuperAdminDashboardController;
use App\Http\Controllers\SuperAdminSchoolController;
use App\Http\Controllers\SuperAdminUserController;
use App\Http\Controllers\TeacherPortalController;
use App\Http\Controllers\UserPasswordController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\ParentDashboardController;
use App\Http\Controllers\RegistrarDashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentWebhookController;
use App\Models\School;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

// Super Admin Authentication Routes
Route::get('/super-admin/login', [App\Http\Controllers\Auth\SuperAdminAuthController::class, 'showLogin'])->name('super-admin.login');
Route::post('/super-admin/login', [App\Http\Controllers\Auth\SuperAdminAuthController::class, 'login'])->name('super-admin.login.post');

Route::middleware(['super-admin-auth', 'super-admin-only'])->group(function () {
    Route::post('/super-admin/logout', [App\Http\Controllers\Auth\SuperAdminAuthController::class, 'logout'])->name('super-admin.logout');
});

// Super Admin Dashboard & School Management
Route::middleware(['super-admin-auth', 'verified', 'super-admin-only'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/schools', [App\Http\Controllers\SuperAdminController::class, 'listSchools'])->name('schools.index');
    Route::get('/schools/create', [App\Http\Controllers\SuperAdminController::class, 'createSchool'])->name('schools.create');
    Route::post('/schools', [App\Http\Controllers\SuperAdminController::class, 'storeSchool'])->name('schools.store');
    Route::get('/schools/{school}', [App\Http\Controllers\SuperAdminController::class, 'showSchool'])->name('schools.show');
    Route::get('/schools/{school}/edit', [App\Http\Controllers\SuperAdminController::class, 'editSchool'])->name('schools.edit');
    Route::patch('/schools/{school}', [App\Http\Controllers\SuperAdminController::class, 'updateSchool'])->name('schools.update');
    Route::get('/schools/{school}/delete', [App\Http\Controllers\SuperAdminController::class, 'deleteSchool'])->name('schools.delete');
    Route::delete('/schools/{school}', [App\Http\Controllers\SuperAdminController::class, 'destroySchool'])->name('schools.destroy');
    Route::patch('/schools/{school}/toggle-status', [App\Http\Controllers\SuperAdminController::class, 'toggleSchoolStatus'])->name('schools.toggle-status');
    Route::get('/schools/{school}/users', [App\Http\Controllers\SuperAdminController::class, 'manageUsers'])->name('schools.users');
    Route::get('/schools/{school}/users/create', [App\Http\Controllers\SuperAdminController::class, 'createUser'])->name('schools.users.create');
    Route::post('/schools/{school}/users', [App\Http\Controllers\SuperAdminController::class, 'storeUser'])->name('schools.users.store');
    Route::patch('/users/{user}/deactivate', [App\Http\Controllers\SuperAdminController::class, 'deactivateUser'])->name('users.deactivate');
    Route::patch('/users/{user}/reactivate', [App\Http\Controllers\SuperAdminController::class, 'reactivateUser'])->name('users.reactivate');
});

// School Admin Dashboard & User Management
Route::middleware(['auth', 'verified', 'school.context', 'school-admin-only'])->prefix('school-admin')->name('school-admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\SchoolAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [App\Http\Controllers\SchoolAdminController::class, 'listUsers'])->name('users.index');
        Route::get('/users/create', [App\Http\Controllers\SchoolAdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [App\Http\Controllers\SchoolAdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}', [App\Http\Controllers\SchoolAdminController::class, 'showUser'])->name('users.show');
        Route::get('/users/{user}/edit', [App\Http\Controllers\SchoolAdminController::class, 'editUser'])->name('users.edit');
        Route::patch('/users/{user}', [App\Http\Controllers\SchoolAdminController::class, 'updateUser'])->name('users.update');
        Route::patch('/users/{user}/deactivate', [App\Http\Controllers\SchoolAdminController::class, 'deactivateUser'])->name('users.deactivate');
        Route::patch('/users/{user}/reactivate', [App\Http\Controllers\SchoolAdminController::class, 'reactivateUser'])->name('users.reactivate');
        Route::get('/users/{user}/reset-password', [App\Http\Controllers\SchoolAdminController::class, 'resetPassword'])->name('users.reset-password');
        Route::patch('/users/{user}/reset-password', [App\Http\Controllers\SchoolAdminController::class, 'storePassword'])->name('users.reset-password.store');
        Route::get('/staff', [App\Http\Controllers\SchoolAdminController::class, 'listStaff'])->name('staff.index');
        Route::get('/staff/create', [App\Http\Controllers\SchoolAdminController::class, 'createStaff'])->name('staff.create');
        Route::post('/staff', [App\Http\Controllers\SchoolAdminController::class, 'storeStaff'])->name('staff.store');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified', 'school.active'])->name('dashboard');

Route::get('/student/dashboard', StudentDashboardController::class)
    ->middleware(['auth', 'verified', 'school.active', 'role:' . User::ROLE_STUDENT])
    ->name('student.dashboard');

Route::get('/parent/dashboard', ParentDashboardController::class)
    ->middleware(['auth', 'verified', 'school.active', 'role:' . User::ROLE_PARENT])
    ->name('parent.dashboard');

Route::get('/teacher/dashboard', TeacherPortalController::class)
    ->middleware(['auth', 'verified', 'school.active', 'role:' . User::ROLE_TEACHER])
    ->name('teacher.dashboard');

Route::get('/registrar/dashboard', RegistrarDashboardController::class)
    ->middleware(['auth', 'verified', 'school.active', 'role:' . User::ROLE_REGISTRAR])
    ->name('registrar.dashboard');

Route::middleware(['super-admin-auth', 'verified', 'super-admin-only'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {
        // This is now handled above but keeping legacy route for compatibility
        Route::patch('/users/{user}/role', [App\Http\Controllers\SuperAdminUserController::class, 'updateRole'])->name('users.role.update');
        Route::patch('/schools/{school}/suspend', [App\Http\Controllers\SuperAdminSchoolController::class, 'suspend'])->name('schools.suspend');
        Route::post('/schools/{school}/message', [App\Http\Controllers\SuperAdminSchoolController::class, 'message'])->name('schools.message');
    });

Route::middleware(['auth', 'school.active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('students', StudentController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('classes', SchoolClassController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('attendances', AttendanceController::class);
    Route::resource('exams', ExamController::class);
    Route::resource('results', ResultController::class)->middleware('package:' . School::FEATURE_RESULTS);
    Route::resource('fee-payments', FeePaymentController::class)->middleware('package:' . School::FEATURE_FEES);
    Route::get('students/{student}/grade-sheet', [GradeSheetController::class, 'show'])->middleware('package:' . School::FEATURE_RESULTS)->name('students.grade-sheet');
    Route::get('fee-payments/{feePayment}/receipt', [FeeReceiptController::class, 'show'])->middleware('package:' . School::FEATURE_FEES)->name('fee-payments.receipt');
    Route::patch('users/{user}/reset-password', [UserPasswordController::class, 'reset'])->name('users.password.reset');

    Route::get('audit-logs', [AuditLogController::class, 'index'])->middleware('role:' . User::ROLE_ADMIN . ',' . User::ROLE_PRINCIPAL . ',' . User::ROLE_REGISTRAR)->name('audit-logs.index');
    Route::get('audit-logs/{auditLog}', [AuditLogController::class, 'show'])->middleware('role:' . User::ROLE_ADMIN . ',' . User::ROLE_PRINCIPAL . ',' . User::ROLE_REGISTRAR)->name('audit-logs.show');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/preferences', [NotificationController::class, 'preferences'])->name('notifications.preferences');
    Route::patch('notifications/preferences', [NotificationController::class, 'updatePreferences'])->name('notifications.preferences.update');
});

// Payment webhooks (outside auth middleware)
Route::post('payments/webhook/{provider}', [PaymentWebhookController::class, 'webhook'])->name('payments.webhook');

require __DIR__ . '/auth.php';
