<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class joborderRequest extends Model
{
    use SoftDeletes;

    protected $guarded = [];


    public static function fetch()
    {
        return static::whereNull('deleted_at')->orderBy('created_at', 'ASC');
    }

    public static function search($from, $to)
    {
        return static::where('deleted_at', null)
            ->where('status', 1)
            ->whereBetween('dateRequested', [
                date('Y-m-d ', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }
}
