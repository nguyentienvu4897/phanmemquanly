<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Contract;
use Auth;
use DB;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\Unit;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class BorrowExport extends BaseModel
{
    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\BorrowExportRequest', 'borrow_export_request_id','id');
    }

    public function getProductExportRequestsAttribute() {
        return $this->parent->product_export_requests;
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\BorrowExportProduct', 'parent_id','id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'parent',
                'products' => function($q) {
                    $q->with([
                        'details' => function($q1) {
                            $q1->with([
                                'product_export_request' => function($q2) {
                                    $q2->select(['id', 'code']);
                                },
                                'product_export_request_detail'
                            ]);
                        }
                    ]);
                },
            ])
            ->firstOrFail();
        $result->product_export_requests = $result->product_export_requests;
        return $result;
    }

    public function getPrintDataAttribute() {
        // $result = [];
        // $result['LOGO'] = $this->employee_create->info->company->logo;
        // $result['CONG_TY'] = $this->employee_create->info->company->name;
        // $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        // $result['SO_PHIEU'] = $this->code;
        // $result['SO_HOP_DONG'] = $this->contract ? $this->contract->code : '_____';
        // $result['NGAY_YEU_CAU'] = Carbon::parse($this->created_at)->format('d/m/Y');
        // $result['MA_KH'] = $this->customer ? $this->customer->code : '_____';
        // $result['TEN_KH'] = $this->customer_name ? $this->customer_name : '_____';
        // $result['TEN_DON_VI'] = $this->customer_type == 1 ? $this->gara_name : ($this->customer_short_name ? $this->customer_short_name : $this->customer_name);
        // $result['CMT_MST'] = $this->identity_card_number ? $this->identity_card_number : '_____';
        // $result['NGUOI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        // $result['DIEN_THOAI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_mobile : $this->customer_contact_phone;
        // $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place ? $this->delivery_place : '_____';
        // $result['DIA_CHI_KH'] = $this->customer_address ? $this->customer_address : '_____';
        // $result['SDT_KH'] = $this->customer_mobile ? $this->customer_mobile : '_____';
        // $result['NGUOI_YEU_CAU'] = $this->employee_create->fullname;
        // $result['PHONG_BAN'] = $this->department;
        // $result['DIEN_THOAI'] = $this->employee_phone;
        // $result['EMAIL'] = $this->employee_email;
        // $result['GHI_CHU'] = $this->note ? $this->note : '_____';
        // $result['CHI_TIET'] = $this->product_table;
        // $result['THONG_TIN_THANH_TOAN_HOP_DONG'] = $this->contract_payment_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = ProductExportRequestDetail::where('parent_id', $this->id)->where('need_export', true)->with(['brand', 'unit'])->get();
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td>'.$product->model_name.'</td>';
            $data = $data.'<td>'.$product->code.'</td>';
            $data = $data.'<td>'.$product->brand_name.'</td>';
            $data = $data.'<td>'.$product->unit_name.'</td>';
            $data = $data.'<td style="text-align: center">'.formatCurrency($product->qty).'</td>';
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
            'parent' => function($q) {
                $q->select(['id', 'code', 'created_by'])
                    ->with([
                        'employee_create' => withInfo(),
                    ]);
            },
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->requester)) {
            $request_ids = BorrowExportRequest::where('created_by', $request->requester)->pluck('id')->toArray();
            $result = $result->whereIn('borrow_export_request_id', $request_ids);
        }

        if (!empty($request->request_code)) {
            $request_ids = BorrowExportRequest::where('code', 'like', '%'.$request->request_code.'%')->pluck('id')->toArray();
            $result = $result->whereIn('borrow_export_request_id', $request_ids);
        }

        if (!empty($request->product)) {
            $ids = BorrowExportProduct::where('product_name', 'like', '%'.$request->product.'%')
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

    function generateCode() {
        $this->code = "PXHM-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->can("Kế toán kho") && $this->status != 3) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function updateWarehouse() {
        foreach($this->products as $p) {

            $request_product = BorrowExportRequestProduct::where('parent_id', $this->borrow_export_request_id)
                ->where('product_id', $p->product_id)
                ->where('unit_id', $p->unit_id)
                ->firstOrFail();
            $request_product->approved_qty = $p->qty;
            $request_product->save();

            foreach($p->details as $d) {
                $request_detail = BorrowExportRequestProductDetail::where('parent_id', $request_product->id)
                    ->where('product_export_request_detail_id', $d->product_export_request_detail_id)
                    ->firstOrFail();
                $request_detail->approved_qty = $d->qty;
                $request_detail->save();

                $qty = $d->qty * $p->unit_coefficient;
                $d->product_export_request_detail->borrow_returned_qty += $qty;
                $d->product_export_request_detail->returned_by_other += $qty;
                $d->product_export_request_detail->save();
                $not_finished = ProductExportRequestDetail::where('parent_id', $d->product_export_request_id)
                    ->whereRaw('base_exported_qty > borrow_returned_qty')
                    ->first();
                if (!$not_finished) {
                    $product_export_request = ProductExportRequest::findOrFail($d->product_export_request_id);
                    $product_export_request->borrow_status = ProductExportRequest::DA_TRA;
                    $product_export_request->save();
                }
            }
        }
    }
}
