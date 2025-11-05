<?php

namespace App\Model\Common;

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

class OtherDeliveryPaymentRequest extends BaseModel
{
    public const TANPHAT = 1;
    public const NCC = 2;

    public function details () {
        return $this->hasMany('App\Model\Common\OtherDeliveryPaymentRequestDetail', 'parent_id','id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function supplier () {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id','id');
    }

    public function company () {
        return $this->belongsTo('App\Model\Common\Company', 'company_id','id');
    }

    public function driver () {
        return $this->belongsTo('App\Model\Common\Drive', 'driver_id','id');
    }

    public function company_driver () {
        return $this->belongsTo('App\Model\Common\EmployeeInfo', 'company_driver_id','id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'details' => function($q) {
                    $q->with([
                        'other_delivery_trip' => function($q1) {
                            $q1->with('road');
                        },
                        'vehicle_owner' => function($q) {
                            $q->select(['id', 'fullname']);
                        },
                        'vehicle_company' => function($q1) {
                            $q1->select(['id', 'name']);
                        },
                    ]);
                },
            ])
            ->firstOrFail();
        return $result;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['TEN_CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGUOI_DE_NGHI'] = $this->employee_create->info->fullname;
        $result['SO_PHIEU'] = $this->code;
        $result['NCC'] = $this->supplier ? $this->supplier->fullname : '';
        $result['CONG_TY'] = $this->company ? $this->company->name : '';
        $result['LAI_XE'] = $this->driver ? $this->driver->name : ($this->company_driver ? $this->company_driver->fullname : '');
        $result['TU_NGAY'] = Carbon::parse($this->from_date)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($this->to_date)->format('d/m/Y');
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->detail_table;
        return $result;
    }

    public function getDetailTableAttribute() {
        $details = $this->details;
        if ($this->supplier_type == self::NCC) {
            $data = '';
            foreach ($details as $index => $d) {
                if ($this->status == 1 && !$d->approved) continue;
                $data = $data.'<tr>';
                $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
                $data = $data.'<td>'.Carbon::parse($d->other_delivery_trip->approved_time)->format('d/m/Y').'</td>';
                $data = $data.'<td>'.$d->other_delivery_trip->name.'</td>';
                $data = $data.'<td>'.$d->other_delivery_trip->road_name.'</td>';
                $data = $data.'<td>'.$d->license_plate.'</td>';
                $data = $data.'<td>'.$d->driver_name.'</td>';
                $data = $data.'<td style="text-align: center;">'.formatCurrency($d->km).'</td>';
                $data = $data.'<td style="text-align: right;">'.formatCurrency($d->total_cost_transition).'</td>';
                $data = $data.'<td style="text-align: right;">'.formatCurrency($d->tax).'</td>';
                $data = $data.'<td style="text-align: right;">'.formatCurrency($d->tax + $d->total_cost_transition).'</td>';
                $data = $data.'<td>'.$d->other_delivery_trip->note.'</td>';
                $data = $data.'</tr>';
            }
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Ngày vận chuyển</b></td>
                        <td style="text-align: center"><b>Chuyến xe</b></td>
                        <td style="text-align: center"><b>Tuyến đường</b></td>
                        <td style="text-align: center"><b>Biển số xe</b></td>
                        <td style="text-align: center"><b>Lái xe</b></td>
                        <td style="text-align: center"><b>Số km</b></td>
                        <td style="text-align: center"><b>Cước</b></td>
                        <td style="text-align: center"><b>Thuế</b></td>
                        <td style="text-align: center"><b>Tổng sau thuế</b></td>
                        <td style="text-align: center"><b>Nội dung vận chuyển</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '<tr>
                    <td style="text-align: center" colspan="7"><b>Tổng cộng</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($this->sum_km).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_cost).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_tax).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_cost + $this->sum_tax).'</b></td>

                    <td></td>
                </tr>
                <tr>
                  <td colspan="7">Số tiền bằng chữ</td>
                  <td colspan="4">'.ucfirst(convertNumberToWords($this->sum_cost + $this->sum_tax)).' đồng</td>
                 </tr>
                </tbody>
            </table>';
            return $result;
        } else if ($this->supplier_type == self::TANPHAT) {
            $data = '';
            foreach ($details as $index => $d) {
                if ($this->status == 1 && !$d->approved) continue;
                $data = $data.'<tr>';
                $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
                $data = $data.'<td>'.Carbon::parse($d->other_delivery_trip->approved_time)->format('d/m/Y').'</td>';
                $data = $data.'<td>'.$d->other_delivery_trip->name.'</td>';
                $data = $data.'<td>'.$d->other_delivery_trip->road_name.'</td>';
                $data = $data.'<td>'.$d->license_plate.'</td>';
                $data = $data.'<td style="text-align: center;">'.formatCurrency($d->km).'</td>';
                $data = $data.'<td style="text-align: right;">'.formatCurrency($d->total_cost_transition).'</td>';
                $data = $data.'<td style="text-align: right;">'.formatCurrency($d->other_delivery_trip->driver_cost).'</td>';
                $data = $data.'<td style="text-align: right;">'.formatCurrency($d->other_delivery_trip->depreciation).'</td>';
                $data = $data.'<td>'.$d->other_delivery_trip->note.'</td>';
                $data = $data.'<td>'.$d->note.'</td>';
                $data = $data.'</tr>';
            }
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Ngày vận chuyển</b></td>
                        <td style="text-align: center"><b>Chuyến xe</b></td>
                        <td style="text-align: center"><b>Tuyến đường</b></td>
                        <td style="text-align: center"><b>Biển số xe</b></td>
                        <td style="text-align: center"><b>Số km</b></td>
                        <td style="text-align: center"><b>Tổng cước</b></td>
                        <td style="text-align: center"><b>Chi phí lái xe</b></td>
                        <td style="text-align: center"><b>Hao mòn</b></td>
                        <td style="text-align: center"><b>Nội dung vận chuyển</b></td>
                        <td style="text-align: center"><b>Ghi chú</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '<tr>
                    <td style="text-align: center" colspan="5"><b>Tổng cộng</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($this->sum_km).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_cost).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_driver_cost).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_depreciation).'</b></td>
                    <td></td>
                    <td></td>
                </tr>
                </tbody>
            </table>';
            return $result;
        } else return '';
    }

    public function getSumKmAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->km;
        }
        return $sum;
    }

    public function getSumCostAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->total_cost_transition;
        }
        return $sum;
    }

    public function getSumDriverCostAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->other_delivery_trip->driver_cost;
        }
        return $sum;
    }

    public function getSumDepreciationAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->other_delivery_trip->depreciation;
        }
        return $sum;
    }

    public function getSumTaxAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->tax;
        }
        return $sum;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
            'company' => function($q) {
                $q->select(['id', 'name']);
            },
            'supplier' => function($q) {
                $q->select(['id', 'fullname']);
            }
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
            $result->where('status','!=',3);
        }
        else if ($request->type == 'accounting' && Auth::user()->can('Kế toán kho')) {
            $result = $result->where('status', '!=', 3);
        } 
        else {
            $result->where('created_by', auth()->user()->id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_id', $request->supplier);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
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
        $this->code = "PĐNTTVCK-".generateCode(5, $this->id);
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

    public function approve() {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        foreach($this->details as $d) {
            if ($d->approved) {
                $d->other_delivery_trip->payment_status = OtherDeliveryTrip::DA_THANH_TOAN;
                $d->other_delivery_trip->save();
            }
        }

        $notification = new Notification();
        $notification->url = route("otherDeliveryPaymentRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname.' vừa duyệt đề nghị thanh toán CPVC: <b>'.$this->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }

    public function syncDetails($details) {
        OtherDeliveryPaymentRequestDetail::where('parent_id', $this->id)->delete();
        foreach($details as $detail) {
            if ($detail['need_payment'] != 'true') continue;
            $d = new OtherDeliveryPaymentRequestDetail();
            $trip = OtherDeliveryTrip::find($detail['other_delivery_trip_id']);
            $d->parent_id = $this->id;
            $d->other_delivery_trip_id = $detail['other_delivery_trip_id'];
            $d->vehicle_owner_id = $trip->vehicle_owner_id;
            $d->vehicle_company_id = $trip->vehicle_company_id;
            $d->driver_name = $trip->driver_name;
            $d->license_plate = $trip->vehicle ? $trip->vehicle->license_plate->name : '';
            $d->km = $trip->km;
            $d->total_cost_transition = $trip->total_cost_transition;
            $d->tax = $trip->delivery_tax;
            $d->note = isset($detail['note']) ? $detail['note'] : '';
            $d->save();
        }
    }

    public function send() {
        $notifications = [];
        foreach(Employee::withPermission('Kế toán kho') as $user) {
            $notification = Notification::create([
                'url' => route("otherDeliveryPaymentRequest.approveForm", $this->id, false),
                'content' => Auth::user()->fullname." vừa gửi đề nghị thanh toán chi phí vận chuyển: <b>".$this->code."</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            Redis::publish("user_notification_".$user, messageFromNotification($notification));
        }
    }

    public function getPrintTemplateAttribute() {
        $template_id = $this->supplier_type == self::NCC ? ReportTemplate::DNTT_CPVC_KHAC : ReportTemplate::DNTT_CPVC_LAI_XE_KHAC;
        $template = ReportTemplate::where('id', $template_id)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }
}
