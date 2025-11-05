<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderRequestDetailHistory extends Model
{
    public const COLUMN_NAME = [
        'delivery_expected_time' => 'Ngày dự kiến giao hàng',
        'expected_time' => 'Ngày dự kiến về kho',
        'expected_port' => 'Ngày dự kiến về cảng'
    ];

    public const MODULE_NAME = [
        BuyContract2::class => 'Hợp đồng',
        PurchaseInvoice::class => 'PI'
    ];

    public static function boot() {
        parent::boot();
        self::created(function ($model) {
            $model->column_name = self::COLUMN_NAME[$model->column_key];
            $model->save();
        });
    }

    public static function saveDataOrder2($column_key, $root_order_detail_id, $date_new, $module) {
        $root_order_detail = RootOrderRequestProductDetail::query()->find($root_order_detail_id);
        if ($root_order_detail && $root_order_detail->delivery_expected_time != $date_new) {
            $object = new OrderRequestDetailHistory();
            $object->column_key = $column_key;
            $object->root_order_request_detail_id = $root_order_detail->id;
            $object->date_old = $root_order_detail->delivery_expected_time;
            $object->date_new = $date_new;
            $object->module_change = $module;
            $object->created_by = auth()->user()->id;
            $object->save();
        }
    }
}
