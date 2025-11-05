<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use Auth;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\Unit;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class PrepickCancelRequest extends BaseModel
{
    public function products () {
        return $this->hasMany('App\Model\Warehouse\PrepickCancelRequestDetail', 'parent_id','id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }
    public function customer () {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id','id');
    }

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if (!$model->company_id) {
                $model->company_id = \Auth::user()->info->company_id;
                $model->department_id = \Auth::user()->info->department_id;
                $model->part_id = \Auth::user()->info->part_id;
                $model->save();
            }
        });
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'products' => function($q) {
                    $q->with(['brand', 'model']);
                },
                'customer'
            ])
            ->firstOrFail();
        $result = $object->toArray();
        for ($i = 0; $i < count($result['products']); $i++) {
            $result['products'][$i]['units'] = $object->products[$i]->product->units_info;
        }
        return $result;
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'products' => function($q) {
                    $q->where('need_cancel', true);
                },
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                }
            ])
            ->firstOrFail();
        return $result;
    }

    public static function getDataForPrepickCancel($id) {
        $req = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->where('need_cancel', true);
                },
                'employee_create' => withInfo(true),
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                }
            ])
            ->firstOrFail();
        $result = $req->toArray();
        return $result;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['SO_HOP_DONG'] = $this->parent->code;
        $result['NGAY_YEU_CAU'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['MA_KH'] = $this->customer->code;
        $result['TEN_KH'] = $this->customer_name;
        $result['NGUOI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        $result['DIEN_THOAI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_mobile : $this->customer_contact_phone;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['DIA_CHI_KH'] = $this->customer_address;
        $result['SDT_KH'] = $this->customer_mobile;
        $result['NGUOI_YEU_CAU'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->department;
        $result['DIEN_THOAI'] = $this->employee_phone;
        $result['EMAIL'] = $this->employee_email;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = ProductPrepickRequestDetail::where('parent_id', $this->id)->where('need_cancel', true)->with(['brand', 'unit'])->get();
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td>'.$product->model_name.'</td>';
            $data = $data.'<td>'.$product->code.'</td>';
            $data = $data.'<td>'.$product->brand_name.'</td>';
            $data = $data.'<td>'.$product->unit_name.'</td>';
            $data = $data.'<td style="text-align: center">'.formatCurrency($product->quantity).'</td>';
            $data = $data.'<td>'.formatCurrency($product->price).'</td>';
            $data = $data.'<td style="text-align: right">'.formatCurrency($product->total_amount).'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '<tr>
                <td style="text-align: center" colspan="6"><b>Tổng cộng</b></td>
                <td style="text-align: center"><b>'.formatCurrency($this->sum_qty).'</b></td>
                <td></td>
                <td style="text-align: right"><b>'.formatCurrency($this->sum_amount).'</b></td>
            </tr>
            </tbody>
        </table>';
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
        ]);

        $logged_user = Auth::user();
        if ($request->type == 'accounting') {
            $result = $result->where('company_id', $logged_user->info->company_id)->where('status',2);
        } else if ($request->type == 'all') {
            if (Auth::user()->can('Xem phiếu hàng giữ theo tổng công ty')) {
            } else if (Auth::user()->can('Xem phiếu hàng giữ theo công ty')) {
                $result = $result->where('company_id', $logged_user->info->company_id);
            } else if (Auth::user()->can('Xem phiếu hàng giữ theo phòng ban')) {
                $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                $result = $result->whereIn('department_id', $departments);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->product)) {
            $ids = PrepickCancelRequestDetail::where('product_name', 'like', '%'.$request->product.'%')
                                ->orWhere('code', 'like', '%'.$request->product.'%')
                                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->productName)) {
            $ids = PrepickCancelRequestDetail::where('product_name', 'like', '%'.$request->productName.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = PrepickCancelRequestDetail::where('code', 'like', '%'.$request->productCode.'%')->pluck('parent_id')->toArray();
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

    public function generateCode() {
        $this->code = "PYCHHG-".generateCode(5, $this->id);
        $this->save();
    }

    public function validateProducts($products) {
        $valid = false;

        foreach ($products as $p) {
            if ($p['qty'] > 0 && $p['need_cancel'] == 'true') $valid = true;
            if ($p['qty'] <= 0 || $p['need_cancel'] != 'true') continue;
            $params = [
                'unit_id' => $p['unit_id'],
                'employee_id' => $this->created_by,
                'customer_id' => $this->customer_id
            ];
            $product = Product::getAccountingStockDetail($p['product_id'], [], $params);
            if (!$product || $product->prepick_qty < $p['qty']) return false;
        }
        return $valid;
    }

    public function syncProducts($products) {
        PrepickCancelRequestDetail::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $detail = new PrepickCancelRequestDetail();
            $detail->product_id = $p['product_id'];
            $detail->product_name = $product->name;
            $detail->need_cancel = ($p['need_cancel'] == 'true' && $p['qty'] > 0) ? 1 : 0;;
            $detail->model_id = $product->model_id;
            $detail->model_name = $product->model->name;
            $detail->unit_id = $unit->id;
            $detail->unit_name = $unit->name;
            $detail->brand_id = $product->brand_id;
            $detail->brand_name = $product->brand->name;
            $detail->code = $product->code;
            $detail->qty = $p['qty'];
            $detail->parent_id = $this->id;
            $detail->save();
        }
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        if (Auth::user()->can('Quản lý giữ hàng') && $this->status != 3) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->can('Quản lý giữ hàng');
    }

    public function approve() {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("prepickCancelRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname.' vừa duyệt yêu cầu hủy hàng giữ: <b>'.$this->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }
}
