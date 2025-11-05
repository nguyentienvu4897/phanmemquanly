<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Common\File;
use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

class WarrantyReport extends BaseModel
{
    const STATUS_CREATING = 1;
    const STATUS_WAITING_APPROVE = 2;
    const STATUS_APPROVED = 3;
    const STATUS_REJECTED = 4;
    const STATUS_PAYMENT_REQUESTING = 5;
    const STATUS_PAYMENT_REQUEST_APPROVED = 6;
    const STATUS_PAYMENT_REQUEST_REJECTED = 7;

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
            'name' => 'Đợi duyệt ĐNTT',
            'type' => 'warning'
        ],
        [
            'id' => 6,
            'name' => 'Duyệt ĐNTT',
            'type' => 'success'
        ],
        [
            'id' => 7,
            'name' => 'Từ chối ĐNTT',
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
        'warranty_work_id',
        'customer_id',
        'customer_name',
        'customer_mobile',
        'customer_address',
        'customer_review',
        'approved_time',
        'leader_id',
        'status'
    ];

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo
     */
    public function warrantyWork()
    {
        return $this->belongsTo(WarrantyWork::class);
    }

    /**
     * @return HasMany
     */
    public function externalProducts()
    {
        return $this->hasMany(WarrantyReportExternalProduct::class);
    }

    /**
     * @return HasMany
     */
    public function descriptions()
    {
        return $this->hasMany(WarrantyReportDescription::class);
    }

    /**
     * @return HasMany
     */
    public function costs()
    {
        return $this->hasMany(WarrantyReportCost::class, 'parent_id');
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function generateCode()
    {
        $this->code = "BBSCBH-" . generateCode(6, $this->id);
        $this->save();
    }

    /**
     * @return bool
     */
    public function canEdit() {
        return ($this->status == self::STATUS_CREATING || $this->status == self::STATUS_PAYMENT_REQUEST_REJECTED) && Auth::user()->id == $this->created_by;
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
            $query->where('warranty_reports.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('warranty_reports.created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->employee_id)) {
            $employee_id = $request->employee_id;
            $warranty_work_ids = WarrantyWork::query()
                ->whereHas('employees', function ($q) use ($employee_id) {
                    return $q->where('employee_id', $employee_id);
                })
                ->pluck('id')
                ->toArray();
            $query->whereIn('warranty_work_id', $warranty_work_ids);
        }

        if (!empty($request->order)) {
            $query->orderBy('warranty_reports.created_at', 'desc');
        }

        return $query;
    }

    public function syncCosts($items) {
        if ($items) {
            $exists = array_filter(array_map("getId", $items));
            WarrantyReportCost::where('parent_id', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($items as $i) {
                $item = null;
                if (isset($i['id'])) {
                    $item = WarrantyReportCost::find($i['id']);
                }
                if (!$item) $item = new WarrantyReportCost();

                $item->parent_id = $this->id;
                $item->cost_id = $i['cost_id'];
                $item->price = $i['price'];
                $item->quantity = $i['quantity'];
                $item->vat_percent = $i['vat_percent'];
                $item->total_amount = $i['total_amount'];
                $item->note = setDefault($i, 'note');
                $item->save();
                $item->syncAttachments(setDefault($i, 'attachments'), setDefault($i, 'delete_attachments'));
            }
        } else {
            WarrantyReportCost::where('parent_id', $this->id)->delete();
        }
    }

}
