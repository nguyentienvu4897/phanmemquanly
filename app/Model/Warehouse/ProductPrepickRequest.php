<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Contract;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Notification;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Product\Unit;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Product;
use App\Services\Sale\Firm\Contract\FirmContractProductExportService;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class ProductPrepickRequest extends BaseModel
{
    public const XUAT_GIU_THUONG = 1;
    public const XUAT_GIU_KM = 2;
    public const XUAT_GIU_DV = 3;
    public const XUAT_GIU_DA = 4;
    public const XUAT_GIU_HANG = 5;
    public const XUAT_GIU_KHAC = 99;

    public const STATUSES = [
        [
            'id' => 1,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 2,
            'name' => 'Chờ KT duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Chờ BGĐ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 5,
            'name' => 'Đang xuất giữ',
            'type' => 'danger'
        ],
        [
            'id' => 6,
            'name' => 'Chờ TP duyệt',
            'type' => 'warning'
        ],
    ];

    public const TYPES = [
        [
            'id' => 1,
            'name' => 'Xuất giữ thường',
        ],
        [
            'id' => 2,
            'name' => 'Xuất giữ khuyến mại',
        ],
        [
            'id' => 3,
            'name' => 'Xuất giữ HĐDV',
        ],
        [
            'id' => 4,
            'name' => 'Xuất giữ HĐDA',
        ],
        [
            'id' => 5,
            'name' => 'Xuất giữ HĐ hãng',
        ],
        [
            'id' => 99,
            'name' => 'Xuất giữ khác',
            'type' => 'danger'
        ],
    ];


    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->part_id = \Auth::user()->info->part_id;
            $model->save();
        });
    }

    public function contractable () {
        return $this->morphTo();
    }

    public function contract()
    {
        return $this->belongsTo('App\Contract', 'contract_id', 'id');
    }

    public function service_contract()
    {
        return $this->belongsTo('App\Model\Sale\ServiceContract', 'service_contract_id', 'id');
    }

    public function project_contract()
    {
        return $this->belongsTo(ProjectContract::class, 'project_contract_id');
    }

    public function firm_contract()
    {
        return $this->belongsTo(FirmContract::class, 'firm_contract_id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\ProductPrepickRequestDetail', 'parent_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function warehouse_prepick_request()
    {
        return $this->hasOne('App\Model\Warehouse\WarehousePrepickRequest', 'product_prepick_request_id', 'id');
    }

    public function getIsCompletedAttribute()
    {
        if ($this->status != 1 || !$this->warehouse_prepick_request) {
            return false;
        }
        return $this->warehouse_prepick_request->is_completed;
    }

    public function getParentAttribute()
    {
        if ($this->type == self::XUAT_GIU_THUONG || $this->type == self::XUAT_GIU_KM) {
            return $this->contract;
        }
        if ($this->type == self::XUAT_GIU_DV) {
            return $this->service_contract;
        }
        if ($this->type == self::XUAT_GIU_DA) {
            return $this->project_contract;
        }
        if ($this->type == self::XUAT_GIU_HANG) {
            return $this->firm_contract;
        }
    }

    public static function getDataForEdit($id)
    {
        $req = ProductPrepickRequest::where('id', $id)
            ->with([
                'contract' => function ($q) {
                    $q->select(['id', 'customer_id', 'code'])
                        ->with([
                            'customer' => function ($q1) {
                                $q1->select(['id', 'code']);
                            }
                        ]);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'contractable',
                'employee_create' => withInfo(),
            ])
            ->firstOrFail();
        if ($req->type == self::XUAT_GIU_THUONG) {
            $products = ProductPrepickRequestDetail::where('parent_id', $id)
                ->leftJoin('contract_products as cp', function ($join) use ($req) {
                    $join->on('cp.product_id', '=', 'product_prepick_request_details.product_id')
                        ->on('cp.contract_id', '=', DB::raw($req->contract_id));
                })
                ->select(['product_prepick_request_details.*', 'cp.quantity as contract_qty', 'cp.exported_qty'])
                ->with(['brand'])
                ->get();
        } else {
            if ($req->type == self::XUAT_GIU_KM) {
                $products = ProductPrepickRequestDetail::where('parent_id', $id)
                    ->leftJoin('contract_promotions as cp', function ($join) use ($req) {
                        $join->on('cp.product_id', '=', 'product_prepick_request_details.product_id')
                            ->on('cp.contract_id', '=', DB::raw($req->contract_id));
                    })
                    ->select(['product_prepick_request_details.*', 'cp.quantity as contract_qty', 'cp.exported_qty'])
                    ->with(['brand'])
                    ->get();
            } elseif ($req->type == self::XUAT_GIU_DV) {
                $products = ProductPrepickRequestDetail::where('parent_id', $id)
                    ->with(['brand'])
                    ->get();
                $contract_products = $req->contractable->data_for_warehouse_prepick['products'];
                foreach ($products as $p) {
                    $product = null;
                    foreach ($contract_products as $cp) {
                        if ($p->product_id == $cp['product_id'] && $p->unit_id == $cp['unit_id']) {
                            $product = $cp;
                            break;
                        }
                    }
                    $p->exported_qty = $product['exported_qty'];
                    $p->contract_qty = $product['contract_qty'];
                }
            } elseif ($req->type == self::XUAT_GIU_DA) {
                $products = ProductPrepickRequestDetail::where('parent_id', $id)
                    ->with(['brand'])
                    ->get();
                $contract_products = $req->contractable->data_for_warehouse_prepick['products'];
                foreach ($products as $p) {
                    $product = null;
                    foreach ($contract_products as $cp) {
                        if ($p->product_id == $cp['product_id'] && $p->unit_id == $cp['unit_id']) {
                            $product = $cp;
                            break;
                        }
                    }
                    $p->exported_qty = $product['exported_qty'];
                    $p->contract_qty = $product['contract_qty'];
                }
            } elseif ($req->type == self::XUAT_GIU_HANG) {
                $products = ProductPrepickRequestDetail::where('parent_id', $id)
                    ->with(['brand'])
                    ->get();
                $service = new FirmContractProductExportService();
                $contract_products = $service->getDataForWarehousePrepick($req->contractable)['products'];
                foreach ($products as $p) {
                    $product = null;
                    foreach ($contract_products as $cp) {
                        if ($p->product_id == $cp['product_id'] && $p->unit_id == $cp['unit_id']) {
                            $product = $cp;
                            break;
                        }
                    }
                    $p->exported_qty = $product['exported_qty'];
                    $p->contract_qty = $product['contract_qty'];
                }
            } elseif ($req->type == self::XUAT_GIU_KHAC) {
                $products = [];
                $req_products = ProductPrepickRequestDetail::where('parent_id', $id)->get();
                foreach ($req_products as $p) {
                    $product = $p->product->data;
                    $product['qty'] = $p->qty;
                    $product['unit_id'] = $p->unit_id;
                    array_push($products, $product);
                }
            }
        }
        $result = $req->toArray();
        $result['products'] = $products;
        $result['parent'] = $req->contractable;
        return $result;
    }

    public static function getDataForShow($id)
    {
        $req = ProductPrepickRequest::where('id', $id)
            ->with([
                'contract' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'service_contract',
                'project_contract',
                'firm_contract',
                'customer' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'employee_create' => withInfo(),
                'warehouse'
            ])
            ->firstOrFail();
        if ($req->type == self::XUAT_GIU_THUONG) {
            $products = ProductPrepickRequestDetail::where('parent_id', $id)
                ->where('need_export', true)
                ->leftJoin('contract_products as cp', function ($join) use ($req) {
                    $join->on('cp.product_id', '=', 'product_prepick_request_details.product_id')
                        ->on('cp.contract_id', '=', DB::raw($req->contract_id));
                })
                ->select(['product_prepick_request_details.*', 'cp.quantity as contract_qty'])
                ->get();
        } elseif ($req->type == self::XUAT_GIU_KM) {
            $products = ProductPrepickRequestDetail::where('parent_id', $id)
                ->leftJoin('contract_promotions as cp', function ($join) use ($req) {
                    $join->on('cp.product_id', '=', 'product_prepick_request_details.product_id')
                        ->on('cp.contract_id', '=', DB::raw($req->contract_id));
                })
                ->select(['product_prepick_request_details.*', 'cp.quantity as contract_qty'])
                ->get();
        } elseif ($req->type == self::XUAT_GIU_DV) {
            $products = ProductPrepickRequestDetail::where('parent_id', $id)->get();
            $contract_products = $req->contractable->data_for_warehouse_prepick['products'];
            foreach ($products as $p) {
                $product = null;
                foreach ($contract_products as $cp) {
                    if ($p->product_id == $cp['product_id'] && $p->unit_id == $cp['unit_id']) {
                        $product = $cp;
                        break;
                    }
                }
                $p->contract_qty = $product['contract_qty'];
            }
        } elseif ($req->type == self::XUAT_GIU_DA) {
            $products = ProductPrepickRequestDetail::where('parent_id', $id)->get();
            $contract_products = $req->project_contract->data_for_warehouse_prepick['products'];
            foreach ($products as $p) {
                $product = null;
                foreach ($contract_products as $cp) {
                    if ($p->product_id == $cp['product_id'] && $p->unit_id == $cp['unit_id']) {
                        $product = $cp;
                        break;
                    }
                }
                $p->contract_qty = $product['contract_qty'];
            }
        } elseif ($req->type == self::XUAT_GIU_HANG) {
            $products = ProductPrepickRequestDetail::where('parent_id', $id)->where('need_export',
                true)->get();
            $service = new FirmContractProductExportService();
            $contract_products = $service->getDataForWarehousePrepick($req->contractable)['products'];
            foreach ($products as $p) {
                $product = null;
                foreach ($contract_products as $cp) {
                    if ($p->product_id == $cp['product_id']) {
                        $product = $cp;
                        break;
                    }
                }
                $p->contract_qty = $product['contract_qty'];
            }
        } else {
            $products = ProductPrepickRequestDetail::where('parent_id', $id)->get();
        }

        $result = $req->toArray();
        $result['products'] = $products;
        $result['parent'] = $req->contractable;
        return $result;
    }

    public static function getDataForWarehousePrepickRequest($id)
    {
        $object = ProductPrepickRequest::where('id', $id)
            ->with([
                'contract' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'service_contract' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'project_contract' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'firm_contract' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'products' => function ($q) {
                    $q->where('need_export', true);
                },
                'employee_create' => withInfo(true),
                'customer' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'contractable'
            ])
            ->firstOrFail();

        // $switch = false;
        // $switch = $object->checkSwitchApprove();
        $result = $object->toArray();
        // $result['switch'] = $switch;

        return $result;
    }

    public function checkSwitchApprove() {
        $switch = false;
        if ($this->contractable_id) {
            $ac = AccountDetail::query()->select([DB::raw('SUM(money_value_exchange) as has')])
            ->where('contractable_id', $this->contractable_id)->where('contractable_type', $this->contractable_type)
            ->where('account_id', 22)->whereIn('invoiceable_type', [BillIncome::class, BillAdjustDept::class, BillIncomeReport::class])
            ->where('type', 2)
            ->first();
            $company = auth()->user()->info->company;
            $prepick_contract_types = $company->prepick_contract_types ?? [];
            $code = '';
            if ($this->contractable_type == FirmContract::class && $this->contractable->type == FirmContract::HOP_DONG) {
                $code = 'ban_hang';
            } else if ($this->contractable_type == FirmContract::class && $this->contractable->type == FirmContract::HOP_DONG_DU_AN) {
                $code = 'du_an';
            } else if ($this->contractable_type == FirmContract::class && $this->contractable->type == FirmContract::DON_HANG_NGUYEN_TAC) {
                $code = 'nguyen_tac';
            } else if ($this->contractable_type == WrServiceContract::class) {
                $code = 'dich_vu';
            }
            $index = array_find_index($prepick_contract_types, function ($q) use ($code) {
                return $q['code'] == $code;
            });
            $percent = 0;
            if ($index > -1) {
                $percent = $prepick_contract_types[$index]['percent'];
            }
            if (($ac->has / $this->contractable->total_after_vat * 100) < $percent) {
                $switch = true;
            }
        }  else {
            $total_amount = 0;
            foreach ($this->products as $product) {
                $total_amount += $product->total_amount;
            }
            $prepick_other_value = auth()->user()->info->company->prepick_other_value;
            if ($total_amount > $prepick_other_value) {
                $switch = true;
            }
        }
        return $switch;
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index=>$item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }
            $type = array_find_el(ProductPrepickRequest::TYPES, function ($type) use ($item) {
                return $type['id'] == $item->type;
            });

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $type['name'] .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->contractable ? str_replace('&', ' &amp; ', $item->contractable->code) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approver ? $item->approver->fullname : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->approved_time)->format("d/m/Y").'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Mã phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Loại yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Ngày duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['SO_PHIEU'] = $this->code;
        $result['LOAI_YEU_CAU'] = array_find_el(ProductPrepickRequest::TYPES, function ($item) {
            return $item['id'] == $this->type;
        })['name'];
        if ($this->type != self::XUAT_GIU_KHAC) {
            $result['HOP_DONG'] = '<b>Hợp đồng: </b>'. ($this->contractable ? $this->contractable->code : '');
        }
        $result['NGAY_YEU_CAU'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['KHACH_HANG'] = $this->customer->code .' - '.$this->customer_name;
        $result['GHI_CHU'] = '<b>Ghi chú: </b>'.$this->note;
        $result['HAN_GIU'] = Carbon::parse($this->expire_date)->format('d/m/Y');
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute()
    {
        $data = '';
        $products = ProductPrepickRequestDetail::where('parent_id', $this->id)->where('need_export',
            true)->with(['brand', 'unit'])->get();
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product->product_name . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product->model_name . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product->code . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word;">' . $product->unit_name . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product->price) . '</td>';
            $data = $data . '<td style="vertical-align: center; word-wrap: break-word; text-align: right">' . formatCurrency($product->total_amount) . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Đơn giá</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Thành tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="5"><b>Tổng cộng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>' . formatCurrency($this->sum_qty) . '</b></td>
                <td></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: right"><b>' . formatCurrency($this->sum_amount) . '</b></td>
            </tr>
            </tbody>
        </table>';
        return $result;
    }

    public function getSumContractAttribute()
    {
        $result = 0;
        foreach ($this->products as $p) {
            if ($p->need_export) {
                $result += $p->contract_qty;
            }
        }
        return $result;
    }

    public function getSumQtyAttribute()
    {
        $result = 0;
        foreach ($this->products as $p) {
            if ($p->need_export) {
                $result += $p->qty;
            }
        }
        return $result;
    }

    public function getSumAmountAttribute()
    {
        $result = 0;
        foreach ($this->products as $p) {
            if ($p->need_export) {
                $result += $p->total_amount;
            }
        }
        return $result;
    }

    public static function searchByFilter($request)
    {
        $result = ProductPrepickRequest::with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
            'contract' => function ($q) {
                $q->select(['id', 'code']);
            },
            'service_contract' => function ($q) {
                $q->select(['id', 'code']);
            },
            'project_contract' => function ($q) {
                $q->select(['id', 'code']);
            },
            'firm_contract' => function ($q) {
                $q->select(['id', 'code']);
            }
        ]);
        $departments = EmployeeManageDepartment::query()
        ->where('employee_id', auth()->user()->id)
        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
        if ($request->type == 'accounting') {
            $company = Auth::user()->info->company;
            $result = $result->where('company_id', '=', $company->id);
            if (Auth::user()->can('Kế toán duyệt hàng giữ')) {
                $result = $result->where('status', '=', 2);
            } elseif (Auth::user()->can('Ban giám đốc duyệt hàng giữ')) {
                $result = $result->where('status', '=', 4);
            } elseif (Auth::user()->can('Trưởng phòng duyệt hàng giữ')) {
                $result = $result->where('status', '=', 6)->whereIn('department_id', $departments);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
        } elseif ($request->type == 'all') {
            if (Auth::user()->can('Xem phiếu hàng giữ theo tổng công ty')) {
            } elseif (Auth::user()->can('Xem phiếu hàng giữ theo công ty')) {
                $result = $result->where('company_id', Auth::user()->info->company_id);
            } elseif (Auth::user()->can('Xem phiếu hàng giữ theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('department_id')
                    ->toArray();
                $result = $result->whereIn('department_id', $department_ids);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<', addDay($request->endDate));
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', '=', $request->department);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', '=', $request->company);
        }

        if (!empty($request->product_name)) {
            $ids = ProductPrepickRequestDetail::where('product_name', 'like', '%' . $request->product_name . '%')
                ->orWhere('code', 'like', '%' . $request->product_name . '%')
                ->where('need_export', true)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->kind)) {
            $result = $result->where('type', $request->kind);
        }

        if (!empty($request->contract)) {
            $result = $result->whereHasMorph('contractable', '*', function ($q) use ($request) {
                $q->where('code', 'like', "%$request->contract%");
            });
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        $result = $result->where(function ($q) {
            $q->where('created_by', Auth::user()->id)
                ->orWhere('status','!=',3);
        });
        return $result;
    }

    public function generateCode()
    {
        $this->code = "PYCXG-" . generateCode(5, $this->id);
        $this->save();
    }

    public function validateProducts($products)
    {

        if ($this->type == self::XUAT_GIU_THUONG) {
            if ($this->contractable->type == Contract::HOP_DONG_NGUYEN_TAC) {
                return true;
            }
            foreach ($products as $p) {
                $product = ContractProduct::where('contract_id', $this->contractable_id)
                    ->where('product_id', $p['product_id'])
                    ->first();
                if (!$product || $product->quantity - $product->exported_qty < $p['qty']) {
                    return false;
                }
            }
            return true;
        } elseif ($this->type == self::XUAT_GIU_KM) {
            if ($this->contractable->type == Contract::HOP_DONG_NGUYEN_TAC) {
                return true;
            }
            foreach ($products as $p) {
                $product = ContractPromotion::where('contract_id', $this->contractable_id)
                    ->where('product_id', $p['product_id'])
                    ->first();
                if (!$product || $product->quantity - $product->exported_qty < $p['qty']) {
                    return false;
                }
            }
            return true;
        } elseif ($this->type == self::XUAT_GIU_DV) {
            $contract = $this->contractable;
            $contract_products = $contract->data_for_warehouse_prepick['products'];
            foreach ($products as $p) {
                $product = null;
                foreach ($contract_products as $cp) {
                    if ($p['product_id'] == $cp['product_id'] && $p['unit_id'] == $cp['unit_id']) {
                        $product = $cp;
                        break;
                    }
                }
                if (!$product || $product['qty'] - $product['exported_qty'] < $p['qty']) {
                    return false;
                }
            }
            return true;
        } elseif ($this->type == self::XUAT_GIU_DA) {
            $contract = $this->contractable;
            $contract_products = $contract->data_for_warehouse_prepick['products'];
            foreach ($products as $p) {
                $product = null;
                foreach ($contract_products as $cp) {
                    if ($p['product_id'] == $cp['product_id'] && $p['unit_id'] == $cp['unit_id']) {
                        $product = $cp;
                        break;
                    }
                }
                if (!$product || $product['qty'] - $product['exported_qty'] < $p['qty']) {
                    return false;
                }
            }
            return true;
        } elseif ($this->type == self::XUAT_GIU_HANG) {
            $contract = $this->contractable;
            $service = new FirmContractProductExportService();
            $contract_products = $service->getDataForWarehousePrepick($contract)['products'];
            foreach ($products as $p) {
                $product = null;
                foreach ($contract_products as $cp) {
                    if ($p['product_id'] == $cp['product_id'] && $p['unit_id'] == $cp['unit_id']) {
                        $product = $cp;
                        break;
                    }
                }

                if (!$product || ($product['contract_qty'] - $product['exported_qty']) < $p['qty']) {
                    return false;
                }
            }
            return true;
        } else {
            return true;
        }
    }

    public function syncProducts($products)
    {
        ProductPrepickRequestDetail::where('parent_id', $this->id)->delete();
        // dd($products);
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $detail = new ProductPrepickRequestDetail();
            $detail->product_id = $p['product_id'];
            $detail->product_name = $product->name;
            $detail->need_export = ($p['need_export'] && $p['qty'] > 0) ? 1 : 0;
            $detail->model_id = $product->model_id;
            $detail->model_name = $product->model->name;
            $detail->unit_id = $unit->id;
            $detail->unit_name = $unit->name;
            $detail->brand_id = $product->brand_id;
            $detail->brand_name = $product->brand->name;
            $detail->code = $product->code;
            $detail->avatar = $product->avatar;
            $detail->qty = $p['need_export'] ? $p['qty'] : 0;
            $detail->price = $p['price'];
            $total_amount = $p['total_amount'];
            // cắt string thừa sau 2 số sau .
            $pos = strpos($total_amount, '.');
            if ($pos) {
                $total_amount = substr($total_amount, 0, $pos + 3);
            }
            $detail->total_amount = $total_amount;
            $detail->parent_id = $this->id;
            $detail->save();
        }
    }

    public function canEdit()
    {
        return $this->status == 3 && (Auth::user()->id == $this->created_by || auth()->user()->hasRole('Super Admin'));
    }

    public function canView()
    {
        if ((Auth::user()->can('Quản lý giữ hàng') || Auth::user()->can('Kế toán duyệt hàng giữ') || Auth::user()->can('Ban giám đốc duyệt hàng giữ') || Auth::user()->can('Trưởng phòng duyệt hàng giữ')) && $this->status != 3) {
            return true;
        }
        if ($this->created_by == Auth::user()->id) {
            return true;
        }
        return false;
    }

    public function canApprove()
    {
        $company = Auth::user()->info->company;
        return auth()->user()->can('Kế toán duyệt hàng giữ') && $company->id == $this->company_id && $this->status == 2;
    }

    public function canManagerApprove()
    {
        $company = Auth::user()->info->company;
        $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
        return auth()->user()->can('Trưởng phòng duyệt hàng giữ') && $company->id == $this->company_id && $this->status == 6 && in_array($this->department_id, $departments);
    }

    public function canBoardOfManagerApprove()
    {
        $company = Auth::user()->info->company;
        return auth()->user()->can('Ban giám đốc duyệt hàng giữ') && $company->id == $this->company_id && $this->status == 4;
    }

    public function approve()
    {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("productPrepickRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname . ' vừa duyệt yêu cầu xuất giữ: <b>' . $this->code . '</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $this->created_by, messageFromNotification($notification));
    }
}
