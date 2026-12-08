<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'supervisor_id'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function supervisor()
    {
        return $this->belongsTo(self::class, 'supervisor_id');
    }

    public function researchers()
    {
        return $this->hasMany(self::class, 'supervisor_id')->where('role', 'researcher');
    }

    public function researchItems()
    {
        return $this->hasMany(ResearchItem::class, 'researcher_id');
    }

    public function createdResearchItems()
    {
        return $this->hasMany(ResearchItem::class, 'created_by');
    }

    public function progressLogs()
    {
        return $this->hasMany(ProgressLog::class);
    }

    public function papers()
    {
        return $this->hasMany(Paper::class, 'added_by');
    }

    public function loginOtp()
    {
        return $this->hasOne(LoginOtp::class);
    }
}
