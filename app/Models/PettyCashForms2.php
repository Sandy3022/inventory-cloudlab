<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCashForms2 extends Model
{
    use SoftDeletes;

    protected $table = 'petty_cash_form2';
    protected $guarded = [];
    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
}
