<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use Auth;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\ProductUnit;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WarehousePrepickRequest extends BaseModel
{
    public CONST DANG_TAO = 3;

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $productPrepickRequest = $model->product_prepick_request;
            $employee_create = $productPrepickRequest->employee_create;
            $model->employee_created_request_id = $employee_create->id;
            $model->company_id = $employee_create->info->company_id;
            $model->department_id = $employee_create->info->department_id;
            $model->part_id = $employee_create->info->part_id;
            $model->save();
        });
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\ProductPrepickRequest', 'product_prepick_request_id','id');
    }

    public function product_prepick_request() {
        return $this->belongsTo('App\Model\Warehouse\ProductPrepickRequest', 'product_prepick_request_id','id');
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\WarehousePrepickRequestDetail', 'parent_id','id');
    }

    public function customer () {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id','id');
    }

    public function getIsCompletedAttribute() {
        return $this->status == 1;
    }

    public function prepickDetails()
    {
        return $this->morphMany('App\Model\Warehouse\PrepickDetail','objectable');
    }

    public static function getDataForEdit($id) {
        $req = WarehousePrepickRequest::where('id', $id)
            ->with([
                'parent' => function($query) {
                    $query->with([
                        'contractable' => function($q) {
                            $q->select(['id', 'code', 'type', 'total_after_vat']);
                        },
                        'employee_create' => withInfo(true),
                        'customer' => function($q) {
                            $q->select(['id', 'code']);
                        }
                    ]);
                },
                'products',
                'employee_create' => withInfo(),
            ])
            ->firstOrFail();
        $switch = false;
        $object = $req->parent;
        $switch = $object->checkSwitchApprove();

        $result = $req->toArray();
        $result['switch'] = $switch;
        return $result;
    }

    public static function getDataForShow($id) {
        $result = WarehousePrepickRequest::where('id', $id)
            ->with([
                'parent' => function($query) {
                    $query->with([
                        'contract' => function($q) {
                            $q->select(['id', 'code']);
                        },
                        'service_contract' => function($q) {
                            $q->select(['id', 'code']);
                        },
                        'employee_create' => withInfo(true),
                        'contractable'
                    ]);
                },
                'products' => function($q) {
                    $q->where('need_export', true);
                },
                'customer' => function($q) {
                    $q->select(['id', 'code']);
                },
                'employee_create' => withInfo(),
            ])
            ->firstOrFail();
        return $result;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['LOAI_YEU_CAU'] = array_find_el(ProductPrepickRequest::TYPES, function ($item) {
            return $item['id'] == $this->type;
        })['name'];
        if ($this->type != ProductPrepickRequest::XUAT_GIU_KHAC) {
            $result['SO_HOP_DONG'] = '<b>Hợp đồng: </b>'.$this->parent->contractable ? $this->parent->contractable->code : '';
        }
        $result['SO_PHIEU'] = $this->code;
        $result['YCXH'] = $this->parent->code;
        $result['KHACH_HANG'] = $this->customer->code .' - '. $this->customer_name;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['HAN_GIU'] = Carbon::parse($this->expire_date)->format('d/m/Y');
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = WarehousePrepickRequestDetail::where('parent_id', $this->id)
			->where('need_export', true)
			->with(['brand', 'unit'])->get();
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word;">'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word;">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word;">'.$product->code.'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word;">'.$product->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center">'.formatCurrency($product->qty).'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '<tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center" colspan="5"><b>Tổng cộng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>'.formatCurrency($this->sum_qty).'</b></td>
            </tr>
            </tbody>
        </table>';
        return $result;
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index=>$item) {
            if ($item->status == 1) {
                $status = 'Đã duyệt';
            } else if ($item->status == 3) {
                $status = 'Đang tạo';
            } else if ($item->status == 4) {
                $status = 'Chờ duyệt';
            }

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->parent ? str_replace('&', ' &amp; ', $item->parent->code) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->parent ? $item->parent->employee_create->fullname : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->parent ? $item->parent->employee_create->info->department->name : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($status) .'</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Mã phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>YCXG</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Phòng yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public function getSumQtyAttribute() {
        $result = 0;
        foreach($this->products as $p) {
            if ($p->need_export) $result += $p->qty;
        }
        return $result;
    }

    public static function searchByFilter($request) {
        $result = WarehousePrepickRequest::with([
            'employee_create' => withInfo(),
            'product_prepick_request' => function($q) {
                $q->select(['id', 'code']);
            }
        ]);

        if ($request->type == 'all' && Auth::user()->can("Trưởng phòng kế toán")) {
            if (Auth::user()->can('Xem phiếu hàng giữ theo tổng công ty')) {
            } elseif (Auth::user()->can('Xem phiếu hàng giữ theo công ty')) {
                $result = $result->where('company_id', Auth::user()->info->company_id);
            } elseif (Auth::user()->can('Xem phiếu hàng giữ theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('department_id')
                    ->toArray();
                $result = $result->whereIn('department_id', $department_ids);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else if($request->type == 'for-approve') {
            $result = $result->where('company_id', auth()->user()->info->company_id)->where(function ($q) {
                if (Auth::user()->can("Trưởng phòng kế toán")) {
                    $q->orWhere('status', '=', self::DANG_TAO)->where('created_by', Auth::user()->id);
                }
                if (Auth::user()->can("Ban kiểm soát duyệt giữ hàng")) {
                    $q->orWhere('status', '=', 4);
                }
            });
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->product_prepick_request_code)) {
            $product_prepick_request = ProductPrepickRequest::where('code', 'like', '%'.$request->product_prepick_request_code.'%')->pluck('id')->toArray();
            $result = $result->whereIn('product_prepick_request_id', $product_prepick_request);
        }

        if (!empty($request->employee_request)) {
            $result = $result->where('employee_created_request_id', $request->employee_request);
        }

        if (!empty($request->product)) {
            $ids = WarehousePrepickRequestDetail::where('product_name', 'like', '%'.$request->product.'%')
                    ->orWhere('code', 'like', '%'.$request->product.'%')
                    ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<', addDay($request->endDate));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function validateProducts($products) {
        $employee_id = $this->parent->created_by;
        foreach ($products as $p) {
            if ($p['need_export'] != 'true' || !$p['qty']) continue;
            $product = ProductPrepickRequestDetail::where('parent_id', $this->product_prepick_request_id)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->firstOrFail();
                $params = [
                    'unit_id' => $product->unit_id,
                    'employee_id' => $employee_id
                ];
            $stock = Product::getAccountingStockDetail($p['product_id'], [], $params);
            if (!$stock || (($stock->in_stock  - $stock->in_promotion_stock) < ($p['qty'] * $stock->unit_coefficient))) return false;
        }
        return true;
    }

    public function syncProducts($products) {
        WarehousePrepickRequestDetail::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = ProductPrepickRequestDetail::where('parent_id', $this->product_prepick_request_id)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->firstOrFail();
            $detail = new WarehousePrepickRequestDetail();
            $detail->product_id = $p['product_id'];
            $detail->product_name = $product->product_name;
            $detail->need_export = ($p['need_export'] == 'true' && $p['qty'] > 0) ? 1 : 0;;
            $detail->model_id = $product->model_id;
            $detail->model_name = $product->model_name;
            $detail->unit_id = $product->unit_id;
            $detail->unit_name = $product->unit_name;
            $detail->brand_id = $product->brand_id;
            $detail->brand_name = $product->brand_name;
            $detail->code = $product->code;
            $detail->avatar = $product->avatar;
            $detail->qty = $p['qty'];
            $detail->parent_id = $this->id;
            $detail->save();
        }
    }

    public function updateWarehouse() {
        $employee_id = $this->parent->created_by;
        foreach ($this->products as $p) {
            if (!$p->need_export || !$p->qty) continue;
            $unit = ProductUnit::where('product_id', $p->product_id)
                ->where('unit_id', $p->unit_id)
                ->firstOrFail();
            $qty = $p->qty * $unit->unit_coefficient;
            $p->prepick_qty = $qty;
            $p->save();

            $prepick_detail = PrepickDetail::query()
                ->where('product_id', $p->product_id)
                ->where('employee_id', $employee_id)
                ->where('customer_id', $this->customer_id)
                ->where('expire_date', $this->expire_date)
                ->where('company_id', $this->company_id)
                ->first();
            if (!$prepick_detail) {
                $prepick_detail = new PrepickDetail();
                $prepick_detail->objectable_id = $this->id;
                $prepick_detail->objectable_type = self::class;
                $prepick_detail->product_id = $p->product_id;
                $prepick_detail->employee_id = $employee_id;
                $prepick_detail->customer_id = $this->customer_id;
                $prepick_detail->expire_date = $this->expire_date;
                $prepick_detail->start_date = Carbon::now();
                $prepick_detail->qty = 0;

            }
            $prepick_log = new PrepickLog();
            $prepick_log->objectable_id = $p->id;
            $prepick_log->objectable_type = get_class($p);
            $prepick_log->qty_before = $prepick_detail->qty;
            $prepick_log->change = $qty;

            $prepick_detail->qty += $qty;
            $prepick_detail->company_id = $this->company_id;
            $prepick_detail->save();

            $prepick_log->prepick_detail_id = $prepick_detail->id;
            $prepick_log->qty_after = $prepick_detail->qty;
            $prepick_log->save();

        }

        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();
    }

    function generateCode() {
        $this->code = "PXG-".generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if (Auth::user()->isWarehouseAccountant($this->warehouse_id)) return true;
        if (Auth::user()->id == $this->created_by) return true;
        if ($this->canApprove()) return true;
        return false;
    }

    public function canApprove() {
        return $this->status == 4 && auth()->user()->info->company_id = $this->company_id && auth()->user()->can('Ban kiểm soát duyệt giữ hàng');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('warehousePrepickRequest.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }
}
