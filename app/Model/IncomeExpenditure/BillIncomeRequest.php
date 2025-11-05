<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Currency;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @property int $id
 * @property string $code
 * @property int $type
 * @property string $reason
 * @property int $created_by
 * @property int $type_money_id
 * @property int $approved_id
 * @property int $type_object
 * @property int $updated_by
 * @property int $status
 * @property float $exchange_rate
 * @property string $note
 *
 */
class BillIncomeRequest extends BaseModel
{
    protected $fillable = [
        'code',
        'type',
        'reason',
        'payer',
        'created_by',
        'type_money_id',
        'updated_by',
        'status',
        'type_object',
        'exchange_rate',
        'approved_id',
        'department_id',
        'company_id',
        'part_id',
        'note'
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
            'name' => 'Chờ KT duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_CREATED,
            'name' => 'Đã tạo phiếu thu',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_APPROVED,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_CANCEL,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_REJECT,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public static function type_for_select() {
        $result = [];
        foreach(self::TYPE as $key => $name) {
            if ($key == 3) continue;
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
        return $this->hasMany(BillIncomeRequestDetail::class, 'parent_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'type_money_id');
    }

    public function objectable()
    {
        return $this->morphTo();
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
        $query = BillIncomeRequest::query()->with(['details.supplier','details.customer', 'employee_create.info.department']);
        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả phiếu đề nghị thu của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu đề nghị thu của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu đề nghị thu của phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu đề nghị thu của bộ phận')) {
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
            $query->where('company_id', $user->info->company_id);
        }

        if ($request->_type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if ($request->_type == 'approved') {
            $query->where('approved_id', auth()->user()->id);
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

        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->contract_code) {
            $ids = BillIncomeRequestDetail::query()->whereHasMorph('objectable', '*', function ($q) use ($request) {
                $q->where('code', 'like', "%$request->contract_code%");
            })->pluck('parent_id')->toArray();
            $query->whereIn('id', $ids);
        }

        if ($request->customer_id) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('customer_id', $request->customer_id);
            });
        }

        if ($request->supplier_id) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('supplier_id', $request->supplier_id);
            });
        }

        if ($request->income_money_request_from) {
            $price_from = str_replace(',', '', $request->income_money_request_from);
            $parentIds = BillIncomeRequestDetail::query()
                ->select('parent_id')
                ->groupBy('parent_id')->havingRaw("SUM(income_money_request_exchange) >= $price_from")
                ->pluck('parent_id')->toArray();

            $query->whereIn('id', $parentIds);
        }

        if ($request->income_money_request_to) {
            $price_to = str_replace(',', '', $request->income_money_request_to);
            $parentIds = BillIncomeRequestDetail::query()
                ->select('parent_id')
                ->groupBy('parent_id')->havingRaw("SUM(income_money_request_exchange) <= $price_to")
                ->pluck('parent_id')->toArray();

            $query->whereIn('id', $parentIds);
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

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->customer_name) {
            $query->whereHas('customer', function ($sql) use ($request) {
                $sql->whereRaw("CONCAT(code, ' - ' ,fullname) like ?", ["%$request->customer_name%"]);
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }
        return $query;
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForEdit($id)
    {
        /** @var BillIncomeRequest $data */
        $data = BillIncomeRequest::query()->where('id', $id)->with([
            'details',
            'details.objectable',
            'details.product_export_requests',
            'details.customer',
            'details.supplier',
            'details.employee.info',
            'employee_create.info'
        ])->first();

        $data->created_by_name = $data->employee_create->fullname;
        $data->department_name = $data->employee_create->info->department->name;
        $newDetails = [];
        $details = $data->details;
        foreach ($details as $detail) {
            if ($data->type != 3) {
                list($status, $message, $result) = AccountDetail::getDebtAfterIncomeMoney($detail->objectable_id, $detail->objectable_type, $detail->customer_id ?? null, $detail->supplier_id ?? null);
            }
            $item = [
                'dept_after_income_money' => $result ?? 0,
                'parent_id' => $detail->parent_id,
                'customer_id' => $detail->customer_id,
                'customer_name' => $detail->customer ? $detail->customer->fullname : null,
                'customer_code' => $detail->customer ? $detail->customer->code : null,
                'supplier_id' => $detail->supplier_id,
                'supplier_code' => $detail->supplier ? $detail->supplier->code : null,
                'supplier_name' => $detail->supplier ? $detail->supplier->fullname : null,
                'employee_id' => $detail->employee_id,
                'employee_code' => $detail->employee->info->code ?? null,
                'employee_name' => $detail->employee->info->fullname ?? null,
                'income_money_request' => $detail->income_money_request,
                'income_money_request_exchange' => $detail->income_money_request_exchange,
                'income_money_real' => $detail->income_money_real,
                'income_money_real_exchange' => $detail->income_money_real_exchange,
                'object_code' => $detail->objectable->code ?? null,
                'object_type' => $detail->objectable_type ?? null,
                'object_id' => $detail->objectable->id ?? null,
                // 'contract_type' => $data->type == 1 ? $detail->objectable->type : null,
                'note' => $detail->note,
                'is_income_begin' => (bool)$detail->is_income_begin
            ];
            $product_export_requests = [];
            foreach ($detail->product_export_requests as $itemProExReq) {
                $item_product_export_request = array_merge(
                    $itemProExReq->toArray(),
                    [
                        'product_export_request_code' => $itemProExReq->objectable->code,
                        'objectable_code' => $itemProExReq->objectable->code,
                        'total_income_money' => $itemProExReq->objectable->get_total_income_money()
                    ]
                );
                array_push($product_export_requests, $item_product_export_request);
            }
            $item = array_merge($item, [
                'product_export_requests' => $product_export_requests
            ]);
            array_push($newDetails, $item);
        }
        $data = $data->toArray();
        $data['details'] = $newDetails;

        return $data;
    }

    public function syncDetails($details)
    {
        $bill_income_request_details = BillIncomeRequestDetail::query()->where('parent_id', $this->id)->get();
        foreach ($bill_income_request_details as $bill_income_req_detail) {
            BillIncomeRequestDetailProductExportRequest::query()->where('bill_income_request_detail_id', $bill_income_req_detail->id)->delete();
            $bill_income_req_detail->delete();
        }
        foreach ($details as $detail) {
            $bill_income_request_detail = BillIncomeRequestDetail::create([
                'parent_id' => $this->id,
                'customer_id' => $detail['customer_id'] ?? null,
                'supplier_id' => $detail['supplier_id'] ?? null,
                'employee_id' => $detail['employee_id'] ?? null,
                'objectable_id' => $detail['object_id'] ?? null,
                'objectable_type' => $detail['object_type'] ?? null,
                'income_money_request' => $detail['income_money_request'],
                'income_money_request_exchange' => $detail['income_money_request_exchange'],
                'note' => $detail['note'],
                'is_income_begin' => $detail['is_income_begin'] ?? 0
            ]);
            if (isset($detail['product_export_requests']) && !$detail['is_income_begin']) {
                foreach ($detail['product_export_requests'] as $product_export_request) {
                    BillIncomeRequestDetailProductExportRequest::create([
                        'bill_income_request_detail_id' => $bill_income_request_detail->id,
                        'product_export_request_id' => $product_export_request['objectable_id'],
                        'objectable_id' => $product_export_request['objectable_id'],
                        'objectable_type' => $product_export_request['objectable_type'],
                        'objectable_code' => $product_export_request['objectable_code'],
                        'allocated_value' => $product_export_request['allocated_value'],
                        'allocated_value_exchange' => $product_export_request['allocated_value_exchange'],
                        'sum_amount_allocated_after_vat' => $product_export_request['sum_amount_allocated_after_vat']
                    ]);
                }
            }

        }
    }

    public function canEdit()
    {
        if ($this->status == self::STATUS_CREATING || $this->status == self::STATUS_REJECT) {
            return true;
        }
        return false;
    }

    public function canDelete()
    {
        if ($this->status == self::STATUS_CREATING || $this->status == self::STATUS_REJECT) {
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
        $prefix_code = $company_code . '.' . 'DNTT' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillIncomeRequest::class);
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['NGUOI_DE_NGHI'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['LY_DO_THU'] = $this->reason;
        $result['DIEN_GIAI'] = $this->note;
        $result['SO_PHIEU'] = $this->code;

        $result['NGAY'] = Carbon::parse($this->created_at)->format('d');
        $result['THANG'] = Carbon::parse($this->created_at)->format('m');
        $result['NAM'] = Carbon::parse($this->created_at)->format('Y');

        if ($this->type_money_id == 1) {
            $result['CHI_TIET'] = $this->bill_income_table;

        } else {
            $result['CHI_TIET'] = $this->bill_income_with_exchange_rate_table;
            $result['TY_GIA'] = $this->currency ? number_format($this->currency->exchange_rate) : 0;
        }
        return $result;
    }

    public function getBillIncomeTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $totalAfterIncomeMoney = 0;
        $totalIncomeMoneyRequest = 0;
        $totalIncomeMoneyReal = 0;

        $title = [1 => 'Khách hàng', 2 => 'Nhà cung cấp'];
        $type = [1 => 'Số đơn hàng/Hợp đồng', 2 => 'Hợp đồng mua'];


        foreach ($items as $index => $item) {
            if ($item->objectable->type == 3) {
                $tableProductExportRequests =  $item->objectable->code. '<br>'. $this->getTableProductExportRequests($item);
            } else {
                $tableProductExportRequests = $item->objectable->code;
            }

            list($status, $message, $dept_after_income_money) = Contract::getDataForBillIncomeRequest(get_class($item->objectable), $item->objectable->id, $item->is_income_begin);
            $customer = '';
            if ($item->customer) {
                $customer = $item->customer->fullname;
            } else if ($item->supplier) {
                $customer = $item->supplier->fullname;
            }

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $customer . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $tableProductExportRequests . '</td>';
            $data = $data . '<td style="vertical-align: top">' . number_format($dept_after_income_money) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . number_format($item->income_money_request_exchange) . '</td>';
            $data = $data . '<td style="vertical-align: top"></td></td>';
            $data = $data . '</tr>';

            $totalAfterIncomeMoney += $dept_after_income_money;
            $totalIncomeMoneyRequest += $item->income_money_request_exchange;
            $totalIncomeMoneyReal += $item->income_money_real_exchange;
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>' . $title[$this->type] . '</b></td>
                    <td style="text-align: center"><b>' . $type[$this->type] . '</b></td>
                    <td style="text-align: center"><b>Số tiền còn nợ</b></td>
                    <td style="text-align: center"><b>Số tiền đề nghị thu</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '
            <tr>
            <td></td>
            <td colspan="2" style="text-align: center"><b>Tổng cộng</b></td>
            <td>' . number_format($totalAfterIncomeMoney) . '</td>
            <td>' . number_format($totalIncomeMoneyRequest) . '</td>
            <td></td>
            </tr>
            </tbody>
        </table><br>
        <div style="font-style: italic"><b>Bằng chữ: </b>' .ucfirst(convertNumberToWords($totalIncomeMoneyRequest, false)) .' đồng.</div>';

        return $result;
    }

    public function getBillIncomeWithExchangeRateTableAttribute()
    {
        $data = '';
        $items = $this->details;

        $currencyName = $this->currency ? $this->currency->name : 'UNKNOWN';
        $title = [1 => 'Khách hàng', 2 => 'Nhà cung cấp'];
        $type = [1 => 'Số đơn hàng/Hợp đồng', 2 => 'Hợp đồng mua'];

        $totalAfterIncomeMoney = 0;
        $totalIncomeMoney = 0;
        $totalIncomeMoneyRequest = 0;
        $totalIncomeMoneyReal = 0;
        foreach ($items as $index => $item) {
            if ($item->objectable->type == 3) {
                $tableProductExportRequests =  $item->objectable->code. '<br>'. $this->getTableProductExportRequests($item);
            } else {
                $tableProductExportRequests = $item->objectable->code;
            }

            list($status, $message, $dept_after_income_money) = Contract::getDataForBillIncomeRequest(get_class($item->objectable), $item->objectable->id, $item->is_income_begin);

            $customer = '';
            if ($item->customer) {
                $customer = $item->customer->fullname;
            } else if ($item->supplier) {
                $customer = $item->supplier->fullname;
            }

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $customer . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $tableProductExportRequests . '</td>';
            $data = $data . '<td style="vertical-align: top">' . number_format($dept_after_income_money) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . number_format($item->income_money_request) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . number_format($item->income_money_request_exchange) . '</td>';
            $data = $data . '<td style="vertical-align: top"></td></td>';
            $data = $data . '</tr>';

            $totalAfterIncomeMoney += $dept_after_income_money;
            $totalIncomeMoney += $item->income_money_request;
            $totalIncomeMoneyRequest += $item->income_money_request_exchange;
            $totalIncomeMoneyReal += $item->income_money_real_exchange;
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>' . $title[$this->type] . '</b></td>
                    <td style="text-align: center" rowspan="2"><b>' . $type[$this->type] . '</b></td>
                    <td style="text-align: center" rowspan="2"><b>Số tiền còn nợ</b></td>
                    <td style="text-align: center" colspan="2"><b>Số tiền đề nghị thu</b></td>
                    <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
                </tr>

                <tr>
                   <td style="text-align: center">' . $currencyName . '</td>
                  <td style="text-align: center">VND</td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '
            <tr>
            <td></td>
            <td colspan="2" style="text-align: center"><b>Tổng cộng</b></td>
            <td>' . number_format($totalAfterIncomeMoney) . '</td>
            <td>' . number_format($totalIncomeMoney) . '</td>
            <td>' . number_format($totalIncomeMoneyRequest) . '</td>
            <td></td>
            </tr>
            </tbody>
        </table><br>
        <div style="font-style: italic"><b>Bằng chữ: </b>' .ucfirst(convertNumberToWords($totalIncomeMoneyRequest, false)) .' đồng.</div>';

        return $result;
    }

    public function getTableProductExportRequests($billIncomeDetail)
    {
        $result = '';
        $productData = '';

        foreach ($billIncomeDetail->product_export_requests as $product) {
            if ($this->type_money_id != 1) {
                $allocatedValue = number_format($product->allocated_value_exchange) . ' VND';
            } else {
                $allocatedValue = number_format($product->allocated_value);
            }

            $productData .= '<tr>
                <td>' . ($product->productExportRequest->code ?? ''). '</td>
                <td>' . number_format($product->sum_amount_allocated_after_vat) . '</td>
                <td>' . number_format($product->total_income_money) . '</td>
                <td>' . ($allocatedValue) . '</td>
            </tr>';
        }
        $result .= '<table class="table table-bordered">
                                                <thead>
                                                <tr>
                                                    <th>Số phiếu</th>
                                                    <th>Giá trị</th>
                                                    <th>Đã thu</th>
                                                    <th>Số tiền thu</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                '.$productData.'
                                                </tbody>
                                            </table>';

        return $result;
    }

}
