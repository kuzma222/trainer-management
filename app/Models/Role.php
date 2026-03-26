<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'name',
    ];

    public function permissions(): BelongsToMany
    {
        // Pivot table: permission_role(role_id, permission_id)
        return $this->belongsToMany(
            Permission::class,
            'permission_role',
            'role_id',
            'permission_id'
        )->withTimestamps();
    }

    public function trainers(): HasMany
    {
        return $this->hasMany(Trainer::class, 'role_id');
    }
}
