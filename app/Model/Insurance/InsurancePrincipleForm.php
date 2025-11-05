<?php

namespace App\Model\Insurance;

use App\BaseModel;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Nation;
use App\Model\Order\Port;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\Warehouse;
use Auth;
use Illuminate\Support\Facades\DB;

class InsurancePrincipleForm extends BaseModel {

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->part_id = auth()->user()->info->part_id;
            $model->save();
        });
    }

    protected $guarded = [];

    protected $dates = ['created_at', 'updated_at', 'contract_signing_date'];

    public const DANG_TAO = 1;
	public const DA_DUYET = 2;
    public const DANG_HACH_TOAN = 3;
    public const DA_HACH_TOAN = 4;
	public const DA_HUY = 5;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 3,
            'name' => 'Đang hạch toán',
            'type' => 'success'
        ],
        [
            'id' => 4,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Hết hiệu lực',
            'type' => 'danger'
        ],
    ];

    public CONST TYPES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Có hiệu lực',
            'type' => 'success'
        ],
        [
            'id' => 3,
            'name' => 'Đang hạch toán',
            'type' => 'success'
        ],
        [
            'id' => 4,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Hết hiệu lực',
            'type' => 'danger'
        ],
    ];

    /**
     * @return BelongsTo
     */
    public function approve_created()
    {
        return $this->belongsTo('App\Employee', 'approved_by', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * @return BelongsTo
     */
    public function nation()
    {
        return $this->belongsTo(Nation::class, 'nation_id');
    }

    /**
     * @return BelongsTo
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function start_port() {
        return $this->belongsTo(Port::class, 'start_port_id');
    }

    public function end_port() {
        return $this->belongsTo(Port::class, 'end_port_id');
    }


    public function insurance_principle_additional()
    {
        return $this->hasOne(InsurancePrincipleAdditional::class, 'insurance_principle_form_id');
    }

    public function generateCode() {
        $this->code = "DBH-".generateCode(5, $this->id);
        $this->save();
    }

    public static function searchByFilter($request)
    {
        $query = self::query();
        $logged_user = auth()->user();

        // if ($request->type == "index") {
        //     $query->where('status', 1);
        // } else if ($request->type == "list") {
        //     $query->where('status', 2);
        // }
        $user = auth()->user();
        if ($request->type == "all") {
            if ($user->can('Xem bảo hiểm theo tổng công ty')) {
                $userId = $user->id;
                $query->where(function($q) use ($userId) {
                    $q->where('type', '!=', 1)
                    ->orWhere('created_by', $userId);
                });
            } else if ($user->can('Xem bảo hiểm theo công ty')) {
                $query->where(function($q) use ($user) {
                    $q->where('company_id', $user->info->company_id)
                    ->where('type', '!=', 1);
                })
                ->orWhere('created_by', $user->id);
            } else if ($user->can('Xem bảo hiểm theo phòng ban')) {
                $query->where(function($q) use ($user) {
                    $q->where('department_id', $user->info->department_id)
                    ->where('type', '!=', 1);
                })
                ->orWhere('created_by', $user->id);
            } else if ($user->can('Xem bảo hiểm theo bộ phận')) {
                $query->where(function($q) use ($user) {
                    $q->where('part_id', $user->info->part_id)
                    ->where('type', '!=', 1);
                })
                ->orWhere('created_by', $user->id);
            } else {
                $query->where('created_by', $user->id);
            }
        } else {
            $query->where('created_by', $user->id);
        }

        if ($request->code) {
            $query->where('form_code', 'like', '%' . $request->code . '%');
        }

        if ($request->contract_code) {
            $query->where('contract_code', 'like', '%' . $request->contract_code . '%');
        }

        if ($request->invoice2_code) {
            $query->where('invoice2_code', 'like', '%' . $request->invoice2_code . '%');
        }

        if (!empty($request->premium_rate)) {
            $query->where('premium_rate', $request->premium_rate);
        }

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if (!empty($request->status)) {
            $query->where('type', $request->status);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        return $query;
    }

    public static function getFormSearchData($request)
    {
        $query = self::query()->select(['insurance_principle_forms.*'])->with([
            'insurance_principle_additional' => function ($q) {
                $q->where('type', 2);
            }
        ])
        ->where('type', 2);

        $logged_user = auth()->user();

        // if ($request->type == "index") {
        //     $query->where('status', 1);
        // } else if ($request->type == "list") {
        //     $query->where('status', 2);
        // }
        $user = auth()->user();

        if ($request->code) {
            $query->where('form_code', 'like', '%' . $request->code . '%');
        }

        if ($request->contract_code) {
            $query->where('contract_code', 'like', '%' . $request->contract_code . '%');
        }

        if ($request->invoice2_code) {
            $query->where('invoice2_code', 'like', '%' . $request->invoice2_code . '%');
        }

        if (!empty($request->premium_rate)) {
            $query->where('premium_rate', $request->premium_rate);
        }

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->insurance_principle_additional_code)) {
            $query->whereHas('insurance_principle_additional_code', function($q) use ($request) {
                $q->where('additional_code', $request->insurance_principle_additional_code);
            });
        }

        return $query;
    }

    public static function getDataForEmployee($department_id) {
        $objects = self::with([
                'brands' => function($q) {
                    $q->with(['manufactures']);
                },
                'employee_create'=> withInfo(true),
            ])
            ->where('department_in_charge_id', $department_id)
            ->select(['*'])
            ->get();
        $data = [];
        if ($objects->count() < 1) {
            return $data;
        }
        foreach ($objects as $o) {
            foreach ($o->brands ?? [] as $k => $b) {
                $data[$k]['brand_id'] = $b->brand_id;
                foreach ($b->manufactures ?? [] as $km => $m) {
                    $data[$k]['manufactures_id'][$km] = $m->manufactures_id;
                }
            }
        }
		return $data;
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && $this->created_by == auth()->user()->id;
    }

    public function canApproved() {
        return $this->status == self::DA_DUYET;
    }

    public function getDataForPrincipleForm($id)
    {
        $result = InsurancePrincipleRequest::query()->with('supplier')->findOrFail($id);
        return $this->responseSuccess($result);
    }

    public function getDataForBillPaymentRequest($request)
    {
        $status = true;
        $message = '';
        $result = 0;
        $supplier_id = $request->supplier_id;
        $account = Account::query()->where('identify_number', 3311)->first();

        $account_details = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', self::class)
            ->where('supplier_id', $supplier_id)->where('account_id', $account->id)->get();

        foreach($account_details as $account_detail) {
            if ($account_detail->type == AccountDetail::TYPE_HAS) {
                $result += $account_detail->money_value_exchange;

            }
            if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                $result -= $account_detail->money_value_exchange;
            }
        }

        return [$status, $message, $result];
    }
}
