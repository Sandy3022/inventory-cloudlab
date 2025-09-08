<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormFranchise extends Model
{
    
    use SoftDeletes;
    protected $guarded = [];
    protected $table = 'form_franchises';

    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
}
