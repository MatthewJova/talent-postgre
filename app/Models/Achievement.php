<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'type',
        'target_value',
    ];

    protected function casts(): array
    {
        return [
            'target_value' => 'integer',
        ];
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'student_achievements', 'achievement_id', 'student_id')
            ->withPivot('earned_at')
            ->withTimestamps();
    }
}
