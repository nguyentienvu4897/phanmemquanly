<?php

namespace App\Model\Warehouse;
use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Common\Company;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use \Carbon\Carbon;

class ProductTransferRequest extends BaseModel
{
    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đã tiếp nhận',
            'type' => 'success'
        ],
        [
            'id' => 2,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Đang đề nghị',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Đang xuất kho',
            'type' => 'success'
        ],
        [
            'id' => 6,
            'name' => 'Đã xuất kho',
            'type' => 'success'
        ],
        [
            'id' => 7,
            'name' => 'Đang vận chuyển',
            'type' => 'success'
        ],
        [
            'id' => 8,
            'name' => 'Đang nhập kho',
            'type' => 'success'
        ],
        [
            'id' => 9,
            'name' => 'Đang nhập kho',
            'type' => 'success'
        ],
        [
            'id' => 10,
            'name' => 'Đã nhập kho',
            'type' => 'success'
        ],
        [
            'id' => 11,
            'name' => 'Đã nhập hàng',
            'type' => 'success'
        ],
        [
            'id' => 12,
            'name' => 'Đã phân bổ',
            'type' => 'success'
        ],
        [
            'id' => 13,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $employee_create = null;
            if ($model->product_export_request_id) {
                $product_export_request = ProductExportRequest::where('id', $model->product_export_request_id)->first();
                $employee_create = $product_export_request ? $product_export_request->employee_create : null;
            } else {
                $employee_create = $model->employee_create;
            }
            if ($employee_create) {
                $model->employee_created_request_id = $employee_create->id;
                $model->company_id = Auth::user()->info->company_id;
                $model->department_id = Auth::user()->info->department_id;
                $model->part_id = $employee_create->info->part_id;
                $model->save();
            }
        });

        self::deleting(function($model){
            $product_ids = ProductTransferRequestProduct::where('parent_id', $model->id)->pluck('id')->toArray();
            ProductTransferRequestProductDetail::whereIn('parent_id', $product_ids)->delete();
            ProductTransferRequestProduct::where('parent_id', $model->id)->delete();
        });
    }

    public function products() {
        return $this->hasMany('App\Model\Warehouse\ProductTransferRequestProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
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
        $result = self::where('id', $id)
            ->with([
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with(['customers']);
                },
                'employee_create' => withInfo(true),
            ])
            ->first()
            ->toArray();
        return $result;
    }

    public static function getDataForProductExportRequest($id) {
        $result = self::where('id', $id)
            ->with([
                'products',
            ])
            ->firstOrFail();
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(true),
            'approver'=> withInfo(),
        ]);

        $permissions = [
            'is_all_company' => (auth()->user()->can('Xem yêu cầu chuyển hàng theo tổng công ty')),
            'is_company' => auth()->user()->can('Xem yêu cầu chuyển hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem yêu cầu chuyển hàng theo phòng ban'),
            'is_part' => auth()->user()->can('Xem yêu cầu chuyển hàng theo bộ phận'),
        ];

        if ($request->type == 'all') {
            if ($permissions['is_all_company']) {
            } else if ($permissions['is_company']) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if ($permissions['is_department']) {
                $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('department_id')
                ->toArray();
                $result->whereIn('department_id', $department_ids);
            } else if ($permissions['is_part']) {
                $part_ids = EmployeeManagePart::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('part_id')
                ->toArray();
                $result->whereIn('part_id', $part_ids);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } elseif ($request->type == 'approve' && Auth::user()->can('Kế toán kho')) {
            $result = $result->where('status', '!=', 0)->where('status', '!=', 3)->whereIn('created_by', Auth::user()->company_members);
        } else if ($request->type == 'can_request' && Auth::user()->can('Kế toán kho')) {
            $result = $result->where('status', 2)->whereIn('created_by', Auth::user()->company_members);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if ($request->status == '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->productName)) {
            $ids = ProductTransferRequestProduct::where('product_name', 'like', '%'.$request->productName.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = ProductTransferRequestProduct::where('code', 'like', '%'.$request->productCode.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->product_name)) {
            $ids = ProductTransferRequestProduct::where('code', 'like', '%'.$request->product_name.'%')
                ->orWhere('product_name', 'like', '%'.$request->product_name.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }
        $result = $result->where(function ($q) {
            $q->where('created_by', Auth::user()->id)
                ->orWhere('status','!=',3);
        });

        return $result;
    }

    public function syncProducts($products) {
        $product_ids = ProductTransferRequestProduct::where('parent_id', $this->id)->pluck('id')->toArray();
        ProductTransferRequestProductDetail::whereIn('parent_id', $product_ids)->delete();
        ProductTransferRequestProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $transfer_product = new ProductTransferRequestProduct();
            $transfer_product->product_id = $p['product_id'];
            $transfer_product->product_name = $product->name;
            $transfer_product->model_name = $product->model->name;
            $transfer_product->model_id = $product->model_id;
            $transfer_product->brand_name = $product->brand->name;
            $transfer_product->brand_id = $product->brand_id;
            $transfer_product->unit_id = $unit->id;
            $transfer_product->unit_name = $unit->name;
            $transfer_product->code = $product->code;
            $transfer_product->price = Product::getPriceByUnitAndType($transfer_product->product_id, $transfer_product->unit_id, 1)->price;
            $transfer_product->parent_id = $this->id;
            $transfer_product->qty = 0;
            $transfer_product->save();
            $qty = 0;
            foreach ($p['details'] as $detail) {
                $customer = Customer::findOrFail($detail['customer_id']);
                $d = new ProductTransferRequestProductDetail();
                $d->customer_id = $detail['customer_id'];
                $d->customer_name = $customer->fullname;
                $d->qty = $detail['qty'];
                $d->allocated_qty = 0;
                $d->date_needed = $detail['date_needed'];
                $d->note = $detail['note'];
                $d->parent_id = $transfer_product->id;
                $d->save();
                $qty += $d->qty;
            }
            $transfer_product->qty = $qty;
            $transfer_product->save();
        }
    }

    public function generateCode() {
        $this->code = "PYCCH-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Kế toán kho') && Auth::user()->info->company_id = $this->company_id) return true;
        return false;
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->can('Kế toán kho') && Auth::user()->info->company_id = $this->company_id;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function send() {
        foreach(Auth::user()->company_warehouse_accountants as $user) {
            $notification = new Notification();
            $notification->url = route("productTransferRequest.show", $this->id, false);
            $notification->content = Auth::user()->fullname." vừa tạo yêu cầu chuyển hàng: <b>".$this->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $user;
            $notification->created_by = Auth::user()->id;
            $notification->save();

            Redis::publish("user_notification_".$user, messageFromNotification($notification));
        }
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGAY_YEU_CAU'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_YEU_CAU'] = $this->employee_create->info->fullname;
        $result['SO_PHIEU'] = $this->code;
        $result['PHONG_BAN'] = $this->department ? $this->department->name : '';
        $result['GHI_CHU'] = $this->note ? $this->note : '_____';
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {

            foreach ($product->customers as $ic => $c) {
                $data = $data.'<tr>';
                if ($ic == 0) {
                    $data = $data.'<td style="text-align: center" rowspan="'.$product->row_span.'">'.($index + 1).'</td>';
                    $data = $data.'<td rowspan="'.$product->row_span.'">'.
                        $product->product_name.'<br>'.
                        'Mã: '.$product->code.
                    '</td>';
                    $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.($product->unit_name).'</td>';
                    $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
                }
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
