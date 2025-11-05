<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ExcShortageWarehouseImport extends BaseModel
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->department_id = auth()->user()->info->department_id;
                $model->part_id = auth()->user()->info->part_id;
                $model->created_by = auth()->user()->id;
                $model->save();
            }
        });
    }

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Chờ xử lý',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đã xử lý',
            'type' => 'success'
        ],
        [
            'id' => 6,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public const DANG_TAO = 1;
	public const CHO_DUYET = 2;
	public const DA_DUYET = 3;
	public const DA_HUY = 6;


    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\ExcShortageWarehouseImportLot', 'exc_shortage_warehouse_import_id', 'id');
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_BHNK-". generateCode(5, $this->id);
        $this->save();
    }

    public function supplier()
    {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function canEdit() {
        return ($this->status == 1 || $this->status == 6) && $this->created_by == auth()->user()->id;
    }

    public function canApprove() {
        if ($this->status == 2 && Auth::user()->can('Duyệt phiếu báo hàng thừa, thiếu nhập kho')) return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canCancel()
    {
        if ($this->status == 3 && Auth::user()->can('Duyệt phiếu báo hàng thừa, thiếu nhập kho')) return true;
        if ($this->status == 3 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canView() {
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Duyệt phiếu báo hàng thừa, thiếu nhập kho')) return true;
        return false;
    }

    public function canProcess() {
        // if ($this->created_by == Auth::user()->id) return true;
        if ($this->status == 2 && Auth::user()->can('Duyệt phiếu báo hàng thừa, thiếu nhập kho')) return true;
        return false;
    }

    public static function searchByFilter($request)
    {
        $select = ['*'];
        $query = self::from('exc_shortage_warehouse_imports')
            ->with([
                'employee_create' => withInfo(true),
                'supplier',
            ]);
            if ($request->type == 'approve' && auth()->user()->can('Duyệt phiếu báo hàng thừa, thiếu nhập kho')) {
                $query = $query->whereIn('status', [self::CHO_DUYET]);
            } else if($request->type == 'employee') {
                if (auth()->user()->can('Xem xử lý thừa thiếu nhập kho theo tổng công ty')) {
                } else if (auth()->user()->can('Xem xử lý thừa thiếu nhập kho theo công ty')) {
                    $query->where('company_id', auth()->user()->info->company_id);
                } else $query->where('created_by', auth()->user()->id);
            }else {
                if ($request->created_by) {
                    $query = $query->where('created_by', Auth::user()->id);
                }
            }

        if ($request->code) {
            $query->where('code', $request->code);
        }

        // if ($request->approved_by) {
        //     $query->where('approved_by', $request->approved_by);
        // }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if($request->supplier){
            $query->where('supplier_id', $request->supplier);
        }

        if ($request->warehouse_import_code) {
            $query->where('warehouse_import_code', 'like', '%' . $request->warehouse_import_code . '%');
        }

        if ($request->product_import_request_code) {
            $query->where('product_import_request_code', 'like', '%' . $request->product_import_request_code . '%');
        }

        if ($request->inland_buy_contract_new_code) {
            $query->where('inland_buy_contract_new_code', 'like', '%' . $request->inland_buy_contract_new_code . '%');
        }

        if (!empty($request->ids)) {
            $query->whereNotIn('id', $request->ids);
        }

        if ($request->product_name) {
            $product_name = $request->product_name;
            $query->whereHas('products', function($q) use ($product_name) {
                $q->where(function($q1) use ($product_name) {
                    $q1->where('product_name', 'like', '%' . $product_name . '%')
                    ->orWhere('product_code', 'like', '%' . $product_name . '%');
                });
            });
        }

        if ($request->shrtg_qty) {
            $query->whereHas('products', function($q) {
                $q->whereNotNull('shrtg_qty');
            });
        }

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }


        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->startDate) {
            $query->where('created_at', '=>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<=', $request->endDate);
        }

        return $query->orderBy('created_at', 'desc')->select($select);
    }

    public function syncProducts($products) {
        ExcShortageWarehouseImportLot::where('exc_shortage_warehouse_import_id', $this->id)->delete();
        foreach ($products as $t) {
            $lot = new ExcShortageWarehouseImportLot();
            $lot->exc_shortage_warehouse_import_id = $this->id;
            $lot->product_id = $t['product_id'];
            $lot->unit_id = $t['unit_id'];
            $lot->code = $t['code'];
            $lot->request_qty = $t['request_qty'];
            $lot->qty = $t['qty'];
            $lot->brand_id = $t['brand_id'];
            $lot->brand_name = $t['brand_name'];
            $lot->model_id = $t['model_id'];
            $lot->model_name = $t['model_name'];
            $lot->product_name = $t['product_name'];
            $lot->product_code = $t['product_code'];
            $lot->unit_name = $t['unit_name'];
            $lot->exc_qty = $t['exc_qty'];
            $lot->shrtg_qty = $t['shrtg_qty'];
            $lot->price = $t['price'];
            $lot->currency = $t['currency'];
            $lot->save();
        }
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with('products')->first();

        if ($object->inland_buy_contract_new_code) {
            if ($object->step != 1) {
                $object->inland_buy_contract_new_code = $object->inland_buy_contract_new_code;
                $object->inland_buy_contract_new_id = $object->inland_buy_contract_new_id;
                $object->inland_buy_contract_new_code1 = '';
                $object->inland_buy_contract_new_id1 = '';
            } else {
                $object->inland_buy_contract_new_code1 =  $object->inland_buy_contract_new_code;
                $object->inland_buy_contract_new_id1 = $object->inland_buy_contract_new_id;
                $object->inland_buy_contract_new_code = '';
                $object->inland_buy_contract_new_id = '';
            }
        } else {
            $object->inland_buy_contract_new_code1 = '';
            $object->inland_buy_contract_new_id1 = '';
        }
        return $object;
    }

    public static function getInformationExcShortage($id)
    {
        $req = self::where('w.id', $id)
            ->select(['w.warehouse_import_id','w.warehouse_import_code', 'w.supplier_id',
            'w.warehouse_import_request_id','w.product_import_request_id','w.product_import_request_code','w.inland_buy_contract_new_id', 'w.inland_buy_contract_new_code','w.step','w.invoice2_id','w.invoice2_code', 'w.id as exc_shortage_warehouse_import_id', 'w.code as exc_shortage_warehouse_import_code'])
            ->from('exc_shortage_warehouse_imports as w')
            ->first()
            ->toArray();

        if ($req['inland_buy_contract_new_code']) {
            if ($req['step'] != 1) {
                $req['inland_buy_contract_new_code'] = $req['inland_buy_contract_new_code'];
                $req['inland_buy_contract_new_id'] = $req['inland_buy_contract_new_id'];
                $req['inland_buy_contract_new_code1'] = '';
                $req['inland_buy_contract_new_id1'] = '';
            } else {
                $req['inland_buy_contract_new_code1'] =  $req['inland_buy_contract_new_code'];
                $req['inland_buy_contract_new_id1'] = $req['inland_buy_contract_new_id'];
                $req['inland_buy_contract_new_code'] = '';
                $req['inland_buy_contract_new_id'] = '';
            }
        } else {
            $req['inland_buy_contract_new_code1'] = '';
            $req['inland_buy_contract_new_id1'] = '';
        }

        // Get Product
        $exc_shortage_warehouse_import_lots = ExcShortageWarehouseImportLot::where('exc_shortage_warehouse_import_id', $id)
            ->select(['*', 'code as product_code'])
            ->whereNotNull('shrtg_qty')
            ->with(['product'])
            ->get()
            ->toArray();
        foreach ($exc_shortage_warehouse_import_lots as $k => $w) {
            $exc_shortage_warehouse_import_lots[$k]['supplier_request'] = [''];
            $exc_shortage_warehouse_import_lots[$k]['insurance_request'] = [''];
        }
        $req['products'] = $exc_shortage_warehouse_import_lots;
        return $req;
    }

    public static function printList($objects)
    {
        $rows = '';
        foreach ($objects as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->code)  . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->warehouse_import_code ? str_replace('&', ' &amp; ', $item->warehouse_import_code) : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->product_import_request_id ? str_replace('&', ' &amp; ', $item->product_import_request_code) : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->supplier ? str_replace('&', ' &amp; ', $item->supplier->fullname) : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->inland_buy_contract_new_code ? str_replace('&', ' &amp; ', $item->inland_buy_contract_new_code) : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($status ? $status['name'] : '') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Phiếu nhập kho</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Yêu cầu nhập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 280px"><b>Nhà cung cấp</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    
}
