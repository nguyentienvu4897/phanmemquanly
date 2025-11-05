<?php

namespace App\Model\Order;

use App\BaseModel;
use App\Helpers\CmcS3Helper;
use App\Model\Accounting\Cost;
use App\Model\Accounting\Currency;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Nation;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\CustomDeclaration;
use App\Product;
use Auth;
use Carbon\Carbon;
use Google\Service\Dfareporting\Invoice;
use Illuminate\Support\Facades\Log;
use stdClass;


class Invoice2 extends BaseModel
{
    protected $table = 'invoice2';

    public const DA_DUYET = 1;
    public const DA_BAO_HANG_VE = 2;
    public const DANG_TAO = 3;
    public const DANG_LAP_TO_KHAI = 4;
    public const DA_LAP_TO_KHAI = 5;
    public const DA_YEU_CAU_NHAP_HANG = 6;
    public const DA_HUY_TO_KHAI = 7;

    public const STATUSES = [
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::DA_BAO_HANG_VE,
            'name' => 'Đã báo hàng về',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_LAP_TO_KHAI,
            'name' => 'Đang lập tờ khai',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_LAP_TO_KHAI,
            'name' => 'Đã lập tờ khai',
            'type' => 'success'
        ],
        [
            'id' => self::DA_YEU_CAU_NHAP_HANG,
            'name' => 'Đã yêu cầu nhập hàng',
            'type' => 'success'
        ],
        [
            'id' => self::DA_HUY_TO_KHAI,
            'name' => 'Đã hủy tờ khải',
            'type' => 'warning'
        ],
    ];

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

    public function products()
    {
        return $this->hasMany(InvoiceProduct2::class, 'parent_id', 'id');
    }

    public function product_details()
    {
        return $this->hasMany(InvoiceProductDetail2::class, 'invoice2_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany(InvoicePayment2::class, 'invoice2_id', 'id');
    }

    public function shippings()
    {
        return $this->hasMany(InvoiceShipping2::class, 'invoice2_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany(InvoiceCost2::class, 'invoice2_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function promotions()
    {
        return $this->hasMany(Invoice2Promotion::class, 'invoice2_id', 'id');
    }

    public function product_guarantees()
    {
        return $this->hasMany(Invoice2ProductGuarantee::class, 'invoice2_id', 'id');
    }

    public function product_discrepancies()
    {
        return $this->hasMany(Invoice2ProductDiscrepancy::class, 'invoice2_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function buy_contract2()
    {
        return $this->belongsTo(BuyContract2::class, 'buy_contract2_id', 'id');
    }

    public function nation()
    {
        return $this->belongsTo(Nation::class, 'nation_id', 'id');
    }

    public function end_port()
    {
        return $this->belongsTo(Port::class, 'end_port_id', 'id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('invoice2.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public static function searchByFilter($request)
    {
        $query = Invoice2::query()->with(['employee_create.info', 'products', 'product_guarantees', 'promotions', 'buy_contract2']);

        $user = auth()->user();
        $assign_histories = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];
        foreach ($assign_histories as $item) {
            $parent_ids = InvoiceProduct2::where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id)->pluck('parent_id')->toArray();
            $guarantee_parent_ids = Invoice2ProductGuarantee::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('invoice2_id')->toArray();
            $promotion_parent_ids = Invoice2Promotion::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('invoice2_id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
            foreach ($guarantee_parent_ids as $parent_id) {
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

        $part_ids = EmployeeManagePart::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('part_id')->toArray();

        if ($request->_type == 'all') {
            if ($user->can('Xem Invoice theo tổng công ty')) {
            } else if ($user->can('Xem Invoice theo công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else if ($user->can('Xem Invoice theo phòng ban')) {
                $query->whereIn('department_id', $department_ids);
            } else if ($user->can('Xem Invoice theo bộ phận')) {
                $query->whereIn('part_id', $part_ids);
            } else {
                $query->where(function($sql) use ($ids, $user) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', $user->id);
                });
            }
            $query->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->_type == 'arrived') {
            $query->where('is_notified', 0); // đang tạo hoặc đã duyệt
        } else if ($request->_type == 'for-custom-declaration') {
            $query->whereIn('status', [3, 7])->where('created_by', auth()->user()->id);
        } else {
            $query->where(function($sql) use ($ids, $user) {
                $sql->whereIn('id', $ids)->orWhere('created_by', $user->id);
            });
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->department) {
            $query->where('department_id', $request->department);
        }

        if ($request->code) {
            $query->where('code', 'like', "%".$request->code."%");
        }

        if ($request->invoice_date_from) {
            $invoice_date_from = Carbon::createFromFormat('d/m/Y', $request->invoice_date_from)->format('Y-m-d');
            $query->whereDate('invoice_date', '>=', $invoice_date_from);
        }

        if ($request->invoice_date_to) {
            $invoice_date_to = Carbon::createFromFormat('d/m/Y', $request->invoice_date_to)->format('Y-m-d');
            $query->whereDate('invoice_date', '<=', $invoice_date_to);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->buy_contract2_code) {
            $query->where('buy_contract2_code', 'like', "%".$request->buy_contract2_code."%");
        }

        if ($request->contract_code) {
            $query->where('buy_contract2_code', 'like', "%".$request->contract_code."%");
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    public static function getDataForShow($id)
    {
        $result = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->with([
                        'details' => function ($q1) {
                            $q1->with([
                                'order_request' => function ($q2) {
                                    $q2->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'customer'
                            ]);
                        },
                        'product',
                        'unit',
                        'units' => withUnits(),
                    ]);
                },
                'payments',
                'promotions.product', 'promotions.unit',
                'product_guarantees.product', 'product_guarantees.unit',
                'product_discrepancies.product', 'product_discrepancies.unit',
                'costs',
                'supplier',
                'currency',
                'employee_create' => withInfo()
            ])
            ->first();
        foreach ($result->promotions as $promotion) {
            $promotion->customs_declaration = (bool) $promotion->customs_declaration;
        }
        foreach ($result->product_guarantees as $product) {
            $product->customs_declaration = (bool) $product->customs_declaration;
        }
        foreach ($result->product_discrepancies as $product) {
            $product->customs_declaration = (bool) $product->customs_declaration;
        }
        return $result;
    }

    public function canEdit()
    {
        $products = $this->products;
        $product_guarantees = $this->product_guarantees;
        $product_discrepancies = $this->product_discrepancies;
        $promotions = $this->promotions;
        $_check_buyer = false;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();

        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($product_guarantees as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($product_discrepancies as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($promotions as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        return ($_check_buyer || auth()->user()->id == $this->created_by) && $this->status == Invoice2::DANG_TAO;
    }

    public function canCreateArrivedNotify2()
    {
        if ($this->status == self::DA_BAO_HANG_VE) return false;
        if (auth()->user()->can('Lập phiếu báo hàng về mua hàng nhập khẩu') && !$this->is_notified) return true;
        $products = $this->products;
        $product_guarantees = $this->product_guarantees;
        $product_discrepancies = $this->product_discrepancies;
        $promotions = $this->promotions;
        $_check_buyer = false;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();

        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($product_guarantees as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($product_discrepancies as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($promotions as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        if ($_check_buyer && !$this->is_notified) return true;
        return false;
    }

    public function canCustomDeclaration()
    {
        $products = $this->products;
        $product_guarantees = $this->product_guarantees;
        $product_discrepancies = $this->product_discrepancies;
        $promotions = $this->promotions;
        $_check_buyer = false;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();

        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($product_guarantees as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($product_discrepancies as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($promotions as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        if (($_check_buyer || auth()->user()->hasRole('Super Admin')) && $this->need_custom_declaration && auth()->user()->can('Lập tờ khai hải quan') && ($this->status == Invoice2::DANG_TAO || $this->status == Invoice2::DA_HUY_TO_KHAI)) return true;
        return false;
    }

    public function canOrderImportRequest()
    {
        $custom_declaration = CustomDeclaration::query()->where('invoice2_id', $this->id)->whereIn('status', [CustomDeclaration::DANG_TAO, CustomDeclaration::CHO_DUYET, CustomDeclaration::TACH_TO_KHAI])->first();
        if ($custom_declaration) return false;

        $products = $this->products;
        $product_guarantees = $this->product_guarantees;
        $product_discrepancies = $this->product_discrepancies;
        $promotions = $this->promotions;
        $_check_buyer = false;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();

        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($product_guarantees as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($product_discrepancies as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        foreach ($promotions as $product) {
            $product_key = $product->product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }

        if (($_check_buyer || auth()->user()->hasRole('Super Admin')) && (($this->status == Invoice2::DA_LAP_TO_KHAI && $this->need_custom_declaration) || ($this->status == Invoice2::DANG_TAO && !$this->need_custom_declaration))) return true;
        return false;
    }

    public function checkNeedCustomDeclaration()
    {
        $is_custom_declaration = false;
        if (count($this->products) > 0) $is_custom_declaration = true;
        foreach ($this->product_guarantees as $product) {
            if ($product->customs_declaration) $is_custom_declaration = true;
        }
        foreach ($this->product_discrepancies as $product) {
            if ($product->customs_declaration) $is_custom_declaration = true;
        }
        foreach ($this->promotions as $product) {
            if ($product->customs_declaration) $is_custom_declaration = true;
        }
        return $is_custom_declaration;
    }

    public function syncDetails($products)
    {
        $details = InvoiceProductDetail2::query()->where('invoice2_id', $this->id)
        ->with([
            'invoice2' => function ($q) {
                $q->with(['buy_contract2']);
            },
            'parent' => function ($q) {
                $q->with(['buy_contract_product2.purchase_invoice_product']);
            }
        ])->get();
        if (isset($details)) {
            foreach ($details as $detail) {
                // cập nhật số lượng đã invoice về hợp đồng
                if ($detail->buy_contract_detail2_id) {
                    $buy_contract_detail2 = BuyContractProductDetail2::query()->find($detail->buy_contract_detail2_id);
                    $buy_contract_detail2->invoice_qty -= $detail->qty;
                    $buy_contract_detail2->available_qty += $detail->qty;
                    $buy_contract_detail2->save();
                    $buy_contract_product2 = $buy_contract_detail2->parent;
                    $buy_contract_product2->invoice_qty -= $detail->qty;
                    $buy_contract_product2->available_qty += $detail->qty;
                    $buy_contract_product2->save();
                }

                $order_stock_contract = OrderStockProgress::query()->where('orderable_id', $buy_contract_detail2->order_request_detail2_id)->where('orderable_type', OrderRequestProductDetail2::class)
                    ->where('objectable_id', $detail->invoice2->buy_contract2->id)->where('objectable_type', BuyContract2::class)->first();
                if ($order_stock_contract) {
                    $order_stock_contract->qty += $detail->qty;
                    $order_stock_contract->save();
                }

                $order_stock_invoice = OrderStockProgress::query()->where('orderable_id', $buy_contract_detail2->order_request_detail2_id)->where('orderable_type', OrderRequestProductDetail2::class)
                    ->where('objectable_id', $this->id)->where('objectable_type', Invoice2::class)->first();
                if ($order_stock_invoice) {
                    $order_stock_invoice->qty -= $detail->qty;
                    $order_stock_invoice->save();
                }


                // lưu tồn kho đang về về phiếu yêu cầu đặt hàng gốc
                if ($detail->type == 2) {
                    $order_request_product = OrderRequestProduct2::query()->where('parent_id', $detail->order_request2_id)
                        ->where('product_id', $detail->product_id)->first();
                    if ($order_request_product) {
                        $order_stock_contract = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                            ->where('objectable_id', $detail->invoice2->buy_contract2->id)->where('objectable_type', BuyContract2::class)->first();
                        if ($order_stock_contract) {
                            $order_stock_contract->qty += $detail->qty;
                            $order_stock_contract->save();
                        }

                        $order_stock_invoice = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                            ->where('objectable_id', $this->id)->where('objectable_type', Invoice2::class)->first();
                        if ($order_stock_invoice) {
                            $order_stock_invoice->qty -= $detail->qty;
                            $order_stock_invoice->save();
                        }

                        $root_order_request_product = $order_request_product->root_order_request_product;
                        if ($root_order_request_product) {
                            $root_order_request_product->stock_incoming_contract += $detail->qty;
                            $root_order_request_product->stock_incoming_invoice -= $detail->qty;
                            $root_order_request_product->save();
                        }
                    } else {
                        $order_summary_product2 = OrderSummaryProduct2::query()->where('id', $detail->parent->buy_contract_product2->purchase_invoice_product->order_summary_product2_id)->first();
                        $order_stock_contract = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                        ->where('objectable_id', $detail->invoice2->buy_contract2_id)->where('objectable_type', BuyContract2::class)->first();
                        if ($order_stock_contract) {
                            $order_stock_contract->qty += $detail->qty;
                            $order_stock_contract->save();
                        }

                        $order_stock_invoice = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                        ->where('objectable_id', $this->id)->where('objectable_type', Invoice2::class)->first();
                        if ($order_stock_invoice) {
                            $order_stock_invoice->qty -= $detail->qty;
                            $order_stock_invoice->save();
                        }


                    }
                }

                $detail->delete();
            }
        }
        InvoiceProductDetail2::query()->where('invoice2_id', $this->id)->delete();
        InvoiceProduct2::query()->where('parent_id', $this->id)->delete();

        $json = new stdClass();
        $json->success = true;
        if (isset($products)) {
            foreach ($products as $p) {
                $object = new InvoiceProduct2();
                $request_product = Product::find($p['product_id']);
                $unit = Unit::find($p['unit_id']);
                $object->pi_number = $p['pi_number'];
                $object->pi_date = $p['pi_date'];
                $object->buy_contract_product2_id = $p['buy_contract_product2_id'];
                $object->product_id = $p['product_id'];
                $object->product_name = $request_product->english_name;
                $object->product_code = $request_product->code;
                $object->model_id = $request_product->model_id;
                $object->model_name = $request_product->model->name;
                $object->all_barcodes = $request_product->all_barcodes;
                $object->unit_id = $p['unit_id'];
                $object->unit_name = $unit->english_name;
                $object->brand_id = $request_product->brand_id;
                $object->brand_name = $request_product->brand->name;
                $object->manufacture_id = $request_product->manufacture_id;
                $object->manufacture_name = $request_product->manufacture->name;
                $object->origin_id = $request_product->origin_id;
                $object->origin_name = $request_product->origin->name;
                $object->qty = $p['qty'];
                $object->total_amount = $p['total_amount'];
                $object->parent_id = $this->id;
                $object->save();

                foreach ($p['details'] as $d) {
                    if ($d['buy_contract_detail2_id']) {
                        $buy_contract2_detail = BuyContractProductDetail2::query()->where('id', $d['buy_contract_detail2_id'])->firstOrFail();
                        if ($buy_contract2_detail->available_qty < $d['qty']) {
                            $json->success = false;
                            $json->message = 'Có số lượng Invoice không hợp lệ';
                        }
                    }

                    $detail = new InvoiceProductDetail2();
                    $detail->parent_id = $object->id;
                    $detail->invoice2_id = $this->id;
                    $detail->buy_contract_detail2_id = $d['buy_contract_detail2_id'];
                    $detail->order_request_detail2_id = $buy_contract2_detail->order_request_detail2_id;
                    $detail->order_request2_id = $d['order_request2_id'] ?? null;
                    $detail->customer_name = $d['customer_name'];
                    $detail->customer_id = $d['customer_id'];
                    $detail->qty = $d['qty'];
                    $detail->price = $d['price'];
                    $detail->amount = $d['qty'] * $d['price'];
                    $detail->type = $d['type'];
                    $detail->date_needed = $d['date_needed'] ?? null;
                    $detail->request_note = $d['request_note'] ?? null;
                    $detail->product_id = $object->product_id;
                    $detail->unit_id = $object->unit_id;
                    $detail->annex_addition_code = $d['annex_addition_code'] ?? null;
                    $detail->save();

                    // cập nhật số lượng đã invoice về hợp đồng
                    if ($detail->buy_contract_detail2_id) {
                        $buy_contract_detail2 = BuyContractProductDetail2::query()->find($detail->buy_contract_detail2_id);
                        $buy_contract_detail2->invoice_qty += $d['qty'];
                        $buy_contract_detail2->available_qty -= $d['qty'];
                        $buy_contract_detail2->save();

                        $buy_contract_product2 = $buy_contract_detail2->parent;
                        $buy_contract_product2->invoice_qty += $d['qty'];
                        $buy_contract_product2->available_qty -= $d['qty'];
                        $buy_contract_product2->save();
                    }


                    // lưu ngày giao hàng về thực tế
                    $order_request_detail = $buy_contract_detail2->order_request_detail2;
                    if ($order_request_detail) {

                        $order_stock_contract = OrderStockProgress::query()->where('orderable_id', $order_request_detail->id)->where('orderable_type', OrderRequestProductDetail2::class)
                        ->where('objectable_id', $detail->invoice2->buy_contract2->id)->where('objectable_type', BuyContract2::class)->first();
                        if ($order_stock_contract) {
                            $order_stock_contract->qty -= $detail->qty;
                            $order_stock_contract->save();
                        }


                        $order_stock_invoice = OrderStockProgress::query()->where('orderable_id', $order_request_detail->id)->where('orderable_type', OrderRequestProductDetail2::class)
                            ->where('objectable_id', $this->id)->where('objectable_type', Invoice2::class)->first();
                        if ($order_stock_invoice) {
                            $order_stock_invoice->qty += $detail->qty;
                            $order_stock_invoice->save();
                        } else {
                            OrderStockProgress::create([
                                'orderable_id' => $order_request_detail->id,
                                'orderable_type' => OrderRequestProductDetail2::class,
                                'product_id' => $order_request_detail->parent->product_id,
                                'qty' => $detail->qty,
                                'objectable_id' => $this->id,
                                'objectable_type' => Invoice2::class,
                                'expected_time' => $order_stock_contract->expected_time ?? ''
                            ]);
                        }


                        $root_order_request_detail = $order_request_detail->root_detail;
                        $root_order_request_detail->delivery_expected_time_real = $this->actual_delivery_date;
                        $root_order_request_detail->slow_reason = $this->slow_reason;
                        $root_order_request_detail->save();
                    }

                    // lưu tồn kho đang về về phiếu yêu cầu đặt hàng gốc
                    if ($detail->type == 2) {
                        $order_request_product = OrderRequestProduct2::query()->where('parent_id', $detail->order_request2_id)
                            ->where('product_id', $detail->product_id)->first();
                        if ($order_request_product) {

                            $order_stock_contract = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                            ->where('objectable_id', $detail->invoice2->buy_contract2->id)->where('objectable_type', BuyContract2::class)->first();
                            if ($order_stock_contract) {
                                $order_stock_contract->qty -= $detail->qty;
                                $order_stock_contract->save();
                            }


                            $order_stock_invoice = OrderStockProgress::query()->where('orderable_id', $order_request_product->id)->where('orderable_type', OrderRequestProduct2::class)
                                ->where('objectable_id', $this->id)->where('objectable_type', Invoice2::class)->first();
                            if ($order_stock_invoice) {
                                $order_stock_invoice->qty += $detail->qty;
                                $order_stock_invoice->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_request_product->id,
                                    'orderable_type' => OrderRequestProduct2::class,
                                    'product_id' => $order_request_product->product_id,
                                    'qty' => $detail->qty,
                                    'objectable_id' => $this->id,
                                    'objectable_type' => Invoice2::class,
                                    'expected_time' => $order_stock_contract->expected_time ?? ''
                                ]);
                            }


                            $root_order_request_product = $order_request_product->root_order_request_product;
                            if ($root_order_request_product) {
                                $root_order_request_product->stock_incoming_contract -= $detail->qty;
                                $root_order_request_product->stock_incoming_invoice += $detail->qty;
                                $root_order_request_product->save();
                            }

                        } else {
                            $order_summary_product2 = OrderSummaryProduct2::query()->where('id', $detail->parent->buy_contract_product2->purchase_invoice_product->order_summary_product2_id)->first();
                            $order_stock_contract = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                            ->where('objectable_id', $detail->invoice2->buy_contract2_id)->where('objectable_type', BuyContract2::class)->first();
                            if ($order_stock_contract) {
                                $order_stock_contract->qty -= $detail->qty;
                                $order_stock_contract->save();
                            }

                            $order_stock_invoice = OrderStockProgress::query()->where('orderable_id', $order_summary_product2->id)->where('orderable_type', OrderSummaryProduct2::class)
                            ->where('objectable_id', $this->id)->where('objectable_type', Invoice2::class)->first();
                            if ($order_stock_invoice) {
                                $order_stock_invoice->qty += $detail->qty;
                                $order_stock_invoice->save();
                            } else {
                                OrderStockProgress::create([
                                    'orderable_id' => $order_summary_product2->id,
                                    'orderable_type' => OrderSummaryProduct2::class,
                                    'product_id' => $order_summary_product2->product_id,
                                    'qty' => $detail->qty,
                                    'objectable_id' => $this->id,
                                    'objectable_type' => Invoice2::class,
                                    'expected_time' => $order_stock_contract->expected_time ?? ''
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

    public function syncShippings($shippings)
    {
        InvoiceShipping2::where('invoice2_id', $this->id)->delete();
        if ($shippings) {
            foreach ($shippings as $e) {
                $item = new InvoiceShipping2();
                $item->invoice2_id = $this->id;
                $item->condition_id = $e['condition_id'];
                $item->address = $e['address'];
                $item->start_port_id = $e['start_port_id'];
                $item->end_port_id = $e['end_port_id'];
                $item->delivery_expected_time = $e['delivery_expected_time'];
                $item->expected_port = $e['expected_port'];
                $item->expected_time = $e['expected_time'];
                $item->method = $e['method'];
                $item->save();
            }
        }
    }

    public function syncCosts($costs)
    {
        InvoiceCost2::where('invoice2_id', $this->id)->delete();
        if ($costs) {
            foreach ($costs as $c) {
                $cost = new InvoiceCost2();
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NCC_QUOC_TE)->firstOrFail();
                $cost->invoice2_id = $this->id;
                $cost->cost_id = $c['cost_id'];
                $cost->name = $cost_obj->name;
                $cost->value = $c['value'];
                $cost->annex_addition_json = $c['annex_addition_json'];

                $cost->save();
            }
        }
    }

    public function syncPayments($payments)
    {
        InvoicePayment2::where('invoice2_id', $this->id)->delete();
        if ($payments) {
            foreach ($payments as $index => $p) {
                $payment = new InvoicePayment2();
                $payment->index = $index + 1;
                $payment->invoice2_id = $this->id;
                $payment->percent = $p['percent'];
                $payment->amount = $p['amount'];
                $payment->payment_method = $p['payment_method'];
                $payment->payment_time = $p['payment_time'];
                $payment->note = isset($p['note']) ? $p['note'] : null;
                $payment->save();
            }
        }
    }

    public function syncPromotions($promotions)
    {
        Invoice2Promotion::where('invoice2_id', $this->id)->delete();
        if ($promotions) {
            foreach ($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new Invoice2Promotion();
                $p->invoice2_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->price = $pro['price'];
                $p->price_after_discount = $pro['price_after_discount'];
                $p->amount = $p->qty * $p->price;
                $p->amount_after_discount = $p->qty * $p->price_after_discount;
                $p->customs_declaration = $pro['customs_declaration'];
                $p->annex_addition_json = $pro['annex_addition_json'];

                $p->delivery_expected_time = $pro['delivery_expected_time'] ?? null;
                $p->expected_time = $pro['expected_time'] ?? null;
                $p->expected_port = $pro['expected_port'] ?? null;
                $p->method = $pro['method'] ?? null;
                $p->guarantee = $pro['guarantee'] ?? null;
                $p->group_end_port_id = $pro['group_end_port_id'] ?? null;
                $p->pi_number = $pro['pi_number'] ?? null;
                $p->pi_date = $pro['pi_date'] ?? null;
                $p->pi_promotion_id = $pro['pi_promotion_id'] ?? null;
                $p->buy_contract_promotion_id = $pro['buy_contract_promotion_id'] ?? null;
                $p->save();

                // cập nhật số lượng invoice về hợp đồng
                $object = BuyContract2Promotion::query()->where('id', $p->buy_contract_promotion_id)->first();
                if ($object) {
                    $object->invoice_qty = $p->qty;
                    $object->save();
                }
            }
        }
    }

    public function syncProductGuarantees($product_guarantees)
    {
        Invoice2ProductGuarantee::where('invoice2_id', $this->id)->delete();
        if ($product_guarantees) {
            foreach ($product_guarantees as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new Invoice2ProductGuarantee();
                $p->invoice2_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->price = $pro['price'];
                $p->price_after_discount = $pro['price_after_discount'];
                $p->amount = $p->qty * $p->price;
                $p->amount_after_discount = $p->qty * $p->price_after_discount;
                $p->customs_declaration = $pro['customs_declaration'];
                $p->annex_addition_json = $pro['annex_addition_json'];

                $p->delivery_expected_time = $pro['delivery_expected_time'] ?? null;
                $p->expected_time = $pro['expected_time'] ?? null;
                $p->expected_port = $pro['expected_port'] ?? null;
                $p->method = $pro['method'] ?? null;
                $p->guarantee = $pro['guarantee'] ?? null;
                $p->group_end_port_id = $pro['group_end_port_id'] ?? null;
                $p->firm_warranty_confirm_item_id = $pro['firm_warranty_confirm_item_id'] ?? null;
                $p->buy_contract_guarantee_id = $pro['buy_contract_guarantee_id'] ?? null;
                $p->save();

                // cập nhật số lượng invoice về hợp đồng
                $object = BuyContract2ProductGuarantee::query()->where('id', $p->buy_contract_guarantee_id)->first();
                if ($object) {
                    $object->invoice_qty = $p->qty;
                    $object->save();
                }
            }
        }
    }

    public function syncProductDiscrepancies($product_discrepancies)
    {
        Invoice2ProductDiscrepancy::where('invoice2_id', $this->id)->delete();
        if ($product_discrepancies) {
            foreach ($product_discrepancies as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new Invoice2ProductDiscrepancy();
                $p->invoice2_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name ?? $unit->name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->price = $pro['price'];
                $p->price_after_discount = $pro['price_after_discount'];
                $p->amount = $p->qty * $p->price;
                $p->amount_after_discount = $p->qty * $p->price_after_discount;
                $p->customs_declaration = $pro['customs_declaration'];
                $p->annex_addition_json = $pro['annex_addition_json'];

                $p->delivery_expected_time = $pro['delivery_expected_time'] ?? null;
                $p->expected_time = $pro['expected_time'] ?? null;
                $p->expected_port = $pro['expected_port'] ?? null;
                $p->method = $pro['method'] ?? null;
                $p->guarantee = $pro['guarantee'] ?? null;
                $p->group_end_port_id = $pro['group_end_port_id'] ?? null;
                $p->idhipp_id = $pro['idhipp_id'] ?? null;
                $p->buy_contract_discrepancy_id = $pro['buy_contract_discrepancy_id'] ?? null;
                $p->save();

                // cập nhật số lượng invoice về hợp đồng
                $object = BuyContract2ProductDiscrepancy::query()->where('id', $p->buy_contract_discrepancy_id)->first();
                if ($object) {
                    $object->invoice_qty = $p->qty;
                    $object->save();
                }
            }
        }
    }

    public static function getDataForImport($id)
    {
        $invoice2 = self::getDataForShow($id);

        $custom_declarations = CustomDeclaration::query()->where('invoice2_id', $id)->with([
            'products' => function ($q) {
                $q->with([
                    'details',
                    'purchase_invoice'
                ]);
            },
            'foreign_costs'
        ])->where('status', CustomDeclaration::DA_DUYET)->get();

        $custom_declaration_root = CustomDeclaration::query()->where('invoice2_id', $id)->where('type', CustomDeclaration::PHIEU_GOC)
            ->with(['products.details', 'foreign_costs'])->where('status', CustomDeclaration::DA_DUYET)->first();

        $invoice2->custom_declarations = $custom_declarations;
        $invoice2->custom_declaration_root = $custom_declaration_root;
        return $invoice2;
    }
}
