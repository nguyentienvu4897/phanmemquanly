<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Accounting\AccountDetail;
use Auth;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\Unit;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Warehouse\PrepickDetail;
use Validator;
use \stdClass;
use Response;
use App\Model\Common\Config;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandBuyContractProductDetail2;
use App\Model\Sale\Firm\Contract\FirmContract;

class PrepickExtendRequest extends BaseModel
{
    public function products () {
        return $this->hasMany('App\Model\Warehouse\PrepickExtendRequestDetail', 'parent_id','id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function manager_approver () {
        return $this->belongsTo('App\Employee', 'manager_approver_id','id');
    }

    public function board_of_manager_approver () {
        return $this->belongsTo('App\Employee', 'board_of_manager_approver_id','id');
    }

    public static function getDataToCreate($employee_id = null) {
        $config = Config::getConfig();
        if(is_null($employee_id)) {
            $employee_id = Auth::user()->id;
        }
        $date = addDays(Carbon::now(), $config->warning_day)->format('Y-m-d');

        $details = PrepickDetail::from('prepick_details as pd')
            ->join('customers as c', 'c.id', '=', 'pd.customer_id')
            ->where('pd.employee_id', $employee_id)
            ->where('pd.expire_date', '<=', $date)
            ->where('pd.company_id', Auth::user()->info->company_id)
            ->where('pd.qty', '>', 0)
            ->select([
                'pd.start_date',
                'pd.created_at',
                'pd.id as prepick_detail_id', 'pd.qty', 'pd.customer_id', 'pd.product_id', 'c.code as customer_code', 'c.fullname as customer_name', 'pd.expire_date', 'pd.objectable_id', 'pd.objectable_type'
            ]);
        $data = Product::from('products as p')
            ->joinSub($details, 'd', function ($join) {
                $join->on('p.id', '=', 'd.product_id');
            })
            ->join('product_models as pm', 'p.model_id', '=', 'pm.id')
            ->select([
                'p.id', 'p.id as product_id', 'p.name as product_name', 'p.code', 'pm.name as model_name', 'd.customer_id',
                'd.customer_code', 'd.customer_name', 'd.qty', 'd.expire_date', 'd.prepick_detail_id', 'd.objectable_id', 'd.objectable_type',
                'd.created_at', 'd.start_date'
            ])
            ->with([
                'units' => withUnits()
            ])
            ->get();

        foreach ($data as $item) {
            if ($item->objectable_type == WarehousePrepickRequest::class) {
                $warehouse_prepick = WarehousePrepickRequest::where('id', $item->objectable_id)->first();
                $product_prepick_request = ProductPrepickRequest::query()->where('id', $warehouse_prepick->product_prepick_request_id)->first();
                if ($product_prepick_request->contractable_id) {
                    $contract = $product_prepick_request->contractable ?? null;
                }
            }
            else if ($item->objectable_type == PrepickExtendRequestDetail::class) {
                $prepick_extend_request_detail = PrepickExtendRequestDetail::find($item->objectable_id);
                if ($prepick_extend_request_detail->contractable_id) {
                    $contract = $prepick_extend_request_detail->contractable ?? null;
                }
            } else if ($item->objectable_type == PrepickTransfer2::class) {
                $prepick_transfer2_detail = PrepickTransfer2Detail::query()->where('parent_id', $item->objectable_id)->where('product_id', $item->product_id)->first();
                if ($prepick_transfer2_detail->contractable_id) {
                    $contract = $prepick_transfer2_detail->contractable ?? null;
                }
            } else {
                $contract = null;
            }
            if (isset($contract) && $contract) {
                $item->contractable_id = $contract->id;
                $item->contractable_type = get_class($contract);
                $item->contractable_code = $contract->code;
            } else {
                $item->contractable_id = null;
                $item->contractable_type = null;
                $item->contractable_code = null;
            }
        }

        return $data;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'products' => function($q) {
                    $q->where('need_extend', true)
                        ->with([
                            'detail' => function($q1) {
                                $q1->with([
                                    'customer' => function($q2) {
                                        $q2->select(['id', 'fullname', 'code']);
                                    }
                                ]);
                            },
                            'units'=> withUnits()
                        ]);
                }
            ])
            ->firstOrFail();
        // $switch = false;
        // $switch = $result->checkSwitchApprove();
        // $result = $result->toArray();
        // $result['switch'] = $switch;
        return $result;
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'products' => function($q) {
                    $q->where('need_extend', true)
                        ->with([
                            'detail' => function($q1) {
                                $q1->with([
                                    'customer' => function($q2) {
                                        $q2->select(['id', 'fullname', 'code']);
                                    }
                                ]);
                            },
                        ]);
                }
            ])
            ->firstOrFail();
        // $switch = false;
        // $switch = $result->checkSwitchApprove();
        // $result = $result->toArray();
        // $result['switch'] = $switch;
        return $result;
    }

    public static function getDataForShowForApprove($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'products' => function($q) {
                    $q->with([
                            'detail' => function($q1) {
                                $q1->with([
                                    'customer' => function($q2) {
                                        $q2->select(['id', 'fullname', 'code']);
                                    }
                                ]);
                            },
                        ]);
                }
            ])
            ->firstOrFail();
        return $result;
    }


    public function checkSwitchApprove() {
        $switch = false;
        $total_amount = 0;
        foreach ($this->products as $product) {
            if ($product->contractable_id) {
                $ac = AccountDetail::query()->select([DB::raw('SUM(money_value_exchange) as has')])
                ->where('contractable_id', $product->contractable_id)->where('contractable_type', $product->contractable_type)
                ->where('account_id', 22)->whereIn('invoiceable_type', [BillIncome::class, BillAdjustDept::class, BillIncomeReport::class])
                ->where('type', 2)
                ->first();
                $company = auth()->user()->info->company;
                $prepick_contract_types = $company->prepick_contract_types ?? [];
                $code = '';
                if ($product->contractable_type == FirmContract::class && $product->contractable->type == FirmContract::HOP_DONG) {
                    $code = 'ban_hang';
                } else if ($product->contractable_type == FirmContract::class && $product->contractable->type == FirmContract::HOP_DONG_DU_AN) {
                    $code = 'du_an';
                } else if ($product->contractable_type == FirmContract::class && $product->contractable->type == FirmContract::DON_HANG_NGUYEN_TAC) {
                    $code = 'nguyen_tac';
                } else if ($product->contractable_type == WrServiceContract::class) {
                    $code = 'dich_vu';
                }
                $index = array_find_index($prepick_contract_types, function ($q) use ($code) {
                    return $q['code'] == $code;
                });
                $percent = 0;
                if ($index > -1) {
                    $percent = $prepick_contract_types[$index]['percent'];
                }
                if ($product->contractable->total_after_vat != 0 && ($ac->has / $product->contractable->total_after_vat * 100) < $percent) {
                    $switch = true;
                }
            } else {
                $data = $product->product->data;
                $total_amount += $data['base_price'] * $product->extend_qty;

                $prepick_other_value = auth()->user()->info->company->prepick_other_value;
                if ($total_amount > $prepick_other_value) {
                    $switch = true;
                }
            }
        }
        return $switch;
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('prepickExtendRequest.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index=>$item) {
            if ($item->status == 1) {
                $status = 'Đã duyệt';
            } else if ($item->status == 2) {
                $status = 'Chờ KT duyệt';
            } else if ($item->status == 3) {
                $status = 'Đang tạo';
            } else if ($item->status == 4) {
                $status = 'Chờ BGĐ duyệt';
            } else if ($item->status == 5) {
                $status = 'Chờ TP duyệt';
            }

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approver ? $item->approver->fullname : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approved_time ? Carbon::parse($item->approved_time)->format("d/m/Y") :'').'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $status .'</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px;"><b>Mã phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Ngày duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        $result['COLSPAN'] = 8;
        $result['WIDTH'] = 1190;
        $result['TYPE'] = 'detail';
        $result['TITLE'] = 'Phiếu yêu cầu gia hạn giữ';
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        foreach ($this->products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.
                '<span>'.$product->product_name.'</span><br>'.
                '<span style="font-weight: bold">Model: </span>'.$product->model_name.'<br>'.
                '<span style="font-weight: bold">Mã hàng hóa: </span>'.$product->code
            .'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.($product->detail ? $product->detail->customer->code.' - '.$product->detail->customer->fullname : '').'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.$product->contractable_code.'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. $product->unit_name .'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.formatCurrency($product->extend_qty).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.($product->detail ? Carbon::parse($product->detail->expire_date)->format('d/m/Y') : '').'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.($product->new_expire_date ? Carbon::parse($product->new_expire_date)->format('d/m/Y') : '').'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 380px;"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px;"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>Đơn vị tính</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>Cần gia hạn</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Hạn giữ hiện tại</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Hạn giữ mới</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.'
            </tbody>
        </table>';
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
        ]);

        if ($request->type == 'all') {
            if (Auth::user()->can('Xem phiếu hàng giữ theo tổng công ty')) {
            } else if (Auth::user()->can('Xem phiếu hàng giữ theo công ty')) {
                $result = $result->where('company_id', Auth::user()->info->company_id);
            } else if (Auth::user()->can('Xem phiếu hàng giữ theo phòng ban')) {
                $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $result = $result->whereIn('department_id', $departments);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        }
        else if ($request->type == 'accounting') {
            $result = $result->where('status', '<>', 0)->where('status', '<>', 3)
                ->where('company_id', Auth::user()->info->company_id);
        } elseif ($request->type == 'waiting_approve') {
            $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
            $result = $result->where('company_id', auth()->user()->info->company_id)->where(function ($q) use ($departments) {
                if (auth()->user()->can('Kế toán duyệt hàng giữ')) {
                    $q->where('status', 2);
                } elseif (auth()->user()->can('Ban giám đốc duyệt hàng giữ')) {
                    $q->where('status', 4);
                } elseif (auth()->user()->can('Trưởng phòng duyệt hàng giữ')) {
                    $q->where('status', 5)->whereIn('department_id', $departments);
                } else {
                    $q->where('created_by', auth()->user()->id);
                }
            });
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->customer)) {
            $detail_ids = PrepickDetail::where('customer_id', $request->customer)->pluck('id')->toArray();
            $ids = PrepickExtendRequestDetail::whereIn('prepick_detail_id', $detail_ids)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->contract)) {
            $ids = PrepickExtendRequestDetail::where('contractable_code', 'like', '%'.$request->contract.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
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
            $ids = PrepickExtendRequestDetail::where('product_name', 'like', '%'.$request->product.'%')
                                    ->orWhere('code', 'like', '%'.$request->product.'%')
                                    ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->productName)) {
            $ids = PrepickExtendRequestDetail::where('product_name', 'like', '%'.$request->productName.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = PrepickExtendRequestDetail::where('code', 'like', '%'.$request->productCode.'%')->pluck('parent_id')->toArray();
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
        $this->code = "PGHHG-".generateCode(5, $this->id);
        $this->save();
    }

    public function validateProducts($products) {
        $valid = false;
        $result = [
            'result' => true
        ];
        foreach ($products as $p) {
            if ($p['extend_qty'] > 0 && $p['need_extend'] == 'true') $valid = true;
            if ($p['extend_qty'] <= 0 || $p['need_extend'] != 'true') continue;
            $detail = PrepickDetail::findOrFail($p['prepick_detail_id']);
            if ($detail->qty < $p['extend_qty'] * Product::getUnitCoefficient($p['product_id'], $p['unit_id'])) {
                $result = [
                    'result' => false,
                    'message' => 'Hàng '.$detail->stock->product->name.' không đủ số lượng'
                ];
            }
        }
        if (!$valid) {
            $result = [
                'result' => false,
                'message' => 'Chưa chọn hàng nào'
            ];
        }
        return $result;
    }

    public function validateApproveProducts($products) {
        $valid = false;
        $result = [
            'result' => true
        ];
        foreach ($products as $p) {
            if ($p['extend_qty'] > 0 && $p['need_extend']) $valid = true;
            if ($p['extend_qty'] <= 0 || !$p['need_extend']) continue;
            $detail = PrepickDetail::findOrFail($p['prepick_detail_id']);
            if ($detail->qty < $p['extend_qty'] * Product::getUnitCoefficient($p['product_id'], $p['unit_id'])) {
                $result = [
                    'result' => false,
                    'message' => 'Hàng '.$detail->product->name.' không đủ số lượng'
                ];
            }
        }
        if (!$valid) {
            $result = [
                'result' => false,
                'message' => 'Chưa chọn hàng nào'
            ];
        }
        return $result;
    }

    public function syncProducts($products) {
        PrepickExtendRequestDetail::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $detail = new PrepickExtendRequestDetail();
            $detail->product_id = $p['product_id'];
            $detail->product_name = $product->name;
            $detail->need_extend = ($p['need_extend'] == 'true' && $p['extend_qty'] > 0) ? 1 : 0;
            $detail->model_id = $product->model_id;
            $detail->model_name = $product->model->name;
            $detail->unit_id = $unit->id;
            $detail->unit_name = $unit->name;
            $detail->code = $product->code;
            $detail->parent_id = $this->id;
            $detail->unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
            $detail->extend_qty = $p['extend_qty'];
            $detail->prepick_detail_id = $p['prepick_detail_id'];
            $detail->new_expire_date = isset($p['new_expire_date']) ? $p['new_expire_date'] : $detail->detail->expire_date;
            $detail->contractable_code = $p['contractable_code'] ?? '';
            $detail->contractable_id = $p['contractable_id'] ?? '';
            $detail->contractable_type = $p['contractable_type'] ?? '';
            $detail->save();
        }
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        if ((Auth::user()->can('Kế toán duyệt hàng giữ') || Auth::user()->can('Ban giám đốc duyệt hàng giữ') || Auth::user()->can('Trưởng phòng duyệt hàng giữ')) && $this->status != 3 && Auth::user()->info->company_id == $this->company_id) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->info->company_id == $this->company_id && Auth::user()->can('Kế toán duyệt hàng giữ');
    }

    public function canBKSApprove() {
        return $this->status == 4 && auth()->user()->info->company_id == $this->company_id && auth()->user()->can('Ban giám đốc duyệt hàng giữ');
    }

    public function canTPApprove() {
        $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
        return $this->status == 5 && auth()->user()->info->company_id == $this->company_id && auth()->user()->can('Trưởng phòng duyệt hàng giữ') && (in_array($this->department_id, $departments) || auth()->user()->hasRole('Super Admin'));
    }

    public function approve() {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("prepickExtendRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname.' vừa duyệt yêu cầu gia hạn hàng giữ: <b>'.$this->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }

    public function send() {
        $notifications = [];
        foreach(Warehouse::getAccountantIds($this->warehouse_id) as $user) {
            $notification = [
                'url' => route("prepickExtendRequest.show", $this->id, false),
                'content' => Auth::user()->fullname." vừa tạo yêu cầu gia hạn hàng giữ: <b>".$this->code."</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            array_push($notifications, $notification);
        }
        Notification::insert($notifications);

        $message = [
            'url' => route("prepickExtendRequest.show", $this->id, false),
            'content' => Auth::user()->fullname." vừa tạo yêu cầu gia hạn hàng giữ: <b>".$this->code."</b>",
            'sender_name' => Auth::user()->fullname,
            'sender_avatar' => Auth::user()->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("ke_toan_kho".$this->warehouse_id, json_encode($message));
    }

    public function updateWarehouse() {
        foreach($this->products as $p) {
            if (!$p->need_extend || !$p->extend_qty) continue;
            $qty = $p->extend_qty * $p->unit_coefficient;
            $prepick_stock_detail = PrepickDetail::find($p->prepick_detail_id);
            if ($p->new_expire_date == $prepick_stock_detail->expire_date) continue;
            $prepick_log = new PrepickLog();
            $prepick_log->prepick_detail_id = $prepick_stock_detail->id;
            $prepick_log->objectable_id = $p->id;
            $prepick_log->objectable_type = PrepickExtendRequestDetail::class;
            $prepick_log->qty_before = $prepick_stock_detail->qty;
            $prepick_log->change = - $qty;

            $prepick_stock_detail->qty -= $qty;
            $prepick_stock_detail->save();

            $prepick_log->qty_after = $prepick_stock_detail->qty;
            $prepick_log->save();

            $to_prepick_stock_detail = PrepickDetail::where('employee_id', $prepick_stock_detail->employee_id)
                ->where('customer_id', $prepick_stock_detail->customer_id)
                ->where('product_id', $prepick_stock_detail->product_id)
                ->where('expire_date', $p->new_expire_date)
                ->first();
            if (!$to_prepick_stock_detail) {
                $to_prepick_stock_detail = new PrepickDetail();
                $to_prepick_stock_detail->product_id = $prepick_stock_detail->product_id;
                $to_prepick_stock_detail->employee_id = $prepick_stock_detail->employee_id;
                $to_prepick_stock_detail->customer_id = $prepick_stock_detail->customer_id;
                $to_prepick_stock_detail->expire_date = $p->new_expire_date;
                $to_prepick_stock_detail->start_date = $prepick_stock_detail->start_date;

                $to_prepick_stock_detail->objectable_id = $p->id;
                $to_prepick_stock_detail->objectable_type = get_class($p);

                $to_prepick_stock_detail->qty = 0;
            }
            $to_prepick_log = new PrepickLog();
            $to_prepick_log->qty_before = $to_prepick_stock_detail->qty;
            $to_prepick_log->objectable_id = $p->id;
            $to_prepick_log->objectable_type = PrepickExtendRequestDetail::class;
            $to_prepick_log->change = $qty;

            $to_prepick_stock_detail->qty += $qty;
            $to_prepick_stock_detail->save();

            $to_prepick_log->prepick_detail_id = $to_prepick_stock_detail->id;
            $to_prepick_log->qty_after = $to_prepick_stock_detail->qty;

            $to_prepick_log->save();
        }
    }
}
