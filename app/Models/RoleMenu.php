<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleMenu extends Model
{
     protected $fillable = [
        'name',
        'description',
        'route',
        'position',
        'status',
    ];
    use HasFactory;

    public function role()
    {
        return $this->belongsTo(Role::class,'role_id');

    }
}
