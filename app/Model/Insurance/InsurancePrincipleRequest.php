<?php

namespace App\Model\Insurance;

use App\BaseModel;
use App\Model\Common\Nation;
use App\Model\Order\Port;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\Warehouse;
use Auth;
use Illuminate\Support\Facades\DB;

class InsurancePrincipleRequest extends BaseModel {

    // protected $guarded = [];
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
        'contract_code',
        'insurance_principle_contract_id',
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
        'note',
        'company_account_id',
        'lc_number',
        'invoice2_code',
        'buy_contract2_code',
        'waybill_number',
        'package_number',
        'weight',
        'product_name',
        'insurance_number',
        'insurance_number_currency_id',
        'nation_id',
        'warehouse_id',
        'start_port_id',
        'end_port_id',
        'convey',
        'packaging_label',
        'queuing_method',
        'shipping_method',
        'vehicle_number_name',
        'start_date',
        'currency_id',
        'total_insurance_number',
        'address_province_id',
        'dealine_date',
        'status',
        'type',
        'created_by',
        'updated_by',
        'approved_by',
        'approved_time',
        'company_id',
        'department_id',
        'part_id',
        'invoice2_id',
        'buy_contract2_id',
        'invoice2_date'
    ];

    protected $dates = ['created_at', 'updated_at', 'contract_signing_date'];

    public const DANG_TAO = 1;
	public const DA_DUYET = 2;
    public const DA_CO_DON = 3;
	public const DA_HUY = 4;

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
            'name' => 'Đã có đơn',
            'type' => 'success'
        ],
        [
            'id' => 4,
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
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 3,
            'name' => 'Đã có đơn',
            'type' => 'success'
        ],
        [
            'id' => 4,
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

    public function generateCode() {
        $this->code = \Auth::user()->info->company->code . ".PYCBH.".generateCode(5, $this->id);
        $this->save();
    }

    public static function searchByFilter($request)
    {
        $query = self::query();
        $logged_user = auth()->user();
        $user = auth()->user();
        // if ($request->type == "index") {
        //     $query->where('status', 1);
        // } else if ($request->type == "list") {
        //     $query->where('status', 2);
        // }
        if ($request->type == "all") {
            if ($user->can('Xem bảo hiểm theo tổng công ty')) {
                $userId = $user->id;
                $query->where(function($q) use ($userId) {
                    $q->whereIn('status', [2, 3, 4])
                    ->orWhere('created_by', $userId);
                });
            } else if ($user->can('Xem bảo hiểm theo công ty')) {
                $query->where(function($q) use ($user) {
                    $q->where('company_id', $user->info->company_id)
                    ->whereIn('status', [2, 3, 4]);
                })
                ->orWhere('created_by', $user->id);
            } else if ($user->can('Xem bảo hiểm theo phòng ban')) {
                $query->where(function($q) use ($user) {
                    $q->where('department_id', $user->info->department_id)
                    ->whereIn('status', [2, 3, 4]);
                })
                ->orWhere('created_by', $user->id);
            } else if ($user->can('Xem bảo hiểm theo bộ phận')) {
                $query->where(function($q) use ($user) {
                    $q->where('part_id', $user->info->part_id)
                    ->whereIn('status', [2, 3, 4]);
                })
                ->orWhere('created_by', $user->id);
            } else {
                $query->where('created_by', $user->id);
            }
        } else if ($request->type == "accept") {
            $query->whereIn('status', [2, 3]);
        } else {
            $query->where('created_by', $user->id);
        }

        if ($request->code) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->contract_code) {
            $query->where('contract_code', 'like', '%' . $request->contract_code . '%');
        }

        if ($request->invoice2_code) {
            $query->where('invoice2_code', 'like', '%' . $request->invoice2_code . '%');
        }

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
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

    public function canInsuranceForm() {
        return $this->status == self::DA_DUYET;
    }
}
