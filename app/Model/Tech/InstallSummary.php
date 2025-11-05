<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Warehouse\ProductExportRequest;
use Auth;
use DB;
use \Carbon\Carbon;
use File;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Helpers\FileHelper;

class InstallSummary extends BaseModel
{

    public CONST DA_THANH_TOAN = 1;
    public CONST DA_DUYET = 2;
    public CONST DANG_TAO = 3;

    public CONST STATUSES = [
        [
            'id' => self::DA_THANH_TOAN,
            'name' => 'Đã thanh toán',
            'type' => 'success'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
    ];

    public function employees() {
        return $this->hasMany(InstallSummaryEmployee::class, 'parent_id', 'id');
    }

    public function members() {
        return $this->hasMany(InstallSummaryMember::class, 'parent_id', 'id');
    }

    public function products() {
        return $this->hasMany(InstallSummaryProduct::class, 'parent_id', 'id');
    }

    public function install_accessories() {
        return $this->hasMany(InstallSummaryInstallAccessory::class, 'parent_id', 'id');
    }

    public function other_costs() {
        return $this->hasMany(InstallSummaryOtherCost::class, 'parent_id', 'id');
    }

	public function stays() {
        return $this->hasMany(InstallSummaryStay::class, 'parent_id', 'id');
    }

	public function incurred_works() {
        return $this->hasMany(InstallSummaryIncurredWork::class, 'parent_id', 'id');
    }

    public function install_plans() {
        return $this->belongsToMany(InstallPlan::class, InstallSummaryHasInstallPlan::class, 'install_summary_id', 'install_plan_id');
    }

    public function managers() {
        return $this->belongsToMany(Employee::class, EmployeeHasInstallSummary::class, 'install_summary_id', 'employee_id');
    }

    public function contract() {
        return $this->belongsTo('App\Contract', 'contract_id','id');
    }

    public function service_contract() {
        return $this->belongsTo('App\Model\Sale\ServiceContract', 'service_contract_id','id');
    }

    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function employee() {
        return $this->belongsTo(Employee::class, 'employee_id','id');
    }

	public function advances() {
        return $this->hasMany(InstallAdvance::class, 'install_summary_id', 'id');
    }

    public function getReqContractAttribute() {
        return $this->contract ?: $this->service_contract;
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'install_plans' => function($q) {
                    $q->with([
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
                        'employees' => function($q) {
                            $q->with([
                                'employee' => withInfo()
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
                    $q->with(['roads']);
                },
                'members' => function($q) {
                    $q->with(['dates']);
                },
                'products' => function($q) {
                    $q->with([
                        'checksheet_indexes' => function($q) {
                            $q->with([
                                'details' => function($q) {
                                    $q->with([
                                        'items'
                                    ]);
                                }
                            ]);
                        }
                    ]);
                },
                'install_accessories',
                'other_costs' => function($q) {
                    $q->with([
                        'attachments'
                    ]);
                },
				'stays' => function($q) {
                    $q->with([
                        'attachments'
                    ]);
                },
				'incurred_works' => function($q) {
                    $q->with([
                        'attachments'
                    ]);
                },
                'managers' => withInfo(),
                'employee' => withInfo(true),
                'employee_create' => withInfo()
            ])
            ->first();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'install_plans' => function($q) {
                    $q->select(['install_plans.id', 'install_plans.code', 'install_plans.delivery_place']);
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
                        'roads' => function($q) {
                            $q->with([
                                'transport_type'
                            ]);
                        },
                        'employee' => withInfo()
                    ]);
                },
                'members' => function($q) {
                    $q->with([
                        'dates',
                        'employee' => withInfo()
                    ]);
                },
                'products' => function($q) {
                    $q->with([
                        'checksheet_indexes' => function($q) {
                            $q->with([
                                'details' => function($q) {
                                    $q->with([
                                        'items'
                                    ]);
                                }
                            ]);
                        },
                        'product' => function($q) {
                            $q->select(['id', 'norm']);
                        }
                    ]);
                },
                'install_accessories',
                'other_costs' => function($q) {
                    $q->with([
                        'attachments',
                        'employee' => withInfo()
                    ]);
                },
				'stays' => function($q) {
                    $q->with([
                        'attachments',
						'employee' => withInfo()
                    ]);
                },
				'incurred_works' => function($q) {
                    $q->with([
                        'attachments'
                    ]);
                },
                'managers' => withInfo(),
                'employee' => withInfo(true),
                'employee_create' => withInfo()
            ])
            ->first();
    }

	public static function getDataForPaymentRequest($id) {
        return self::where('id', $id)
            ->with([
				'install_plans' => function($q) {
                    $q->select(['install_plans.id', 'install_plans.code', 'install_plans.delivery_place']);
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
                        'roads' => function($q) {
                            $q->with([
                                'transport_type'
                            ]);
                        },
                        'employee' => withInfo()
                    ]);
                },
                'members' => function($q) {
                    $q->with([
                        'dates',
                        'employee' => withInfo()
                    ]);
                },
                'products' => function($q) {
                    $q->with([
                        'product' => function($q) {
                            $q->select(['id', 'norm']);
                        }
                    ]);
                },
                'install_accessories',
                'other_costs' => function($q) {
                    $q->with([
                        'attachments',
                        'employee' => withInfo()
                    ]);
                },
				'stays' => function($q) {
                    $q->with([
                        'attachments',
						'employee' => withInfo()
                    ]);
                },
				'incurred_works' => function($q) {
                    $q->with([
                        'attachments'
                    ]);
                },
				'advances' => function($q) {
                    $q->where('status', InstallAdvance::DA_DUYET)
						->with([
							'approver' => withInfo(true)
						]);
                },
                'employee' => withInfo(true),
                'employee_create' => withInfo(true)
            ])
            ->first();
    }

	public static function getDataForAdvance($id) {
        return self::where('id', $id)
            ->with([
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
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::from('install_summaries as is')
            ->select(['is.*'])
            ->leftJoin('contracts as c', 'is.contract_id', '=', 'c.id')
            ->leftJoin('service_contracts as sc', 'is.service_contract_id', '=', 'sc.id')
            ->with([
                'employee_create' => withInfo(),
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                },
                'contract' => function($q) {
                    $q->select(['id', 'code']);
                },
                'service_contract' => function($q) {
                    $q->select(['id', 'code']);
                }
            ]);

		if ($request->type == 'advance') {
			$result = $result->where('is.created_by', Auth::user()->id)
				->where('is.status', self::DANG_TAO);
		} else if ($request->type == 'payment_request') {
			$ids = EmployeeHasInstallSummary::where('employee_id', Auth::user()->id)->pluck('install_summary_id')->toArray();
			$result = $result->whereIn('is.id', $ids)->where('is.status', self::DA_DUYET);
		} else $result = $result->where('is.created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('is.created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('is.code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->plan)) {
            $plan_ids = InstallPlan::where('code', 'like', '%'.$request->plan.'%')->pluck('id')->toArray();
            $ids = InstallsummaryHasInstallPlan::whereIn('install_plan_id', $plan_ids)->pluck('install_summary_id')->toArray();
            $result = $result->whereIn('is.id', $ids);
        }

        if (!empty($request->contract)) {
            $result = $result->where(function($q) use ($request) {
                $q->where('c.code', 'like', '%'.$request->contract.'%')->orWhere('sc.code', 'like', '%'.$request->contract.'%');
            });
        }

        if (!empty($request->customer)) {
            $result = $result->where('is.customer_id', $request->customer);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('is.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('is.created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->order)) {
            $result = $result->orderBy('is.id', 'DESC');
        }

        return $result;
    }

    public function getManagerIds() {
        return EmployeeHasInstallSummary::where('install_summary_id', $this->id)->pluck('employee_id')->toArray();
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        return Auth::user()->id == $this->created_by || in_array(Auth::user()->id, $this->manager_ids) || Auth::user()->can('Quản lý lắp đặt');
    }

    public function canUpdateEmployees() {
        return $this->status == self::DANG_TAO && (Auth::user()->id == $this->created_by || in_array(Auth::user()->id, $this->manager_ids));
    }

	public function canAdvance() {
        return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
    }

	public function canPaymentRequest() {
		return EmployeeHasInstallSummary::where('employee_id', Auth::user()->id)->where('install_summary_id', $this->id)->first();
	}

    function generateCode() {
        $this->code = "THLĐ-".generateCode(5, $this->id);
        $this->save();
    }

    public function getPrintTemplateAttribute() {
        $template_id = ReportTemplate::TONG_HOP_LAP_DAT;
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

        return $result;
    }

    public function syncPlans($plans) {
        $plan_ids = InstallSummaryHasInstallPlan::where('install_summary_id', $this->id)->pluck('install_plan_id')->toArray();
        InstallSummaryHasInstallPlan::where('install_summary_id', $this->id)->delete();

        InstallPlan::whereIn('id', $plan_ids)->update(['status' => 1]);
        $this->install_plans()->sync($plans);
        InstallPlan::whereIn('id', $plans)->update(['status' => 5]);
    }

    public function syncEmployees($items) {
        InstallSummaryEmployeeRoad::where('install_summary_id', $this->id)->delete();
        InstallSummaryEmployee::where('parent_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryEmployee();
                $item->parent_id = $this->id;
                $item->employee_id = $i['employee_id'];
                $item->save();
                $item->syncRoads(setDefault($i, 'roads'));
            }
        }
    }

    public function syncMembers($items) {
        InstallSummaryMemberDate::where('install_summary_id', $this->id)->delete();
        InstallSummaryMember::where('parent_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryMember();
                $item->parent_id = $this->id;
                $item->employee_id = $i['employee_id'];
				$item->work_coefficient = $i['work_coefficient'];
                $item->work_days = setDefault($i, 'work_days', 0);
                $item->save();
                $item->syncDates(setDefault($i, 'dates'));
            }
        }
    }

    public function syncProducts($items) {
        InstallSummaryProductChecksheetIndexDetailItem::where('install_summary_id', $this->id)->delete();
        InstallSummaryProductChecksheetIndexDetail::where('install_summary_id', $this->id)->delete();
        InstallSummaryProductChecksheetIndex::where('install_summary_id', $this->id)->delete();
        InstallSummaryProduct::where('parent_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryProduct();
                $item->parent_id = $this->id;
                $item->product_id = $i['product_id'];
                $item->product_name = $i['product_name'];
                $item->code = $i['code'];
                $item->unit_id = $i['unit_id'];
                $item->unit_name = $i['unit_name'];
                $item->model_id = $i['model_id'];
                $item->model_name = $i['model_name'];
                $item->unit_coefficient = $i['unit_coefficient'];
                $item->exported_qty = $i['exported_qty'];
                $item->installed_qty = $i['installed_qty'];
                $item->completed_qty = $i['completed_qty'];
                $item->real_work_norm = $i['real_work_norm'];
                $item->real_work = $i['real_work'];
                $item->save();
                $item->syncChecksheetIndexes(setDefault($i, 'checksheet_indexes'));
            }
        }
    }

    public function syncOtherCosts($items) {
        if ($items) {
            $exists = array_filter(array_map("getId", $items));
            InstallSummaryOtherCost::where('parent_id', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($items as $i) {
                $item = null;
                if (isset($i['id'])) {
                    $item = InstallSummaryOtherCost::find($i['id']);
                }
                if (!$item) $item = new InstallSummaryOtherCost();

                $item->parent_id = $this->id;
                $item->employee_id = $i['employee_id'];
                $item->cost_id = $i['cost_id'];
                $item->name = $item->cost->name;
                $item->created_date = $i['created_date'];
                $item->price = $i['price'];
                $item->qty = $i['qty'];
                $item->note = setDefault($i, 'note');
                $item->save();
                $item->syncAttachments(setDefault($i, 'attachments'), setDefault($i, 'delete_attachments'));
            }
        } else {
            InstallSummaryOtherCost::where('parent_id', $this->id)->delete();
        }
    }

	public function syncStays($items) {
        if ($items) {
            $exists = array_filter(array_map("getId", $items));
            InstallSummaryStay::where('parent_id', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($items as $i) {
                $item = null;
                if (isset($i['id'])) {
                    $item = InstallSummaryStay::find($i['id']);
                }
                if (!$item) $item = new InstallSummaryStay();

                $item->parent_id = $this->id;
                $item->employee_id = $i['employee_id'];
                $item->from_date = $i['from_date'];
				$item->to_date = $i['to_date'];
                $item->price = $i['price'];
                $item->qty = $i['qty'];
				$item->total_price = $item->price * $item->qty;
				$item->living_price = setDefault($i, 'living_price', 0);
				$item->total_living_price = $item->living_price * $item->qty;
				$item->night_qty = $i['night_qty'];
				$item->has_ticket = setDefault($i, 'has_ticket') == 'true';
                $item->save();
                $item->syncAttachments(setDefault($i, 'attachments'), setDefault($i, 'delete_attachments'));
            }
        } else {
            InstallSummaryStay::where('parent_id', $this->id)->delete();
        }
    }

	public function syncIncurredWorks($items) {
        if ($items) {
            $exists = array_filter(array_map("getId", $items));
            InstallSummaryIncurredWork::where('parent_id', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($items as $i) {
                $item = null;
                if (isset($i['id'])) {
                    $item = InstallSummaryIncurredWork::find($i['id']);
                }
                if (!$item) $item = new InstallSummaryIncurredWork();

                $item->parent_id = $this->id;
                $item->content = $i['content'];
                $item->work = $i['work'];
                $item->price = $i['price'];
                $item->note = setDefault($i, 'note');
                $item->save();
                $item->syncAttachments(setDefault($i, 'attachments'), setDefault($i, 'delete_attachments'));
            }
        } else {
            InstallSummaryIncurredWork::where('parent_id', $this->id)->delete();
        }
    }

    public function syncInstallAccessories($items) {
        InstallSummaryInstallAccessory::where('parent_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryInstallAccessory();
                $item->parent_id = $this->id;
                $item->product_id = $i['product_id'];
                $item->product_name = $item->product->name;
                $item->code = $item->product->code;
                $item->unit_id = $i['unit_id'];
                $item->unit_name = $item->unit->name;
                $item->qty = $i['qty'];
                $item->buy_price = setDefault($i, 'buy_price');
                $item->save();
            }
        }
    }

	public function checkAdvance() {
		$json = new \stdClass();
		$json->success = false;

		$not_approved = InstallAdvance::where('install_summary_id', $this->id)
			->where('status', '!=', InstallAdvance::DA_DUYET)
			->first();
		if ($not_approved) {
			$json->message = "Có đề nghị tạm ứng chưa duyệt";
			return $json;
		}

		$json->success = true;
		return $json;
	}
}
