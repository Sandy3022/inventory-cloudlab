<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class crews extends Model
{
    use SoftDeletes;

    protected $guarded = [];


    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }

    public static function search($store, $month, $year)
    {
        return static::where('deleted_at', null)
            ->where('store',  $store != 'ALL' ? $store : '!=', '')
            ->orderBy('id', 'desc')->limit(20)->get();
    }
}
