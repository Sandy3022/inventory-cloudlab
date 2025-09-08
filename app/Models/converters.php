<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class converters extends Model
{
    use SoftDeletes;

    protected $guarded = [];


    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }

    public static function search($bank, $from, $to)
    {
        return static::where('deleted_at', null)
            ->where('bank',  $bank != 'ALL' ? $bank : '!=', '')
            ->whereBetween('transactionDate', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }
}
