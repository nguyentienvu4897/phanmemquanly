<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Product;
use App\Contract;
use App\Model\Product\Unit;
use Auth;
use DB;
use \Carbon\Carbon;
use File;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Helpers\FileHelper;

class InstallEstimate extends BaseModel
{
    public CONST DA_DUYET = 1;
    public CONST CHO_DUYET = 2;
    public CONST DANG_TAO = 3;

    public CONST STATUSES = [
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
    ];

	public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
			$user = $model->req_contract->employee_create;
            $model->company_id = $user->info->company_id;
            $model->department_id = $user->info->department_id;
			$model->part_id = $user->info->part_id;
			$model->employee_id = $user->id;
        });
    }

    public function products() {
        return $this->hasMany(InstallEstimateProduct::class, 'parent_id', 'id');
    }

    public function other_costs() {
        return $this->hasMany(InstallEstimateOtherCost::class, 'parent_id', 'id');
    }

    public function contract() {
        return $this->belongsTo('App\Contract', 'contract_id','id');
    }

    // public function service_contract() {
    //     return $this->belongsTo('App\Model\Sale\ServiceContract', 'service_contract_id','id');
    // }

    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function getReqContractAttribute() {
        return $this->contract ?: $this->service_contract;
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'contract' => function($q) {
                    $q->with([
                        'employee_create' => withInfo(true)
                    ]);
                },
                'customer' => function($q) {
                    $q->select(['id', 'fullname', 'code', 'mobile']);
                },
                'products' => function($q) {
                    $q->with([
                        'product' => function($q) {
							$q->select(['id', 'norm']);
						}
                    ]);
                },
                'other_costs',
                'employee_create' => withInfo()
            ])
            ->first();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
				'contract' => function($q) {
                    $q->with([
                        'employee_create' => withInfo(true)
                    ]);
                },
                'customer' => function($q) {
                    $q->select(['id', 'fullname', 'code', 'mobile']);
                },
                'products',
                'other_costs',
                'employee_create' => withInfo()
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::from('install_estimates as ie')
            ->select(['ie.*'])
            ->leftJoin('contracts as c', 'ie.contract_id', '=', 'c.id')
            // ->leftJoin('service_contracts as sc', 'is.service_contract_id', '=', 'sc.id')
            ->with([
                'employee_create' => withInfo(),
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                },
                'contract' => function($q) {
                    $q->select(['id', 'code', 'type']);
                },
                // 'service_contract' => function($q) {
                //     $q->select(['id', 'code']);
                // }
            ]);

		if ($request->type == 'approve' && Auth::user()->can('Kiểm soát chi phí lắp đặt')) {
			$result = $result->where('ie.status', '!=', self::DANG_TAO)
				->whereIn('ie.created_by', Auth::user()->company_members);
		} else $result = $result->where('ie.created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('ie.created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('ie.code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->contract)) {
            $result = $result->where(function($q) use ($request) {
                $q->where('c.code', 'like', '%'.$request->contract.'%');
				// ->orWhere('sc.code', 'like', '%'.$request->contract.'%');
            });
        }

        if (!empty($request->customer)) {
            $result = $result->where('ie.customer_id', $request->customer);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('ie.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('ie.created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->order)) {
            $result = $result->orderBy('ie.id', 'DESC');
        }

        return $result;
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
    }

	public function canDelete() {
        return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        return Auth::user()->id == $this->created_by || Auth::user()->can('Kiểm soát chi phí lắp đặt');
    }

	public function canApprove() {
        return false;
    }

	public function canReject() {
        return false;
    }

    function generateCode() {
        $this->code = "DTCPLĐ-".generateCode(5, $this->id);
        $this->save();
    }

    public function getPrintTemplateAttribute() {
        $template_id = ReportTemplate::DU_TOAN_CHI_PHI_LAP_DAT;
        $template = ReportTemplate::where('id', $template_id)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        return $template;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['TEN_CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;

        return $result;
    }

    public function syncProducts($items) {
        InstallEstimateProduct::where('parent_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallEstimateProduct();
                $item->parent_id = $this->id;
                $item->product_id = $i['product_id'];
                $item->product_name = $i['product_name'];
                $item->code = $i['code'];
                $item->unit_id = $i['unit_id'];
                $item->unit_name = $i['unit_name'];
                $item->model_id = $i['model_id'];
                $item->model_name = $i['model_name'];
                $item->unit_coefficient = $i['unit_coefficient'];
                $item->qty = $i['qty'];
                $item->base_recipe_work_norm = $i['base_recipe_work_norm'];
                $item->save();
            }
        }
    }

    public function syncOtherCosts($items) {
		InstallEstimateOtherCost::where('parent_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallEstimateOtherCost();
                $item->parent_id = $this->id;
                $item->name = $i['name'];
                $item->price = $i['price'];
                $item->qty = $i['qty'];
                $item->note = setDefault($i, 'note');
                $item->save();
            }
        }
    }

	public function removeFromDB() {
		InstallEstimateProduct::where('parent_id', $this->id)->delete();
		InstallEstimateOtherCost::where('parent_id', $this->id)->delete();

		$this->req_contract->not_install_estimated();

		$this->delete();
	}

	public function send() {
		Notification::sendNotifyWithPermissionInCompany("Kiểm soát chi phí lắp đặt", route('InstallEstimate.show', $this->id, false), Auth::user()->fullname." vừa gửi dự toán chi phí lắp đặt <b>".$this->code."</b>");
    }
}
