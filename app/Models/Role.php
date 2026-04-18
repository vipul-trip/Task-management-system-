<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'position'
    ];
    use HasFactory;
    
    public function roleMenus()
    {
        return $this->hasMany(RoleMenu::class,'role_id');

    }
}
