<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'course', 'priority', 'estimated_hours', 'due_at', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = ['due_at' => 'datetime'];

    protected $appends = ['urgency', 'time_left'];

    public function getUrgencyAttribute()
    {
        return $this->status === 'done' ? 'done' : ($this->due_at->isPast() ? 'overdue' : ($this->due_at->isToday() ? 'today' : 'upcoming'));
    }

    public function getTimeLeftAttribute()
    {
        return $this->status === 'done' ? 'Selesai' : $this->due_at->copy()->locale('id')->diffForHumans();
    }

    public function scopeTimeline($q)
    {
        return $q->orderByRaw("CASE WHEN status='done' THEN 1 ELSE 0 END")->orderBy('due_at')->orderBy('id');
    }
}
