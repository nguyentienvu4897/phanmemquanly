<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\Cost;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BuyServiceAccountingRequest extends BaseModel
{
    protected $guarded = [];

    protected $fillable = [
        'code',
        'type',
        'supplier_id',
        'supplier_name',
        'buy_service_contract_id',
        'buy_service_contract_code',
        'has_vat',
        'note',
        'summary',
        'status',
        'created_by',
        'updated_by',
        'approver_id',
        'approved_time',
        'vat_percent',
        'attachments',
        'company_id',
        'department_id',
        'comment'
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
    const DANG_HACH_TOAN = 3;
    const DA_HACH_TOAN = 4;
    const KHONG_DUYET = 5;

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
            'id' => self::DANG_HACH_TOAN,
            'name' => 'Đang hạch toán',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
        [
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public CONST TYPES = [
        [
            'id' => 1,
            'name' => 'Công nợ bảo hiểm',
        ],
        [
            'id' => 2,
            'name' => 'Dịch vụ thuê ngoài',
        ],
    ];

    protected $casts = ['summary' => 'json'];


    public static function searchByFilter($request)
    {
        $result = self::query()->with(['employee_update' => withInfo(true), 'company', 'department', 'approver'])->select('*');
        $logged_user = auth()->user();
        if ($request->type == 'all') {
            if ($logged_user->can('Xem yêu cầu hạch toán dịch vụ cần mua của tổng công ty')) {
            } else if ($logged_user->can('Xem yêu cầu hạch toán dịch vụ cần mua của công ty')) {
                $result->where('company_id', $logged_user->info->company_id);
            } else if ($logged_user->can('Xem yêu cầu hạch toán dịch vụ cần mua của phòng ban')) {
                $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                $result->whereIn('department_id', $departments);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'for-approve' && auth()->user()->can('Hạch toán mua dịch vụ')) {
            $result->where('status', self::CHO_DUYET);
        } else {
            $result->where('created_by', Auth::user()->id);
        }

        if ($request->type == 'index') {
            $result->where('created_by', Auth::user()->id);
        }

        if ($request->startDate) {
            $result->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $result->where('created_at', '<', $request->endDate);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->buy_service_contract_code)) {
            $result = $result->where('buy_service_contract_code', 'like', '%' . $request->buy_service_contract_code . '%');
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->approver_id)) {
            $result = $result->where('approver_id', $request->approver_id);
        }

        if (!empty($request->cost_name)) {
            $ids = BuyServiceAccountingRequestDetail::query()->where('cost_name', 'like', "%$request->cost_name%")->pluck('parent_id');
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->_type)) {
            $result = $result->where('type', $request->_type);
        }

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_name', 'like', '%' . $request->supplier . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }



        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'desc');
        }
        return $result;
    }

    public function details()
    {
        return $this->hasMany(BuyServiceAccountingRequestDetail::class, 'parent_id');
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

    /**
     * @return BelongsTo
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    public function generateCode()
    {
        $this->code = \Auth::user()->info->company->code . ".YCHTMDV." . date("Y") .generateCode(6, $this->id);
        $this->save();
    }



    public function canEdit()
    {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && $this->created_by == auth()->user()->id;
    }

    public function canDelete()
    {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) &&  $this->created_by == auth()->user()->id;
    }



    public function canAccounting()
    {
        return $this->status == self::CHO_DUYET && auth()->user()->can('Hạch toán mua dịch vụ');
    }


    public static function getForSelect()
    {
        return self::query()->get();
    }

    public function syncDetails ($details)
    {
        BuyServiceAccountingRequestDetail::query()->where('parent_id', $this->id)->delete();
        BuyServiceAccountingRequestDetailRequest::query()->where('buy_service_accounting_request_id', $this->id)->delete();
        foreach ($details as $detail) {
            $object = new BuyServiceAccountingRequestDetail();
            $object->fill($detail);
            $object->parent_id = $this->id;
            $object->cost_name = Cost::find($detail['cost_id'])->name;
            $object->save();

            // lưu request
            foreach ($detail['requests'] as $requestVal) {
                $request = new BuyServiceAccountingRequestDetailRequest();
                $request->fill($requestVal);
                $request->parent_id = $object->id;
                $request->buy_service_accounting_request_id = $this->id;
                $request->save();
            }
        }

    }

    public static function getDataForShow ($id)
    {
        $data = BuyServiceAccountingRequest::query()->where('id', $id)
        ->with([
            'details.requests' => function ($q) {
                $q->with([
                    'buy_service_request.employee_create' => withInfo(true)
                ]);
            },
            'supplier'
        ])
        ->first();
        foreach ($data->details as $detail) {
            foreach ($detail->requests as $request) {
                $request->buy_service_request_code = $request->buy_service_request->code;
                $request->buy_service_request_id = $request->buy_service_request->id;
                // tính số lượng đang hạch toán
                $accounting_qty = BuyServiceAccountingRequestDetailRequest::query()->from('buy_service_accounting_request_detail_requests as bscrdr')
                ->leftJoin('buy_service_accounting_requests as bsar', 'bsar.id', '=', 'bscrdr.buy_service_accounting_request_id')
                ->whereIn('bsar.status', [BuyServiceAccountingRequest::DANG_TAO, BuyServiceAccountingRequest::CHO_DUYET, BuyServiceAccountingRequest::DANG_HACH_TOAN])
                ->where('bscrdr.buy_service_contract_detail_request_id', $request->buy_service_contract_detail_request_id)
                ->where('bsar.id', '!=', $id)
                ->sum('bscrdr.qty');
                $contract_detail_request = $request->buy_service_contract_detail_request;
                $request->available_qty = $contract_detail_request->qty - $contract_detail_request->accounted_qty - $accounting_qty;

            }
        }
        return $data;
    }

    public static function getDataForAccounting ($id)
    {
        $data = BuyServiceAccountingRequest::query()->where('id', $id)
        ->with([
            'details.requests' => function ($q) {
                $q->with([
                    'buy_service_request.employee_create' => withInfo(true)
                ]);
            },
        ])
        ->first();
        foreach ($data->details as $detail) {
            foreach ($detail->requests as $request) {
                $request->buy_service_request_code = $request->buy_service_request->code;
                $request->buy_service_request_id = $request->buy_service_request->id;
                $request->buy_service_accounting_request_detail_request_id = $request->id;
                $request->request_qty = $request->qty;
            }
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
                $type = array_find_el(self::TYPES, function($el) use ($item) {
                    return $el['id'] == $item->type;
                });
            }

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $type['name']) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->type == 1 ? $item->insurance_principle_contract_code : $item->buy_service_contract_code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->supplier_name ? str_replace('&', ' &amp; ', $item->supplier->code).' - '. str_replace('&', ' &amp; ', $item->supplier_name) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->type == 1 ? number_format($item->total_after_tax) : number_format($item->summary['amount_after_vat'])) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approver_id ? Carbon::parse($item->approved_time)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approver_id ? $item->approver->fullname : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Loại yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Nhà cung cấp</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Tổng thanh toán</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Ngày duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người duyệt</b></td>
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
        $result['LOAI_YEU_CAU'] = array_find_el(self::TYPES, function($el) {
            return $el['id'] == $this->type;
        })['name'];
        $result['HOA_DON_VAT'] = $this->has_vat == 1 ? 'Kèm hóa đơn' : 'Không kèm hóa đơn';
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
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->deductible_level).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->total_insurance_number).'</td>';
            $data = $data.'</tr>';

            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;" colspan="4">Tổng trước thuế</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->total_before_tax).'</td>';
            $data = $data.'</tr>';
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;" colspan="4">VAT('.$this->insurance_vat_percent.'%)</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->insurance_vat_money).'</td>';
            $data = $data.'</tr>';
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;" colspan="4">Tổng sau thuế</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'.formatCurrency($this->total_after_tax).'</td>';
            $data = $data.'</tr>';

            $result .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 340px"><b>Dịch vụ đi kèm</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Phí bảo hiểm</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Mức khấu trừ</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Tổng thanh toán</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '</tbody>
            </table>';
        } else {
            foreach ($this->details as $index => $detail) {
                $rowspan = count($detail['requests']) > 0 ? count($detail['requests']) : 1;
                $request_shift = $detail->requests->shift();
                // dd($request_shift);
                $data = $data.'<tr>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" rowspan="'.$rowspan.'">'.str_replace('&', ' &amp; ', $detail['cost_name']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" rowspan="'.$rowspan.'">Gói</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;" rowspan="'.$rowspan.'">'.formatCurrency($detail['qty']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;" rowspan="'.$rowspan.'">'.formatCurrency($detail['price']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;" rowspan="'.$rowspan.'">'.formatCurrency($detail['amount']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.
                    ($request_shift ? str_replace('&', ' &amp; ', $request_shift->buy_service_request->code) : ''). '<br>' .
                    ($request_shift ? str_replace('&', ' &amp; ', $request_shift->buy_service_request->employee_create->fullname).' - '.str_replace('&', ' &amp; ', $request_shift->buy_service_request->employee_create->info->department->name) : '')
                .'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.($request_shift ? formatCurrency($request_shift['qty']) : '').'</td>';
                $data = $data.'</tr>';

                foreach ($detail['requests'] as $request) {
                    $data = $data.'<tr>';
                    $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.
                        str_replace('&', ' &amp; ', $request->buy_service_request->code).'<br>'.
                        str_replace('&', ' &amp; ', $request->buy_service_request->employee_create->fullname).' - '.str_replace('&', ' &amp; ', $request->buy_service_request->employee_create->info->department->name)
                    .'</td>';
                    $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.formatCurrency($request['qty']).'</td>';
                    $data = $data.'</tr>';
                }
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
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 340px" rowspan="2"><b>Tên dịch vụ</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>ĐVT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>Số lượng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Đơn giá</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Thành tiền</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px" colspan="2"><b>Chi tiết</b></td>
                    </tr>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 170px"><b>Yêu cầu</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>SL hạch toán</b></td>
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
