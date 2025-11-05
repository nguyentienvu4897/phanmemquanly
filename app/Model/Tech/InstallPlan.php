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

class InstallPlan extends BaseModel
{
    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đã duyệt',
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
        [
            'id' => 5,
            'name' => 'Đã tổng hợp',
            'type' => 'success'
        ],
    ];

    public function employees() {
        return $this->hasMany('App\Model\Tech\InstallPlanEmployee', 'parent_id', 'id');
    }

    public function install_request() {
        return $this->belongsTo('App\Model\Tech\InstallRequest', 'install_request_id','id');
    }

    public function contract() {
        return $this->belongsTo('App\Contract', 'contract_id','id');
    }

    public function service_contract() {
        return $this->belongsTo('App\Model\Sale\ServiceContract', 'service_contract_id','id');
    }

    public function product_export_requests() {
        return $this->hasMany(ProductExportRequest::class, 'install_plan_id', 'id');
    }

    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id','id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'install_request' => function($q) {
                    $q->with([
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
                    ]);
                },
                'employees',
                'employee_create' => withInfo()
            ])
            ->first();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'install_request' => function($q) {
                    $q->with([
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
                    ]);
                },
                'employees' => function($q) {
                    $q->with([
                        'employee' => withInfo()
                    ]);
                },
                'employee_create' => withInfo()
            ])
            ->first();
    }

    public static function getDataForSummary($id) {
        return self::where('id', $id)
            ->with([
                'install_request' => function($q) {
                    $q->with([
                        'product_export_requests' => function($q) {
                            $q->where('status', 5)
                                ->select(['id', 'code', 'install_plan_id', 'install_request_id'])
                                ->with([
                                    'products' => function($q) {
                                        $q->where('need_export', true)->where('exported_qty', '>', 0)
                                            ->with([
                                                'product' => function($q) {
                                                    $q->select(['id', 'norm', 'group_id'])
                                                        ->with([
                                                            'install_accessories' => function($q) {
                                                                $q->leftJoin('product_units as pu', function($join) {
                                                                    $join->on('product_has_install_accessories.product_id', '=', 'pu.product_id')
                                                                        ->on('product_has_install_accessories.unit_id', '=', 'pu.unit_id');
                                                                })
                                                                ->select(['product_has_install_accessories.*', 'pu.buy_price'])
                                                                ->with([
                                                                    'product' => function($q) {
                                                                        $q->select(['id', 'name', 'code']);
                                                                    },
                                                                    'unit' => function($q) {
                                                                        $q->select(['id', 'name']);
                                                                    }
                                                                ]);
                                                            },
                                                            'group' => function($q) {
                                                                $q->select(['id', 'name', 'checksheet_id'])
                                                                    ->with([
                                                                        'checksheet' => function($q) {
                                                                            $q->select(['id'])
                                                                                ->with([
                                                                                    'details' => function($q) {
                                                                                        $q->with([
                                                                                            'items'
                                                                                        ]);
                                                                                    }
                                                                                ]);
                                                                        }
                                                                    ]);
                                                            }
                                                        ]);
                                                }
                                            ]);
                                    }
                                ]);
                        },
                    ]);
                },
                'contract' => function($q) {
                    $q->with([
                        'employee_create' => withInfo(true)
                    ]);
                },
                'service_contract' => function($q) {
                    $q->with([
                        'employee_create' => withInfo(true)
                    ]);
                },
                'customer' => function($q) {
                    $q->select(['id', 'fullname', 'code', 'mobile']);
                },
                'employees' => function($q) {
                    $q->with([
                        'employee' => withInfo()
                    ]);
                },
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::from('install_plans as ip')
            ->select(['ip.*', 'ir.code as request_code', 'c.code as contract_code', 'sc.code as service_contract_code'])
            ->leftJoin('install_requests as ir', 'ip.install_request_id', '=', 'ir.id')
            ->leftJoin('contracts as c', 'ip.contract_id', '=', 'c.id')
            ->leftJoin('service_contracts as sc', 'ip.service_contract_id', '=', 'sc.id')
            ->with([
                'employee_create' => withInfo(),
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                }
            ]);

        if ($request->type == 'tech' && Auth::user()->can('Quản lý lịch lắp đặt')) {
            $result = $result->where('ip.status', '!=', 3);
        } else if ($request->type == 'install_summary' && Auth::user()->can('Quản lý lắp đặt')) {
            $result = $result->where('ip.status', 1);
        } else $result = $result->where('ip.created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('ip.created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('ip.code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->request_code)) {
            $result = $result->where('ir.code', 'like', '%'.$request->request_code.'%');
        }

        if (!empty($request->contract)) {
            $result = $result->where(function($q) use ($request) {
                $q->where('c.code', 'like', '%'.$request->contract.'%')->orWhere('sc.code', 'like', '%'.$request->contract.'%');
            });
        }

        if (!empty($request->customer)) {
            $result = $result->where('ip.customer_id', $request->customer);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('ip.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('ip.created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->order)) {
            $result = $result->orderBy('ip.id', 'DESC');
        }

        return $result;
    }

    public function syncEmployees($employees) {
        InstallPlanEmployee::where('parent_id', $this->id)->delete();
        if (!$employees) return;
        foreach($employees as $employee) {
            $e = new InstallPlanEmployee();
            $e->parent_id = $this->id;
            $e->employee_id = $employee['employee_id'];
            $e->is_leader = $employee['is_leader'] == 'true';
            $e->save();
        }
    }

    public function cancel() {
        $this->status = 4;
        $this->save();

        $this->install_request->cancel();
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canCancel() {
        return false;
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canSummary() {
        foreach($this->product_export_requests as $req) {
            if (!$req->is_completed) return false;
        }
        return $this->status == 1 && Auth::user()->can('Quản lý lắp đặt');
    }

    public function canUpdateEmployees() {
        return in_array($this->status, [1, 3]) && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        return Auth::user()->id == $this->created_by ||
            Auth::user()->can('Quản lý lắp đặt') ||
            ($this->status != 3 && Auth::user()->id == $this->install_request->created_by);
    }

    function generateCode() {
        $this->code = "LLĐ-".generateCode(5, $this->id);
        $this->save();
    }

    public function approve() {
        $this->approved_time = Carbon::now();
        $this->save();

        foreach ($this->install_request->product_export_requests as $req) {
            $req->install_status = ProductExportRequest::DA_GIAO_LICH;
            $req->install_plan_id = $this->id;
            $req->save();
        }

        $notification = new Notification();
        $notification->url = route("InstallPlan.show", $this->id, false);
        $notification->content = Auth::user()->fullname." vừa tạo lịch lắp đặt <b>".$this->code."</b> cho yêu cầu lắp đặt <b>".$this->install_request->code."</b>";
        $notification->status = 0;
        $notification->receiver_id = $this->install_request->created_by;
        $notification->created_by = Auth::user()->id;
        $notification->save();
        Redis::publish("user_notification_".$this->install_request->created_by, messageFromNotification($notification));
    }

    public function getPrintTemplateAttribute() {
        $template_id = ReportTemplate::LICH_LAP_DAT;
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
        $result['NGAY_YEU_CAU'] = Carbon::parse($this->install_request->created_at)->format('d/m/Y');
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['SO_PHIEU'] = $this->code;
        $result['SO_PHIEU_YEU_CAU'] = $this->install_request->code;
        $result['PHONG_BAN'] = $this->install_request->department->name;
        $result['SDT_NGUOI_YEU_CAU'] = $this->install_request->employee_phone;
        $result['THOI_GIAN_HO_TRO'] = Carbon::parse($this->support_time)->format('d/m/Y H:i');
        $result['THOI_GIAN_DU_KIEN'] = Carbon::parse($this->expect_time)->format('d/m/Y H:i');
        $result['NOI_DUNG_CONG_VIEC'] = $this->install_request->work_content;
        $result['KE_HOACH'] = $this->install_request->plan;
        $result['LUU_Y_KHAC'] = $this->install_request->note;
        $result['CHI_TIET'] = $this->install_request->product_table;
        $result['NHAN_SU'] = $this->employee_table;
        return $result;
    }

    public function getEmployeeTableAttribute() {
        $data = '';
        foreach ($this->employees as $index => $e) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$e->employee->fullname.($e->is_leader ? '(Trưởng nhóm)' : '').'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên nhân viên</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
