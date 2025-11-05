<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Contract;
use App\Model\Common\EmployeeManageDepartment;
use Auth;
use DB;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\Unit;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class BorrowExportRequest extends BaseModel
{

    public function product_export_requests () {
        return $this->belongsToMany('App\Model\Warehouse\ProductExportRequest', 'App\Model\Warehouse\BorrowExportRequestHasExportRequest', 'borrow_export_request_id', 'product_export_request_id');
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\BorrowExportRequestProduct', 'parent_id','id');
    }

    public function details () {
        return $this->hasMany('App\Model\Warehouse\BorrowExportRequestProductDetail', 'request_id','id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function getWarehouseIdsAttribute() {
        $product_export_request_ids = BorrowExportRequestHasExportRequest::where('borrow_export_request_id', $this->id)
            ->pluck('product_export_request_id')->toArray();
        return array_unique(ProductExportRequest::whereIn('id', $product_export_request_ids)
            ->pluck('warehouse_id')->toArray());
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'product_export_requests' => function($q) {
                    $q->select([
                        'product_export_requests.id', 'product_export_requests.code'
                    ]);
                },
                'products' => function($q) {
                    $q->where('qty', '>', 0);
                },
                'details' => function($q1) {
                    $q1->with([
                        'product_export_request' => function($q2) {
                            $q2->select(['id', 'code']);
                        },
                        'product_export_request_detail'
                    ]);
                }
            ])
            ->firstOrFail();
        return $result;
    }

    public static function getDataForReturn($id) {
        $object = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->whereRaw('approved_qty > returned_qty')
                        ->select([
                            'id', 'parent_id', 'product_name', 'code', 'model_name', 'unit_name', 'unit_id', 'product_id', DB::raw('1 as detail_type'),
                            'brand_name', 'approved_qty', 'returned_qty', DB::raw('approved_qty - returned_qty as qty')]);
                },
            ])
            ->firstOrFail();
        $result = $object->toArray();
        return $result;
    }

    public static function getDataForBorrowExport($id) {
        $object = self::where('id', $id)
            ->with([
                'product_export_requests' => function($q) {
                    $q->select([
                        'product_export_requests.id', 'product_export_requests.code'
                    ]);
                },
                'products' => function($q) {
                    $q->where('qty', '>', 0)
                        ->with([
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
        $result = $object->toArray();
        foreach($object->products as $i => $p) {
            foreach($p->details as $j => $d) {
                $result['products'][$i]['details'][$j]['product_export_request_detail']['returning_qty'] = $d->product_export_request_detail->getReturningQty(null, null, $id);
            }
        }
        return $result;
    }

    public function getSumAmountAttribute() {
        $sum = 0;
        foreach($this->products as $p) {
            $sum += $p->qty * $p->price;
        }
        return $sum;
    }

    public function getSumQtyAttribute() {
        $sum = 0;
        foreach($this->products as $p) {
            $sum += $p->qty;
        }
        return $sum;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $phieuXuatMuon = [];
        foreach($this->product_export_requests as $product_export_request) {
            array_push($phieuXuatMuon, $product_export_request->code);
        }
        $result['PHIEU_XUAT_MUON'] =  join(", ",$phieuXuatMuon);
        $result['NGUOI_LAP'] =  $this->employee_create->full_name;
        $result['GHI_CHU'] = $this->note ? $this->note : '_____';
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            if ($product->qty <= 0) continue;
            $rowspan = $product->details->count();
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" rowspan="'.$rowspan.'">'.($index + 1).'</td>';
            $data = $data.'<td rowspan="'.$rowspan.'">'.
                '<div>'. $product->product_name .'</div>'.
                '<div> Model: <b>'. $product->model_name .'</b></div>'.
                '<div> Mã: <b>'. $product->code .'</b></div>'.
                '<div> Thương hiệu: <b>'. $product->brand_name .'</b></div>'
            .'</td>';
            $data = $data.'<td style="text-align: center;" rowspan="'.$rowspan.'">'.$product->unit_name.'</td>';
            $data = $data.'<td style="text-align: center;" rowspan="'.$rowspan.'">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td style="text-align: center;" rowspan="'.$rowspan.'">'.formatCurrency($product->price).'</td>';
            $data = $data.'<td style="text-align: right;" rowspan="'.$rowspan.'">'.formatCurrency($product->qty * $product->price).'</td>';
            $data = $data.'<td>'.$product->details[0]->product_export_request->code.'</td>';
            $data = $data.'<td style="text-align: center;">'.formatCurrency($product->details[0]->qty).'</td>';
            $data = $data.'</tr>';
            foreach ($product->details as $index2 => $detail) {
                if ($index2 > 0) {
                    $data = $data.'<tr><td>'.$detail->product_export_request->code.'</td>';
                    $data = $data.'<td style="text-align: center;">'.formatCurrency($detail->qty).'</td>';
                    $data = $data.'</tr>';
                }
            }
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center" rowspan="2"><b>Đơn vị tính</b></td>
                    <td style="text-align: center" colspan="2"><b>Số lượng</b></td>
                    <td style="text-align: center" rowspan="2"><b>Đơn giá</b></td>
                    <td style="text-align: center" rowspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="2"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td class="text-center"><b>Xuất</b></td>
                    <td class="text-center" style="min-width: 120px"><b>Phiếu mượn</b></td>
                    <td class="text-center" style="min-width: 100px"><b>Xuất</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '<tr>
                <td style="text-align: center" colspan="3"><b>Tổng cộng</b></td>
                <td style="text-align: center"><b>'.formatCurrency($this->sum_qty).'</b></td>
                <td></td>
                <td style="text-align: right"><b>'.formatCurrency($this->sum_amount).'</b></td>
                <td colspan="2"></td>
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

        $permissions = [
            'is_all_company' => Auth::user()->can('Xem phiếu hàng mượn theo tổng công ty'),
            'is_company' => Auth::user()->can('Xem phiếu hàng mượn theo công ty'),
            'is_department' => Auth::user()->can('Xem phiếu hàng mượn theo phòng ban'),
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
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'accounting' && Auth::user()->can('Kế toán kho')) {
            $result = $result->where('status', '!=', 0)->where('status', '!=', 3);
        } else if ($request->type == 'for-approve') {
            $result = $result->where('status', 2)->where('company_id', Auth::user()->info->company_id);
        } else if ($request->type == 'return') {
            $result = $result->where('status', 1)->where('created_by', Auth::user()->id);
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

        if (!empty($request->productName)) {
            $ids = BorrowExportRequestProduct::where('product_name', 'like', '%'.$request->productName.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = BorrowExportRequestProduct::where('code', 'like', '%'.$request->productCode.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        $result->where('company_id', Auth::user()->info->company_id);
        $result = $result->where(function ($q) {
            $q->where('created_by', Auth::user()->id)
                ->orWhere('status','!=',3);
        });
        return $result;
    }

    function generateCode() {
        $this->code = "PYCXHM-".generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        if (Auth::user()->can("Kế toán kho") && $this->status != 3) return true;
        // if (in_array(Auth::user()->id, Warehouse::getAccountantIdsOfWarehouses($this->warehouse_ids)) && $this->status != 3) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canApprove() {
        if ($this->status != 2 || !Auth::user()->can("Kế toán kho")) return false;
        // if ($this->status != 2 || !in_array(Auth::user()->id, Warehouse::getAccountantIdsOfWarehouses($this->warehouse_ids))) return false;
        return true;
    }

    public function approve() {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("borrowExportRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname.' vừa duyệt yêu cầu xuất hàng mượn: <b>'.$this->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }

    public function canReturn() {
        if ($this->status != 1) return false;
        $exist = ProductImportRequest::where('borrow_export_request_id', $this->id)
            ->where('is_complete', false)
            ->first();
        if ($exist) return false;
        foreach($this->products as $p) {
            if ($p->approved_qty > $p->returned_qty) return true;
        }
        return false;
    }
}
