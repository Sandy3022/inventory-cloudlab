<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Billing extends Model
{
    // use SoftDeletes;
    protected $table = 'tbl_billing';
    protected $guarded = [];

    // public static function fetch()
    // {
    //     return static::whereNull('deleted_at')
    //         ->latest();
    // }
}
