<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\Cost;
use App\Model\Accounting\Currency;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use stdClass;

/**
 * @property int $id
 * @property string $code
 * @property int $type
 * @property string $reason
 * @property int $created_by
 * @property int $type_money_id
 * @property int $updated_by
 * @property int $status
 * @property float $exchange_rate
 * @property int $type_payment
 * @property int $supplier_id
 * @property int $customer_id
 * @property int $manage_approved_id
 * @property int $accounting_approved_id
 * @property int $chief_accounting_approved_id
 * @property int $board_of_manager_approved_id
 *
 */
class BillPaymentRequest extends BaseModel
{
    protected $fillable = [
        'code',
        'type',
        'type_payment',
        'reason',
        'type_money_id',
        'status',
        'exchange_rate',
        'created_by',
        'updated_by',
        'company_id',
        'department_id',
        'part_id',
        'customer_id',
        'customer_name',
        'customer_code',
        'supplier_id',
        'supplier_code',
        'supplier_name',
        'account_name',
        'account_number',
        'bank_name',
        'bank_branch',
        'bank_province_name',
        'bank_province_id',
        'swift_code',
        'iban_number', 'bank_address', 'bank_id', 'mid_bank_id', 'mid_account_number', 'mid_account_name', 'mid_bank_name', 'mid_swift_code',
        'mid_iban_number', 'mid_bank_address', 'cost', 'has_contract', 'type_object', 'employee_id', 'employee_code', 'employee_name',
        'manage_approved_id','manage_approved_time', 'accounting_approved_id', 'chief_accounting_approved_id', 'board_of_manager_approved_id', 'note', 'note_accountant_dept', 'note_chief_accountant',
        'note_board_of_manager',
        'to_date'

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
    const STATUS_AWAITING_MANAGE_APPROVE = 2; // đợi trưởng phòng duyệt
    const STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE = 3; // đợi kế toán công nợ duyệt
    const STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE = 4; // đợi kế toán trưởng duyệt
    const STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE = 5; // đợi ban giám đốc duyệt
    const STATUS_AWAITING_CREATE_BILL_PAYMENT = 6; // đợi kế toán thanh toán tạo phiếu chi
    const STATUS_AWAITING_APPROVE_BILL_PAYMENT = 7;
    const STATUS_APPROVED_BILL_PAYMENT = 8;
    const STATUS_CANCEL = 9;
    const STATUS_REJECT = 10;

    const CHI_TRA_NHA_CUNG_CAP = 1;
    const CHI_TRA_LAI_KHACH_HANG = 2;
    const CHI_HOA_HONG_KHACH_HANG = 3;
    const CHI_THU_NHAP_CHO_NHAN_VIEN = 4;
    const CHI_CONG_NO = 5;
    const CHI_CHO_THUC_HIEN_HOP_DONG = 6;
    const CHI_CHO_QUAN_LY = 7;
    const CHI_MUA_BAN_NGOAI_TE = 8;
    const CHI_NOP_TIEN_NGAN_HANG = 9;
    const CHI_KHAC = 10;
    const CHI_VAN_CHUYEN = 12;


    const TYPE = [
        1 => 'Chi trả nhà cung cấp',
        2 => 'Chi trả lại khách hàng',
        3 => 'Chi thưởng NVKD',
        4 => 'Chi thu nhập cho nhân viên',
        // 5 => 'Chi công nợ',
        6 => 'Chi thưởng thực hiện hợp đồng',
        // 7 => 'Chi cho quản lý',
        // 8 => 'Chi mua bán ngoại tệ',
        // 9 => 'Chi nộp tiền ngân hàng',
        10 => 'Chi khác',
        // 11 => 'Chi cho thực hiện hợp đồng',
        12 => 'Thanh toán chi phí vận chuyển NCC',
    ];

    const TYPE_PAYMENT = [
        1 => 'TM',
        2 => 'CK'
    ];

    const COST = [
        1 => 'Phí do người chuyển tiền chịu',
        2 => 'Phí do người hưởng chịu',
        3 => 'Phí chia sẻ cho 2 bên'
    ];

    const TYPE_CONTRACT_IMPORT = [
        1 => 'Mua trong nước',
        2 => 'Mua ngoài',
        3 => 'Mua nước ngoài'
    ];

    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_MANAGE_APPROVE,
            'name' => 'Chờ TP duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE,
            'name' => 'Chờ kế toán công nợ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE,
            'name' => 'Chờ kế toán trưởng duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE,
            'name' => 'Chờ ban giám đốc duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_CREATE_BILL_PAYMENT,
            'name' => 'Chờ tạo phiếu chi',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_AWAITING_APPROVE_BILL_PAYMENT,
            'name' => 'Chờ duyệt phiếu chi',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_APPROVED_BILL_PAYMENT,
            'name' => 'Duyệt phiếu chi',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_CANCEL,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_REJECT,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public static function type_payment_for_select()
    {
        $result = [];
        foreach (self::TYPE_PAYMENT as $key => $name) {
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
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

    public static function cost_for_select()
    {
        $result = [];
        foreach (self::COST as $key => $name) {
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public static function type_contract_import_for_select()
    {
        $result = [];
        foreach (self::TYPE_CONTRACT_IMPORT as $key => $name) {
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public function details()
    {
        return $this->hasMany(BillPaymentRequestDetail::class, 'bill_payment_request_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'type_money_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function billPayment()
    {
        return $this->hasOne(BillPayment::class, 'bill_payment_request_id');
    }

    public function billPaymentAuthorizations()
    {
        return $this->hasOne(BillPaymentAuthorization::class, 'bill_payment_request_id');
    }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillPaymentRequest::query()->with(['details.customer',
        'details.supplier',
        'employee_create.info.department', 'customer']);

        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả phiếu đề nghị thanh toán của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu đề nghị thanh toán của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu đề nghị thanh toán của phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu đề nghị thanh toán của bộ phận')) {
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
        if ($request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->department) {
            $query->where('department_id', $request->department);
        }

        if ($request->part) {
            $query->where('part_id', $request->part);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->_type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }
        if ($request->_type == 'for-approved') {
            $query->where('company_id', auth()->user()->info->company_id);
            $query->where(function ($sql) {
                if (auth()->user()->hasPermissionTo('Trưởng phòng duyệt đề nghị thanh toán')) {
                    $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                    $sql->orWhere(function ($sql) use ($departments) {
                        $sql->where('status', self::STATUS_AWAITING_MANAGE_APPROVE)
                            ->whereIn('department_id', $departments);
                    });
                }
                if (auth()->user()->hasPermissionTo('Kế toán công nợ duyệt đề nghị thanh toán')) {
                    $sql->orWhere('status', self::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE);
                }
                if (auth()->user()->hasPermissionTo('Kế toán trưởng duyệt đề nghi thanh toán')) {
                    $sql->orWhere('status', self::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE);
                }
                if (auth()->user()->hasPermissionTo('Ban giám đốc duyệt đề nghi thanh toán')) {
                    $sql->orWhere('status', self::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE);
                }
                if (auth()->user()->hasPermissionTo('Kế toán thanh toán')) {
                    $sql->orWhere('status', self::STATUS_AWAITING_CREATE_BILL_PAYMENT);
                }
            });
        }
        if ($request->_type == 'approved') {
            $query->where(function ($sql) {
                $sql->orWhere('manage_approved_id', auth()->user()->id)
                    ->orWhere('accounting_approved_id', auth()->user()->id)
                    ->orWhere('chief_accounting_approved_id', auth()->user()->id)
                    ->orWhere('board_of_manager_approved_id', auth()->user()->id);
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->type_payment) {
            $query->where('type_payment', $request->type_payment);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->customer_id) {
            $details = BillPaymentRequestDetail::where('customer_id', $request->customer_id)->pluck('bill_payment_request_id')->toArray();
            $query->where(function ($sql) use ($details, $request) {
                $sql->whereIn('id', $details)->orWhere('customer_id', $request->customer_id);
            });
        }

        if ($request->supplier_id) {
            $details = BillPaymentRequestDetail::where('supplier_id', $request->supplier_id)->pluck('bill_payment_request_id')->toArray();
            $query->where(function ($sql) use ($details, $request) {
                $sql->whereIn('id', $details)->orWhere('supplier_id', $request->supplier_id);
            });
        }

        if ($request->payment_money_request_from) {
            $price_from = str_replace(',', '', $request->payment_money_request_from);
            $parentIds = BillPaymentRequestDetail::query()
                ->select('bill_payment_request_id')
                ->groupBy('bill_payment_request_id')->havingRaw("SUM(payment_money_request_exchange) >= $price_from")
                ->pluck('bill_payment_request_id')->toArray();

            $query->whereIn('id', $parentIds);
        }

        if ($request->payment_money_request_to) {
            $price_to = str_replace(',', '', $request->payment_money_request_to);
            $parentIds = BillPaymentRequestDetail::query()
                ->select('bill_payment_request_id')
                ->groupBy('bill_payment_request_id')->havingRaw("SUM(payment_money_request_exchange) <= $price_to")
                ->pluck('bill_payment_request_id')->toArray();

            $query->whereIn('id', $parentIds);
        }

        if ($request->reason) {
            $query->where('reason', 'like', '%' . $request->reason . '%');
        }

        return $query;
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForEdit($id)
    {
        /** @var BillPaymentRequest $data */
        $data = BillPaymentRequest::query()->where('id', $id)->with([
            'details',
            'currency',
            'details.contractable',
            'supplier',
            'details.product_export_requests',
            'employee_create.info'
        ])->first();
        $data->banks = $data->supplier ? $data->supplier->supplier_banks->where('is_main', 1)->all() : [];
        $data->mid_banks = $data->supplier ? $data->supplier->supplier_banks->where('is_main', 0)->all() : [];
        $data->supplier_type = $data->supplier ? $data->supplier->type : '';
        $data->created_by_name = $data->employee_create->fullname;
        $data->department_name = $data->employee_create->info->department->name;
        $newDetails = [];
        $details = $data->details;

        $billPaymentDetails = null;

        if($data->billPaymentAuthorizations) {
            $billPaymentDetails = $data->billPaymentAuthorizations->details;
        } elseif ($data->billPayment) {
            $billPaymentDetails = $data->billPayment->details;
        }

        foreach ($details as $index => $detail) {
            $detail->link_contract = $detail->contractable ? $detail->contractable->append('link')->link : '';
            $detail->contract_type = $detail->contractable->type ?? null;
            $detail->is_payment_begin = (bool)$detail->is_payment_begin;
            $detail->need_payment = (bool)$detail->need_payment;

            if($billPaymentDetails) {
                foreach ($billPaymentDetails as $key => $billPaymentDetail) {
                    if($index == $key) {
                        $detail->money_approve = $billPaymentDetail->payment_money_approve;
                        $detail->money_approve_exchange = $billPaymentDetail->payment_money_approve_exchange;
                    }
                }
            }


            $result = 0;
            if ($data->type == BillPaymentRequest::CHI_TRA_NHA_CUNG_CAP) {
                if ($data->has_contract == 1) {
                    $request = new stdClass();
                    if ($data->type_payment == 1) {
                        $request->supplier_id = $detail->supplier_id;
                    } else {
                        $request->supplier_id = $data->supplier_id;
                    }
                    list($status, $message, $result) = $detail->contractable ? $detail->contractable->getDataForBillPaymentRequest($request) : [false, '', 0];
                } else {
                    list($status, $message, $result) = $data->supplier->getPaymentMoney();
                }
            } else if ($data->type == BillPaymentRequest::CHI_TRA_LAI_KHACH_HANG || $data->type == BillPaymentRequest::CHI_CHO_THUC_HIEN_HOP_DONG) {
                $request = new stdClass();
                $request->customer_id = $data->customer_id ?? $detail->customer_id ?? '';
                if ($data->type == 6) {
                    $request->employee_id = $data->created_by;
                    $request->work_id = Work::getByCode()['TTHHD'] ?? '';
                }
                list($status, $message, $result) = $detail->contractable ? $detail->contractable->getDataForBillPaymentRequest($data->type, $request) : [false, '', 0];
                foreach ($detail->product_export_requests as $product_export_request) {
                    $product_export_request->product_export_request_code = $product_export_request->product_export_request->code;
                    $product_export_request->can_payment_money = $product_export_request->product_export_request->get_can_payment_money($data->type);
                }
            } else if($data->type == BillPaymentRequest::CHI_VAN_CHUYEN) {
                $money_payed = 0;
                if($detail->delivery_trip_accounting_id) {
                    $money_payed = $detail->delivery_trip_accounting->getPaymentMoney($detail->delivery_trip_accounting_id);
                } elseif ($detail->other_delivery_trip_accounting_id) {
                    $money_payed = $detail->other_delivery_trip_accounting->getPaymentMoney($detail->other_delivery_trip_accounting_id);
                }

                $result = $detail->total_cost_transition - $money_payed;

                if($detail->delivery_trip_id) {
                    $detail->link_delivery_trip = '<a href="'.route('deliveryTrip.show', $detail->delivery_trip_id).'" target="_blank">'.$detail->delivery_trip_code.'</a>';
                } elseif ($detail->other_delivery_trip_id) {
                    $detail->link_delivery_trip = '<a href="'.route('otherDeliveryTrip.show', $detail->other_delivery_trip_id).'" target="_blank">'.$detail->other_delivery_trip_code.'</a>';
                }

            }

            $newDetails[] = array_merge([
                'payment_money' => $result,
                'money_payed' => $money_payed ?? 0,
            ], $detail->toArray());
        }

        $data = $data->toArray();
        $data['details'] = $newDetails;
        return $data;
    }

    public function syncDetails($details)
    {
        $bill_payment_request_details = BillPaymentRequestDetail::query()->where('bill_payment_request_id', $this->id)->get();
        foreach ($bill_payment_request_details as $bill_payment_request_detail) {
            BillPaymentRequestDetailProductExportRequest::query()->where('bill_payment_request_detail_id', $bill_payment_request_detail->id)->delete();
            $bill_payment_request_detail->delete();
        }

        foreach ($details as $detail) {
            if (!$detail['need_payment']) continue;
            $bill = BillPaymentRequestDetail::create([
                'bill_payment_request_id' => $this->id,
                'customer_id' => $detail['customer_id'] ?? null,
                'customer_code' => $detail['customer_code'] ?? null,
                'customer_name' => $detail['customer_name'] ?? null,
                'supplier_id' => $detail['supplier_id'] ?? null,
                'supplier_code' => $detail['supplier_code'] ?? null,
                'supplier_name' => $detail['supplier_name'] ?? null,
                'employee_id' => $detail['employee_id'] ?? null,
                'employee_code' => $detail['employee_code'] ?? null,
                'employee_name' => $detail['employee_name'] ?? null,
                'contractable_id' => $detail['contractable_id'] ?? null,
                'contract_code' => $detail['contract_code'] ?? null,
                'contractable_type' => $detail['contractable_type'] ?? null,
                'type_contract_import' => $detail['type_contract_import'] ?? null,
                'payment_money_request' => $detail['payment_money_request'],
                'payment_money_request_exchange' => $detail['payment_money_request_exchange'],
                'payment_money_manage' => $detail['payment_money_manage'] ?? null,
                'payment_money_manage_exchange' => $detail['payment_money_manage_exchange'] ?? null,
                'payment_money_accountant_debt' => $detail['payment_money_accountant_debt'] ?? null,
                'payment_money_accountant_debt_exchange' => $detail['payment_money_accountant_debt_exchange'] ?? null,
                'payment_money_chief_accountant' => $detail['payment_money_chief_accountant'] ?? null,
                'payment_money_chief_accountant_exchange' => $detail['payment_money_chief_accountant_exchange'] ?? null,
                'note' => $detail['note'] ?? null,
                'is_payment_begin' => $detail['is_payment_begin'] ?? 0,
                'need_payment' => $detail['need_payment'] ?? 0,
                'work_id' => $detail['work_id'] ?? null,

                'delivery_trip_id' => $detail['delivery_trip_id'] ?? null,
                'delivery_trip_code' => $detail['delivery_trip_code'] ?? null,
                'other_delivery_trip_id' => $detail['other_delivery_trip_id'] ?? null,
                'other_delivery_trip_code' => $detail['other_delivery_trip_code'] ?? null,
                'delivery_trip_accounting_id' => $detail['delivery_trip_accounting_id'] ?? null,
                'delivery_trip_accounting_code' => $detail['delivery_trip_accounting_code'] ?? null,
                'other_delivery_trip_accounting_id' => $detail['other_delivery_trip_accounting_id'] ?? null,
                'other_delivery_trip_accounting_code' => $detail['other_delivery_trip_accounting_code'] ?? null,
                'total_cost_transition' => $detail['total_cost_transition'] ?? null,
            ]);

            if (isset($detail['product_export_requests']) && !$detail['is_payment_begin']) {
                foreach ($detail['product_export_requests'] as $product_export_request) {
                    BillPaymentRequestDetailProductExportRequest::create([
                        'bill_payment_request_detail_id' => $bill->id,
                        'product_export_request_id' => $product_export_request['product_export_request_id'],
                        'allocated_value' => $product_export_request['allocated_value'],
                        'allocated_value_exchange' => $product_export_request['allocated_value_exchange']
                    ]);
                }
            }
        }
    }

    public function canEdit()
    {
        if (($this->status == self::STATUS_CREATING || $this->status == self::STATUS_REJECT) && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public function canDelete()
    {
        if (($this->status == self::STATUS_CREATING || $this->status == self::STATUS_REJECT) && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public function canCreateBillPayment()
    {
        $auth = auth()->user();
        if ($this->status == self::STATUS_AWAITING_CREATE_BILL_PAYMENT && $auth->can('Kế toán thanh toán')) {
            return true;
        }
        return false;
    }

    public static function canCancel($status)
    {
        if (auth()->user()->can('Trưởng phòng duyệt đề nghị thanh toán') && $status == self::STATUS_AWAITING_MANAGE_APPROVE) return true;
        if (auth()->user()->can('Kế toán công nợ duyệt đề nghị thanh toán') && $status == self::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE) return true;
        if (auth()->user()->can('Kế toán trưởng duyệt đề nghi thanh toán') && $status == self::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE) return true;
        if (auth()->user()->can('Ban giám đốc duyệt đề nghi thanh toán') && $status == self::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE) return true;
        if (auth()->user()->can('Kế toán thanh toán') && $status == self::STATUS_AWAITING_CREATE_BILL_PAYMENT) return true;
        return false;
    }

    public function canSendNotify()
    {
        if (in_array($this->status, [
            self::STATUS_AWAITING_MANAGE_APPROVE,
            self::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE,
            self::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE,
            self::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE,
            self::STATUS_AWAITING_CREATE_BILL_PAYMENT
        ])) {
            return true;
        }
        return false;
    }

    public function getPermissionWhenCancel()
    {
        if ($this->status == self::STATUS_AWAITING_MANAGE_APPROVE) {
            return ['Kinh doanh đề nghị thanh toán'];
        }
        if ($this->status == self::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE) {
            return [
                'Kinh doanh đề nghị thanh toán',
                'Trưởng phòng duyệt đề nghị thanh toán'
            ];
        }
        if ($this->status == self::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE) {
            return [
                'Kinh doanh đề nghị thanh toán',
                'Trưởng phòng duyệt đề nghị thanh toán',
                'Kế toán công nợ duyệt đề nghị thanh toán'
            ];
        }
        if ($this->status == self::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE) {
            return [
                'Kinh doanh đề nghị thanh toán',
                'Trưởng phòng duyệt đề nghị thanh toán',
                'Kế toán công nợ duyệt đề nghị thanh toán',
                'Kế toán trưởng duyệt đề nghi thanh toán'
            ];
        }
        if ($this->status == self::STATUS_AWAITING_CREATE_BILL_PAYMENT) {
            return [
                'Kinh doanh đề nghị thanh toán',
                'Trưởng phòng duyệt đề nghị thanh toán',
                'Kế toán công nợ duyệt đề nghị thanh toán',
                'Kế toán trưởng duyệt đề nghi thanh toán',
                'Ban giám đốc duyệt đề nghi thanh toán'
            ];
        }
        return [];
    }

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'DNTT' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillPaymentRequest::class);
    }

    public function getPrintData($data)
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['SO_PHIEU'] = $data['code'];
        $result['HINH_THUC_THANH_TOAN'] = self::TYPE_PAYMENT[$data['type_payment']];
        $result['LOAI_THANH_TOAN'] = self::TYPE[$data['type']];
        $result['LY_DO_CHI'] = $data['reason'];
        $result['NGAY_LAP'] = Carbon::parse($data['created_at'])->format('d-m-Y');
        $result['NGUOI_LAP'] = $data['employee_create']['info']['fullname'];
        $result['PHONG_BAN'] = $data['employee_create']['info']['department']['name'];

        $result['NGAY'] = Carbon::parse($data['created_at'])->format('d');
        $result['THANG'] = Carbon::parse($data['created_at'])->format('m');
        $result['NAM'] = Carbon::parse($data['created_at'])->format('Y');

        $result['TY_GIA'] = $data['currency']['name'] . ' ' . number_format($data['exchange_rate']);

        $result['STK_KHACH_HANG'] = $data['account_number'];
        $result['TAI_KHOAN_KHACH_HANG'] = $data['account_name'];
        $result['TEN_NGAN_HANG'] = $data['bank_name'];
        $result['CHI_NHANH'] = $data['bank_branch'];
        $result['THANH_PHO'] = $data['bank_province_name'];
        $result['NGAY_NHAN'] = $data['manage_approved_time'] ? Carbon::parse($data['manage_approved_time'])->format('d-m-Y') : '';

        if ($data['type_money_id'] != 1) {
            $result['CHI_TIET'] = $this->billPaymentRequestWithExchangeTable($data);
        } else {
            $result['CHI_TIET'] = $this->billPaymentRequestTable($data);
        }
        if ($this->type_delivery($data)) {
            $result['NHA_CUNG_CAP'] = '<strong>Nhà cung cấp: </strong>'. $data['supplier_code'] .' - '. $data['supplier_name'];
        }
        if ($this->type_supplier_has_contract($data)) {
            if ($data['type_payment'] == 2) {
                $result['NHA_CUNG_CAP'] = '<strong>Nhà cung cấp: </strong>'. $data['supplier_code'] .' - '. $data['supplier_name'];
            }
            $result['SO_PHIEU'] = 'Số phiếu: <strong>'. $data['code'] .'</strong>';
        }
        if (isset($data['supplier']) && $data['supplier']['customer_type'] == 3) {
            $cost = self::COST[$data['cost']];
            $result['PHI'] = '<strong>Phí: </strong>'. $cost;
            $result['IBAN_NUMBER'] = '<strong>IBAN Number: </strong>'. $data['iban_number'];
            $result['SWIFT_CODE'] = '<strong>Swift Code: </strong>'. $data['swift_code'];
        }

        $result['BAN_GIAM_DOC'] = (!in_array($this->status, [1, 9, 10]) && in_array($this->status, [6, 7, 8])) && Employee::query()->find($data['board_of_manager_approved_id'])
            ? Employee::query()->find($data['board_of_manager_approved_id'])->fullname . '<br>' . 'Đã duyệt' : '';
        $result['KE_TOAN_TRUONG'] = (!in_array($this->status, [1, 9, 10]) && in_array($this->status, [6, 7, 8])) && Employee::query()->find($data['chief_accounting_approved_id'])
            ? Employee::query()->find($data['chief_accounting_approved_id'])->fullname . '<br>' . 'Đã duyệt' : '';
        $result['NGUOI_NHAN_TIEN'] = (!in_array($this->status, [1, 9, 10]) && in_array($this->status, [4, 5, 6, 7, 8])) && Employee::query()->find($data['accounting_approved_id'])
            ? Employee::query()->find($data['accounting_approved_id'])->fullname . '<br>' . 'Đã duyệt' : '';
        $result['TRUONG_PHONG'] = (!in_array($this->status, [1, 9, 10]) && in_array($this->status, [3, 4, 5, 6, 7, 8])) && Employee::query()->find($data['manage_approved_id'])
            ? Employee::query()->find($data['manage_approved_id'])->fullname . '<br>' . 'Đã duyệt' : '';
        $result['NGUOI_LAP_PHIEU'] = $data['employee_create']['info']['fullname'] . '<br>' . 'Đã ký';
        return $result;
    }

    private function billPaymentRequestWithExchangeTable($data)
    {
        $rows = '';
        $currency = Currency::query()->find($data['type_money_id']);

        $total_commission_customer_remain = 0;
        $total_payment_money_request = 0;
        $total_payment_money = 0;

        $total_payment_money_approve = 0;
        $total_payment_money_approve_exchange = 0;

        $billTypes = [
            1 => 'Số tiền còn nợ',
            2 => 'Công nợ còn lại',
            3 => 'Số dư còn nợ',
            6 => 'Số tiền còn lại',
            12 => 'Số tiền còn lại',
        ];

        foreach ($data['details'] as $index => $item) {

            if(! $item['customer_name']) {
                $customer_name = str_replace('&', ' &amp; ', $data['customer_code']). ' - ' . str_replace('&', ' &amp; ', $data['customer_name']);
            } else {
                $customer_name = str_replace('&', ' &amp; ', $item['customer_name']);
            }

            $rows = $rows . '<tr>';
            $rows = $rows . '<td style="border: 1px solid black; text-align: center">' . ($index + 1) . '</td>';
            if ($this->type_customer_cash($data)) {
                $rows = $rows . '<td>' . $customer_name . '</td>';
            }
            $rows = $rows . '<td style="border: 1px solid black; vertical-align: top">' . str_replace('&', ' &amp; ', $item['contract_code']) . '</td>';
            $rows = $rows . '<td style="border: 1px solid black; vertical-align: top; text-align: right;">' . number_format($item['payment_money']) . '</td>';
            $rows = $rows . '<td style="border: 1px solid black; vertical-align: top; text-align: right">' . formatCurrency($item['payment_money_request'], 2) . '</td>';
            $rows = $rows . '<td style="border: 1px solid black; vertical-align: top; text-align: right">' . number_format($item['payment_money_request_exchange']) . '</td>';
            $rows = $rows . '<td style="border: 1px solid black; vertical-align: top; text-align: right">' . formatCurrency($this->getPaymentMoneyApprove($item, false), 2) . '</td>';
            $rows = $rows . '<td style="border: 1px solid black; vertical-align: top; text-align: right">' . number_format($this->getPaymentMoneyApprove($item)) . '</td>';
            $rows = $rows . '<td style="border: 1px solid black; vertical-align: top">' . $item['note'] . '</td>';
            $rows = $rows . '</tr>';

            $total_commission_customer_remain += $item['payment_money'];
            $total_payment_money_request += $item['payment_money_request'];
            $total_payment_money += $item['payment_money_request_exchange'];

            $total_payment_money_approve += $this->getPaymentMoneyApprove($item, false);
            $total_payment_money_approve_exchange += $this->getPaymentMoneyApprove($item);

        }

        $title = '';
        $total_colspan = 2;
        if ($this->type_customer_cash($data)) {
            $title .= '<td style="border: 1px solid black; text-align: center; width: 200px" rowspan="2"><b>Khách hàng</b></td>';
            $total_colspan += 1;
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px" rowspan="2"><b>STT</b></td>
                    '.$title.'
                    <td style="border: 1px solid black; text-align: center; width: 200px" rowspan="2"><b>Số đơn hàng/Hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>' . $billTypes[$data['type']] . '</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px" colspan="2"><b>Số tiền đề nghị chi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px" colspan="2"><b>Số tiền duyệt chi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Ghi chú</b></td>
                </tr>

                <tr>
                <td style="border: 1px solid black; text-align: center; width: 120px">' . $currency->name . '</td>
                <td style="border: 1px solid black; text-align: center; width: 120px">VND</td>

                <td style="border: 1px solid black; text-align: center; width: 120px">' . $currency->name . '</td>
                <td style="border: 1px solid black; text-align: center; width: 120px">VND</td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '
            <tr>
            <td style="border: 1px solid black; text-align: center;" colspan="'.$total_colspan.'"><b>Tổng cộng</b></td>
            <td style="border: 1px solid black; text-align: right;" ><b>' . number_format($total_commission_customer_remain) . '</b></td>
            <td style="border: 1px solid black; text-align: right;" ><b>' . formatCurrency($total_payment_money_request, 2) . '</b></td>
            <td style="border: 1px solid black; text-align: right;" ><b>' . number_format($total_payment_money) . '</b></td>
            <td style="border: 1px solid black; text-align: right;" ><b>' . (formatCurrency($total_payment_money_approve, 2)) . '</b></td>
            <td style="border: 1px solid black; text-align: right;" ><b>' . (number_format($total_payment_money_approve_exchange)) . '</b></td>
            <td style="border: 1px solid black; text-align: center;" ></td>
            </tr>
            </tbody>
        </table>';

        return $result;
    }

    public function type_delivery($data)
    {
        return $data["type"] == 12;
    }

    public function type_employee_cash($data)
    {
        return (isset($data["type_employee"]) && $data["type_payment"] == 1);
    }

    public function type_customer_cash($data)
    {
        return (isset($data["type_customer"]) && $data["type_payment"] == 1);
    }

    public function type_supplier_cash($data)
    {
        return (isset($data["type_supplier"]) && $data["type_payment"] == 1);
    }

    public function type_supplier_has_contract($data)
    {
        return ($data["type"] == 1 && $data["has_contract"] == 1);
    }

    public function type_customer_has_contract($data)
    {
        return ($data["type"] == 2 || $data["type"] == 3);
    }

    public function type_employee_has_contract($data)
    {
        return ($data["type"] == 6);
    }

    private function billPaymentRequestTable($data)
    {
        $rows = '';

        $billTypes = [
            1 => 'Số tiền còn nợ',
            2 => 'Công nợ còn lại',
            3 => 'Số dư còn nợ',
            6 => 'Số tiền còn lại',
            12 => 'Số tiền còn lại',
        ];

        foreach ($data['details'] as $index => $item) {
            $rows = $rows . '<tr>';
            $rows = $rows . '<td style="text-align: center; border: 1px solid black">' . ($index + 1) . '</td>';
            if ($this->type_delivery($data)) {
                $delivery_trip_code = $item['delivery_trip_code'] ?? $item['other_delivery_trip_code'];
                $delivery_trip_accounting_code = $item['delivery_trip_accounting_code'] ?? $item['other_delivery_trip_accounting_code'];
                $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . str_replace('&', ' &amp; ', $delivery_trip_code) . '</td>';
                $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . str_replace('&', ' &amp; ', $delivery_trip_accounting_code) . '</td>';
            }
            if ($this->type_customer_cash($data)) {
                $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['customer_code']) . ' - ' . str_replace('&', ' &amp; ', $item['customer_name']) . '</td>';
            }
            if ($this->type_supplier_cash($data)) {
                $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['supplier_code']) . ' - ' . str_replace('&', ' &amp; ', $item['supplier_name']) . '</td>';
            }
            if ($this->type_employee_cash($data)) {
                $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['employee_code']) . ' - ' . str_replace('&', ' &amp; ', $item['employee_name']) . '</td>';
            }
            if ($this->type_customer_cash($data)) {
                $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['customer_code']) . ' - ' . str_replace('&', ' &amp; ', $item['customer_name']) . '</td>';
            }
            if ($this->type_supplier_has_contract($data) || $this->type_customer_has_contract($data) || $this->type_employee_has_contract($data)) {
                if ($this->type_supplier_has_contract($data)) {
                    if ($data['type_payment'] == 1) {
                        $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['supplier_code']) . ' - ' . str_replace('&', ' &amp; ', $item['supplier_name']) . '</td>';
                    }
                    $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['contract_code']) . '</td>';
                } else {
                    $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['contract_code']) . '</td>';
                }
            }
            $rows = $rows . '<td style="vertical-align: top; text-align: right; border: 1px solid black">' . formatCurrency($item['payment_money']) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right; border: 1px solid black">' . formatCurrency($item['payment_money_request']) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right; border: 1px solid black">' . ( (!in_array($this->status, [1, 9, 10]) && in_array($this->status, [3, 4, 5, 6, 7, 8])) ? formatCurrency($item['payment_money_manage']) : '_') . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right; border: 1px solid black">' . ( (!in_array($this->status, [1, 9, 10]) && in_array($this->status, [4, 5, 6, 7, 8])) ? formatCurrency($item['payment_money_accountant_debt']) : '_') . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right; border: 1px solid black">' . ( (!in_array($this->status, [1, 9, 10]) && in_array($this->status, [6, 7, 8])) ? formatCurrency($item['payment_money_chief_accountant']) : '_') . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right; border: 1px solid black">' .(isset($item['money_approve']) ? formatCurrency($item['money_approve']) : '_') . '</td>';
            $rows = $rows . '<td style="vertical-align: top; border: 1px solid black">' . $item['note'] . '</td>';
            $rows = $rows . '</tr>';
        }

        $total_payment_money = collect($data['details'])->reduce(function ($acc, $cur) {
            return $acc + $cur['payment_money'];
        }, 0);
        $total_payment_money_request = collect($data['details'])->reduce(function ($acc, $cur) {
            return $acc + $cur['payment_money_request'];
        }, 0);
        $total_payment_money_manage = collect($data['details'])->reduce(function ($acc, $cur) {
            return $acc + ((!in_array($this->status, [1, 9, 10]) && in_array($this->status, [3, 4, 5, 6, 7, 8])) ? $cur['payment_money_manage'] : 0);
        }, 0);
        $total_payment_money_accountant_debt = collect($data['details'])->reduce(function ($acc, $cur) {
            return $acc + ((!in_array($this->status, [1, 9, 10]) && in_array($this->status, [4, 5, 6, 7, 8])) ? $cur['payment_money_accountant_debt'] : 0);
        }, 0);
        $total_payment_money_chief_accountant = collect($data['details'])->reduce(function ($acc, $cur) {
            return $acc + ((!in_array($this->status, [1, 9, 10]) && in_array($this->status, [6, 7, 8])) ? $cur['payment_money_chief_accountant'] : 0);
        }, 0);
        $total_money_approve = collect($data['details'])->reduce(function ($acc, $cur) {
            if (isset($cur['money_approve'])) {
                return $acc + $cur['money_approve'];
            } return $acc;
        }, 0);

        $title = '';
        $total_title = '';
        if ($this->type_delivery($data)) {
            $title .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số chuyến xe</b></td>';
            $title .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Hạch toán</b></td>';
            $total_title .= '<tr>
                    <td style="text-align: center; border: 1px solid black;" colspan="3"><b>Tổng cộng</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_request).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_manage).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_accountant_debt).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_chief_accountant).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_money_approve).'</b></td>
                    <td style="text-align: center; border: 1px solid black;" ><b></b></td>
            </tr>';
        }
        if (($this->type_supplier_has_contract($data) || $this->type_customer_has_contract($data)) && $data['type_payment'] == 1) {
            $total_title .= '<tr>
                    <td style="text-align: center; border: 1px solid black;" colspan="2"><b>Tổng cộng</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_request).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_manage).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_accountant_debt).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_chief_accountant).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_money_approve).'</b></td>
                    <td style="text-align: center; border: 1px solid black;" ><b></b></td>
            </tr>';
        }
        if ($this->type_employee_has_contract($data) || ($this->type_supplier_has_contract($data) || $this->type_customer_has_contract($data)) && $data['type_payment'] != 1) {
            $total_title .= '<tr>
                    <td style="text-align: center; border: 1px solid black;" colspan="2"><b>Tổng cộng</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_request).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_manage).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_accountant_debt).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_payment_money_chief_accountant).'</b></td>
                    <td style="text-align: right; border: 1px solid black;" ><b>'.formatCurrency($total_money_approve).'</b></td>
                    <td style="text-align: center; border: 1px solid black;" ><b></b></td>
            </tr>';
        }

        if ($this->type_customer_cash($data)) {
            $title .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Khách hàng</b></td>';
        }
        if ($this->type_employee_cash($data)) {
            $title .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhân viên</b></td>';
        }
        if ($this->type_supplier_cash($data)) {
            $title .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhà cung cấp</b></td>';
        }
        if ($this->type_supplier_has_contract($data) || $this->type_customer_has_contract($data) || $this->type_employee_has_contract($data)) {
            if ($this->type_supplier_has_contract($data)) {
                if ($data['type_payment'] == 1) {
                    $title .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhà cung cấp</b></td>';
                }
                $title .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số hợp đồng nhập mua</b></td>';
            } else {
                $title .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số đơn hàng/Hợp đồng</b></td>';
            }
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 50px;" rowspan="2"><b>STT</b></td>
                    '.$title.'
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>' . $billTypes[$data['type']] . '</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" ><b>Số tiền đề nghị chi</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" ><b>TP duyệt</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" ><b>KT công nợ duyệt</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" ><b>KT trưởng/BGD</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" ><b>Số tiền chi</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ghi chú</b></td>
                </tr>

                <tr>
                <td style="text-align: center; border: 1px solid black">VND</td>
                <td style="text-align: center; border: 1px solid black">VND</td>
                <td style="text-align: center; border: 1px solid black">VND</td>
                <td style="text-align: center; border: 1px solid black">VND</td>
                <td style="text-align: center; border: 1px solid black">VND</td>
                </tr>

            </thead>
            <tbody>'
            . $rows . $total_title .
            '</tbody>
        </table>';

        return $result;
    }

    // lấy số tiền duyệt chi
    private function getPaymentMoneyApprove($detail, $exchange = true)
    {
        $moneyApprove = 0;

        if ($exchange) {
            if ($detail['payment_money_chief_accountant_exchange'] > 0) {
                $moneyApprove = $detail['payment_money_chief_accountant_exchange'];
            } elseif ($detail['payment_money_accountant_debt_exchange'] > 0) {
                $moneyApprove = $detail['payment_money_accountant_debt_exchange'];
            } elseif ($detail['payment_money_manage_exchange'] > 0) {
                $moneyApprove = $detail['payment_money_manage_exchange'];
            }
        } else {
            if ($detail['payment_money_chief_accountant'] > 0) {
                $moneyApprove = $detail['payment_money_chief_accountant'];
            } elseif ($detail['payment_money_accountant_debt'] > 0) {
                $moneyApprove = $detail['payment_money_accountant_debt'];
            } elseif ($detail['payment_money_manage'] > 0) {
                $moneyApprove = $detail['payment_money_manage'];
            }
        }

        return $moneyApprove;
    }
}
