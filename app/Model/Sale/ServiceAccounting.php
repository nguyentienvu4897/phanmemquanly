<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Sale\Firm\Contract\FirmContract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;

class ServiceAccounting extends BaseModel
{
    public const DANG_TAO = 1;
    public const DA_DUYET = 2;

    public const DICH_VU = 1;
    public const CHI_PHI = 2;
    public const VAN_CHUYEN = 3;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'primary'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
    ];

    protected $table = 'service_accounting';

    protected $dates = ['created_at', 'updated_at', 'approved_at'];

    protected $fillable = [
        'service_accounting_request_id',
        'contractable_id',
        'contractable_type',
        'status',
        'note',
        'type',
        'payed_cost'
    ];

    /**
     * @return BelongsTo|ServiceAccountingRequest
     */
    public function service_accounting_request()
    {
        return $this->belongsTo(ServiceAccountingRequest::class);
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
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function items()
    {
        return $this->hasMany(ServiceAccountingItem::class);
    }

    /**
     * @return HasMany
     */
    public function costs()
    {
        return $this->hasMany(ServiceAccountingCost::class);
    }

    /**
     * @return MorphMany
     */
    public function accounting()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable')
            ->orderBy('group')
            ->orderBy('id');
    }

    /**
     * @return string
     */
    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = "$company_code.HTDV.";
        return autoGenerateCode(5, $prefix_code, self::class);
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        return $this->created_by == Auth::id() && $this->status == self::DANG_TAO;
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == Auth::id() && $this->status == self::DANG_TAO;
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::with([
            'contractable.customer',
            'employee_create' => withInfo(),
            'approver' => withInfo(),
        ]);

        if ($request->type == 'all') {
            if (Auth::user()->can('Xem hạch toán dịch vụ theo tổng công ty')) {
            } elseif (Auth::user()->can('Xem hạch toán dịch vụ theo công ty')) {
                $query->whereIn('created_by', Company::getMembers(Auth::user()->info->company_id));
            } elseif (Auth::user()->can('Xem hạch toán dịch vụ theo phòng ban')) {
                $query->whereIn('created_by', Department::getMembers(Auth::user()->info->department_id));
            } else {
                $query->where('created_by', Auth::user()->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else {
            $query->where('created_by', '=', Auth::id());
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->company)) {
            $query->whereIn('created_by', Company::getMembers($request->company));
        }

        if (!empty($request->department)) {
            $query->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->contract_code)) {
            $query->whereHasMorph('contractable', [ServiceContract::class, Contract::class, FirmContract::class], function ($q) use ($request) {
                $q->where('code', 'like', '%' . $request->contract_code . '%');
            });
        }

        if (!empty($request->customer)) {
            $query->whereHasMorph('contractable', [ServiceContract::class, Contract::class, FirmContract::class], function ($q) use ($request) {
                $q->where('customer_id', $request->customer);
            });
        }

        if (!empty($request->cost)) {
            $query->whereHas('costs', function ($q) use ($request) {
                $q->where('cost_id', $request->cost);
            });
        }

        if ($request->money_from) {
            $query->where('payed_cost', '>=', floatValue($request->money_from));
        }

        if ($request->money_to) {
            $query->where('payed_cost', '<=', floatValue($request->money_to));
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForEdit($id)
    {
        $object = self::where('id', $id)
            ->with([
                'contractable' => function ($q) {
                    $q->with([
                        'customer' => function ($q) {
                            $q->with([
                                'deputies' => function ($query) {
                                    $query->select(['name', 'role', 'id', 'customer_id']);
                                }
                            ]);
                        }
                    ]);
                },
                'service_accounting_request',
                'service_accounting_request.items',
                'service_accounting_request.costs.cost'
            ])
            ->first();

        $rsl = $object->toArray();
        return array_merge($rsl, [
            'service_accounting_request_code' => $object->service_accounting_request->code,
            'revenue_costs' => $rsl['service_accounting_request']['costs'],
            'items' => $rsl['service_accounting_request']['items'],
        ]);
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForShow($id)
    {
        $object = self::where('id', $id)
            ->with([
                'contractable' => function ($q) {
                    $q->with([
                        'customer' => function ($q) {
                            $q->with([
                                'deputies' => function ($query) {
                                    $query->select(['name', 'role', 'id', 'customer_id']);
                                }
                            ]);
                        }
                    ]);
                },
                'items',
                'costs.cost',
                'service_accounting_request',
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.product',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
                'accounting.service_accounting_item',
                'accounting.service_accounting_cost',
                'employee_create.info'
            ])
            ->first();
        $object->contractable->append('link');
        if ($object->accounting) {
            $group_numbers = [];
            foreach ($object->accounting as $a) {
                if (!in_array($a->group, $group_numbers)) {
                    $group_numbers[] = $a->group;
                }
                $a->group_number = count($group_numbers);
            }
        }

        if ($object->contractable_type === FirmContract::class) {
            if ($object->type == self::DICH_VU) {
                $object->contractable->vat_percent = $object->contractable->revenue_costs[0]->vat_percent ?? 0;
            } elseif ($object->type == self::CHI_PHI) {
                $object->contractable->vat_percent = $object->contractable->costs[0]->vat_percent ?? 0;
            } elseif ($object->type == self::VAN_CHUYEN) {
                $object->contractable->vat_percent = $object->contractable->delivery_vat_percent;
            }
        }

        $rsl = $object->toArray();
        return array_merge($rsl, [
            'revenue_costs' => $rsl['costs']
        ]);
    }

    /**
     * @param $items
     * @return bool
     */
    public function syncItems($items)
    {
        ServiceAccountingItem::where('service_accounting_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $i) {
                $item = new ServiceAccountingItem();
                $sr_item = ServiceAccountingRequestItem::find($i['service_accounting_request_item_id']);
                if ($sr_item->accounted) {
                    return false;
                }
                $item->service_accounting_id = $this->id;
                $item->service_accounting_request_item_id = $i['service_accounting_request_item_id'];
                $item->service_id = $sr_item->service_id;
                $item->service_name = $sr_item->service_name;
                $item->service_code = $sr_item->service_code;
                $item->service_level_id = $sr_item->service_level_id;
                $item->service_level_name = $sr_item->service_level_name;
                $item->qty = $sr_item->qty;
                $item->price = $sr_item->price;
                $item->cost_price = $sr_item->cost_price;
                $item->value_discount = $sr_item->value_discount;
                $item->sale_max_percent = $sr_item->sale_max_percent ?: 0;
                $item->coefficient_cost_price = $sr_item->coefficient_cost_price ?: 0;
                $item->save();
            }
        }
        return true;
    }

    /**
     * @param $costs
     * @return bool
     */
    public function syncCosts($costs)
    {
        ServiceAccountingCost::where('service_accounting_id', '=', $this->id)->delete();
        if ($costs) {
            foreach ($costs as $c) {
                $cost = new ServiceAccountingCost();
                $sr_cost = ServiceAccountingRequestCost::find($c['service_accounting_request_cost_id']);
                if ($sr_cost->accounted) {
                    return false;
                }
                $cost->service_accounting_id = $this->id;
                $cost->service_accounting_request_cost_id = $c['service_accounting_request_cost_id'];
                $cost->cost_id = $sr_cost->cost_id;
                $cost->name = $sr_cost->name;
                $cost->price = $sr_cost->price;
                $cost->value_discount = $sr_cost->value_discount;
                $cost->value_extra = $sr_cost->value_extra;
                $cost->total_price = $sr_cost->total_price;
                $cost->sale_max_percent = $sr_cost->sale_max_percent ?: 0;
                $cost->coefficient_cost_price = $sr_cost->coefficient_cost_price ?: 0;
                $cost->save();

                if ($cost->name === 'Chi phí vận chuyển' && $this->status == ServiceAccounting::DA_DUYET) {
                    $this->contractable->accounted_delivery_cost = true;
                    $this->contractable->save();
                }
            }
        }
        return true;
    }


}
