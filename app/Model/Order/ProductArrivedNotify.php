<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use Auth;
use App\Product;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderSummaryManufacture;
use App\Model\Order\OrderSummaryManufactureProduct;
use App\Model\Product\Unit;
use stdClass;

class ProductArrivedNotify extends BaseModel
{
    public CONST NUOC_NGOAI = 1;
    public CONST TRONG_NUOC = 2;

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



    public function inland_contract() {
        return $this->belongsTo('App\Model\Order\InlandBuyContract', 'inland_buy_contract_id', 'id');
    }

    public function getParentAttribute() {
        // if ($this->type == self::NUOC_NGOAI) return $this->contract;
        if ($this->type == self::TRONG_NUOC) return $this->inland_contract;
    }

    public function products() {
        return $this->hasMany(ProductArrivedNotifyProduct::class, 'product_arrived_notify_id', 'id');
    }

    public function promotions() {
        return $this->hasMany(ProductArrivedNotifyPromotion::class, 'product_arrived_notify_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function details() {
        return $this->hasMany(ProductArrivedNotifyProductDetail::class, 'product_arrived_notify_id', 'id');
    }

    public function getOrderNotificationIdAttribute() {
        return $this->parent->order_notification_id;
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'details' => function($q1) {
                            $q1->with([
                                'inlandContractDetail.buyer_group'  => function($q1) {
                                    $q1->with([
                                        'parent' => function($q2) {
                                            $q2->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true),
                                                    'products' => function($q) {
                                                        $q->with([
                                                            'customers',
                                                        ]);
                                                    }
                                                    ],
                                                );
                                        },
                                    ]);
                                }
                        ]);
                        }
                    ]);
                },
                'inland_contract' => function($q) {
                    $q->select(['id', 'code', 'supplier_name', 'supplier_id']);
                },
                'employee_create' => withInfo(),
                'warehouse' => function($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'promotions'
            ])
            ->first();
        if ($result) {
            $result->inland_buy_contract_code = object_get($result, 'inland_contract.code');
            $result->warehouse_id = object_get($result, 'warehouse.id');
            $result->bear_the_shipping = object_get($result, 'type') == 2 ? true : false;
        }
        return $result;
    }

    public static function getDataForProductImport($id) {
        $result = self::where('id', $id)
            ->with([
                'inland_contract' => function ($q) {
                    $q->with([
                        'products' => function($q) {
                            $q->select(["inland_buy_contract_products.*"])
                                ->with([
                                'details' => function($q1) {
                                    $q1->with([
                                        'buyer_group'  => function($q1) {
                                            $q1->with([
                                                'parent' => function($q2) {
                                                    $q2->select(['id', 'code', 'created_by'])
                                                        ->with([
                                                            'employee_create' => withInfo()
                                                        ]);
                                                },
                                            ]);
                                        }
                                ]);
                                }
                            ]);
                        },
                        'promotions'  => function($q) {
                            $q->select(['inland_buy_contract_promotions.*', 'inland_buy_contract_promotions.product_code as code', 'inland_buy_contract_promotions.price_after_discount as supplier_price'])
                                ->with('product');
                        },
                        'costs',
                    ]);
                }
            ])
            ->firstOrFail();

        $products = $result->inland_contract;
        $productsArr = [];
        $costs = [];
        if ($products) {
            $inlandProducts = object_get($products, 'products');
            if ($inlandProducts) {
                foreach ($inlandProducts as $k => $item) {
                    $product_arrived = ProductArrivedNotifyProduct::where("inland_buy_contract_product_id", $item->id)
                            ->where("product_arrived_notify_id", $result->id)
                            ->first();
                    if ($product_arrived) {
                        if ($product_arrived->qty_arrived == 0) {
                            unset($inlandProducts[$k]);
                        } else {
                            $inlandProducts[$k]['qty'] = $product_arrived->qty_arrived;
                        }
                    }
                }
            }
            $productsArr = $inlandProducts;
            $inlandPromotions = object_get($products, 'promotions');
            foreach ($inlandPromotions as $k => $item) {
                $status = false;
                if ($productsArr) {
                    foreach ($productsArr as $key => $val) {
                        if ($val['product_id'] == $item['product_id'] && (int) $val['supplier_price'] == (int) $item['price_after_discount']) {
                            $productsArr[$key]['qty'] = (float) $productsArr[$key]['qty'] + (float) $item['qty'];
                            unset($inlandPromotions[$k]);
                            $status = true;
                            break;
                        }
                    }
                    if ($status != true) {
                        $product_promotion = ProductArrivedNotifyPromotion::where("inland_buy_contract_promotion_id", $item->id)
                            ->where("product_arrived_notify_id", $result->id)
                            ->first();
                        if ($product_promotion) {
                            $item->qty = $product_promotion->qty_arrvied;
                        }
                        if ($item->qty != 0) {
                            $productsArr[] = $item;
                        }
                    }
                }
            }
            foreach ($result->inland_contract->costs as $cost) {
                array_push($costs, [
                    'value_before_vat' => $cost->value,
                    'cost_id' => $cost->cost_id,
                    'name' => $cost->name,
                    'vat_percent' => $cost->vat_percent,
                    'root_value' => $cost->root_value,
                    'discount_value' => $cost->discount_value,
                ]);
            }
            $result->supplier_id = $result->inland_contract->supplier_id;
            $result->supplier_name = $result->inland_contract->supplier_name;
            $result->inland_code = $result->inland_contract->code;
            $result->inland_id = $result->inland_contract->id;
        }
        $result['products'] = $productsArr ? array_values($productsArr->toArray()) : [];
        $result['contract_costs'] = $costs;
        return $result;
    }

    public static function getDataForProductImportRequest($id) {
        $result = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->select(['*', 'qty_arrived as qty'])
                        ->with([
                            'product' => function($q1) {
                                $q1->select(['id', 'import_tax', 'brand_id'])
                                    ->with('brand');
                            },
                            'details' => function($q1) {
                                $q1->with([
                                    'inlandContractDetail.buyer_group'  => function($q1) {
                                        $q1->with([
                                            'parent' => function($q2) {
                                                $q2->select(['id', 'code', 'created_by'])
                                                    ->with([
                                                        'employee_create' => withInfo(true),
                                                        'products' => function($q) {
                                                            $q->with([
                                                                'customers',
                                                            ]);
                                                        }
                                                        ],
                                                    );
                                            },
                                        ]);
                                    }
                                ]);
                            }
                        ]);
                },
                'inland_contract' => function ($q) {
                    $q->with([
                        'products' => function($q) {
                            $q->select(["inland_buy_contract_products.*", "inland_buy_contract_products.vat_percent as vat_percent1"])
                                ->with([
                                'details' => function($q1) {
                                    $q1->with([
                                        'buyer_group'  => function($q1) {
                                            $q1->with([
                                                'parent' => function($q2) {
                                                    $q2->select(['id', 'code', 'created_by'])
                                                        ->with([
                                                            'employee_create' => withInfo()
                                                        ]);
                                                },
                                            ]);
                                        }
                                ]);
                                }
                            ]);
                        },
                        'promotions.product',
                        'costs',
                        'supplier'
                    ]);
                }
            ])
            ->firstOrFail();
            $result->supplier_code = $result->inland_contract->supplier->code;
        return $result;
    }

    public static function searchByFilter($request) {
        $result = ProductArrivedNotify::with([
            'products' => function($q) {
                $q->with([
                    'details' => function($q1) {
                        $q1->with([
                            'inlandContractDetail.buyer_group'  => function($q1) {
                                $q1->with([
                                    'parent' => function($q2) {
                                        $q2->select(['id', 'code', 'created_by'])
                                            ->with([
                                                'employee_create' => withInfo(true),
                                                'products' => function($q) {
                                                    $q->with([
                                                        'customers',
                                                    ]);
                                                }
                                                ],
                                            );
                                    },
                                ]);
                            }
                    ]);
                    }
                ]);
            },
            'inland_contract' => function($q) {
                $q->select(['id', 'code', 'supplier_name', 'supplier_id']);
            },
            'employee_create' => withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'code', 'name']);
            },
            'promotions'
        ]);

        if ($request->type == 'all') {

        } else if ($request->type == 'warehouse') $result = $result->whereIn('warehouse_id', Auth::user()->stocker_warehouse_ids);
        else $result = $result->where('created_by', Auth::user()->id);

		if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->part)) {
            $result = $result->where('part_id', $request->part);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->object_type)) {
            $result = $result->where('type', $request->object_type);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->contract)) {
            $contract_ids = InlandBuyContract::where('code', 'like', '%'.$request->contract.'%')->pluck('id')->toArray();
            $result = $result->whereIn('inland_buy_contract_id', $contract_ids);
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
        }

		if (!empty($request->supplier_id)) {
            $result = $result->where('supplier_id', $request->supplier_id);
        }

        if (!empty($request->product)) {
            $ids = ProductArrivedNotifyDetail::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $this->code = "PBHV-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->id == $this->created_by || Auth::user()->isWarehouseStocker($this->warehouse_id)) return true;
        if (in_array(Auth::user()->id, $this->parent->requesters)) return true;
        return false;
    }

    public function canProductImportRequest() {
        return Auth::user()->id == $this->created_by && $this->status == 2;
    }

    public function syncDetails($products) {
        $json = new stdClass();
        $json->success = true;
        foreach($products as $p) {
            $object = new ProductArrivedNotifyProduct();
            $request_product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $object->inland_buy_contract_product_id = $p['inland_buy_contract_product_id'];
            $object->product_arrived_notify_id = $this->id;
            $object->product_id = $p['product_id'];
            $object->product_name = $request_product->name;
            $object->product_code = $request_product->code;
            $object->model_id = $request_product->model_id;
            $object->model_name = $request_product->model->name;
            $object->unit_id = $p['unit_id'];
            $object->unit_name = $unit->name;
            $object->qty = $p['qty'];
            $object->qty_arrived = $p['qty_arrived'];
            $object->save();
            foreach($p['details'] as $d) {
                $detail = new ProductArrivedNotifyProductDetail();
                $detail->product_arrived_notify_product_id = $object->id;
                $detail->product_arrived_notify_id = $this->id;
                $detail->inland_buy_contract_detail_id = $d['inland_buy_contract_product_detail_id'];
                $detail->qty = $d['qty'];
                $detail->qty_arrvied = $d['qty_arrvied'];
                $detail->inland_order_request_id = $d['inland_order_request_id'];
                $detail->customer_name = $d['customer_name'];
                $detail->customer_code = $d['customer_code'];
                $detail->customer_id = $d['customer_id'];
                $detail->date_needed = $d['date_needed'];
                $detail->request_note = $d['request_note'];
                $detail->save();
                // cập nhật về hợp đồng là đã báo hàng về
                // $contract_detail = InlandBuyContractNewProductDetail::query()->find($detail->inland_buy_contract_new_detail_id);
                // $contract_detail->is_arrived_notify = 1;
                // $contract_detail->save();
            }
            $object->save();
        }
        return $json;
    }

    public function syncPromotions($promotions) {
        ProductArrivedNotifyPromotion::where('product_arrived_notify_id', $this->id)->delete();
        if ($promotions) {
            foreach($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new ProductArrivedNotifyPromotion();
                $p->product_arrived_notify_id = $this->id;
                $p->product_id = $product->id;
                $p->inland_buy_contract_promotion_id = $pro['inland_buy_contract_promotion_id'];
                $p->product_name = $product->name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->qty = $pro['qty'];
                $p->qty_arrvied = $pro['qty_arrvied'];
                $p->save();
            }
        }
    }

    public static function getDataTable($object)
    {
        $table1 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">I. HÀNG HÓA</b>';
        $table2 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">II. KHUYẾN MẠI</b>';
        $rows1 = '';
        $rows2 = '';

        foreach ($object->products as $index1 => $product) {
            $rows1 .= '<tr>';
            $rows1 .= '<td style="border: 1px solid black">'.($index1 + 1).'</td>';
            $rows1 .= '<td style="border: 1px solid black">'.($product->product_name).'</td>';
            $rows1 .= '<td style="border: 1px solid black">'.($product->product_code).'</td>';
            $rows1 .= '<td style="border: 1px solid black">'.($product->unit_name).'</td>';
            $rows1 .= '<td style="border: 1px solid black">'.($product->qty).'</td>';
            $rows1 .= '<td style="border: 1px solid black">'.($product->details[0]->inlandContractDetail->buyer_group->parent->code).'<br>'.($product->details[0]->inlandContractDetail->buyer_group->parent->employee_create->info->code).'-'.($product->details[0]->inlandContractDetail->buyer_group->parent->employee_create->info->fullname).'-'.($product->details[0]->inlandContractDetail->buyer_group->parent->employee_create->info->department->name).'</td>';
            $rows1 .= '<td style="border: 1px solid black">'.($product->qty).'</td>';
            $rows1 .= '<td style="border: 1px solid black">'.($product->qty_arrvied).'</td>';
            $rows1 .= '<td style="border: 1px solid black">'.($product->diffrent_qty).'</td>';

            $rows1 .= '</tr>';

        }

        $table1 .= '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 30px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px"><b>Tên hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>DVT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>Tổng SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 450px"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>SL nhập kho</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Chênh lệch</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows1 .
            '</tbody>
        </table>';

        foreach ($object->promotions as $index2 => $promotion) {
            $rows2 .= '<tr>';
            $rows2 .= '<td style="border: 1px solid black">'.($index2 + 1).'</td>';
            $rows2 .= '<td style="border: 1px solid black">'.($promotion->product_name).'</td>';
            $rows2 .= '<td style="border: 1px solid black">'.($promotion->product_code).'</td>';
            $rows2 .= '<td style="border: 1px solid black">'.($promotion->unit_name).'</td>';
            $rows2 .= '<td style="border: 1px solid black">'.($promotion->qty).'</td>';
            $rows2 .= '<td style="border: 1px solid black">'.($promotion->qty_arrvied).'</td>';
            $rows2 .= '<td style="border: 1px solid black">'.($promotion->diffrent_qty).'</td>';
            $rows2 .= '</tr>';
        }


        $table2 .= '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 35px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px"><b>Tên hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>DVT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>SL nhập kho</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Chênh lệch</b></td>

                </tr>
            </thead>
            <tbody>'
            . $rows2 .
            '</tbody>
        </table>';

        if($object->promotions->count()) {
            return $table1.$table2;
        }

        return $table1;

    }
}
