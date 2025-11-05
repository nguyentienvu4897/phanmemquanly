<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Helpers\CmcS3Helper;
use Auth;
use App\Product;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderSummaryManufacture;
use App\Model\Order\OrderSummaryManufactureProduct;
use App\Model\Accounting\Cost;
use \Carbon\Carbon;

class BuyRequest extends BaseModel
{

    public function parent() {
        return $this->belongsTo('App\Model\Order\OrderSummary', 'summary_id', 'id');
    }

    public function summary() {
        return $this->belongsTo('App\Model\Order\OrderSummary', 'summary_id', 'id');
    }

    public function products() {
        return $this->hasMany('App\Model\Order\BuyRequestProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function costs () {
        return $this->hasMany('App\Model\Order\BuyRequestCost', 'buy_request_id', 'id');
    }

    public function getOrderNotificationIdAttribute() {
        return $this->summary->order_notification_id;
    }

    public static function getData($id) {
        $result = self::where('id', $id)
            ->with([
                'approver' => withInfo(),
                'employee_create' => withInfo(),
                'products'=> function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->select(['id', 'hs_code']);
                        }
                    ]);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'parent' => function($q) {
                    $q->select(['id', 'code']);
                },
                'costs'
            ])
            ->first();
        return $result;
    }

    public static function getDataForBuyContract($id) {
        $result = BuyRequest::where('id', $id)
            ->with([
                'products',
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                },
                'costs'
            ])
            ->first();
        return $result;
    }

    public static function searchByFilter($request) {
        $result = BuyRequest::select([
            'id',
            'created_at',
            'code',
            'created_by',
            'status',
            'approver_id',
            'supplier_id',
            'brand_id'
        ])->with([
            'employee_create' => withInfo(),
            'approver'=> withInfo(),
            'brand' => function($q) {
                $q->select(['id', 'name']);
            },
            'supplier' => function($q) {
                $q->select(['id', 'fullname']);
            }
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Duyệt đề xuất đặt hàng')) {
            $result = $result->where('status', '!=', 3);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if ($request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_id', $request->supplier);
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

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
        $this->code = "DXDH-".generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canView() {
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Duyệt đề xuất đặt hàng') && $this->status != 3) return true;
        return false;
    }

    public function canApprove() {
        return Auth::user()->can('Duyệt đề xuất đặt hàng') && $this->status == 2;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_DE_XUAT'] = $this->code;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['THUONG_HIEU'] = $this->brand_name;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NCC'] = $this->supplier->fullname;
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.($product->unit_name).'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product->qty * $product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top;">'.Carbon::parse($product->expected_time)->format('d/m/Y').'</td>';
            $data = $data.'</tr>';
        }
        $summary = '<tr>
            <td colspan="6" style="text-align: center"><b>Thành tiền('.$this->currency.')</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_product_cost).'</td>
            <td></td>
        </tr>';
        foreach ($this->costs as $c) {
            $summary .= '<tr>
            <td colspan="6" style="text-align: center"><b>'.$c->name.'('.$this->currency.')</b></td>
            <td style="text-align: right">'.formatCurrency($c->value).'</td>
            <td></td>
            </tr>';
        }
        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="6" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost).'</td>
                <td></td>
            </tr>';
        }
        $summary .= '<tr>
            <td colspan="6" style="text-align: center"><b>Tổng thanh toán('.$this->currency.')</b></td>
            <td style="text-align: right">'.formatCurrency($this->payed_cost).'</td>
            <td></td>
        </tr>';
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center; width: 200px"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá ('.$this->currency.')</b></td>
                    <td style="text-align: center"><b>Thành tiền ('.$this->currency.')</b></td>
                    <td style="text-align: center; width: 100px"><b>Thời gian dự kiến hàng về</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$summary.
            '</tbody>
        </table>';
        return $result;
    }

    public function canCreateBuyContract() {
        return $this->status == 1 && Auth::user()->id == $this->created_by;
    }

    public function syncCosts($costs) {
        if ($costs) {
            $exists = array_filter(array_map("getId", $costs));
            BuyRequestCost::where('buy_request_id', '=', $this->id)
                ->whereNotIn('id', $exists)
                ->delete();
            foreach ($costs as $c) {
                $cost = null;
                if (isset($c['id'])) {
                    $cost = BuyRequestCost::where('buy_request_id', $this->id)
                        ->where('id', $c['id'])->first();
                }
                if (!$cost) {
                    $cost = new BuyRequestCost();
                    $cost->buy_request_id = $this->id;
                }
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->where('type', Cost::NCC_QUOC_TE)->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value = $c['value'];
                if (isset($c['attachment'])) {
                    $file = $c['attachment'];
                    $s3Client = new CmcS3Helper();
                    $attach = $s3Client->putFile($file, 'product_imports');
                    $cost->attachment = $attach;
                }
                $cost->save();
            }
        } else {
            BuyRequestCost::where('buy_request_id', '=', $this->id)
                ->delete();
        }
    }
}
