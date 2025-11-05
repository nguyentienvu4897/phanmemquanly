<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Customer;
use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class WarrantyWork extends BaseModel
{
    const STATUS_CREATING = 1;
    const STATUS_WAITING_APPROVE = 2;
    const STATUS_APPROVED = 3;
    const STATUS_REJECTED = 4;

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
        'warranty_request_id',
        'customer_id',
        'customer_name',
        'customer_mobile',
        'customer_address',
        'description',
        'note',
        'status',
        'request_time',
        'leader_id'
    ];

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function warrantyRequest()
    {
        return $this->belongsTo(WarrantyRequest::class);
    }

    /**
     * @return HasMany
     */
    public function rows()
    {
        return $this->hasMany(WarrantyWorkProduct::class);
    }

    public function list_employees()
    {
        return $this->hasMany(WarrantyWorkEmployee::class);
    }

    /**
     * @return BelongsToMany
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'warranty_work_products', 'warranty_work_id', 'product_id');
    }

    /**
     * @return BelongsToMany
     */
    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'warranty_work_employees', 'warranty_work_id', 'employee_id');
    }

    /**
     * @return string
     */
    public function getStatusLabelAttribute()
    {
        return getStatus($this->status, self::STATUSES);
    }

    public function generateCode()
    {
        $this->code = "CVBH-" . generateCode(6, $this->id);
        $this->save();
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::query();

        if ($request->type === 'all') {

            if (\Auth::user()->can('Xem tất cả phiếu của công ty')) {
                $query->whereNotIn('status', [self::STATUS_CREATING, self::STATUS_WAITING_APPROVE, self::STATUS_REJECTED]);
                FilterDepartmentHelper::applyFilterWithCreatedBy($query, $request);
            } elseif (\Auth::user()->isRole('Chăm sóc khách hàng')) {
                $query->whereIn('status', [self::STATUS_WAITING_APPROVE]);
            } else {
                $query->whereHas('employees', function ($query) {
                    return $query->where('employees.id', '=', Auth::id());
                });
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

    /**
     * @return array
     */
    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['KHACH_HANG'] = $this->customer_name;
        $result['DIA_CHI'] = $this->customer_address;
        $result['DT_LIEN_HE'] = $this->customer_mobile;
        $result['DS_HANG_HOA'] = $this->product_table;
        $result['MO_TA_CONG_VIEC'] = $this->description;
        $result['MO_TA_HIEN_TUONG'] = $this->warrantyRequest->description_problem;
        $result['NGUYEN_NHAN'] = $this->warrantyRequest->reason;
        return $result;
    }

    public function getProductTableAttribute($value)
    {
        $data = '';
        $products = $this->rows;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td><b>'.$product->product_name.'</b></td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product_code.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'. $product->serial_number ?: '..........................' .'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>Code</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Số Seri</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
