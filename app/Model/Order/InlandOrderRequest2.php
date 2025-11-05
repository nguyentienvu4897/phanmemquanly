<?php

namespace App\Model\Order;
use App\BaseModel;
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

class InlandOrderRequest2 extends BaseModel
{
    protected $table = 'inland_order_request2';

	public const DA_DUYET = 1;
	public const CHO_DDH_DUYET = 2;
	public const DANG_TAO = 3;
	public const DA_TONG_HOP = 4;
	public const DUOC_DUYET_MUA = 5;
	public const CHO_TP_DUYET = 6;
	public const DA_HUY = 0;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 2,
            'name' => 'Chờ ĐDH duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Đã tổng hợp',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Được duyệt mua',
            'type' => 'success'
        ],
        [
            'id' => 6,
            'name' => 'Chờ TP duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 0,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
    ];

    public function products() {
        return $this->hasMany('App\Model\Order\InlandOrderRequestProduct2', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function department_approver() {
        return $this->belongsTo('App\Employee', 'department_approver_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function notification() {
        return $this->belongsTo('App\Model\Order\InlandOrderNotification2', 'inland_order_notification2_id', 'id');
    }

    public function root_order_request() {
        return $this->belongsTo(RootOrderRequest::class, 'root_order_request_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'department_approver' => withInfo(),
                'approver' => withInfo(),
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
        $order = self::where('id', $id)
            ->with([
                'department_approver' => withInfo(),
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with(['customers']);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'employee_create' => withInfo(true),
                'root_order_request'
            ])
            ->first()
            ->toArray();
        for ($i = 0; $i < count($order['products']); $i++) {
            $p = Product::findOrFail($order['products'][$i]['product_id']);
            $order['products'][$i]['units'] = $p->units_info;
            $order['products'][$i]['product_note'] = $p->note;
        }
        return $order;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(true),
            'department_approver'=> withInfo(),
            'approver'=> withInfo(),
            'notification' => function($q) {
                $q->with([
                    'employee_create'=> withInfo(),
                    'brand'=> function($query) {
                        $query->select(['id', 'name']);
                    },
                ]);
            },
            'brand' => function($q) {
                $q->select(['id', 'name']);
            }
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Tổng hợp đặt hàng')) {
            $result = $result->where('status', '!=', 0)->where('status', '!=', 3)->where('status', '!=', 6)->where('approver_id', Auth::user()->id);
        } else if ($request->type == 'department_approve' && Auth::user()->can('Duyệt yêu cầu đặt hàng')) {
            $result = $result->where('status', '!=', 0)->where('status', '!=', 3)->where('department_approver_id', Auth::user()->id);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->notification)) {
            $result = $result->where('inland_order_notification2_id', $request->notification);
        }

        if ($request->status == '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $result = $result->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->product)) {
            $ids = InlandOrderRequestProduct2::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->root_code)) {
            $ids = RootOrderRequest::where('code', 'like', '%'.$request->root_code.'%')
                ->pluck('id')->toArray();
            $result = $result->whereIn('root_order_request_id', $ids);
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

    public function syncProducts($products) {
        InlandOrderRequestProductDetail2::where('inland_order_request2_id', $this->id)->delete();
        InlandOrderRequestProduct2::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $order_product = new InlandOrderRequestProduct2();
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
            $order_product->qty = 0;
            $order_product->adjusted_qty = 0;
            $order_product->order_company_qty = $p['order_company_qty'] ?? 0;
            $order_product->note = isset($p['note']) ? $p['note'] : '';
            $order_product->root_order_request_product_id = $p['id'] ?? null;
            $order_product->save();
            $qty = 0;
            foreach ($p['details'] as $detail) {
                $customer = Customer::findOrFail($detail['customer_id']);
                $d = new InlandOrderRequestProductDetail2();
                $d->customer_id = $detail['customer_id'];
                $d->customer_name = $customer->fullname;
                $d->qty = $detail['qty'];
                $d->adjusted_qty = $detail['qty'];
                $d->allocated_qty = 0;
                $d->date_needed = $detail['date_needed'];
                $d->note = $detail['note'];
                $d->parent_id = $order_product->id;
                $d->inland_order_request2_id = $this->id;
                $d->root_order_request_product_detail_id = $detail['id'] ?? null;
                $d->save();
                $qty += $d->qty;
            }
            $order_product->qty = $qty;
            $order_product->adjusted_qty = $qty;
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
        if ($this->status != 3 && Auth::user()->can('Tổng hợp đặt hàng') && Auth::user()->id == $this->approver_id) return true;
        if ($this->status != 3 && Auth::user()->can('Duyệt yêu cầu đặt hàng') && Auth::user()->id == $this->department_approver_id) return true;
        if ($this->status == 1 && Auth::user()->can('Mua hàng')) return true;
        if ($this->status == 1 && Auth::user()->can('Duyệt đề xuất đặt hàng')) return true;
        if ($this->status == 1 && Auth::user()->can('Duyệt hợp đồng đặt hàng')) return true;
        return false;
    }

    public function canCanCel() {
        if ($this->can_cancel == 1 && Auth::user()->can('Tổng hợp đặt hàng') && Auth::user()->id == $this->approver_id) {
            return true;
        }
        return false;
    }

    public function canApprove() {
        if ($this->status != 2) return false;
        if (Auth::user()->can('Tổng hợp đặt hàng') && Auth::user()->id == $this->approver_id) return true;
        return false;
    }

    public function canDepartmentApprove() {
        if ($this->status != 6) return false;
        if (Auth::user()->can('Duyệt yêu cầu đặt hàng') && Auth::user()->id == $this->department_approver_id) return true;
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function send() {
        $this->department_received_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("inlandOrderRequest2.show", $this->id, false);
        $notification->content = "Bạn có một yêu cầu đặt hàng trong nước cần duyệt từ ".Auth::user()->fullname;
        $notification->status = 0;
        $notification->receiver_id = $this->department_approver_id;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->department_approver_id, messageFromNotification($notification));
    }

    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::YCDH_TRONG_NUOC_MOI)->firstOrFail();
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
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.($product->unit_name).'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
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
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
