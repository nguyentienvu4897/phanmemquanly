<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AssemblyRequest extends BaseModel
{
    // trạng thái phiếu
    const DANG_TAO = 3;
    const CHO_GIAO_VIEC = 1;
    const DA_GIAO_VIEC = 2;
    const TU_CHOI = 4;
    const DANG_GIAO_VIEC = 5;

    protected $fillable = [
        'id',
        'code',
        'customer_id',
        'customer_code',
        'customer_name',
        'customer_address',
        'customer_contact_id',
        'customer_contact_name',
        'customer_contact_phones',
        'firm_contract_id',
        'firm_contract_code',
        'exportable_id',
        'exportable_code',
        'exportable_type',
        'date_expected',
        'delivery_place',
        'delivery_place_id',
        'note',
        'department_reception_id',
        'status'
    ];
    // trạng thái phiếu duyệt kết quả
    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_GIAO_VIEC,
            'name' => 'Chờ giao việc',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_GIAO_VIEC,
            'name' => 'Đã giao việc',
            'type' => 'success'
        ],
        [
            'id' => self::TU_CHOI,
            'name' => 'Từ chối',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_GIAO_VIEC,
            'name' => 'Đang giao việc',
            'type' => 'info'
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

    public function firm_contract () {
        return $this->belongsTo(FirmContract::class, 'firm_contract_id', 'id');
    }

    public function customer () {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function details () {
        return $this->hasMany(AssemblyRequestDetail::class, 'assembly_request_id', 'id');
    }

    public function exportables() {
        return $this->hasMany(AssemblyRequestExportables::class, 'assembly_request_id', 'id');
    }


    public function generateCode($param_text = '')
    {
        $text = $param_text ?: 'YCLDBG';
        $this->code = \Auth::user()->info->company->code . "." . $text . "." . date("Y") . generateCode(6, $this->id);
        $this->save();
    }

    public function canEdit() {
        return $this->created_by == auth()->user()->id && ($this->status == self::DANG_TAO || $this->status == self::TU_CHOI);
    }

    public function canAssignTask() {
        $details = $this->details()->where('need', 1)->get();
        $can_assign = false;
        foreach ($details as $detail) {
            $available_qty = $detail->qty - $detail->assign_qty - $detail->getAssigningQty();
            if ($available_qty > 0) {
                $can_assign = true;
                break;
            }
        }
        return $this->status == self::CHO_GIAO_VIEC && $can_assign && (auth()->user()->info->department_id == $this->department_reception_id || auth()->user()->hasRole('Super admin'));
    }

    public static function searchByFilter($request)
    {
        $query = AssemblyRequest::query()->with(['employee_create' => withInfo(true)]);

        $permissions = [
            'is_all_company' => 'Xem phiếu yêu cầu lắp đặt bàn giao theo tổng công ty',
            'is_company' => 'Xem phiếu yêu cầu lắp đặt bàn giao theo công ty',
            'is_department' => 'Xem phiếu yêu cầu lắp đặt bàn giao theo phòng ban'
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
            $query->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'assign-task') {
            $has_assembly_request_ids = self::getQuantityHasAssemblyRequest();
            $query->where('status', self::CHO_GIAO_VIEC)->whereIn('id', $has_assembly_request_ids)
                ->where('department_reception_id', auth()->user()->info->department_id);
        } else if ($request->type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->contract_code)) {
            $query->whereHas('firm_contract', function($q) use ($request) {
                $q->where('code', 'like', '%' . $request->contract_code . '%');
            });
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }


        if (!empty($request->startDate)) {
            $query->whereDate('expected_start_time', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->whereDate('expected_end_time', '<=', $request->endDate);
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    public function syncDetails($details)
    {
        AssemblyRequestDetail::query()->where('assembly_request_id', $this->id)->delete();
        foreach ($details as $detail) {
            $detail['assembly_request_id'] = $this->id;
            $object = new AssemblyRequestDetail();
            $object->fill($detail);
            $object->save();
        }
    }

    public function syncExportables($exportables)
    {
        AssemblyRequestExportables::query()->where('assembly_request_id', $this->id)->delete();
        foreach ($exportables as $exportable) {
            $exportable['assembly_request_id'] = $this->id;
            $object = new AssemblyRequestExportables();
            $object->fill($exportable);
            $object->save();
        }
    }


    public static function getForShow($id) {
        $object = AssemblyRequest::query()
        ->with([
            'employee_create' => withInfo(true),
            'customer' => function ($q) {
                $q->with([
                    'delivery_places' => function($query) {
                        $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                    }
                ]);
            },
            'details.product',
            'exportables'
        ])->findOrFail($id);

        return $object;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['SO_PHIEU'] = $this->code;
        $result['THOI_GIAN'] = Carbon::parse($this->date_expected)->format("d/m/Y");
        $result['KHACH_HANG'] = $this->customer_code.' - '.$this->customer_name ;
        $result['GHI_CHU'] = $this->note;
        $result['NGUOI_LIEN_HE'] = $this->customer_contact_name.' - '.$this->customer_contact_phones;
        $result['DATE'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['DIA_CHI'] = $this->customer_address;
        $result['PHONG_BAN'] = Department::findOrFail($this->department_id)->name;
        $result['NGUOI_YEU_CAU'] = $this->employee_create->fullname.' - '.$this->employee_create->info->telephone;
        $result['HOP_DONG'] = $this->firm_contract->code;
        $result['PYCXH'] = $this->exportable_code;
        $result['DIA_CHI_LAP_DAT'] = $this->delivery_place;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public static function printListData($data, $type = 'print')
    {
        $rows = '';
        foreach ($data as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left">'. str_replace('&', ' &amp; ', $item->code) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left; word-wrap: break-word">'. str_replace('&', ' &amp; ', $item->customer->code) . ' - ' . str_replace('&', ' &amp; ', $item->customer_name) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left; word-wrap: break-word">'. str_replace('&', ' &amp; ', $item->firm_contract->code) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left">'. ($item->date_expected ? Carbon::parse($item->date_expected)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left; word-wrap: break-word">'. str_replace('&', ' &amp; ', $item->delivery_place) .'</td>';
            if ($type == 'export') {
                $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left; word-wrap: break-word">'. str_replace('&', ' &amp; ', $item->employee_create->info->department->name) .'</td>';
            }
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left; word-wrap: break-word">'. str_replace('&', ' &amp; ', $item->employee_create->fullname) .'<br>SĐT: '. $item->employee_create->info->telephone .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left">'. ($item->created_at ? Carbon::parse($item->created_at)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }

        $title = '';
        if ($type == 'export') {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px;"><b>Phòng yêu cầu</b></td>';
        }
        $result = '<table style="width: 100%; font-size: 12px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px;"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 260px;"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 260px;"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px;"><b>Thời gian dự kiến</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 260px;"><b>Địa chỉ lắp đặt</b></td>
                    '.$title.'
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 200px;"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px;"><b>Ngày gửi yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';

        $products = $this->details;
        foreach ($products as $index => $product) {
            $data .= '<tr>';
            $data .= '<td style="vertical-align: center; border: 1px solid black; text-align: center">' . ($index + 1) . '</td>';
            $data .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">' . $product->product_name . '</td>';
            $data .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">' . $product->model_name . '</td>';
            $data .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">' . $product->product_code . '</td>';
            $data .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">' . $product->unit_name . '</td>';
            $data .= '<td style="vertical-align: center; border: 1px solid black; text-align: right;">' . formatCurrency($product->qty) . '</td>';
            $data .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;">' . $product->brand_name . '</td>';
            $data .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 90px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 350px"><b>Tên hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Model</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 150px"><b>Mã hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Đơn vị tính</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thương hiệu</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public static function getQuantityHasAssemblyRequest() {

        $query = AssemblyRequestDetail::query()
            ->from('assembly_request_details')
            ->select([
                'assembly_request_details.id as id',
                'assembly_request_details.assembly_request_id as assembly_request_id',
                'assembly_request_details.qty as qty',
                'assembly_request_details.assign_qty as assign_qty',
                'assembly_request_details.product_id as product_id',
                \DB::raw('COALESCE(subquery_alias.qty, 0) as assigning_qty')
            ])
            ->leftJoinSub(function ($query) {
                $query->select([
                        'wr_assembles.product_id',
                        'wr_assembles.product_name',
                        'wr_assembles.unit_id',
                        'wr_assign_tasks.assembly_request_id as assembly_request_id',
                        \DB::raw('COALESCE(SUM(wr_assembles.qty), 0) as qty')
                    ])
                    ->from('wr_assign_task_assembles as wr_assembles')
                    ->leftJoin('wr_assign_tasks', 'wr_assign_tasks.id', '=', 'wr_assembles.wr_assign_task_id')
                    ->whereNull('wr_assign_tasks.parent_id')
                    ->whereIn('wr_assign_tasks.status', [WrAssignTask::DANG_GIAO, WrAssignTask::DANG_NHAP_KET_QUA, WrAssignTask::DA_NHAP_KET_QUA])
                    ->groupBy('wr_assembles.product_id', 'wr_assembles.product_name', 'wr_assembles.unit_id', 'wr_assign_tasks.assembly_request_id');
            }, 'subquery_alias', function ($join) {
                $join->on('subquery_alias.product_id', '=', 'assembly_request_details.product_id')
                    ->on('subquery_alias.product_name', '=', 'assembly_request_details.product_name')
                    ->on('subquery_alias.unit_id', '=', 'assembly_request_details.unit_id')
                    ->on('subquery_alias.assembly_request_id', '=', 'assembly_request_details.assembly_request_id');
            })
            ->leftJoin('assembly_requests', 'assembly_requests.id', '=', 'assembly_request_details.assembly_request_id')
            ->where('assembly_requests.status', self::CHO_GIAO_VIEC)
            ->where('assembly_request_details.need', 1)
            ->get();

        $has_assembly_request_ids = [];
        foreach ($query as $item) {
            $available_qty = $item->qty - $item->assign_qty - $item->assigning_qty;
            if ($available_qty > 0) {
                $has_assembly_request_ids[] = $item->assembly_request_id;
            }
        }

        return $has_assembly_request_ids;
    }
}
