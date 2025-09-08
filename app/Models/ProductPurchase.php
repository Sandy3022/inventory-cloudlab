<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPurchase extends Model
{
    // protected $table = 'tec_purchase_items';
    protected $guarded = [];

    public static function search($productID, $buyer_type, $status,  $from, $to)
    {
        return static::where('status', '!=', 0)
            ->where('product_id',  $productID != 'ALL' ? $productID : '!=', '')
            ->where('buyer_type',  $buyer_type != 'ALL' ? $buyer_type : '!=', '')
            ->where('status',  $status != 'ALL' ? $status : '!=', '')
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }
}
