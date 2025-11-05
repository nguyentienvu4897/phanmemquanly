<?php

namespace App\Model\Warehouse;

use App\Employee;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\Unit;
use Auth;
use DB;
use \Carbon\Carbon;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Sale\Firm\Contract\FirmContract;

class PrepickTransfer2 extends BaseModel
{
	protected $table = 'prepick_transfer2';

	public CONST KHONG_DUYET = 3;
	public CONST CHO_KT_DUYET = 2;
	public CONST DA_DUYET = 1;
	public CONST CHO_BKS_DUYET = 4;
	public CONST CHO_TP_DUYET = 5;

	public CONST STATUSES = [
            [
                'id' => self::CHO_KT_DUYET,
                'name' => 'Chờ KT duyệt',
                'type' => 'warning'
            ],
            [
                'id' => self::DA_DUYET,
                'name' => 'Đã duyệt',
                'type' => 'success'
            ],
            [
                'id' => self::KHONG_DUYET,
                'name' => 'Không duyệt',
                'type' => 'danger'
            ],
            [
                'id' => self::CHO_BKS_DUYET,
                'name' => 'Chờ BGĐ duyệt',
                'type' => 'warning'
            ],
            [
                'id' => self::CHO_TP_DUYET,
                'name' => 'Chờ TP duyệt',
                'type' => 'warning'
            ],
		];

    public function to_employee() {
        return $this->belongsTo('App\Employee', 'to_employee_id','id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function manager_approver() {
        return $this->belongsTo('App\Employee', 'manager_approver_id','id');
    }

    public function board_of_manager_approver() {
        return $this->belongsTo('App\Employee', 'board_of_manager_approver_id','id');
    }

    public function to_customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'to_customer_id','id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

	public function products() {
        return $this->hasMany(PrepickTransfer2Detail::class, 'parent_id','id');
    }

    public function prepickDetails()
    {
        return $this->morphMany('App\Model\Warehouse\PrepickDetail','objectable');
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'to_employee' => withInfo(true),
                'products' => function($q) {
                    $q->with([
						'prepickDetail' => function($q) {
							$q->with([
								'customer' => function($q) {
									$q->select([
										'id', 'fullname', 'code'
									]);
								}
							]);
						}
					]);
                },
                'to_customer' => function($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(true),
            'to_employee' => withInfo(true),
            'approver' => withInfo(),
            'to_customer' => function($q) {
                $q->select(['id', 'fullname', 'code']);
            },
        ]);

        if ($request->type == 'all') {
            if (Auth::user()->can('Xem phiếu hàng giữ theo tổng công ty')) {
            } else if (Auth::user()->can('Xem phiếu hàng giữ theo công ty')) {
                $result->where('company_id', Auth::user()->info->company_id);
            } elseif (Auth::user()->can('Xem phiếu hàng giữ theo phòng ban')) {
                $departments = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                $result->whereIn('department_id', $departments);
            } else {
                $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } elseif ($request->type == 'approve') {
            $departments = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
            $result->where('company_id', Auth::user()->info->company_id)
            ->where(function ($q) use ($departments) {
                if (auth()->user()->can('Kế toán duyệt hàng giữ') || auth()->user()->can('Ban giám đốc duyệt hàng giữ') || auth()->user()->can('Trưởng phòng duyệt hàng giữ')) {
                    if (auth()->user()->can('Kế toán duyệt hàng giữ')) {
                        $q->orWhere('status', self::CHO_KT_DUYET);
                    }
                    if (auth()->user()->can('Ban giám đốc duyệt hàng giữ')) {
                        $q->orWhere('status', self::CHO_BKS_DUYET);
                    }
                    if (auth()->user()->can('Trưởng phòng duyệt hàng giữ')) {
                        $employee_ids = Department::whereIn('departments.id', $departments)
                                ->leftJoin('employee_infos', 'departments.id', '=', 'employee_infos.department_id')
                                ->leftJoin('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
                                ->select(['employees.id as id'])->pluck('id')->toArray();
                        $q->orWhere(function($q) use ($employee_ids) {
                            $q->where('status', self::CHO_TP_DUYET)->whereIn('to_employee_id', $employee_ids);
                        });
                    }
                } else {
                    $q->where('created_by', auth()->user()->id);
                }
            });
        } else {
            $result->where('created_by', Auth::user()->id);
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

        if (!empty($request->to_employee)) {
            $result = $result->where('to_employee_id', $request->to_employee);
        }

        if (!empty($request->to_customer)) {
            $result = $result->where('to_customer_id', $request->to_customer);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->contract_code)) {
            $ids = PrepickTransfer2Detail::where('contractable_code','LIKE','%'.$request->contract_code.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->product)) {
            $result->whereHas('products', function ($sql) use ($request) {
                $sql->where('product_name', 'like', '%'.$request->product.'%');
            })->orWhereHas('products.product', function ($sql)  use ($request) {
                $sql->where('code', $request->product);
            });
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'LIKE', "%$request->code%");
        }

        if (!empty($request->get('startDate'))) {
            $result = $result->whereDate('created_at', '>=', $request->startDate);
        }

        if (!empty($request->get('endDate'))) {
            $result = $result->whereDate('created_at', '<=', $request->endDate);
        }
        $result = $result->where('company_id', Auth::user()->info->company_id);
        return $result;
    }

    public function canView() {
        return true;
    }

    public function canEdit() {
        return $this->status == self::KHONG_DUYET && Auth::user()->id == $this->created_by;
    }

    public function canApprove() {
        return $this->status == self::CHO_KT_DUYET && Auth::user()->can('Kế toán duyệt hàng giữ') && Auth::user()->info->company_id == $this->company_id;
    }

    public function canBKSApprove() {
        return $this->status == self::CHO_BKS_DUYET && Auth::user()->can('Ban giám đốc duyệt hàng giữ') && Auth::user()->info->company_id == $this->company_id;
    }

    public function canTPApprove() {
        $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
        return $this->status == self::CHO_TP_DUYET && Auth::user()->can('Trưởng phòng duyệt hàng giữ') && Auth::user()->info->company_id == $this->company_id && in_array($this->to_employee->info->department_id, $departments);
    }

    public function send() {
        foreach(Employee::getAccoungtingWarehouses(Auth::user()->info->company_id) as $user) {
			NotificationHelper::sendNotify($user, route("PrepickTransfer2.show", $this->id, false), Auth::user()->fullname." vừa tạo yêu cầu điều chuyển hàng giữ <b>".$this->code."</b>");
        }
    }

	public function syncProducts($products) {
		PrepickTransfer2Detail::where('parent_id', $this->id)->delete();
		foreach($products as $p) {
			$product = Product::find($p['product_id']);
			$detail = new PrepickTransfer2Detail;
			$detail->parent_id = $this->id;
			$detail->product_id = $product->id;
			$detail->product_name = $product->name;
			$detail->code = $product->code;
			$detail->unit_name = $product->base_unit->name;
			$detail->unit_id = $product->base_unit->id;
			$detail->from_prepick_detail_id = $p['from_prepick_detail_id'];
			$detail->qty = $p['qty'];
			$detail->approve = true;
            $detail->contractable_id = $p['contractable_id'] ?? '';
            $detail->contractable_code = $p['contractable_code'] ?? '';
            $detail->contractable_type = $p['contractable_type'] ?? '';

			$detail->save();
		}
	}

	public function approve($request) {
        if ($this->status == self::CHO_TP_DUYET) {
            $this->manager_approved_comment = $request->approver_comment;
        }
        if ($this->status == self::CHO_BKS_DUYET) {
            $this->board_of_manager_approved_comment = $request->approver_comment;
        }
        if ($this->status == self::CHO_KT_DUYET) {
            $this->approver_comment = $request->approver_comment;
        }
        $url = route("PrepickTransfer2.show", $this->id, false);

        if ($request->status == self::CHO_KT_DUYET) {
            $this->approver_id = Auth::user()->id;
            $this->approved_time = Carbon::now();
            $this->status = self::DA_DUYET;
            foreach($request->products as $p) {
                $detail = PrepickTransfer2Detail::where('id', $p['id'])
                    ->where('parent_id', $this->id)
                    ->first();
                if ($detail) {
                    if (setDefault($p, 'approve', 'false') !== 'true') {
                        $detail->approve = false;
                        $detail->save();
                    } else {
                        $detail->approve = true;
                        $detail->save();
                        $detail->updateWarehouse();
                    }
                }
            }

            $this->save();
            NotificationHelper::sendNotify($this->created_by, $url, Auth::user()->fullname." vừa duyệt yêu cầu điều chuyển hàng giữ <b>".$this->code."</b>");
        }
        if ($request->status == self::CHO_BKS_DUYET) {
            $this->expire_date = $request->expire_date;
            $this->board_of_manager_approver_id = Auth::user()->id;
            $this->board_of_manager_approved_time = Carbon::now();
            $this->status = self::CHO_KT_DUYET;
            $this->save();

            $content = "Bạn có một yêu cầu xuất giữ cần duyệt: <b>".$this->code."</b>";
            NotificationHelper::sendNotifyWithPermission('Kế toán duyệt hàng giữ', $url, $content, true);
            NotificationHelper::sendNotify($this->created_by, $url, Auth::user()->fullname." vừa chuyển duyệt yêu cầu điều chuyển hàng giữ <b>".$this->code."</b>");
        }
        if ($request->status == self::CHO_TP_DUYET) {
            if ($this->checkSwitchApprove()) {
                $this->status = self::CHO_BKS_DUYET;
                $content = "Bạn có một yêu cầu xuất giữ cần duyệt: <b>".$this->code."</b>";
                NotificationHelper::sendNotifyWithPermission('Ban giám đốc duyệt hàng giữ', $url, $content, true);
            } else {
                $this->status = self::CHO_KT_DUYET;
                $content = "Bạn có một yêu cầu xuất giữ cần duyệt: <b>".$this->code."</b>";
                NotificationHelper::sendNotifyWithPermission('Kế toán duyệt hàng giữ', $url, $content, true);
            }
            $this->manager_approver_id = Auth::user()->id;
            $this->manager_approved_time = Carbon::now();
            $this->save();

            NotificationHelper::sendNotify($this->created_by, $url, Auth::user()->fullname." vừa chuyển duyệt yêu cầu điều chuyển hàng giữ <b>".$this->code."</b>");
        }
        if ($request->status == self::KHONG_DUYET) {
            if ($this->status == self::CHO_TP_DUYET) {
                $this->manager_approver_id = Auth::user()->id;
                $this->manager_approved_time = Carbon::now();
            }
            if ($this->status == self::CHO_BKS_DUYET) {
                $this->board_of_manager_approver_id = Auth::user()->id;
                $this->board_of_manager_approved_time = Carbon::now();
            }
            if ($this->status == self::CHO_KT_DUYET) {
                $this->approver_id = Auth::user()->id;
                $this->approved_time = Carbon::now();
            }
            $this->status = self::KHONG_DUYET;
            $this->save();
            NotificationHelper::sendNotify($this->created_by, $url, Auth::user()->fullname." đã không duyệt yêu cầu điều chuyển hàng giữ <b>".$this->code."</b>");
        }
	}

	function generateCode() {
        $this->code = "ĐCHG-".generateCode(5, $this->id);
        $this->save();
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('PrepickTransfer2.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function checkSwitchApprove() {
        $products = $this->products;
        $switch = false;
        $total_amount = 0;
        if ($products) {
            foreach ($products as $product) {
                if ($product['contractable_id']) {
                    $ac = AccountDetail::query()->select([DB::raw('SUM(money_value_exchange) as has')])
                    ->where('contractable_id', $product['contractable_id'])->where('contractable_type', $product['contractable_type'])
                    ->where('account_id', 22)->whereIn('invoiceable_type', [BillIncome::class, BillAdjustDept::class, BillIncomeReport::class])
                    ->where('type', 2)
                    ->first();
                    $company = auth()->user()->info->company;
                    $prepick_contract_types = $company->prepick_contract_types ?? [];
                    $code = '';
                    if ($product['contractable_type'] == FirmContract::class) {
                        $contractable = FirmContract::find($product['contractable_id']);
                        if ($contractable->type == FirmContract::HOP_DONG) {
                            $code = 'ban_hang';
                        } else if ($contractable->type == FirmContract::HOP_DONG_DU_AN) {
                            $code = 'du_an';
                        } else if ($contractable->type == FirmContract::HOP_DONG_NGUYEN_TAC) {
                            $code = 'nguyen_tac';
                        }
                    } else if ($product['contractable_type'] == WrServiceContract::class) {
                        $contractable = WrServiceContract::find($product['contractable_id']);
                        $code = 'dich_vu';
                    }
                    $index = array_find_index($prepick_contract_types, function ($q) use ($code) {
                        return $q['code'] == $code;
                    });
                    $percent = 0;
                    if ($index > -1) {
                        $percent = $prepick_contract_types[$index]['percent'];
                    }
                    if (($ac->has / $contractable->total_after_vat * 100) < $percent) {
                        $switch = true;
                    }
                } else {
                    $pro = Product::find($product['product_id']);
                    $data = $pro->data;
                    $total_amount += $data['base_price'] * $product->qty;
                }
            }
            $prepick_other_value = auth()->user()->info->company->prepick_other_value;
            if ($total_amount > $prepick_other_value) {
                $switch = true;
            }
        }

        return $switch;
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index=>$item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->to_employee ? str_replace('&', ' &amp; ', $item->to_employee->info->department->code.' - '.$item->to_employee->fullname) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->to_customer ? str_replace('&', ' &amp; ', $item->to_customer->code.' - '.$item->to_customer->fullname) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->employee_create ? str_replace('&', ' &amp; ', $item->employee_create->info->department->code).' - '.str_replace('&', ' &amp; ', $item->employee_create->fullname) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approver ? $item->approver->fullname : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approved_time ? Carbon::parse($item->approved_time)->format("d/m/Y") :'').'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px;"><b>Mã phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px;"><b>Người nhận</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 420px;"><b>Khách hàng nhận</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px;"><b>Người lập</b></td>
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
        $result['NGUOI_NHAN'] = $this->to_employee ? $this->to_employee->info->department->code.' - '.$this->to_employee->fullname : '';
        $result['KHACH_HANG_NHAN'] = $this->to_customer ? $this->to_customer->code.' - '.$this->to_customer->fullname : '';
        $result['HAN_GIU'] = $this->expire_date ? Carbon::parse($this->expire_date)->format('d/m/Y') : '';
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        $result['COLSPAN'] = 8;
        $result['WIDTH'] = 1190;
        $result['TYPE'] = 'detail';
        $result['TITLE'] = 'Phiếu điều chuyển hàng giữ';
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $approver_comments = [];
        if ($this->manager_approver_id && $this->manager_approved_comment) {
            $approver_comments[] = [
                'approver' => $this->manager_approver->fullname,
                'approver_comment' => $this->manager_approved_comment
            ];
        }
        if ($this->board_of_manager_approver_id && $this->board_of_manager_approved_comment) {
            $approver_comments[] = [
                'approver' => $this->board_of_manager_approver->fullname,
                'approver_comment' => $this->board_of_manager_approved_comment
            ];
        }
        if ($this->approver_id && $this->approver_comment) {
            $approver_comments[] = [
                'approver' => $this->approver->fullname,
                'approver_comment' => $this->approver_comment
            ];
        }
        foreach ($this->products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $product->product_name).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $product->code).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $product->unit_name).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.($product->prepickDetail ? formatCurrency($product->prepickDetail->qty) .' - '.str_replace('&', ' &amp; ', $product->prepickDetail->customer->fullname) .' - '.Carbon::parse($product->prepickDetail->expire_date)->format('d/m/Y') : '').'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.formatCurrency($product->prepickDetail->qty).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.str_replace('&', ' &amp; ', $product->contractable_code).'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;" rowspan="2"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 380px;" rowspan="2"><b>Tên hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px;" rowspan="2"><b>Mã hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;" rowspan="2"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 300px;" rowspan="2"><b>Từ xuất giữ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px;" colspan="2"><b>Số lượng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px;" rowspan="2"><b>Hợp đồng</b></td>
                </tr>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>Đang giữ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>Chuyển</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.'
            </tbody>
        </table>';

        $result_approver = '';
        if (count($approver_comments) > 0) {
            $data_approver = '';
            foreach ($approver_comments as $index => $approver_comment) {
                $data_approver .= '<tr>';
                $data_approver .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.($index + 1).'</td>';
                $data_approver .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $approver_comment['approver']).'</td>';
                $data_approver .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $approver_comment['approver_comment']).'</td>';
            }
            $result_approver .= '<br><div style="font-size: 16px; font-weight: bold; margin-bottom: 8px;">Lịch sử ghi chú duyệt</div>';
            $result_approver .= '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Người duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 320px;"><b>Nội dung ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data_approver.'
            </tbody>
        </table>';
        }
        return $result . $result_approver;
    }
}
