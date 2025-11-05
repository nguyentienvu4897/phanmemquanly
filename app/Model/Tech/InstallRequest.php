<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Model\Warehouse\ProductExportRequest;
use Auth;
use DB;
use \Carbon\Carbon;
use File;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class InstallRequest extends BaseModel
{
    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đã lập lịch',
            'type' => 'success'
        ],
        [
            'id' => 2,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
    ];

    public function product_export_requests() {
        return $this->hasMany('App\Model\Warehouse\ProductExportRequest', 'install_request_id', 'id');
    }

    public function department() {
        return $this->belongsTo('App\Model\common\Department', 'department_id','id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function contract() {
        return $this->belongsTo('App\Contract', 'contract_id','id');
    }

    public function service_contract() {
        return $this->belongsTo('App\Model\Sale\ServiceContract', 'service_contract_id','id');
    }

    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id','id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'product_export_requests' => function($q) {
                    $q->with([
                        'contract',
                        'service_contract',
                        'customer' => function($q) {
                            $q->select(['id', 'fullname', 'code', 'mobile']);
                        },
                        'products' => function($q) {
                            $q->where('need_export', true);
                        }
                    ]);
                },
                'employee_create' => withInfo()
            ])
            ->first();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'product_export_requests' => function($q) {
                    $q->with([
                        'products' => function($q) {
                            $q->where('need_export', true);
                        }
                    ]);
                },
                'contract',
                'service_contract',
                'customer' => function($q) {
                    $q->select(['id', 'fullname', 'code', 'mobile']);
                },
                'employee_create' => withInfo()
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::from('install_requests as ir')
            ->select(['ir.*', 'c.code as contract_code', 'sc.code as service_contract_code'])
            ->leftJoin('contracts as c', 'ir.contract_id', '=', 'c.id')
            ->leftJoin('service_contracts as sc', 'ir.service_contract_id', '=', 'sc.id')
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                }
            ]);

        if ($request->type == 'approve' && Auth::user()->can('Quản lý lịch lắp đặt')) {
            $result = $result->where('ir.status', '!=', 3);
        } else if ($request->type == 'plan' && Auth::user()->can('Quản lý lịch lắp đặt')) {
            $result = $result->where('ir.status', 2);
        } else $result = $result->where('ir.created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('ir.created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('ir.code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->contract)) {
            $result = $result->where(function($q) use ($request) {
                $q->where('c.code', 'like', '%'.$request->contract.'%')->orWhere('sc.code', 'like', '%'.$request->contract.'%');
            });
        }

        if (!empty($request->customer)) {
            $result = $result->where('customer_id', $request->customer);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('ir.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('ir.created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->order)) {
            $result = $result->orderBy('ir.id', 'DESC');
        }

        return $result;
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canCancel() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->can('Quản lý lịch lắp đặt');
    }

    public function canView() {
        return Auth::user()->id == $this->created_by ||
            Auth::user()->hasRole('Super Admin') ||
            ($this->status != 3 && Auth::user()->can('Quản lý lịch lắp đặt'));
    }

    function generateCode() {
        $this->code = "YCLĐ-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncProductExportRequests($ids) {
        ProductExportRequest::where('install_request_id', $this->id)
            ->update([
                'install_request_id' => null,
                'install_status' => ProductExportRequest::CHO_YEU_CAU
            ]);
        foreach($ids as $id) {
            $req = ProductExportRequest::find($id);
            $req->install_request_id = $this->id;
            $req->install_status = $this->status == 3 ? ProductExportRequest::DANG_YEU_CAU : ProductExportRequest::DA_YEU_CAU;
            $req->save();
        }
    }

    public function cancel() {
        $this->status = 4;
        $this->save();

        ProductExportRequest::where('install_request_id', $this->id)
            ->update([
                'install_request_id' => null,
                'install_status' => ProductExportRequest::CHO_YEU_CAU
            ]);
    }

    public function send() {
        $this->send_date = Carbon::now();
        $this->save();

        foreach (Employee::withPermission('Quản lý lịch lắp đặt') as $user) {
            $notification = new Notification();
            $notification->url = route("InstallRequest.show", $this->id, false);
            $notification->content = Auth::user()->fullname." vừa tạo yêu cầu lắp đặt: <b>".$this->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $user;
            $notification->created_by = Auth::user()->id;
            $notification->created_at = Carbon::now();
            $notification->updated_at = Carbon::now();
            $notification->save();
            Redis::publish("user_notification_".$user, messageFromNotification($notification));
        }
    }

    public function getPrintTemplateAttribute() {
        $template_id = ReportTemplate::YEU_CAU_LAP_DAT;
        $template = ReportTemplate::where('id', $template_id)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['TEN_CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGUOI_YEU_CAU'] = $this->employee_create->info->fullname;
        $result['NGAY_YEU_CAU'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_DUYET'] = $this->approver ? $this->approver->info->fullname : '';
        $result['SO_PHIEU'] = $this->code;
        $result['PHONG_BAN'] = $this->department->name;
        $result['SDT_NGUOI_YEU_CAU'] = $this->employee_phone;
        $result['NGAY_BGNT'] = Carbon::parse($this->hand_over_date)->format('d/m/Y');
        $result['NOI_DUNG_CONG_VIEC'] = $this->work_content;
        $result['KE_HOACH'] = $this->plan;
        $result['LUU_Y_KHAC'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        foreach ($this->products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td>'.$product->model_name.'</td>';
            $data = $data.'<td>'.$product->code.'</td>';
            $data = $data.'<td>'.$product->unit_name.'</td>';
            $data = $data.'<td style="text-align: center">'.formatCurrency($product->qty).'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '<tr>
                <td style="text-align: center" colspan="5"><b>Tổng cộng</b></td>
                <td style="text-align: center"><b>'.formatCurrency($this->sum_qty).'</b></td>
            </tr>
            </tbody>
        </table>';
        return $result;
    }

    public function getProductsAttribute() {
        $products = [];
        foreach($this->product_export_requests as $req) {
            if ($req->status == 6) continue;
            foreach($req->products as $p) {
                if (!$p->need_export) continue;
                $exist = array_find_index($products, function($el) use ($p) {
                    return $el['product_id'] == $p['product_id'] && $el['unit_id'] == $p['unit_id'];
                });
                if ($exist != -1) $products[$exist]->qty += $p->qty;
                else array_push($products, $p);
            }
        }
        return $products;
    }

    public function getSumQtyAttribute() {
        $result = 0;
        foreach($this->products as $p) {
            $result += $p->qty;
        }
        return $result;
    }

    public function process($status = 3) {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        foreach ($this->product_export_requests as $req) {
            $req->install_status = ProductExportRequest::DANG_GIAO_LICH;
            $req->save();
        }

        $notification = new Notification();
        $notification->url = route("InstallRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname." đang tiếp nhận yêu cầu lắp đặt <b>".$this->code."</b>";
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;
        $notification->save();
        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }
}
