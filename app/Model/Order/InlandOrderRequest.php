<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Model\Common\Company;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use \Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InlandOrderRequest extends BaseModel
{
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->department_id = auth()->user()->info->department_id;
                $model->part_id = auth()->user()->info->part_id;
                $model->save();
            }

        });
    }

	public const DA_DUYET = 1;
	public const CHO_DUYET = 2;
	public const DANG_TAO = 3;
	public const CHO_TP_DUYET = 6;
    public const DA_HUY = 0;
    public const DANG_LAP_HOP_DONG = 4;
    public const DA_LAP_HOP_DONG = 5;

    public function buyers() {
        return $this->hasMany('App\Model\Order\InlandOrderRequestProductBuyerGroup', 'parent_id', 'id');
    }

    public function products() {
        return $this->hasMany('App\Model\Order\InlandOrderRequestProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function department_approver() {
        return $this->belongsTo('App\Employee', 'department_approver_id', 'id');
    }

    public function contract_creator() {
        return $this->belongsTo('App\Employee', 'contract_creator_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'department_approver' => withInfo(),
                'products' => function($q) {
                    $q->with(['customers']);
                }
            ])
            ->first();
		$products = [];
		foreach($object->products as $product) {
			array_push($products, $product->getDataForEdit());
		}
		$result = $object->toArray();
		$result['products'] = $products;
		return $result;
    }

    public static function getDataForShow($id) {
        $order = self::findOrFail($id);
        if ($order->status == 1) {
            return self::where('id', $id)
                ->with([
                    'department_approver' => withInfo(),
                    'approver' => withInfo(),
                    'products' => function($q) {
                        $q->with([
                            'customers',
                        ]);
                    },
                    'buyers' => function($q) {
                        $q->with([
                            'products' => function($q1) {
                                $q1->with(['product']);
                            },
                            'buyer' => withInfo(),
                            'inland_buy_contracts' => function($q1) {
                                $q1->select(['inland_buy_contracts.id', 'code']);
                            }
                        ]);
                    },
                    'employee_create' => withInfo(true),
                ])
                ->first();
        } else {
            $object = self::where('id', $id)
                ->with([
                    'department_approver' => withInfo(),
                    'products' => function($q) {
                        $q->with([
                            'customers',
                        ]);
                    },
                    'employee_create' => withInfo(true),
                ])
                ->first()
                ->toArray();
            for ($i = 0; $i < count($object['products']); $i++) {
                $p = Product::findOrFail($object['products'][$i]['product_id']);
                $object['products'][$i]['units'] = $p->units_info;
                $object['products'][$i]['product_note'] = $p->note;
            }
            return $object;
        }
    }

    public static function searchByFilter($request) {
        $result = self::select([
            'id',
            'created_at',
            'code',
            'created_by',
            'status',
            'approver_id',
            'department_approver_id',
            'approved_time',
            'company_id',
            'department_id',
            'received_time',
        ])->with([
            'employee_create'=> withInfo(true),
            'department_approver'=> withInfo(),
            'approver'=> withInfo(),
            'buyers' => function($q) {
                $q->with([
                    'products' => function($q1) {
                        $q1->with(['product']);
                    },
                    'buyer' => withInfo(),
                    'inland_buy_contracts' => function($q1) {
                        $q1->select(['inland_buy_contracts.id', 'code']);
                    }
                ]);
            },
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Kiểm soát yêu cầu đặt hàng ngoài')) {
            $result = $result->where('status', 2);
        } else if ($request->type == 'department_approve' && Auth::user()->can('Duyệt yêu cầu đặt hàng ngoài')) {
            $department_ids =  EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
            $result = $result->where('status', 6)->whereIn('department_id', $department_ids);

        } else if ($request->type == 'all') {
            if (auth()->user()->can('Xem đặt hàng mua ngoài theo tổng công ty')) {
            } else if (auth()->user()->can('Xem đặt hàng mua ngoài theo công ty')) {
                $result = $result->whereIn('created_by', Company::getMembers(auth()->user()->info->company_id));
            } else if (auth()->user()->can('Xem đặt hàng mua ngoài theo phòng ban')) {
                $result = $result->whereIn('created_by', Department::getMembers(auth()->user()->info->department_id));
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else {
            if (empty($request->created_by)) {
                $result = $result->where('created_by', Auth::user()->id);
            }
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $result = $result->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->company)) {
            $result = $result->whereIn('created_by', Company::getMembers($request->company));
        }

        if (!empty($request->approver_id)) {
            $result = $result->where('approver_id', $request->approver_id);
        }

        if (!empty($request->product)) {
            $ids = InlandOrderRequestProduct::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->customer_id)) {
            $ids = InlandOrderRequestProductDetail::where('customer_id', $request->customer_id)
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

    public static function reportForBuyerSearchData($request) {
        $inland_request = self::fromSub(function($query) use ($request) {
            $query->select([
                'i.id',
                'i.created_at',
                'i.code',
                'i.created_by',
                'i.approver_id',
                'i.approved_time',
                'e.d_code as d_code',
                'e.d_name as d_name',
                'e.fullname as e_fullname',
                'e.code as e_code',
                'ap.fullname as ap_fullname',
                'ap.code as ap_code',
                'p.product_name as p_name',
                'p.code as p_code',
                'p.qty as p_qty',
                'p.price as p_price',
                'p.supplier_price as p_supplier_price',
                'p.suggest_price as p_suggest_price',
                DB::raw('(p.suggest_price * p.qty) as total_suggest_price'),
                DB::raw('(p.supplier_price * p.qty) as total_supplier_price'),
                DB::raw('((p.suggest_price * p.qty) - (p.supplier_price * p.qty)) as diff_price'),
                DB::raw('1 as type')
            ])->from('inland_order_requests as i')
            ->join('inland_order_request_products as p', 'p.parent_id', '=', 'i.id')
            ->leftjoin(DB::raw('(Select employees.id, employee_infos.fullname, employee_infos.code, departments.code as d_code, departments.name as d_name, departments.id as d_id from employees join employee_infos on employee_infos.id = employees.employee_info_id join departments on employee_infos.department_id = departments.id) as e'), 'e.id', '=', 'i.created_by')
            ->leftjoin(DB::raw('(Select employees.id, employee_infos.fullname, employee_infos.code from employees join employee_infos on employee_infos.id = employees.employee_info_id) as ap'), 'ap.id', '=', 'i.approver_id')
            ->whereIn('i.status', [1, 4, 5]);
            if (!empty($request->order_code)) {
                $query->where('i.code', 'like', '%'.$request->order_code.'%');
            }

            if (!empty($request->created_by_id)) {
                $query->where('i.created_by', $request->created_by_id);
            }

            if (!empty($request->department_id)) {
                $query->where('e.d_id', $request->department_id);
            }

            if (!empty($request->aprrove_id)) {
                $query->whereIn('i.approver_id', $request->aprrove_id);
            }

            if (!empty($request->product_id)) {
                $query->where('p.product_id', $request->product_id);
            }


            if (!empty($request->from_date)) {
                $query->where('i.approved_time', '>=', $request->from_date);
            }

            if (!empty($request->to_date)) {
                $query->where('i.approved_time', '<', addDay($request->to_date));
            }
            $sortColumn = $request->sortColumn ?? 'approved_time';
            $order = $request->sortOrder ?? 'DESC';
            $query->orderBy($sortColumn, $order);
        }, 'sub');

            $purchase_invoices = InlandPurchaseInvoiceProductDeliveryCustomer::fromSub(function($query) use ($request) {
                $query->select([
                    'iv.id',
                    'iv.send_approve_time as created_at',
                    'iv.pi_number as code',
                    'iv.created_by',
                    'iv.approver_id',
                    'iv.approved_time',
                    'e.d_code as d_code',
                    'e.d_name as d_name',
                    'e.fullname as e_fullname',
                    'e.code as e_code',
                    'ap.fullname as ap_fullname',
                    'ap.code as ap_code',
                    'ivp.product_name as p_name',
                    'ivp.product_code as p_code',
                    'prc.total_qty as p_qty',
                    'ivd.price as p_price',
                    'ivd.price_after_discount as p_supplier_price',
                    'ivd.price_after_discount_suggest as p_suggest_price',
                    DB::raw('(ivd.amount_after_discount_suggest) as total_suggest_price'),
                    DB::raw('(ivd.amount_after_discount) as total_supplier_price'),
                    DB::raw('(ivd.amount_after_discount_suggest - ivd.amount_after_discount) as diff_price'),
                    DB::raw('2 as type')
                ])->from(DB::raw('(SELECT inland_purchase_invoice_id, inland_pi_product_id, inland_pi_product_delivery_id, SUM(qty) AS total_qty FROM inland_purchase_invoice_product_delivery_customers
                GROUP BY inland_purchase_invoice_id, inland_pi_product_id, inland_pi_product_delivery_id) as prc'))
                ->join('inland_purchase_invoices as iv', 'iv.id', '=', 'prc.inland_purchase_invoice_id')
                ->join('inland_purchase_invoice_products as ivp', 'ivp.id', '=', 'prc.inland_pi_product_id')
                ->join('inland_purchase_invoice_product_deliveries as ivd', 'ivd.id', '=', 'prc.inland_pi_product_delivery_id')
                ->leftjoin(DB::raw('(Select employees.id, employee_infos.fullname, employee_infos.code, departments.code as d_code, departments.name as d_name, departments.id as d_id from employees join employee_infos on employee_infos.id = employees.employee_info_id join departments on employee_infos.department_id = departments.id) as e'), 'e.id', '=', 'iv.created_by')
                ->leftjoin(DB::raw('(Select employees.id, employee_infos.fullname, employee_infos.code from employees join employee_infos on employee_infos.id = employees.employee_info_id) as ap'), 'ap.id', '=', 'iv.approver_id')
                ->where('iv.status', 1);

                if (!empty($request->order_code)) {
                    $query->where('iv.pi_number', 'like', '%'.$request->order_code.'%');
                }

                if (!empty($request->created_by_id)) {
                    $query->where('iv.created_by', $request->created_by_id);
                }

                if (!empty($request->department_id)) {
                    $query->where('e.d_id', $request->department_id);
                }

                if (!empty($request->aprrove_id)) {
                    $query->whereIn('iv.approver_id', $request->aprrove_id);
                }

                if (!empty($request->from_date)) {
                    $query->where('iv.approved_time', '>=', $request->from_date);
                }

                if (!empty($request->to_date)) {
                    $query->where('iv.approved_time', '<', addDay($request->to_date));
                }

                if (!empty($request->product_id)) {
                    $query->where('ivp.product_id', $request->product_id);
                }

                $sortColumn = $request->sortColumn ?? 'approved_time';
                $order = $request->sortOrder ?? 'DESC';
                $query->orderBy($sortColumn, $order);
            }, 'sub1');
        $sortColumn = $request->sortColumn ?? 'approved_time';
        $order = $request->sortOrder ?? 'DESC';
        $results = $inland_request->union($purchase_invoices)
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->orderBy('id', 'desc')
            ->orderBy('p_code', 'desc');

        return $results;
    }

    public static function reportForBuyerRequestSearchData($request) {
        $inland_request = self::fromSub(function($query) use ($request) {
            $query->select([
                'i.id',
                'i.created_at',
                'i.code',
                'i.created_by',
                'i.approver_id',
                'i.approved_time',
                'e.d_code as d_code',
                'e.d_name as d_name',
                'e.fullname as e_fullname',
                'e.code as e_code',
                'ap.fullname as ap_fullname',
                'ap.code as ap_code',
                'p.total_qty as p_qty',
                'p.total_supplier_price as p_supplier_price',
                'p.total_suggest_price as p_suggest_price',
                DB::raw('(p.sum_total_suggest_price) as total_suggest_price'),
                DB::raw('(p.sum_total_supplier_price) as total_supplier_price'),
                DB::raw('((p.sum_total_suggest_price) - (p.sum_total_supplier_price)) as diff_price'),
                DB::raw('1 as type')
            ])->from('inland_order_requests as i')
            ->join(DB::raw('(Select parent_id, sum(qty) as total_qty, sum(supplier_price) as total_supplier_price, sum(suggest_price) as total_suggest_price, sum(supplier_price * qty) as sum_total_supplier_price, sum(suggest_price * qty) as sum_total_suggest_price from inland_order_request_products group by parent_id) as p'), 'p.parent_id', '=', 'i.id')
            ->leftjoin(DB::raw('(Select employees.id, employee_infos.fullname, employee_infos.code, departments.code as d_code, departments.name as d_name, departments.id as d_id from employees join employee_infos on employee_infos.id = employees.employee_info_id join departments on employee_infos.department_id = departments.id) as e'), 'e.id', '=', 'i.created_by')
            ->leftjoin(DB::raw('(Select employees.id, employee_infos.fullname, employee_infos.code from employees join employee_infos on employee_infos.id = employees.employee_info_id) as ap'), 'ap.id', '=', 'i.approver_id')
            ->whereIn('i.status', [1, 4, 5]);
            if (!empty($request->order_code)) {
                $query->where('i.code', 'like', '%'.$request->order_code.'%');
            }

            if (!empty($request->created_by_id)) {
                $query->where('i.created_by', $request->created_by_id);
            }

            if (!empty($request->department_id)) {
                $query->where('e.d_id', $request->department_id);
            }

            if (!empty($request->aprrove_id)) {
                $query->whereIn('i.approver_id', $request->aprrove_id);
            }

            if (!empty($request->from_date)) {
                $query->where('i.approved_time', '>=', $request->from_date);
            }

            if (!empty($request->to_date)) {
                $query->where('i.approved_time', '<', addDay($request->to_date));
            }
            $sortColumn = $request->sortColumn ?? 'approved_time';
            $order = $request->sortOrder ?? 'DESC';
            $query->orderBy($sortColumn, $order);
        }, 'sub');

            $purchase_invoices = InlandPurchaseInvoice::fromSub(function($query) use ($request) {
                $query->select([
                    'iv.id',
                    'iv.send_approve_time as created_at',
                    'iv.pi_number as code',
                    'iv.created_by',
                    'iv.approver_id',
                    'iv.approved_time',
                    'e.d_code as d_code',
                    'e.d_name as d_name',
                    'e.fullname as e_fullname',
                    'e.code as e_code',
                    'ap.fullname as ap_fullname',
                    'ap.code as ap_code',
                    'ivd.total_qty as p_qty',
                    'ivd.total_supplier_price as p_supplier_price',
                    'ivd.total_suggest_price as p_suggest_price',
                    DB::raw('(ivd.sum_total_suggest_price) as total_suggest_price'),
                    DB::raw('(ivd.sum_total_supplier_price) as total_supplier_price'),
                    DB::raw('((ivd.sum_total_suggest_price) - (ivd.sum_total_supplier_price)) as diff_price'),
                    DB::raw('2 as type')
                ])->from('inland_purchase_invoices as iv')
                ->join(DB::raw('(Select inland_purchase_invoice_id, sum(qty) as total_qty, sum(price_after_discount) as total_supplier_price, sum(price_after_discount_suggest) as total_suggest_price, sum(amount_after_discount) as sum_total_supplier_price, sum(amount_after_discount_suggest) as sum_total_suggest_price from inland_purchase_invoice_product_deliveries group by inland_purchase_invoice_id) as ivd'), 'ivd.inland_purchase_invoice_id', '=', 'iv.id')
                ->leftjoin(DB::raw('(Select employees.id, employee_infos.fullname, employee_infos.code, departments.code as d_code, departments.name as d_name, departments.id as d_id from employees join employee_infos on employee_infos.id = employees.employee_info_id join departments on employee_infos.department_id = departments.id) as e'), 'e.id', '=', 'iv.created_by')
                ->leftjoin(DB::raw('(Select employees.id, employee_infos.fullname, employee_infos.code from employees join employee_infos on employee_infos.id = employees.employee_info_id) as ap'), 'ap.id', '=', 'iv.approver_id')
                ->where('iv.status', 1);

                if (!empty($request->order_code)) {
                    $query->where('iv.pi_number', 'like', '%'.$request->order_code.'%');
                }

                if (!empty($request->created_by_id)) {
                    $query->where('iv.created_by', $request->created_by_id);
                }

                if (!empty($request->department_id)) {
                    $query->where('e.d_id', $request->department_id);
                }

                if (!empty($request->aprrove_id)) {
                    $query->whereIn('iv.approver_id', $request->aprrove_id);
                }

                if (!empty($request->from_date)) {
                    $query->where('iv.approved_time', '>=', $request->from_date);
                }

                if (!empty($request->to_date)) {
                    $query->where('iv.approved_time', '<', addDay($request->to_date));
                }
                $sortColumn = $request->sortColumn ?? 'approved_time';
                $order = $request->sortOrder ?? 'DESC';
                $query->orderBy($sortColumn, $order);
            }, 'sub1');
        $sortColumn = $request->sortColumn ?? 'approved_time';
        $order = $request->sortOrder ?? 'DESC';
        $results = $inland_request->union($purchase_invoices)
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->orderBy('id', 'desc');

        return $results;
    }

    public static function searchForInlandContract($request) {
        $result = InlandOrderRequestProductBuyerGroup::from('inland_order_request_product_buyer_groups as b')
            ->join('inland_order_requests as r', 'b.parent_id', '=', 'r.id')
            ->join('employees as e', 'r.created_by', '=', 'e.id')
            ->join('employee_infos as i', 'e.employee_info_id', '=', 'i.id')
            ->where('b.buyer_id', $request->buyer_id)
            ->select(['b.*', 'r.code', 'i.fullname']);

        if (!empty($request->code)) {
            $result = $result->where('r.code', 'like', '%'.$request->code.'%');
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('r.created_at', 'DESC');
        }

        return $result;
    }

    public function syncProducts($products) {
        $product_ids = InlandOrderRequestProduct::where('parent_id', $this->id)->pluck('id')->toArray();
        InlandOrderRequestProductDetail::whereIn('parent_id', $product_ids)->delete();
        InlandOrderRequestProductBuyer::whereIn('request_product_id', $product_ids)->delete();
        InlandOrderRequestProductBuyerGroup::where('parent_id', $this->id)->delete();
        InlandOrderRequestProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $order_product = new InlandOrderRequestProduct();
            $order_product->product_id = $p['product_id'];
            $order_product->note = $p['note'];
            $order_product->suggest_price = $p['suggest_price'];
            $order_product->supplier_price = $p['suggest_price'];
            $order_product->vat_percent = $p['vat_percent'];
            $order_product->product_name = $product->name;
            $order_product->model_name = $product->model->name;
            $order_product->model_id = $product->model_id;
            $order_product->unit_id = $unit->id;
            $order_product->unit_name = $unit->name;
            $order_product->code = $product->code;
            $order_product->manufacture_id = $product->manufacture_id;
            $order_product->manufacture_name = $product->manufacture->name;
            $order_product->price = Product::getPriceByUnitAndType($order_product->product_id, $order_product->unit_id, 1)->price;
            $order_product->parent_id = $this->id;
            $order_product->qty = 0;
            $order_product->save();
            $qty = 0;
            foreach ($p['details'] as $detail) {
                $customer = Customer::findOrFail($detail['customer_id']);
                $d = new InlandOrderRequestProductDetail();
                $d->customer_id = $detail['customer_id'];
                $d->customer_name = $customer->fullname;
                $d->qty = $detail['qty'];
                $d->allocated_qty = 0;
                $d->date_needed = $detail['date_needed'];
                $d->note = $detail['note'];
                $d->parent_id = $order_product->id;
                $d->save();
                $qty += $d->qty;
            }
            $order_product->qty = $qty;
            $order_product->save();
        }
    }

    public function generateCode() {
        $this->code = "PDHTN-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status == 6 && Auth::user()->can('Duyệt yêu cầu đặt hàng ngoài')) return true;
        if ($this->status == 2 && Auth::user()->can('Kiểm soát yêu cầu đặt hàng ngoài')) return true;
        if ($this->status == 1 && InlandOrderRequestProductBuyerGroup::where('parent_id', $this->id)->where('buyer_id', Auth::user()->id)->first()) return true;
        if (auth()->user()->can('Xem đặt hàng mua ngoài theo tổng công ty')) {
            return true;
        } else if (auth()->user()->can('Xem đặt hàng mua ngoài theo công ty')) {
            $idEmployee = Company::getMembers(auth()->user()->info->company_id);
            if (in_array($this->created_by, $idEmployee)) {
                return true;
            }
        } else if (auth()->user()->can('Xem đặt hàng mua ngoài theo phòng ban')) {
            $idEmployee = Department::getMembers(auth()->user()->info->department_id);
            if (in_array($this->created_by, $idEmployee)) {
                return true;
            }
        }
        return false;
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->can('Kiểm soát yêu cầu đặt hàng ngoài');
    }

    public function canDepartmentApprove() {
        if ($this->status == 6 && Auth::user()->can('Duyệt yêu cầu đặt hàng ngoài')) return true;
        return false;
    }

    public function canContract() {
        if ($this->buyers) {
            return ($this->status == 1 || $this->status == 4 || $this->status == 5) && Auth::user()->id == $this->buyers[0]->buyer_id && !$this->buyers[0]->is_finished;
        }
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canBackApproved() {
        $flag = false;
        if ($this->status == 1 && $this->created_by == Auth::user()->id) {
            $flag = true;
        }
        if ($this->buyers) {
            if (($this->buyers[0] ?? '') && $this->buyers[0]->is_finished) {
                $flag = false;
            }
        }
        return $flag;
    }

    public function canDelete() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canCancel() {
        return $this->status != 3;
    }

    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::YCDH_TRONG_NUOC)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['GHI_CHU'] = $this->note;
        $result['GHI_CHU_DUYET'] = $this->approver_comment;
        $result['KS'] = $this->approver ? $this->approver->fullname : '';
        $result['KS_KY'] = $this->status == 1 ? 'Đã ký' : '';
        $result['TBP'] = $this->department_approver ? $this->department_approver->fullname : '';
        $result['TBP_KY'] = ($this->status == 1 || $this->status == 2) ? 'Đã ký' : '';
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" rowspan="'.$product->row_span.'">'.($index + 1).'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'">'.
                $product->product_name.'<br>'.
                'Mã: '.$product->code.'<br>'.
                'Ghi chú: '.($product->note ? $product->note : '______').
            '</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.($product->supplier ? $product->supplier->fullname : '').'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.($product->unit_name).'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top; text-align: right">'.formatCurrency($product->suggest_price).'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top; text-align: right">'
                .(in_array($this->status, [1,4,5]) ? formatCurrency($product->supplier_price) : 'Chưa duyệt').
            '</td>';
            $data = $data.'<td>'.$product->customers[0]->customer_name.'</td>';
            $data = $data.'<td>'.formatCurrency($product->customers[0]->qty).'</td>';
            $data = $data.'<td>'.Carbon::parse($product->customers[0]->date_needed)->format('d/m/Y').'</td>';
            $data = $data.'<td>'.$product->customers[0]->note.'</td>';
            $data = $data.'</tr>';

            for ($i = 1; $i < count($product->customers); $i++) {
                $c = $product->customers[$i];
                $data = $data.'<tr>';
                $data = $data.'<td>'.$c->customer_name.'</td>';
                $data = $data.'<td>'.formatCurrency($c->qty).'</td>';
                $data = $data.'<td>'.Carbon::parse($c->date_needed)->format('d/m/Y').'</td>';
                $data = $data.'<td>'.$c->note.'</td>';
                $data = $data.'</tr>';
            }
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; width: 200px" rowspan="2"><b>Hàng hóa</b></td>
                    <td style="text-align: center" rowspan="2"><b>Nhà cung cấp</b></td>
                    <td style="text-align: center" rowspan="2"><b>ĐVT</b></td>
                    <td style="text-align: center" rowspan="2"><b>SL</b></td>
                    <td style="text-align: center" rowspan="2"><b>Giá đề xuất</b></td>
                    <td style="text-align: center" rowspan="2"><b>Duyệt giá</b></td>
                    <td style="text-align: center; width: 350px" colspan="4"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Khách hàng</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Ngày cần</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public static function printReportForBuyerRequest($data)
    {
        $rows = '';
        foreach ($data as $index => $product) {
            $rows = $rows.'<tr>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; width: 60px">'.($index + 1).'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px;text-align: left;">'. $product->code .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px">'. ($product->created_at ? Carbon::parse($product->created_at)->format('d/m/Y') : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px">'. ($product->e_fullname ? $product->e_fullname : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px">'. ($product->d_code ? $product->d_code : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px">'. ($product->ap_fullname ? $product->ap_fullname : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px">'. ($product->approved_time ? Carbon::parse($product->approved_time)->format('d/m/Y') : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: right;">'. formatCurrency($product->p_qty) .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: right;">'. formatCurrency($product->total_suggest_price) .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: right;">'. formatCurrency($product->total_supplier_price) .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: right;">'. formatCurrency($product->diff_price) .'</td>';
            $rows = $rows.'</tr>';
        }
        $result = '<table style="width: 100%; font-size: 12px">
            <thead>
                <tr>
                    <td style="vertical-align: center;border: 1px solid black; width: 60px"><b>STT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px"><b>Phiếu yêu cầu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px"><b>Ngày yêu cầu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px"><b>Phòng yêu cầu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px"><b>Người duyệt giá</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px"><b>Ngày duyệt giá</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Số lượng mục hàng</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thành tiền đề xuất mua</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thành tiền duyệt mua</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Chênh lệch</b></td>
                </tr>
                <tr>
                    <td colspan="7" style="vertical-align: center; text-align: center; border: 1px solid black; font-weight: bold;"><b>Tổng cộng</b></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 70px"><b>'. formatCurrency($data->sum_qty) .'</b></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"><b>'. formatCurrency($data->sum_total_suggest_price) .'</b></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"><b>'. formatCurrency($data->sum_total_supplier_price) .'</b></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"><b>'. formatCurrency($data->sum_diff_price) .'</b></td>
                </tr>
            </thead>
            <tbody>'
            .$rows.
            '</tbody>
        </table>';
        return $result;
    }

    public static function printReportForBuyer($data)
    {
        $rows = '';
        foreach ($data as $index => $product) {
            $rows = $rows.'<tr>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; width: 60px">'.($index + 1).'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;  width: 220px">'. $product->p_name .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;  width: 100px;">'. $product->p_code .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 110px;text-align: left;">'. $product->code .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px">'. ($product->created_at ? Carbon::parse($product->created_at)->format('d/m/Y') : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px">'. ($product->e_fullname ? $product->e_fullname : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px">'. ($product->d_code ? $product->d_code : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px">'. ($product->ap_fullname ? $product->ap_fullname : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px">'. ($product->approved_time ? Carbon::parse($product->approved_time)->format('d/m/Y') : '') .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">'. formatCurrency($product->p_qty) .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">'. formatCurrency($product->p_suggest_price) .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">'. formatCurrency($product->total_suggest_price) .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">'. formatCurrency($product->p_supplier_price) .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">'. formatCurrency($product->total_supplier_price) .'</td>';
            $rows = $rows.'<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;text-align: right;">'. formatCurrency($product->diff_price) .'</td>';
            $rows = $rows.'</tr>';
        }
        $result = '<table style="width: 100%; font-size: 11px">
            <thead>
                <tr>
                    <td style="vertical-align: center;border: 1px solid black; width: 60px"><b>STT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;  width: 220px"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;  width: 100px;"><b>Mã hàng hóa</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 110px"><b>Phiếu yêu cầu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px"><b>Ngày yêu cầu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 100px"><b>Phòng yêu cầu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word;width: 120px"><b>Người duyệt giá</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; width: 120px"><b>Ngày duyệt giá</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Số Lượng</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Đơn giá đề xuất mua</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thành tiền đề xuất mua</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Đơn giá duyệt mua</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Thành tiền duyệt mua</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word"><b>Chênh lệch</b></td>
                </tr>
                <tr>
                    <td colspan="9" style="vertical-align: center; text-align: center; border: 1px solid black; font-weight: bold;"><b>Tổng cộng</b></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 70px"><b>'. formatCurrency($data->sum_qty) .'</b></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"><b>'. formatCurrency($data->sum_total_suggest_price) .'</b></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"><b>'. formatCurrency($data->sum_total_supplier_price) .'</b></td>
                    <td style="vertical-align: center; border: 1px solid black; text-align: right; width: 100px"><b>'. formatCurrency($data->sum_diff_price) .'</b></td>
                </tr>
            </thead>
            <tbody>'
            .$rows.
            '</tbody>
        </table>';
        return $result;
    }
}
