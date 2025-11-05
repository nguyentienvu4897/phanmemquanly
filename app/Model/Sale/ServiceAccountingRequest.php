<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\FileHelper;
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

class ServiceAccountingRequest extends BaseModel
{
    public const DANG_TAO = 1;
    public const CHO_DUYET = 2;
    public const TU_CHOI = 3;
    public const DA_DUYET = 4;
    public const DA_HACH_TOAN = 5;

    public const DICH_VU = 1;
    public const CHI_PHI = 2;
    public const VAN_CHUYEN = 3;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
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
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ]
    ];

    protected $fillable = [
        'service_export_request_id',
        'contractable_id',
        'contractable_type',
        'status',
        'note',
        'type',
        'payed_cost'
    ];

    /**
     * @return BelongsTo|ServiceExportRequest
     */
    public function service_export_request()
    {
        return $this->belongsTo(ServiceExportRequest::class);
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
        return $this->hasMany(ServiceAccountingRequestItem::class);
    }

    /**
     * @return HasMany
     */
    public function costs()
    {
        return $this->hasMany(ServiceAccountingRequestCost::class);
    }

    /**
     * @return string
     */
    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = "$company_code.YCHTDV.";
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
    public function canAccounting()
    {
        return Auth::user()->can('Hạch toán yêu cầu làm dịch vụ') && $this->status == self::CHO_DUYET;
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::with([
            'contractable',
            'employee_create' => withInfo(),
            'approver' => withInfo(),
        ]);
        $logged_user = auth()->user();

        if ($request->type == 'all') {
            if ($logged_user->hasPermissionTo('Xem yêu cầu hạch toán làm dịch vụ của tổng công ty')) {
            } else if ($logged_user->hasPermissionTo('Xem yêu cầu hạch toán làm dịch vụ của công ty')) {
                $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                });
            } else if ($logged_user->hasPermissionTo('Xem yêu cầu hạch toán làm dịch vụ của phòng ban')) {
                $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('department_id', $logged_user->info->department_id);
                });
            } else if ($logged_user->hasPermissionTo('Xem yêu cầu hạch toán làm dịch vụ của bộ phận')) {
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

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->request_by)) {
            $query->whereHasMorph('contractable', [ServiceContract::class, Contract::class, FirmContract::class], function ($q) use ($request) {
                $q->where('created_by', $request->request_by);
            });
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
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
                        },
                        'costs.cost'
                    ]);
                },
                // 'service_export_request' => function ($q) {
                //     $q->with([
                //         'costs',
                //         'items'
                //     ]);
                // },
                'attachments',
                'items',
                'costs.cost'
            ])
            ->first();

        // $service_export_request_item_ids = $object->items()->pluck('service_export_request_item_id')->toArray();

        $revenue_costs = [];
        $items = [];

        // if ($object->type == 1) {
        //     $service_export_request_cost_ids = $object->costs()->pluck('service_export_request_cost_id')->toArray();
        //     foreach ($object->service_export_request->costs as $c) {
        //         $c->need_export = in_array($c->id, $service_export_request_cost_ids);
        //         if ($object->contractable->quotations && count($object->contractable->quotations)) {
        //             foreach ($object->contractable->quotations[0]->costs as $cost) {
        //                 if ($cost->cost_id == $c->cost->id) $c->note = $cost->note;
        //             }
        //         }
        //         $revenue_costs[] = $c;
        //     }
        //     $items = $object->service_export_request->items;
        //     foreach ($items as $item) {
        //         $item->need_export = in_array($item->id, $service_export_request_item_ids);
        //     }
        // }

        $costs = [];
        if ($object->type == 2 || $object->type == 1) {
            $contract_costable_ids = $object->costs()->pluck('contract_costable_id')->toArray();
            foreach ($object->contractable->all_costs as $c) {
                $c->need_export = in_array($c->id, $contract_costable_ids);
                if ($object->contractable->quotations && count($object->contractable->quotations)) {
                    foreach ($object->contractable->quotations[0]->all_costs as $cost) {
                        if ($cost->cost_id == $c->cost->id) $c->note = $cost->note;
                    }
                }
                $c->total_price = $c->value_before_vat;
                if (!$c->cost->revenue_calculation) {
                    $costs[] = $c;
                } else {
                    $revenue_costs[] = $c;
                }
            }
        }

        $rsl = $object->toArray();
        return array_merge($rsl, [
            // 'service_export_request_id' => $object->service_export_request_id,
            // 'service_export_request_code' => $object->service_export_request ? $object->service_export_request->code : '',
            'contractable' => $object->contractable,
            'contractable_code' => $object->contractable->code,
            'revenue_costs' => $revenue_costs,
            'costs' => $costs,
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
                            $q->with([
                                'deputies' => function ($query) {
                                    $query->select(['name', 'role', 'id', 'customer_id']);
                                }
                            ]);
                        }
                    ]);
                },
                'attachments',
                'items',
                'costs',
                'employee_create.info'
            ])
            ->first();

        if ($object->contractable_type === FirmContract::class) {
            if ($object->type == self::DICH_VU) {
                $object->contractable->vat_percent = $object->contractable->revenue_costs[0]->vat_percent ?? 0;
            } elseif ($object->type == self::CHI_PHI) {
                $object->contractable->vat_percent = $object->contractable->costs[0]->vat_percent ?? 0;
            } elseif ($object->type == self::VAN_CHUYEN) {
                $object->contractable->vat_percent = $object->contractable->delivery_vat_percent;
            }
        }

        $revenue_costs = $object->costs->map(function ($sv) use ($object) {
            $sv->need_export = true;
            if($object->contractable->quotations && count($object->contractable->quotations)) {
                foreach ($object->contractable->quotations[0]->costs as $cost) {
                    if ($cost->cost_id == $sv->cost_id) $sv->note = $cost->note;
                }
            }
            return $sv;
        });

        $items = $object->items->map(function ($sv) {
            $sv->need_export = true;
            return $sv;
        });
        $object->contractable->append('link');
        $rsl = $object->toArray();
        return array_merge($rsl, [
            'id' => $object->id,
            'code' => $object->code,
            'service_export_request_id' => $object->service_export_request_id,
            'service_export_request_code' => $object->service_export_request ? $object->service_export_request->code : '',
            'contractable_code' => $object->contractable->code,
            'contractable' => $object->contractable,
            'revenue_costs' => $revenue_costs,
            'costs' => $revenue_costs,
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
                            $q->with([
                                'deputies' => function ($query) {
                                    $query->select(['name', 'role', 'id', 'customer_id']);
                                }
                            ]);
                        }
                    ]);
                },
                'items',
                'costs.cost'
            ])
            ->first();
        if ($object->contractable_type === FirmContract::class) {
            $contractable = $object->contractable;
            if ($object->type == 2) {
                $object->contractable->vat_percent = $contractable->costs[0]->vat_percent ?? 0;
            } elseif ($object->type == 1) {
                $object->contractable->vat_percent = $contractable->revenue_costs[0]->vat_percent ?? 0;
            } else {
                $object->contractable->vat_percent = $contractable->delivery_vat_percent;
            }
        }
        $rsl = $object->toArray();
        $rsl['revenue_costs'] = $rsl['costs'];
        unset($rsl['costs']);

        return $rsl;
    }

    public function rollbackAccounting()
    {
        foreach ($this->items as $item) {
            ServiceExportRequestItem::query()
                ->where('id', $item->service_export_request_item_id)
                ->update(['accounted' => false]);
        }

        foreach ($this->costs as $cost) {
            ServiceExportRequestCost::query()
                ->where('id', $cost->service_export_request_cost_id)
                ->update(['accounted' => false]);
            if ($cost->contract_costable)
                $cost->contract_costable()->update(['exported' => false]);
        }
        if ($this->service_export_request)
            $this->service_export_request->rollbackExport(false);

    }

    /**
     * @param $items
     * @return bool
     */
    public function syncItems($items)
    {
        ServiceAccountingRequestItem::where('service_accounting_request_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $i) {
                $item = new ServiceAccountingRequestItem();
                $sr_item = ServiceExportRequestItem::find($i['service_export_request_item_id']);
                if ($sr_item->accounted) {
                    return false;
                }
                $item->service_accounting_request_id = $this->id;
                $item->service_export_request_item_id = $i['service_export_request_item_id'];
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

                if ($this->status == self::CHO_DUYET) {
                    $sr_item->accounted = true;
                    $sr_item->save();

                    ServiceContractItem::query()
                        ->where('id', $sr_item->service_contract_item_id)
                        ->update(['exported' => true]);
                }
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
        ServiceAccountingRequestCost::where('service_accounting_request_id', '=', $this->id)->delete();
        if ($costs) {
            foreach ($costs as $c) {
                $cost = new ServiceAccountingRequestCost();
                if ($this->contractable_type == ServiceContract::class) {
                    $sr_cost = ServiceContractCost::find($c['contract_costable_id']);
                    $cost->contract_costable_type = ServiceContractCost::class;
                } elseif ($this->contractable_type == ProjectContract::class) {
                    $sr_cost = ProjectContractCost::find($c['contract_costable_id']);
                    $cost->contract_costable_type = ProjectContractCost::class;
                } elseif ($this->contractable_type == FirmContract::class) {
                    $sr_cost = FirmContractCost::find($c['contract_costable_id']);
                    $cost->contract_costable_type = FirmContractCost::class;
                } else {
                    $sr_cost = ContractCost::find($c['contract_costable_id']);
                    $cost->contract_costable_type = ContractCost::class;
                }
                if ($sr_cost->exported) {
                    return false;
                }

                if ($this->status == self::CHO_DUYET) {
                    $sr_cost->exported = true;
                    $sr_cost->save();
                }

                $cost->contract_costable_id = $c['contract_costable_id'];
                
                $cost->service_accounting_request_id = $this->id;
                $cost->cost_id = $sr_cost->cost_id;
                $cost->name = $sr_cost->name;
                $cost->price = $sr_cost->price;
                $cost->value_discount = $sr_cost->value_discount;
                $cost->value_extra = $sr_cost->value_extra;
                $cost->total_price = $sr_cost->total_price ?: $sr_cost->value_before_vat;
                $cost->sale_max_percent = $sr_cost->sale_max_percent ?: 0;
                $cost->coefficient_cost_price = $sr_cost->coefficient_cost_price ?: 0;
                $cost->save();
            }
        }
        return true;
    }

    /**
     * @param $attachments
     * @param $delete_attachments
     */
    public function syncAttachments($attachments, $delete_attachments)
    {
        if ($delete_attachments) {
            FileHelper::deleteFiles($delete_attachments, $this->id, self::class);
        }

        if ($attachments) {
            FileHelper::uploadFiles($attachments, 'service_accounting_requests', $this->id, self::class);
        }
    }
}
