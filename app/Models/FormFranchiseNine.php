<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormFranchiseNine extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $table = 'form_franchise_nine';

    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
}
