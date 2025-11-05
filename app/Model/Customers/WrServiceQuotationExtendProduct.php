<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Customer;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WrServiceQuotationExtendProduct extends BaseModel
{
    const STATUS_CREATING = 1;
    const STATUS_WAITING_APPROVE = 2;
    const STATUS_APPROVED = 3;
    const STATUS_REJECTED = 4;
    const STATUS_SUPPORTED_VIA_MOBILE = 5;
    const STATUS_COMPLETED = 99;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'info'
        ],
        [
            'id' => 2,
            'name' => 'Chờ xử lý',
            'type' => 'warning'
        ],
        [
            'id' => 3,
            'name' => 'Đã xử lý',
            'type' => 'success'
        ],
        [
            'id' => 4,
            'name' => 'Từ chối',
            'type' => 'danger'
        ],
        [
            'id' => 5,
            'name' => 'Đã hỗ trợ qua điện thoại',
            'type' => 'success'
        ]
    ];

    public CONST TYPES = [
        '0' => 'Bảo hành',
        '1' => 'Sửa chữa',
    ];

    protected $fillable = [
        'wr_service_quotation_id',
        'product_name',
        'product_id',
        'handover_acceptance_record_code',
        'serial',
        'serial_id',
        'add_serial',
        'supplier_id',
        'type'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function services () {
        return $this->hasMany(WrServiceQuotationExtendProductService::class, 'wr_service_quotation_extend_product_id', 'id');
    }


}
