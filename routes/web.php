<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\TaskController as TeacherTaskController;
use App\Http\Controllers\Teacher\StudentController as TeacherStudentController;
use App\Http\Controllers\Teacher\SubmissionController as TeacherSubmissionController;
use App\Http\Controllers\Teacher\EvaluationController as TeacherEvaluationController;
use App\Http\Controllers\Teacher\RankingController as TeacherRankingController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\TaskController as StudentTaskController;
use App\Http\Controllers\Student\SubmissionController as StudentSubmissionController;
use App\Http\Controllers\Student\ProgressController as StudentProgressController;
use App\Http\Controllers\Student\RankingController as StudentRankingController;
use App\Http\Controllers\Generic\DashboardController as GenericDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return redirect($user->getDashboardRoute());
    }
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('notifications', [NotificationController::class, 'page'])->name('notifications.index');
    Route::get('notifications/json', [NotificationController::class, 'index'])->name('notifications.json');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

// Admin routes — permission-based access
Route::middleware(['auth', 'menu.visible'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard')
        ->middleware(['permission:dashboard.view', 'own.dashboard']);
    Route::get('dashboard/chart-data', [AdminDashboardController::class, 'chartData'])->name('dashboard.chart-data')
        ->middleware('permission:dashboard.view');

    // Users
    Route::get('users', [UserController::class, 'index'])->name('users.index')
        ->middleware('permission:users.view');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create')
        ->middleware('permission:users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store')
        ->middleware('permission:users.create');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')
        ->middleware('permission:users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update')
        ->middleware('permission:users.edit');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy')
        ->middleware('permission:users.delete');

    // Roles
    Route::get('roles', [RoleController::class, 'index'])->name('roles.index')
        ->middleware('permission:roles.view');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create')
        ->middleware('permission:roles.create');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store')
        ->middleware('permission:roles.create');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')
        ->middleware('permission:roles.edit');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update')
        ->middleware('permission:roles.edit');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')
        ->middleware('permission:roles.delete');

    // Permissions
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index')
        ->middleware('permission:permissions.view');
    Route::post('permissions', [PermissionController::class, 'update'])->name('permissions.update')
        ->middleware('permission:permissions.manage');

    // Menus
    Route::get('menus', [MenuController::class, 'index'])->name('menus.index')
        ->middleware('permission:menus.view');
    Route::get('menus/create', [MenuController::class, 'create'])->name('menus.create')
        ->middleware('permission:menus.create');
    Route::post('menus', [MenuController::class, 'store'])->name('menus.store')
        ->middleware('permission:menus.create');
    Route::get('menus/{menu}/edit', [MenuController::class, 'edit'])->name('menus.edit')
        ->middleware('permission:menus.edit');
    Route::put('menus/{menu}', [MenuController::class, 'update'])->name('menus.update')
        ->middleware('permission:menus.edit');
    Route::delete('menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy')
        ->middleware('permission:menus.delete');
    Route::post('menus/{menu}/toggle', [MenuController::class, 'toggleVisibility'])->name('menus.toggle')
        ->middleware('permission:menus.manage_visibility');

    // Categories
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index')
        ->middleware('permission:categories.view');
    Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create')
        ->middleware('permission:categories.create');
    Route::post('categories', [CategoryController::class, 'store'])->name('categories.store')
        ->middleware('permission:categories.create');
    Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit')
        ->middleware('permission:categories.edit');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update')
        ->middleware('permission:categories.edit');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy')
        ->middleware('permission:categories.delete');

    // Levels
    Route::get('levels', [LevelController::class, 'index'])->name('levels.index')
        ->middleware('permission:levels.view');
    Route::get('levels/create', [LevelController::class, 'create'])->name('levels.create')
        ->middleware('permission:levels.manage');
    Route::post('levels', [LevelController::class, 'store'])->name('levels.store')
        ->middleware('permission:levels.manage');
    Route::get('levels/{level}/edit', [LevelController::class, 'edit'])->name('levels.edit')
        ->middleware('permission:levels.manage');
    Route::put('levels/{level}', [LevelController::class, 'update'])->name('levels.update')
        ->middleware('permission:levels.manage');
    Route::delete('levels/{level}', [LevelController::class, 'destroy'])->name('levels.destroy')
        ->middleware('permission:levels.manage');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index')
        ->middleware('permission:settings.view');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update')
        ->middleware('permission:settings.manage');
});

// Teacher routes — permission-based access
Route::middleware(['auth', 'menu.visible'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard')
        ->middleware(['permission:dashboard.view', 'own.dashboard']);
    Route::get('tasks', [TeacherTaskController::class, 'index'])->name('tasks.index')
        ->middleware('permission:tasks.view');
    Route::get('tasks/create', [TeacherTaskController::class, 'create'])->name('tasks.create')
        ->middleware('permission:tasks.create');
    Route::post('tasks', [TeacherTaskController::class, 'store'])->name('tasks.store')
        ->middleware('permission:tasks.create');
    Route::get('tasks/{task}', [TeacherTaskController::class, 'show'])->name('tasks.show')
        ->middleware('permission:tasks.view');
    Route::get('tasks/{task}/edit', [TeacherTaskController::class, 'edit'])->name('tasks.edit')
        ->middleware('permission:tasks.edit');
    Route::put('tasks/{task}', [TeacherTaskController::class, 'update'])->name('tasks.update')
        ->middleware('permission:tasks.edit');
    Route::delete('tasks/{task}', [TeacherTaskController::class, 'destroy'])->name('tasks.destroy')
        ->middleware('permission:tasks.delete');
    Route::get('students', [TeacherStudentController::class, 'index'])->name('students.index')
        ->middleware('permission:students.view');
    Route::get('students/{user}', [TeacherStudentController::class, 'show'])->name('students.show')
        ->middleware('permission:students.view');
    Route::get('submissions', [TeacherSubmissionController::class, 'index'])->name('submissions.index')
        ->middleware('permission:submissions.view');
    Route::get('submissions/{submission}', [TeacherSubmissionController::class, 'show'])->name('submissions.show')
        ->middleware('permission:submissions.view');
    Route::post('submissions/{submission}/evaluate', [TeacherEvaluationController::class, 'store'])->name('submissions.evaluate')
        ->middleware('permission:submissions.review');
    Route::get('ranking', [TeacherRankingController::class, 'index'])->name('ranking.index')
        ->middleware('permission:ranking.view');
    Route::post('tasks/{task}/comments', [CommentController::class, 'store'])->name('tasks.comments.store')
        ->middleware('permission:tasks.view');
    Route::delete('tasks/{task}/comments/{comment}', [CommentController::class, 'destroy'])->name('tasks.comments.destroy')
        ->middleware('permission:tasks.view');

    // Teacher users management routes
    Route::get('users', [UserController::class, 'index'])->name('users.index')
        ->middleware('permission:users.view');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create')
        ->middleware('permission:users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store')
        ->middleware('permission:users.create');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')
        ->middleware('permission:users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update')
        ->middleware('permission:users.edit');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy')
        ->middleware('permission:users.delete');
});

// Student routes — permission-based access
Route::middleware(['auth', 'menu.visible'])->prefix('student')->name('student.')->group(function () {
    Route::get('dashboard', [StudentDashboardController::class, 'index'])->name('dashboard')
        ->middleware(['permission:dashboard.view', 'own.dashboard']);
    Route::get('tasks', [StudentTaskController::class, 'index'])->name('tasks.index')
        ->middleware('permission:tasks.view');
    Route::get('tasks/{taskAssignment}', [StudentTaskController::class, 'show'])->name('tasks.show')
        ->middleware('permission:tasks.view');
    Route::post('tasks/{taskAssignment}/submit', [StudentSubmissionController::class, 'store'])->name('tasks.submit')
        ->middleware('permission:submissions.create');
    Route::get('submissions/{submission}', [StudentSubmissionController::class, 'show'])->name('submissions.show')
        ->middleware('permission:submissions.view');
    Route::get('progress', [StudentProgressController::class, 'index'])->name('progress.index')
        ->middleware('permission:ranking.view');
    Route::get('ranking', [StudentRankingController::class, 'index'])->name('ranking.index')
        ->middleware('permission:ranking.view');
    Route::post('tasks/{task}/comments', [CommentController::class, 'store'])->name('tasks.comments.store')
        ->middleware('permission:tasks.view');
    Route::delete('tasks/{task}/comments/{comment}', [CommentController::class, 'destroy'])->name('tasks.comments.destroy')
        ->middleware('permission:tasks.view');
});

// Generic dashboard route for custom roles
// This route is used as a fallback for any role that doesn't have a specific dashboard
Route::middleware(['auth', 'menu.visible'])->get('/generic/dashboard', [GenericDashboardController::class, 'index'])->name('generic.dashboard')
    ->middleware(['permission:dashboard.view', 'own.dashboard']);

// Chat API routes — used by floating chat widget
Route::middleware(['auth'])->prefix('chat')->name('chat.')->group(function () {
    Route::get('/conversations', [ChatController::class, 'conversations'])->name('conversations');
    Route::post('/conversations', [ChatController::class, 'storeConversation'])->name('conversations.store');
    Route::get('/conversations/{conversation}/messages', [ChatController::class, 'messages'])->name('messages.index');
    Route::post('/conversations/{conversation}/messages', [ChatController::class, 'sendMessage'])->name('messages.store')
        ->middleware('throttle:30,1');
    Route::post('/conversations/{conversation}/read', [ChatController::class, 'markAsRead'])->name('messages.markAsRead');
    Route::delete('/messages/{message}', [ChatController::class, 'destroyMessage'])->name('messages.destroy');
    Route::get('/messages/{message}/attachment', [ChatController::class, 'attachment'])->name('messages.attachment');
    Route::get('/search-users', [ChatController::class, 'searchUsers'])->name('search-users');
    Route::get('/unread-count', [ChatController::class, 'unreadCount'])->name('unread-count');
});

use Illuminate\Support\Facades\Artisan;

Route::get('/clear-everything', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return 'Semua cache berhasil dihapus!';
});
