<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Helpers\NotificationHelper;
use App\Model\Common\File;
use App\Model\Sale\Customer;
use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;
use App\Model\Common\Department;

class WarrantyPaymentRequest extends BaseModel
{
    const STATUS_CREATING = 1;
    const STATUS_WAITING_APPROVE = 2;
    const STATUS_APPROVED = 3;
    const STATUS_REJECTED = 4;
    const STATUS_AWAITING_APPROVE_WARRANTY_PAYMENT = 7;
    const STATUS_APPROVED_WARRANTY_PAYMENT = 8;
    const STATUS_CANCEL = 9;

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

    const TYPE = [
        1 => 'Chi bảo hành, sửa chữa'
    ];

    const TYPE_PAYMENT = [
        1 => 'Tiền mặt',
        2 => 'Chuyển khoản',
        3 => 'Đối trừ công nợ',
    ];

    public static function type_payment_for_select()
    {
        $result = [];
        foreach (self::TYPE_PAYMENT as $key => $name) {
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public static function type_for_select()
    {
        $result = [];
        foreach (self::TYPE as $key => $name) {
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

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
        'employee_request_id',
        'code',
        'note',
        'comment',
        'status',
        'approver_id',
        'approved_time',
        'type',
        'type_payment',
        'type_money_id',
        'exchange_rate',
        'reason',
    ];

    /**
     * @return BelongsTo
     */
    public function employeeRequest()
    {
        return $this->belongsTo(Employee::class, 'employee_request_id');
    }

    /**
     * @return BelongsToMany
     */
    public function warranty_report_lists()
    {
        return $this->belongsToMany(WarrantyReport::class, 'warranty_payment_request_details', 'warranty_payment_request_id', 'warranty_report_id');
    }

    public function warranty_reports() {
        return $this->hasMany(WarrantyPaymentRequestCostDetail::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function costs() {
        return $this->hasMany(WarrantyPaymentRequestCostSummary::class);
    }

    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function syncCosts($items) {
        if ($items) {
            $exists = array_filter(array_map("getId", $items));
            WarrantyPaymentRequestCostSummary::where('warranty_payment_request_id', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($items as $i) {
                $item = null;
                if (isset($i['id'])) {
                    $item = WarrantyPaymentRequestCostSummary::find($i['id']);
                }
                if (!$item) $item = new WarrantyPaymentRequestCostSummary();

                $item->warranty_payment_request_id = $this->id;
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
            WarrantyPaymentRequestCostSummary::where('warranty_payment_request_id', $this->id)->delete();
        }
    }

    public function generateCode()
    {
        $this->code = "DNTTCPBH-" . generateCode(6, $this->id);
        $this->save();
    }

    public function canEdit() {
        return $this->status == self::STATUS_CREATING && Auth::user()->id == $this->created_by;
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
            } elseif (\Auth::user()->isRole('Kế toán')) {
                $query->whereIn('status', [self::STATUS_WAITING_APPROVE]);
            }
        } else {
            $query->where('created_by', Auth::id());
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    /**
     * @return array
     */
    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['NVBH'] = $this->employeeRequest->info->fullname;
        $result['PHONG_BAN'] = $this->employeeRequest->info->department->name;
        $codes =  $this->warrantyReports()->pluck('warranty_reports.code')->toArray();
        $result['DS_PHIEU'] = implode(', ', $codes);
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    /**
     * @param $value
     * @return string
     */
    public function getProductTableAttribute($value)
    {
        $data = '';
        $warranty_reports = $this->warrantyReports;
        foreach ($warranty_reports as $index => $warranty_report) {
            $data = $data.'<tbody>';
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: left"><b>'.($index + 1).'</b></td>';
            $data = $data.'<td><b>'.$warranty_report->approved_time.'</b></td>';
            $data = $data.'<td colspan="4"><b>'.($warranty_report->customer_name).' - '.$warranty_report->employee_create->info->fullname.'</b></td>';

            if($this->status == self::STATUS_APPROVED || $this->status == self::STATUS_REJECTED) {
                $data = $data.'<td>'.($warranty_report->status == 6 ? 'Duyệt ĐNTT' : 'Từ chối ĐNTT').'</td>';
            } else {
                $data = $data.'<td></td>';
            }
            $data = $data.'</tr>';

            foreach ($warranty_report->costs as $i => $cost) {
                $data .= '<tr>
                            <td style="text-align: left">'.($index+1).' - '.($i+1).'</td>
                            <td></td>
                            <td>'.$cost->cost->name.' - '.$cost->note.'</td>
                            <td style="text-align: center">'.$cost->quantity.'</td>
                            <td style="text-align: right">'.$cost->price.'</td>
                            <td style="text-align: right">'.number_format($cost->quantity * $cost->price).'</td>
                            <td></td>
                        </tr>';
            }
            if (count($warranty_report->externalProducts))
            {
                $totalExternalProducts = 0;
                foreach ($warranty_report->externalProducts as $external_product) {
                    $totalExternalProducts += ($external_product->quantity * $external_product->price);
                }
                $data .= '<tr>
                            <td style="text-align: left">'.($index+1).' - '.(count($warranty_report->costs)+1).'</td>
                            <td></td>
                            <td colspan="3">Chi phí mua vật tư ngoài</td>
                            <td style="text-align: right">'.number_format($totalExternalProducts).'</td>
                            <td></td>
                        </tr>';
            }

            $data = $data.'</tbody>';
        }
        $result = '<table style="width: 100%">
            <thead>
            <tr>
                <th style="text-align: center">STT</th>
                <th style="text-align: center">Ngày</th>
                <th style="text-align: center">Nội dung</th>
                <th style="text-align: center">SL</th>
                <th style="text-align: center">Đơn giá</th>
                <th style="text-align: center">Thành tiền</th>
                <th style="text-align: center">Trạng thái</th>
            </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function sendNotifyToAccounting()
    {
        $content = "Bạn có một đề nghị thanh toán chi phí đi bảo hành cần duyệt từ " . Auth::user()->fullname;
        NotificationHelper::sendNotifyWithRole('Kế toán', route("warrantyPaymentRequest.show", $this->id), $content);
    }

}
