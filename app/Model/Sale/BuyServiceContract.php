<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Cost;
use App\Model\Common\Company;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Product\Group;
use App\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BuyServiceContract extends BaseModel
{
    protected $fillable = [
        'code',
        'date',
        'supplier_id',
        'supplier_name',
        'supplier_address',
        'supplier_mobile',
        'supplier_fax',
        'supplier_tax_code',
        'supplier_type',
        'deputy_id',
        'deputy_name',
        'deputy_role',
        'approver_id',
        'approver_role_id',
        'approver_role',
        'approved_time',
        'comment',
        'note',
        'lang',
        'template',
        'payed_cost',
        'status',
        'company_account_number',
        'company_account_name',
        'company_bank_name',
        'company_bank_branch',
        'company_account_id',
        'company_name',
        'company_phone',
        'company_address',
        'company_tax_code',
        'swift_code',
        'bic_code',
        'iban',
        'bank_address',
        'supplier_bank_id',
        'account_name',
        'account_number',
        'bank_name',
        'bank_province_id',
        'branch_province_name',
        'bank_branch',
        'attachments',
        'summary',
        'signer_id',
        'signer_role_id',
        'created_by',
        'updated_by',
        'company_id',
        'department_id',
        'created_at',
        'updated_at',
        'vat_percent'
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
    const CHO_DUYET = 2;
    const DA_DUYET = 3;
    const KHONG_DUYET = 4;

    public CONST STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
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
    ];

    protected $casts = ['summary' => 'json'];

    public function getLinkAttribute()
    {
        return '<a href="' . route('buyServiceContract.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public static function searchByFilter($request)
    {
        $result = self::query()->with(['employee_update' => withInfo(true), 'company', 'department', 'approver'])->select('*');
        $logged_user = auth()->user();
        if ($request->type == 'all') {
            if ($logged_user->can('Xem hợp đồng mua dịch vụ - theo tổng công ty')) {
            } else if ($logged_user->can('Xem hợp đồng mua dịch vụ - theo công ty')) {
                $result->where('company_id', $logged_user->info->company_id);
            } else if ($logged_user->can('Xem hợp đồng mua dịch vụ - theo phòng ban')) {
                $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                $result->whereIn('department_id', $departments);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($sql) {
                $sql->where('status', '!=', self::DANG_TAO)->orWhere(function ($sql2) {
                    $sql2->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'for-approve') {
            if (auth()->user()->can('Duyệt hợp đồng mua dịch vụ')) {
                $result->where('status', self::CHO_DUYET);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
        } else if ($request->type == 'index') {
            $result->where('created_by', auth()->user()->id);
        } else {
            $result->where('created_by', auth()->user()->id);
        }

        if ($request->startDate) {
            $result->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $result->where('created_at', '<', $request->endDate);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }


        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->request_code) {
            $ids = BuyServiceRequest::query()->where('code', 'like', "%$request->request_code%")->pluck('id')->toArray();
            $contract_ids = BuyServiceContractRequest::query()->whereIn('buy_service_request_id', $ids)->pluck('buy_service_contract_id')->toArray();
            $result = $result->whereIn('id', $contract_ids);
        }

        if ($request->cost_name) {
            $ids = BuyServiceContractDetail::query()->where('cost_name', 'like', "%$request->cost_name%")->pluck('buy_service_contract_id');
            $result = $result->whereIn('id', $ids);
        }

        if ($request->supplier) {
            $result = $result->where('supplier_name', 'like', "%$request->supplier%");
        }

        if (!empty($request->approver_id)) {
            $result = $result->where('approver_id', $request->approver_id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'desc');
        }
        return $result;
    }

    public function details()
    {
        return $this->hasMany(BuyServiceContractDetail::class, 'buy_service_contract_id');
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

    public function buy_service_requests ()
    {
        return $this->hasMany(BuyServiceContractRequest::class, 'buy_service_contract_id');
    }

    public function payments ()
    {
        return $this->hasMany(BuyServiceContractPayment::class, 'buy_service_contract_id');
    }

    public function signer ()
    {
        return $this->belongsTo(Employee::class, 'signer_id');
    }

    public function supplier ()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function company_account ()
    {
        return $this->belongsTo(CompanyAccount::class, 'company_account_id');
    }

    public function requests ()
    {
        return $this->hasMany(BuyServiceContractDetailRequest::class, 'buy_service_contract_id', 'id');
    }

    public function generateCode()
    {
        $this->code = auth()->user()->info->company->code . ".HDMDV-" . $this->id . "-" . $this->code;
        $this->save();
    }


    public function canView()
    {
        return true;
    }


    public function canEdit()
    {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && $this->created_by == auth()->user()->id;
    }

    public function canDelete()
    {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && $this->created_by == auth()->user()->id;;
    }

    public function canApprove()
    {
        return $this->status == self::CHO_DUYET && auth()->user()->can('Duyệt hợp đồng mua dịch vụ') && $this->company_id == auth()->user()->info->company_id;
    }

    public function canAccountingRequest ()
    {
        return $this->status == self::DA_DUYET && $this->created_by == auth()->user()->id;
    }



    public static function getForSelect()
    {
        return self::query()->get();
    }

    public function syncDetails ($details)
    {
        BuyServiceContractDetailRequest::query()->where('buy_service_contract_id', $this->id)->delete();
        BuyServiceContractDetail::query()->where('buy_service_contract_id', $this->id)->delete();
        foreach ($details as $detail) {
            $object = new BuyServiceContractDetail();
            $object->fill($detail);
            $object->buy_service_contract_id = $this->id;
            $object->save();

            // lưu request
            foreach ($detail['requests'] as $requestVal) {
                $request = new BuyServiceContractDetailRequest();
                $request->fill($requestVal);
                $request->parent_id = $object->id;
                $request->buy_service_contract_id = $this->id;
                $request->save();
            }

        }

    }

    public function syncPayments ($payments)
    {
        BuyServiceContractPayment::where('buy_service_contract_id', $this->id)->delete();
        foreach($payments as $index => $p) {
            $payment = new BuyServiceContractPayment();
            $payment->index = $index + 1;
            $payment->buy_service_contract_id = $this->id;
            $payment->percent = $p['percent'];
            $payment->amount = $p['amount'];
            $payment->payment_method = $p['payment_method'];
            $payment->payment_time = setDefault($p, 'payment_time');
            $payment->note = isset($p['note']) ? $p['note'] : null;
            $payment->save();
        }

    }

    public function syncBuyServiceRequests ($buy_service_request_ids)
    {
        BuyServiceContractRequest::where('buy_service_contract_id', $this->id)->delete();
        foreach ($buy_service_request_ids as $buy_service_request_id) {
            $object = new BuyServiceContractRequest();
            $object->buy_service_contract_id = $this->id;
            $object->buy_service_request_id = $buy_service_request_id;
            $object->save();
        }
    }

    public function updateBuyServiceRequests ()
    {
        if ($this->status == self::CHO_DUYET) {
            foreach ($this->requests as $request) {
                $buy_service_request_detail = BuyServiceRequestDetail::query()->find($request->buy_service_request_detail_id);
                $buy_service_request_detail->contracted_qty += $request->qty;
                $buy_service_request_detail->save();
            }
        }

        foreach ($this->buy_service_requests as $item) {
            $qty = 0;
            $contracted_qty = 0;
            $buy_service_request = $item->buy_service_request;
            foreach ($buy_service_request->details as $detail) {
                $qty += $detail->qty;
                $contracted_qty += $detail->contracted_qty;
            }

            if ($contracted_qty) {
                if ($qty != $contracted_qty) {
                    $buy_service_request->status = BuyServiceRequest::DANG_LAP_HOP_DONG;
                } else {
                    $buy_service_request->status = BuyServiceRequest::DA_LAP_HOP_DONG;
                }
                $buy_service_request->save();
            }
        }
    }

    public static function getDataForShow ($id)
    {
        $data = BuyServiceContract::query()->where('id', $id)
        ->with([
            'employee_create' => withInfo(true),
            'details.requests' => function ($q) {
                $q->with([
                    'buy_service_request.employee_create' => withInfo(true)
                ]);
            },
            'supplier' => function ($q) {
                $q->with(['deputies']);
            },
            'payments',
            'buy_service_requests',
            'company_account.currency',
            'signer' => function ($q) {
                $q->with(['info', 'roles']);
        } ])
        ->first();

        foreach ($data->buy_service_requests as $buyServiceRequest) {
            $buyServiceRequest->buy_service_request_code = $buyServiceRequest->buy_service_request->code;
        }
        foreach ($data->details as $detail) {
            foreach ($detail->requests as $request) {
                $request->buy_service_request_code = $request->buy_service_request->code;
                $request->buy_service_request_id = $request->buy_service_request->id;
                $request_detail = BuyServiceRequestDetail::query()->find($request->buy_service_request_detail_id);
                // lấy số lượng đang lập
                $contracting_qty = BuyServiceContractDetailRequest::query()->from('buy_service_contract_detail_requests as bscdr')
                ->leftJoin('buy_service_contracts as bsc', 'bsc.id', '=', 'bscdr.buy_service_contract_id')
                ->where('bsc.status', BuyServiceContract::DANG_TAO)
                ->where('buy_service_request_detail_id', $request->buy_service_request_detail_id)
                ->where('bsc.id', '!=', $id)
                ->sum('bscdr.qty');

                $request->available_qty = $request_detail->qty - $request_detail->contracted_qty - $contracting_qty;
            }
        }
        return $data;
    }

    public static function getDataForAccountingRequest ($id)
    {
        $data = BuyServiceContract::query()->where('id', $id)
        ->with([
            'employee_create' => withInfo(true),
            'details.requests' => function ($q) {
                $q->with([
                    'buy_service_request.employee_create' => withInfo(true)
                ]);
            },
            'supplier' => function ($q) {
                $q->with(['deputies']);
            },
            'payments',
            'buy_service_requests',
            'company_account.currency',
            'signer' => function ($q) {
                $q->with(['info', 'roles']);
        } ])
        ->first();
        foreach ($data->details as $detail) {
            foreach ($detail->requests as $request) {
                $request->buy_service_request_code = $request->buy_service_request->code;
                $request->buy_service_request_id = $request->buy_service_request->id;
                $request->buy_service_contract_detail_request_id = $request->id;
                // tính số lượng đang hạch toán
                $accounting_qty = BuyServiceAccountingRequestDetailRequest::query()->from('buy_service_accounting_request_detail_requests as bscrdr')
                ->leftJoin('buy_service_accounting_requests as bsar', 'bsar.id', '=', 'bscrdr.buy_service_accounting_request_id')
                ->where('bscrdr.buy_service_contract_detail_request_id', $request->id)
                ->whereIn('bsar.status', [BuyServiceAccountingRequest::DANG_TAO, BuyServiceAccountingRequest::CHO_DUYET, BuyServiceAccountingRequest::DANG_HACH_TOAN])
                ->sum('bscrdr.qty');
                $request->available_qty = $request->qty - $request->accounted_qty - $accounting_qty;
            }
        }
        return $data;
    }

    public static function getTableList($data)
    {
        $company = \Auth::user()->info->company;

        $rows = '';

        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->name . '</td>';
            $data = $item->products()->pluck('name')->toArray();
            $string = '';
            foreach($data as $p) {
                $string .= '- ' .$p. ' <br>';
            }
            $rows .= '<td style="border:1px solid black" >' . $string . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->recipe_work_norm . '</td>';
            $rows .= '<td style="border:1px solid black" >' . (number_format($company->work_price * $company->coefficient_price_service * $item->recipe_work_norm)) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . (number_format($company->work_price * $item->recipe_work_norm)) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->employee_update->info->fullname . '</td>';
            $rows .= '<td style="border:1px solid black" >' . Carbon::parse($item->updated_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="border:1px solid black" >' .($item->status ? 'Hoạt động' : 'Khóa') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên công việc / Tình trạng lỗi</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 750px"><b>Áp dụng cho thiết bị</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px"><b>Định mức công</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Công kỹ thuật</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Đơn giá bán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Người sửa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Ngày sửa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function getTableData($object) {
        if ($object->products->count()) {
            $table1 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">I. ÁP DỤNG CHO THIẾT BỊ</b>';
            $rows1 = '';
            foreach ($object->products as $index1 => $product) {
                $rows1 .= '<tr>';
                $rows1 .= '<td style="border: 1px solid black">'.($index1 + 1).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->name).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->manufacture->name).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->model->name).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->code).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->order_code->name ?? '').'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->group_name).'</td>';

                $rows1 .= '</tr>';

            }

            $table1 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên thiết bị</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Hãng sản xuất</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Model</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Mã</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Code đặt hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Nhóm</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows1 .
                '</tbody>
            </table>';
        } else {
            $table1 = '';
        }

        if ($object->costs->count()) {
            $table2 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">II. DỊCH VỤ SỬA CHỮA</b>';
            $rows2 = '';
            foreach ($object->costs as $index2 => $cost) {
                $rows2 .= '<tr>';
                $rows2 .= '<td style="border: 1px solid black">'.($index2 + 1).'</td>';
                $rows2 .= '<td style="border: 1px solid black">'.($cost->name).'</td>';
                $rows2 .= '<td style="border: 1px solid black">'.($cost->price).'</td>';
                $rows2 .= '<td style="border: 1px solid black">'.($cost->price_service).'</td>';
                $rows2 .= '</tr>';
            }
            $table2 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên dịch vụ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Giá vốn</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Giá dịch vụ</b></td>

                    </tr>
                </thead>
                <tbody>'
                . $rows2 .
                '</tbody>
            </table>';
        } else {
            $table2 = '';
        }

        if ($object->productReplacements->count()) {
            $table3 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">III. VẬT TƯ THAY THẾ</b>';
            $rows3 = '';
            foreach ($object->productReplacements as $index3 => $productReplacement) {
                $rows3 .= '<tr>';
                $rows3 .= '<td style="border: 1px solid black">'.($index3 + 1).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->name).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->manufacture->name).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->model->name).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->code).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->order_code->name ?? '').'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->group_name).'</td>';
                $rows3 .= '</tr>';
            }

            $table3 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên vật tư</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Hãng sản xuất</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Model</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Mã</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Code đặt hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Nhóm</b></td>

                    </tr>
                </thead>
                <tbody>'
                . $rows3 .
                '</tbody>
            </table>';
        } else {
            $table3 = '';
        }

        return $table1 . $table2 . $table3;
    }

    public function getDataForBillPaymentRequest($request)
    {
        $status = true;
        $message = '';
        $result = 0;
        $supplier_id = $request->supplier_id;
        $account = Account::query()->where('identify_number', 3311)->first();

        $account_details = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', BuyServiceContract::class)
            ->where('supplier_id', $supplier_id)->where('account_id', $account->id)->get();

        foreach($account_details as $account_detail) {
            if ($account_detail->type == AccountDetail::TYPE_HAS) {
                $result += $account_detail->money_value_exchange;

            }
            if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                $result -= $account_detail->money_value_exchange;
            }
        }

        return [$status, $message, $result];
    }
}
