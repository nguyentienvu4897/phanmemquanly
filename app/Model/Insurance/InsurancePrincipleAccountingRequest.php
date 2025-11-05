<?php

namespace App\Model\Insurance;

use App\BaseModel;
use App\Employee;
use App\Model\Sale\Supplier;
use Auth;
use Illuminate\Support\Facades\DB;

class InsurancePrincipleAccountingRequest extends BaseModel {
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

    protected $dates = ['created_at', 'updated_at', 'accounting_date'];

    public const DANG_TAO = 1;
    public const CHO_DUYET = 2;
    public const TU_CHOI = 3;
    public const DA_DUYET = 4;
    public const DANG_HACH_TOAN = 4;
    public const DA_HACH_TOAN = 5;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'primary'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::TU_CHOI,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_HACH_TOAN,
            'name' => 'Đang hạch toán',
            'type' => 'success',
        ],
        [
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ]
    ];

    public const TYPES = [
        [
            'id' => 1,
            'name' => 'Công nợ bảo hiểm',
        ],
        [
            'id' => 2,
            'name' => 'Công nợ dịch vụ thuê ngoài',
        ]
    ];

    public const TYPE = [
        1 => 'Công nợ bảo hiểm',
        2 => 'Công nợ dịch vụ thuê ngoài',
    ];

    /**
     * @return BelongsTo
     */
    public function approve_created()
    {
        return $this->belongsTo('App\Employee', 'approved_by', 'id');
    }

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo|Employee
     */
    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approved_by', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * @return bool
     */
    public function canAccounting()
    {
        return auth()->user()->can('Hạch toán yêu cầu làm dịch vụ') && $this->status == self::CHO_DUYET;
    }

    public function canApprove ()
    {
        if ($this->status == self::CHO_DUYET && auth()->user()->can('Duyệt yêu cầu hạch toán dịch vụ cần mua')) {
            return true;
        }
        return false;
    }

    public function generateCode() {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $this->code =$company_code . ".YCHTMDV.".generateCode(5, $this->id);
        $this->save();
    }

    public static function searchByFilter($request)
    {
        $query = self::query();
        $logged_user = auth()->user();
        $user = auth()->user();
        if ($request->type == 'all') {
            if ($logged_user->hasPermissionTo('Xem yêu cầu hạch toán dịch vụ cần mua của tổng công ty')) {
            } else if ($logged_user->hasPermissionTo('Xem yêu cầu hạch toán dịch vụ cần mua của công ty')) {
                $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                });
            } else if ($logged_user->hasPermissionTo('Xem yêu cầu hạch toán dịch vụ cần mua của phòng ban')) {
                $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('department_id', $logged_user->info->department_id);
                });
            } else if ($logged_user->hasPermissionTo('Xem yêu cầu hạch toán dịch vụ cần mua của bộ phận')) {
                $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('part_id', $logged_user->info->part_id);
                });
            } else {
                $query->where('created_by', $logged_user->id);
            }

            $query->whereIn('status', [self::CHO_DUYET, self::DA_DUYET, self::DA_HACH_TOAN]);
        } elseif ($request->type === 'forAccounting') {
            $query->whereIn('status', [self::CHO_DUYET, self::DA_DUYET, self::DA_HACH_TOAN])
                ->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                });
        } elseif ($request->type === 'wait_approve') {
            $query->whereIn('status', [self::CHO_DUYET])
                ->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                });
        } else {
            $query->where('created_by', '=', Auth::id());
        }

        if ($request->code) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->insurance_principle_contract_code) {
            $query->where('insurance_principle_contract_code', 'like', '%' . $request->insurance_principle_contract_code . '%');
        }

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if (!empty($request->status)) {
            $query->where('type', $request->status);
        }

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->company || $request->department || $request->part) {
            if ($request->company) {
                $query->where('company_id', $request->company);
            }

            if ($request->department) {
                $query->where('department_id', $request->department);
            }

            if ($request->part) {
                $query->where('part_id', $request->part);
            }
        }


        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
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

    public static function type_for_select($ignore = [])
    {
        $result = [];
        foreach (self::TYPE as $key => $name) {
            if (in_array($key, $ignore)) continue;
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public static function searchByFilterData($request)
    {
        $query = self::query()
            ->where('status', self::CHO_DUYET);
        $logged_user = auth()->user();
        $user = auth()->user();

        if ($request->code) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->insurance_principle_additional_code) {
            $query->where(function($q) use ($request) {
                $q->where('insurance_principle_form_code', 'like', '%' . $request->insurance_principle_form_code . '%')
                    ->orWhere('insurance_principle_additional_code', 'like', '%' . $request->insurance_principle_additional_code . '%');
            });
        }

        if (!empty($request->buy_contract2_code)) {
            $query->where('buy_contract2_code', $request->buy_contract2_code);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        return $query;
    }
}
