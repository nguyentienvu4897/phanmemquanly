<?php

namespace App\Model\Order\FirmWarrantyConfirms;
use App\BaseModel;


class FirmWarrantyConfirmProductCost extends BaseModel
{
    protected $fillable = [
        'firm_warranty_confirm_id',
        'firm_warranty_confirm_product_id',
        'cost_name',
        'english_name',
        'amount',
        'amount_confirm',
        'amount_foreign',
        'amount_foreign_confirm',
        'status',
        'note'
    ];

    const CHO_XU_LY = 0;
    const DANG_XU_LY = 1;
    const DA_XU_LY = 2;
    const TU_CHOI_BAO_HANH = 3;
    const CHO_HACH_TOAN_BO_SUNG = 4;

    public CONST STATUSES = [
        [
            'id' => 0,
            'name' => 'Chờ xử lý',
            'type' => 'danger'
        ],
        [
            'id' => 1,
            'name' => 'Đang xử lý',
            'type' => 'warning'
        ],
        [
            'id' => 2,
            'name' => 'Đã xử lý',
            'type' => 'success'
        ],
        [
            'id' => 3,
            'name' => 'Từ chối bảo hành',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Chờ hạch toán bổ sung',
            'type' => 'danger'
        ],

    ];

}
