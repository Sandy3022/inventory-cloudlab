<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmpanadaTransaction extends Model
{
    use SoftDeletes;
    protected $table = 'empanada_transaction';
    protected $guarded = [];


    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
    public static function search($from, $to)
    {
        return static::where('deleted_at', null)
            ->whereBetween('transactionDate', [
                date('Y-m-d', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }
    public static function daily($from)
    {
        return static::where('deleted_at', null)
            ->whereDate('transactionDate', $from)
            ->orderBy('id', 'desc')->get();
    }
}
