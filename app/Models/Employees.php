<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employees extends Model
{
    use SoftDeletes;
    protected $table = 'crews';
    protected $guarded = [];


    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
    public static function search($month, $year)
    {
        return static::where('deleted_at', null)
            ->orderBy('id', 'desc')->get();
    }
}
