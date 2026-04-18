<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Task;

class TaskNote extends Model
{
    use HasFactory;
    public function createdby()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'state');
    }
    

}
