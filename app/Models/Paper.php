<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paper extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'authors', 'year', 'venue', 'doi', 'url', 'reading_status', 'added_by'];

    public function addedBy() { return $this->belongsTo(User::class, 'added_by'); }
    public function researchItems() { return $this->belongsToMany(ResearchItem::class)->withTimestamps(); }
}
