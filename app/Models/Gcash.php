<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gcash extends Model
{
    protected $table = 'gcash';
    use SoftDeletes;
    protected $guarded = [];

    public static function fetch() 
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
    // use  HasFactory;
    // public $timestamps = false;
}
