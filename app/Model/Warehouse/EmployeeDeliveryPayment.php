<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use Auth;
use DB;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\Unit;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class EmployeeDeliveryPayment extends BaseModel
{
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

    public function details () {
        return $this->hasMany('App\Model\Warehouse\EmployeeDeliveryPaymentDetail', 'parent_id','id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function for_employee () {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'details' => function($q) {
                    $q->with([
                        'trip_details' => function($q) {
                            $q->with([
                                'trip' => function($q) {
                                    $q->with([
                                        'road'
                                    ]);
                                }
                            ]);
                        },
                        'warehouse_export' => function($q) {
                            $q->select(['id', 'code', 'approved_time']);
                        },
                        'warehouse_import' => function($q) {
                            $q->select(['id', 'code', 'approved_time']);
                        },
                        'contract' => function($q) {
                            $q->select(['id', 'code']);
                        },
                        'customer' => function($q) {
                            $q->select(['id', 'fullname']);
                        }
                    ]);
                },
            ])
            ->firstOrFail();
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
            'for_employee' => withInfo(),
        ]);
        $permissions = [
            'is_all_company' => 'Xem đề nghị thanh toán vận chuyển theo tổng công ty',
            'is_company' => 'Xem đề nghị thanh toán vận chuyển theo công ty',
            'is_department' => 'Xem đề nghị thanh toán vận chuyển theo phòng ban'
        ];

        if ($request->type == 'all') {
            if (auth()->user()->can($permissions['is_company'])) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can($permissions['is_department'])) {
                $result->where('department_id', auth()->user()->info->department_id);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where('status', '<>', 3);
            FilterDepartmentHelper::applyFilterWithCreatedBy($result, $request);
        }
        else if ($request->type == 'accounting' && Auth::user()->can('Kế toán kho')) {
            $result = $result->where('status', '!=', 3);
        } 
        else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->employee)) {
            $result = $result->where('employee_id', $request->employee);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    function generateCode() {
        $this->code = "PTHCPVCKD-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->can("Kế toán kho") && $this->status != 3) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canApprove() {
        return Auth::user()->can("Kế toán kho") && $this->status == 2;
    }

    public function approve($details) {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        foreach($details as $d) {
            $detail = EmployeeDeliveryPaymentDetail::where('parent_id', $this->id)
                ->where('id', $d['id'])
                ->firstOrFail();
            $detail->approved = $d['approved'] == 'true';
            $detail->save();
            foreach ($d['trip_details'] as $td) {
                $trip_detail = EmployeeDeliveryPaymentDetailTrip::where('parent_id', $detail->id)
                    ->where('id', $td['id'])
                    ->firstOrFail();
                $trip_detail->approved_payer_employee_amount = $td['approved_payer_employee_amount'];
                $trip_detail->approved_payer_company_amount = $td['approved_payer_company_amount'];
                $trip_detail->note = isset($td['note']) ? $td['note'] : '';
                $trip_detail->save();
                $activity_has_trip = $trip_detail->activity_has_trip;
                $activity_has_trip->payer_employee_amount = $trip_detail->approved_payer_employee_amount;
                $activity_has_trip->payer_company_amount = $trip_detail->approved_payer_company_amount;
                $activity_has_trip->save();
            }
            if ($detail->approved) {
                $detail->activity->employee_delivery_payment_status = DeliveryTrip::DA_THANH_TOAN;
                $detail->activity->save();
                $detail->activity->accounting_activity->calculateDelivery();
            }
        }

        $notification = new Notification();
        $notification->url = route("employeeDeliveryPayment.show", $this->id, false);
        $notification->content = Auth::user()->fullname.' vừa duyệt đề nghị thanh toán CPVC theo nhân viên: <b>'.$this->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }

    public function syncDetails($details) {
        EmployeeDeliveryPaymentDetailTrip::where('employee_delivery_payment_id', $this->id)->delete();
        EmployeeDeliveryPaymentDetail::where('parent_id', $this->id)->delete();
        foreach($details as $detail) {
            if ($detail['need_payment'] != 'true') continue;
            $d = new EmployeeDeliveryPaymentDetail();
            $d->parent_id = $this->id;
            $activity = null;
            if (isset($detail['warehouse_export_id'])) {
                $activity = WarehouseExport::findOrFail($detail['warehouse_export_id']);
                $d->warehouse_export_id = $detail['warehouse_export_id'];
            } else {
                $activity = WarehouseImport::findOrFail($detail['warehouse_import_id']);
                $d->warehouse_import_id = $detail['warehouse_import_id'];
            }
            $d->contract_id = $activity->contract_id;
            $d->customer_id = $activity->customer_id;
            $d->save();
            foreach($activity->trips as $t) {
                $td = new EmployeeDeliveryPaymentDetailTrip();
                $td->parent_id = $d->id;
                $td->employee_delivery_payment_id = $this->id;
                $td->activity_has_delivery_trip_id = $t->id;
                $td->delivery_trip_id = $t->delivery_trip_id;
                $td->payer_employee_amount = $t->payer_employee_amount;
                $td->payer_company_amount = $t->payer_company_amount;
                $td->approved_payer_employee_amount = $t->payer_employee_amount;
                $td->approved_payer_company_amount = $t->payer_company_amount;
                $td->save();
            }
        }
    }

    public function send() {
        $notifications = [];
        foreach(Employee::withPermission('Kế toán kho', Auth::user()->info->company_id) as $user) {
            $notification = Notification::create([
                'url' => route("employeeDeliveryPayment.approveForm", $this->id, false),
                'content' => Auth::user()->fullname." vừa gửi đề nghị thanh toán CPVC theo nhân viên: <b>".$this->code."</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            Redis::publish("user_notification_".$user, messageFromNotification($notification));
        }
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['TEN_CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGUOI_DE_NGHI'] = $this->employee_create->info->fullname;
        $result['SO_PHIEU'] = $this->code;
        $result['KINH_DOANH'] = $this->employee->info->fullname;
        $result['TU_NGAY'] = Carbon::parse($this->from_date)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($this->to_date)->format('d/m/Y');
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->detail_table;
        return $result;
    }

    public function getDetailTableAttribute() {
        $details = $this->details;
        $data = '';
        foreach ($details as $index => $d) {
            if ($this->status == 1 && !$d->approved) continue;
            $rowspan = count($d->trip_details);
            foreach ($d->trip_details as $index_td => $td) {
                $data = $data.'<tr>';
                if ($index_td == 0) {
                    $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center">'.($index + 1).'</td>';
                    $data = $data.'<td rowspan="'.$rowspan.'">'.Carbon::parse($d->activity->approved_time)->format('d/m/Y').'</td>';
                    $data = $data.'<td rowspan="'.$rowspan.'">'.$d->activity->code.'</td>';
                    $data = $data.'<td rowspan="'.$rowspan.'">'.($d->contract ? $d->contract->code : '').'</td>';
                    $data = $data.'<td rowspan="'.$rowspan.'">'.($d->customer ? $d->customer->fullname : '').'</td>';
                }

                $data = $data.'<td>'.$td->trip->name.'</td>';
                $data = $data.'<td>'.$td->trip->road->name.'</td>';
                $data = $data.'<td>'.$td->trip->driver_name.'</td>';
                $data = $data.'<td style="text-align: right;">'.formatCurrency($td->approved_payer_employee_amount).'</td>';
                $data = $data.'<td style="text-align: right;">'.formatCurrency($td->approved_payer_company_amount).'</td>';
                $data = $data.'<td>'.$td->note.'</td>';

                $data = $data.'</tr>';
            }
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center"><b>Ngày</b></td>
                    <td rowspan="2" style="text-align: center"><b>Phiếu</b></td>
                    <td rowspan="2" style="text-align: center"><b>Hợp đồng/Đơn hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>Khách hàng</b></td>
                    <td colspan="6" style="text-align: center"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Chuyến xe</b></td>
                    <td style="text-align: center"><b>Tuyến đường</b></td>
                    <td style="text-align: center"><b>Lái xe</b></td>
                    <td style="text-align: center"><b>Phí kinh doanh</b></td>
                    <td style="text-align: center"><b>Phí công ty</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '<tr>
                <td style="text-align: center" colspan="5"><b>Tổng cộng</b></td>
                <td style="text-align: right"><b>'.formatCurrency($this->sum_payer_employee_amount).'</b></td>
                <td style="text-align: right"><b>'.formatCurrency($this->sum_payer_company_amount).'</b></td>
                <td></td>
                <td style="text-align: right"><b>'.formatCurrency($this->sum_payer_employee_amount).'</b></td>
                <td style="text-align: right"><b>'.formatCurrency($this->sum_payer_company_amount).'</b></td>
                <td></td>
            </tr>
            </tbody>
        </table>';
        return $result;
    }

    public function getSumPayerEmployeeAmountAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->payer_employee_amount;
        }
        return $sum;
    }

    public function getSumPayerCompanyAmountAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->payer_company_amount;
        }
        return $sum;
    }

    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::DNTT_CPVC_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }
}
