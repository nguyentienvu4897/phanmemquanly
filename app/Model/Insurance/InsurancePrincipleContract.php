<?php

namespace App\Model\Insurance;

use App\BaseModel;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Supplier;
use Auth;
use Illuminate\Support\Facades\DB;

class InsurancePrincipleContract extends BaseModel {

    protected $guarded = [];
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

    protected $fillable = [
        'code',
        'premium_rate',
        'contract_signing_date',
        'supplier_id',
        'account_number',
        'tax_code',
        'account_name',
        'business_address',
        'bank_name',
        'customer_mobile',
        'bank_province_id',
        'bank_branch',
        'customer_contact_name',
        'customer_contact_phone',
        'customer_contact_email',
        'customer_agent_name',
        'customer_agent_position',
        'code_input',
        'note',
        'attachments',
        'status',
        'type',
        'created_by',
        'updated_by',
        'approved_by',
        'approved_time',
        'customer_agent_id',
        'customer_contact_id'
    ];

    protected $dates = ['created_at', 'updated_at', 'contract_signing_date'];

    public const DANG_TAO = 1;
	public const DA_DUYET = 2;
	public const DA_HUY = 3;

    public CONST STATUSES = [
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
            'name' => 'Hết hiệu lực',
            'type' => 'danger'
        ],
    ];

    public CONST TYPES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'primary'
        ],
        [
            'id' => 2,
            'name' => 'Có hiệu lực',
            'type' => 'success'
        ],
        [
            'id' => 3,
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

    public function generateCode() {
        $this->code ="HĐNTBH-".generateCode(5, $this->id);
        $this->save();
    }

    public static function searchByFilter($request)
    {
        $query = self::query();
        $user = auth()->user();
        if ($request->type == "all") {
            if ($user->can('Xem bảo hiểm theo tổng công ty')) {
            } else if ($user->can('Xem bảo hiểm theo công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else if ($user->can('Xem bảo hiểm theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();
                $query->whereIn('department_id', $department_ids);
            } else if ($user->can('Xem bảo hiểm theo bộ phận')) {
                $part_ids = EmployeeManagePart::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('part_id')->toArray();
                $query->whereIn('part_id', $part_ids);
            } else {
                $query->where('created_by', $user->id);
            }
            $query->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else {
            $query->where('created_by', $user->id);
        }

        if ($request->code) {
            $query->where('code_input', 'like', '%' . $request->code . '%');
        }

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if (!empty($request->status)) {
            $query->where('type', $request->status);
        }

        if (!empty($request->premium_rate)) {
            $query->where('premium_rate', $request->premium_rate);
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

    public function canApproved() {
        return $this->status == self::DA_DUYET;
    }
}
