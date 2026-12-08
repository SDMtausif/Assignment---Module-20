<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'researcher_id', 'created_by', 'title', 'description', 'type',
        'status', 'priority', 'due_date', 'blocked_reason',
    ];

    protected function casts(): array
    {
        return ['due_date' => 'date'];
    }

    public function researcher() { return $this->belongsTo(User::class, 'researcher_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function progressLogs() { return $this->hasMany(ProgressLog::class); }
    public function papers() { return $this->belongsToMany(Paper::class)->withTimestamps(); }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->role === 'supervisor') {
            return $query->whereHas('researcher', fn ($q) => $q->where('supervisor_id', $user->id));
        }

        return $query->where('researcher_id', $user->id);
    }
}
