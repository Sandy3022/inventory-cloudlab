<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreManagement extends Model
{
    protected $guarded = [];
    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
}
