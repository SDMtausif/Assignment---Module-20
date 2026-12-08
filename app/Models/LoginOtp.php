<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginOtp extends Model
{
    protected $fillable = ['user_id', 'otp_hash', 'attempts', 'expires_at', 'sent_at', 'used_at'];
    protected function casts(): array { return ['expires_at' => 'datetime', 'sent_at' => 'datetime', 'used_at' => 'datetime']; }
    public function user() { return $this->belongsTo(User::class); }
}
