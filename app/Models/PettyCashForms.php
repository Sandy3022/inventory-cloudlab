<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCashForms extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $table = 'petty_cash_forms';

    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
}
