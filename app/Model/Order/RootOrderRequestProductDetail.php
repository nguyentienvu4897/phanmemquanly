<?php

namespace App\Model\Order;
use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class RootOrderRequestProductDetail extends Model
{
    protected $cast = ['qty' => 'float'];

    public function request() {
        return $this->belongsTo(RootOrderRequest::class, 'root_order_request_id', 'id' );
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id' );
    }

    const CHO_TP_DUYET = 1;
    const CHO_DDH_DUYET = 2;
    const DANG_TONG_HOP_DON = 3;
    const DAM_PHAN_DON_HANG = 4;
    const DA_LAP_HOP_DONG = 5;
    const DANG_SAN_XUAT = 6;
    const DANG_NHAP_KHO = 7;
    const DA_NHAP_KHO = 8;
    const DA_HACH_TOAN = 9;

    public const STATUSES = [
        [
            'id' => self::CHO_TP_DUYET,
            'name' => 'Chờ TP duyệt',
            'type' => 'info'
        ],
        [
            'id' => self::CHO_DDH_DUYET,
            'name' => 'Chờ ĐDH duyệt',
            'type' => 'info'
        ],
        [
            'id' => self::DANG_TONG_HOP_DON,
            'name' => 'Đang tổng hợp đơn',
            'type' => 'info'
        ],
        [
            'id' => self::DAM_PHAN_DON_HANG,
            'name' => 'Đàm phán đơn hàng',
            'type' => 'info'
        ],
        [
            'id' => self::DA_LAP_HOP_DONG,
            'name' => 'Đã lập hợp đồng',
            'type' => 'info'
        ],
        [
            'id' => self::DANG_SAN_XUAT,
            'name' => 'Đang sản xuất',
            'type' => 'info'
        ],
        [
            'id' => self::DANG_NHAP_KHO,
            'name' => 'Đang nhập kho',
            'type' => 'info'
        ],
        [
            'id' => self::DA_NHAP_KHO,
            'name' => 'Đã nhập kho',
            'type' => 'info'
        ],
        [
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ]
    ];
}
