<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\TaskUpdateHistory;

class Task extends Model
{
    use HasFactory;

    public function assignedUser()
    {
        return $this->belongsTo(User::class,'assign_to');
    }

    public function updateHistory()
    {
        return $this->hasMany(TaskUpdateHistory::class,'task_id')->latest();
    }
    public function notes()
    {
        return $this->hasMany(TaskNote::class,'task_id');
    }

    
}
