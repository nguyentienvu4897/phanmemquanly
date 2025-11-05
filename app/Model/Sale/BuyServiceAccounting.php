<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Cost;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Insurance\InsurancePrincipleAdditional;
use App\Model\Insurance\InsurancePrincipleForm;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BuyServiceAccounting extends BaseModel
{
    protected $fillable = [
        'code',
        'type',
        'supplier_id',
        'supplier_name',
        'buy_service_accounting_request_id',
        'buy_service_accounting_request_code',
        'buy_service_contract_id',
        'buy_service_contract_code',
        'account_has',
        'account_debt',
        'has_vat',
        'note',
        'summary',
        'status',
        'created_by',
        'updated_by',
        'vat_percent',
        'date_accounting',
        'approver_id',
        'attachments',
        'company_id',
        'department_id'
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->save();
        });
    }

    const DANG_TAO = 1;
    const DA_DUYET = 2;

    public CONST STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
    ];


    protected $casts = ['summary' => 'json'];


    public static function searchByFilter($request)
    {
        $result = self::query()->with(['employee_update' => withInfo(true), 'company', 'department'])->select('*');
        $logged_user = auth()->user();
        if ($request->type == 'all') {
            if ($logged_user->can('Xem hạch toán mua dịch vụ - theo tổng công ty')) {
            } else if ($logged_user->can('Xem hạch toán mua dịch vụ - theo công ty')) {
                $result->where('company_id', $logged_user->info->company_id);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        }
        if ($request->type == 'index') {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if ($request->_type) {
            $result = $result->where('type', $request->_type);
        }

        if ($request->code) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->buy_service_accounting_request_code) {
            $result = $result->where('buy_service_accounting_request_code', 'like', '%' . $request->buy_service_accounting_request_code . '%');
        }

        if ($request->cost_name) {
            $ids = BuyServiceAccountingDetail::query()->where('cost_name', 'like', "%$request->cost_name%")->pluck('parent_id');
            $result = $result->whereIn('id', $ids);
        }

        if ($request->startDate) {
            $result->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $result->where('created_at', '<', $request->endDate);
        }

        if ($request->buy_service_contract_code) {
            $result->where('buy_service_contract_code', $request->buy_service_contract_code);
        }

        if ($request->supplier) {
            $result->where('supplier_name', 'like', "%$request->supplier%");
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if ($request->status) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'desc');
        }

        return $result;
    }

    public function details()
    {
        return $this->hasMany(BuyServiceAccountingDetail::class, 'parent_id');
    }

    public function company ()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function department ()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function approver ()
    {
        return $this->belongsTo(Employee::class, 'approver_id');
    }

    public function supplier ()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function buy_service_accounting_request ()
    {
        return $this->belongsTo(BuyServiceAccountingRequest::class, 'buy_service_accounting_request_id');
    }

    public function accounting() {
        return $this->morphMany(AccountDetail::class, 'invoiceable')->where('money_value_exchange', '<>', 0)->orderBy('group')->orderBy('type')->orderBy('id');
    }

    public function requests()
    {
        return $this->hasMany(BuyServiceAccountingDetailRequest::class, 'buy_service_accounting_id', 'id');
    }

    public function generateCode()
    {
        $this->code = \Auth::user()->info->company->code . ".HTMDV." . date("Y") .generateCode(6, $this->id);
        $this->save();
    }

    public function cost_debt ()
    {
        return $this->belongsTo(CostDebt::class, 'cost_debt_id');
    }

    public function work ()
    {
        return $this->belongsTo(Work::class, 'work_id');
    }

    public function canEdit()
    {
        return $this->status == self::DANG_TAO && $this->created_by == auth()->user()->id;
    }

    public function canDelete()
    {
        return $this->status == self::DANG_TAO && $this->created_by == auth()->user()->id;;
    }



    public static function getForSelect()
    {
        return self::query()->get();
    }

    public function syncDetails ($details)
    {
        BuyServiceAccountingDetail::query()->where('parent_id', $this->id)->delete();
        BuyServiceAccountingDetailRequest::query()->where('buy_service_accounting_id', $this->id)->delete();
        foreach ($details as $detail) {
            $object = new BuyServiceAccountingDetail();
            $object->fill($detail);
            $object->parent_id = $this->id;
            $object->cost_name = Cost::find($detail['cost_id'])->name;
            $object->save();
            // lưu request
            foreach ($detail['requests'] ?? [] as $requestVal) {
                $request = new BuyServiceAccountingDetailRequest();
                $request->fill($requestVal);
                $request->parent_id = $object->id;
                $request->buy_service_accounting_id = $this->id;
                $request->save();
            }

        }

    }

    public static function getDataForShow ($id)
    {
        $data = BuyServiceAccounting::query()->where('id', $id)
        ->with([
                'details.requests' => function ($q) {
                    $q->with([
                        'buy_service_request.employee_create' => withInfo(true)
                    ]);
                },
                'employee_create' => withInfo(true),
                'supplier',
                'cost_debt',
                'work',
                'accounting' => function ($q) {
                    $q->with([
                        'account',
                        'refs',
                        'customer',
                        'product',
                        'employee.info',
                        'obj_department',
                        'obj_part',
                        'work',
                        'supplier',
                    ]);
                }
            ])
        ->first();
        foreach ($data->details as $detail) {
            foreach ($detail->requests as $request) {
                $request->buy_service_request_code = $request->buy_service_request->code;
                $request->buy_service_request_id = $request->buy_service_request->id;
                $request->request_qty = $request->buy_service_accounting_request_detail_request->qty;
            }
        }

        return $data;
    }

    public function handleAccounting ()
    {
        $accounts = [];
        $account_debt = Account::query()->find($this->account_debt);
        $account_has = Account::query()->find($this->account_has);
        foreach ($this->details as $detail) {
            AccountDetail::createDataSaveDept($accounts, $account_debt->identify_number, $detail->amount, AccountDetail::TYPE_DEPT, [$account_has->identify_number], ['service_name' => $detail->cost_name]);
        }
        AccountDetail::createDataSaveDept($accounts, 1311 ,$this->summary['vat_cost'], AccountDetail::TYPE_DEPT, [$account_has->identify_number]);
        AccountDetail::createDataSaveDept($accounts, $account_has->identify_number , $this->summary['amount_after_vat'], AccountDetail::TYPE_HAS, [$account_debt->identify_number, 1311], [Supplier::class => $this->supplier_id]);
        AccountDetail::saveAccountDetail($accounts, $this->id, BuyServiceAccounting::class, $this->buy_service_contract_id, BuyServiceContract::class);
    }

    public function handleInsuranceAccounting ()
    {
        // Update đơn bảo hành
        if ($this->insurance_principle_form_id) {
            $insurance_principle_form_id_obj = InsurancePrincipleForm::find($this->insurance_principle_form_id);
            if ($insurance_principle_form_id_obj) {
                $insurance_principle_form_id_obj->status = InsurancePrincipleForm::DA_HACH_TOAN;
                $insurance_principle_form_id_obj->type = InsurancePrincipleForm::DA_HACH_TOAN;
                $insurance_principle_form_id_obj->save();
            }
            // Update phục lục bổ sung
            if ($this->insurance_principle_additional_id) {
                $insurance_principle_additional_id_obj = InsurancePrincipleAdditional::find($this->insurance_principle_additional_id);
                if ($insurance_principle_additional_id_obj) {
                    $insurance_principle_additional_id_obj->status = InsurancePrincipleAdditional::DA_HACH_TOAN;
                    $insurance_principle_additional_id_obj->type = InsurancePrincipleAdditional::DA_HACH_TOAN;
                    $insurance_principle_additional_id_obj->save();
                }
            }
        }
        // Hạch toán  vào tài khoản nợ 1541
        $account_detail = AccountDetail::firstOrNew([
            'contractable_id' => $this->contractable_id,
            'contractable_type' => $this->contractable_type,
            'account_id' => $this->account_debt,
            'invoiceable_type' => BuyServiceAccounting::class,
            'invoiceable_id' => $this->id
        ]);
        $account_detail->type = AccountDetail::TYPE_DEPT;
        $account_detail->money_value = $this->total_after_tax;
        $account_detail->money_value_exchange = $this->total_after_tax;
        $account_detail->currency_id = 1;
        $account_detail->exchange_rate = 1;
        $account_detail->work_id = $this->work_id ?? null;
        $account_detail->cost_debt_id = $this->cost_debt_id ?? null;
        $account_detail->save();
        // Hạch toán  vào tài khoản có 3311
        //$account = Account::where('identify_number', $insurancePrincipleAccounting->account_has)->first();
        $account_detail = AccountDetail::firstOrNew([
            'contractable_id' => $this->contractable_id,
            'contractable_type' => $this->contractable_type,
            'account_id' => $this->account_has,
            'invoiceable_type' => BuyServiceAccounting::class,
            'invoiceable_id' => $this->id
        ]);
        $account_detail->type = AccountDetail::TYPE_HAS;
        $account_detail->money_value = $this->total_after_tax;
        $account_detail->money_value_exchange = $this->total_after_tax;
        $account_detail->currency_id = 1;
        $account_detail->exchange_rate = 1;
        $account_detail->work_id = $this->work_id ?? null;
        $account_detail->cost_debt_id = $this->cost_debt_id ?? null;
        $account_detail->save();
    }

    public function updateContract ()
    {
        $requests = $this->requests;
        foreach ($requests as $request) {
            $buy_service_contract_detail_request = $request->buy_service_accounting_request_detail_request->buy_service_contract_detail_request;
            $buy_service_contract_detail_request->accounted_qty += $request->qty;
            $buy_service_contract_detail_request->save();
        }
    }

    public function getDataForContract ($id)
    {
        $data = BuyServiceRequest::query()->where('id', $id)->with([
            'details'
        ])->first();
        $data->buy_service_request_id = $data->id;
        $data->buy_service_request_code = $data->code;
        foreach ($data->details as $detail) {
            $detail->qty_request = $detail->qty;
            $detail->qty = $detail->qty - $detail->contracted_qty;
            $detail->price = $detail->price_approve;
            $detail->amount = $detail->qty * $detail->price;
        }
        return $data;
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
            if (isset($item->type)) {
                $type = array_find_el(BuyServiceAccountingRequest::TYPES, function($el) use ($item) {
                    return $el['id'] == $item->type;
                });
            }

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $type['name']) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->buy_service_accounting_request_code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->type == 1 ? $item->insurance_principle_contract_code : $item->buy_service_contract_code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->supplier_name ? str_replace('&', ' &amp; ', $item->supplier->code).' - '.str_replace('&', ' &amp; ', $item->supplier_name) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->type == 1 ? number_format($item->total_after_tax) : number_format($item->summary['amount_after_vat'])) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->date_accounting ? Carbon::parse($item->date_accounting)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Loại yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Phiếu yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Nhà cung cấp</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Tổng thanh toán</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Ngày hạch toán</b></td>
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
        $result['SO_PHIEU'] = $this->code;
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['LOAI_YEU_CAU'] = array_find_el(BuyServiceAccountingRequest::TYPES, function($el) {
            return $el['id'] == $this->type;
        })['name'];
        $result['HOA_DON_VAT'] = $this->has_vat == 1 ? 'Kèm hóa đơn' : 'Không kèm hóa đơn';
        $result['PHIEU_YEU_CAU'] = $this->buy_service_accounting_request_code;
        $result['TAI_KHOAN_NO'] = Account::find($this->account_debt)->identify_number.' - '.Account::find($this->account_debt)->name;
        $result['TAI_KHOAN_CO'] = Account::find($this->account_has)->identify_number.' - '.Account::find($this->account_has)->name;
        if ($this->type == 1) {
            $result['ROW_1'] = '<b>Số đơn bảo hiểm: </b>' .$this->insurance_principle_form_code;
            $result['ROW_2'] = '<b>Số hợp đồng mua: </b>' .$this->buy_contract2_code;
            $result['ROW_3'] = '<b>Phụ lục bổ sung: </b>' .$this->insurance_principle_additional_code;
            $result['ROW_4'] = '<b>Ghi chú: </b>' .$this->note;
        } else {
            $result['ROW_1'] = '<b>Nhà cung cấp: </b>' . $this->supplier->code . ' - ' . $this->supplier_name;
            $result['ROW_2'] = '<b>Hợp đồng mua dịch vụ: </b>' . $this->buy_service_contract_code;
            $result['ROW_3'] = '<b>Diễn giải: </b>' . $this->note;
        }
        $result['CHI_TIET'] = $this->product_table;

        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $result = '';
        if ($this->type == 1) {
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">1</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">Bảo hiểm hàng hóa nhập khẩu</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->insurance_fee).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->total_insurance_number).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.str_replace('&', ' &amp; ', $this->cost_debt->name).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.str_replace('&', ' &amp; ', $this->work->code).' - '.str_replace('&', ' &amp; ', $this->work->name).'</td>';
            $data = $data.'</tr>';

            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;" colspan="3">Tổng trước thuế</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->total_before_tax).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"></td>';
            $data = $data.'</tr>';
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;" colspan="3">VAT('.$this->insurance_vat_percent.'%)</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->insurance_vat_money).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"></td>';
            $data = $data.'</tr>';
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;" colspan="3">Tổng sau thuế</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->total_after_tax).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"></td>';
            $data = $data.'</tr>';

            $result .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 340px"><b>Dịch vụ đi kèm</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Phí bảo hiểm</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Tổng thanh toán</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Mã phí</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Mã vụ việc</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '</tbody>
            </table>';
        } else {
            foreach ($this->details as $index => $detail) {
                $data = $data.'<tr>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $detail['cost_name']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">Gói</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($detail['qty']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($detail['price']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($detail['amount']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $detail->cost_debt->name).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $detail->work->code).' - '.str_replace('&', ' &amp; ', $detail->work->name).'</td>';
                $data = $data.'</tr>';
            }
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="4"></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">Thành tiền</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->summary['amount']).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="2"></td>';
            $data = $data.'</tr>';
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="4"></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">VAT('.$this->vat_percent.'%)</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->summary['vat_cost']).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="2"></td>';
            $data = $data.'</tr>';
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="4"></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">Tổng thành tiền</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->summary['amount_after_vat']).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="2"></td>';
            $data = $data.'</tr>';

            $result .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 340px"><b>Tên dịch vụ</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>ĐVT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>Số lượng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Đơn giá</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Thành tiền</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Mã phí</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Mã vụ việc</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '</tbody>
            </table>';
        }

        return $result;
    }
}
