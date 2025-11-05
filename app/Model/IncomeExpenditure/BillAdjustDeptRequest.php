<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Currency;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * @property int $id
 * @property string $code
 *
 *
 */
class BillAdjustDeptRequest extends BaseModel
{
    protected $fillable = [
        'code',
        'bill_income_report_id',
        'bill_income_report_code',
        'note',
        'status',
        'created_by',
        'updated_by',
        'company_id',
        'department_id',
        'part_id',
        'approved_id',
        'note_reject',
        'total_amount',
        'send_approve_date'
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->part_id = auth()->user()->info->part_id;
            $model->save();
        });
    }

    const STATUS_CREATING = 1;
    const STATUS_AWAITING_APPROVE = 2;
    const STATUS_CREATED = 3;
    const STATUS_APPROVED = 4;
    const STATUS_CANCEL = 5;
    const STATUS_REJECT = 6;

    const TYPE = [
        1 => 'Thu bán hàng',
        2 => 'Thu nhà cung cấp',
        3 => 'Thu khác'
    ];


    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_APPROVE,
            'name' => 'Chờ tạo phiếu kế toán',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_CREATED,
            'name' => 'Đã tạo phiếu kế toán',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_APPROVED,
            'name' => 'Đã duyệt phiếu kế toán',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_CANCEL,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_REJECT,
            'name' => 'Từ chối',
            'type' => 'danger'
        ],
    ];

    public function details()
    {
        return $this->hasMany(BillAdjustDeptRequestDetail::class, 'bill_adjust_dept_request_id', 'id');
    }

    public function bill_income_report()
    {
        return $this->belongsTo(BillIncomeReport::class, 'bill_income_report_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function approved_by()
    {
        return $this->belongsTo(Employee::class, 'approved_id', 'id');
    }


    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillAdjustDeptRequest::query()->with(['details.items.customer_new', 'employee_create.info.department', 'bill_income_report', 'details.items.contract_new']);

        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả phiếu yêu cầu điều chỉnh của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu yêu cầu điều chỉnh của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu yêu cầu điều chỉnh của phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu yêu cầu điều chỉnh của bộ phận')) {
                $part_ids = EmployeeManagePart::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('part_id')
                    ->toArray();
                $query->whereIn('part_id', $part_ids);
            } else {
                $query->where('created_by', $user->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::STATUS_CREATING)->orWhere(function ($q1) {
                    $q1->where('status', self::STATUS_CREATING)->where('created_by', auth()->user()->id);
                });
            });
        }

        if ($request->_type == 'for-accounting') {
            $query->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('company_id', auth()->user()->info->company_id);
            });
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->department) {
            $query->where('department_id', $request->department);
        }

        if ($request->part) {
            $query->where('part_id', $request->part);
        }

        if ($request->_type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }

        if ($request->bill_income_report_code) {
            $query->where('bill_income_report_code', 'like', "%$request->bill_income_report_code%");
        }

        if ($request->customer) {
            $query->whereHas('details.items', function ($sql) use ($request) {
//                $sql->whereRaw("CONCAT(code, ' - ' ,fullname) like ?", ["%$request->customer_name%"]);
                $sql->where('customer_new_id', $request->customer);
            });
        }

        if ($request->contract) {
            $query->whereHas('details.items.contract_new', function ($sql) use ($request) {
                $sql->where('code', 'like', "%$request->contract%");
            });
        }

        if ($request->department_name) {
            $query->whereHas('employee_create.info.department', function ($sql) use ($request) {
                $sql->where('name', 'like', "%$request->department_name%");
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->get('money_from')) {
            $money_from = str_replace(',', '', $request->money_from);
            $query->where('total_amount','>=', $money_from);
        }

        if ($request->get('money_to')) {
            $money_to = str_replace(',', '', $request->money_to);
            $query->where('total_amount', '<=', $money_to);
        }

        return $query;
    }

    /**
     * @param $id
     * @return BillAdjustDeptRequest
     */
    public static function getDataForEdit($id)
    {
        /** @var BillAdjustDeptRequest $data */
        $data = BillAdjustDeptRequest::query()->where('id', $id)->with([
            'details.items',
            'employee_create.info'
        ])->first();
        $data->created_by_name = $data->employee_create->fullname;
        $data->department_name = $data->employee_create->info->department->name;
        foreach ($data->details as $detail) {
            $detail->contract_old_type = $detail->contractable->type ?? null;
            if ($detail->contractable) {
                $data_debt_begin = AccountDetail::getDeclareDebtBegin($detail->contractable) ?? null;
                if ($data_debt_begin) {
                    $has_begin = floatval($data_debt_begin->has_1311) - floatval($data_debt_begin->dept_1311);
                }
                $detail->has_begin = $has_begin ?? 0;
            }
            $detail->is_begin = (bool)$detail->is_begin;
            if ($detail->items) {
                foreach ($detail->items as $item) {
                    if ($item->contract_new) {
                        $item->contract_new_type = $item->contractable->type ?? null;
                    }
                    $item->customer_new_name = $item->customer_new->code .'-'. $item->customer_new->fullname;
                    if ($item->contractable) {
                        $data_debt_begin = AccountDetail::getDeclareDebtBegin($item->contractable) ?? null;
                        if ($data_debt_begin) {
                            $debt_begin = floatval($data_debt_begin->dept_1311) - floatval($data_debt_begin->has_1311);
                        }
                        $item->debt_begin = $debt_begin ?? 0;
                    }
                    $item->is_begin = (bool)$item->is_begin;
                }
            }

        }
        return $data;
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForBillAdjustDept($id)
    {
        $data = BillAdjustDeptRequest::query()->with(['details', 'bill_income_report'])
            ->where('id', $id)->select(['id', 'code', 'bill_income_report_id', 'note', 'send_approve_date'])
            ->first();
        $bill_income_report = $data->bill_income_report;
        if ($bill_income_report) {
            $created_at = Carbon::parse($bill_income_report->created_at)->format('Y-m-d');
            $date_accounting = Carbon::createFromFormat('d/m/Y', $bill_income_report->date_accounting)->format('Y-m-d');
            $diff_date = Carbon::parse($date_accounting)->diffInDays(Carbon::parse($created_at));
            if ($data->send_approve_date) {
                if ($date_accounting < $created_at) {
                    $data->_date_accounting = Carbon::parse($data->send_approve_date)->subDays($diff_date)->format('d/m/Y');
                }
                if ($date_accounting > $created_at) {
                    $data->_date_accounting = Carbon::parse($data->send_approve_date)->addDays($diff_date)->format('d/m/Y');
                }
                if ($date_accounting == $created_at) {
                    $data->_date_accounting = Carbon::parse($data->send_approve_date)->format('d/m/Y');
                }
            }
        }
        $newDetails = [];
        foreach ($data->details as $key => $detail) {
            $sum_money_new = 0;
            $news = [];
            foreach ($detail->items as $item) {
                $sum_money_new += $item->money_new;
                if ($item->contractable) {
                    $data_debt_begin = AccountDetail::getDeclareDebtBegin($item->contractable) ?? null;
                    if ($data_debt_begin) {
                        $debt_begin = floatval($data_debt_begin->dept_1311) - floatval($data_debt_begin->has_1311);
                    }
                }
                $itemNew = [
                    'bill_income_report_detail_id' => $detail->bill_income_report_detail_id,
                    'account_id' => $detail->bill_income_report_detail->account_has ?? '',
                    'customer_id' => $item->customer_new_id,
                    'customer_code' => $item->customer_new->code ?? null,
                    'customer_name' => $item->customer_new->fullname ?? null,
                    'objectable_id' => $item->customer_new_id ?? null,
                    'objectable_code' => $item->customer_new->code ?? null,
                    'objectable_name' => $item->customer_new->fullname ?? null,
                    'objectable_type' => $item->customer_new ? get_class($item->customer_new) : null,
                    'contract_id' => $item->contract_new_id,
                    'contract_code' => $item->contract_new_code,
                    'contract_created_by' => $item->contract_new_created_by,
                    'contract_type' => $item->contract_new->type ?? null,
                    'money_value_has' => $item->money_new,
                    'group_record' => $key + 1,
                    'exportable_code' => $item->exportable_code,
                    'exportable_id' => $item->exportable_id,
                    'exportable_type' => $item->exportable_type,
                    'contractable_id' => $item->contractable_id,
                    'contractable_type' => $item->contractable_type,
                    'note' => $detail->bill_income_report_detail->note ?? null,
                    'is_begin' => (bool)$item->is_begin,
                    'debt_begin' => $debt_begin ?? 0
                ];
                array_push($news, $itemNew);
            }
            if ($detail->contractable) {
                $data_debt_begin = AccountDetail::getDeclareDebtBegin($detail->contractable) ?? null;
                if ($data_debt_begin) {
                    $debt_begin = floatval($data_debt_begin->dept_1311) - floatval($data_debt_begin->has_1311);
                }
            }
            $itemOld = [
                'bill_income_report_detail_id' => $detail->bill_income_report_detail_id,
                'account_id' => $detail->bill_income_report_detail->account_has ?? '',
                'customer_id' => $detail->customer_old_id,
                'customer_code' => $detail->customer_old->code ?? null,
                'customer_name' => $detail->customer_old->fullname ?? null,
                'objectable_id' => $detail->customer_old_id ?? null,
                'objectable_code' => $detail->customer_old->code ?? null,
                'objectable_name' => $detail->customer_old->fullname ?? null,
                'objectable_type' => $detail->customer_old ? get_class($detail->customer_old) : null,
                'contract_id' => $detail->contract_old_id,
                'contract_code' => $detail->contract_old_code,
                'contract_created_by' => $detail->contract_old_created_by,
                'contract_type' => $detail->contract_old->type ?? null,
                'money_value_dept' => $sum_money_new,
                'group_record' => $key + 1,
                'exportable_code' => $detail->exportable_code,
                'exportable_id' => $detail->exportable_id,
                'exportable_type' => $detail->exportable_type,
                'contractable_id' => $detail->contractable_id,
                'contractable_type' => $detail->contractable_type,
                'note' => $detail->bill_income_report_detail->note ?? null,
                'is_begin' => (bool)$detail->is_begin,
                'debt_begin' => $debt_begin ?? 0
            ];
            array_unshift($news, $itemOld);

            $newDetails = array_merge($newDetails, $news);
        }
        $data = $data->toArray();
        $data['details'] = $newDetails;
        return $data;
    }

    public function syncDetails($details)
    {
        $data = BillAdjustDeptRequestDetail::query()->where('bill_adjust_dept_request_id', $this->id)->get();
        foreach ($data as $item) {
            BillAdjustDeptRequestDetailItem::query()->where('bill_adjust_dept_request_detail_id', $item->id)->delete();
            $item->delete();
        }
        $total_amount = 0;
        foreach ($details as $detail) {
            $bill = BillAdjustDeptRequestDetail::create([
                'bill_adjust_dept_request_id' => $this->id,
                'bill_income_report_detail_id' => $detail['bill_income_report_detail_id'] ?? null,
                'customer_old_id' => $detail['customer_old_id'],
                'customer_old_name' => $detail['customer_old_name'],
                'contractable_id' => $detail['contractable_id'],
                'contractable_type' => $detail['contractable_type'],
                'contract_old_id' => $detail['contract_old_id'] ?? null,
                'contract_old_code' => $detail['contract_old_code'] ?? null,
                'contract_old_type' => $detail['contract_old_type'] ?? null,
                'money_old' => $detail['money_old'],
                'contract_old_created_by' => $detail['contract_old_created_by'] ?? null,
                'exportable_id' => $detail['is_begin'] != 1 ? ($detail['exportable_id'] ?? null) : null,
                'exportable_code' => $detail['is_begin'] != 1 ? ($detail['exportable_code'] ?? null) : null,
                'exportable_type' => $detail['is_begin'] != 1 ? ($detail['exportable_type'] ?? null) : null,
                'is_begin' => $detail['is_begin'] ?? 0
            ]);
            foreach ($detail['items'] as $item) {
                $total_amount += $item['money_new'];
                BillAdjustDeptRequestDetailItem::create([
                    'bill_adjust_dept_request_detail_id' => $bill->id,
                    'customer_new_id' => $item['customer_new_id'],
                    'customer_new_name' => $item['customer_new_name'],
                    'contractable_id' => $item['contractable_id'] ?? null,
                    'contractable_type' => $item['contractable_type'] ?? null,
                    'contract_new_id' => $item['contract_new_id'] ?? null,
                    'contract_new_code' => $item['contract_new_code'] ?? null,
                    'contract_new_type' => $item['contract_new_type'] ?? null,
                    'contract_new_created_by' => $item['contract_new_created_by'] ?? null,
                    'money_new' => $item['money_new'],
                    'exportable_id' => $item['is_begin'] != 1 ? ($item['exportable_id'] ?? null ) : null,
                    'exportable_code' => $item['is_begin'] != 1 ? ($item['exportable_code'] ?? null) : null,
                    'exportable_type' => $item['is_begin'] != 1 ? ($item['exportable_type'] ?? null) : null,
                    'is_begin' => $item['is_begin'] ?? 0
                ]);
            }
        }
        $this->total_amount = $total_amount;
        $this->save();
    }

    public function canEdit()
    {
        if ($this->status == self::STATUS_CREATING || $this->status == self::STATUS_REJECT && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public function canDelete()
    {
        if ($this->status == self::STATUS_CREATING || $this->status == self::STATUS_REJECT && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public function canCreateBillAdjustDept()
    {
        if (auth()->user()->can('Kế toán thanh toán') && $this->status == self::STATUS_AWAITING_APPROVE) {
            return true;
        }
        return false;
    }

    public function canCreateBillIncome()
    {
        $auth = auth()->user();
        if ($this->status == self::STATUS_AWAITING_APPROVE && $auth->can('Kế toán thanh toán')) {
            return true;
        }
        return false;
    }

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'DNDCCN' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillAdjustDeptRequest::class);
    }

    /** in */
    public function getPrintDataAttribute()
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['MA_PHIEU'] = $this->code;
        $result['MA_PHIEU_BAO_CO'] = $this->bill_income_report_code ?? '';
        $result['NGUOI_TAO'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['DIEN_GIAI'] = $this->note ?? '';

        $result['NGAY'] = Carbon::parse($this->created_at)->format('d');
        $result['THANG'] = Carbon::parse($this->created_at)->format('m');
        $result['NAM'] = Carbon::parse($this->created_at)->format('Y');

        $result['CHI_TIET'] = $this->bill_adjust_dept_request_table;

        return $result;
    }

    public function getExcelDataAttribute()
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['MA_PHIEU'] = $this->code;
        $result['MA_PHIEU_BAO_CO'] = $this->bill_income_report_code ?? '';
        $result['NGUOI_TAO'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['DIEN_GIAI'] = $this->note ?? '';

        $result['NGAY'] = Carbon::parse($this->created_at)->format('d');
        $result['THANG'] = Carbon::parse($this->created_at)->format('m');
        $result['NAM'] = Carbon::parse($this->created_at)->format('Y');

        $result['CHI_TIET'] = $this->excel_bill_adjust_dept_request_table;

        return $result;
    }

    public function getBillAdjustDeptRequestTableAttribute()
    {
        $data = '';
        $items = $this->details;

        foreach ($items as $item) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center;">' . $item->customer_old_name . '</td>';
            $data = $data . '<td style="vertical-align: top;">' . $item->contract_old_code . '</td>';
            $data = $data . '<td style="vertical-align: top;">' . $item->contract_old_created_by . '</td>';
            $data = $data . '<td style="vertical-align: top; ">' . number_format($item->money_old) . '</td>';
            $data = $data . '<td style="text-align: center;">' . $item->customer_new_name . '</td>';
            $data = $data . '<td style="vertical-align: top;">' . $item->contract_new_code . '</td>';
            $data = $data . '<td style="vertical-align: top;">' . $item->contract_new_created_by . '</td>';
            $data = $data . '<td style="vertical-align: top; ">' . number_format($item->money_new) . '</td>';
            $data = $data . '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center;" colspan="4"><b>Điều chỉnh từ</b></td>
                    <td style="text-align: center;" colspan="4"><b>Điều chỉnh đến</b></td>
                </tr>

                <tr>
                    <td style="text-align: center;" ><b>Khách hàng</b></td>
                    <td style="text-align: center; " ><b>Đơn hàng/ Hợp đồng</b></td>
                    <td style="text-align: center; " ><b>NVKD</b></td>
                    <td style="text-align: center; " ><b>Số tiền</b></td>

                    <td style="text-align: center;" ><b>Khách hàng</b></td>
                    <td style="text-align: center; " ><b>Đơn hàng/ Hợp đồng</b></td>
                    <td style="text-align: center; " ><b>NVKD</b></td>
                    <td style="text-align: center; " ><b>Số tiền</b></td>
                </tr>


            </thead>
            <tbody>'
            . $data .
            '
            </tbody>
        </table>';

        return $result;
    }

    public function getExcelBillAdjustDeptRequestTableAttribute()
    {
        $data = '';
        $items = $this->details;

        foreach ($items as $item) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center; border: 1px solid black; width: 28px" >' . $item->customer_old_name . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black; width: 28px;text-align: center">' . $item->contract_old_code . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black; width: 28px;text-align: center">' . $item->contract_old_created_by . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black; width: 28px;text-align: right">' . number_format($item->money_old) . '</td>';
            $data = $data . '<td style="text-align: center; border: 1px solid black; width: 28px;">' . $item->customer_new_name . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black; width: 28px;text-align: center">' . $item->contract_new_code . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black; width: 28px;text-align: center">' . $item->contract_new_created_by . '</td>';
            $data = $data . '<td style="vertical-align: top; border: 1px solid black; width: 28px;text-align: right">' . number_format($item->money_new) . '</td>';
            $data = $data . '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black" colspan="4"><b>Điều chỉnh từ</b></td>
                    <td style="text-align: center; border: 1px solid black" colspan="4"><b>Điều chỉnh đến</b></td>
                </tr>

                <tr>
                    <td style="text-align: center; border: 1px solid black" ><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black" ><b>Đơn hàng/ Hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black " ><b>NVKD</b></td>
                    <td style="text-align: center; border: 1px solid black" ><b>Số tiền</b></td>

                    <td style="text-align: center; border: 1px solid black" ><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black" ><b>Đơn hàng/ Hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black" ><b>NVKD</b></td>
                    <td style="text-align: center; border: 1px solid black" ><b>Số tiền</b></td>
                </tr>


            </thead>
            <tbody>'
            . $data .
            '
            </tbody>
        </table>';

        return $result;
    }

    public static function getDataContract($request)
    {
        $query = Contract::query()->select(['id', 'code', 'customer_id', 'type', 'status', 'cost_before_vat', 'created_by', 'valid_date', 'approved_date', 'payed_cost', 'created_at'])
            ->with([
                'product_export_dones' => function ($q) {
                    $q->select('id', 'code', 'product_export_request_id', 'contract_id', 'sum_amount_after_extra_after_vat', 'status', 'type')->with([
                        'product_export_request' => function ($q) {
                            $q->select(['id', 'code', 'sum_amount_after_extra_after_vat', 'type']);
                        }
                    ]);
                },
                'borrow_sell_dones'
            ])
            ->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('type', Contract::DON_HANG)->where('status', Contract::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::DON_HANG_THANH_LY)->where('status', Contract::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::HOP_DONG)->where('status', Contract::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::HOP_DONG_NGUYEN_TAC)->where('status', Contract::DA_DUYET);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::HOP_DONG_THANH_LY)->where('status', Contract::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->where('type', Contract::PL_BO_SUNG)->where('status', Contract::CO_HIEU_LUC);
                })->orWhere(function ($q1) {
                    $q1->whereIn('status', [Contract::DA_QUYET_TOAN, Contract::DANG_QUYET_TOAN]);
                });
            })

            ->where('created_by', auth()->user()->id);

            if ($request->customer_id) {
                $query->where('customer_id', $request->customer_id);
            }

            if ($request->contract_code) {
                $query = $query->where('code', 'like', "%$request->contract_code%");
            }

            return $query->get();
    }

    public static function getDataFirmContract($request)
    {
        $query = FirmContract::query()
            ->with([
                'product_export_dones' => function ($q) {
                    $q->select('id', 'code', 'product_export_request_id', 'contract_id', 'sum_amount_after_extra_after_vat' ,'status', 'type')->with([
                        'product_export_request' => function ($q) {
                            $q->select(['id', 'code', 'sum_amount_after_extra_after_vat']);
                        }
                    ]);
                },
                'borrow_sell_dones'
            ])
            ->whereIn('status', [FirmContract::CO_HIEU_LUC, FirmContract::DA_QUYET_TOAN, FirmContract::DANG_QUYET_TOAN])
            ->whereIn('type', [FirmContract::HOP_DONG, FirmContract::HOP_DONG_DU_AN, FirmContract::DON_HANG_NGUYEN_TAC])
            ->select('id', 'code', 'customer_id', 'status', 'created_by', 'total_after_vat as payed_cost',  'created_at')
            ->where('created_by', auth()->user()->id);


        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->contract_code) {
            $query = $query->where('code', 'like', "%$request->contract_code%");
        }

        return $query->get();
    }

    public static function getDataServiceContract($request)
    {
        $query = ServiceContract::query()
            ->where('status', 6)
            ->select('id', 'code', 'customer_id', 'status', 'cost_before_vat', 'created_by', 'valid_date','payed_cost', 'created_at')
            ->where('created_by', auth()->user()->id);
        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->contract_code) {
            $query = $query->where('code', 'like', "%$request->contract_code%");
        }

        return $query->get();
    }

    // public static function getDataProjectContract($request)
    // {
    //     $query = ProjectContract::query()
    //         ->with([
    //             'product_export_dones' => function ($q) {
    //                 $q->select('id', 'code', 'product_export_request_id', 'contract_id', 'sum_amount_after_extra_after_vat', 'status', 'type')->with([
    //                     'product_export_request' => function ($q) {
    //                         $q->select(['id', 'code', 'sum_amount_after_extra_after_vat']);
    //                     }
    //                 ]);
    //             },
    //             'borrow_sell_dones'
    //         ])
    //         ->whereIn('status', [ProjectContract::CO_HIEU_LUC, ProjectContract::DA_THANH_LY, ProjectContract::DA_QUYET_TOAN])
    //         ->select('id', 'code', 'customer_id', 'status', 'cost_before_vat', 'created_by', 'valid_date','payed_cost', 'created_at')
    //         ->where('created_by', auth()->user()->id);

    //     if ($request->customer_id) {
    //         $query->where('customer_id', $request->customer_id);
    //     }

    //     if ($request->contract_code) {
    //         $query = $query->where('code', 'like', "%$request->contract_code%");
    //     }

    //     return $query->get();
    // }

    public static function getDataOpeningContract($request)
    {
        $query = OpeningContract::query()->where('created_by', auth()->user()->id);

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->contract_code) {
            $query = $query->where('code', 'like', "%$request->contract_code%");
        }

        return $query->get();
    }
}
