<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgressLog extends Model
{
    use HasFactory;

    protected $fillable = ['research_item_id', 'user_id', 'log_date', 'hours', 'note'];

    protected function casts(): array
    {
        return ['log_date' => 'date', 'hours' => 'decimal:2'];
    }

    public function researchItem() { return $this->belongsTo(ResearchItem::class); }
    public function user() { return $this->belongsTo(User::class); }
}
