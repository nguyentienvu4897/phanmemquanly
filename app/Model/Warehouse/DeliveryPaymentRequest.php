<?php

namespace App\Model\Warehouse;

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

class DeliveryPaymentRequest extends BaseModel
{
    public const TANPHAT = 1;
    public const NCC = 2;

    public function details () {
        return $this->hasMany('App\Model\Warehouse\DeliveryPaymentRequestDetail', 'parent_id','id');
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
                        'delivery_trip' => function($q1) {
                            $q1->with([
                                'road',
                                'vehicle' => function($q) {
                                    $q->select([
                                        'id', 'vehicle_payload_id'
                                    ])->with([
                                        'payload' => function($q) {
                                            $q->select(['id', 'name']);
                                        }
                                    ]);
                                },
                                'activities' => function($q) {
                                    $q->with([
                                        'warehouse_export' => function($q1) {
                                            $q1->with([
                                                'road',
                                                'customer' => function($q) {
                                                    $q->select(['id', 'fullname', 'code']);
                                                },
                                                'warehouse_export_request' => function($q) {
                                                    $q->select(['id', 'product_export_request_id'])
                                                        ->with([
                                                            'product_export_request' => function($q) {
                                                                $q->select(['id', 'created_by'])
                                                                    ->with([
                                                                        'employee_create' => withInfo()
                                                                    ]);
                                                            }
                                                        ]);
                                                }
                                            ]);
                                        },
                                        'warehouse_import' => function($q1) {
                                            $q1->with([
                                                'road',
                                                'customer' => function($q) {
                                                    $q->select(['id', 'fullname', 'code']);
                                                },
                                                'warehouse_import_request' => function($q) {
                                                    $q->select(['id', 'product_import_request_id'])
                                                        ->with([
                                                            'product_import_request' => function($q) {
                                                                $q->select(['id', 'created_by'])
                                                                    ->with([
                                                                        'employee_create' => withInfo()
                                                                    ]);
                                                            }
                                                        ]);
                                                }
                                            ]);
                                        },
                                    ]);
                                }
                            ]);
                        },
                        'vehicle_owner' => function($q) {
                            $q->select(['id', 'fullname']);
                        },
                        'vehicle_company' => function($q1) {
                            $q1->select(['id', 'name']);
                        },
                        'employee' => withInfo()
                    ]);
                },
            ])
            ->firstOrFail();

        $result->details = $result->details->map(function($d) {
            $d->delivery_trip->road2 = \App\Model\Warehouse\DeliveryTrip::getRoadInfo( $d->delivery_trip->id,  $d->delivery_trip->road_id);
            return $d;
        });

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

        $details = $details->map(function($d) {
            $d->delivery_trip->road2 = (object) \App\Model\Warehouse\DeliveryTrip::getRoadInfo( $d->delivery_trip->id,  $d->delivery_trip->road_id);
            return $d;
        });

        $total_km_additional = $details->sum(function ($detail) {
            return $detail->delivery_trip->km_additional;
        });

        $total_price_additional = $details->sum(function ($detail) {
            return $detail->delivery_trip->price_additional;
        });

        if ($this->supplier_type == self::NCC) {
            $data = '';
            $total_delivery_recipe = 0;
            foreach ($details as $index => $d) {
                if ($this->status == 1 && !$d->approved) continue;
                $rowspan = count($d->delivery_trip->activities);
                foreach ($d->delivery_trip->activities as $index_activity => $a) {
                    $data = $data.'<tr>';
                    if ($index_activity == 0) {
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center">'.($index + 1).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'">'.Carbon::parse($d->transition_date)->format('d/m/Y').'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'">'.$d->delivery_trip->road->name.'</td>';
                    }

                    $activity = null;
                    $request_activity = null;
                    if ($a->warehouse_export) {
                        $activity = $a->warehouse_export;
                        if(!empty($activity)) {
                            $request_activity = $a->warehouse_export->warehouse_export_request->product_export_request;
                        }
                    } else {
                        $activity = $a->warehouse_import;
                        if(!empty($activity)) {
                            $request_activity = $a->warehouse_import->warehouse_import_request->product_import_request;
                        }
                    }

                    $data = $data.'<td>'.($activity ? ($activity->customer->fullname ?? "") : "").'</td>';
                    $data = $data.'<td>'.($activity ? $activity->code : "").'</td>';
                    $data = $data.'<td>'.($request_activity ? ($request_activity->employee_create->fullname ?? "") : "").'</td>';

//                    if($d->delivery_trip->road2->is_tanphat) {
//                        $driver_cost = $d->delivery_trip->road2->road_cost +
//                            $d->delivery_trip->road2->bribery_cost * $d->delivery_trip->total_km_actual +
//                            $d->delivery_trip->road2->driver_salary * $d->delivery_trip->total_km_actual +
//                            $d->delivery_trip->road2->fuel * $d->delivery_trip->road2->fuel_price * $d->delivery_trip->total_km_actual;
//                        $delivery_recipe = $driver_cost +  $d->delivery_trip->road2->depreciation *  $d->delivery_trip->road2->total_km_actual;
//                    } else {
//                        $delivery_recipe = $d->delivery_trip->total_cost_transition - $d->delivery_trip->price_additional;
//                    }

                    $delivery_recipe = $d->delivery_trip->total_cost_transition - $d->delivery_trip->price_additional;

                    if ($index_activity == 0) {
                        $data = $data.'<td rowspan="'.$rowspan.'">'.$d->delivery_trip->vehicle->payload->name.'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;">'.formatCurrency($d->total_km_actual).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;">'.formatCurrency($d->delivery_trip->km_additional).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;">'.formatCurrency($delivery_recipe ).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;">'.formatCurrency($d->delivery_trip->price_additional  ).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: right;">'.formatCurrency($d->delivery_trip->price_additional + $delivery_recipe).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: right;">'.formatCurrency($d->tax).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: right;">'.formatCurrency($d->total_cost_transition + $d->tax).'</td>';

                        $total_delivery_recipe += $delivery_recipe;
                    }
                }
            }

            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <th rowspan="2">STT</th>
                        <th rowspan="2">Ngày vận chuyển</th>
                        <th rowspan="2">Tuyến đường</th>
                        <th rowspan="2">Khách hàng</th>
                        <th rowspan="2">Phiếu</th>
                        <th rowspan="2">NVKD</th>
                        <th rowspan="2">Tải trọng</th>
                        <th rowspan="2">Số Km</th>
                        <th rowspan="2">Km phụ trội</th>
                        <th colspan="3">Cước</th>
                        <th rowspan="2">Thuế</th>
                        <th rowspan="2">Cước sau thuế</th>
                    </tr>
                     <tr>
                         <th>Chính</th>
                         <th>Phụ trội</th>
                         <th>Tổng</th>
                     </tr>
                </thead>
                <tbody>'
                .$data.
                '<tr>
                    <td style="text-align: center" colspan="7"><b>Tổng cộng</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($this->sum_km).'</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($total_km_additional).'</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($total_delivery_recipe).'</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($total_price_additional).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_cost).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_tax).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_cost + $this->sum_tax).'</b></td>
                </tr>

                </tbody>
            </table>';
            $result .= '<p style="text-align: center;"><strong>Số tiền bằng chữ: <b>' . ucfirst(convertNumberToWords($this->sum_cost + $this->sum_tax)) . ' đồng'; '</b></strong></p>';

            return $result;
        } else if ($this->supplier_type == self::TANPHAT) {
            $data = '';
            $total_delivery_recipe = 0;
            foreach ($details as $index => $d) {
                if ($this->status == 1 && !$d->approved) continue;
                $rowspan = count($d->delivery_trip->activities);
                foreach ($d->delivery_trip->activities as $index_activity => $a) {
                    $data = $data.'<tr>';

//                    if($d->delivery_trip->road2->is_tanphat) {
//                        $driver_cost = $d->delivery_trip->road2->road_cost +
//                            $d->delivery_trip->road2->bribery_cost * $d->delivery_trip->total_km_actual +
//                            $d->delivery_trip->road2->driver_salary * $d->delivery_trip->total_km_actual +
//                            $d->delivery_trip->road2->fuel * $d->delivery_trip->road2->fuel_price * $d->delivery_trip->total_km_actual;
//                        $delivery_recipe = $driver_cost + $d->delivery_trip->road2->depreciation *  $d->delivery_trip->total_km_actual;
//                    } else {
//                        $delivery_recipe = $d->delivery_trip->total_cost_transition - $d->delivery_trip->price_additional;
//                    }

                    $delivery_recipe = $d->delivery_trip->total_cost_transition - $d->delivery_trip->price_additional;

                    if ($index_activity == 0) {
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center">'.($index + 1).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'">'.Carbon::parse($d->transition_date)->format('d/m/Y').'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'">'.$d->delivery_trip->name.'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'">'.$d->delivery_trip->road->name.'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'">'.$d->license_plate.'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;">'.formatCurrency($d->total_km_actual).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;">'.formatCurrency($d->delivery_trip->km_additional).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;">'.formatCurrency($delivery_recipe).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;">'.formatCurrency($d->delivery_trip->price_additional).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: right;">'.formatCurrency($d->delivery_trip->price_additional + $delivery_recipe).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: right;">'.formatCurrency($d->delivery_trip->driver_cost).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: right;">'.formatCurrency($d->delivery_trip->depreciation).'</td>';

                        $total_delivery_recipe += $delivery_recipe;
                    }
                    $activity = null;
                    $request_activity = null;
                    if ($a->warehouse_export) {
                        $activity = $a->warehouse_export;
                        if(!empty($activity)) {
                            $request_activity = $a->warehouse_export->warehouse_export_request->product_export_request;
                        }
                    } else {
                        $activity = $a->warehouse_import;
                        if(!empty($activity)) {
                            $request_activity = $a->warehouse_import->warehouse_import_request->product_import_request;
                        }
                    }

                    $data = $data.'<td>'.($activity ? $activity->code : "").'</td>';
                    $data = $data.'<td>'.($activity ? ($activity->customer->fullname ?? "") : "").'</td>';
                    $data = $data.'<td>'.($request_activity ? ($request_activity->employee_create->fullname ?? "") : "").'</td>';

                    if ($index_activity == 0) {
                        $data = $data.'<td rowspan="'.$rowspan.'">'.$d->note.'</td>';
                    }
                    $data = $data.'</tr>';
                }
            }
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td rowspan="2" style="text-align: center"><b>STT</b></td>
                        <td rowspan="2" style="text-align: center"><b>Ngày vận chuyển</b></td>
                        <td rowspan="2" style="text-align: center"><b>Chuyến xe</b></td>
                        <td rowspan="2" style="text-align: center"><b>Tuyến đường</b></td>
                        <td rowspan="2" style="text-align: center"><b>Biển số xe</b></td>
                        <th rowspan="2" style="text-align: center">Số Km</th>
                        <th rowspan="2" style="text-align: center">Km phụ trội</th>
                        <th colspan="3" style="text-align: center">Cước</th>
                        <td rowspan="2" style="text-align: center"><b>Chi phí lái xe</b></td>
                        <td rowspan="2" style="text-align: center"><b>Hao mòn</b></td>
                        <td colspan="3" style="text-align: center"><b>Chi tiết</b></td>
                        <td rowspan="2" style="text-align: center"><b>Ghi chú</b></td>
                    </tr>
                    <tr>
                        <td style="text-align: center">Chính</td>
                        <td style="text-align: center">Phụ trội</td>
                        <td style="text-align: center">Tổng</td>
                        <td style="text-align: center"><b>Phiếu</b></td>
                        <td style="text-align: center"><b>Khách hàng</b></td>
                        <td style="text-align: center"><b>Kinh doanh</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '<tr>
                    <td style="text-align: center" colspan="5"><b>Tổng cộng</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($this->sum_km).'</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($total_km_additional).'</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($total_delivery_recipe).'</b></td>
                    <td style="text-align: center"><b>'.formatCurrency($total_price_additional).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_cost).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_driver_cost).'</b></td>
                    <td style="text-align: right"><b>'.formatCurrency($this->sum_depreciation).'</b></td>
                    <td colspan="4"></td>
                </tr>
                </tbody>
            </table>';
            $result .= '<p style="text-align: center;"><strong>Số tiền bằng chữ: <b>' . ucfirst(convertNumberToWords($this->sum_depreciation)) . ' đồng'; '</b></strong></p>';

            return $result;
        } else return '';
    }

    public function getSumKmAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->total_km_actual;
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

    public function getSumTaxAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->tax;
        }
        return $sum;
    }

    public function getSumDriverCostAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->delivery_trip->driver_cost;
        }
        return $sum;
    }

    public function getSumDepreciationAttribute() {
        $sum = 0;
        foreach($this->details as $d) {
            $sum += $d->delivery_trip->depreciation;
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
        $logged_user = auth()->user();
        if ($request->type == 'all') {
            if (auth()->user()->can($permissions['is_company'])) {
                $result->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                });
            } else if (auth()->user()->can($permissions['is_department'])) {
                $result->where('department_id', auth()->user()->info->department_id);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where('status', '!=', 3);
        } else if ($request->type == 'accounting' && Auth::user()->can('Kế toán kho')) {
            $result = $result->where('status', '!=', 3)
                ->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                });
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
        $this->code = "PĐNTTVC-".generateCode(5, $this->id);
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
                $d->delivery_trip->payment_status = DeliveryTrip::DA_THANH_TOAN;
                $d->delivery_trip->save();
            }
        }

        $notification = new Notification();
        $notification->url = route("deliveryPaymentRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname.' vừa duyệt đề nghị thanh toán CPVC: <b>'.$this->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }

    public function syncDetails($details) {
        DeliveryPaymentRequestDetail::where('parent_id', $this->id)->delete();
        foreach($details as $detail) {
            if ($detail['need_payment'] != 'true') continue;
            $d = new DeliveryPaymentRequestDetail();
            $trip = DeliveryTrip::find($detail['delivery_trip_id']);
            $d->parent_id = $this->id;
            $d->delivery_trip_id = $detail['delivery_trip_id'];
            $d->vehicle_owner_id = $trip->vehicle_owner_id;
            $d->vehicle_company_id = $trip->vehicle_company_id;
            $d->driver_name = $trip->driver_name;
            $d->license_plate = $trip->vehicle ? $trip->vehicle->license_plate->name : '';
            $d->transition_date = $trip->approved_time;
            $d->total_km_actual = $trip->total_km_actual;
            $d->total_cost_transition = $trip->total_cost_transition;
            $d->tax = $trip->delivery_tax;
            $d->note = isset($detail['note']) ? $detail['note'] : '';
            $d->save();
        }
    }

    public function send() {
        $notifications = [];
        foreach(Employee::withPermission('Kế toán kho', Auth::user()->info->company_id) as $user) {
            $notification = Notification::create([
                'url' => route("deliveryPaymentRequest.approveForm", $this->id, false),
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
        $template_id = $this->supplier_type == self::NCC ? ReportTemplate::DNTT_CPVC : ReportTemplate::DNTT_CPVC_LAI_XE;
        $template = ReportTemplate::where('id', $template_id)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }
}
