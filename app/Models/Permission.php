<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permissions';

    protected $fillable = [
        'name',          // adjust to match your schema
        'display_name',  // optional
        'description',   // optional
    ];

    public $timestamps = true; // set false if table has no timestamps

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions', 'permission_id', 'role_id');
    }
}

