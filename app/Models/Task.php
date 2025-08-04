<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'deadline',
        'priority',
        'user_id',
        'completed_at',
        'assigned_to_user_id',
        'status',
    ];

    // Relasi ke user PEMBUAT tugas (sudah ada)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // RELASI BARU: ke user PENANGGUNG JAWAB tugas
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function getProgressPercentageAttribute()
    {
        $total = $this->subtasks()->count();
        if ($total === 0) return 0;
        $completed = $this->subtasks()->where('is_completed', true)->count();
        return round(($completed / $total) * 100);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
