<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class TaskUpdateHistory extends Model
{
    use HasFactory;
    protected $table = 'task_update_history';

    public function createdby()
    {
        return $this->belongsTo(User::class,'created_by');
    }
}
