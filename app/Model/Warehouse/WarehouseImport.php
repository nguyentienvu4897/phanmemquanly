<?php

namespace App\Model\Warehouse;

use App\Contract;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\ServiceContract;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use Auth;
use \Carbon\Carbon;
use App\Model\Order\ProductArrivedNotify;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Warehouse\WarehouseImportLot;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Product;

class WarehouseImport extends ImportModel
{
    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if ($model->warehouse_import_request_id) {
                $warehouseImportRequest = $model->warehouse_import_request;
                FilterDepartmentHelper::saveInfo($model, $warehouseImportRequest);
            } elseif ($model->join_export_request_id) {
                $joinExportRequest = $model->join_export_request;
                FilterDepartmentHelper::saveInfo($model, $joinExportRequest);
            }

        });
    }

    public const DANG_XEP = 2;
    public const DANG_NHAP = 3;

    public function warehouse_import_request()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportRequest', 'warehouse_import_request_id', 'id');
    }

    public function join_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\JoinExportRequest', 'join_export_request_id', 'id');
    }

    public function warehouse_transfer()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehouseTransfer', 'warehouse_transfer_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\WarehouseImportLot', 'parent_id', 'id');
    }

    public function tmp_products()
    {
        return $this->hasMany('App\Model\Warehouse\TmpWarehouseImportLot', 'parent_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function parent_warehouse_import()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImport', 'parent_warehouse_import_id', 'id');
    }

    public function road()
    {
        return $this->belongsTo('App\Model\Common\Road', 'road_id', 'id');
    }

    public function trips()
    {
        return $this->hasMany('App\Model\Warehouse\ActivityHasDeliveryTrip', 'warehouse_import_id', 'id');
    }

    public function trip_details()
    {
        return $this->hasMany('App\Model\Warehouse\ActivityHasDeliveryTrip', 'warehouse_import_id', 'id');
    }

    public function contract()
    {
        return $this->belongsTo('App\Contract', 'contract_id', 'id');
    }

    public function firm_contract()
    {
        return $this->belongsTo(FirmContract::class);
    }

    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function wr_service_contract()
    {
        return $this->belongsTo(WrServiceContract::class, 'wr_service_contract_id');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function accounting_activity()
    {
        return $this->hasOne('App\Model\Warehouse\ProductImport', 'warehouse_import_id', 'id');
    }

    public function product_import()
    {
        return $this->hasOne(ProductImport::class);
    }

    public function tabs()
    {
        return $this->hasMany(WarehouseImportTab::class, 'parent_id');
    }

    public function company ()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function arrange_delivery()
    {
        return $this->hasOne(WarehouseImportExportArrangeDelivery::class, 'parent_id', 'id')->where('type', 1);
    }

    public function excShortage()
    {
        return $this->hasOne(ExcShortageWarehouseImport::class, 'warehouse_import_id', 'id');
    }

    public function executors()
    {
        return $this->hasMany(WarehouseImportExportArrangeDeliveryExecutor::class, 'parent_id', 'id')->where('type', 1);
    }



    public function getOrderNotificationIdAttribute()
    {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI) return $this->warehouse_import_request->order_notification_id;
        return null;
    }

    public function getProductArrivedNotifyAttribute()
    {
        if ($this->is_order_import) return $this->warehouse_import_request->product_arrived_notify;
        return null;
    }

    public function getHasProductImportRequestAttribute()
    {
        return $this->type != self::NHAP_DIEU_CHUYEN_CUNG_THU_KHO && $this->type != self::NHAP_GHEP;
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('warehouseImport.show', $this->id) . '" target="_blank">' . $this->code . '</a>';
    }

    public static function getDataForEdit($id)
    {
        $object = WarehouseImport::findOrFail($id);
        if ($object->step == self::DANG_NHAP) {
            $result = WarehouseImport::where('id', $id)
                ->with([
                    'warehouse_import_request' => function ($q) {
                        $q->with([
                            'employee_create' => withInfo()
                        ]);
                    },
                    'products' => function ($q) {
                        $q->with([
                            'details' => function ($q1) {
                                $q1->with(['position']);
                            }
                        ]);
                    },
                    'parent_warehouse_import' => function ($q) {
                        $q->select(['id', 'code']);
                    },
                    'trips' => function ($q) {
                        $q->with([
                            'trip',
                            'vehicle',
                            'vehicle_owner' => function ($q) {
                                $q->select(['id', 'fullname']);
                            },
                            'vehicle_company' => function ($q1) {
                                $q1->select(['id', 'name']);
                            },
                        ]);
                    },
                    'warehouse' => function($q) {
                        $q->select(['id', 'code', 'name']);
                    },
                    'employee_create' => withInfo(),
                    'tabs.products',
                    'arrange_delivery',
                    'executors'
                ])
                ->first()
                ->toArray();
        } else {
            $result = WarehouseImport::where('id', $id)
                ->with([
                    'warehouse_import_request' => function ($q) {
                        $q->with([
                            'employee_create' => withInfo()
                        ]);
                    },
                    'tmp_products' => function ($q) {
                        $q->with([
                            'details'
                        ]);
                    },
                    'trips' => function ($q) {
                        $q->with([
                            'trip',
                            'vehicle',
                            'vehicle_owner' => function ($q) {
                                $q->select(['id', 'fullname']);
                            },
                            'vehicle_company' => function ($q1) {
                                $q1->select(['id', 'name']);
                            },
                        ]);
                    },
                    'warehouse' => function($q) {
                        $q->select(['id', 'code', 'name']);
                    },
                    'employee_create' => withInfo(),
                    'tabs.products',
                    'arrange_delivery',
                    'executors'
                ])
                ->first()
                ->toArray();
            $result['products'] = $result['tmp_products'];
        }
        for ($i = 0; $i < count($result['products']); $i++) {
            $unit_coefficient = $result['products'][$i]['unit_coefficient'];
            $product_id = $result['products'][$i]['product_id'];
            for ($j = 0; $j < count($result['products'][$i]['details']); $j++) {
                $position_id = $result['products'][$i]['details'][$j]['position_id'];
                $position = Position::findOrFail($position_id);
                $position->unit_qty = floor($position->getStockByProduct($product_id) / $unit_coefficient);
                $result['products'][$i]['details'][$j]['position'] = $position;
            }
        }

        return $result;
    }

    public static function getDataForBarcode($id)
    {
        // $req = WarehouseImportLot::where('parent_id', $id)
        //         ->join('products', 'products.id', 'warehouse_import_lots.product_id')
        //         ->join('groups', 'groups.id', 'products.group_id')
        //         ->select('warehouse_import_lots.product_name as product_name
        //                 warehouse_import_lots.model_name as model_name
        //                 warehouse_import_lots.brand_name as brand_name
        //                 warehouse_import_lots.code as code
        //                 warehouse_import_lots.unit_id as unit_id
        //                 groups.barcode_template_type as barcode_template_type')->get();
        $result = WarehouseImportLot::where('parent_id', $id)
            ->with([
                'product' => function ($q) {
                    $q->with([
                        'group',
                        'list_units'
                    ]);
                }
            ])->get();
        // $result = $req->toArray();
        return $result;
    }

    public static function getDataForShow($id)
    {
        $req = WarehouseImport::where('id', $id)
            ->with([
                'warehouse_import_request' => function ($q) {
                    $q->with([
                        'employee_create' => withInfo()
                    ]);
                },
                'warehouse_transfer' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'products' => function ($q) {
                    $q->with([
                        'details' => function ($q1) {
                            $q1->with(['position']);
                        }
                    ]);
                    $q->with([
                        'details' => function ($q1) {
                            $q1->with(['position']);
                        }
                    ]);
                },
                'parent_warehouse_import' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'road' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'trips' => function ($q) {
                    $q->with([
                        'trip',
                        'vehicle',
                        'vehicle_owner' => function ($q) {
                            $q->select(['id', 'fullname']);
                        },
                        'vehicle_company' => function ($q1) {
                            $q1->select(['id', 'name']);
                        },
                    ]);
                },
                'warehouse' => function($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'employee_create' => withInfo(),
                'tabs.products',
                'arrange_delivery',
                'executors'
            ])
            ->firstOrFail();

        $canChangeTransportType = true;

        foreach($req->trips as $t) {
            if ($t->trip->status == 3 ) {
                $canChangeTransportType = false;
                break;
            }
        }

        $req->canChangeTransportType = $canChangeTransportType;

        $result = $req->toArray();

        return $result;
    }

    public static function getInformationDiscrepancy($id)
    {
        $req = self::where('w.id', $id)
            ->select('w.id as warehouse_import_id','w.supplier_id as supplier_id', 'w.code as warehouse_import_code','wir.id as warehouse_import_request_id', 'pir.id as product_import_request_id', 'pir.code as product_import_request_code', 'i.inland_buy_contract_new_code as inland_buy_contract_new_code', 'i.inland_buy_contract_new_id as inland_buy_contract_new_id', 'o.buy_contract2_code as inland_buy_contract_new_code1', 'o.buy_contract2_id as inland_buy_contract_new_id1', 'o.invoice2_id', 'o.invoice2_code')
            ->from('warehouse_imports as w')
            ->join('warehouse_import_requests as wir', 'w.warehouse_import_request_id', '=', 'wir.id')
            ->join('product_import_requests as pir', 'wir.product_import_request_id', '=', 'pir.id')
            ->leftjoin('inland_product_arrived_news as i', 'i.id', '=', 'pir.inland_product_arrived_new_id')
            ->leftJoin('order_import_requests as o', 'pir.order_import_request_id', '=', 'o.id')
            ->first()
            ->toArray();

        // Get Product
        $warehouse_import_lots = WarehouseImportLot::where('parent_id', $id)
            ->select(['*', 'code as product_code'])
            ->whereRaw('CAST(request_qty AS SIGNED) != CAST(qty AS SIGNED)')
            ->get();
        $warehouse_import_lot_ary = $warehouse_import_lots->toArray();
        foreach ($warehouse_import_lot_ary as $k => $w) {
            // Lấy đơn giá
            $product_import_request_details = ProductImportRequestDetail::select('product_import_request_details.*', 'product_import_requests.currency')->join('product_import_requests', 'product_import_requests.id', '=', 'product_import_request_details.parent_id')->where('parent_id', $req['product_import_request_id'])->where('product_id', $w['product_id'])->first();
            $warehouse_import_lot_ary[$k]['supplier_price'] = $product_import_request_details->supplier_price;
            $warehouse_import_lot_ary[$k]['currency'] = $product_import_request_details->currency;
        }
        $req['products'] = $warehouse_import_lot_ary;
        return $req;
    }

    public static function getDataForProductImport($id)
    {
        $data = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'products',
                'warehouse',
                'supplier' => function ($q) {
                    $q->select(['id', 'fullname']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'trips' => function ($q) {
                    $q->with([
                        'trip',
                        'vehicle',
                        'vehicle_owner' => function ($q) {
                            $q->select(['id', 'fullname']);
                        },
                        'vehicle_company' => function ($q1) {
                            $q1->select(['id', 'name']);
                        },
                    ]);
                },
                'tabs.products',
                'arrange_delivery',
                'executors'
            ])
            ->firstOrFail();
        $result = $data->toArray();
        $product_import_request_id = $data->warehouse_import_request ? $data->warehouse_import_request->product_import_request_id : null;
        if ($product_import_request_id) {
            $product_import_request = ProductImportRequest::where('id', $product_import_request_id)
                ->with([
                    'products' => function ($q) {
                        $q->with([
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
                        ]);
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
                ])
                ->firstOrFail();
            if ($product_import_request->product_export_request) {
                $product_export_request = $product_import_request->product_export_request;
                $settlement = false;
                if (isset($product_import_request->firm_contract)) {
                    $settlement_contract = $product_import_request->firm_contract->settlement_contract;
                    $settlement = $settlement_contract && $settlement_contract->status == 5 && $settlement_contract->approved_time && $settlement_contract->approved_time <= $product_import_request->created_at;
                }
                if ($product_export_request->firm_contract) {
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
            }


            if ($product_import_request->order_import_request_id) {
                $order_import_request = OrderImportRequest::getDataForShow($product_import_request->order_import_request_id);
                $product_import_request->order_import_request = $order_import_request;
            }

            $result['product_import_request'] = $product_import_request;
        }
        if ($data->join_export_request_id) {
            $product_export = ProductExport::query()->where('join_export_request_id', $data->join_export_request_id)->first();
            $result['product_export'] = $product_export;
            // tính giá nhập ghép
            foreach ($result['products'] as $key => $product) {
                $supplier_price = 0;
                $join_export_request_product = JoinExportRequestProduct::query()->where('parent_id', $data->join_export_request_id)
                ->where('product_id', $product['product_id'])->first();
                if ($join_export_request_product) {
                    $recipe_products = $join_export_request_product->recipe_products;
                    foreach ($recipe_products as $recipe) {
                        $product_export_detail = ProductExportDetail::query()->where('parent_id', $product_export->id)->where('product_id', $recipe->product_id)->first();
                        $supplier_price += $product_export_detail->export_price ?? 0;
                    }
                }
                $result['products'][$key]['supplier_price'] = $supplier_price;
            }

        }
        if (@$data->warehouse_import_request->split_export_request_id) {
            $product_export = ProductExport::query()->where('split_export_request_id', $data->warehouse_import_request->split_export_request_id)->first();
            $result['product_export'] = $product_export;
            foreach ($result['products'] as $key => $product) {
                $lastest = ProductImportDetail::query()
                    ->where('product_id', $product['product_id'])
                    ->orderBy('id', 'DESC')
                    ->first();
                $result['products'][$key]['supplier_price'] = $lastest->supplier_price ?? 0;
            }
        }
        return $result;
    }

    public function getHasBarcodeTemplate2Attribute($id)
    {
        $productCount = WarehouseImportLot::where('parent_id', $this->id)
            ->join('products', 'products.id', '=', 'warehouse_import_lots.product_id')
            ->join('groups as g', 'g.id', '=', 'products.group_id')
            ->where('g.barcode_template_type', 2)
            ->count();
        return $productCount > 0;
    }

    public function getHasBarcodeTemplate1Attribute($id)
    {
        $productCount = WarehouseImportLot::where('parent_id', $this->id)
            ->join('products', 'products.id', '=', 'warehouse_import_lots.product_id')
            ->join('groups as g', 'g.id', '=', 'products.group_id')
            ->where('g.barcode_template_type', '!=', 2)
            ->count();
        return $productCount > 0;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['LOAI_NHAP'] = self::TYPES[$this->type];
        $result['PHIEU_DNNK'] = $this->warehouse_import_request ? $this->warehouse_import_request->code : '';
        $result['NGUOI_DE_NGHI'] = $this->warehouse_import_request ? $this->warehouse_import_request->employee_create->fullname : '';
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['NGUOI_GIAO_HANG'] = $this->shipper;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function previewPrint($lots, $note = null)
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['LOAI_NHAP'] = self::TYPES[$this->type];
        $result['PHIEU_DNNK'] = $this->warehouse_import_request ? $this->warehouse_import_request->code : '';
        $result['NGUOI_DE_NGHI'] = $this->warehouse_import_request ? $this->warehouse_import_request->employee_create->fullname : '';
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['NGUOI_GIAO_HANG'] = $this->shipper;
        $result['GHI_CHU'] = $this->note ?? $note;
        $result['CHI_TIET'] = $this->getProductTmpTable($lots);

        return $result;
    }

    public function getProductTmpTable($lots)
    {
        $data = '';
        if($this->step == self::DANG_NHAP) {
            $products = $this->products;
        } else {
            $products = $this->tmp_products;
        }

        foreach ($products as $index => $product) {
            $productQty = 0;
            $rowspan = count($product->details);

            foreach ($product->details as $index_detail => $detail) {
                $qtyDetailTmp = 0;
                foreach ($lots as $k => $lot) {
                    if ($lot['product_id'] == $detail->product_id && $k == $index) {

                        if(!empty($lot['details'])) {
                            $position_ids = array_column($lot['details'], 'position_id');

                            $diff_position_ids = array_diff($position_ids, $product->details->pluck('position_id')->toArray());
                            $rowspan += count($diff_position_ids);
                            foreach ($lot['details'] as $detailTmp1) {
                                if ($detailTmp1['position_id'] == $detail->position_id) {
                                    $qtyDetailTmp = $detailTmp1['qty'];
                                }
                                $productQty += $detailTmp1['qty'];

                            }

                        }
                    }
                }

                $data = $data . '<tr>';
                if ($index_detail == 0) {
                    $data = $data . '<td rowspan="' . $rowspan . '" style="text-align: center">' . ($index + 1) . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->product_name . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->model_name . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->code . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->product->all_barcodes . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->brand_name . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . $product->unit_name . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . formatCurrency($product->request_qty) . '</td>';
                    $data = $data . '<td rowspan="' . $rowspan . '">' . formatCurrency($productQty) . '</td>';
                }

                $data = $data . '<td style="text-align: center">' . $detail->position->code . '</td>';
                $data = $data . '<td style="text-align: center">' . formatCurrency($qtyDetailTmp) . '</td>';
                $data = $data . '</tr>';
            }

            foreach ($lots as $lot) {
                if ($lot['product_id'] == $product->product_id) {
                    if(!empty($lot['details'])) {
                        $position_ids = array_column($lot['details'], 'position_id');
                        $diff_position_ids = array_diff($position_ids, $product->details->pluck('position_id')->toArray());

                        if(count($diff_position_ids)) {
                            foreach ($diff_position_ids as $position_id_diff) {
                                foreach ($lot['details'] as $detailTmp) {
                                    if($position_id_diff == $detailTmp['position_id']) {
                                        $position = Position::query()->find($detailTmp['position_id']);
                                        $data = $data . '<tr>';
                                        $data = $data . '<td style="text-align: center">' . $position->code . '</td>';
                                        $data = $data . '<td style="text-align: center">' . formatCurrency($detailTmp['qty']) . '</td>';
                                        $data = $data . '</tr>';
                                    }
                                }
                            }
                        }
                    }
                }
            }

        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td rowspan="2" style="text-align: center"><b>Model</b></td>
                    <td rowspan="2" style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td rowspan="2" style="text-align: center"><b>Code đặt hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>Thương hiệu</b></td>
                    <td rowspan="2" style="text-align: center"><b>Đơn vị tính</b></td>
                    <td rowspan="2" style="text-align: center"><b>SL đề nghị</b></td>
                    <td rowspan="2" style="text-align: center"><b>SL thực nhập</b></td>
                    <td colspan="2" style="text-align: center"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Vị trí</b></td>
                    <td style="text-align: center"><b>SL nhập</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';

        return $result;
    }

    public function getProductTableAttribute()
    {
        $data = '';
        if($this->step == self::DANG_NHAP) {
            $products = $this->products;
        } else {
            $products = $this->tmp_products;
        }

        foreach ($products as $index => $product) {
            if (isset($product->details) && $product->details->count()) {
                $rowspan = count($product->details);
            } else {
                $rowspan = 1;
            }

            $detail_shift = $product->details->shift();
            $data = $data . '<tr>';
            $data = $data . '<td rowspan="' . $rowspan . '" style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td rowspan="' . $rowspan . '">' . $product->product_name . '</td>';
            $data = $data . '<td rowspan="' . $rowspan . '">' . $product->model_name . '</td>';
            $data = $data . '<td rowspan="' . $rowspan . '">' . $product->code . '</td>';
            $data = $data . '<td rowspan="' . $rowspan . '">' . $product->product->all_barcodes . '</td>';
            $data = $data . '<td rowspan="' . $rowspan . '">' . $product->brand_name . '</td>';
            $data = $data . '<td rowspan="' . $rowspan . '">' . $product->unit_name . '</td>';
            $data = $data . '<td rowspan="' . $rowspan . '">' . formatCurrency($product->request_qty) . '</td>';
            $data = $data . '<td rowspan="' . $rowspan . '">' . formatCurrency($product->qty) . '</td>';
            if (isset($detail_shift)) {
                $data = $data . '<td style="text-align: center">' . $detail_shift->position->code . '</td>';
                $data = $data . '<td style="text-align: center">' . formatCurrency($detail_shift->qty) . '</td>';
            } else {
                $data = $data . '<td style="text-align: center" colspan="2"></td>';
            }
            $data = $data . '</tr>';
            foreach ($product->details as $index_detail => $detail) {
                $data = $data . '<tr>';
                if (isset($detail)) {
                    $data = $data . '<td style="text-align: center">' . $detail->position->code . '</td>';
                    $data = $data . '<td style="text-align: center">' . formatCurrency($detail->qty) . '</td>';
                } else {
                    $data = $data . '<td style="text-align: center" colspan="2"></td>';
                }
                $data = $data . '</tr>';
            }
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td rowspan="2" style="text-align: center"><b>Model</b></td>
                    <td rowspan="2" style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td rowspan="2" style="text-align: center"><b>Code đặt hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>Thương hiệu</b></td>
                    <td rowspan="2" style="text-align: center"><b>Đơn vị tính</b></td>
                    <td rowspan="2" style="text-align: center"><b>SL đề nghị</b></td>
                    <td rowspan="2" style="text-align: center"><b>SL thực nhập</b></td>
                    <td colspan="2" style="text-align: center"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Vị trí</b></td>
                    <td style="text-align: center"><b>SL nhập</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function updateWarehouse()
    {
        foreach ($this->products as $lot) {
            $stock = Stock::where('warehouse_id', $this->warehouse_id)->where('product_id', $lot->product_id)->first();
            if (!$stock) {
                $stock = new Stock();
                $stock->warehouse_id = $this->warehouse_id;
                $stock->product_id = $lot->product_id;
                $stock->total_qty = 0;
            }

            $stock_log = new StockLog();
            $stock_log->qty_before = $stock->total_qty;
            $stock_log->change = $lot->import_qty;
            $stock_log->qty_after = $stock->total_qty + $lot->import_qty;
            $stock_log->objectable_id = $lot->id;
            $stock_log->objectable_type = get_class($lot);
            if ($this->type == self::NHAP_HANG_ZITEC) {
                $stock_log->contractable_id = $this->firm_contract_id;
                $stock_log->contractable_type = FirmContract::class;
            }
            $stock->total_qty += $lot->import_qty;
            $stock->save();

            $stock_log->stock_id = $stock->id;
            $stock_log->save();

            $stock_of_company = StockOfCompany::query()->where('stock_id', $stock->id)->where('company_id', $stock_log->company_id)
            ->first();
            if (!$stock_of_company) {
                $stock_of_company = new StockOfCompany();
                $stock_of_company->stock_id = $stock->id;
                $stock_of_company->product_id = $stock->product_id;
                $stock_of_company->company_id = $stock_log->company_id;
                $stock_of_company->qty = 0;
            }
            $stock_of_company->qty += $lot->import_qty;
            $stock_of_company->save();

            foreach ($lot->details as $detail) {
                $stock_position = StockPosition::where('stock_id', $stock->id)
                    ->where('product_id', $lot->product_id)
                    ->where('position_id', $detail->position_id)
                    ->first();
                if (!$stock_position) {
                    $stock_position = new StockPosition();
                    $stock_position->stock_id = $stock->id;
                    $stock_position->product_id = $lot->product_id;
                    $stock_position->position_id = $detail->position_id;
                    $stock_position->qty = 0;
                }

                $stock_position_log = new StockPositionLog();
                $stock_position_log->qty_before = $stock_position->qty;
                $stock_position_log->change = $detail->qty * $lot->unit_coefficient;
                $stock_position_log->objectable_id = $detail->id;
                $stock_position_log->objectable_type = get_class($detail);

                $stock_position->qty += $detail->qty * $lot->unit_coefficient;
                $stock_position->save();



                $stock_position_log->qty_after = $stock_position->qty;
                $stock_position_log->stock_position_id = $stock_position->id;
                $stock_position_log->save();

                $stock_position_detail = StockPositionDetail::where('stock_position_id', $stock_position->id)
                    ->where('product_id', $lot->product_id)
                    ->where('position_id', $detail->to_position_id)
                    ->where('import_lot_id', $lot->id)
                    ->first();

                if (!$stock_position_detail) {
                    $stock_position_detail = new StockPositionDetail();
                    $stock_position_detail->stock_position_id = $stock_position->id;
                    $stock_position_detail->product_id = $lot->product_id;
                    $stock_position_detail->position_id = $detail->position_id;
                    $stock_position_detail->import_lot_id = $lot->id;
                    $stock_position_detail->qty = 0;
                }
                $stock_position_detail->save();

                $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $stock_position->id)
                    ->where('company_id', $stock_position_detail->company_id)
                    ->first();
                if (!$stock_position_company) {
                    $stock_position_company = new StockPositionOfCompany();
                    $stock_position_company->stock_position_id = $stock_position->id;
                    $stock_position_company->position_id = $stock_position->position_id;
                    $stock_position_company->product_id = $stock_position->product_id;
                    $stock_position_company->company_id = $stock_position_detail->company_id;
                    $stock_position_company->qty = 0;
                }
                $stock_position_company->qty += $detail->qty * $lot->unit_coefficient;
                $stock_position_company->save();

                // stock_position_detail_logs
                $lastest_position_detail_log = StockPositionDetailLog::where('stock_position_detail_id', $stock_position_detail->id)
                    ->orderBy('id', 'DESC')
                    ->first();

                $stock_position_detail_qty = $lastest_position_detail_log ? $lastest_position_detail_log->qty_after : $stock_position_detail->qty;

                $stock_position_detail_log = new StockPositionDetailLog();
                $stock_position_detail_log->stock_position_detail_id = $stock_position_detail->id;
                $stock_position_detail_log->product_id = $lot->product_id;
                $stock_position_detail_log->position_id = $detail->position_id ;
                $stock_position_detail_log->import_lot_id = $lot->id;
                $stock_position_detail_log->qty_before = $stock_position_detail_qty;
                $stock_position_detail_log->change = $detail->qty * $lot->unit_coefficient;
                $stock_position_detail_log->qty_after = $stock_position_detail_qty + $detail->qty * $lot->unit_coefficient;
                $stock_position_detail_log->objectable_id = $detail->id;
                $stock_position_detail_log->objectable_type = get_class($detail);
                $stock_position_detail_log->type = StockPositionDetailLog::NHAP_THUONG;
                $stock_position_detail_log->timestamps = false;
                $stock_position_detail_log->created_at = Carbon::now();

                $stock_position_detail_log->save();

                $stock_position_detail->qty += $detail->qty * $lot->unit_coefficient;
                $stock_position_detail->save();


            }
        }
    }

    public static function searchByFilter($request)
    {
        $result = WarehouseImport::with([
            'employee_create' => withInfo(true),
            'approver' => withInfo(),
            'warehouse_import_request' => function ($q) {
                $q->select(['id', 'code', 'created_by', 'product_import_request_id'])
                    ->with([
                        'product_import_request' => function ($q1) {
                            $q1->select(['id', 'code', 'created_by', 'product_export_request_id'])
                                ->with([
                                    'employee_create' => withInfo(true),
                                    'product_export_request' => function ($q) {
                                        $q->with([
                                                'employee_create' => withInfo(true),
                                            ]);
                                    },
                                ]);
                        },
                        'employee_create' => withInfo(true),
                    ]);
            },
            'parent_warehouse_import' => function ($q) {
                $q->select(['id', 'code']);
            },
        ]);

        if ($request->type == 'approve') {
            $result = $result->where('status', '!=', 3)->where('company_id', Auth::user()->info->company_id);
        } else if ($request->type == 'for_approve') {
            $result = $result->where('status', '=', 2)->where('company_id', Auth::user()->info->company_id);
        } else if ($request->type == 'reexport') {
            $result = $result->where('status', 4)->where('created_by', Auth::user()->id);
        } else if ($request->type == 'all') {
            $user = Auth::user();
            if ($user->can('Xem phiếu nhập kho theo tổng công ty')) {
                $result = $result->where(function ($qu) {
                    $qu->orWhere(function($q) {
                        $q->where('status', '!=', 3);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } elseif ($user->can('Xem phiếu nhập kho theo công ty')) {
                $result = $result->where(function ($qu) use ($user) {
                    $qu->orWhere(function($q) use ($user) {
                        $q->where('company_id', auth()->user()->info->company_id)
                        ->where('status', '!=', 3);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } elseif ($user->can('Xem phiếu nhập kho theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $employee_ids = [];
                foreach ($department_ids as $department_id) {
                    $employee_ids = array_unique(array_merge($employee_ids, Department::getMembers($department_id)));
                }

                $result = $result->where(function ($qu)  use ($employee_ids) {
                        $qu->orWhere(function($q)  use ($employee_ids) {
                            $q->whereIn('created_by', $employee_ids)
                            ->where('status', '!=', 3);
                        })
                        ->orWhere(function ($q2) {
                            $q2->where('created_by', auth()->user()->id);
                        });
                    });
            } else if ($user->can('Xem tất cả phiếu xuất nhập kho')) {
                $result = $result->where(function ($qu) use ($user) {
                    $qu->orWhere(function($q) use ($user) {
                        $q->whereIn('warehouse_id', $user->stocker_warehouse_ids)
                            ->where('status', '!=', 3);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } else {
                $result = $result->where('created_by', $user->id);
            }
            // $result->where(function ($q) {
            //     $q->where('status', '!=', 3)->orWhere(function ($q1) {
            //         $q1->where('status', 3)->where('created_by', auth()->user()->id);
            //     });
            // });
        } else if($request->type == 'for_other_delivery_trip')  {
            $result = $result->where('status', '!=', 3);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->import_type)) {
            $result = $result->where('type', $request->import_type);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->where('warehouse_id', $request->warehouse_id);
        }

        if (!empty($request->warehouse_import_request)) {
            $request_ids = WarehouseImportRequest::where('code', 'like', '%' . $request->warehouse_import_request . '%')->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_import_request_id', $request_ids);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->product_name)) {
            $warehouse_import_request_ids = WarehouseImportRequestDetail::where('product_name', 'like', '%' . $request->product_name . '%')
                ->orWhere('code', 'like', '%' . $request->product_name . '%')
                ->pluck('parent_id')->toArray();
            $warehouse_import_lot_ids = WarehouseImportLot::where('product_name', 'like', '%' . $request->product_name . '%')
                ->orWhere('code', 'like', '%' . $request->product_name . '%')
                ->pluck('parent_id')->toArray();
            $result = $result->where(function($q) use ($warehouse_import_request_ids, $warehouse_import_lot_ids) {
                $q->whereIn('warehouse_import_request_id', $warehouse_import_request_ids)
                    ->orWhereIn('id', $warehouse_import_lot_ids);
            });
        }

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_id', $request->supplier);
        }

        if (!empty($request->requester)) {
            $product_exports = ProductExport::where('created_by', $request->requester)->pluck('join_export_request_id')->toArray();
            $request_ids = WarehouseImportRequest::where('created_by', $request->requester)->pluck('id')->toArray();

            $result = $result->where(function ($query) use ($product_exports, $request_ids) {
                $query->whereIn('join_export_request_id', $product_exports)
                    ->orWhereIn('warehouse_import_request_id', $request_ids);
            });
        }

        if (!empty($request->product_import_requester)) {
            $product_export_request_ids = ProductExportRequest::where('created_by', $request->product_import_requester)->pluck('id')->toArray();
            $request_ids = ProductImportRequest::where(function($q) use ($request, $product_export_request_ids) {
                $q->where(function($q1) use ($request) {
                        $q1->where('created_by', $request->product_import_requester)->where('type', '!=', ProductImportRequest::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH);
                    })
                    ->orWhere(function ($q1) use ($product_export_request_ids) {
                        $q1->where('type', ProductImportRequest::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH)->whereIn('product_export_request_id', $product_export_request_ids);
                    });
            })->pluck('id')->toArray();
            $warehouse_import_request_ids = WarehouseImportRequest::whereIn('product_import_request_id', $request_ids)->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_import_request_id', $warehouse_import_request_ids);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        return $result;
    }

    public static function searchByDiscrepancyFilter($request)
    {
        $dataIds = ExcShortageWarehouseImport::pluck('warehouse_import_id')->toArray();
        $result = WarehouseImport::with([
            'employee_create' => withInfo(true),
            'approver' => withInfo(),
            'excShortage',
            'warehouse_import_request' => function ($q) {
                $q->select(['id', 'code', 'created_by', 'product_import_request_id'])
                    ->with([
                        'product_import_request' => function ($q1) {
                            $q1->select(['id', 'code', 'created_by'])
                                ->with([
                                    'employee_create' => withInfo(true),
                                ]);
                        },
                        'employee_create' => withInfo(true),
                    ]);
            },
            'parent_warehouse_import' => function ($q) {
                $q->select(['id', 'code']);
            },
        ])
        ->whereHas('products', function($q4) {
            $q4->whereRaw('CAST(request_qty AS SIGNED) != CAST(qty AS SIGNED)');
        })
        ->whereIn('type', ['12', '13', '15', '1', '11', '2'])
        ->whereNotIn('id', $dataIds);
        $user = Auth::user();
        $result = $result->where('status', '=', 1);
        if ($user->can('Xem xử lý thừa thiếu nhập kho theo tổng công ty')) {
        } elseif ($user->can('Xem xử lý thừa thiếu nhập kho theo công ty')) {
            $result = $result->where('company_id', $user->info->company_id);
        } else {
            $result = $result->where('created_by', $user->id);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->import_type)) {
            $result = $result->where('type', $request->import_type);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->where('warehouse_id', $request->warehouse_id);
        }

        if (!empty($request->warehouse_import_request)) {
            $request_ids = WarehouseImportRequest::where('code', 'like', '%' . $request->warehouse_import_request . '%')->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_import_request_id', $request_ids);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->product_name)) {
            $warehouse_import_request_ids = WarehouseImportRequestDetail::where('product_name', 'like', '%' . $request->product_name . '%')
                ->orWhere('code', 'like', '%' . $request->product_name . '%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('warehouse_import_request_id', $warehouse_import_request_ids);
        }

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_id', $request->supplier);
        }

        if (!empty($request->requester)) {
            $product_exports = ProductExport::where('created_by', $request->requester)->pluck('join_export_request_id')->toArray();
            $request_ids = WarehouseImportRequest::where('created_by', $request->requester)->pluck('id')->toArray();

            $result = $result->where(function ($query) use ($product_exports, $request_ids) {
                $query->whereIn('join_export_request_id', $product_exports)
                    ->orWhereIn('warehouse_import_request_id', $request_ids);
            });
        }

        if (!empty($request->product_import_requester)) {
            $request_ids = ProductImportRequest::where('created_by', $request->product_import_requester)->pluck('id')->toArray();
            $warehouse_import_request_ids = WarehouseImportRequest::whereIn('product_import_request_id', $request_ids)->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_import_request_id', $warehouse_import_request_ids);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->ids)) {
            $result = $result->whereNotIn('id', $request->ids);
        }

        return $result;
    }

    public function canApprove()
    {
        if ($this->type == self::NHAP_DIEU_CHUYEN_CUNG_THU_KHO) return false;
        // if ($this->type == self::NHAP_GHEP) return false;
        //if ($this->type == self::NHAP_DIEU_CHUYEN_KHO_NOI_BO && Auth::user()->id != $this->warehouse_import_request->created_by) return false;
        if ($this->status == 2 && Auth::user()->can('Kế toán kho') && $this->company_id ==  Auth::user()->info->company_id) return true;
        return false;
    }

    public function canEdit()
    {
        return $this->status == 3 &&
            ($this->step == self::DANG_XEP || $this->step == self::DANG_NHAP) &&
            (Auth::user()->id == $this->created_by || auth()->user()->hasRole('Super Admin'));
    }

    public function canExc()
    {
        $data = $this->excShortage;
        return $this->status == 1 && (Auth::user()->can('Tạo phiếu báo hàng thừa, thiếu nhập kho') || Auth::user()->can('Thủ kho')) && !$data;
    }

    public function getArrangeFinishedAttribute()
    {
        $lot_ids = TmpWarehouseImportLot::where('parent_id', $this->id)->pluck('id')->toArray();
        $item = TmpWarehouseImportLotDetail::whereIn('parent_id', $lot_ids)
            ->where('employee_id', null)
            ->first();
        if ($item) return false;
        return true;
    }

    public function canView()
    {
        if ($this->step == self::DANG_XEP) return true;
        if ($this->step != self::DANG_NHAP && $this->step != null) return false;
        if ($this->status != 3 && (Auth::user()->can('Xem tất cả phiếu xuất nhập kho') || Auth::user()->can('Xem phiếu nhập kho theo tổng công ty') ||
        Auth::user()->can('Xem phiếu nhập kho theo công ty') || Auth::user()->can('Xem phiếu nhập kho theo phòng ban') )) return true;
        // if (Auth::user()->isWarehouseAccountant($this->warehouse_id) && $this->status != 3) return true;
        if ($this->status != 3 && Auth::user()->can('Kế toán kho') && $this->company_id ==  Auth::user()->info->company_id) return true;
        if (Auth::user()->id == $this->created_by) return true;
    }

    public function canArrange()
    {
        return $this->status == 3 && $this->step == self::DANG_XEP;
    }

    public function canDeny()
    {
        if (in_array($this->type, [
            self::NHAP_DIEU_CHUYEN_CUNG_THU_KHO,
            self::NHAP_DIEU_CHUYEN_KHO_NOI_BO,
            self::NHAP_GHEP,
            self::NHAP_TACH
        ])) return false;
        if ($this->status == 2 && Auth::user()->can('Kế toán kho') && $this->company_id ==  Auth::user()->info->company_id) return true;
    }

    public function canReExport()
    {
        return Auth::user()->id == $this->created_by && $this->status == 4;
    }

    public function canReImport()
    {
        return Auth::user()->id == $this->created_by && $this->status == 5;
    }

    public function canCancel()
    {
        if (in_array($this->type, [
            self::NHAP_DIEU_CHUYEN_CUNG_THU_KHO,
            self::NHAP_DIEU_CHUYEN_KHO_NOI_BO,
            self::NHAP_GHEP,
            self::NHAP_TACH,
        ])) return false;
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function generateCode()
    {
        $this->code = "PNK-" . generateCode(5, $this->id);
        $this->save();
    }

    public function syncTrips($trips)
    {
        ActivityHasDeliveryTrip::where('warehouse_import_id', $this->id)->delete();
        foreach ($trips as $t) {
            $trip = DeliveryTrip::find($t['delivery_trip_id']);
            if ($trip->status != 2) return false;
            $object = new ActivityHasDeliveryTrip();
            $object->warehouse_import_id = $this->id;
            $object->delivery_trip_id = $t['delivery_trip_id'];
            $object->vehicle_id = $trip->vehicle_id;
            $object->vehicle_owner_id = $trip->vehicle->owner;
            $object->vehicle_company_id = $trip->vehicle->company_id;
            $object->save();
        }
        return true;
    }

    public function syncTabs($tabs) {
        WarehouseImportTabProduct::where('warehouse_import_id', $this->id)->delete();
        WarehouseImportTab::where('parent_id', $this->id)->delete();

        foreach ($tabs as $tab) {
            $t = new WarehouseImportTab();
            $t->parent_id = $this->id;
            $t->firm_contract_id = $this->firm_contract_id;
            $t->firm_contract_tab_id = $tab['firm_contract_tab_id'];
            $t->name = $tab['name'] ?? '';
            $t->save();
            $t->syncTabProducts($tab['products']);
        }
    }

    public function getHasUnapprovedTripAttribute()
    {
        foreach ($this->trips as $t) {
            if ($t->trip->status == 2) return true;
        }
        return false;
    }

    public function getOldStepAttribute()
    {
        $lot = WarehouseImportLot::where('parent_id', $this->id)->first();
        if ($lot) return self::DANG_NHAP;
        $tmp_lot = TmpWarehouseImportLot::where('parent_id', $this->id)->first();
        if ($tmp_lot) return self::DANG_XEP;
        return 1;
    }

    public function printArrange($index, $item_ids)
    {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGAY_TAO'] = date('d/m/Y');
        $result['KHO'] = $this->warehouse->name;
        $result['THU_KHO'] = $this->employee_create->fullname;
        $lot_ids = TmpWarehouseImportLot::where('parent_id', $this->id)->pluck('id')->toArray();
        $items = TmpWarehouseImportLotDetail::whereIn('id', $item_ids)
            ->whereIn('parent_id', $lot_ids)
            ->get();
        $result['NGUOI_DI_XEP'] = $items[0]->employee->fullname;
        $result['PHIEU_DE_NGHI'] = $this->warehouse_import_request->code;
        $result['CHI_TIET'] = $this->arrangeTable($items);
        $result['NGUOI_YEU_CAU'] = $this->warehouse_import_request->product_import_request ? $this->warehouse_import_request->product_import_request->employee_create->fullname : '';
        $result['GHI_CHU'] = $this->note;
        return $result;
    }

    public function arrangeTable($items)
    {
        $data = '';
        foreach ($items as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>
                <b>Tên: </b>' . $product->parent->product_name . '<br>
                <b>Mã: </b>' . $product->parent->code . '<br>
                <b>Code đặt hàng: </b>' . $product->parent->product->all_barcodes .
                    (
                    $product->parent->product->standard_accessories ?
                        '<br><b>Phụ kiện tiêu chuẩn: </b><div>' . $product->parent->product->standard_accessories . '</div><br>'
                        : ''
                    ) .
                '</td>';
            $data = $data . '<td>' . $product->parent->unit_name . '</td>';
            $data = $data . '<td style="text-align: center">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td>' . $product->position_code . '</td>';
            $data = $data . '<td></td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Vị trí dự kiến</b></td>
                    <td style="text-align: center"><b>Thay đổi</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function getIsOrderImportAttribute()
    {
        return $this->type == self::MUA_HANG_NUOC_NGOAI || $this->type == self::MUA_HANG_TRONG_NUOC;
    }

    public function getPriceSettedAttribute()
    {
        return $this->is_order_import || $this->type == self::MUON_TRA_LAI || $this->type == self::BAN_TRA_LAI || $this->type = self::NHAP_DIEU_CHUYEN_KHO_NOI_BO;
    }

    public function approve()
    {
        $this->status = 7;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->activity_message);

        $warehouse_import_request = $this->warehouse_import_request;
        if ($warehouse_import_request) {
            $warehouse_import_request->status = 7;
            $warehouse_import_request->save();

            $notification = new Notification();
            $notification->url = route("warehouseImportRequest.show", $warehouse_import_request->id, false);
            $notification->content = 'Đề nghị nhập kho: <b>' . $warehouse_import_request->code . '</b> đã được nhập kho';
            $notification->status = 0;
            $notification->receiver_id = $warehouse_import_request->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $warehouse_import_request->created_by, messageFromNotification($notification));

            $product_import_request = $warehouse_import_request->product_import_request;
            if ($product_import_request) {
                $product_import_request->status = 9;
                $product_import_request->save();

                $notification = new Notification();
                $notification->url = route("productImportRequest.show", $product_import_request->id, false);
                $notification->content = 'Yêu cầu nhập hàng: <b>' . $product_import_request->code . '</b> đã được nhập kho';
                $notification->status = 0;
                $notification->receiver_id = $product_import_request->created_by;
                $notification->created_by = Auth::user()->id;

                $product_export_request = $product_import_request->product_export_request;
                if ($this->type == self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                    foreach ($product_export_request->product_transfer_requests as $r) {
                        $r->status = 10;
                        $r->save();
                    }
                }

                $notification->save();

                Redis::publish("user_notification_" . $product_import_request->created_by, messageFromNotification($notification));
            }
        }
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
            'type_name' => 'Nhập kho',
            'data_type' => 'import',
            'remove' => $this->status == 4
        ]);
    }

    public function send()
    {
        $this->received_time = Carbon::now();
        $this->save();

        Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->activity_message);

        if ($this->warehouse_import_request) {
            $this->warehouse_import_request->status = 6;
            $this->warehouse_import_request->change_stock_time = Carbon::now();
            $this->warehouse_import_request->save();
            Redis::publish("thu_kho_only_" . $this->warehouse_import_request->warehouse_id, $this->warehouse_import_request->activity_message);

            $product_import_request = $this->warehouse_import_request->product_import_request;
            if ($product_import_request) {
                $product_import_request->status = 8;
                $product_import_request->save();

                Redis::publish("ke_toan_only_" . $this->warehouse_id, $product_import_request->activity_message);
            }

        }

        $notifications = [];
        foreach (Warehouse::getAccountantIds($this->warehouse_id) as $user) {
            $notification = [
                'url' => route("warehouseImport.show", $this->id, false),
                'content' => Auth::user()->fullname . " vừa tạo phiếu nhập kho: <b>" . $this->code . "</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            array_push($notifications, $notification);
        }
        Notification::insert($notifications);

        $message = [
            'url' => route("warehouseImport.show", $this->id, false),
            'content' => Auth::user()->fullname . " vừa tạo phiếu nhập kho: <b>" . $this->code . "</b>",
            'sender_name' => Auth::user()->fullname,
            'sender_avatar' => Auth::user()->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("ke_toan_kho" . $this->warehouse_id, json_encode($message));
        Redis::publish("ke_toan_only_" . $this->warehouse_id, $this->activity_message);
    }

    public function cancel()
    {
        $this->status = 8;
        $this->save();

        $req = $this->warehouse_import_request;

        $notification = new Notification();
        $notification->url = route("warehouseImportRequest.show", $req->id, false);
        $notification->content = Auth::user()->fullname . ' vừa hủy đề nghị nhập kho: <b>' . $req->code . '</b>';
        $notification->status = 0;
        $notification->receiver_id = $req->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $req->created_by, messageFromNotification($notification));

        $req->cancel();
    }

    public static function discrepancyPrintList($objects, $type = 'print')
    {
        $rows = '';
        foreach ($objects as $index => $item) {
            $requester = '';
            $product_import_requester = '';
            $item_code = '<div>';
            if ($item->step == self::DANG_NHAP || !$item->step) $item_code .= $item->code;
            if ($item->step == self::DANG_XEP) $item_code .= $item->code;
            $item_code .= '</div>';
            if ($item->parent_warehouse_import) {
                if ($type == 'export') {
                    $item_code = $item_code .'<br><small><i>Nhập lại cho phiếu '.$item->parent_warehouse_import->code .'</i></small>';
                } else {
                    $item_code = $item_code .'<small><i>Nhập lại cho phiếu '.$item->parent_warehouse_import->code .'</i></small>';
                }

            }
            if ($item->type == self::NHAP_GHEP) {
                $product_export = ProductExport::query()->with(['employee_create.info'])->where('join_export_request_id', $item->join_export_request_id)->first();
                if ($product_export) $requester .= $product_export->employee_create->info->department->code.'-'.$product_export->employee_create->fullname;
            }
            if ($item->warehouse_import_request) $requester .= $item->warehouse_import_request->employee_create->info->department->code.' - '.$item->warehouse_import_request->employee_create->fullname;
            if ($item->warehouse_import_request_id && $item->warehouse_import_request->product_import_request) {
                $product_import_requester .= $item->warehouse_import_request->product_import_request->employee_create->info->department->code.' - '.$item->warehouse_import_request->product_import_request->employee_create->fullname;
            }
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item_code)  . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . self::TYPES[$item->type] . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->supplier ? str_replace('&', ' &amp; ', $item->supplier->fullname) : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->warehouse_import_request_id ? $item->warehouse_import_request->code : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $requester) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $product_import_requester) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->employee_create->fullname) . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Mã phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Loại</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 280px"><b>Nhà cung cấp</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Phiếu ĐNNK</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người đề nghị</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người lập</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public function getDataForBillPaymentRequest($request)
    {
        $status = true;
        $message = '';
        $result = 0;
        $supplier_id = $request->supplier_id;
        $account = Account::query()->where('identify_number', 3311)->first();

        $account_details = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', WarehouseImport::class)
            ->where('supplier_id', $supplier_id)->where('account_id', $account->id)->get();

        foreach($account_details as $account_detail) {
            if ($account_detail->type == AccountDetail::TYPE_HAS) {
                $result += $account_detail->money_value_exchange;

            }
            if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                $result -= $account_detail->money_value_exchange;
            }
        }

        // if ($result <= 0) {
        //     $status = false;
        //     $message = 'Hợp đồng không có nợ cần trả!';
        // }

        return [$status, $message, $result];
    }
}
