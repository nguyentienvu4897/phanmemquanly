<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\Unit;
use DB;
use App\Model\Product\ProductUnit;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Warehouse\PrepickDetail;

class PrepickCancel extends BaseModel
{
    public function products () {
        return $this->hasMany('App\Model\Warehouse\PrepickCancelDetail', 'parent_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\PrepickCancelRequest', 'prepick_cancel_request_id','id');
    }

    public function prepick_cancel_request () {
        return $this->belongsTo('App\Model\Warehouse\PrepickCancelRequest', 'prepick_cancel_request_id','id');
    }

    public function customer () {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id','id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'parent' => function($q) {
                    $q->with([
                        'employee_create' => withInfo(),
                    ]);
                },
                'employee_create' => withInfo(),
                'products',
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                }
            ])
            ->firstOrFail();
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
            'prepick_cancel_request' => function($q) {
                $q->with([
                    'employee_create' => withInfo(),
                ]);
            },
            'employee_create' => withInfo(),
        ]);
        $logged_user = Auth::user();
        $result->where('company_id', $logged_user->info->company_id);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }
        // Chỉ lấy các phiếu đang tạo của User hiện tại
        // $result->where(function ($q) {
        //     $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
        //         $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
        //     });
        // });
        return $result;
    }

    public function generateCode() {
        $this->code = "PHHG-".generateCode(5, $this->id);
        $this->save();
    }

    public function validateProducts($products) {
        $valid = false;
        foreach ($products as $p) {
            if ($p['qty'] > 0 && $p['need_cancel'] == 'true') $valid = true;
            if ($p['qty'] <= 0 || $p['need_cancel'] != 'true') continue;
            $params = [
                'unit_id' => $p['unit_id'] ?? null,
                'employee_id' => $this->parent->created_by,
                'customer_id' => $this->customer_id
            ];
            $product = Product::getAccountingStockDetail($p['product_id'], [], $params);
            if (!$product || $product->prepick_qty < $p['qty']) return false;
        }
        return $valid;
    }

    public function syncProducts($products) {
        PrepickCancelDetail::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            if ($p['qty'] <= 0 && $p['need_cancel'] != 'true') continue;
            $product = PrepickCancelRequestDetail::where('parent_id', $this->prepick_cancel_request_id)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->firstOrFail();
            $product_unit = ProductUnit::where('product_id', $product->product_id)
                ->where('unit_id', $product->unit_id)
                ->firstOrFail();
            $detail = new PrepickCancelDetail();
            $detail->product_id = $product->product_id;
            $detail->product_name = $product->product_name;
            $detail->model_id = $product->model_id;
            $detail->model_name = $product->model_name;
            $detail->unit_id = $product->unit_id;
            $detail->unit_name = $product->unit_name;
            $detail->brand_id = $product->brand_id;
            $detail->brand_name = $product->brand_name;
            $detail->code = $product->code;
            $detail->request_qty = $product->qty;
            $detail->qty = $p['qty'];
            $detail->unit_coefficient = $product_unit->unit_coefficient;
            $detail->cancel_qty = $detail->unit_coefficient * $detail->qty;
            $detail->parent_id = $this->id;
            $detail->save();
        }
    }

    public function canView() {
        if (Auth::user()->isWarehouseAccountant($this->warehouse_id)) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function updateWarehouse() {

        $employee_id = $this->parent->created_by;
        foreach ($this->products as $product) {
            $prepick_details = PrepickDetail::where('product_id', $product->product_id)
                ->where('employee_id', $employee_id)
                ->where('customer_id', $this->customer_id)
                ->where('qty', '>', 0)
                ->orderBy('expire_date', 'ASC')
                ->get();
            $tmp_qty = $product->cancel_qty;
            foreach($prepick_details as $prepick) {
                $prepick_log = new PrepickLog();
                $prepick_log->prepick_detail_id = $prepick->id;
                $prepick_log->objectable_id = $this->id;
                $prepick_log->objectable_type = self::class;
                $prepick_log->qty_before = $prepick->qty;
                if ($prepick->qty > $tmp_qty) {
                    $prepick->qty -= $tmp_qty;
                    $prepick_log->change = -$tmp_qty;
                    $prepick->save();
                    $tmp_qty = 0;
                } else {
                    $tmp_qty = $tmp_qty - $prepick->qty;
                    $prepick_log->change = -$prepick->qty;
                    $prepick->qty = 0;
                    $prepick->save();
                }
                $prepick_log->qty_after = $prepick->qty;
                $prepick_log->save();
                if ($tmp_qty == 0) break;
            }
        }
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('prepickCancel.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }
}
