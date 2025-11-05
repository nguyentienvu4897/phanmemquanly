<?php

namespace App\Model\Warehouse;

use App\Helpers\CmcS3Helper;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Order\InlandProductArrivedNotify;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\ServiceContract;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\Unit;
use App\Contract;
use Auth;
use \Carbon\Carbon;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Order\ProductArrivedNotifyDetail;
use App\Model\Order\InlandProductArrivedNotifyProductDetail;
use App\Model\Order\RuleInlandProductArrivedNotifyProductDetail;
use App\Model\Order\BuyRequestCost;
use App\Model\Accounting\Cost;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Part;
use App\Model\Order\InlandProductArrivedNew;
use App\Model\Order\InlandProductArrivedNewProductDetail;
use App\Model\Sale\Firm\Design\ManufactureRequirement;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class ProductImportRequest extends ImportModel
{
    const HISTORY_FIELDS = ['approved_time', 'note', 'comment', 'received_time', 'handled_time', 'rejected_time'];

    public static function boot()
    {
        parent::boot();

        self::updating(function ($model) {
            $model->saveHistory();
        });

        self::created(function ($model) {
            if ($model->type == self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                $model->company_id = $model->product_export_request->employee_create->info->company_id;
                $model->department_id = $model->product_export_request->employee_create->info->department_id;
                $model->part_id = $model->product_export_request->employee_create->info->part_id;
            } else {
                $model->company_id = \Auth::user()->info->company_id;
                $model->department_id = \Auth::user()->info->department_id;
                $model->part_id = \Auth::user()->info->part_id;
            }
            $model->save();
        });

    }

    public function getParentAttribute()
    {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI) return $this->product_arrived_notify;
        if ($this->type == self::MUON_TRA_LAI) return $this->product_export_request;
        if ($this->type == self::KHAC) return null;
    }

    public function getOrderNotificationIdAttribute()
    {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI) return $this->product_arrived_notify->order_notification_id;
        return null;
    }

    public function product_arrived_notify() // báo hàng về nhập mua ngoài
    {
        return $this->belongsTo(ProductArrivedNotify::class, 'notify_id', 'id');
    }

    public function inland_product_arrived_notify() // báo hàng về mua trong nước (luong nay bo)
    {
        return $this->belongsTo(InlandProductArrivedNotify::class, 'inland_product_arrived_notify_id', 'id');
    }

    public function rule_inland_product_arrived_notify()
    {
        return $this->belongsTo('App\Model\Order\RuleInlandProductArrivedNotify', 'rule_inland_product_arrived_notify_id', 'id');
    }

    public function inland_product_arrived_new() // báo hàng về mua trong nước
    {
        return $this->belongsTo(InlandProductArrivedNew::class, 'inland_product_arrived_new_id', 'id');
    }

    public function product_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'product_export_request_id', 'id');
    }

    public function borrow_sell_request()
    {
        return $this->belongsTo('App\Model\Warehouse\BorrowSellRequest', 'borrow_sell_request_id', 'id');
    }

    public function order_import_request()
    {
        return $this->belongsTo('App\Model\Warehouse\OrderImportRequest', 'order_import_request_id', 'id');
    }

    public function contract_costs()
    {
        return $this->hasMany('App\Model\Warehouse\OrderImportContract', 'product_import_request_id', 'id');
    }

    public function product_export()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductExport', 'product_export_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\ProductImportRequestDetail', 'parent_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany('App\Model\Warehouse\ImportCost', 'product_import_request_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function contract()
    {
        return $this->belongsTo('App\Contract', 'contract_id', 'id');
    }

    public function contractable()
    {
        return $this->morphTo('contractable');
    }

    public function service_contract()
    {
        return $this->belongsTo(ServiceContract::class);
    }

    public function firm_contract()
    {
        return $this->belongsTo(FirmContract::class);
    }

    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function supplier()
    {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function warehouse_import_request()
    {
        return $this->hasOne(WarehouseImportRequest::class);
    }

    public function tabs()
    {
        return $this->hasMany(ProductImportRequestTab::class, 'parent_id');
    }

    public function ztec_manufacture_requirement ()
    {
        return $this->belongsTo(ManufactureRequirement::class, 'ztec_manufacture_requirement_id', 'id');
    }

    public function getInlandCostsAttribute()
    {
        return ImportCost::where('product_import_request_id', $this->id)
            ->where('type', ImportCost::NOI_DIA)
            ->get();
    }

    public static function getDataForEdit($id)
    {
        $req = ProductImportRequest::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->with([
                        'details',
                        'brand', 'model', 'product',
                        'units' => withUnits(),
                    ]);
                },
                'contract' => function ($q) {
                    $q->select(['id', 'code', 'sale_invoice_percent', 'sale_invoice', 'cost_after_commission', 'type']);
                },
                'costs',
                'product_arrived_notify' => function ($q) {
                    $q->select(['product_arrived_notifies.id', 'product_arrived_notifies.code', 'inland_buy_contracts.supplier_id', 'inland_buy_contracts.supplier_name',
                    'inland_buy_contracts.code as inland_code', 'inland_buy_contracts.id as inland_id'])
                        ->join('inland_buy_contracts', 'product_arrived_notifies.inland_buy_contract_id', '=', 'inland_buy_contracts.id');
                },
                'inland_product_arrived_notify' => function ($q) {
                    $q->select(['id', 'code', 'vat_percent']);
                },
                'rule_inland_product_arrived_notify' => function ($q) {
                    $q->select(['id', 'code', 'vat_percent']);
                },
                'inland_product_arrived_new' => function ($q) {
                    $q->select(['id', 'code', 'inland_buy_contract_new_code', 'inland_buy_contract_new_id']);
                },
                'ztec_manufacture_requirement' => function ($q) {
                    $q->select(['manufacture_requirements.id', 'manufacture_requirements.code',
                    'design_requirements.zt_principle_order_code as firm_contract_code', 'design_requirements.zt_principle_order_id as firm_contract_id'])
                        ->leftJoin('design_requirements', 'manufacture_requirements.design_requirement_id', '=', 'design_requirements.id');
                },
                'product_export_request' => function ($q) {
                    $q->select(['id', 'code', 'vat_percent', 'contract_id', 'service_contract_id', 'firm_contract_id', 'type', 'status', 'created_by'])
                        ->with([
                            'products' => function ($q1) {
                                $q1->select(['parent_id', 'product_id', 'unit_id', 'qty', 'exported_qty',
                                    'base_exported_qty', 'returned_qty', 'borrow_returned_qty', 'detail_type', 'allocated_price', 'price'
                                ]);
                            },
                            'employee_create' => withInfo(),
                            'contract',
                            'service_contract',
                            'firm_contract'
                        ]);
                },
                'borrow_sell_request' => function ($q) {
                    $q->select(['id', 'code', 'contractable_id', 'contractable_type', 'status', 'created_at'])
                        ->with([
                            'products' => function ($q1) {
                                $q1->select(['id', 'parent_id', 'unit_id', 'product_id', DB::raw('1 as detail_type'),
                                    'approved_qty', 'returned_qty', 'price']);
                            }
                        ]);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'employee_create' => withInfo(),
                'tabs.products'
            ])
            ->firstOrFail();
        $req->is_import_direct = (bool) $req->is_import_direct;
        for ($i = 0; $i < count($req->products); $i++) {
            $req->products[$i] = $req->products[$i]->data_for_edit;
        }
        if ($req->product_export_request) {
            $product_export_request = $req->product_export_request;
            $settlement = false;
            if (isset($req->firm_contract)) {
                $settlement_contract = $req->firm_contract->settlement_contract;
                $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $req->created_at;
            }

            if ($product_export_request->firm_contract) {
                $contract = $product_export_request->firm_contract;
                $req->sale_invoice = $contract->total_product_discount;
                $total_after_extra = $contract->total_product_cost + $contract->total_product_extra;
                $req->sale_invoice_percent = $req->sale_invoice / $total_after_extra * 100;
                $req->cost_after_commission = $total_after_extra;
                $product_export_request->contract_code = $product_export_request->firm_contract->code;
            }

            if ($settlement) {
                $product_export = ProductExport::query()->where('product_export_request_id', $product_export_request->id)->first();
                $product_export_request->date_accounting = $product_export->approved_time->format('d/m/Y');
            }
            $product_export_request->settlement = $settlement;
        }
        if ($req->borrow_sell_request) {
            $borrow_sell_request = $req->borrow_sell_request;
            $settlement = false;
            if ($borrow_sell_request->contractable == FirmContract::class) {
                $settlement_contract = $borrow_sell_request->contractable->settlement_contract;
                $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $req->created_at;
            }
            $borrow_sell_request->contract_code = $borrow_sell_request->contractable->code ?? null;
            $borrow_sell_request->date_accounting = $borrow_sell_request->created_at->format('d/m/Y');
            $borrow_sell_request->settlement = $settlement;
        }

        $result = $req->toArray();
        if ($req->type == self::MUA_HANG_NUOC_NGOAI) {
            $result['root_supplier_costs'] = $req->product_arrived_notify->contract->costs;
        }
        if (!$result['sale_invoice_percent'] && isset($result['contract'])) {
            $result['sale_invoice_percent'] = $result['contract'] ['sale_invoice_percent'];
        } elseif($result['sale_invoice_percent'] && isset($result['contract'])) {
            $result['sale_invoice'] = $result['contract'] ['sale_invoice'];
            $result['cost_after_commission'] = $result['contract'] ['cost_after_commission'];
        }

        if ($req->type == 7) {
            $employeeCreate = $req->product_export_request->employee_create;
            $result['employee_create'] = $employeeCreate;
        }

        return $result;
    }

    public static function getDataForShow($id)
    {
        $req = ProductImportRequest::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->where('qty', '>', 0)
                        ->with([
                            'order_detail'
                        ]);
                },
                'costs',
                'product_arrived_notify' => function ($q) {
                    $q->select(['product_arrived_notifies.id', 'product_arrived_notifies.code', 'inland_buy_contracts.supplier_id', 'inland_buy_contracts.supplier_name',
                    'inland_buy_contracts.code as inland_code', 'inland_buy_contracts.id as inland_id', 'c.code as supplier_code'])
                        ->join('inland_buy_contracts', 'product_arrived_notifies.inland_buy_contract_id', '=', 'inland_buy_contracts.id')
                        ->leftJoin('customers as c', 'c.id', '=', 'inland_buy_contracts.supplier_id');
                },
                'inland_product_arrived_notify' => function ($q) {
                    $q->select(['id', 'code', 'vat_percent']);
                },
                'rule_inland_product_arrived_notify' => function ($q) {
                    $q->select(['id', 'code', 'vat_percent']);
                },
                'inland_product_arrived_new' => function ($q) {
                    $q->select(['id', 'code', 'inland_buy_contract_new_code', 'inland_buy_contract_new_id']);
                },
                'ztec_manufacture_requirement' => function ($q) {
                    $q->select(['manufacture_requirements.id', 'manufacture_requirements.code',
                    'design_requirements.zt_principle_order_code as firm_contract_code', 'design_requirements.zt_principle_order_id as firm_contract_id'])
                        ->leftJoin('design_requirements', 'manufacture_requirements.design_requirement_id', '=', 'design_requirements.id');
                },
                'product_export_request' => function ($q) {
                    $q->select(['id', 'code', 'vat_percent', 'contract_id', 'service_contract_id', 'firm_contract_id', 'type', 'status', 'created_by'])
                        ->with([
                            'products' => function ($q1) {
                                $q1->select(['parent_id', 'product_id', 'unit_id', 'qty', 'exported_qty',
                                    'base_exported_qty', 'returned_qty', 'borrow_returned_qty', 'detail_type', 'allocated_price', 'price'
                                ]);
                            },
                            'employee_create' => withInfo(),
                            'contract',
                            'service_contract',
                            'firm_contract'
                        ]);
                },
                'borrow_sell_request' => function ($q) {
                    $q->select(['id', 'code', 'contractable_id', 'contractable_type', 'status', 'created_at'])
                        ->with([
                            'products' => function ($q1) {
                                $q1->select(['id', 'parent_id', 'unit_id', 'product_id', DB::raw('1 as detail_type'),
                                    'approved_qty', 'returned_qty', 'price', 'allocated_price']);
                            }
                        ]);
                },
                'product_export' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'employee_create' => withInfo(),
                'warehouse',
                'contract' => function ($q) {
                    $q->select(['id', 'code', 'sale_invoice_percent', 'sale_invoice', 'cost_after_commission', 'type']);
                },
                'tabs' => function($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->where('qty', '>', 0);
                        }
                    ]);
                }
            ])
            ->firstOrFail();

        $req->is_import_direct = (bool) $req->is_import_direct;
        if ($req->product_export_request) {
            $product_export_request = $req->product_export_request;
            $settlement = false;
            if (isset($req->firm_contract)) {
                $settlement_contract = $req->firm_contract->settlement_contract;
                $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $req->created_at;
            }
            if ($product_export_request->firm_contract) {
                $contract = $product_export_request->firm_contract;
                $req->sale_invoice = $contract->total_product_discount;
                $total_after_extra = $contract->total_product_cost + $contract->total_product_extra;
                $req->sale_invoice_percent = $req->sale_invoice / $total_after_extra * 100;
                $req->cost_after_commission = $total_after_extra;
                $product_export_request->contract_code = $product_export_request->firm_contract->code;
            }

            if ($settlement) {
                $product_export = ProductExport::query()->where('product_export_request_id', $product_export_request->id)->first();
                $product_export_request->date_accounting = $product_export->approved_time->format('d/m/Y');
            }
            $product_export_request->settlement = $settlement;
        }

        if ($req->borrow_sell_request) {
            $borrow_sell_request = $req->borrow_sell_request;
            $settlement = false;
            if ($borrow_sell_request->contractable_type == FirmContract::class) {
                $settlement_contract = $borrow_sell_request->contractable->settlement_contract;
                $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $req->created_at;
            }
            $borrow_sell_request->contract_code = $borrow_sell_request->contractable->code ?? null;
            $borrow_sell_request->date_accounting = $borrow_sell_request->created_at->format('d/m/Y');
            $borrow_sell_request->settlement = $settlement;
        }
        if ($req->order_import_request_id) {
            $order_import_request = OrderImportRequest::getDataForShow($req->order_import_request_id);
            $req->order_import_request = $order_import_request;
        }

        $result = $req->toArray();
        $productIds = [];
        foreach ($result['products'] as $p) {
            $productIds[$p['product_id']][] = $p['unit_id'];
        }
        foreach ($result['tabs'] as $k => $tab) {
            if (!count($tab['products'])) {
                unset($result['tabs'][$k]);
            } else {
                foreach ($tab['products'] as $key => $p) {
                    if (!isset($productIds[$p['product_id']]) || !in_array($p['unit_id'], $productIds[$p['product_id']])) {
                        unset($result['tabs'][$k]['products'][$key]);
                    }
                }
                $result['tabs'][$k]['products'] = array_values($result['tabs'][$k]['products']);
            }
        }
        $result['tabs'] = array_values($result['tabs']);
        if ($req->type == self::MUA_HANG_NUOC_NGOAI) {
            $result['root_supplier_costs'] = $req->product_arrived_notify->contract->costs;
        }

        if (!$result['sale_invoice_percent'] && isset($result['contract'])) {
            $result['sale_invoice_percent'] = $result['contract'] ['sale_invoice_percent'];
            $result['sale_invoice'] = $result['contract'] ['sale_invoice'];
            $result['cost_after_commission'] = $result['contract'] ['cost_after_commission'];
        } elseif($result['sale_invoice_percent'] && isset($result['contract'])) {
            $result['sale_invoice'] = $result['contract'] ['sale_invoice'];
            $result['cost_after_commission'] = $result['contract'] ['cost_after_commission'];
        }
        if ($req->type == 7) {
            $employeeCreate = $req->product_export_request->employee_create;
            $result['employee_create'] = $employeeCreate;
        }

        return $result;
    }

    public static function getDataForProductImport ($id) {
        $product_import_request = ProductImportRequest::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->select('*', 'id as product_import_request_detail_id')
                    ->with([
                        'inland_notify_detail' => function ($q1) {
                            $q1->with([
                                'contract_detail' => function ($q2) {
                                    $q2->with([
                                        'order_request' => function ($q3) {
                                            $q3->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                },
                            ]);
                        },
                        'rule_inland_notify_detail' => function ($q1) {
                            $q1->with([
                                'order_request' => function ($q3) {
                                    $q3->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                            ]);
                        },
                        'details' => function($q1) {
                            $q1->select(['*', 'qty as order_qty'])->with([
                                'inland_order_request_new' => function($q2) {
                                    $q2->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'inland_contract_detail_new' => function ($q) {
                                    $q->with([
                                        'order_request' => function($q3) {
                                            $q3->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                },
                                'customer'
                            ]);
                        },
                    ])
                    ->where('qty', '>', 0);
                },
                'costs',
                'product_arrived_notify' => function ($q) {
                    $q->select(['id', 'code', 'type', 'buy_contract_id', 'vat_percent'])
                    ->with([
                        'products.details' => function ($q1) {
                            $q1->with([
                                'customer', 'inlandContractDetail', 'inland_order_request' => function ($q2) {
                                    $q2->with(['employee_create' => withInfo(true)]);
                                }
                            ]);
                        },
                    ]);
                },
                'inland_product_arrived_new',
                'contract' => function ($q) {
                    $q->select(['id', 'code', 'sale_invoice_percent', 'type'])->with(['final_products']);
                },
                'service_contract' => function ($q) {
                    $q->select(['id', 'code'])->with(['products' => function ($q) {
                        $q->select(['*', 'value_extra as extra_price']);
                    }]);
                },
                'firm_contract' => function ($q) {
                    $q->select(['id', 'code', 'total_product_discount', 'total_product_cost', 'total_product_extra'])->with(['products' => function ($q) {
                        $q->select(['*', 'price_extra as extra_price']);
                    }]);
                },
                'product_export_request' => function ($q) {
                    $q->select(['id', 'code', 'vat_percent', 'contract_id', 'service_contract_id', 'firm_contract_id', 'type', 'status'])
                        ->with(['contract', 'service_contract', 'firm_contract']);
                },
                'borrow_sell_request' => function ($q) {
                    $q->select(['id', 'code', 'contractable_id', 'contractable_type', 'status', 'created_at',  'vat_percent', 'firm_contract_tab_id']);
                },
                'supplier',
                'customer',
                'tabs' => function($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->where('qty', '>', 0);
                        }
                    ]);
                }
            ])
            ->firstOrFail();
        if ($product_import_request->product_export_request) {
            $product_export_request = $product_import_request->product_export_request;
            $settlement = false;
            if (isset($product_import_request->firm_contract)) {
                $settlement_contract = $product_import_request->firm_contract->settlement_contract;
                $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $product_import_request->created_at;
            }
            if ($product_export_request->contract) {
                $product_export_request->contract_code = $product_export_request->contract->code;
            } elseif ($product_export_request->service_contract) {
                $product_export_request->contract_code = $product_export_request->service_contract->code;
            } elseif ($product_export_request->firm_contract) {
                $product_export_request->contract_code = $product_export_request->firm_contract->code;
            }

            if ($settlement) {
                $product_export = ProductExport::query()->where('product_export_request_id', $product_export_request->id)->first();
                $product_export_request->date_accounting = $product_export->approved_time->format('d/m/Y');
            }
            $product_export_request->settlement = $settlement;
            $product_import_request->product_export_request = $product_export_request;
        }

        if ($product_import_request->borrow_sell_request) {
            $borrow_sell_request = $product_import_request->borrow_sell_request;
            $settlement = false;
            if ($borrow_sell_request->contractable_type == FirmContract::class) {
                $settlement_contract = $borrow_sell_request->contractable->settlement_contract;
                $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $product_import_request->created_at;
            }
            $borrow_sell_request->contract_code = $borrow_sell_request->contractable->code ?? null;
            $borrow_sell_request->date_accounting = $borrow_sell_request->created_at->format('d/m/Y');
            $borrow_sell_request->settlement = $settlement;
            $product_import_request->borrow_sell_request = $borrow_sell_request;
        }

        if ($product_import_request->firm_contract) {
            $firm_contract = $product_import_request->firm_contract;
            $total_discount = $firm_contract->total_product_discount;
            $total_after_extra = $firm_contract->total_product_cost + $firm_contract->total_product_extra;
            $product_import_request->sale_invoice = $total_discount;
            $product_import_request->sale_invoice_percent = $total_discount / $total_after_extra * 100;
            if (!$product_import_request->vat_percent) {
                if(isset($product_export_request)) {
                    $tab = null;
                    if (count($product_import_request->tabs)) {
                        $tab = $product_import_request->tabs[0]->firm_contract_tab ?: $product_import_request->firm_contract_tab;
                    }
                    $product_import_request->vat_percent = $tab ? $tab->vat_percent : $product_export_request->vat_percent;
                } elseif (isset($borrow_sell_request)) {
                    $tab = null;
                    if (count($borrow_sell_request->tabs)) {
                        $tab = $borrow_sell_request->tabs[0]->firm_contract_tab ?: $borrow_sell_request->firm_contract_tab;
                    }
                    $product_import_request->vat_percent = $tab ? $tab->vat_percent : $borrow_sell_request->vat_percent;
                }
            }
        } elseif ($product_import_request->contract) {
            $product_import_request->sale_invoice = $product_import_request->contract->sale_invoice;
            $product_import_request->sale_invoice_percent = $product_import_request->contract->sale_invoice_percent;
        }


        if ($product_import_request->order_import_request_id) {
            $order_import_request = OrderImportRequest::getDataForShow($product_import_request->order_import_request_id);
            $product_import_request->order_import_request = $order_import_request;
        }
        $product_import_request = $product_import_request->toArray();
        if (isset($product_import_request['tabs'])) {
            $tabs = [];
            foreach ($product_import_request['tabs'] as $tab) {
                if (count($tab['products'])) $tabs[] = $tab;
            }
            $product_import_request['tabs'] = $tabs;
        }
        return $product_import_request;
    }

    public static function getDataForWarehouseImportRequest($id)
    {
        $req = ProductImportRequest::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->select('*', 'id as product_import_request_detail_id')->where('qty', '>', 0);
                },
                'employee_create' => withInfo(),
                'tabs' => function($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->where('qty', '>', 0);
                        }
                    ]);
                },
                'product_export_request' => function ($q) {
                    $q->with([
                            'employee_create' => withInfo(),
                        ]);
                },
            ])
            ->firstOrFail();
        $result = $req->toArray();
        if ($req->type == 7) {
            $employeeCreate = $req->product_export_request->employee_create;
            $result['employee_create'] = $employeeCreate;
        }
        foreach ($result['tabs'] as $k => $tab) {
            if (!count($tab['products'])) {
                unset($result['tabs'][$k]);
            }
        }
        $result['tabs'] = array_values($result['tabs']);
        return $result;
    }

    public static function getDataForReturn($id)
    {
        $req = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->whereRaw('imported_qty > returned_qty')
                        ->select([
                            'id', 'parent_id', 'product_name', 'code', 'model_name', 'unit_name', 'unit_id', 'product_id', 'detail_type',
                            'brand_name', 'imported_qty', 'returned_qty', DB::raw('imported_qty - returned_qty as qty'),
                            'order_import_detail_id', 'inland_notify_detail_id', 'rule_inland_notify_detail_id', 'supplier_price as allocated_price'
                        ]);
                },
                'supplier' => function ($q) {
                    $q->select(['id', 'fullname']);
                },
                'product_arrived_notify' => function ($q) {
                    $q->select(['id', 'code', 'buy_contract_id', 'inland_buy_contract_id', 'vat_cost', 'vat_percent', 'payed_cost', 'total_cost'])
                        ->with([
//                            'contract' => function ($q1) {
//                                $q1->select(['id', 'code']);
//                            },
                            'inland_contract' => function ($q1) {
                                $q1->select(['id', 'code']);
                            },
                            'products'
                        ]);
                },
                'inland_product_arrived_new' => function ($q) {
                    $q->select(['id', 'code', 'inland_buy_contract_new_id'])
                        ->with([
                            'inland_buy_contract_new' => function ($q1) {
                                $q1->select(['id', 'code']);
                            },
                        ]);
                },
                'rule_inland_product_arrived_notify' => function ($q) {
                    $q->select(['id', 'code', 'inland_order_summary2_id'])
                        ->with([
                            'summary' => function ($q1) {
                                $q1->select(['id', 'code']);
                            },
                        ]);
                },
            ])
            ->firstOrFail();
        $result = $req->toArray();
        if (!$req->is_import_direct) {
            $warehouse_import_request = WarehouseImportRequest::query()->where('product_import_request_id', $id)->first();
            $warehouse_import = WarehouseImport::query()->where('warehouse_import_request_id', $warehouse_import_request->id)->first();
            $product_import = ProductImport::query()->where('warehouse_import_id', $warehouse_import->id)->first();
        } else {
            $product_import = ProductImport::query()->where('product_import_request_id', $req->id)->first();
        }

        $result['vat_percent_inland_cost'] = $product_import->sum_inland_cost_before_vat ? ($product_import->sum_vat_inland_cost / $product_import->sum_inland_cost_before_vat * 100) : 0;
        foreach($result['products'] as $key => $product) {
            foreach($product_import->products as $p) {
                if ($p->product_id == $product['product_id']) {
                    $result['products'][$key]['inland_cost'] = $p->inland_cost;
                }
            }
        }
        return $result;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['LOAI_YEU_CAU'] = self::TYPES[$this->type];
        $result['LOAI_NHAP'] = self::TYPES[$this->type];

        if (in_array($this->type, [4, 9, 14])) {
            $result['KHACH_HANG'] = $this->customer ? '<strong>Khách hàng</strong>: ' .$this->customer->fullname : '';
        } else {
            $result['NHA_CUNG_CAP'] = $this->supplier ? '<strong>Nhà cung cấp</strong>: '.$this->supplier->fullname : '';
        }


        $result['KHO_NHAP'] = $this->warehouse ? $this->warehouse->name : '';
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute()
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $product->product_name . '</td>';
            $data = $data . '<td>' . $product->model_name . '</td>';
            $data = $data . '<td>' . $product->code . '</td>';
            $data = $data . '<td>' . $product->brand->name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty, 2) . '</td>';
            $data = $data . '<td>' . $product->unit->name . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
                    <td style="text-align: center"><b>Đơn vị tính</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function validateSupplierCosts($supplier_costs)
    {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI && $supplier_costs) {
            foreach ($supplier_costs as $c) {
                $cost = BuyRequestCost::where('buy_request_id', $this->product_arrived_notify->contract->request_id)
                    ->where('cost_id', $c['cost_id'])
                    ->firstOrFail();
                // if ($c['value'] > $cost->value - $cost->allocated_value) return false;
            }
        }
        return true;
    }

    public function validateProducts($products)
    {
        // Nếu là nhập trả thì check k được trả quá sl xuất
        if ($this->is_return) {
            foreach ($products as $p) {
                if ($this->type == self::MUON_TRA_LAI) {
                    $req_product = ProductExportRequestDetail::where('parent_id', $this->product_export_request_id)
                        ->where('product_id', $p['product_id'])
                        ->where('detail_type', $p['detail_type'])
                        ->firstOrFail();
                    $unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
                    if ($p['qty'] * $unit_coefficient > $req_product->base_exported_qty - $req_product->borrow_returned_qty - $req_product->getReturningQty($this->id, null, null)) return false;
                } else if ($this->type == self::BAN_TRA_LAI) {
                    $req_product = ProductExportRequestDetail::query()->where('id', $p['product_export_request_detail_id'])
                        ->firstOrFail();
                    if ($p['qty'] > $req_product->exported_qty - $req_product->returned_qty) return false;
                } else if ($this->type == self::NHAP_BAN_MUON_TRA_LAI) {
                    $req_product = BorrowSellRequestProduct::query()->where('id', $p['borrow_sell_request_product_id'])
                        ->firstOrFail();
                    if ($p['qty'] > $req_product->approved_qty - $req_product->returned_qty) return false;
                }
            }
        }
        return true;
    }

    public function syncProducts($products)
    {
        ProductImportRequestDetail::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $detail = new ProductImportRequestDetail();
            $detail->product_id = $p['product_id'];
            $detail->product_name = $product->name;
            $detail->model_id = $product->model_id;
            $detail->model_name = $product->model->name;
            $detail->unit_id = $unit->id;
            $detail->unit_name = $unit->name;
            $detail->brand_id = $product->brand_id;
            $detail->brand_name = $product->brand->name;
            $detail->code = $product->code;
            $detail->detail_type = $p['detail_type'];
            $detail->qty = $p['qty'];
            $detail->parent_id = $this->id;
            $detail->unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
            $detail->allocated_price = $p['allocated_price'] ?? 0;
            $detail->rebate_price = $p['rebate_price'] ?? 0;
            $detail->price = $p['price'] ?? 0;
            $detail->extra_price = $p['extra_price'] ?? 0;
            $detail->price_buy = $p['price_buy'] ?? 0;
            $detail->amount_price_buy = $p['amount_price_buy'] ?? 0;
            $detail->product_export_request_detail_id = $p['product_export_request_detail_id'] ?? null;
            $detail->borrow_sell_request_product_id = $p['borrow_sell_request_product_id'] ?? null;
            $detail->ztec_manufacture_requirement_product_id = $p['ztec_manufacture_requirement_product_id'] ?? null;
            if ($this->is_order_import) {
                $req_product = ProductArrivedNotifyDetail::where('parent_id', $this->notify_id)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->firstOrFail();
                $detail->supplier_price = $req_product->supplier_price;
                if ($this->type == self::MUA_HANG_NUOC_NGOAI) {
                    $detail->import_tax_percent = $p['import_tax_percent'];
                    $detail->import_tax = $p['import_tax'];
                }
            }
            if ($this->is_return) {
                $product_export = ProductExport::where('product_export_request_id', $this->product_export_request_id)->firstOrFail();
                if ($this->type == self::MUON_TRA_LAI) {
                    $req_product = ProductExportDetail::where('parent_id', $product_export->id)
                        ->where('product_id', $p['product_id'])
                        ->firstOrFail();
                    $detail->supplier_price = $req_product->export_price * $detail->unit_coefficient;
                } else if ($this->type == self::BAN_TRA_LAI) {
                    $req_product = ProductExportDetail::where('parent_id', $product_export->id)
                        ->where('product_id', $p['product_id'])
                        ->where('unit_id', $p['unit_id'])
                        ->where('detail_type', $p['detail_type'])
                        ->firstOrFail();
                    $detail->supplier_price = $req_product->export_price * $req_product->unit_coefficient;
                } else if ($this->type == self::NHAP_BAN_MUON_TRA_LAI) {
                    $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $this->borrow_sell_request_id)->firstOrFail();
                    $req_product = BorrowSellProduct::where('parent_id', $borrow_sell->id)
                        ->where('product_id', $p['product_id'])
                        ->where('unit_id', $p['unit_id'])
                        ->firstOrFail();
                    $detail->supplier_price = $req_product->export_price;
                }
            }
            if ($this->type == self::MUA_HANG_TRONG_NUOC_MOI) {
                $req_product = InlandProductArrivedNotifyProductDetail::findOrFail($p['inland_notify_detail_id']);
                $detail->inland_notify_detail_id = $p['inland_notify_detail_id'];
                $detail->supplier_price = $req_product->supplier_price;
            }
            if ($this->type == self::MUA_HANG_TRONG_NUOC_HDNT) {
                $req_product = RuleInlandProductArrivedNotifyProductDetail::findOrFail($p['rule_inland_notify_detail_id']);
                $detail->rule_inland_notify_detail_id = $p['rule_inland_notify_detail_id'];
                $detail->supplier_price = $req_product->supplier_price;
            }
            if ($this->type == self::MUA_HANG_TRONG_NUOC_TU_DO) {
                $detail->supplier_price = $p['supplier_price'];
                $detail->vat_percent = $p['vat_percent'];
                $detail->arrived_qty = $p['arrived_qty'] ?? 0;
                $detail->save();
                if (isset($p['details'])) {
                    $detail->syncCustomers($p['details']);
                }
            }

            if ($this->type == self::MUA_HANG_TRONG_NUOC || $this->type == self::NHAP_HANG_ZITEC) {
                $detail->supplier_price = $p['supplier_price'];
                $detail->vat_percent = $p['vat_percent'];
                $detail->save();
            }

            if ($this->type == self::NHAP_GUI) {
                $req_product = ProductExportRequestDetail::where('parent_id', $this->product_export_request_id)
                    ->where('product_id', $p['product_id'])
                    ->firstOrFail();
                $detail->supplier_price = $req_product->price;
            }
            $detail->save();
        }
    }

    public function syncTabs($tabs) {
        ProductImportRequestTabProduct::where('product_import_request_id', $this->id)->delete();
        ProductImportRequestTab::where('parent_id', $this->id)->delete();
        foreach ($tabs as $tab) {
            $t = new ProductImportRequestTab();
            $t->parent_id = $this->id;
            $t->firm_contract_id = $this->firm_contract_id;
            $t->firm_contract_tab_id = $tab['firm_contract_tab_id'];
            $t->name = $tab['name'] ?? '';
            $t->save();
            $t->syncTabProducts($tab['products']);
        }
    }

    public function syncCosts($foreign_costs, $inland_costs, $supplier_costs, $contract_costs, $mode = "create")
    {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI) {
            if ($foreign_costs) {
                $exists = array_filter(array_map("getId", $foreign_costs));
                ImportCost::where('product_import_request_id', '=', $this->id)
                    ->where('type', ImportCost::QUOC_TE)
                    ->whereNotIn('id', $exists)
                    ->delete();
                foreach ($foreign_costs as $c) {
                    $cost = null;
                    if (isset($c['id'])) {
                        $cost = ImportCost::where('product_import_request_id', $this->id)
                            ->where('type', ImportCost::QUOC_TE)
                            ->where('id', $c['id'])->first();
                    }
                    if (!$cost) {
                        $cost = new ImportCost();
                        $cost->product_import_request_id = $this->id;
                        $cost->type = ImportCost::QUOC_TE;
                    }
                    $cost->cost_id = $c['cost_id'];
                    $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::QUOC_TE)->firstOrFail();
                    $cost->name = $cost_obj->name;
                    $cost->value = $c['value'];
                    $cost->currency = $c['currency'];
                    $cost->exchange_rate = isset($c['exchange_rate']) ? $c['exchange_rate'] : 1;
                    if (isset($c['attachment'])) {
                        if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                            $s3Client = new CmcS3Helper();
                            $file = $c['attachment'];
                            $result = $s3Client->putFile($file, 'product_imports');
                            if ($result) $cost->attachment = $result;
                        } else {
                            $cost->attachment = $c['attachment'];
                        }
                    }
                    $cost->save();
                }
            } else {
                ImportCost::where('product_import_request_id', '=', $this->id)
                    ->where('type', ImportCost::QUOC_TE)
                    ->delete();
            }
            if ($supplier_costs) {
                ImportCost::where('product_import_request_id', '=', $this->id)
                    ->where('type', ImportCost::NCC)
                    ->delete();
                foreach ($this->product_arrived_notify->contract->costs as $c) {
                    $cost = new ImportCost();
                    $cost->product_import_request_id = $this->id;
                    $cost->type = ImportCost::NCC;
                    $cost->cost_id = $c->cost_id;
                    $cost->attachment = $c->attachment;
                    $cost->name = $c->name;
                    foreach ($supplier_costs as $sc) {
                        if ($sc['cost_id'] == $c->cost_id) {
                            $cost->value = $sc['value'];
                        }
                    }
                    $cost->currency = $this->currency;
                    $cost->exchange_rate = $this->exchange_rate ? $this->exchange_rate : 1;
                    $cost->save();
                }
            } else {
                ImportCost::where('product_import_request_id', '=', $this->id)
                    ->where('type', ImportCost::NCC)
                    ->delete();
            }
        }
        if ($inland_costs) {
            $exists = array_filter(array_map("getId", $inland_costs));
            ImportCost::where('product_import_request_id', '=', $this->id)
                ->where('type', ImportCost::NOI_DIA)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($inland_costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = ImportCost::where('product_import_request_id', $this->id)
                        ->where('type', ImportCost::NOI_DIA)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new ImportCost();
                    $cost->product_import_request_id = $this->id;
                    $cost->type = ImportCost::NOI_DIA;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NOI_DIA)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value_before_vat = $c['value_before_vat'];
                $cost->vat_percent = $c['vat_percent'];
                $cost->vat_cost = $cost->value_before_vat * $cost->vat_percent / 100;
                $cost->value = $cost->value_before_vat + $cost->vat_cost;
                $cost->supplier_id = $c['supplier_id'];
                $cost->note = isset($c['note']) ? $c['note'] : '';
                $cost->currency = 'VNĐ';
                $cost->exchange_rate = 1;
                if (isset($c['attachment'])) {
                    if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                        $s3Client = new CmcS3Helper();
                        $file = $c['attachment'];
                        $result = $s3Client->putFile($file, 'product_imports');
                        if ($result) $cost->attachment = $result;
                    } else {
                        $cost->attachment = $c['attachment'];
                    }
                }
                $cost->save();
            }
        } else {
            ImportCost::where('product_import_request_id', '=', $this->id)
                ->where('type', ImportCost::NOI_DIA)
                ->delete();
        }

        if ($contract_costs) {
            $exists = array_filter(array_map("getId", $contract_costs));
            ImportCost::where('product_import_request_id', '=', $this->id)
                ->where('type', ImportCost::HOP_DONG_MUA)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($contract_costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = ImportCost::where('product_import_request_id', $this->id)
                        ->where('type', ImportCost::HOP_DONG_MUA)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new ImportCost();
                    $cost->product_import_request_id = $this->id;
                    $cost->type = ImportCost::HOP_DONG_MUA;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value_before_vat = $c['value_before_vat'];
                $cost->vat_percent = $c['vat_percent'];
                $cost->vat_cost = $cost->value_before_vat * $cost->vat_percent / 100;
                $cost->value = $cost->value_before_vat + $cost->vat_cost;
                $cost->note = isset($c['note']) ? $c['note'] : '';
                $cost->currency = 'VNĐ';
                $cost->exchange_rate = 1;
                $cost->save();
            }
        } else {
            ImportCost::where('product_import_request_id', '=', $this->id)
                ->where('type', ImportCost::HOP_DONG_MUA)
                ->delete();
        }
    }

    public function getSumQtyAttribute()
    {
        $result = 0;
        foreach ($this->products as $p) {
            $result += $p->quantity;
        }
        return $result;
    }

    public function getSumAmountAttribute()
    {
        $result = 0;
        foreach ($this->products as $p) {
            $result += $p->total_amount;
        }
        return $result;
    }

    public static function searchByFilter($request)
    {
        $result = ProductImportRequest::with([
            'employee_create' => withInfo(true),
            'customer' => function ($q) {
                $q->select([
                    'id', 'code', 'fullname'
                ]);
            },
            'approver' => withInfo(),
        ]);

        $permissions = [
            'is_all_company' => (auth()->user()->can('Xem yêu cầu nhập hàng theo tổng công ty')),
            'is_company' => auth()->user()->can('Xem yêu cầu nhập hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem yêu cầu nhập hàng theo phòng ban'),
            'is_part' => auth()->user()->can('Xem yêu cầu nhập hàng theo bộ phận'),
        ];

        if ($request->type == 'accounting') {
            if (Auth::user()->can('Kế toán kho')) {
                $result->where('status', '!=', 0)->where('status', '!=', 3);
            }
        } else if ($request->type == 'managerApprove') {
            if (auth()->user()->can('Ban kiểm soát duyệt giá nhập hàng trả lại') || auth()->user()->can('BGD duyệt giá nhập hàng trả lại')) {
                $result->where(function ($sql) {
                    if (auth()->user()->can('Ban kiểm soát duyệt giá nhập hàng trả lại')) {
                        $sql->orWhere('status', 10);
                    }
                    if (auth()->user()->can('BGD duyệt giá nhập hàng trả lại')) {
                        $sql->orWhere('status', 11);
                    }
                });
            } else {
                $result->where('created_by', Auth::user()->id);
            }
        } else if ($request->type == 'order') {
            $result = $result->where('created_by', Auth::user()->id)
                ->where('status', 5)
                ->whereIn('type', [self::MUA_HANG_TRONG_NUOC, self::MUA_HANG_TRONG_NUOC_TU_DO])
                ->where('is_complete', true);
        } else if ($request->type == 'all') {
            if ($permissions['is_all_company']) {

            } else if ($permissions['is_company']) {
                $result = $result->where('company_id', auth()->user()->info->company_id);
            } else if ($permissions['is_department']) {
                $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('department_id')
                ->toArray();
                $result = $result->whereIn('department_id', $department_ids);
            } else if ($permissions['is_part']) {
                $part_ids = EmployeeManagePart::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('part_id')
                ->toArray();
                $result = $result->whereIn('part_id', $part_ids);
            } else {
                $product_export_request_ids = ProductExportRequest::where('created_by', auth()->user()->id)
                    ->pluck('id')
                    ->toArray();
                $result->where(function($q) use ($product_export_request_ids) {
                    $q->orWhere(function($q1) {
                        $q1->where('created_by', auth()->user()->id)
                            ->whereNotIn('type', [self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH, self::NHAP_DIEU_CHUYEN_KHO_NOI_BO]);
                    })
                    ->orWhere(function($q2) use ($product_export_request_ids) {
                        $q2->whereIn('product_export_request_id', $product_export_request_ids)
                        ->whereIn('type', [self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH, self::NHAP_DIEU_CHUYEN_KHO_NOI_BO]);
                    });
                });
            }
            if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
                $result->where(function ($q) {
                    $q->where('status', '!=', 3)->orWhere(function ($q1) {
                        $q1->where('status', 3)->where('created_by', auth()->user()->id);
                    });
                });
            }
        } else if ($request->type == 'for_approve') {
            $result = $result->where('status', '=', 2)->where('company_id', auth()->user()->info->company_id);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->import_type)) {
            $result = $result->where('type', $request->import_type);
        }

        if (!empty($request->created_by)) {
            $result->where(function($q) use ($request) {
                $q->orWhere(function($q1) use ($request) {
                    $q1->where('created_by', $request->created_by)
                        ->where('type', '!=', 7);
                })
                ->orWhere(function($q2) use ($request) {
                    $q2->whereHas('product_export_request', function ($q3) use ($request) {
                        $q3->where('created_by', $request->created_by);
                    })
                    ->where('type', '=', 7);
                });
            });
        }

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_id', $request->supplier);
        }

        if (!empty($request->customer)) {
            $result = $result->where('customer_id', $request->customer);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->where('warehouse_id', $request->warehouse_id);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->product_name)) {
            $product_import_request_ids = ProductImportRequestDetail::where(function($q) use ($request) {
                    $q->where('product_name', 'like', '%' . $request->product_name . '%')
                    ->orWhere('code', 'like', '%' . $request->product_name . '%');
                })
                ->Where('qty', '>', 0)
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $product_import_request_ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        return $result;
    }

    public function generateCode()
    {
        $this->code = "PYCNH-" . generateCode(5, $this->id);
        $this->save();
    }

    public function canView()
    {
        if ($this->type == self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH && Auth::user()->can('Kế toán kho')) return true;
        if (auth()->user()->can('Ban kiểm soát duyệt giá nhập hàng trả lại') || auth()->user()->can('BGD duyệt giá nhập hàng trả lại')) return true;
        if (auth()->user()->can('Xem yêu cầu nhập hàng theo tổng công ty') || auth()->user()->can('Xem yêu cầu nhập hàng theo công ty')
            || auth()->user()->can('Xem yêu cầu nhập hàng theo phòng ban') || auth()->user()->can('Xem yêu cầu nhập hàng theo bộ phận')) return true;
        if (Auth::user()->can('Kế toán kho') && $this->status != 3 && $this->company_id == Auth::user()->info->company_id) return true;
        if ($this->created_by == Auth::user()->id) return true;
    }

    public function canEdit()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by && $this->type != self::MUA_HANG_NUOC_NGOAI_MOI;
    }

    public function canCancel()
    {
        return $this->status == 3 && Auth::user()->id == $this->created_by &&
            $this->type != self::NHAP_DIEU_CHUYEN_KHO_NOI_BO &&
            $this->type != self::NHAP_DIEU_CHUYEN_CUNG_THU_KHO &&
            $this->type != self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH &&
            $this->type != self::MUA_HANG_NUOC_NGOAI_MOI;
    }

    public function canApprove()
    {
        if ($this->is_import_direct) return false;
        if ($this->type == self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH && $this->status == 2 && Auth::user()->id == $this->product_export_request->created_by) return true;
        if (!Auth::user()->can('Kế toán kho') || $this->status != 2) return false;
        if ($this->type == self::NHAP_DIEU_CHUYEN_KHO_NOI_BO && Auth::user()->id != $this->created_by) return false;
        return true;
    }

    public function canProductImport()
    {
        if ($this->status == 2 && $this->is_import_direct && Auth::user()->can('Kế toán kho')) return true;
        return false;
    }

    public function canControlBoardApprove()
    {
        if ($this->status == 10 && auth()->user()->can('Ban kiểm soát duyệt giá nhập hàng trả lại')) return true;
        return false;
    }

    public function canBoardOfManagerApprove()
    {
        if ($this->status == 11 && auth()->user()->can('BGD duyệt giá nhập hàng trả lại')) return true;
        return false;
    }

    public function canDeny()
    {
        return ($this->canApprove() && !$this->is_import_direct)
        || ($this->canProductImport() && $this->is_import_direct)
        && $this->type != self::MUA_HANG_NUOC_NGOAI_MOI;
    }

    public function getIsOrderImportAttribute()
    {
        // return $this->type == self::MUA_HANG_NUOC_NGOAI || $this->type == self::MUA_HANG_TRONG_NUOC;
        return $this->type == self::MUA_HANG_NUOC_NGOAI;
    }

    public function getIsForeignAttribute()
    {
        return $this->type == self::MUA_HANG_NUOC_NGOAI && $this->currency != 'VNĐ';
    }

    public function getIsReturnAttribute()
    {
        return $this->type == self::BAN_TRA_LAI || $this->type == self::MUON_TRA_LAI || $this->type == self::NHAP_BAN_MUON_TRA_LAI;
    }

    public function canSupplierReturn()
    {
        if (!$this->is_complete || Auth::user()->id != $this->created_by ||
            !in_array($this->type, [self::MUA_HANG_NUOC_NGOAI, self::MUA_HANG_TRONG_NUOC, self::MUA_HANG_TRONG_NUOC_MOI, self::MUA_HANG_TRONG_NUOC_HDNT, self::MUA_HANG_TRONG_NUOC_TU_DO]) ||
            $this->status != 5) {
            return false;
        }
        $pending = ProductExportRequest::where('product_import_request_id', $this->id)
            ->where('type', ProductExportRequest::XUAT_TRA_NCC)
            ->where('is_completed', false)
            ->first();
        if ($pending) return false;
        return true;
    }

    public function approve()
    {
        $this->status = 7;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        if ($this->type == self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
            foreach ($this->product_export_request->product_transfer_requests as $r) {
                $r->status = 8;
                $r->save();
            }
        }

        $notification = new Notification();
        $notification->url = route("productImportRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname . ' vừa duyệt yêu cầu nhập hàng: <b>' . $this->code . '</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $this->created_by, messageFromNotification($notification));
        Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->activity_message);
    }

    public function send()
    {
        $this->received_time = Carbon::now();
        $this->save();

        $user_create = $this->employee_create;

        $notifications = [];
        foreach (Warehouse::getAccountantIds($this->warehouse_id) as $user) {
            $notification = [
                'url' => route("productImportRequest.show", $this->id, false),
                'content' => $user_create->info->fullname . " vừa tạo yêu cầu nhập hàng: <b>" . $this->code . "</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => $user_create->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            array_push($notifications, $notification);
        }
        Notification::insert($notifications);

        $message = [
            'url' => route("productImportRequest.show", $this->id, false),
            'content' => $user_create->info->fullname . " vừa tạo yêu cầu nhập hàng: <b>" . $this->code . "</b>",
            'sender_name' => $user_create->info->fullname,
            'sender_avatar' => $user_create->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("ke_toan_kho" . $this->warehouse_id, json_encode($message));
        Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->activity_message);
    }

    public function getActivityMessageAttribute()
    {
        return json_encode([
            'id' => $this->id,
            'code' => $this->code,
            'requester' => $this->employee_create->fullname,
            'created_at' => $this->created_at,
            'received_time' => $this->received_time,
            'approved_time' => $this->approved_time,
            'handled_time' => $this->handled_time,
            'diff' => diffInTime($this->received_time, $this->handled_time),
            'type_name' => 'Yêu cầu nhập hàng',
            'data_type' => 'import_request',
            'remove' => $this->status == 3 || $this->status == 6
        ]);
    }

    public function saveHistory()
    {
        $version = new ProductImportRequestVersion();
        $version->product_import_request_id = $this->id;
        $version->employee_id = Auth::user() ? Auth::user()->id : config('admin');
        $version->save();
        $origin = $this->getOriginal();
        $changes = $this->getAttributes();

        foreach ($changes as $key => $value) {
            if (!isset($origin[$key])) $origin[$key] = null;
            if (in_array($key, self::HISTORY_FIELDS, true) && $origin[$key] != $changes[$key]) {
                $old_value = $origin[$key];
                $new_value = $changes[$key];

                $this->createHistoryRecord($version->id, $key, $old_value, $new_value);
            }
        }

        $change = ProductImportRequestHistory::where('version_id', $version->id)->first();
        if (!$change) $version->delete();
    }

    public function createHistoryRecord($version_id, $column_name, $old_value, $new_value)
    {
        // if (in_array($column_name, ['approved_time', 'received_time', 'handled_time', 'rejected_time'])) {
        //     $old_value = $old_value ? Carbon::parse($old_value)->format('d/m/Y H:i') : '';
        //     $new_value = $new_value ? Carbon::parse($new_value)->format('d/m/Y H:i') : '';
        // }
        $history = new ProductImportRequestHistory();
        $history->version_id = $version_id;
        $history->column_name = $column_name;
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->product_import_request_id = $this->id;
        $history->save();
    }

    public function getDenyStatusAttribute()
    {
        return $this->type == self::MUA_HANG_NUOC_NGOAI_MOI ? 6 : 3;
    }
}
