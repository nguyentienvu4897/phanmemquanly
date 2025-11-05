<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Helpers\CmcS3Helper;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Common\Config;
use App\Model\Common\Notification;
use App\Model\Order\ProductArrivedNotify2;
use App\Model\Order\BuyContractCost;
use App\Model\Order\BuyContract2;
use App\Model\Order\CustomsDeclaration;
use Illuminate\Support\Facades\Redis;
use App\Model\Accounting\Cost;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Currency;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\Invoice2;
use App\Model\Order\InvoiceProductDetail2;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\OrderStockProgress;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Sale\Supplier;
use \Carbon\Carbon;
use \stdClass;
use DB;
use Illuminate\Http\UploadedFile;

class OrderImportRequest extends BaseModel
{
    public function product_arrived_notify()
    {
        return $this->belongsTo('App\Model\Order\ProductArrivedNotify2', 'product_arrived_notify2_id', 'id');
    }

    public function invoice2() {
        return $this->belongsTo(Invoice2::class, 'invoice2_id', 'id');
    }

    public function buy_contract2() {
        return $this->belongsTo(BuyContract2::class, 'buy_contract2_id', 'id');
    }

    public function products() {
        return $this->hasMany('App\Model\Warehouse\OrderImportRequestProduct', 'parent_id', 'id');
    }

    public function customs_declarations() {
        return $this->hasMany('App\Model\Order\CustomsDeclaration', 'order_import_request_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany('App\Model\Warehouse\ImportCost', 'order_import_request_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function currency() {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function details() {
        return $this->hasMany(OrderImportRequestProductDetail::class, 'order_import_request_id', 'id');
    }

    public function accounting()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable')->where('money_value_exchange', '<>', 0)->orderBy('group')->orderBy('type')->orderBy('id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('orderImportRequest.show', $this->id) . '" target="_blank">' . $this->code . '</a>';
    }



    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'product_arrived_notify' => function($q) {
                    $q->select(['id', 'code']);
                },
                'buy_contract2',
                'currency',
                'employee_create' => withInfo(),
                'products' => function ($q) {
                    $q->with([
                        'product', 'details',
                        'purchase_invoice'
                    ]);

                },
                'customs_declarations',
                'costs'
            ])
            ->first();
        $invoice2 = Invoice2::getDataForShow($result->invoice2_id);
        $result->invoice2 = $invoice2;
        $result->is_import_direct = (bool) $result->is_import_direct;

        return $result;
    }

    public static function getDataForShow($id)
    {
        $result = self::where('id', $id)
            ->with([
                'buy_contract2.fast_deliveries' => function ($q) {
                    $q->with(['customers.products']);
                },
                'currency',
                'product_arrived_notify' => function($q) {
                    $q->select(['id', 'code']);
                },
                'employee_create' => withInfo(),
                'products' => function ($q) {
                    $q->with([
                        'invoice_product' => function ($q) {
                            $q->with([
                                'details' => function ($q1) {
                                    $q1->with([
                                        'contract_detail',
                                        'order_request' => function($q4) {
                                            $q4->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                            ]);
                                        },
                                        'customer'
                                    ]);
                                }
                            ]);
                        },
                        'invoice_product_guarantee.firm_warranty_confirm_item.firm_warranty_confirm_product' => function ($q) {
                            $q->with(['customer', 'firm_warranty_confirm.firm_warranty_request.employee_create' => withInfo(true)]);
                        },
                        'purchase_invoice',
                        'product',
                        'details' => function ($q1) {
                            $q1->with([
                                'contract_detail' => function ($q3) {
                                    $q3->with([
                                        'order_request' => function($q4) {
                                            $q4->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                            ]);
                                        },
                                    ]);
                                },
                                'customer'
                            ]);
                        }
                    ]);
                },
                'customs_declarations',
                'costs',
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.product',
                'accounting.obj_department',
                'accounting.obj_part',
                'accounting.work',
                'accounting.cost_debt',
                'accounting.supplier',
                'accounting.currency'
            ])
            ->first();
        $invoice2 = Invoice2::getDataForShow($result->invoice2_id);
        $result->invoice2 = $invoice2;
        $result->is_import_direct = (bool) $result->is_import_direct;
        return $result;
    }

    public static function getDataForImport($id)
    {
        $object = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->with([
                        'details' => function ($q1) {
                            $q1->with([
                                'contract_detail' => function ($q2) {
                                    $q2->with([
                                        'order_request' => function ($q3) {
                                            $q3->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                        'order_summary' => function ($q3) {
                                            $q3->select(['id', 'code']);
                                        },
                                    ]);
                                },
                                'contract' => function ($q2) {
                                    $q2->select(['id', 'code']);
                                },
                                'product' => function ($q2) {
                                    $q2->select(['id', 'import_tax']);
                                },
                            ]);
                        }
                    ]);
                },
            ])
            ->first();

        $contract_costs = [];
        foreach ($object->contract_ids as $contract_id) {
            $contract = BuyContract2::where('id', $contract_id)->select(['id', 'code'])
                ->with([
                    'costs' => function ($q) {
                        $q->select(['*', 'value as total_value', DB::raw('value - allocated_value as value'), 'id as buy_contract_cost_id']);
                    }
                ])
                ->first();
            $cost = [
                'buy_contract2_id' => $contract_id,
                'contract' => $contract,
                'costs' => $contract->costs
            ];
            array_push($contract_costs, $cost);
        }

        $result = $object->toArray();
        $result['contract_costs'] = $contract_costs;
        return $result;
    }

    public function syncDetails($products)
    {
        $result = new stdClass();
        $result->result = true;
        OrderImportRequestProductDetail::where('order_import_request_id', $this->id)->delete();
        OrderImportRequestProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $root_product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $product = new OrderImportRequestProduct();
            $product->val_customs_declaration = $p['val_customs_declaration'];
            $product->custom_declaration_product_id = $p['custom_declaration_product_id'] ?? null;
            $product->parent_id = $this->id;
            $product->product_id = $p['product_id'];
            $product->product_name = $root_product->name;
            $product->model_id = $root_product->model_id;
            $product->model_name = $root_product->model->name;
            $product->unit_id = $unit->id;
            $product->unit_name = $unit->name;
            $product->brand_id = $root_product->brand_id;
            $product->brand_name = $root_product->brand->name;
            $product->code = $root_product->code;
            $product->unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
            $custom_declaration_product = CustomDeclarationProduct::query()->find($p['custom_declaration_product_id']);
            $product->qty = $custom_declaration_product['qty'] ?? $p['qty'] ?? 0;
            $product->price = $custom_declaration_product['price'] ?? 0;
            $product->amount = $custom_declaration_product['amount'] ?? 0;
            $product->amount_exchange = $custom_declaration_product['amount_exchange'] ?? 0;
            $product->exchanged_price = $custom_declaration_product['exchanged_price'] ?? 0;
            $product->cost_supplier = $custom_declaration_product['cost_supplier'] ?? 0;
            $product->cost_foreign = $custom_declaration_product['cost_foreign'] ?? 0;
            $product->amount_for_tax_tmp = $custom_declaration_product['amount_for_tax_tmp'] ?? 0;
            $product->amount_for_tax = $custom_declaration_product['amount_for_tax'] ?? 0;
            $product->amount_import_tax = $custom_declaration_product['amount_import_tax'] ?? 0;
            $product->import_tax = $custom_declaration_product['import_tax'] ?? 0;
            $product->environment_tax_coefficient = $custom_declaration_product['environment_tax_coefficient'] ?? 0;
            $product->need_environment_tax = $custom_declaration_product['need_environment_tax'] ?? 0;
            $product->amount_environment_tax = $custom_declaration_product['amount_environment_tax'] ?? 0;
            $product->anti_dumping_duty = $custom_declaration_product['anti_dumping_duty'] ?? 0;
            $product->amount_anti_dumping_duty = $custom_declaration_product['amount_anti_dumping_duty'] ?? 0;
            $product->amount_after_vat = $custom_declaration_product['amount_after_vat'] ?? 0;

            $product->invoice_promotion2_id = $custom_declaration_product['invoice_promotion2_id'] ?? $p['invoice_promotion2_id'] ?? null;
            $product->invoice_product_guarantee_id = $custom_declaration_product['invoice_product_guarantee_id'] ?? $p['invoice_product_guarantee_id'] ?? null;
            $product->invoice_product_discrepancy_id = $custom_declaration_product['invoice_product_discrepancy_id'] ?? $p['invoice_product_discrepancy_id'] ?? null;
            $product->invoice_product2_id = $custom_declaration_product['invoice_product2_id'] ?? null;
            $product->contract_product2_id = $custom_declaration_product['contract_product2_id'] ?? null;
            $product->pi_number = $custom_declaration_product['pi_number'] ?? null;
            $product->pi_date = $custom_declaration_product['pi_date'] ?? null;

            $product->vat_percent = $custom_declaration_product['vat_percent'] ?? 0;
            $product->vat_cost = $custom_declaration_product['vat_cost'] ?? 0;
            $product->foreign_cost_not_tax = $p['foreign_cost_not_tax'] ?? 0;
            $product->inland_cost = $p['inland_cost'] ?? 0;
            $product->save();
            foreach ($p['details'] as $d) {
                $detail = new OrderImportRequestProductDetail();
                $detail->parent_id = $product->id;
                $detail->order_import_request_id = $this->id;
                $detail->custom_declaration_product_detail_id = $d['custom_declaration_product_detail_id'] ?? null;
                $custom_declaration_product_detail = CustomDeclarationProductDetail::query()->find($d['custom_declaration_product_detail_id']);
                $detail->invoice_detail2_id = $custom_declaration_product_detail['invoice_detail2_id'] ?? null;
                $invoice_detail2 = InvoiceProductDetail2::query()->find($detail->invoice_detail2_id);
                $detail->order_request_detail2_id = $invoice_detail2->contract_detail->order_request_detail2_id ?? null;
                $detail->order_request2_id = $custom_declaration_product_detail['order_request2_id'] ?? null;
                $detail->contract_detail2_id = $custom_declaration_product_detail['contract_detail2_id'] ?? null;
                $detail->buy_contract2_id = $custom_declaration_product_detail['buy_contract2_id'] ?? null;
                $detail->customer_id = $custom_declaration_product_detail['customer_id'] ?? null;
                $detail->customer_name = $custom_declaration_product_detail['customer_name'] ?? null;
                $detail->qty = $custom_declaration_product_detail['qty'] ?? 0;

                $detail->request_note = $custom_declaration_product_detail['request_note'] ?? null;
                $detail->date_needed = $custom_declaration_product_detail['date_needed'] ?? null;
                $detail->warehouse_id = $this->warehouse_id;
                $detail->product_id = $product->product_id;
                $detail->unit_id = $product->unit_id;
                $detail->unit_coefficient = $product->unit_coefficient;

                $detail->save();
            }
        }
        return $result;
    }

    public function syncForeignCosts($foreign_costs)
    {
        $result = new stdClass();
        $result->success = true;
        if ($foreign_costs) {
            $exists = array_filter(array_map("getId", $foreign_costs));
            ImportCost::where('order_import_request_id', '=', $this->id)
                ->where('type', ImportCost::QUOC_TE)
                ->whereNotIn('id', $exists)->where('calculate_tax', 1)
                ->delete();
            foreach ($foreign_costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = ImportCost::where('order_import_request_id', $this->id)
                        ->where('type', ImportCost::QUOC_TE)->where('calculate_tax', 1)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new ImportCost();
                    $cost->order_import_request_id = $this->id;
                    $cost->type = ImportCost::QUOC_TE;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::QUOC_TE)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value = $c['value'];
                $cost->currency_id = $c['currency_id'];
                $currency = Currency::query()->find($c['currency_id']);
                $cost->currency = $currency->name;
                $cost->exchange_rate = $c['exchange_rate'];
                $cost->supplier_id = $c['supplier_id'];
                $cost->calculate_tax = $c['calculate_tax'] == 'true';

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
        } else ImportCost::where('order_import_request_id', '=', $this->id)->where('type', ImportCost::QUOC_TE)->where('calculate_tax', 1)->delete();
    }

    public function syncForeignCostsNotTax($foreign_costs)
    {
        $result = new stdClass();
        $result->success = true;
        if ($foreign_costs) {
            $exists = array_filter(array_map("getId", $foreign_costs));
            ImportCost::where('order_import_request_id', '=', $this->id)
                ->where('type', ImportCost::QUOC_TE)->where('calculate_tax', 0)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($foreign_costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = ImportCost::where('order_import_request_id', $this->id)
                        ->where('type', ImportCost::QUOC_TE)->where('calculate_tax', 0)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new ImportCost();
                    $cost->order_import_request_id = $this->id;
                    $cost->type = ImportCost::QUOC_TE;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::QUOC_TE)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value_before_vat = $c['value_before_vat'];
                $cost->vat_percent = $c['vat_percent'];
                $cost->vat_cost = $c['vat_cost'];
                $cost->vat_cost = $c['vat_cost'];
                $cost->value = $c['value'];
                $cost->currency_id = $c['currency_id'];
                $currency = Currency::query()->find($c['currency_id']);
                $cost->currency = $currency->name;
                $cost->exchange_rate = $c['exchange_rate'];
                $cost->supplier_id = $c['supplier_id'];
                $cost->calculate_tax = $c['calculate_tax'] == 'true';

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
        } else ImportCost::where('order_import_request_id', '=', $this->id)->where('type', ImportCost::QUOC_TE)->where('calculate_tax', 0)->delete();
    }

    public function syncInlandCosts($inland_costs)
    {
        if ($inland_costs) {
            $exists = array_filter(array_map("getId", $inland_costs));
            ImportCost::where('order_import_request_id', '=', $this->id)
                ->where('type', ImportCost::NOI_DIA)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($inland_costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = ImportCost::where('order_import_request_id', $this->id)
                        ->where('type', ImportCost::NOI_DIA)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new ImportCost();
                    $cost->order_import_request_id = $this->id;
                    $cost->type = ImportCost::NOI_DIA;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NOI_DIA)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value_before_vat = $c['value_before_vat'];
                $cost->vat_percent = $c['vat_percent'];
                $cost->vat_cost = $cost->value_before_vat * $cost->vat_percent / 100;
                $cost->value = $cost->value_before_vat + $cost->vat_cost;
                $cost->note = isset($c['note']) ? $c['note'] : '';
                $cost->currency_id = 1;
                $cost->currency = 'VNĐ';
                $cost->exchange_rate = 1;
                $cost->supplier_id = $c['supplier_id'];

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
        } else ImportCost::where('order_import_request_id', '=', $this->id)->where('type', ImportCost::NOI_DIA)->delete();
    }

    public function syncContractCosts($contract_costs)
    {
        $result = new stdClass();
        $result->result = true;
        $ids = OrderImportContract::where('order_import_request_id', $this->id)->pluck('id')->toArray();
        OrderImportContractCost::whereIn('parent_id', $ids)->delete();
        OrderImportContract::where('order_import_request_id', $this->id)->delete();
        foreach ($contract_costs as $cc) {
            $contract_cost = new OrderImportContract();
            $contract_cost->order_import_request_id = $this->id;
            $contract_cost->buy_contract2_id = $cc['buy_contract2_id'];
            $contract_cost->save();
            if (isset($cc['costs'])) {
                foreach ($cc['costs'] as $c) {
                    $buy_contract_cost = BuyContractCost::find($c['buy_contract_cost_id']);
                    $cost = new OrderImportContractCost();
                    $cost->parent_id = $contract_cost->id;
                    $cost->buy_contract_cost_id = $c['buy_contract_cost_id'];
                    $cost->cost_id = $buy_contract_cost->cost_id;
                    $cost->name = $buy_contract_cost->name;
                    $cost->value = $c['value'];
                    $cost->attachment = $buy_contract_cost->attachment;
                    $cost->save();
                }
            }
        }
        return $result;
    }

    public function syncDeclarations($declarations)
    {
        CustomsDeclaration::where('order_import_request_id', $this->id)->delete();
        if ($declarations) {
            foreach ($declarations as $d) {
                $declaration = new CustomsDeclaration();
                $declaration->order_import_request_id = $this->id;
                $declaration->declaration_number = $d['declaration_number'];
                $declaration->save();
            }
        }
    }

    public function getContractIdsAttribute()
    {
        $ids = OrderImportRequestProductDetail::where('order_import_request_id', $this->id)->pluck('buy_contract2_id')->toArray();
        return array_unique($ids);
    }

    public function getWarehouseIdsAttribute()
    {
        $ids = OrderImportRequestProductDetail::where('order_import_request_id', $this->id)->pluck('warehouse_id')->toArray();
        return array_unique($ids);
    }

    public static function searchByFilter($request)
    {
        $result = self::with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
            'product_arrived_notify',
            'invoice2',
            'buy_contract2',
        ]);

        if ($request->type == 'all') {
            if (auth()->user()->can('Xem tổng hợp chi phí nhập khẩu theo tổng công ty')) {
                $result = $result->where(function ($qu) {
                    $qu->orWhere(function($q) {
                        $q->where('status', '!=', 3);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } elseif (auth()->user()->can('Xem tổng hợp chi phí nhập khẩu theo công ty')) {
                $result = $result->where(function ($qu) {
                    $qu->orWhere(function($q) {
                        $q->whereHas('employee_create.info', function ($q) {
                            $q->where('company_id', auth()->user()->info->company_id);
                        })
                        ->where('status', '!=', 3);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } elseif (auth()->user()->can('Xem tổng hợp chi phí nhập khẩu theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')->toArray();

                $result = $result->where(function ($qu) use ($department_ids) {
                    $qu->orWhere(function($q) use ($department_ids) {
                        $q->whereHas('employee_create.info', function ($q) use ($department_ids) {
                            $q->whereIn('department_id', $department_ids);
                        })
                        ->where('status', '!=', 3);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            // $result->where(function ($q) {
            //     $q->where('status', '!=', 3)->orWhere(function ($q1) {
            //         $q1->where('status', 3)->where('created_by', auth()->user()->id);
            //     });
            // });
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->notify)) {
            $ids = ProductArrivedNotify2::where('code', 'like', '%' . $request->notify . '%')->pluck('id')->toArray();
            $result = $result->whereIn('product_arrived_notify2_id', $ids);
        }

        if (!empty($request->declaration_number)) {
            $ids = CustomsDeclaration::where('declaration_number', 'like', '%' . $request->declaration_number . '%')->pluck('order_import_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->contract)) {
            $contract_ids = BuyContract2::where('code', 'like', '%'.$request->contract.'%')->pluck('id')->toArray();
            $result = $result->whereIn('buy_contract2_id', $contract_ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->productName)) {
            $ids = OrderImportRequestProduct::where('product_name', 'like', '%' . $request->productName . '%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = OrderImportRequestProduct::where('code', 'like', '%' . $request->productCode . '%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getRequestersAttribute()
    {
        $result = [];
        foreach ($this->products as $p) {
            foreach ($p->details as $d) {
                if ($d->contract_detail->type == 1) array_push($result, $d->contract_detail->summary_detail->detail->request->created_by);
            }
        }
        return array_unique($result);
    }

    public function generateCode()
    {
        $this->code = "THCPNK-" . generateCode(5, $this->id);
        $this->save();
    }

    public function canView()
    {
        if (Auth::user()->can('Kế toán kho') || Auth::user()->can('Kế toán mua hàng')
            || Auth::user()->can('Xem tổng hợp chi phí nhập khẩu theo tổng công ty')
            || Auth::user()->can('Xem tổng hợp chi phí nhập khẩu theo công ty')
            || Auth::user()->can('Xem tổng hợp chi phí nhập khẩu theo phòng ban')) return true;

        $products = $this->products;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        return false;
    }

    public function canApprove()
    {
        return $this->status == 2 && Auth::user()->can('Kế toán mua hàng');
    }

    public function send()
    {
        $this->received_time = Carbon::now();
        $this->save();

        foreach (Employee::withPermission('Kế toán mua hàng') as $user) {
            $notification = new Notification();
            $notification->url = route("orderImportRequest.show", $this->id, false);
            $notification->content = Auth::user()->fullname . ' vừa gửi tổng hợp chi phí nhập khẩu: <b>' . $this->code . '</b>';
            $notification->status = 0;
            $notification->receiver_id = $user;
            $notification->created_by = Auth::user()->id;
            $notification->save();

            Redis::publish("user_notification_" . $user, messageFromNotification($notification));
        }
    }

    public function approve() {
        $import_request = new ProductImportRequest();
        $import_request->code = randomString(20);
        $import_request->order_import_request_id = $this->id;
        $import_request->type = ProductImportRequest::MUA_HANG_NUOC_NGOAI_MOI;
        $import_request->supplier_id = $this->invoice2->supplier_id;
        $import_request->currency = $this->currency->name;
        $import_request->exchange_rate = $this->exchange_rate;
        $import_request->warehouse_id = $this->warehouse_id;
        $import_request->status = 2;
        $import_request->department = $this->employee_create->info->department->name;
        $import_request->employee_phone = $this->employee_create->info->telephone;
        $import_request->employee_email = $this->employee_create->info->email;
        $import_request->created_by = $this->created_by;
        $import_request->note = $this->note;
        $import_request->is_import_direct = $this->is_import_direct;
        $import_request->save();
        $import_request->generateCode();

        foreach ($this->products as $p) {
            if ($p->qty == 0) continue;
            $detail = new ProductImportRequestDetail();
            $detail->product_id = $p->product_id;
            $detail->product_name = $p->product_name;
            $detail->model_id = $p->model_id;
            $detail->model_name = $p->model_name;
            $detail->unit_id = $p->unit_id;
            $unit = Unit::query()->find($p->unit_id);
            $detail->unit_name = $unit->name;
            $detail->brand_id = $p->brand_id;
            $detail->brand_name = $p->brand_name;
            $detail->code = $p->code;
            $detail->detail_type = 1;
            $detail->qty = $p->qty;
            $detail->parent_id = $import_request->id;
            $detail->unit_coefficient = $p->unit_coefficient;
            $detail->supplier_price = $p->price;
            $detail->order_import_product_id = $p->id;

            $detail->vat_percent = $p->vat_percent;
            $detail->vat_cost = $p->vat_cost;

            $detail->import_tax_percent = $p->import_tax;
            $detail->import_tax = $p->amount_import_tax;
            $detail->environment_tax = $p->amount_environment_tax;
            $detail->environment_tax_coefficient = $p->environment_tax_coefficient;
            $detail->val_customs_declaration = $p->val_customs_declaration ?? 2;
            $detail->save();
        }


        foreach($this->costs as $cost) {
            $c = new ImportCost();
            $c->product_import_request_id = $import_request->id;
            $c->type = $cost->type;
            $c->name = $cost->name;
            $c->attachment = $cost->attachment;
            $c->currency_id = $cost->currency_id;
            $c->currency = $cost->currency;
            $c->cost_id = $cost->cost_id;
            $c->exchange_rate = $cost->exchange_rate;
            $c->value_before_vat = $cost->value_before_vat;
            $c->vat_percent = $cost->vat_percent;
            $c->vat_cost = $cost->vat_cost;
            $c->note = $cost->note;
            $c->calculate_tax = $cost->calculate_tax;
            $c->supplier_id = $cost->supplier_id;
            $c->value = $cost->value;
            $c->save();
        }

        // cập nhật ngày thực tế về kho cho phiếu yêu cầu
        foreach ($this->details as $detail) {
            $invoice_detail2 = InvoiceProductDetail2::query()->find($detail->invoice_detail2_id);
            $order_request_detail2_id = $invoice_detail2->contract_detail->order_request_detail2_id ?? 0;
            $order_request_detail2 = OrderRequestProductDetail2::find($order_request_detail2_id);

            if ($order_request_detail2) {
                $order_stock_invoice = OrderStockProgress::query()->where('orderable_id', $order_request_detail2->id)->where('orderable_type', OrderRequestProductDetail2::class)
                ->where('objectable_id', $invoice_detail2->invoice2_id)->where('objectable_type', Invoice2::class)->first();
                if ($order_stock_invoice) {
                    $order_stock_invoice->qty -= $detail->qty;
                    $order_stock_invoice->save();
                }
                $order_stock_import = OrderStockProgress::query()->where('orderable_id', $order_request_detail2->id)->where('orderable_type', OrderRequestProductDetail2::class)
                ->where('objectable_id', $import_request->id)->where('objectable_type', ProductImportRequest::class)->first();
                if ($order_stock_import) {
                    $order_stock_import->qty += $detail->qty;
                    $order_stock_import->save();
                } else {
                    OrderStockProgress::create([
                        'orderable_id' => $order_request_detail2->id,
                        'orderable_type' => OrderRequestProductDetail2::class,
                        'product_id' => $order_request_detail2->parent->product_id,
                        'qty' => $detail->qty,
                        'objectable_id' => $import_request->id,
                        'objectable_type' => ProductImportRequest::class,
                        'expected_time' => $order_stock_invoice->expected_time ?? ''
                    ]);
                }

                $root_order_request_detail = $order_request_detail2->root_detail;
                $root_order_request_detail->expected_time_real = Carbon::now();
                $root_order_request_detail->status = RootOrderRequestProductDetail::DANG_NHAP_KHO;
                $root_order_request_detail->save();
            }

            // lưu tồn kho đang về về phiếu yêu cầu đặt hàng gốc
            if ($invoice_detail2 && $invoice_detail2->type == 2) {
                $order_request_product = OrderRequestProduct2::query()->where('parent_id', $invoice_detail2->order_request2_id)
                ->where('product_id', $invoice_detail2->product_id)->first();
                if ($order_request_product) {
                    $order_stock_invoice = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                    ->where('objectable_id', $invoice_detail2->invoice2_id)->where('objectable_type', Invoice2::class)->first();
                    if ($order_stock_invoice) {
                        $order_stock_invoice->qty -= $detail->qty;
                        $order_stock_invoice->save();
                    }
                    $order_stock_import = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                    ->where('objectable_id', $import_request->id)->where('objectable_type', ProductImportRequest::class)->first();
                    if ($order_stock_import) {
                        $order_stock_import->qty += $detail->qty;
                        $order_stock_import->save();
                    } else {
                        OrderStockProgress::create([
                            'orderable_id' => $order_request_product->id,
                            'orderable_type' => OrderRequestProduct2::class,
                            'product_id' => $order_request_product->product_id,
                            'qty' => $detail->qty,
                            'objectable_id' => $import_request->id,
                            'objectable_type' => ProductImportRequest::class,
                            'expected_time' => $order_stock_invoice->expected_time ?? ''
                        ]);
                    }


                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->stock_incoming_product_arrived_notify -= $detail->qty;
                        $root_order_request_product->stock_incoming_warehouse += $detail->qty;
                        $root_order_request_product->save();
                    }
                } else {
                    $order_summary_product2 = OrderSummaryProduct2::query()->where('id', $invoice_detail2->parent->buy_contract_product2->purchase_invoice_product->order_summary_product2_id)->first();
                    $order_stock_invoice = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                    ->where('objectable_id', $invoice_detail2->invoice2_id)->where('objectable_type', Invoice2::class)->first();
                    if ($order_stock_invoice) {
                        $order_stock_invoice->qty -= $detail->qty;
                        $order_stock_invoice->save();
                    }

                    $order_stock_import = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                    ->where('objectable_id', $import_request->id)->where('objectable_type', ProductImportRequest::class)->first();
                    if ($order_stock_import) {
                        $order_stock_import->qty += $detail->qty;
                        $order_stock_import->save();
                    } else {
                        OrderStockProgress::create([
                            'orderable_id' => $order_summary_product2->id,
                            'orderable_type' => OrderSummaryProduct2::class,
                            'product_id' => $order_summary_product2->product_id,
                            'qty' => $detail->qty,
                            'objectable_id' => $import_request->id,
                            'objectable_type' => ProductImportRequest::class,
                            'expected_time' => $order_stock_invoice->expected_time ?? ''
                        ]);
                    }

                }
            }
        }

        $import_request->send();

        $notification = new Notification();
        $notification->url = route("orderImportRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname . ' vừa duyệt tổng hợp chi phí nhập khẩu: <b>' . $this->code . '</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $this->created_by, messageFromNotification($notification));
    }

    public function saveAccounting () {
        $account = Account::find($this->account_cost_id);
        $accounts = [];
        $group = 0;
        foreach ($this->foreign_costs as $cost) {
            $group += 1;
            AccountDetail::createDataSaveDept($accounts, $account->identify_number, $cost->value, AccountDetail::TYPE_DEPT, [3311], ['group' => $group, 'currency_id' => $cost->currency_id, 'exchange_rate' => $cost->exchange_rate, 'value_exchange' => ($cost->value * $cost->exchange_rate)]);
            AccountDetail::createDataSaveDept($accounts, 3311, $cost->value, AccountDetail::TYPE_HAS, [$account->identify_number], ['group' => $group, Supplier::class => $cost->supplier_id, 'currency_id' => $cost->currency_id, 'exchange_rate' => $cost->exchange_rate, 'value_exchange' => ($cost->value * $cost->exchange_rate)]);
        }
        foreach ($this->foreign_costs_not_tax as $cost) {
            $group += 1;
            AccountDetail::createDataSaveDept($accounts, $account->identify_number, $cost->value_before_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group, 'currency_id' => $cost->currency_id, 'exchange_rate' => $cost->exchange_rate, 'value_exchange' => ($cost->value_before_vat * $cost->exchange_rate)]);
            AccountDetail::createDataSaveDept($accounts, 1331, $cost->vat_cost / $cost->exchange_rate, AccountDetail::TYPE_DEPT, [3311], ['group' => $group, 'currency_id' => $cost->currency_id, 'exchange_rate' => $cost->exchange_rate, 'value_exchange' => $cost->vat_cost]);
            AccountDetail::createDataSaveDept($accounts, 3311, $cost->value / $cost->exchange_rate, AccountDetail::TYPE_HAS, [$account->identify_number, 1331], ['group' => $group, Supplier::class => $cost->supplier_id, 'currency_id' => $cost->currency_id, 'exchange_rate' => $cost->exchange_rate, 'value_exchange' => $cost->value]);
        }

        foreach ($this->inland_costs as $cost) {
            $group += 1;
            AccountDetail::createDataSaveDept($accounts, $account->identify_number, $cost->value_before_vat, AccountDetail::TYPE_DEPT, [3311], ['group' => $group ]);
            AccountDetail::createDataSaveDept($accounts, 1331, $cost->vat_cost, AccountDetail::TYPE_DEPT, [3311], ['group' => $group ]);
            AccountDetail::createDataSaveDept($accounts, 3311, $cost->value, AccountDetail::TYPE_HAS, [$account->identify_number, 1331], ['group' => $group, Supplier::class => $cost->supplier_id]);
        }

        $group += 1;
        $total = $this->invoice2->amount_invoice;
        AccountDetail::createDataSaveDept($accounts, $account->identify_number, $total, AccountDetail::TYPE_DEPT, [3311], ['group' => $group, 'currency_id' => $this->currency_id, 'exchange_rate' => $this->exchange_rate, 'value_exchange' => ($total * $this->exchange_rate)]);
        AccountDetail::createDataSaveDept($accounts, 3311, $total, AccountDetail::TYPE_HAS, [$account->identify_number], ['group' => $group, 'currency_id' => $this->currency_id, 'exchange_rate' => $this->exchange_rate, 'value_exchange' => ($total * $this->exchange_rate), Supplier::class => $this->invoice2->supplier_id ]);
        AccountDetail::saveAccountDetail($accounts, $this->id, self::class, $this->buy_contract2_id, BuyContract2::class);

    }

    public function getInlandCostsAttribute()
    {
        return ImportCost::where('order_import_request_id', $this->id)->where('type', ImportCost::NOI_DIA)->get();
    }

    public function getForeignCostsAttribute()
    {
        return ImportCost::where('order_import_request_id', $this->id)->where('type', ImportCost::QUOC_TE)->where('calculate_tax', 1)->get();
    }

    public function getForeignCostsNotTaxAttribute()
    {
        return ImportCost::where('order_import_request_id', $this->id)->where('type', ImportCost::QUOC_TE)->where('calculate_tax', 0)->get();
    }

    public function canEdit() {
        if ($this->status != 3) return false;
        $products = $this->products;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        return false;
    }

    public function canDelete() {
        if ($this->status != 3) return false;
        $products = $this->products;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) return true;
        }
        return false;
    }
}
