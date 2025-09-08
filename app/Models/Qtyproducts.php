<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Qtyproducts extends Model
{
    use SoftDeletes;
    protected $table = 'tec_product_store_qty';
    protected $guarded = [];


    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
}
