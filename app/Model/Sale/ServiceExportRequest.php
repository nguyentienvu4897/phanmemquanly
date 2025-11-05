<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\File;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;

class ServiceExportRequest extends BaseModel
{
    public const DANG_TAO = 1;
    public const CHO_DUYET = 2;
    public const TU_CHOI = 3;
    public const DANG_XU_LY = 4;
    public const CHO_HACH_TOAN = 5;
    public const DA_HACH_TOAN = 6;
    public const CSKH_TU_CHOI = 7;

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
            'id' => self::DANG_XU_LY,
            'name' => 'Đang xử lý',
            'type' => 'warning'
        ],
        [
            'id' => self::CHO_HACH_TOAN,
            'name' => 'Chờ hạch toán',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
        [
            'id' => self::CSKH_TU_CHOI,
            'name' => 'CSKH không duyệt',
            'type' => 'danger'
        ],
    ];

    protected $fillable = ['contractable_id', 'contractable_type', 'status', 'note'];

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
     * @return MorphMany
     */
    public function valid_approve_documents()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @return HasMany
     */
    public function items()
    {
        return $this->hasMany(ServiceExportRequestItem::class);
    }

    /**
     * @return HasMany
     */
    public function costs()
    {
        return $this->hasMany(ServiceExportRequestCost::class);
    }

    /**
     * @return string
     */
    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = "$company_code.YCDV.";
        return autoGenerateCode(5, $prefix_code, self::class);
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        return $this->created_by == Auth::id() && ($this->status == self::DANG_TAO || $this->status == self::TU_CHOI);
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == Auth::id() && ($this->status == self::DANG_TAO || $this->status == self::TU_CHOI);
    }

    /**
     * @return bool
     */
    public function canRequestAccounting()
    {
        return Auth::user()->can('Hoàn thành yêu cầu làm dịch vụ') && $this->status == self::DANG_XU_LY;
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
        $logged_user = auth()->user();

        if ($request->type == 'all') {
            if ($logged_user->hasPermissionTo('Xem yêu cầu làm dịch vụ của tổng công ty')) {
            } else if ($logged_user->hasPermissionTo('Xem yêu cầu làm dịch vụ của công ty')) {
                $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                });
            } else if ($logged_user->hasPermissionTo('Xem yêu cầu làm dịch vụ của phòng ban')) {
                $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('department_id', $logged_user->info->department_id);
                });
            } else if ($logged_user->hasPermissionTo('Xem yêu cầu làm dịch vụ của bộ phận')) {
                $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('part_id', $logged_user->info->part_id);
                });
            } else {
                $query->where('created_by', $logged_user->id);
            }

            $query->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } elseif ($request->type === 'forAccounting' && $logged_user->hasAnyPermission(['Xem yêu cầu làm dịch vụ', 'Duyệt yêu cầu làm dịch vụ', 'Hạch toán yêu cầu làm dịch vụ'])) {
            $query->whereIn('status', [self::CHO_DUYET, self::DANG_XU_LY, self::CHO_HACH_TOAN, self::DA_HACH_TOAN])
                ->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                });
        } elseif ($request->type === 'forCustomerCare' && $logged_user->hasAnyPermission(['Xem yêu cầu làm dịch vụ', 'Hoàn thành yêu cầu làm dịch vụ'])) {
            $query->whereIn('status', [self::DANG_XU_LY, self::CHO_HACH_TOAN, self::DA_HACH_TOAN]);
        } elseif ($request->type === 'can_request_accounting') {
            $query->whereIn('status', [self::DANG_XU_LY]);
        } else {
            $query->where('created_by', '=', Auth::id());
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->company)) {
            $query->whereIn('created_by', Company::getMembers($request->company));
        }

        if (!empty($request->department)) {
            $query->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->contract_code)) {
            $query->whereHasMorph('contractable', [ServiceContract::class, Contract::class, FirmContract::class], function ($q) use ($request) {
                $q->where('code', 'like', '%' . $request->contract_code . '%');
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }


        if ($customer = $request->customer) {
            $query->whereHasMorph('contractable', [ServiceContract::class, Contract::class, FirmContract::class], function ($q) use ($customer) {
                $q->whereHas('customer', function ($q) use ($customer) {
                    $q->where('customer_id', $customer);
                });
            });
        }

        if ($request->approver_id) {
            $query->where('approver_id', $request->approver_id);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        return $query;
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForEdit($id, $contractable_type = ServiceContract::class)
    {
        $widths = [
            'contractable' => function ($q) {
                $q->with([
                    'customer' => function ($q) {
                        $q->with(['deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        }]);
                    },
                    'costs.cost'
                ]);
            },
            'valid_approve_documents',
            'items',
            'costs.cost'
        ];
        if ($contractable_type === ServiceContract::class) {
            $widths['contractable'] = function ($q) {
                $q->with([
                    'customer' => function ($q) {
                        $q->with(['deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        }]);
                    },
                    'costs.cost',
                    'items.service_level.level'
                ]);
            };
        }
        $object = self::where('id', $id)
            ->with($widths)
            ->first();

        $service_contract_item_ids = $object->items()->pluck('service_contract_item_id')->toArray();
        $contract_costable_ids = $object->costs()->pluck('contract_costable_id')->toArray();

        $costs = [];
        $revenue_costs = $object->contractable->revenue_costs;

        foreach ($object->contractable->costs as $c) {
            $c->need_export = in_array($c->id, $contract_costable_ids);
            if ($c->cost->revenue_calculation) {
//                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }

//            if (count($object->contractable->quotations)) {
//                foreach ($object->contractable->quotations[0]->costs as $cost) {
//                    if ($cost->cost_id == $c->cost->id) $c->note = $cost->note;
//                }
//            }

        }

        $items = $object->contractable->items;
        if ($items) {
            foreach ($items as $item) {
                $item->need_export = in_array($item->id, $service_contract_item_ids);
            }
        }

        if (@$object->contractable->quotations && $object->contractable->quotations[0]->items) {
            foreach ($object->contractable->quotations[0]->items as $q_item) {
                foreach ($object->contractable->items as $item) {
                    if ($q_item->service_id == $item->service_id) $item->note = $q_item->note;
                }
            }
        }

        $rsl = $object->toArray();
        return array_merge($rsl, [
            'contractable' => $object->contractable,
            'costs' => $costs,
            'revenue_costs' => $revenue_costs,
            'items' => $items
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
                            $q->with(['deputies' => function ($query) {
                                $query->select(['name', 'role', 'id', 'customer_id']);
                            }]);
                        }
                    ]);
                },
                'valid_approve_documents',
                'items',
                'costs',
                'employee_create.info'
            ])
            ->first();


        $costs = [];
        $revenue_costs = [];

        foreach ($object->contractable->revenue_costs as $rc) {
            $rc->need_export = true;
            $revenue_costs[] = $rc;
        }
        foreach ($object->costs as $c) {
            $c->need_export = true;
            if ($c->cost->revenue_calculation) {
//                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }

            if ($object->contractable->quotations && count($object->contractable->quotations)) {
                foreach ($object->contractable->quotations[0]->costs as $cost) {
                    if ($cost->cost_id == $c->cost->id) $c->note = $cost->note;
                }
            }
        }
        $items = $object->items;
        foreach ($items as $item) {
            $item->need_export = true;
        }

        if ($object->contractable->quotations && count($object->contractable->quotations) && $object->contractable->quotations[0]->items) {
            foreach ($object->contractable->quotations[0]->items as $q_item) {
                foreach ($object->items as $item) {
                    if ($q_item->service_id == $item->service_id) $item->note = $q_item->note;
                }
            }
        }

        if ($object->contractable_type === FirmContract::class) {
            $object->contractable->vat_percent = $object->contractable->revenue_costs[0]['vat_percent'] ?? 0;
        }

        $object->contractable->append('link');
        $rsl = $object->toArray();
        return array_merge($rsl, [
            'contractable' => $object->contractable,
            'costs' => $costs,
            'revenue_costs' => $revenue_costs,
            'items' => $items
        ]);
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForServiceAccounting($id)
    {
        $object = self::where('id', $id)
            ->with([
                'contractable' => function ($q) {
                    $q->with([
                        'customer' => function ($q) {
                            $q->with(['deputies' => function ($query) {
                                $query->select(['name', 'role', 'id', 'customer_id']);
                            }]);
                        }
                    ]);
                },
                'valid_approve_documents',
                'items',
                'costs'
            ])
            ->first();

        $costs = [];
        $revenue_costs = [];
        foreach ($object->costs as $c) {
            $c->need_export = true;
            if ($c->cost->revenue_calculation) {
                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }
        }
        $items = $object->items;
        foreach ($items as $item) {
            $item->need_export = true;
        }
        if ($object->contractable_type === FirmContract::class) {
            $object->contractable->vat_percent = $object->contractable->revenue_costs[0]['vat_percent'] ?? 0;
        }
        $rsl = $object->toArray();
        return array_merge($rsl, [
            'contractable' => $object->contractable,
            'costs' => $costs,
            'revenue_costs' => $revenue_costs,
            'items' => $items
        ]);
    }

    public function rollbackExport($rollbackAll = true)
    {
        if ($rollbackAll) {
            $items = $this->items;
            $costs = $this->costs;
        } else {
            $items = $this->items()->where('accounted', false)->get();
            $costs = $this->costs()->where('accounted', false)->get();
        }

        foreach ($items as $item) {
            ServiceContractItem::query()
                ->where('id', $item->service_contract_item_id)
                ->update(['exported' => false]);
        }

        foreach ($costs as $cost) {
            $cost->contract_costable()->update(['exported' => false]);
        }
    }

    /**
     * @param $items
     */
    public function syncItems($items)
    {
        ServiceExportRequestItem::where('service_export_request_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $i) {
                $item = new ServiceExportRequestItem();
                $contract_item = ServiceContractItem::find($i['service_contract_item_id']);
                if ($contract_item->exported) {
                    return false;
                }
                $item->service_export_request_id = $this->id;
                $item->service_contract_item_id = $i['service_contract_item_id'];
                $item->service_id = $contract_item->service_id;
                $item->service_name = $contract_item->service_name;
                $item->service_code = $contract_item->service_code;
                $item->service_level_id = $contract_item->service_level_id;
                $item->service_level_name = $i['service_level_name'];
                $item->qty = $contract_item->qty;
                $item->price = $contract_item->price;
                $item->cost_price = $contract_item->cost_price;
                $item->value_discount = $contract_item->value_discount;
                $item->sale_max_percent = $contract_item->sale_max_percent;
                $item->coefficient_cost_price = $contract_item->coefficient_cost_price;
                $item->save();
                if ($this->status == self::CHO_DUYET) {
                    $contract_item->exported = true;
                    $contract_item->save();
                }
            }
        }
        return true;
    }

    public function syncCosts($costs)
    {
        ServiceExportRequestCost::where('service_export_request_id', '=', $this->id)->delete();
        if ($costs) {
            foreach ($costs as $c) {
                $cost = new ServiceExportRequestCost();
                if ($this->contractable_type === ServiceContract::class) {
                    $contract_cost = ServiceContractCost::find($c['contract_costable_id']);
                    $cost->contract_costable_type = ServiceContractCost::class;
                } elseif ($this->contractable_type === ProjectContract::class) {
                    $contract_cost = ProjectContractCost::find($c['contract_costable_id']);
                    $cost->contract_costable_type = ProjectContractCost::class;
                } elseif ($this->contractable_type === FirmContract::class) {
                    $contract_cost = FirmContractCost::find($c['contract_costable_id']);
                    $cost->contract_costable_type = FirmContractCost::class;
                } else {
                    $contract_cost = ContractCost::find($c['contract_costable_id']);
                    $cost->contract_costable_type = ContractCost::class;
                }

                if ($contract_cost->exported) {
                    return false;
                }
                $cost->service_export_request_id = $this->id;
                $cost->contract_costable_id = $c['contract_costable_id'];
                $cost->cost_id = $contract_cost->cost_id;
                $cost->name = $contract_cost->name;
                $cost->price = $contract_cost->price;
                $cost->value_discount = $contract_cost->value_discount;
                $cost->value_extra = $contract_cost->value_extra;
                $cost->total_price = $contract_cost->total_price ?: $contract_cost->value_before_vat;
                $cost->sale_max_percent = $contract_cost->sale_max_percent;
                $cost->coefficient_cost_price = $contract_cost->coefficient_cost_price;
                $cost->save();

                if ($this->status == self::CHO_DUYET) {
                    $contract_cost->exported = true;
                    $contract_cost->save();
                }
            }
        }
        return true;
    }
}
