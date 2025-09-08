<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pettyCash extends Model
{
    use SoftDeletes;

    protected $table = 'petty_cash';
    protected $guarded = [];
    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
    public static function search($from, $to)
    {
        return static::where('deleted_at', null)
            ->whereBetween('date', [
                date('Y-m-d', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }
    public static function daily($from, $type)
    {
        return static::where('deleted_at', null)
            ->where('type',  $type != 'ALL' ? $type : '!=', '')
            ->whereDate('date', $from)
            ->orderBy('id', 'desc')->get();
    }
}
