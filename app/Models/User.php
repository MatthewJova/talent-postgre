<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'avatar',
        'bio',
        'status',
        'last_login_at',
        'student_code',
        'class_name',
        'teacher_code',
        'role_label',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tasksCreated(): HasMany
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function taskAssignments(): HasMany
    {
        return $this->hasMany(TaskAssignment::class, 'student_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'student_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'teacher_id');
    }

    public function expTransactions(): HasMany
    {
        return $this->hasMany(StudentExpTransaction::class, 'student_id');
    }

    public function achievements(): BelongsToMany
    {
        return $this->belongsToMany(Achievement::class, 'student_achievements', 'student_id', 'achievement_id')
            ->withPivot('earned_at')
            ->withTimestamps();
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function conversationParticipants(): HasMany
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants')
            ->withTimestamps();
    }

    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'menu_roles', 'role_id', 'menu_id');
    }

    public function getTotalExp(): int
    {
        return (int) $this->expTransactions()->sum('amount');
    }

    public function getCurrentLevel(): ?Level
    {
        $totalExp = $this->getTotalExp();
        return Level::where('required_exp', '<=', $totalExp)
            ->orderByDesc('required_exp')
            ->first();
    }

    public function getNextLevel(): ?Level
    {
        $currentLevel = $this->getCurrentLevel();
        if (!$currentLevel) {
            return Level::orderBy('required_exp')->first();
        }
        return Level::where('required_exp', '>', $currentLevel->required_exp)
            ->orderBy('required_exp')
            ->first();
    }

    public function getExpForNextLevel(): int
    {
        $nextLevel = $this->getNextLevel();
        if (!$nextLevel) return 0;
        $remaining = $nextLevel->required_exp - $this->getTotalExp();
        return max(0, $remaining);
    }

    public function getLevelProgress(): float
    {
        $currentLevel = $this->getCurrentLevel();
        $nextLevel = $this->getNextLevel();
        if (!$currentLevel || !$nextLevel) return 100.0;
        $currentExp = $this->getTotalExp() - $currentLevel->required_exp;
        $expNeeded = $nextLevel->required_exp - $currentLevel->required_exp;
        if ($expNeeded <= 0) return 100.0;
        return round(($currentExp / $expNeeded) * 100, 2);
    }

    /**
     * Get all level data in a single query set (reduces repeated queries).
     * Returns ['total_exp' => int, 'current_level' => Level|null, 'next_level' => Level|null, 'level_progress' => float, 'exp_for_next_level' => int]
     */
    public function getLevelData(): array
    {
        $totalExp = $this->expTransactions()->sum('amount');
        $allLevels = Level::orderBy('required_exp')->get();
        $currentLevel = $allLevels->filter(fn($l) => $l->required_exp <= $totalExp)->last();
        $nextLevel = $currentLevel
            ? $allLevels->first(fn($l) => $l->required_exp > $currentLevel->required_exp)
            : $allLevels->first();

        if (!$currentLevel || !$nextLevel) {
            return [
                'total_exp' => $totalExp,
                'current_level' => $currentLevel,
                'next_level' => $nextLevel,
                'level_progress' => 100.0,
                'exp_for_next_level' => 0,
            ];
        }

        $currentExp = $totalExp - $currentLevel->required_exp;
        $expNeeded = $nextLevel->required_exp - $currentLevel->required_exp;
        $levelProgress = $expNeeded > 0 ? round(($currentExp / $expNeeded) * 100, 2) : 100.0;
        $expForNextLevel = max(0, $nextLevel->required_exp - $totalExp);

        return [
            'total_exp' => $totalExp,
            'current_level' => $currentLevel,
            'next_level' => $nextLevel,
            'level_progress' => $levelProgress,
            'exp_for_next_level' => $expForNextLevel,
        ];
    }

    public function getCompletedTasksCount(): int
    {
        return $this->taskAssignments()->completed()->count();
    }

    public function getTotalAssignedTasksCount(): int
    {
        return $this->taskAssignments()->count();
    }

    public function getProgressPercentage(): float
    {
        $total = $this->getTotalAssignedTasksCount();

        if ($total === 0) {
            return 0.0;
        }

        return round(($this->getCompletedTasksCount() / $total) * 100, 2);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('Admin');
    }

    public function isGuru(): bool
    {
        return $this->hasRole('Guru');
    }

    public function isSiswa(): bool
    {
        return $this->hasRole('Siswa');
    }

    public function getDashboardRoute(): string
    {
        $roleNames = $this->getRoleNames();
        $roleKey = $roleNames->sort()->implode(',');

        // Cache dashboard route per role combination
        $cacheKey = "dashboard_route:{$roleKey}";
        return \Illuminate\Support\Facades\Cache::remember($cacheKey, 3600, function () use ($roleNames) {
            $dashboardMenu = \App\Models\Menu::where('is_active', true)
                ->where('route_name', 'like', '%.dashboard')
                ->whereHas('roles', function ($query) use ($roleNames) {
                    $query->whereIn('roles.name', $roleNames);
                })
                ->orderBy('ordering')
                ->first();

            if ($dashboardMenu && $dashboardMenu->route_name && \Illuminate\Support\Facades\Route::has($dashboardMenu->route_name)) {
                return route($dashboardMenu->route_name);
            }

            $roleName = $roleNames->first();
            if ($roleName) {
                $prefix = strtolower($roleName);
                $routeName = "{$prefix}.dashboard";
                if (\Illuminate\Support\Facades\Route::has($routeName)) {
                    return route($routeName);
                }
            }

            if ($this->hasPermissionTo('dashboard.view') && \Illuminate\Support\Facades\Route::has('generic.dashboard')) {
                return route('generic.dashboard');
            }

            $firstMenu = \App\Models\Menu::where('is_active', true)
                ->whereNotNull('route_name')
                ->whereHas('roles', function ($query) use ($roleNames) {
                    $query->whereIn('roles.name', $roleNames);
                })
                ->orderBy('ordering')
                ->first();

            if ($firstMenu && $firstMenu->route_name && \Illuminate\Support\Facades\Route::has($firstMenu->route_name)) {
                return route($firstMenu->route_name);
            }

            return route('login');
        });
    }
}
