<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Helpers\CmcS3Helper;
use App\Model\Accounting\Cost;
use App\Model\Accounting\Currency;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Nation;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\Warehouse;
use App\Product;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use stdClass;


class InlandProductArrivedNew extends BaseModel
{

	public CONST DA_GUI = 1;
	public CONST DA_YEU_CAU_NHAP_HANG = 2;

    const HOP_DONG_TU_DO = 1;
    const HOP_DONG_HANG = 2;
    const DON_HANG = 3;

	public CONST STATUSES = [
        [
            'id' => self::DA_GUI,
            'name' => 'Đã gửi',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_YEU_CAU_NHAP_HANG,
            'name' => 'Đã tạo yêu cầu nhập hàng',
            'type' => 'success'
        ],
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if (\Auth::user()) {
                $model->company_id = \Auth::user()->info->company_id;
                $model->department_id = \Auth::user()->info->department_id;
                $model->part_id = \Auth::user()->info->part_id;
                $model->save();
            }
        });
    }

    public function products() {
        return $this->hasMany(InlandProductArrivedNewProduct::class, 'inland_product_arrived_new_id', 'id');
    }

    public function promotions() {
        return $this->hasMany(InlandProductArrivedNewPromotion::class, 'inland_product_arrived_new_id', 'id');
    }

    public function inland_buy_contract_new() {
        return $this->belongsTo(InlandBuyContractNew::class, 'inland_buy_contract_new_id', 'id');
    }

    public function details() {
        return $this->hasMany(InlandProductArrivedNewProductDetail::class, 'inland_product_arrived_new_id', 'id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('inlandProductArrivedNew.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }


    public function generateCode() {
        $this->code = "PBHV-".generateCode(5, $this->id);
        $this->save();
    }


    public function canImport() {
        return $this->status == self::DA_GUI && Auth::user()->id == $this->created_by;
    }

    public static function searchByFilter($request)
    {
        $query = InlandProductArrivedNew::query()->with(['inland_buy_contract_new', 'employee_create' => withInfo()]);

        $assign_histories = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];
        foreach ($assign_histories as $key => $item) {
            $parent_ids = InlandProductArrivedNewProduct::where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id)->pluck('inland_product_arrived_new_id')->toArray();
            $promotion_parent_ids = InlandProductArrivedNewPromotion::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('inland_product_arrived_new_id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
            foreach ($promotion_parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
        }

        $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();

        if ($request->_type == 'all'){
            if (auth()->user()->can('Xem phiếu báo hàng về mua trong nước theo tổng công ty')) {
            } else if (auth()->user()->can('Xem  phiếu báo hàng về mua trong nước theo công ty')) {
                $query = $query->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem  phiếu báo hàng về mua trong nước theo phòng ban')) {
                $query = $query->whereIn('department_id', $department_ids);
            } else {
                $query = $query->where(function ($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
                });
            }
            $query->where(function ($sql) {
                $sql->where('status', '!=', self::DA_GUI)->orWhere(function ($sql2) {
                    $sql2->where('status', self::DA_GUI)->where('created_by', auth()->user()->id);
                });
            });
        } else {
            $query = $query->where(function ($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
            });
        }

        if ($request->type == 'free') {
            $query->where('type', self::HOP_DONG_TU_DO);
        }

        if ($request->type == 'firm') {
            $query->whereIn('type', [self::HOP_DONG_HANG, self::DON_HANG]);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $query->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->company)) {
            $query->whereIn('created_by', Company::getMembers($request->company));
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', "%$request->code%");
        }

        if (!empty($request->expected_time_from)) {
            $expected_time_from = Carbon::createFromFormat('d/m/Y', $request->expected_time_from)->format('Y-m-d');
            $query->whereDate('invoice_date', '>=', $expected_time_from);
        }

        if (!empty($request->expected_time_to)) {
            $expected_time_to = Carbon::createFromFormat('d/m/Y', $request->expected_time_to)->format('Y-m-d');
            $query->whereDate('invoice_date', '<=', $expected_time_to);
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->supplier_id)) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if (!empty($request->contract_code)) {
            $query->where('inland_buy_contract_new_code', $request->contract_code);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query->get();

    }

    public static function getDataForProductImport($id) {
        $object = self::where('id', $id)
            ->with([
                'inland_buy_contract_new' => function ($q) {
                    $q->with(['products', 'costs']);
                },
                'details.product.model',
                'promotions.product',
            ])
            ->first();
        $products = [];
        foreach ($object->details as $detail) {
            $inland_buy_contract_new_detail = InlandBuyContractNewProductDetail::query()->find($detail->inland_buy_contract_new_detail_id);
            $key = $detail->product_id.'-'.$detail->price.'-'.($inland_buy_contract_new_detail->vat_percent ?? 0);
            $item_detail = [
                'inland_product_arrived_new_detail_id' => $detail->id,
                'inland_buy_contract_new_detail_id' => $detail->inland_buy_contract_new_detail_id,
                'inland_order_request_new_id' => $detail->inland_order_request_new_id,
                'product_id' => $detail->product_id,
                'unit_id' => $detail->unit_id,
                'customer_id' => $detail->customer_id,
                'customer_name' => $detail->customer_name,
                'type' => $detail->type,
                'qty' => $detail->qty,
                'price' => $detail->price,
            ];
            if (isset($products[$key])) {
                $products[$key]['qty'] += $detail->qty;
                $products[$key]['arrived_qty'] += $detail->qty;
                $products[$key]['details'][] = $item_detail;
            } else {
                $unit = Unit::query()->find($detail->unit_id);
                $product = Product::query()->with(['brand', 'model'])->find($detail->product_id);

                $products[$key] = [
                    'product_id' => $detail->product_id,
                    'product_name' => $product->name,
                    'model_id' => $product->model_id,
                    'model_name' => $product->model->name,
                    'unit_id' => $detail->unit_id,
                    'unit_name' => $unit->name,
                    'brand_id' => $product->brand_id,
                    'brand_name' => $product->brand->name,
                    'code' => $product->code,
                    'qty' => $detail->qty,
                    'arrived_qty' => $detail->qty,
                    'unit_coefficient' => Product::getUnitCoefficient($detail->product_id, $detail->unit_id),
                    'detail_type' => 1,
                    'supplier_price' => $detail->price,
                    'vat_percent' => $inland_buy_contract_new_detail->vat_percent,
                    'details' => [$item_detail]
                ];
            }
        }

        foreach ($object->promotions as $promotion) {
            $key = $promotion->product_id.'-'.$promotion->price_after_discount.'-'.$promotion->vat_percent;
            if (isset($products[$key])) {
                $products[$key]['qty'] += $promotion->qty;
                $products[$key]['arrived_qty'] += $promotion->qty;
            } else {
                // $unit = Unit::query()->find($promotion->unit_id);
                $product = Product::query()->with(['brand', 'model'])->find($promotion->product_id);
                $products[$key] = [
                    'product_id' => $promotion->product_id,
                    'product_name' => $promotion->product_name,
                    'model_id' => $promotion->model_id,
                    'model_name' => $promotion->model_name,
                    'unit_id' => $promotion->unit_id,
                    'unit_name' => $promotion->unit_name,
                    'brand_id' => $product->brand_id,
                    'brand_name' => $product->brand->name,
                    'code' => $promotion->product_code,
                    'qty' => $promotion->qty,
                    'arrived_qty' => $promotion->qty,
                    'unit_coefficient' => Product::getUnitCoefficient($promotion->product_id, $promotion->unit_id),
                    'detail_type' => 1,
                    'supplier_price' => $promotion->price_after_discount,
                    'vat_percent' => $promotion->vat_percent,
                ];
            }
        }
        $result = $object->toArray();

        $costs = [];
        foreach ($object->inland_buy_contract_new->costs as $cost) {
            array_push($costs, [
                'value_before_vat' => $cost->value,
                'cost_id' => $cost->cost_id,
                'name' => $cost->name,
                'vat_percent' => $cost->vat_percent,
            ]);
        }
        $result['contract_costs'] = $costs;
        $result['products'] = array_values($products);
        $result['is_import_direct'] = (bool) $result['is_import_direct'];
        return $result;
    }

    public static function getDataForShow ($id) {
        $object = self::where('id', $id)
            ->with([
                'inland_buy_contract_new' => function ($q) {
                    $q->with(['products', 'costs']);
                },
                'products' => function($q) {
                    $q->with([
                        'details' => function($q1) {
                            $q1->with([
                                'order_request' => function($q2) {
                                    $q2->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'customer'
                            ]);
                        },
                        'product',
                        'units' => withUnits(),
                    ]);
                },
                'details.product.model',
                'promotions.product',
            ])
            ->first();

        return $object;
    }

    public function syncDetails($products) {
        $json = new stdClass();
        $json->success = true;
        if (isset($products)) {
            foreach($products as $p) {
                $object = new InlandProductArrivedNewProduct();
                $request_product = Product::find($p['product_id']);
                $unit = Unit::find($p['unit_id']);
                $object->pi_number = $p['pi_number'];
                $object->pi_date = $p['pi_date'];
                $object->inland_buy_contract_new_product_id = $p['inland_buy_contract_new_product_id'];
                $object->inland_product_arrived_new_id = $this->id;
                $object->product_id = $p['product_id'];
                $object->product_name = $request_product->name;
                $object->product_code = $request_product->code;
                $object->model_id = $request_product->model_id;
                $object->model_name = $request_product->model->name;
                $object->all_barcodes = $request_product->all_barcodes;
                $object->unit_id = $p['unit_id'];
                $object->unit_name = $unit->name;
                $object->brand_id = $request_product->brand_id;
                $object->brand_name = $request_product->brand->name;
                $object->manufacture_id = $request_product->manufacture_id;
                $object->manufacture_name = $request_product->manufacture->name;
                $object->origin_id = $request_product->origin_id;
                $object->origin_name = $request_product->origin->name;
                $object->qty = $p['qty'];
                $object->save();

                // cập nhật về hợp đồng là đã báo hàng về
                // $contract_product= InlandBuyContractNewProduct::query()->find($object->inland_buy_contract_new_product_id);
                // $contract_product->arrived_qty +=  $object->qty;
                // $contract_product->save();

                foreach($p['details'] as $d) {
                    $detail = new InlandProductArrivedNewProductDetail();
                    $detail->inland_product_arrived_new_product_id = $object->id;
                    $detail->inland_product_arrived_new_id = $this->id;
                    $detail->inland_buy_contract_new_detail_id = $d['inland_buy_contract_new_detail_id'];
                    $detail->inland_order_request_new_id = $d['inland_order_request_new_id'];
                    $detail->customer_name = $d['customer_name'];
                    $detail->customer_id = $d['customer_id'];
                    $detail->qty = $d['qty'];
                    $detail->price = $d['price'];
                    $detail->amount = $d['qty'] * $d['price'];
                    $detail->type = $d['type'];
                    $detail->date_needed = $d['date_needed'];
                    $detail->request_note = $d['request_note'];
                    $detail->product_id = $object->product_id;
                    $detail->unit_id = $object->unit_id;
                    $detail->save();

                    // cập nhật về hợp đồng là đã báo hàng về
                    $contract_detail = InlandBuyContractNewProductDetail::query()->find($detail->inland_buy_contract_new_detail_id);
                    $contract_detail->is_arrived_notify = 1;
                    // $contract_detail->arrived_qty +=  $detail->qty;
                    $contract_detail->save();
                    if ($detail->type == 1) {
                        $order_stock_contract = OrderStockProgress::query()->where('orderable_id', $contract_detail->inland_order_request_new_detail_id)->where('orderable_type', InlandOrderRequestNewProductDetail::class)
                        ->where('objectable_id', $detail->inland_product_arrived_new->inland_buy_contract_new_id)->where('objectable_type', InlandBuyContractNew::class)->first();
                        if ($order_stock_contract) {
                            $order_stock_contract->qty -= $detail->qty;
                            $order_stock_contract->save();
                        }
                        $stock_arrived = OrderStockProgress::query()->where('orderable_id', $contract_detail->inland_order_request_new_detail_id)->where('orderable_type', InlandOrderRequestNewProductDetail::class)
                        ->where('objectable_id', $this->id)->where('objectable_type', InlandProductArrivedNew::class)->first();
                        if ($stock_arrived) {
                            $stock_arrived->qty += $detail->qty;
                            $stock_arrived->save();
                        } else {
                            OrderStockProgress::create([
                                'orderable_id' => $contract_detail->inland_order_request_new_detail_id,
                                'orderable_type' => InlandOrderRequestNewProduct::class,
                                'product_id' => $detail->product_id,
                                'qty' => $detail->qty,
                                'objectable_id' => $this->id,
                                'objectable_type' => InlandProductArrivedNew::class,
                                'expected_time' => $order_stock_contract->expected_time ?? ''
                            ]);
                        }
                    }

                    if ($detail->type == 2) {
                        $order_request_product = InlandOrderRequestNewProduct::query()->where('parent_id', $detail->inland_order_request_new_id)
                        ->where('product_id', $detail->product_id)->first();
                        if ($order_request_product) {
                            $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                            ->where('objectable_id', $detail->inland_product_arrived_new->inland_buy_contract_new_id)->where('objectable_type', InlandBuyContractNew::class)->first();
                            if ($order_stock_pi) {
                                $order_stock_pi->qty -= $detail->qty;
                                $order_stock_pi->save();
                            }
                            $stock_arrived = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', InlandOrderRequestNewProduct::class)
                            ->where('objectable_id', $this->id)->where('objectable_type', InlandProductArrivedNew::class)->first();
                            if ($stock_arrived) {
                                $stock_arrived->qty += $detail->qty;
                                $stock_arrived->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_request_product->id,
                                    'orderable_type' => InlandOrderRequestNewProduct::class,
                                    'product_id' => $order_request_product->product_id,
                                    'qty' => $detail->qty,
                                    'objectable_id' => $this->id,
                                    'objectable_type' => InlandProductArrivedNew::class,
                                    'expected_time' => $order_stock_pi->expected_time ?? ''
                                ]);
                            }

                        } else {
                            $order_summary_product2 = InlandOrderSummaryNewProduct::query()->where('id', $contract_detail->inland_purchase_invoice_customer->inland_purchase_invoice_product->inland_order_summary_new_product_id)->first();
                            $order_stock_pi = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                            ->where('objectable_id', $detail->inland_product_arrived_new->inland_buy_contract_new_id)->where('objectable_type', InlandBuyContractNew::class)->first();
                            if ($order_stock_pi) {
                                $order_stock_pi->qty -= $detail->qty;
                                $order_stock_pi->save();
                            }
                            $stock_arrived = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', InlandOrderSummaryNewProduct::class)
                            ->where('objectable_id', $this->id)->where('objectable_type', InlandProductArrivedNew::class)->first();
                            if ($stock_arrived) {
                                $stock_arrived->qty += $detail->qty;
                                $stock_arrived->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_summary_product2->id,
                                    'orderable_type' => InlandOrderSummaryNewProduct::class,
                                    'product_id' => $order_summary_product2->product_id,
                                    'qty' => $detail->qty,
                                    'objectable_id' => $this->id,
                                    'objectable_type' => InlandProductArrivedNew::class,
                                    'expected_time' => $order_stock_pi->expected_time ?? ''
                                ]);
                            }

                        }
                    }
                }
                $object->save();
            }
        }

        return $json;
    }

    public function syncPromotions($promotions) {
        InlandProductArrivedNewPromotion::where('inland_product_arrived_new_id', $this->id)->delete();
        if ($promotions) {
            foreach($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new InlandProductArrivedNewPromotion();
                $p->inland_product_arrived_new_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->price = $pro['price'];
                $p->price_after_discount = $pro['price_after_discount'];
                $p->amount = $p->qty * $p->price;
                $p->amount_after_discount = $p->qty * $p->price_after_discount;
                $p->vat_percent = $pro['vat_percent'];
                $p->save();
            }
        }
    }

    public function getPrintData($data, $type = 'print')
    {
        $result = [];
        $warehouse = Warehouse::query()->find($data->warehouse_id);
        $result['HEADER'] = FacadesAuth::user()->info->company->header;
        $result['SO_PHIEU'] = $data->code;
        $result['SO_HOP_DONG'] = $data->inland_buy_contract_new_code;
        $result['KHO_NHAP'] = $warehouse ? ($warehouse->code. ' - ' . $warehouse->name ): '';
        $result['NGAY_TAO'] = Carbon::parse($data->created_at)->format("d/m/Y");
        $result['NGAY_DU_KIEN_VE_KHO'] = Carbon::parse($data->expected_time)->format('d/m/Y');
        $result['NGUOI_TAO'] = $data->employee_create->info->fullname;
        $result['GHI_CHU'] = $data->note;
        $result['CHI_TIET'] = $type == 'print' ? $this->getProductTable($data) : $this->getProductTableExcel($data);
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        return $result;
    }

    public function getProductTable($data)
    {
        $rows = '';
        $products = $data->products;
        foreach ($products as $index => $product) {
            $rowspan = count($product->details);
            $rows = $rows . '<tr>';
            $rows = $rows . '<td style="text-align: center" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
            $rows = $rows . '<td  rowspan="' . $rowspan . '">';
            if ($product->pi_number) $rows = $rows . '<div><b>' .$product->pi_number. '</b></div>';
            if ($product->pi_date) $rows = $rows . '<div><b>' . Carbon::parse($product->pi_date)->format("d/m/Y") . '</b></div>';
            $rows = $rows . '</td>';
            $rows = $rows . '<td  rowspan="' . $rowspan . '">' . $product->model_name . '</td>';
            $rows = $rows . '<td  rowspan="' . $rowspan . '">' . $product->all_barcodes . '</td>';
            $rows = $rows . '<td  rowspan="' . $rowspan . '">';
            // $rows = $rows . '<div><b>'. $product->product_name .'</b></div>';
            $rows = $rows . '<div><b>'. $product->product->name .'</b></div>';
            $rows = $rows . '<div><b>'. $product->product->code .'</b></div>';
            $rows = $rows . '</td>';
            $rows = $rows . '<td rowspan="' . $rowspan . '">' . $product->unit_name. '</td>';
            $rows = $rows . '<td style="text-align: center" rowspan="' . $rowspan . '">' . $product->qty . '</td>';

            $detailShift = $product->details->shift();

            if ($detailShift->type == 1) {
                $request = '<div>';
                $request .= $detailShift->customer->code;
                $request .= '<div>';
                $request .= $detailShift->order_request->code .'-'.$detailShift->order_request->employee_create->info->fullname.'-'.$detailShift->order_request->employee_create->info->department->code;
                $request .= '<div><b>Tên khách:</b>'. $detailShift->customer_name .'</div>';
                // $request .= '<div><b>Ngày cần:</b>'. $detailShift->date_needed .'</div>';
                // $request .= '<div><b>Ghi chú:</b>'. $detailShift->request_note .'</div>';
                $request .= '</div>';
                $request .= '</div>';
            } elseif ($detailShift->type == 2) {
                $request = 'Tồn kho';
            }

            $rows = $rows . '<td>' . $request . '</td>';
            $rows = $rows . '<td style="text-align: center">' . number_format($detailShift->qty) . '</td>';
            $rows = $rows . '</tr>';

            foreach ($product->details->all() as $detail) {
                if ($detail->type == 1) {
                    $request = '<div>';
                    $request .= $detailShift->customer->code ?? '';
                    $request .= '<div>';
                    $request .= $detailShift->order_request->code .'-'.$detailShift->order_request->employee_create->info->fullname.'-'.$detailShift->order_request->employee_create->info->department->code;
                    $request .= '<div><b>Tên khách:</b>'. $detailShift->customer_name .'</div>';
                    // $request .= '<div><b>Ngày cần:</b>'. $detailShift->date_needed .'</div>';
                    // $request .= '<div><b>Ghi chú:</b>'. $detailShift->request_note .'</div>';
                    $request .= '</div>';
                    $request .= '</div>';
                } elseif ($detail->type == 2) {
                    $request = 'Tồn kho';
                }

                $rows = $rows . '<tr>';
                $rows = $rows . '<td>' . $request . '</td>';
                $rows = $rows . '<td style="text-align: center">' . number_format($detail->qty) . '</td>';
                $rows = $rows . '</tr>';
            }
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>PI</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Code đặt hàng</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>Tổng SL</b></td>
                    <td style="text-align: center"><b>Khách hàng</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductTableExcel($data)
    {
        $rows = '';
        $products = $data->products;
        foreach ($products as $index => $product) {
            $rowspan = count($product->details);
            $rows = $rows . '<tr>';
            $rows = $rows . '<td style="border: 1px solid black; vertical-align: center"  rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
            $rows = $rows . '<td style="border: 1px solid black;"  rowspan="' . $rowspan . '">';
            if ($product->pi_number) $rows = $rows . '<span style="font-weight: bold">Số PI: </span> <span>'.$product->pi_number.'</span><br>';
            if ($product->pi_date) $rows = $rows . '<span style="font-weight: bold">Ngày PI: </span> <span>' .Carbon::parse($product->pi_date)->format('d/m/Y'). '</span><br>';
            $rows = $rows . '</td>';
            $rows = $rows . '<td style="border: 1px solid black;  vertical-align: center"  rowspan="' . $rowspan . '">' . $product->model_name . '</td>';
            $rows = $rows . '<td style="border: 1px solid black;  vertical-align: center; "  rowspan="' . $rowspan . '">' . $product->all_barcodes . '</td>';
            $rows = $rows . '<td style="border: 1px solid black;  width:350px"  rowspan="' . $rowspan . '">';
            // $rows = $rows . $product->product_name .'<br>';
            $rows = $rows . 'Tên TV:'. $product->product->name .'<br>';
            $rows = $rows . 'Mã hàng:'. $product->product->code .'<br>';
            $rows = $rows . '</td>';
            $rows = $rows . '<td style="border: 1px solid black;  vertical-align: center"  rowspan="' . $rowspan . '">' . $product->unit_name. '</td>';
            $rows = $rows . '<td style="border: 1px solid black;  vertical-align: center"  rowspan="' . $rowspan . '">' . $product->qty . '</td>';

            $request = '';
            $detailShift = $product->details->shift();
            if ($detailShift->type == 1) {
                $request = '<div>';
                $request .= $detailShift->customer->code ?? '';
                $request .= '<div>';
                $request .= $detailShift->order_request->code .'-'.$detailShift->order_request->employee_create->info->fullname.'-'.$detailShift->order_request->employee_create->info->department->code;
                $request .= 'Tên khách:'. $detailShift->customer_name .'<br>';
                // $request .= 'Ngày cần:'. Carbon::parse($detailShift->date_needed)->format('d/m/Y') .'<br>';
                // $request .= 'Ghi chú:'. $detailShift->request_note .'<br>';

                $request .= '</div>';
                $request .= '</div>';
            } elseif ($detailShift->type == 2) {
                $request = 'Tồn kho';
            }

            $rows = $rows . '<td style="border: 1px solid black;  vertical-align: center">' . $request . '</td>';
            $rows = $rows . '<td style="border: 1px solid black;  vertical-align: center">' . $detailShift->qty . '</td>';
            $rows = $rows . '</tr>';

            foreach ($product->details->all() as $detail) {
                if ($detail->type == 1) {
                    $request = '<div>';
                    $request .= $detail->customer->code ?? '';
                    $request .= '<div>';
                    $request .= $detail->order_request->code .'-'.$detail->order_request->employee_create->info->fullname.'-'.$detail->order_request->employee_create->info->department->code .'<br>';
                    $request .= 'Tên khách:'. $detail->customer_name .'<br>';
                    // $request .= 'Ngày cần:'. Carbon::parse($detail->date_needed)->format('d/m/Y') .'<br>';
                    // $request .= 'Ghi chú:'. $detail->request_note .'<br>';
                    $request .= '</div>';
                    $request .= '</div>';
                } elseif ($detail->type == 2) {
                    $request = 'Tồn kho';
                }

                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="border: 1px solid black;  vertical-align: center">' . $request . '</td>';
                $rows = $rows . '<td style="border: 1px solid black;  vertical-align: center">' . $detail->qty . '</td>';
                $rows = $rows . '</tr>';
            }
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center"><b>PI</b></td>
                    <td style="border: 1px solid black; text-align: center"><b>Model</b></td>
                    <td style="border: 1px solid black; text-align: center"><b>Code đặt hàng</b></td>
                    <td style="border: 1px solid black; text-align: center"><b>Hàng hóa</b></td>
                    <td style="border: 1px solid black; text-align: center"><b>ĐVT</b></td>
                    <td style="border: 1px solid black; text-align: center"><b>Tổng SL</b></td>
                    <td style="border: 1px solid black; text-align: center;  width:350px"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $result;
    }
}
