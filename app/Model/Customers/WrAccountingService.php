<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Product;
use GuzzleHttp\Psr7\UploadedFile;
use Tymon\JWTAuth\Claims\Custom;

class WrAccountingService extends BaseModel
{
    // trạng thái phiếu
    const DA_HACH_TOAN = 1;

    protected $fillable = [
        'id',
        'code',
        'wr_service_contract_id',
        'wr_approve_result_id',
        'customer_id',
        'customer_name',
        'status',
        'company_id',
        'department_id',
        'created_by',
        'total_service',
        'total_cost',
        'wr_accounting_service_request_id'
    ];
    // trạng thái phiếu duyệt kết quả
    public const STATUSES = [
        [
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->save();
        });
    }

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'total_service' => 'json',
        'total_cost' => 'json'
    ];


    public function wr_service_contract()
    {
        return $this->belongsTo(WrServiceContract::class, 'wr_service_contract_id', 'id');
    }

    public function wr_approve_result()
    {
        return $this->belongsTo(WrAssignTask::class, 'wr_approve_result_id', 'id');
    }

    public function wr_accounting_service_request()
    {
        return $this->belongsTo(WrAccountingServiceRequest::class, 'wr_accounting_service_request_id', 'id');
    }

    public function services()
    {
        return $this->hasMany(WrAccountingServiceItem::class, 'wr_accounting_service_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany(WrAccountingServiceCost::class, 'wr_accounting_service_id', 'id');
    }

    public function customer () {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function accounting()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable')->where('money_value_exchange', '<>', 0)->orderBy('group')->orderBy('id');
    }


    public function generateCode($param_text = '')
    {
        $text = $param_text ?: 'PGV';
        $this->code = \Auth::user()->info->company->code . "." . $text . "." . date("Y") . generateCode(6, $this->id);
        $this->save();
    }

    public static function searchByFilter($request, $request_type = '')
    {
        $query = WrAccountingService::query()->with(['wr_service_contract.employee_create' => withInfo(true)]);

        $permissions = [
            'is_all_company' => 'Xem phiếu hạch toán dịch vụ HDDV theo tổng công ty',
            'is_company' => 'Xem phiếu hạch toán dịch vụ HDDV theo công ty',
            'is_department' => 'Xem phiếu hạch toán dịch vụ HDDV theo phòng ban'
        ];

        if ($request->type == 'all') {
            if (auth()->user()->can($permissions['is_all_company'])) {
            } else if (auth()->user()->can($permissions['is_company'])) {
                $query->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can($permissions['is_department'])) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else {
                $query->where('created_by', auth()->user()->id);
            }
        } else if ($request->type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->requester_id)) {
            $wr_service_contract = WrServiceContract::where('created_by', $request->requester_id)->pluck('id')->toArray();
            $query->whereIn('wr_service_contract_id', $wr_service_contract);
        }

        if (!empty($request->wr_service_contract_code)) {
            $wr_service_contract = WrServiceContract::where('code', 'like', '%'.$request->wr_service_contract_code.'%')->pluck('id')->toArray();
            $query->whereIn('wr_service_contract_id', $wr_service_contract);
        }

        if (!empty($request->startDate)) {
            $query->whereDate('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->whereDate('created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    public function syncServices($services)
    {
        WrAccountingServiceItem::where('wr_accounting_service_id', $this->id)->delete();
        foreach ($services as $service) {
            $service['wr_accounting_service_id'] = $this->id;
            $object = new WrAccountingServiceItem();
            $object->fill($service);
            $object->save();
        }
    }

    public function syncCosts($costs)
    {
        WrAccountingServiceCost::where('wr_accounting_service_id', $this->id)->delete();
        foreach ($costs as $cost) {
            $cost['wr_accounting_service_id'] = $this->id;
            $object = new WrAccountingServiceCost();
            $object->fill($cost);
            $object->save();
        }
    }

    public function getDataCreateDept ()
    {
        $works = Work::getByCode();
        $accounts = [];
        $group = 1;
        $contract = $this->wr_service_contract;

        // loại bảo hành
        if($contract->type == WrServiceContract::BAO_HANH) {
            $sum_amount = $this->total_service['amount_after_extra'] + $this->total_cost['other_cost']['price_after_extra'] + $this->total_cost['delivery_cost']['price_after_extra'];
            $vat_cost = $sum_amount * $contract->vat_percent / 100;
            $sum_amount_after_vat = $sum_amount + $vat_cost;

            // hạch toán doanh thu
            AccountDetail::createDataSaveDept($accounts, 1311, $sum_amount_after_vat, AccountDetail::TYPE_DEPT, [5111, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 5113, $sum_amount, AccountDetail::TYPE_HAS, [1311], [Employee::class => $contract->created_by, 'group' => $group, Work::class => $works['DTHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $vat_cost, AccountDetail::TYPE_HAS, [1311], ['group' => $group]);

            // hạch toán giảm giá

            if(@$this->total_service['discount_price'] && $this->total_service['discount_price']) {
                AccountDetail::createDataSaveDept($accounts, 5213, $this->total_service['discount_price'], AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, 'group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 1311, $this->total_service['discount_price'], AccountDetail::TYPE_HAS, [5213], [Customer::class => $contract->customer_id, 'group' => $group]);
            }

            return [true, $accounts];
        } else {
            $sum_amount = $this->total_service['amount_after_extra'] + $this->total_cost['other_cost']['price_after_extra'] + $this->total_cost['delivery_cost']['price_after_extra'];
            $vat_cost = $sum_amount * $contract->vat_percent / 100;
            $sum_amount_after_vat = $sum_amount + $vat_cost;
            // hạch toán doanh thu
            AccountDetail::createDataSaveDept($accounts, 1311, $sum_amount_after_vat, AccountDetail::TYPE_DEPT, [5111, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 5113, $sum_amount, AccountDetail::TYPE_HAS, [1311], [Employee::class => $contract->created_by, 'group' => $group, Work::class => $works['DTHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $vat_cost, AccountDetail::TYPE_HAS, [1311], ['group' => $group]);

            // hạch toán chiết khấu
            $rebate_price = $this->total_service['rebate_price'];
            $rebate_price_vat = $contract->vat_percent * $rebate_price / 100;
            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 5211, $rebate_price, AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, 'group' => $group, Work::class => $works['CKHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $rebate_price_vat, AccountDetail::TYPE_DEPT, [1311], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 1311, ($rebate_price + $rebate_price_vat), AccountDetail::TYPE_HAS, [5211, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);


            // Hạch toán giảm trừ doanh thu
            $sale_invoice = $this->total_service['amount_discount'] + $this->total_cost['other_cost']['discount'] + $this->total_cost['delivery_cost']['discount'];
            $sale_invoice_vat = $contract->vat_percent * $sale_invoice / 100;

            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 5213, $sale_invoice, AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, 'group' => $group, Work::class => $works['GGHH'] ?? '']);
            AccountDetail::createDataSaveDept($accounts, 33311, $sale_invoice_vat, AccountDetail::TYPE_DEPT, [1311], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 1311, ($sale_invoice + $sale_invoice_vat), AccountDetail::TYPE_HAS, [5213, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);


            // hach toan gia von
            $sum_export_price = 0;
            $group = $group + 1;
            foreach ($this->services as $service) {
                $sum_export_price += $service->amount_cost_price;
                AccountDetail::createDataSaveDept($accounts, 1541, $service->amount_cost_price, AccountDetail::TYPE_HAS, [632], ['service_name' => $service->service_name, 'group' => $group]);
            }

            AccountDetail::createDataSaveDept($accounts, 632, $sum_export_price, AccountDetail::TYPE_DEPT, [1541], ['group' => $group]);

            $support_accounting = $contract->support_accounting();
            $support_accounting = $support_accounting->first();
            if ($support_accounting) {
                // tính phần trăm giá trị lần xuất hàng trên tổng giá trị HD trước thuế không bao gồm chi phí và vận chuyển
                // (thành tiền bán sau gửi - giảm giá bán - chiết khấu) / (tổng giá trị HD - chi phí,vận chuyển)
                $total_cost_without_delivery = $support_accounting->before_vat_total - $support_accounting->before_vat_other_cost - $support_accounting->before_vat_delivery_cost;
                $percent_export_not_cost = $total_cost_without_delivery ? ($this->total_service['amount_after_extra'] - $this->total_service['discount_price'] - $this->total_service['rebate_price']) / $total_cost_without_delivery : 0;

                foreach ($support_accounting->departments as $department) {
                    if ($department->is_main) {
                        $department_root = $department->department_root;
                    } else {
                        $department_root = $department->objectable;
                    }

                    $manager_department = $department_root->department_lead ?? null;
                    $account_number = 35241;

                    if (!$manager_department) {
                        return [false, 'Chưa cấu hình trưởng phòng '.$department_root->name.'!'];
                    }

                    // nhân viên
                    foreach ($department->employees as $support_accounting_employee) {
                        // Phần trăm tính hoa hồng của khách hàng
                        $commission_sale_percent = $support_accounting_employee->commission_sale_percent;
                        if ($department->is_main == 1) { // phòng thực hiện
                            // hạch toán thưởng thực hiện hợp đồng
                            $diff_employee_amount = $percent_export_not_cost * $support_accounting->contract_performance_bonus_before_vat * ($department->diff_employee_percent / 100) * ($commission_sale_percent / 100);
                            $group = $group + 1;
                            AccountDetail::createDataSaveDept($accounts, 5211, $diff_employee_amount, AccountDetail::TYPE_DEPT, [35241], [Employee::class => $contract->created_by, Work::class => $works['TTHHD'], 'group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 35241, $diff_employee_amount, AccountDetail::TYPE_HAS, [5211], [Employee::class => $support_accounting_employee->employee_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            // hạch toán thuế tncn tạm tính
                            $corporate_income_tax = $percent_export_not_cost * $support_accounting->personal_income_tax * ($department->diff_employee_percent / 100) * ($commission_sale_percent / 100);
                            $group = $group + 1;
                            AccountDetail::createDataSaveDept($accounts, 35241, $corporate_income_tax, AccountDetail::TYPE_DEPT, [3335], [Employee::class => $support_accounting_employee->employee_id, Work::class => $works['TTHHD'], 'group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 3335, $corporate_income_tax, AccountDetail::TYPE_HAS, [35241], [Employee::class => $support_accounting_employee->employee_id, Work::class => $works['TTHHD'], 'group' => $group]);
                        }
                        $group = $group + 1;
                        $month_employee_amount = $percent_export_not_cost * $department->month_employee_amount * ($commission_sale_percent / 100);
                        AccountDetail::createDataSaveDept($accounts, 6411, $month_employee_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, $account_number, $month_employee_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $support_accounting_employee->employee_id, Work::class => $works['TNST'] ?? '', 'group' => $group]);
                        // hạch toán hoa hồng cho nv kinh doanh sau quyết toán
                        $group = $group + 1;
                        $after_settlement_employee_amount = $percent_export_not_cost * $department->after_settlement_employee_amount * ($commission_sale_percent / 100);
                        AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_employee_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_employee_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $support_accounting_employee->employee_id, Work::class => $works['TNSQ'] ?? '', 'group' => $group]);
                    }

                    // trưởng bộ phận
                    $manager_part_accounted = [];
                    foreach ($department->employees as $employee) {
                        $manager_part = $employee->part->part_lead ?? null;
                        if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                            array_push($manager_part_accounted, $manager_part->id);
                            if ($department->is_main == 1) {
                                // hạch toán thưởng thực hiện hợp đồng
                                $diff_part_lead_amount = $percent_export_not_cost * $support_accounting->contract_performance_bonus_before_vat * ($department->diff_part_lead_percent / 100);
                                $group = $group + 1;
                                AccountDetail::createDataSaveDept($accounts, 5211, $diff_part_lead_amount, AccountDetail::TYPE_DEPT, [35241], [Employee::class => $contract->created_by, Work::class => $works['TTHHD'], 'group' => $group]);
                                AccountDetail::createDataSaveDept($accounts, 35241, $diff_part_lead_amount, AccountDetail::TYPE_HAS, [5211], [Employee::class => $manager_part->id, Work::class => $works['TTHHD'], 'group' => $group]);
                                // hạch toán thuế tncn tạm tính
                                $corporate_income_tax = $percent_export_not_cost * $support_accounting->personal_income_tax * ($department->diff_part_lead_percent / 100);
                                $group = $group + 1;
                                AccountDetail::createDataSaveDept($accounts, 35241, $corporate_income_tax, AccountDetail::TYPE_DEPT, [3335], [Employee::class => $manager_part->id, Work::class => $works['TTHHD'], 'group' => $group]);
                                AccountDetail::createDataSaveDept($accounts, 3335, $corporate_income_tax, AccountDetail::TYPE_HAS, [35241], [Employee::class => $manager_part->id, Work::class => $works['TTHHD'], 'group' => $group]);
                            }
                            $group = $group + 1;
                            $month_part_lead_amount = $percent_export_not_cost * $department->month_part_lead_amount;
                            // hạch toán hoa hông theo tháng
                            AccountDetail::createDataSaveDept($accounts, 6411, $month_part_lead_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, $account_number, $month_part_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_part->id, Work::class => $works['TNST'] ?? '', 'group' => $group]);
                            // hạch toán hoa hồng sau quyết toán
                            $group = $group + 1;
                            $after_settlement_part_lead_amount = $percent_export_not_cost * $department->after_settlement_part_lead_amount;
                            AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_part_lead_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                            AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_part_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_part->id, Work::class => $works['TNSQ'] ?? '', 'group' => $group]);
                        }
                    }

                    // Trưởng phòng
                    if ($department->is_main == 1) { // phòng thực hiện
                        // hạch toán thưởng thực hiện hợp đồng
                        $diff_department_lead_amount = $percent_export_not_cost * $support_accounting->contract_performance_bonus_before_vat * ($department->diff_department_lead_percent / 100);
                        $group = $group + 1;
                        AccountDetail::createDataSaveDept($accounts, 5211, $diff_department_lead_amount, AccountDetail::TYPE_DEPT, [35241], [Employee::class => $contract->created_by, Work::class => $works['TTHHD'], 'group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 35241, $diff_department_lead_amount, AccountDetail::TYPE_HAS, [5211], [Employee::class => $manager_department->id, Work::class => $works['TTHHD'], 'group' => $group, 'employee_department_id' => $department_root->id]);
                        // hạch toán thuế tncn tạm tính
                        $corporate_income_tax = $percent_export_not_cost * $support_accounting->personal_income_tax * ($department->diff_department_lead_percent / 100);
                        $group = $group + 1;
                        AccountDetail::createDataSaveDept($accounts, 35241, $corporate_income_tax, AccountDetail::TYPE_DEPT, [3335], [Employee::class => $manager_department->id, Work::class => $works['TTHHD'], 'group' => $group, 'employee_department_id' => $department_root->id]);
                        AccountDetail::createDataSaveDept($accounts, 3335, $corporate_income_tax, AccountDetail::TYPE_HAS, [35241], [Employee::class => $manager_department->id, Work::class => $works['TTHHD'], 'group' => $group]);
                    }
                    $group = $group + 1;
                    // hạch toán hoa hông theo tháng
                    $month_department_lead_amount = $percent_export_not_cost * $department->month_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 6411, $month_department_lead_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, $account_number, $month_department_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_department->id, Work::class => $works['TNST'] ?? '',  'group' => $group, 'employee_department_id' => $department_root->id]);
                    $group = $group + 1;
                    // hạch toán hoa hồng sau quyết toán
                    $after_settlement_department_lead_amount = $percent_export_not_cost * $department->after_settlement_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_department_lead_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_department_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_department->id, Work::class => $works['TNSQ'] ?? '', 'group' => $group, 'employee_department_id' => $department_root->id]);
                }

                // hạch toán quỹ quản lý rủi ro phòng
                foreach ($support_accounting->departments as $department) {
                    $risk_fund_amount = $percent_export_not_cost * $department->risk_fund_amount;
                    $group = $group + 1;
                    AccountDetail::createDataSaveDept($accounts, 6411, $risk_fund_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 35241, $risk_fund_amount, AccountDetail::TYPE_HAS, [6411], [$department->objectable_type => $department->objectable_id,  Work::class => $works['RRP'] ?? '', 'group' => $group]);
                }
            } else {
                return [false, ' Không tìm thấy hạch toán của hợp đồng '.$contract->code."\n"];
            }
            return [true, $accounts];
        }

    }

    public static function getForShow($id) {
        $object = WrAccountingService::query()
        ->with([
            'wr_service_contract.employee_create' => withInfo(true),
            'customer',
            'costs',
            'services',
            'accounting' => function ($q) {
                $q->with([
                    'account',
                    'refs',
                    'customer',
                    'employee.info',
                    'product',
                    'obj_department',
                    'obj_part',
                    'work',
                    'supplier',
                ]);
            },
            'employee_create' => withInfo(true),
        ])->findOrFail($id);

        $object->wr_service_contract_code = $object->wr_service_contract->code;
        $object->wr_approve_result_code = $object->wr_approve_result ? $object->wr_approve_result->code : '';

        return $object;
    }


}
