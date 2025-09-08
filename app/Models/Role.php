<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'posroles';

    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
