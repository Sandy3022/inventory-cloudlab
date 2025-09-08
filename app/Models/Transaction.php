<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    // protected $table = 'tec_purchases';
    protected $table = 'EcommerceTransactions';
    protected $guarded = [];
    public static function fetch()
    {
        return static::whereNull('deleted_at')
            ->latest();
    }
    public static function search($payment_method, $mode_of_delivery, $pickupPoint, $from, $to)
    {
        return static::where('status', 3)
            ->where('payment_type',  $payment_method != 'ALL' ? $payment_method : '!=', '')
            // ->where('pickupPoints',  $pickupPoint != 'ALL' ? $pickupPoint : '!=', '')
            ->where('mode_of_delivery',  $mode_of_delivery != 'ALL' ? $mode_of_delivery : '!=', '')
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }
    public static function search2($payment_method, $mode_of_delivery, $status, $from, $to)
    {
        return static::where('sale_type', 'Manual Order')
            ->where('status', '!=', 0)
            ->where('payment_type',  $payment_method != 'ALL' ? $payment_method : '!=', '')
            // ->where('status',  $status != 'ALL' ? $status : '!=', '')
            ->where('mode_of_delivery',  $mode_of_delivery != 'ALL' ? $mode_of_delivery : '!=', '')
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }
    public static function search3($payment_method, $mode_of_delivery, $status, $from, $to)
    {
        return static::where('sale_type', 'Ecommerce')
            ->where('status', '!=', 0)
            // ->where('payment_type',  $payment_method != 'ALL' ? $payment_method : '!=', '')
            // ->where('status',  $status != 'ALL' ? $status : '!=', 'sdsd')
            // ->where('mode_of_delivery',  $mode_of_delivery != 'ALL' ? $mode_of_delivery : '!=', '')
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }

    public static function searchReseller($payment_method, $mode_of_delivery, $status, $from, $to)
    {
        return static::where('buyer_type', 'Reseller')
            ->where('status', '!=', 0)
            // ->where('payment_type',  $payment_method != 'ALL' ? $payment_method : '!=', '')
            // ->where('status',  $status != 'ALL' ? $status : '!=', 'sdsd')
            // ->where('mode_of_delivery',  $mode_of_delivery != 'ALL' ? $mode_of_delivery : '!=', '')
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }

    public static function searchRetailer($payment_method, $mode_of_delivery, $status, $from, $to)
    {
        return static::where('buyer_type', 'Retailer')
            ->where('status', '!=', 0)
            // ->where('payment_type',  $payment_method != 'ALL' ? $payment_method : '!=', '')
            // ->where('status',  $status != 'ALL' ? $status : '!=', 'sdsd')
            // ->where('mode_of_delivery',  $mode_of_delivery != 'ALL' ? $mode_of_delivery : '!=', '')
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }

    public static function searchFranchise($payment_method, $mode_of_delivery, $status, $from, $to)
    {
        return static::where('buyer_type', 'Franchise')
            ->where('status', '!=', 0)
            // ->where('payment_type',  $payment_method != 'ALL' ? $payment_method : '!=', '')
            // ->where('status',  $status != 'ALL' ? $status : '!=', 'sdsd')
            // ->where('mode_of_delivery',  $mode_of_delivery != 'ALL' ? $mode_of_delivery : '!=', '')
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }
    public static function searchEmployee($payment_method, $mode_of_delivery, $status, $from, $to)
    {
        return static::where('buyer_type', 'EmployeeReseller')
            ->where('status', '!=', 0)
            // ->where('payment_type',  $payment_method != 'ALL' ? $payment_method : '!=', '')
            // ->where('status',  $status != 'ALL' ? $status : '!=', 'sdsd')
            // ->where('mode_of_delivery',  $mode_of_delivery != 'ALL' ? $mode_of_delivery : '!=', '')
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }

    public static function searchTopReseller($from, $to)
    {
        return static::where('buyer_type', 'Reseller')
            ->where('status', '!=', 0)
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->distinct()->get('member_id');
    }

    public static function searchTopFranchise($from, $to)
    {
        return static::where('buyer_type', 'Franchise')
            ->where('status', '!=', 0)
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->distinct()->get('member_id');
    }

    public static function searchTopResellerEmployee($from, $to)
    {
        return static::where('buyer_type', 'EmployeeReseller')
            ->where('status', '!=', 0)
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->distinct()->get('member_id');
    }
    public static function searchRider($payment_method, $mode_of_delivery, $status, $from, $to)
    {
        return static::where('Rider', '!=', null)
            ->where('payment_type',  $payment_method != 'ALL' ? $payment_method : '!=', '')
            ->where('status',  $status != 'ALL' ? $status : '!=', 'sdsd')
            ->where('mode_of_delivery',  $mode_of_delivery != 'ALL' ? $mode_of_delivery : '!=', '')
            ->whereBetween('created_at', [
                date('Y-m-d 00:00:00', strtotime($from)),
                date('Y-m-d 23:59:59', strtotime($to))
            ])->orderBy('id', 'desc')->get();
    }
}
