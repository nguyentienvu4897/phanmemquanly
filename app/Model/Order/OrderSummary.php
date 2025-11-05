<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupplierContact;
use App\Model\Order\OrderRequest;
use App\Model\Product\Unit;
use DB;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;

class OrderSummary extends BaseModel
{
    public CONST IN_THUONG = 1;
    public CONST IN_NOI_BO = 2;
    public CONST CATEX = 3;
    public CONST JX = 4;

    public function products() {
        return $this->hasMany('App\Model\Order\OrderSummaryProduct', 'summary_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function first_approver() {
        return $this->belongsTo('App\Employee', 'first_approver_id', 'id');
    }

    public function notification() {
        return $this->belongsTo('App\Model\Order\OrderNotification', 'order_notification_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\OrderSummary', 'parent_id', 'id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'first_approver' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'details' =>function($q1) {
                            $q1->with([
                                'order_request' => function($q) {
                                    $q->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'customers'
                            ]);
                        }
                    ]);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'notification' => function($q) {
                    $q->with([
                        'requests' => function($q) {
                            $q->where('status', 1)
                                ->select(['id', 'code', 'notification_id']);
                        }
                    ]);
                },
            ])
            ->first();
        return $result;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'first_approver' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'details' =>function($q1) {
                            $q1->with([
                                'order_request' => function($q) {
                                    $q->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true),
                                        ]);
                                },
                                'customers'
                            ]);
                        }
                    ]);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'notification' => function($q) {
                    $q->with([
                        'requests' => function($q) {
                            $q->where('status', 1)
                                ->select(['id', 'code', 'notification_id']);
                        }
                    ]);
                },
            ])
            ->first();
        return $result;
    }

    public static function getDataForBuyRequest($id) {
        $result = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->select(['*', 'total_qty as qty'])
                        ->where('total_qty', '>', 0)
                        ->with([
                            'product' => function($q1) {
                                $q1->select(['id', 'hs_code']);
                            }
                        ]);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
            ])
            ->first();
        return $result;
    }

    public static function searchByFilter($request) {
        $orders = OrderSummary::select([
            'id',
            'created_at',
            'code',
            'created_by',
            'status',
            'send_time',
            'approver_id',
            'first_approver_id',
            'first_approve_time',
            'brand_id'
        ])->with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
            'first_approver'=> withInfo(),
            'brand' => function($q) {
                $q->select(['id', 'name']);
            }
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Mua hàng')) {
            $orders = $orders->where('approver_id', Auth::user()->id)->where(function($query) {
                $query->where(function($q) {
                    $q->where('status', '!=', 0)->where('status', '!=', 5)->where('status', '!=', 3);
                })->orWhere(function($q) {
                    $q->where('status', 0)->where('previous_status', '!=', 5)->where('previous_status', '!=', 3);
                });
            });
        } else if ($request->type == 'first_approve') {
            $orders = $orders->where(function($query) {
                $query->where(function($q) {
                    $q->where('status', '!=', 0)->where('status', '!=', 3);
                })->orWhere(function($q) {
                    $q->where('status', 0)->where('previous_status', '!=', 3);
                });
            });
        } else if ($request->type == 'department' && Auth::user()->can('Xem đơn hàng theo hãng của phòng')) {
            $orders = $orders->where('status', '!=', 0)->where('status', '!=', 3)->where(function($q) {
                $q->whereIn('created_by', Auth::user()->department_members)
                    ->orWhereIn('approver_id', Auth::user()->department_members);
            });
        } else $orders = $orders->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $orders = $orders->where('code', 'like', '%'.$request->code.'%');
        }

        if ($request->status === '0' || !empty($request->status)) {
            $orders = $orders->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $orders = $orders->where('created_by', $request->created_by);
        }

        if (!empty($request->brand)) {
            $orders = $orders->where('brand_id', $request->brand);
        }

        if (!empty($request->approver)) {
            $orders = $orders->where('approver_id', $request->approver);
        }

        if (!empty($request->first_approver)) {
            $orders = $orders->where('first_approver_id', $request->first_approver);
        }

        if (empty($request->get('order'))) {
            $orders = $orders->orderBy('created_at', 'DESC');
        }

        return $orders;
    }

    public function printQuotation($supplier_id, $contact_id, $lang, $export_type) {
        $supplier = Supplier::findOrFail($supplier_id);
        if (!empty($contact_id)) $contact = SupplierContact::findOrFail($contact_id);
        else $contact = null;
        $result = [];
        $result['SO_DON_HANG'] = $this->code;
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['LIEN_HE'] = $supplier->type == Supplier::CA_NHAN ? $supplier->fullname : ($contact ? $contact->fullname : $supplier->fullname);
        $result['TEN_NCC'] = $supplier->fullname;
        $result['NGAY'] = date('d/m/Y');
        if ($lang == 'vi') {
            $result['HANG_HOA'] = $this->quotationProductTable($export_type);
            $result['TEN_CONG_TY'] = $this->employee_create->info->company->name;
        } else {
            $result['HANG_HOA'] = $this->englishQuotationProductTable($export_type);
            $result['TEN_CONG_TY'] = $this->employee_create->info->company->english_name;
        }
        $result['DS_HANG'] = $this->products;
        return $result;
    }

    public function quotationProductTable($export_type) {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->total_qty)." ".($product->unit->name).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->manufacture->name.'</td>';
            if ($export_type == self::IN_NOI_BO) {
                $data = $data.'<td style="vertical-align: top">'.join('<br>', $product->customers).'</td>';
            }
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Code đặt hàng</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Hãng sản xuất</b></td>'
                    .($export_type == self::IN_NOI_BO ? '<td style="text-align: center"><b>Chi tiết</b></td>' : '').
                '</tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function englishQuotationProductTable($export_type) {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product->english_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->all_barcodes.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->total_qty).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->unit->english_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->product->manufacture->name.'</td>';
            if ($export_type == self::IN_NOI_BO) {
                $data = $data.'<td style="vertical-align: top">'.join('<br>', $product->customers).'</td>';
            }
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b></td>
                    <td style="text-align: center"><b>Description</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Order Code</b></td>
                    <td style="text-align: center"><b>Q.ty</b></td>
                    <td style="text-align: center"><b>Unit</b></td>
                    <td style="text-align: center"><b>Brand</b></td>
                    <td style="text-align: center"><b>Manufacturer</b></td>'
                    .($export_type == self::IN_NOI_BO ? '<td style="text-align: center"><b>Details</b></td>' : '').
                '</tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function validateLanguage($lang) {
        if (!$lang) return false;
        if ($lang == 'vi') return true;
        foreach($this->products as $p) {
            if (!$p->product->english_name || !$p->unit->english_name) return false;
        }
        return true;
    }

    public function generateCode() {
        $base_code = "PO_".$this->brand->code."_".date("my");
        $index = 1;
        $count = self::where('base_code', $base_code)->max('count');
        if ($count) $index = $count + 1;
        $this->code = $base_code.".".generateCode(2, $index);
        $this->base_code = $base_code;
        $this->count = $index;
        $this->save();
    }

    public function getSignedContractAttribute() {
        $buy_request = BuyRequest::where('summary_id', $this->id)->first();
        if ($buy_request) {
            $buy_contract = BuyContract::where('request_id', $buy_request->id)
                ->where('status', 1)
                ->first();
            if ($buy_contract) return $buy_contract;
        }
        return null;
    }

    public function cancel() {
        if (!$this->can_cancel) return;
        $this->previous_status = $this->status;
        $this->status = 0;
        $this->save();

        $notification = new Notification();
        $notification->url = route("orderSummary.show", $this->id, false);
        $notification->content = Auth::user()->fullname." đã hủy phiếu tổng hợp đặt hàng <b>".$this->code."</b>";
        $notification->status = 0;
        $notification->receiver_id = $this->approver_id;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->approver_id, messageFromNotification($notification));

        $buy_request = BuyRequest::where('summary_id', $this->id)->first();
        if ($buy_request) {
            $buy_request->status = 0;
            $buy_request->save();
            $buy_contract = BuyContract::where('request_id', $buy_request->id)->first();
            if ($buy_contract) {
                $buy_contract->status = 0;
                $buy_contract->save();
            }
        }
    }

    public function getCanCancelAttribute() {
        return !$this->signed_contract;
    }

    public function syncProducts($products) {
        $data = [
            'result' => true,
            'reduced_requests' => []
        ];
        $product_ids = OrderSummaryProduct::where('summary_id', $this->id)->pluck('id')->toArray();
        $detail_ids = OrderSummaryProductDetail::whereIn('parent_id', $product_ids)->pluck('id')->toArray();
        OrderSummaryProductCustomerDetail::whereIn('parent_id', $detail_ids)->delete();
        OrderSummaryProductDetail::whereIn('parent_id', $product_ids)->delete();
        OrderSummaryProduct::where('summary_id', $this->id)->delete();
        foreach($products as $p) {
            $root_product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $product = new OrderSummaryProduct();
            $product->product_id = $p['product_id'];
            $product->product_name = $root_product->english_name;
            $product->model_id = $p['model_id'];
            $product->model_name = $p['model_name'];
            $product->all_barcodes = $p['all_barcodes'];
            $product->unit_id = $p['unit_id'];
            $product->unit_name = $unit->english_name;
            $product->note = isset($p['note']) ? $p['note'] : '';
            $product->code = $p['code'];
            $product->price = Product::getPriceByUnitAndType($p['product_id'], $p['unit_id'], 1)->price;
            $product->summary_id = $this->id;
            $product->qty = $p['qty'];
            $product->addition = $p['addition'];
            $product->reduction = $p['reduction'];
            $product->total_qty = $p['total_qty'];
            $product->save();

            foreach($p['details'] as $d) {
                $req_product = OrderRequestProduct::where('parent_id', $d['request_id'])
                    ->where('product_id', $p['product_id'])
                    ->firstOrFail();
                if ($req_product->qty < $d['reduction']) {
                    $data['result'] = false;
                    return $data;
                }
                $detail = new OrderSummaryProductDetail();
                $detail->parent_id = $product->id;
                $detail->product_id = $product->product_id;
                $detail->request_id = $d['request_id'];
                $detail->qty = $req_product->qty;
                $detail->reduction = $d['reduction'];
                $detail->save();

                if ($d['reduction'] > 0) array_push($data['reduced_requests'], $d['request_id']);

                foreach($d['customers'] as $c) {
                    $req_customer = OrderRequestProductDetail::findOrFail($c['detail_id']);
                    if ($req_customer->qty < $c['reduction']) {
                        $data['result'] = false;
                        return $data;
                    }
                    $customer_detail = new OrderSummaryProductCustomerDetail();
                    $customer_detail->parent_id = $detail->id;
                    $customer_detail->detail_id = $c['detail_id'];
                    $customer_detail->qty = $req_customer->qty;
                    $customer_detail->customer_name = $req_customer->customer_name;
                    $customer_detail->reduction = $c['reduction'];
                    $customer_detail->save();

                    $req_customer->adjusted_qty = $req_customer->qty - $customer_detail->reduction;
                    $req_customer->save();
                }

                $req_product->adjusted_qty = $req_product->qty - $detail->reduction;
                $req_product->save();
            }
        }
        return $data;
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != 0 && $this->status != 3) {
            if (Auth::user()->can('Mua hàng') && Auth::user()->id == $this->approver_id) return true;
            if (Auth::user()->can('Duyệt đơn hàng theo hãng')) return true;
        }
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canAdjust() {
        return $this->status != 0 && $this->status != 3 && $this->created_by == Auth::user()->id && $this->can_cancel;
    }

    public function canApprove() {
        return $this->status == 5 && Auth::user()->can('Duyệt đơn hàng theo hãng');
    }

    public function canSuggest() {
        return $this->status == 2 && $this->approver_id == Auth::user()->id && Auth::user()->can('Mua hàng');
    }

    public function canPrintQuotation() {
        if ($this->created_by == Auth::user()->id) return true;
        return ($this->status == 4 || $this->status == 2 || $this->status == 1) && $this->approver_id == Auth::user()->id && Auth::user()->can('Mua hàng');
    }

    public function canAnnex() {
        if ($this->can_cancel) return false;
        $product_arrived = ProductArrivedNotify::where('buy_contract_id', $this->signed_contract->id)->first();
        return $this->status != 0 && $this->status != 3 && $this->created_by == Auth::user()->id && !$product_arrived;
    }
}
