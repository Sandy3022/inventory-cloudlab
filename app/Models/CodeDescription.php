<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CodeDescription extends Model
{
    use SoftDeletes;
    protected $table = 'code_descriptions';
    protected $guarded = [];

    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
}
