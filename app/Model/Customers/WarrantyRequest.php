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

class WarrantyRequest extends BaseModel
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
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => 3,
            'name' => 'Đã duyệt',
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

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->part_id = \Auth::user()->info->part_id;
            $model->save();
        });

    }

    protected $fillable = [
        'customer_id',
        'customer_name',
        'customer_mobile',
        'customer_address',
        'description',
        'note',
        'status',
        'description_problem',
        'reason',
        'how_to_fix'
    ];

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return HasMany
     */
    public function rows()
    {
        return $this->hasMany(WarrantyRequestProduct::class);
    }

    /**
     * @return BelongsToMany
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'warranty_request_products', 'warranty_request_id', 'product_id');
    }

    public function generateCode()
    {
        $this->code = "PYCBH-" . generateCode(6, $this->id);
        $this->save();
    }

    /**
     * @return string
     */
    public function getStatusLabelAttribute()
    {
        return getStatus($this->status, self::STATUSES);
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::query();

        if ($request->type === 'all') {
            if (\Auth::user()->isRole('Giám đốc')) {
                $query->whereNotIn('status', [self::STATUS_CREATING, self::STATUS_WAITING_APPROVE, self::STATUS_REJECTED]);
                FilterDepartmentHelper::applyFilterWithCreatedBy($query, $request);
            } elseif (\Auth::user()->isRole('Chăm sóc khách hàng')) {
                $query->whereIn('status', [self::STATUS_WAITING_APPROVE]);
            }
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $query->where('warranty_requests.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('warranty_requests.created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->product_name)) {
            $query->select('warranty_requests.*')
                ->join('warranty_request_products', 'warranty_request_products.warranty_request_id', '=',
                    'warranty_requests.id')
                ->where(function ($q) use ($request) {
                    $q->where('product_name', 'like', '%' . $request->name . '%')
                        ->orWhere('product_code', 'like', '%' . $request->name . '%');
                })->distinct();
        }

        if (!empty($request->order)) {
            $query->orderBy('warranty_requests.created_at', 'desc');
        }

        return $query;
    }
}
