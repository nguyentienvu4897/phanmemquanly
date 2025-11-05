<?php

namespace App\Model\Order;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Common\EmployeeManageDepartment;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use \Carbon\Carbon;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Model\Common\Company;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Product\Manufacture;
use AWS\CRT\Log;

use function GuzzleHttp\Psr7\str;

class RootOrderRequest extends BaseModel
{

    public const DANG_TAO = 1;
    public const CHO_TP_DUYET = 2;
    public const CHO_DUYET = 3;
    public const DA_DUYET = 4;
    public const DA_HUY = 5;

    public const STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Chờ TP duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Chờ tiếp nhận',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Đã tiếp nhận',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];

    public static function getTypeOrderRequest()
    {
        return [
            [
                'id' => 1,
                'name' => 'Trong nước tự do',
            ],
            [
                'id' => 3,
                'name' => 'Trong nước theo hãng'
            ],
            [
                'id' => 2,
                'name' => 'Nước ngoài'
            ],
            [
                'id' => 4,
                'name' => 'Chuyển người nhận đơn'
            ],
            [
                'id' => 5,
                'name' => 'Nhập tồn kho đang về'
            ],
            [
                'id' => 6,
                'name' => 'Không duyệt'
            ],
        ];
    }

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

    public function products()
    {
        return $this->hasMany(RootOrderRequestProduct::class, 'parent_id', 'id')->where(function ($q) {
            $q->where('is_split',  1)
                ->orWhere(function ($qu) {
                    $qu->where('is_root',  1)->whereRaw('(qty + order_company_qty) > 0');
                });
        });
    }

    public function root_products()
    {
        return $this->hasMany(RootOrderRequestProduct::class, 'parent_id', 'id')->where('is_root',  1);
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function department_approver()
    {
        return $this->belongsTo('App\Employee', 'department_approver_id', 'id');
    }

    public function brand()
    {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function manufacture()
    {
        return $this->belongsTo(Manufacture::class, 'manufacture_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function send_company()
    {
        return $this->belongsTo(Company::class, 'send_company_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(RootOrderRequestProductDetail::class, 'root_order_request_id', 'id');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('rootOrderRequest.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public static function getDataForEdit($id)
    {
        $object = self::where('id', $id)
            ->with([
                'department_approver' => withInfo(),
                'approver' => withInfo(),
                'products' => function ($q) {
                    $q->with([
                        'customers' => function ($q1) {
                            $q1->with(['customer']);
                        },
                        'model', 'notification_orderable.employee_create.info', 'notification_orderable.brand', 'notification_orderable.manufacture'
                    ]);
                },
                'root_products' => function ($q) {
                    $q->with([
                        'root_customers' => function ($q1) {
                            $q1->with(['customer']);
                        },
                        'model', 'notification_orderable.employee_create.info', 'notification_orderable.brand', 'notification_orderable.manufacture'
                    ]);
                },
                'manufacture'
            ])
            ->first();
        $object->manufacture_name = $object->manufacture->name;
        $result = $object->toArray();
        if (count($object->products) == 0) {
            $result['products'] = $object->root_products;
            foreach ($result['products'] as $order_product) {
                $order_product['order_company'] = $order_product['order_company_request_qty'] > 0 ? true : false;
                $root_product = $object->root_products->where('product_id', $order_product['product_id'])->first();
                if (count($order_product['customers']) == 0) {
                    $order_product['customers'] = $root_product->root_customers;
                }
                $product = Product::query()->find($order_product['product_id']);
                $productData = $product->data ?? null;
                $order_product['has_recipe'] = count($productData['recipe_products'] ?? []) > 0;

                $order_product['units'] = $productData['units'] ?? [];
            }
        }


        for ($i = 0; $i < count($result['products']); $i++) {
            $p = Product::findOrFail($result['products'][$i]['product_id']);
            $result['products'][$i]['units'] = $p->units_info;
            $result['products'][$i]['product_note'] = $p->note;
            $result['products'][$i]['min_buy_qty'] = $p->min_buy_qty;
            $result['products'][$i]['splited'] = json_decode($result['products'][$i]['splited'], true);
        }

        return $result;
    }

    public static function getDataForShow($id)
    {
        $order = self::where('id', $id)
            ->with([
                'department_approver' => withInfo(),
                'approver' => withInfo(),
                'products' => function ($q) {
                    $q->with([
                        'customers',
                        'notification_orderable.employee_create.info',
                        'notification_orderable.brand',
                        'notification_orderable.manufacture'
                    ]);
                },
                'root_products' => function ($q) {
                    $q->with([
                        'root_customers',
                        'notification_orderable.employee_create.info',
                        'notification_orderable.brand',
                        'notification_orderable.manufacture'
                    ]);
                },
                'brand' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'send_company',
                'employee_create' => withInfo(true),
            ])
            ->first();

        $result = $order->toArray();
        if (count($order->products) == 0) {
            $result['products'] = $result['root_products'];
        }
        foreach ($result['products'] as $key => $order_product) {
            if (count($order->products) == 0) {
                $root_product = $order->root_products->where('product_id', $order_product['product_id'])->first();

                if (!isset($order_product['customers']) || count($order_product['customers']) == 0) {
                    $result['products'][$key]['customers'] = $root_product->root_customers;
                }
            }

            if ($order_product['type_order_request'] == 4) {
                $code = RootOrderRequest::query()->find($order_product['root_order_request_switch_id'])->code ?? '';
                $result['products'][$key]['root_order_request_switch_code_link'] = '<a href="' . route('rootOrderRequest.show', $order_product['root_order_request_switch_id']) . '" title="Xem" target="_blank">' . $code . '</a>';
            }

            if ($order_product['type_order_request'] == 5) {
                if ($order_product['stock_entry_flowable_type'] == PurchaseInvoice::class) {
                    $type_name = 'PI';
                    $link = '<a target="_blank" href="' . route('purchaseInvoice.show', $order_product['stock_entry_flowable_id']) . '" >' . $order_product['stock_entry_flowable_code'] . '</a>';
                } else if ($order_product['stock_entry_flowable_type'] == BuyContract2::class) {
                    $type_name = 'Hợp đồng mua hàng';
                    $link = '<a target="_blank" href="' . route('buyContract2.show', $order_product['stock_entry_flowable_id']) . '" >' . $order_product['stock_entry_flowable_code'] . '</a>';
                } else {
                    $type_name = 'Invoice';
                    $link = '<a target="_blank" href="' . route('invoice2.show', $order_product['stock_entry_flowable_id']) . '" >' . $order_product['stock_entry_flowable_code'] . '</a>';
                }
                $result['products'][$key]['stock_entry_flowable_type_name'] = $type_name;
                $result['products'][$key]['stock_entry_flowable_code_link'] = $link;
            }
            $product = Product::query()->find($order_product['product_id']);
            $productData = $product->data ?? null;
            $result['products'][$key]['has_recipe'] = count($productData['recipe_products'] ?? []) > 0;
        }
        for ($i = 0; $i < count($result['products']); $i++) {
            $p = Product::findOrFail($result['products'][$i]['product_id']);
            $result['products'][$i]['units'] = $p->units_info;
            $result['products'][$i]['product_note'] = $p->note;
            $result['products'][$i]['min_buy_qty'] = $p->min_buy_qty;
            $result['products'][$i]['splited'] = json_decode($result['products'][$i]['splited'], true);
        }
        return $result;
    }

    public static function searchByFilter($request)
    {
        $result = self::query()->with([
            'employee_create' => withInfo(true),
            'department_approver' => withInfo(),
            'approver' => withInfo(),
            'brand' => function ($q) {
                $q->select(['id', 'name']);
            }
        ]);

        $assign_histories = AssignHistory::where(['company_id' => auth()->user()->info->company_id, 'buy_employee_id' => auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];

        foreach ($assign_histories as $item) {
            $parent_ids = self::where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id)->pluck('id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
        }
        $departments = EmployeeManageDepartment::query()
            ->where('employee_id', auth()->user()->id)
            ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();

        if ($request->_type == 'all') {
            if (auth()->user()->can('Xem phiếu yêu cầu đặt hàng theo tổng công ty')) {
            } else if (auth()->user()->can('Xem phiếu yêu cầu đặt hàng theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem phiếu yêu cầu đặt hàng theo phòng ban')) {
                $result->where(function ($r1) use ($departments){
                    $r1->whereIn('department_id', $departments)->orWhere('created_by', auth()->user()->id);
                });
            } else {
                $result = $result->where(function ($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('approver_id', auth()->user()->id)->orWhere('created_by', Auth::user()->id);
                });
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->_type == 'for-approved') {
            $result->where(function ($sql) use ($ids, $departments) {
                if (auth()->user()->can('Trưởng phòng duyệt yêu cầu đặt hàng')) {
                    $sql->orWhere(function ($q) use ($departments) {
                        $q->where('status', self::CHO_TP_DUYET)
                            ->whereIn('department_id', $departments);
                    });
                }
                $sql->orWhere(function ($q) use ($ids) {
                    $q->where('status', self::CHO_DUYET)->whereIn('id', $ids);
                });
            });
        } else {
            $result = $result->where(function ($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('approver_id', auth()->user()->id)->orWhere('created_by', Auth::user()->id);
            });
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->notification)) {
            $result = $result->where('order_notification2_id', $request->notification);
        }

        if (strlen($request->status) > 0) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->product)) {
            $ids = RootOrderRequestProduct::where('product_name', 'like', '%' . $request->product . '%')
                ->orWhere('code', 'like', '%' . $request->product . '%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->model_name)) {
            $ids = RootOrderRequestProduct::where('model_name', 'like', '%' . $request->model_name . '%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->all_barcodes)) {
            $ids = RootOrderRequestProduct::where('all_barcodes', 'like', '%' . $request->all_barcodes . '%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->customer_id)) {
            $ids = RootOrderRequestProductDetail::where('customer_id', $request->customer_id)
                ->pluck('root_order_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->send_company_id)) {
            $result = $result->where('send_company_id', $request->send_company_id);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function syncProducts($products)
    {
        RootOrderRequestProductDetail::where('root_order_request_id', $this->id)->delete();
        RootOrderRequestProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $order_product = new RootOrderRequestProduct();
            $order_product->product_id = $p['product_id'];
            $order_product->product_name = $product->name;
            $order_product->model_name = $product->model->name;
            $order_product->model_id = $product->model_id;
            $order_product->manufacture_name = $product->manufacture->name;
            $order_product->manufacture_id = $product->manufacture_id;
            $order_product->origin_name = $product->origin->name;
            $order_product->origin_id = $product->origin_id;
            $order_product->all_barcodes = $product->all_barcodes;
            $order_product->unit_id = $unit->id;
            $order_product->unit_name = $unit->name;
            $order_product->code = $product->code;
            $order_product->price = Product::getPriceByUnitAndType($order_product->product_id, $order_product->unit_id, 1)->price;
            $order_product->parent_id = $this->id;
            $order_product->request_qty = 0;
            $order_product->qty = 0;
            $order_product->adjusted_qty = 0;
            $order_product->note = isset($p['note']) ? $p['note'] : '';
            $order_product->is_root = 1;
            $order_product->order_company = $p['order_company'] ?? 0;
            $order_product->order_company_qty = $p['order_company_qty'] ?? 0;
            $order_product->order_company_request_qty = $p['order_company_request_qty'] ?? 0;
            $order_product->root_order_company_request_qty = $p['order_company_request_qty'] ?? 0;
            $order_product->save();
            $request_qty = 0;
            if (isset($p['details'])) {
                foreach ($p['details'] as $detail) {
                    $customer = Customer::find($detail['customer_id'] ?? 0);
                    $d = new RootOrderRequestProductDetail();
                    $d->customer_id = $detail['customer_id'] ?? null;
                    $d->customer_name = $customer->fullname ?? null;
                    $d->customer_code = $customer->code ?? null;
                    $d->request_qty = $detail['request_qty'] ?? 0;
                    $d->qty = 0;
                    $d->date_needed = $detail['date_needed'] ?? null;
                    $d->note = $detail['note'] ?? '';
                    $d->parent_id = $order_product->id;
                    $d->root_order_request_id = $this->id;
                    $d->root_request_qty = $detail['request_qty'] ?? 0;
                    if ($this->status == self::CHO_TP_DUYET) {
                        $d->status = RootOrderRequestProductDetail::CHO_TP_DUYET;
                        $d->follower_id = $this->approver_id;
                    }
                    $d->save();
                    $request_qty += $d->request_qty;
                }
                $order_product->request_qty = $request_qty;
                $order_product->root_request_qty = $request_qty;
                $order_product->save();
            }
        }
    }

    public function generateCode()
    {
        $this->code = "PDH-" . generateCode(5, $this->id);
        $this->save();
    }

    public function canView()
    {
        $assign_history = AssignHistory::where([
            'company_id' => $this->send_company_id,
            'brand_id' => $this->brand_id,
            'manufactures_id' => $this->manufacture_id
        ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if (Auth::user()->id == $assign_history->buy_employee_id) return true;
        }
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approver_id) return true;
        if (Auth::user()->id == $this->department_approver_id) return true;
        if ($this->canDepartmentApprove()) return true;
        if (auth()->user()->can('Xem phiếu yêu cầu đặt hàng theo tổng công ty')) return true;
        if (auth()->user()->can('Xem phiếu yêu cầu đặt hàng theo công ty') && $this->company_id == auth()->user()->info->company_id) return true;
        if (auth()->user()->can('Xem phiếu yêu cầu đặt hàng theo phòng ban') && $this->department_id == auth()->user()->info->department_id) return true;
        return false;
    }

    public function canApprove()
    {
        $assign_history = AssignHistory::where([
            'company_id' => $this->send_company_id,
            'brand_id' => $this->brand_id,
            'manufactures_id' => $this->manufacture_id
        ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if (Auth::user()->id == $assign_history->buy_employee_id && $this->status == 3) return true;
        }
        // if ($this->status == 3 && Auth::user()->id == $this->approver_id) return true;
        if ($this->status == 3 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canDepartmentApprove()
    {
        $department_id = $this->employee_create->info->department_id;
        $employee_ids = EmployeeManageDepartment::query()
            ->where('department_id', $department_id)
            ->pluck('employee_id')
            ->toArray();
        if (Auth::user()->can('Trưởng phòng duyệt yêu cầu đặt hàng') && in_array(auth()->user()->id, $employee_ids) && $this->status == 2) return true;
        if (auth()->user()->hasRole('Super Admin') && $this->status == 2) return true;
        return false;
    }

    public function canEdit()
    {
        // $assign_history = AssignHistory::where([
        //     'company_id' => $this->send_company_id,
        //     'brand_id' => $this->brand_id,
        //     'manufactures_id' => $this->manufacture_id
        // ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        // if ($assign_history) {
        //     if (Auth::user()->id == $assign_history->buy_employee_id && $this->status == 1) return true;
        // }
        if ($this->status == 1 && $this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canDelete()
    {
        return $this->status == 1 && $this->created_by == Auth::user()->id;
    }



    public function getPrintTemplateAttribute()
    {
        $template = ReportTemplate::where('id', ReportTemplate::YCDH_NHAP_KHAU)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['THUONG_HIEU'] = $this->brand->name;
        $result['GHI_CHU'] = $this->note;
        $result['GHI_CHU_DUYET'] = $this->approver_comment;
        $result['DAI_DIEN_HANG'] = $this->approver ? $this->approver->fullname : '';
        $result['DAI_DIEN_HANG_KY'] = in_array($this->status, [1, 4, 5]) ? 'Đã ký' : '';
        $result['TBP'] = $this->department_approver ? $this->department_approver->fullname : '';
        $result['TBP_KY'] = in_array($this->status, [1, 2, 4, 5]) ? 'Đã ký' : '';
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute()
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center" rowspan="' . $product->row_span . '">' . ($index + 1) . '</td>';
            $data = $data . '<td rowspan="' . $product->row_span . '">' .
                $product->product_name . '<br>' .
                'Mã: ' . $product->code . '<br>' .
                'Ghi chú: ' . ($product->note ? $product->note : '______') .
                '</td>';
            $data = $data . '<td rowspan="' . $product->row_span . '" style="vertical-align: top">' . ($product->unit_name) . '</td>';
            $data = $data . '<td rowspan="' . $product->row_span . '" style="vertical-align: top">' . formatCurrency($product->qty) . '</td>';
            $data = $data . '<td>' . $product->customers[0]->customer_name . '</td>';
            $data = $data . '<td>' . formatCurrency($product->customers[0]->qty) . '</td>';
            $data = $data . '<td>' . Carbon::parse($product->customers[0]->date_needed)->format('d/m/Y') . '</td>';
            $data = $data . '<td>' . $product->customers[0]->note . '</td>';
            $data = $data . '</tr>';

            for ($i = 1; $i < count($product->customers); $i++) {
                $c = $product->customers[$i];
                $data = $data . '<tr>';
                $data = $data . '<td>' . $c->customer_name . '</td>';
                $data = $data . '<td>' . formatCurrency($c->qty) . '</td>';
                $data = $data . '<td>' . Carbon::parse($c->date_needed)->format('d/m/Y') . '</td>';
                $data = $data . '<td>' . $c->note . '</td>';
                $data = $data . '</tr>';
            }
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; width: 200px" rowspan="2"><b>Hàng hóa</b></td>
                    <td style="text-align: center" rowspan="2"><b>ĐVT</b></td>
                    <td style="text-align: center" rowspan="2"><b>SL</b></td>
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
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function ($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }
            $buyer = '';
            $assign_history = AssignHistory::with(['buyEmployee' => withInfo()])->where([
                'company_id' => $item->send_company_id,
                'brand_id' => $item->brand_id,
                'manufactures_id' => $item->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();

            if (!$assign_history) {
                $buyer = '';
            } else {
                $buyer = $assign_history->buyEmployee;
                if (!$buyer) {
                    $buyer = '';
                }
            }

            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black;text-align: center">' . ($index + 1) . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . $item->brand->name . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . $item->brand->name . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . ($item->manufacture_id ? str_replace('&', 'và', $item->manufacture->name) : '') . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . ($item->created_at ? Carbon::parse($item->created_at)->format("d/m/Y") : '-') . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . ($item->received_time ? Carbon::parse($item->received_time)->format("d/m/Y H:i") : '-') . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . ($item->approved_time ? Carbon::parse($item->approved_time)->format("d/m/Y H:i") : '-') . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . $item->employee_create->fullname . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . ($item->department_id ? $item->department->name : '-') . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . ($item->approver ? $item->approver->fullname : '-') . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . ($buyer ? $buyer->info->fullname : '') . '</td>';
            $rows .= '<td style="border: 1px solid black;">' . ($status ? $status['name'] : '') . '</td>';
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px;"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Số phiếu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Thương hiệu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Hãng sản xuất</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Ngày tạo</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Ngày nhận đơn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Ngày tiếp nhận</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Người yêu cầu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Phòng yêu cầu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Người nhận</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Người mua hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
