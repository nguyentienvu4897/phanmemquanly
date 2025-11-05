<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Account;
use App\Model\Accounting\Currency;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\Work;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Customers\WrServiceContract;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirm;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImport;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImportProduct;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Matrix\Operators\Addition;

/**
 * @property int $id
 * @property string $code
 * @property int $type_payment
 * @property int $type
 * @property string $reason
 * @property int $created_by
 * @property int $type_money_id
 * @property string $note
 * @property int $updated_by
 * @property int $status
 * @property string $date_accounting
 * @property float $exchange_rate
 * @property int $bill_payment_request_id
 * @property int $account_has
 * @property int $approved_id
 *
 */
class AdditionAccountingRequest extends BaseModel
{
    protected $fillable = [
        'code',
        'firm_warranty_confirm_id',
        'firm_warranty_confirm_code',
        'status',
        'object_type',
        'type',
        'supplier_id',
        'supplier_code',
        'supplier_name',
        'customer_id',
        'customer_code',
        'customer_name',
        'employee_id',
        'employee_code',
        'employee_name',
        'money',
        'note',
        'send_date',
        'approver_id',
        'approved_time',
        'attachments',
        'created_by',
        'updated_by',
        'company_id',
        'department_id',
        'part_id',
        'amount',
        'inventory_discrepancy_handling_import_id',
        'inventory_discrepancy_handling_import_code',
        'discrepancy_supplier_id',
        'discrepancy_supplier_name',
        'discrepancy_supplier_code',
        'discrepancy_note',
        'discrepancy_type',
        'currency',
        'discrepancy_attachments',
        'settlement_contract_id',
        'settlement_contract_code',
        'contract_code',
        'contract_id',
        'contract_type',
        'imp_department_id',
        'imp_company_id',
        'contract_link'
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

    const DANG_TAO = 1;
    const CHO_DUYET = 2;
    const DA_DUYET = 3;
    const DANG_DUYET = 4;


    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_DUYET,
            'name' => 'Đang duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],

    ];

    public const TYPE = [
        2 => 'Điều chỉnh công nợ khách hàng',
        6 => 'Điều chỉnh công nợ nhà cung cấp',
        1 => 'Hạch toán công nợ NCC bảo hành',
        5 => 'Hạch toán công nợ NCC thiếu hàng',
        3 => 'NCC hỗ trợ phát triển thị trường',
        4 => 'Khác',
        7 => 'Phối hợp kinh doanh',
    ];

    public const DiscrepancyTypes = [
        1 => 'Hạch toán công nợ NCC bảo hành',
        2 => 'Điều chỉnh công nợ khách hàng',
        3 => 'NCC hỗ trợ phát triển thị trường',
        4 => 'Khác',
        5 => 'Hạch toán công nợ NCC thiếu hàng',
    ];

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function imp_department() {
        return $this->belongsTo(Department::class, 'imp_department_id');
    }

    /**
     * Relationship with AdditionAccountingRequestDepartment
     */
    public function addition_departments()
    {
        return $this->hasMany(AdditionAccountingRequestDepartment::class, 'parent_id');
    }

     /**
     * Relationship with AdditionAccountingRequestBusinessCoordination
     */
    public function addition_coordination()
    {
        return $this->hasOne(AdditionAccountingRequestBusinessCoordination::class, 'parent_id');
    }

    public static function type_for_select($ignore = [])
    {
        $result = [];
        foreach (self::TYPE as $key => $name) {
            if (in_array($key, $ignore)) continue;
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public static function type_for_discrepancy_select($ignore = [])
    {
        $result = [];
        foreach (self::DiscrepancyTypes as $key => $name) {
            if (in_array($key, $ignore)) continue;
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public function details () {
        return $this->hasMany(AdditionAccountingRequestDetail::class, 'parent_id');
    }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = AdditionAccountingRequest::query()->with(['details', 'employee_create' => withInfo()]);
        $user = auth()->user();
        if ($request->type == 'all') {
            if ($user->can('Xem phiếu yêu cầu hạch toán bổ sung - tổng công ty')) {
            } else if ($user->can('Xem phiếu yêu cầu hạch toán bổ sung - công ty')) {
                $department_ids = Department::query()
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('id')
                    ->toArray();
                $query->where(function($q) use ($user, $department_ids) {
                    $q->where(function($q1) use ($user) {
                        $q1->where('company_id',  $user->info->company_id)
                            ->where('type', '!=', 7);
                    })
                    ->orWhere(function($q2) use ($department_ids) {
                        $q2->whereHas('addition_departments', function($q3) use ($department_ids) {
                            $q3->whereIn('support_department_id', $department_ids);
                        })
                        ->where('type', '=', 7);
                    });
                });
            } else if ($user->can('Xem phiếu yêu cầu hạch toán bổ sung - phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else if ($user->can('Xem phiếu yêu cầu hạch toán bổ sung - bộ phận')) {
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
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        }

        if ($request->type == 'for-approved') {
            if ($user->can('Kế toán thanh toán') || $user->can('Kế toán')) {
                $department_ids = Department::query()
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('id')
                    ->toArray();
                $query->where(function($q) use ($user, $department_ids) {
                    $q->where(function($q1) use ($user) {
                        $q1->where('company_id',  $user->info->company_id)
                            ->where('type', '!=', 7);
                    })
                    ->orWhere(function($q2) use ($department_ids) {
                        $q2->whereHas('addition_departments', function($q3) use ($department_ids) {
                            $q3->whereIn('support_department_id', $department_ids);
                        })
                        ->where('type', '=', 7);
                    });
                })
                ->where('status', 2);
            } else {
                $query->where('created_by', auth()->user()->id);
            }
        }

        if ($request->type == 'index') {
            $query->where('created_by', $user->id);
        }

        if ($request->money) {
            $money = str_replace(',', '', $request->money);
            $query->where('money', $money);
        }

        if ($request->company || $request->department || $request->part) {
            if ($request->company) {
                $query->where('company_id', $request->company);
            }

            if ($request->department) {
                $query->where('department_id', $request->department);
            }

            if ($request->part) {
                $query->where('part_id', $request->part);
            }
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->type_request) {
            $query->where('type', $request->type_request);
        }

        if ($request->approver_id) {
            $query->where('approver_id', $request->approver_id);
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

        if ($request->object_id) {
            $ids = AdditionAccountingRequestDetail::query()->where('objectable_id', $request->object_id)->pluck('parent_id')->toArray();
            $query->where(function ($que) use ($request, $ids) {
                $que->where( function ($q) use ($request) {
                    $q->where('customer_id', $request->object_id)->orWhere('supplier_id', $request->object_id);
                })->orWhereIn('id', $ids);
            });
        }

        if (!empty($request->note)) {
            $ids = AdditionAccountingRequestDetail::query()->where('note', 'like', "%$request->note%")->pluck('parent_id')->toArray();
            $query->where(function ($q) use ($ids, $request) {
                $q->whereIn('id', $ids)->orWhere('note', 'like', "%$request->note%");
            });
        }


        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }



    /**
     * @param $id
     * @return BillPayment
     */
    public static function getDataForEdit($id)
    {
        return AdditionAccountingRequest::query()->with(['employee_create'=>withInfo(), 'details'])->where('id', $id)->first();
    }


    /**
     * @param $id
     * @return BillPayment
     */
    public static function getDataForCoordination($id)
    {
        $result = AdditionAccountingRequest::query()
            ->select([
                'addition_accounting_requests.*',
                'addition_accounting_request_business_coordinations.revenue',
                'addition_accounting_request_business_coordinations.cost',
                'addition_accounting_request_business_coordinations.monthly_bonus',
                'addition_accounting_request_business_coordinations.quarterly_bonus',
                'addition_accounting_request_business_coordinations.risk_fund_amount',
            ])
            ->with([
                'employee_create'=>withInfo(),
                'imp_department',
                'addition_departments' => function($q) {
                    $q->with([
                        'addition_employees'
                    ]);
                }
            ])
            ->join('addition_accounting_request_business_coordinations', 'addition_accounting_request_business_coordinations.parent_id', '=', 'addition_accounting_requests.id')
            ->where('addition_accounting_requests.id', $id)
            ->first();
        $accounting = [];
        $departments = [];
        $company_support_name = '';
        $company_support_id = '';
        $company_support_code = '';
        $addition_departments = object_get($result, 'addition_departments');
        foreach ($addition_departments as $de) {
            $employees =  object_get($de, 'addition_employees');
            foreach($employees as $emp) {
                $accounting[] = [
                    'id' => $emp->employee_id,
                    'name' => $emp->employee_name,
                    'code' => $emp->employee_code,
                    'monney' => $emp->monney,
                    'work_name' => $emp->work_name,
                    'work_id' =>  $emp->work_id
                ];
            }
            $department = Department::find($de->support_department_id);
            $accounting[] = [
                'id' => $department->id,
                'name' => $department->name,
                'code' => $department->code,
                'monney' => $de->monney,
                'work_name' => $de->work_name,
                'work_id' =>  $de->work_id
            ];
            $departments[] = [
                'id' => $department->id,
                'name' => $department->name,
                'code' => $department->code,
            ];
            $company = Company::find($department->company_id);
            $company_support_name  = $company->name;
            $company_support_id  = $company->id;
            $company_support_code  = $company->code;
            
        }
        $result['company_support_name'] = $company_support_name;
        $result['company_support_id'] = $company_support_id;
        $result['accounting'] = $accounting;
        $result['departments'] = $departments;
        $result['total'] =  $result->revenue + $result->cost + $result->monthly_bonus + $result->quarterly_bonus + $result->risk_fund_amount;
        return $result;
    }

    public function generateCode()
    {
        $this->code = "PYCHTBS-" . generateCode(6, $this->id);
        $this->save();
    }


    /**
     * @return bool
     */
    public function canEdit()
    {
        if ($this->status == self::DANG_TAO) {
            return true;
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        if ($this->status == self::DANG_TAO) {
            return true;
        }
        return false;
    }

    public function canApprove ()
    {
        if ($this->status == self::CHO_DUYET && auth()->user()->can('Kế toán thanh toán')) {
            return true;
        }
        return false;
    }

    public function canApproveSupport ()
    {
        $departmentIds = [];
        $departmentObj = $this->addition_departments;
        foreach ($departmentObj as $d) {
            $departmentIds[] = $d->support_department_id;
        }

        $company_ids = Department::query()
            ->whereIn('id', $departmentIds)
            ->pluck('company_id')
            ->toArray();
        
        if ($this->status == self::CHO_DUYET && auth()->user()->can('Kế toán') && in_array(auth()->user()->info->company_id, $company_ids)) {
            return true;
        }
        return false;
    }


    /** in phiếu */
    public function getPrintData($data, $numberDebit, $type = 'print')
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['SO_PHIEU_DE_NGHI'] = $result['SO_PHIEU'] = $data->code;
        $result['NGUOI_DE_NGHI'] = $data->created_by_name;
        $result['LOAI_THANH_TOAN'] = @BillPaymentRequest::TYPE[$data->bill_payment_request->type] ?? '';
        $result['NGUOI_NHAN_TIEN'] = $data->receiver;

        $result['NGAY_LAP'] = Carbon::parse($data->created_at)->format('d-m-Y');
        $result['LY_DO_CHI'] = $data->bill_payment_request->reason ?? $data->reason;

        $result['NGAY_HACH_TOAN'] = $data->date_accounting ? Carbon::createFromFormat('d/m/Y', $data->date_accounting)->format('d-m-Y') : '';
       // $result['TAI_KHOAN_CO'] = ($data->accountHas->identify_number ?? '') . '-' . ($data->accountHas->name ?? '');

        $result['NGAY'] = Carbon::parse($data->created_at)->format('d');
        $result['THANG'] = Carbon::parse($data->created_at)->format('m');
        $result['NAM'] = Carbon::parse($data->created_at)->format('Y');

        $result['TYPE'] = $data->type;

        $result['TY_GIA'] = $data->bill_payment_request ? ($data->bill_payment_request->currency->name . ' ' . number_format($data->bill_payment_request->currency->exchange_rate)) : '';
        if(in_array($data->type, [1,2,3,6]) || ! $data->type) {
            $result['PHONG_BAN'] = $data->department_name;
            if (($data->bill_payment_request->type_money_id ?? '') != 1) {
                if ($type == 'print') {
                    $result['CHI_TIET'] = $this->billPaymentWithExchangeTable($data);
                } else {
                    $result['CHI_TIET'] = $this->excelBillPaymentWithExchangeTable($data);
                }
            } else {
                if ($type == 'print') {
                    $result['CHI_TIET'] = $this->billPaymentTable($data);
                } else {
                    $result['CHI_TIET'] = $this->excelBillPaymentTable($data);
                }
            }

            if ($data->details()->count() == 1) {
                $billPaymentDetail = $data->details->first();
                if ($data->type = 6) {
                    $company = Company::findOrFail($data->company_id);
                    $result['KHACH_HANG'] = $company->name;
                    $result['DIA_CHI'] = $data->department_name;
                } else {
                    $result['KHACH_HANG'] = $billPaymentDetail->customer->code . ' - ' . $billPaymentDetail->customer->fullname;
                    $result['DIA_CHI'] = $billPaymentDetail->customer->address;
                }
                $result['SO_TIEN_THUC_CHI'] = $data->status == 2 ? formatCurrency($billPaymentDetail->payment_money_request) . ' đồng' : formatCurrency($billPaymentDetail->payment_money_approve) . ' đồng';
                $result['BANG_CHU'] = $data->status == 2 ? ucfirst(convertNumberToWords($billPaymentDetail->payment_money_request_exchange)) . ' đồng' : ucfirst(convertNumberToWords($billPaymentDetail->payment_money_approve_exchange)) . ' đồng';

                $result['SO_PHIEU_DNTT'] = $this->bill_payment_request->code;
                $result['NGAY_LAP_DNTT'] = Carbon::parse($this->bill_payment_request->created_at)->format('d/m/Y');
            }

        } else if(in_array($data->type, [12])) {
            $result['PHONG_BAN'] = $data->department_name;
            if ($data->bill_payment_request->type_money_id != 1) {
                if ($type == 'print') {
                    $result['CHI_TIET'] = $this->billPaymentWithExchangeTable($data);
                } else {
                    $result['CHI_TIET'] = $this->excelBillPaymentWithExchangeTable($data);
                }
            } else {
                if ($type == 'print') {
                    $result['CHI_TIET'] = $this->billPaymentTable($data);
                } else {
                    $result['CHI_TIET'] = $this->excelBillPaymentTable($data);
                }
            }
            $result['DIA_CHI'] = $data->bill_payment_request->supplier->address;
            $result['KHACH_HANG'] = $data->bill_payment_request->supplier_name;
            $result['SO_PHIEU_DNTT'] = $this->bill_payment_request->code;
            $result['NGAY_LAP_DNTT'] = Carbon::parse($this->bill_payment_request->created_at)->format('d/m/Y');
            $result['SO_TIEN_THUC_CHI'] = $data->status == 1 ? formatCurrency($data->sum_payment_money_request_exchange) . ' đồng' : formatCurrency($data->sum_payment_money_approve_exchange) . ' đồng';
            $result['BANG_CHU'] = $data->status == 1 ? ucfirst(convertNumberToWords($data->sum_payment_money_request_exchange)) . ' đồng' : ucfirst(convertNumberToWords($data->sum_payment_money_approve_exchange)) . ' đồng';
        } else {
            $result['BANG_KE_CHI_TIET_SO_TIEN_CHI'] = $this->detailMoneyPay($data, $type);
            $result['BANG_KE_CHI_TIET_THEO_VU_VIEC'] = $this->detailCase($data, $type);

            $result['SO_TIEN_THUC_CHI']  = formatCurrency($this->details->sum('payment_money_approve'));
            $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->details->sum('payment_money_approve'))) . ' đồng' ;
            $result['PHONG_BAN'] = $data->payment_department ? $data->payment_department->name : '';

        }

        $result['LIEN'] = $this->getDebitInfo($numberDebit);
        $result['BAN_GIAM_DOC'] = $data->bill_payment_request ? (Employee::query()->find($data->bill_payment_request->board_of_manager_approved_id)
            ? Employee::query()->find($data->bill_payment_request->board_of_manager_approved_id)->fullname . '<br>' . 'Đã duyệt ĐNTT' : '') : '';
        $result['KE_TOAN_TRUONG'] = $data->bill_payment_request ? (Employee::query()->find($data->bill_payment_request->chief_accounting_approved_id)
            ? Employee::query()->find($data->bill_payment_request->chief_accounting_approved_id)->fullname . '<br>' . 'Đã duyệt ĐNTT' : '') : '';
        $result['NGUOI_LAP_PHIEU'] = $data->created_by_name;

        return $result;
    }

    public function billPaymentWithExchangeTable($data)
    {
        $rows = '';
        $total_payment_money_request = 0;
        $total_payment_money_request_exchange = 0;
        $total_payment_money_approve = 0;
        $total_payment_money_approve_exchange = 0;

        $currency = $data->bill_payment_request->currency;

        if ($data['type'] == 12) {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;">' . $item->delivery_trip_accounting_code . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve ? number_format($item->payment_money_approve) : '-') . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve_exchange ? number_format($item->payment_money_approve_exchange) : '-') . '</td>';
                $rows = $rows . '<td style="">' . $item['note'] . '</td>';
                $rows = $rows . '</tr>';
            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;">' . $item->customer_name . '</td>';
                $rows = $rows . '<td style=" text-align: left">' . $item->contract_code . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve ? number_format($item->payment_money_approve) : '-') . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve_exchange ? number_format($item->payment_money_approve_exchange) : '-') . '</td>';
                $rows = $rows . '<td style="">' . $item['note'] . '</td>';
                $rows = $rows . '</tr>';

                $total_payment_money_request += $item->payment_money_request;
                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve += $item->payment_money_approve;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;

            }
        }


        if ($data['type'] == 12) {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center" rowspan="2"><b>Phiếu hạch toán</b></td>
                        <td style="text-align: center" colspan="2"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center" colspan="2"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                        <td style="text-align: center">' . $currency->name . '</td>
                        <td style="text-align: center">VND</td>
                        <td style="text-align: center">' . $currency->name . '</td>
                        <td style="text-align: center">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } else {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center" rowspan="2" ><b>Đơn hàng/Hợp đồng</b></td>
                        <td style="text-align: center" colspan="2"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center" colspan="2"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                        <td style="text-align: center">' . $currency->name . '</td>
                        <td style="text-align: center">VND</td>
                        <td style="text-align: center">' . $currency->name . '</td>
                        <td style="text-align: center">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '
                <tr>
                <td style="text-align: center;" colspan="5"><b>Tổng cộng</b></td>
                <td style="text-align: right;" ><b>' . number_format($total_payment_money_request) . '</b></td>
                <td style="text-align: right;" ><b>' . number_format($total_payment_money_request_exchange) . '</b></td>
                <td style="text-align: right;" ><b>' . number_format($total_payment_money_approve) . '</b></td>
                <td style="text-align: right;" ><b>' . number_format($total_payment_money_approve_exchange) . '</b></td>
                <td style="text-align: center;" ></td>
                </tr>
                </tbody>
            </table>';
        }

        return $result;
    }

    public function billPaymentTable($data)
    {
        $rows = '';
        $total_payment_money_request_exchange = 0;

        $total_payment_money_approve_exchange = 0;

        if ($data['type'] == 12) {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;">' . $item->delivery_trip_accounting_code . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve_exchange ? number_format($item->payment_money_approve_exchange) : '-') . '</td>';
                $rows = $rows . '<td style="">' . $item->note . '</td>';
                $rows = $rows . '</tr>';
                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;

            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;">' . $item->customer_name . '</td>';
                $rows = $rows . '<td style=" text-align: left">' . $item->contract_code . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right">' . ($item->payment_money_approve_exchange ? number_format($item->payment_money_approve_exchange) : '-') . '</td>';
                $rows = $rows . '<td style="">' . $item->note . '</td>';
                $rows = $rows . '</tr>';
                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;
            }
        }


        if ($data['type'] == 12) {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; width: 50px;" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; width: 100px;" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; width: 280px;" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; width: 150px;" rowspan="2"><b>Phiếu hạch toán</b></td>
                        <td style="text-align: center; width: 100px;" colspan="1"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; width: 100px;" colspan="1"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; width: 100px;" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center">VND</td>
                    <td style="text-align: center">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } else {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; width: 50px;" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; width: 100px;" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; width: 280px;" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; width: 150px;" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center; width: 150px;" rowspan="2" ><b>Đơn hàng/Hợp đồng</b></td>
                        <td style="text-align: center; width: 100px;" colspan="1"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; width: 100px;" colspan="1"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; width: 100px;" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center">VND</td>
                    <td style="text-align: center">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '
                <tr>
                    <td style="text-align: center;" colspan="5"><b>Tổng cộng</b></td>
                    <td style="text-align: right;" ><b>' . number_format($total_payment_money_request_exchange) . '</b></td>
                    <td style="text-align: right;" ><b>' . number_format($total_payment_money_approve_exchange) . '</b></td>
                    <td style="text-align: center;" ></td>
                </tr>
                </tbody>
            </table>';
        }


        return $result;
    }

    public function excelBillPaymentWithExchangeTable($data)
    {
        $rows = '';
        $total_payment_money_request = 0;
        $total_payment_money_request_exchange = 0;
        $total_payment_money_approve = 0;
        $total_payment_money_approve_exchange = 0;
        $currency = $data->bill_payment_request ? $data->bill_payment_request->currency : '';

        if ($data['type'] == 12) {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; border: 1px solid black">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . str_replace('&', ' &amp; ', $item->account->identify_number ) . '</td>';
                $rows = $rows . '<td style=" border: 1px solid black">' . str_replace('&', ' &amp; ', $item->account->name ) . '</td>';
                $rows = $rows . '<td style=" text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->delivery_trip_accounting_code) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_request) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_approve) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_approve_exchange) . '</td>';
                $rows = $rows . '<td style="">' . $item->note . '</td>';
                $rows = $rows . '</tr>';
            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; border: 1px solid black">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . str_replace('&', ' &amp; ', $item->account->identify_number ) . '</td>';
                $rows = $rows . '<td style=" border: 1px solid black">' . str_replace('&', ' &amp; ', $item->account->name ) . '</td>';
                $rows = $rows . '<td style=" text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->customer_name) . '</td>';
                $rows = $rows . '<td style=" text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->contract_code) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_request) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_approve) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . number_format($item->payment_money_approve_exchange) . '</td>';
                $rows = $rows . '<td style="">' . $item->note . '</td>';
                $rows = $rows . '</tr>';

                $total_payment_money_request += $item->payment_money_request;
                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve += $item->payment_money_approve;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;

            }
        }

        if ($data['type'] == 12) {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Phiếu hạch toán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px">' . ($currency ? $currency->name : '') . '</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">' . ($currency ? $currency->name : '') . '</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } else {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2" ><b>Đơn hàng/Hợp đồng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" colspan="2"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px">' . ($currency ? $currency->name : '') . '</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">' . ($currency ? $currency->name : ''). '</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '
                <tr>
                    <td style="text-align: center; border: 1px solid black" colspan="5"><b>Tổng cộng</b></td>
                    <td style="text-align: right; border: 1px solid black" ><b>' . number_format($total_payment_money_request) . '</b></td>
                    <td style="text-align: right; border: 1px solid black" ><b>' . number_format($total_payment_money_request_exchange) . '</b></td>
                    <td style="text-align: right; border: 1px solid black" ><b>' . number_format($total_payment_money_approve) . '</b></td>
                    <td style="text-align: right; border: 1px solid black" ><b>' . number_format($total_payment_money_approve_exchange) . '</b></td>
                    <td style="text-align: center; border: 1px solid black" ></td>
                </tr>
                </tbody>
            </table>';
        }



        return $result;
    }

    public function excelBillPaymentTable($data)
    {
        $rows = '';
        $total_payment_money_request_exchange = 0;
        $total_payment_money_approve_exchange = 0;

        if ($data['type'] == 12) {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; border: 1px solid black">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;  border: 1px solid black">' . str_replace('&', ' &amp; ', $item->delivery_trip_accounting_code) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . ($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . ($item->payment_money_approve_exchange) . '</td>';
                $rows = $rows . '<td style=" border: 1px solid black">' . $item->note . '</td>';
                $rows = $rows . '</tr>';
            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; border: 1px solid black">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . $item->account->identify_number . '</td>';
                $rows = $rows . '<td style="border: 1px solid black">' . $item->account->name . '</td>';
                $rows = $rows . '<td style=" text-align: left;  border: 1px solid black">' . str_replace('&', ' &amp; ', $item->customer_name) . '</td>';
                $rows = $rows . '<td style=" text-align: left;  border: 1px solid black">' . $item->contract_code . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . ($item->payment_money_request_exchange) . '</td>';
                $rows = $rows . '<td style=" text-align: right; border: 1px solid black">' . ($item->payment_money_approve_exchange) . '</td>';
                $rows = $rows . '<td style=" border: 1px solid black">' . $item->note . '</td>';
                $rows = $rows . '</tr>';

                $total_payment_money_request_exchange += $item->payment_money_request_exchange;
                $total_payment_money_approve_exchange += $item->payment_money_approve_exchange;
            }
        }


        if ($data['type'] == 12) {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 220px" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 125px" rowspan="2"><b>Phiếu hạch toán</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 124px" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } else {
            $result = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tài khoản nợ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 220px" rowspan="2"><b>Tên tài khoản</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 125px" rowspan="2"><b>Khách hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền đề nghị chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Số tiền duyệt chi</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 124px" rowspan="2"><b>Ghi chú</b></td>
                    </tr>

                    <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    <td style="text-align: center; border: 1px solid black; width: 100px">VND</td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '
                 <tr>
                <td style="text-align: center; border: 1px solid black" colspan="5"><b>Tổng cộng</b></td>
                <td style="text-align: right; border: 1px solid black" ><b>' . ($total_payment_money_request_exchange) . '</b></td>
                <td style="text-align: right; border: 1px solid black" ><b>' . ($total_payment_money_approve_exchange) . '</b></td>
                <td style="text-align: center; border: 1px solid black" ></td>
                </tr>
                </tbody>
            </table>';
        }


        return $result;
    }

    public function getDebitInfo($number)
    {
        $data = '';
        $account_has = $this->accountHa ? $this->accountHas->identify_number : '';

        $account_dept = Account::query()
            ->whereIn('id', $this->details->pluck('account_dept')->toArray())
            ->get()->implode('identify_number', ', ');

        $totalMoneyDebit = $this->details->sum('payment_money_approve_exchange');

        $data .= '<table class="table table-bordered" style="width: 100%">
                     <tbody>
                      <tr>
                         <td colspan="2">Liên số: ' . $number . '</td>
                      </tr>

                     <tr>
                        <td colspan="2">Quyển số: </td>
                        <td>' . $this->code . '</td>
                     </tr>

                   <tr>
                      <td>Nợ:</td>
                      <td>' . $account_dept . '</td>
                      <td>' . ($totalMoneyDebit ? number_format($totalMoneyDebit) : '-') . '</td>
                  </tr>

                <tr>
                  <td >Có:</td>
                  <td>' . $account_has . '</td>
                  <td>' . ($totalMoneyDebit ? number_format($totalMoneyDebit) : '-') . '</td>
               </tr>
                                                </tbody>
                                            </table>';
        return $data;
    }

    // bảng chi tiết số tiền chi
    public function detailMoneyPay($data, $type = 'excel')
    {
        $rows = '';

        if($type == 'print') {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->employee_code .'-'.  $item->employee_name. '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_money_request ? formatCurrency($item->payment_money_request) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_money_approve ? formatCurrency($item->payment_money_approve) : '-'). '</td>';
                $rows = $rows . '</tr>';
            }
        } else {
            foreach ($data->details as $index => $item) {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; width: 90px">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style=" width: 200px">' . $item->employee_code .'-'.  $item->employee_name. '</td>';
                $rows = $rows . '<td style="text-align: right; width: 100px">' . (($item->payment_money_request)). '</td>';
                $rows = $rows . '<td style="text-align: right; width: 100px">' . (($item->payment_money_approve)). '</td>';
                $rows = $rows . '</tr>';
            }
        }


        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" ><b>STT</b></td>
                    <td style="text-align: center" ><b>Nhân viên</b></td>
                    <td style="text-align: center" ><b>Số dư</b></td>
                    <td style="text-align: center" ><b>Số tiền chi</b></td>
                </tr>


            </thead>
            <tbody>'
            . $rows .
            '
            </tbody>
        </table>';

        return $result;
    }

    // bảng chi tiết vụ việc
    public function detailCase($data, $type = 'excel')
    {
        $rows = '';

        foreach ($data->details as $index => $item) {
            if($type == 'print') {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $rows = $rows . '<td>' . $item->employee_code .'-'.  $item->employee_name. '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_diff_employee ? formatCurrency($item->payment_diff_employee) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_commission_month ? formatCurrency($item->payment_commission_month) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_commission_quarter ? formatCurrency($item->payment_commission_quarter) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_commission_bonus_quarter ? formatCurrency($item->payment_commission_bonus_quarter) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . ($item->payment_delivery_money ? formatCurrency($item->payment_delivery_money) : '-'). '</td>';
                $rows = $rows . '<td style="text-align: right">' . (formatCurrency($item->payment_commission_bonus_quarter + $item->payment_commission_quarter + $item->payment_commission_month + $item->payment_diff_employee + $item->payment_delivery_money)). '</td>';
                $rows = $rows . '</tr>';
            } else {
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="text-align: center; width: 100px">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style=" width: 200px">' . $item->employee_code .'-'.  $item->employee_name. '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_diff_employee)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_commission_month)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_commission_quarter)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_commission_bonus_quarter)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_delivery_money)). '</td>';
                $rows = $rows . '<td style="text-align: right;  width: 150px">' . (($item->payment_commission_bonus_quarter + $item->payment_commission_quarter + $item->payment_commission_month + $item->payment_diff_employee + $item->payment_delivery_money)). '</td>';
                $rows = $rows . '</tr>';
            }

        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Nhân viên</b></td>
                    <td style="text-align: center" colspan="6"><b>Số dư</b></td>
                </tr>
                <tr>
                    <td style="text-align: center" ><b>Thưởng thực hiện hợp đồng</b></td>
                    <td style="text-align: center" ><b>Thưởng năng suất tháng</b></td>
                    <td style="text-align: center" ><b>Thưởng năng suất quý</b></td>
                    <td style="text-align: center" ><b>Thưởng thêm</b></td>
                    <td style="text-align: center" ><b>Tiền vận chuyển</b></td>
                    <td style="text-align: center" ><b>Tổng cộng</b></td>
                </tr>

            </thead>
            <tbody>'
            . $rows .
            '
            </tbody>
        </table>';

        return $result;
    }

    /**
     * @param $id
     * @return array
     */
    public function getForBillAdjustDept()
    {
        $news = [];
        $type_money_id = 1;
        $contractable_id = '';
        $contractable_code = '';
        $contractable_type = '';
        $objectable_id = '';
        $objectable_code = '';
        $objectable_name = '';
        $objectable_type = '';
        if ($this->currency) {
            $type_money = Currency::where('name', $this->currency)->first();
            $type_money_id = $type_money->id;
        }

        if ($this->type == 1) {
            $contractable_id = $this->firm_warranty_confirm_id;
            $contractable_code = $this->firm_warranty_confirm_code;
            $contractable_type = FirmWarrantyConfirm::class;
        }

        if ($this->type == 5) {
            $contractable_id = $this->inventory_discrepancy_handling_import_id;
            $contractable_code = $this->inventory_discrepancy_handling_import_code;
            $contractable_type = InventoryDiscrepancyHandlingImport::class;
        }

        if (in_array($this->type, [1,3,4,5])) {
            if ($this->customer_id) {
                $objectable_id = $this->customer_id;
                $objectable_code = $this->customer_code;
                $objectable_name = $this->customer_name;
                $objectable_type = Customer::class;
            }

            if ($this->supplier_id) {
                $objectable_id = $this->supplier_id;
                $objectable_code = $this->supplier_code;
                $objectable_name = $this->supplier_name;
                $objectable_type = Supplier::class;
            }

            if ($this->employee_id) {
                $objectable_id = $this->employee_id;
                $objectable_code = $this->employee_code;
                $objectable_name = $this->employee_name;
                $objectable_type = Employee::class;
            }

            $common = [
                'objectable_id' => $objectable_id,
                'objectable_code' => $objectable_code,
                'objectable_name' => $objectable_name,
                'objectable_type' => $objectable_type,
                'group_record' => 1,
                'type_money_id' => $type_money_id,
                'contract_code' => $contractable_code,
                'contract_id' => $contractable_id,
                'contractable_id' => $contractable_id,
                'contractable_code' => $contractable_code,
                'contractable_type' => $contractable_type,
                'note' => $this->note
            ];
            $item1 = array_merge($common, [
                'money_value_has' => $this->money
            ]);
            $item2 = array_merge($common, [
                'money_value_dept' => $this->money
            ]);
            $news[] = $item1;
            $news[] = $item2;
        }

        if ($this->type == 6 || $this->type == 2) {
            foreach ($this->details as $detail) {
                $common = [
                    'objectable_id' => $detail->objectable_id,
                    'objectable_code' => $detail->objectable_code,
                    'objectable_name' => $detail->objectable_name,
                    'objectable_type' => $detail->objectable_type,
                    'money_value_has' => $detail->money,
                    'group_record' => 1,
                    'type_money_id' => 1,
                    'contract_code' => $detail->contractable_code,
                    'contract_id' => $detail->contractable_id,
                    'contractable_id' => $detail->contractable_id,
                    'contractable_code' => $detail->contractable_code,
                    'contractable_type' => $detail->contractable_type,
                    'note' => $detail->note
                ];
                $item1 = array_merge($common, [
                    'money_value_has' => $detail->money
                ]);
                $item2 = array_merge($common, [
                    'money_value_dept' => $detail->money
                ]);
                $news[] = $item1;
                $news[] = $item2;
            }
        }

        return $news;
    }

    public function getForBillAdjustDeptCoordination($datas)
    {
        $news = [];
        $account = Account::whereIn('identify_number', [3361, 632, 5111, 6411, 3351])->pluck('id', 'identify_number')->toArray();
        $contract_created_by = '';
        $type = '';
        if ($datas['contract_type'] == FirmContract::class) {
            $contract = FirmContract::with([
                'employee_create' => withInfo(true)
            ])->find($datas['contract_id']);
            $contract_created_by = $contract->employee_create->info->fullname;
            $type = FirmContract::class;
        } else if ($datas['contract_type'] == WrServiceContract::class) {
            $contract = WrServiceContract::with([
                'employee_create' => withInfo(true)
            ])->find($datas['contract_id']);
            $contract_created_by = $contract->employee_create->info->fullname;
            $type = WrServiceContract::class;
        }
        
        $news[] = [
            'account_id' => $account[3361],
            'money_value_dept' => $datas['revenue'],
            'money_value_has' => '',
            'note' => $datas['note'],
            'contractable_id' =>$datas['contract_id'],
            'contract_code' => $datas['contract_code'],
            'contract_link' =>  $datas['contract_link'] ?? '',
            'objectable_id' =>  '',
            'objectable_code' => '',
            'objectable_name' => '',
            // Nhân viên kinh doanh
            'contract_created_by' => $contract_created_by,
            'contractable_type' => $type,
            //Mã phí
            'cost_debt_id' => '',
            // Mã vụ việc
            'work_id' => '',
            // nhóm định danh
            'group_record' => 1

        ];
        $news[] = [
            'account_id' => $account[3361],
            'money_value_dept' => '',
            'money_value_has' => $datas['cost'],
            'note' => $datas['note'],
            'contract_id' => $datas['contract_id'],
            'contractable_id' => $datas['contract_id'],
            'contract_code' => $datas['contract_code'],
            'contract_link' =>  $datas['contract_link'] ?? '',
            'objectable_id' =>  '',
            'objectable_code' => '',
            'objectable_name' => '',
            // Nhân viên kinh doanh
            'contract_created_by' => $contract_created_by,
            'contractable_type' => $type,
            //Mã phí
            'cost_debt_id' => '',
            // Mã vụ việc
            'work_id' => '',
            // nhóm định danh
            'group_record' => 2

        ];
        $news[] = [
            'account_id' => $account[632],
            'money_value_dept' =>  $datas['cost'],
            'money_value_has' => '',
            'note' => $datas['note'],
            'contract_id' => $datas['contract_id'],
            'contractable_id' =>$datas['contract_id'],
            'contract_code' => $datas['contract_code'],
            'contract_link' =>  $datas['contract_link'] ?? '',
            'objectable_code' => '',
            'objectable_name' => '',
            // Nhân viên kinh doanh
            'contract_created_by' => $contract_created_by,
            'contractable_type' => $type,
            //Mã phí
            'cost_debt_id' => '',
            // Mã vụ việc
            'work_id' => '',
            // nhóm định danh
            'group_record' => 2

        ];
        $group_record = 3;
        foreach ($datas['accounting'] as $data) {
            if ($data['work_id'] == 15) {
                $news[] = [
                    'account_id' => $account[5111],
                    'money_value_dept' =>  '',
                    'money_value_has' => $data['monney'],
                    'note' => $datas['note'],
                    'contract_id' => $datas['contract_id'],
                    'contractable_id' =>$datas['contract_id'],
                    'contract_code' => $datas['contract_code'],
                    'contract_link' =>  $datas['contract_link'] ?? '',
                    'objectable_id' =>  $data['id'],
                    'objectable_code' => $data['code'],
                    'objectable_name' => $data['name'],
                    // Nhân viên kinh doanh
                    'contract_created_by' => $contract_created_by,
                    'contractable_type' => $type,
                    //Mã phí
                    'cost_debt_id' => '',
                    // Mã vụ việc
                    'work_id' => $data['work_id'],
                    // nhóm định danh
                    'group_record' => 1
        
                ];
            } else if ($data['work_id'] == 13) {
                $news[] = [
                    'account_id' => $account[6411],
                    'money_value_dept' =>  $data['monney'],
                    'money_value_has' => '',
                    'note' => $datas['note'],
                    'contract_id' => $datas['contract_id'],
                    'contractable_id' =>$datas['contract_id'],
                    'contract_code' => $datas['contract_code'],
                    'contract_link' =>  $datas['contract_link'] ?? '',
                    'objectable_id' =>  $data['id'],
                    'objectable_code' => $data['code'],
                    'objectable_name' => $data['name'],
                    // Nhân viên kinh doanh
                    'contract_created_by' => $contract_created_by,
                    'contractable_type' => $type,
                    //Mã phí
                    'cost_debt_id' => '',
                    // Mã vụ việc
                    'work_id' => $data['work_id'],
                    // nhóm định danh
                    'group_record' => $group_record
        
                ];
                $news[] = [
                    'account_id' => $account[3351],
                    'money_value_dept' => '',
                    'money_value_has' => $data['monney'],
                    'note' => $datas['note'],
                    'contract_id' => $datas['contract_id'],
                    'contractable_id' =>$datas['contract_id'],
                    'contract_code' => $datas['contract_code'],
                    'contract_link' =>  $datas['contract_link'] ?? '',
                    'objectable_id' =>  $data['id'],
                    'objectable_code' => $data['code'],
                    'objectable_name' => $data['name'],
                    // Nhân viên kinh doanh
                    'contract_created_by' => $contract_created_by,
                    'contractable_type' => $type,
                    //Mã phí
                    'cost_debt_id' => '',
                    // Mã vụ việc
                    'work_id' => $data['work_id'],
                    // nhóm định danh
                    'group_record' => $group_record
        
                ];
            } else if ($data['work_id'] == 14) {
                $news[] = [
                    'account_id' => $account[6411],
                    'money_value_dept' =>  $data['monney'],
                    'money_value_has' => '',
                    'note' => $datas['note'],
                    'contract_id' => $datas['contract_id'],
                    'contractable_id' =>$datas['contract_id'],
                    'contract_code' => $datas['contract_code'],
                    'contract_link' =>  $datas['contract_link'] ?? '',
                    'objectable_id' =>  $data['id'],
                    'objectable_code' => $data['code'],
                    'objectable_name' => $data['name'],
                    // Nhân viên kinh doanh
                    'contract_created_by' => $contract_created_by,
                    'contractable_type' => $type,
                    //Mã phí
                    'cost_debt_id' => '',
                    // Mã vụ việc
                    'work_id' => $data['work_id'],
                    // nhóm định danh
                    'group_record' => $group_record
        
                ];
                $news[] = [
                    'account_id' => $account[3351],
                    'money_value_dept' => '',
                    'money_value_has' => $data['monney'],
                    'note' => $datas['note'],
                    'contract_id' => $datas['contract_id'],
                    'contractable_id' =>$datas['contract_id'],
                    'contract_code' => $datas['contract_code'],
                    'contract_link' =>  $datas['contract_link'] ?? '',
                    'objectable_id' =>  $data['id'],
                    'objectable_code' => $data['code'],
                    'objectable_name' => $data['name'],
                    // Nhân viên kinh doanh
                    'contract_created_by' => $contract_created_by,
                    'contractable_type' => $type,
                    //Mã phí
                    'cost_debt_id' => '',
                    // Mã vụ việc
                    'work_id' => $data['work_id'],
                    // nhóm định danh
                    'group_record' => $group_record
        
                ];
            } else if ($data['work_id'] == 6) {
                $news[] = [
                    'account_id' => $account[6411],
                    'money_value_dept' =>  $data['monney'],
                    'money_value_has' => '',
                    'note' => $datas['note'],
                    'contract_id' => $datas['contract_id'],
                    'contractable_id' =>$datas['contract_id'],
                    'contract_code' => $datas['contract_code'],
                    'contract_link' =>  $datas['contract_link'] ?? '',
                    'objectable_id' =>  $data['id'],
                    'objectable_code' => $data['code'],
                    'objectable_name' => $data['name'],
                    // Nhân viên kinh doanh
                    'contract_created_by' => $contract_created_by,
                    'contractable_type' => $type,
                    //Mã phí
                    'cost_debt_id' => '',
                    // Mã vụ việc
                    'work_id' => $data['work_id'],
                    // nhóm định danh
                    'group_record' => $group_record
        
                ];
                $news[] = [
                    'account_id' => $account[3351],
                    'money_value_dept' => '',
                    'money_value_has' => $data['monney'],
                    'note' => $datas['note'],
                    'contract_id' => $datas['contract_id'],
                    'contractable_id' =>$datas['contract_id'],
                    'contract_code' => $datas['contract_code'],
                    'contract_link' =>  $datas['contract_link'] ?? '',
                    'objectable_id' =>  $data['id'],
                    'objectable_code' => $data['code'],
                    'objectable_name' => $data['name'],
                    // Nhân viên kinh doanh
                    'contract_created_by' => $contract_created_by,
                    'contractable_type' => $type,
                    //Mã phí
                    'cost_debt_id' => '',
                    // Mã vụ việc
                    'work_id' => $data['work_id'],
                    // nhóm định danh
                    'group_record' => $group_record
        
                ];
            }
            $group_record = $group_record + 1;
        }
        $sortedArray = collect($news)->sortBy('group_record')->values()->all();
        return $sortedArray;
    }

    public function syncDetails($details)
    {
        AdditionAccountingRequestDetail::query()->where('parent_id', $this->id)->delete();
        $total = 0;
        foreach ($details as $detail) {
            AdditionAccountingRequestDetail::create([
                'parent_id' => $this->id,
                'objectable_code' => $detail['objectable_code'] ?? null,
                'objectable_name' => $detail['objectable_name'] ?? null,
                'objectable_id' => $detail['objectable_id'] ?? null,
                'objectable_type' => $detail['objectable_type'] ?? null,
                'money' => $detail['money'] ?? null,
                'contractable_id' => $detail['contractable_id'] ?? null,
                'contractable_type' => $detail['contractable_type'] ?? null,
                'contractable_code' => $detail['contractable_code'] ?? null,
                'note' => $detail['note'] ?? null,
            ]);
            $total += $detail['money'] ?? 0;
        }
        $this->money = $total;
        $this->save();
    }
}
