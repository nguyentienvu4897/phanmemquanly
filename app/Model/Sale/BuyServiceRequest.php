<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\Cost;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Product\Group;
use App\Product;
use Carbon\Carbon;
use Auth;

class BuyServiceRequest extends BaseModel
{
    protected $fillable = [
        'code',
        'note',
        'summary',
        'status',
        'created_by',
        'updated_by',
        'received_time',
        'department_approver_id',
        'approver_id',
        'approved_time',
        'vat_percent',
        'attachments',
        'company_id',
        'department_id',
        'comment',
        'ks_comment'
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
    const CHO_TP_DUYET = 2;
    const CHO_KS_DUYET = 3;
    const DA_DUYET = 4;
    const KHONG_DUYET = 5;
    const DANG_LAP_HOP_DONG = 6;
    const DA_LAP_HOP_DONG = 7;
    const HUY = 8;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_TP_DUYET,
            'name' => 'Chờ TP duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::CHO_KS_DUYET,
            'name' => 'Chờ KS duyệt',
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
            'id' => self::DANG_LAP_HOP_DONG,
            'name' => 'Đang lập hợp đồng',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_LAP_HOP_DONG,
            'name' => 'Đã lập hợp đồng',
            'type' => 'success'
        ],
        [
            'id' => self::HUY,
            'name' => 'Hủy',
            'type' => 'danger'
        ]
    ];

    protected $casts = ['summary' => 'json'];


    public static function searchByFilter($request)
    {
        $result = self::query()->with(['employee_update' => withInfo(true), 'company', 'department', 'approver'])->select('*');
        $logged_user = auth()->user();
        if ($request->type == 'all') {
            if ($logged_user->can('Xem yêu cầu mua dịch vụ - theo tổng công ty')) {
            } else if ($logged_user->can('Xem yêu cầu mua dịch vụ - theo công ty')) {
                $result->where('company_id', $logged_user->info->company_id);
            } else if ($logged_user->can('Xem yêu cầu mua dịch vụ - theo phòng ban')) {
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
            if (auth()->user()->can('Ban kiểm soát duyệt giá mua dịch vụ') || auth()->user()->can('Trưởng phòng duyệt yêu cầu mua dịch vụ')) {
                $result->where(function ($q) {
                    if (auth()->user()->can('Ban kiểm soát duyệt giá mua dịch vụ')) {
                        $q->orWhere(function ($q) {
                            $q->where('status', self::CHO_KS_DUYET)->where('company_id', auth()->user()->info->company_id);
                        });
                    }
                    if (auth()->user()->can('Trưởng phòng duyệt yêu cầu mua dịch vụ')) {
                        $departments = EmployeeManageDepartment::query()
                            ->where('employee_id', auth()->user()->id)
                            ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                        $q->orWhere(function ($q) use ($departments) {
                            $q->where('status', self::CHO_TP_DUYET)->whereIn('department_id', $departments);
                        });
                    }
                });
            } else if ($request->type == 'can_create_contract') {
                $result->whereIn('status', [4, 6])->where('created_by', auth()->user()->id);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
        } else if ($request->type == 'index') {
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

        if (!empty($request->approver_id)) {
            $result = $result->where('approver_id', $request->approver_id);
        }

        if (!empty($request->cost_name)) {
            $ids = BuyServiceRequestDetail::query()->where('cost_name', 'like', "%$request->cost_name%")->pluck('parent_id');
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'desc');
        }
        return $result;
    }

    public function details()
    {
        return $this->hasMany(BuyServiceRequestDetail::class, 'parent_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id');
    }

    public function department_approver()
    {
        return $this->belongsTo(Employee::class, 'department_approver_id');
    }

    public function generateCode()
    {
        $this->code = \Auth::user()->info->company->code . ".YCMDV." . date("Y") . generateCode(6, $this->id);
        $this->save();
    }



    public function canEdit()
    {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && $this->created_by == auth()->user()->id;
    }

    public function canDelete()
    {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && $this->created_by == auth()->user()->id;;
    }

    public function canKsApprove()
    {
        return $this->status == self::CHO_KS_DUYET && auth()->user()->can('Ban kiểm soát duyệt giá mua dịch vụ') && $this->company_id == auth()->user()->info->company_id;
    }

    public function canDepartmentApprove()
    {
        // $departments = EmployeeManageDepartment::query()
        //             ->where('employee_id', auth()->user()->id)
        //             ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
        return $this->status == self::CHO_TP_DUYET && auth()->user()->can('Trưởng phòng duyệt yêu cầu mua dịch vụ');
        //  && in_array($this->department_id, $departments);
    }

    public function canCreateContract()
    {
        return ($this->status == self::DA_DUYET || $this->status == self::DANG_LAP_HOP_DONG) && auth()->user()->id == $this->created_by;
    }

    public function canSendKsApproveAgain()
    {
        return $this->status == self::DA_DUYET && auth()->user()->id == $this->created_by;
    }

    public function canCancel()
    {
        return $this->status == self::DA_DUYET && auth()->user()->id == $this->created_by;
    }


    public static function getForSelect()
    {
        return self::query()->get();
    }

    public function syncDetails($details)
    {
        BuyServiceRequestDetail::query()->where('parent_id', $this->id)->delete();
        foreach ($details as $detail) {
            $object = new BuyServiceRequestDetail();
            $object->fill($detail);
            $object->parent_id = $this->id;
            $object->cost_name = Cost::find($detail['cost_id'])->name;
            $object->save();
        }
    }

    public static function getDataForShow($id)
    {
        $data = BuyServiceRequest::query()->where('id', $id)
            ->with(['details', 'employee_create' => withInfo(true)])
            ->first();

        return $data;
    }

    public static function printListData($data)
    {
        $rows = '';

        foreach ($data as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function ($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . $item->code . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->received_time)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->approved_time)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . $item->employee_create->fullname . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->department ? $item->department->name : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($item->approver ? $item->approver->fullname : '') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($status ? $status['name'] : '') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Ngày tạo</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Ngày nhận đơn</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Ngày duyệt giá</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Phòng yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Người duyệt giá</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public function getPrintDataAttribute($type = 'print')
    {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Phiếu yêu cầu mua dịch vụ';
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $type == 'print' ? $this->detail_table : $this->detail_table_export;
        $result['TRUONG_PHONG_DUYET'] = $this->department_approver ? $this->department_approver->fullname : '';
        $result['TP_DA_DUYET'] = $this->department_approver ? 'Đã duyệt' : '';
        $result['BAN_KIEM_SOAT_DUYET'] = $this->approver ? $this->approver->fullname : '';
        $result['BKS_DA_DUYET'] = $this->approver ? 'Đã duyệt' : '';
        $result['NGUOI_LAP'] = $this->employee_create ? $this->employee_create->fullname : '';
        $result['COUNT_ROW'] = $this->details->count();
        if ($this->status == self::DA_DUYET) {
            $result['COLSPAN'] = 9;
            $result['WIDTH'] = 1280;
        } else {
            $result['COLSPAN'] = 7;
            $result['WIDTH'] = 1040;
        }
        $result['TYPE'] = 'detail';
        return $result;
    }

    public function getDetailTableAttribute()
    {
        $rows = '';
        foreach ($this->details as $index1 => $detail) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">' . ($index1 + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $detail->cost_name) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">Gói</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . formatCurrency($detail->qty) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . formatCurrency($detail->price) . '</td>';
            if ($this->status == self::DA_DUYET) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . formatCurrency($detail->price_approve) . '</td>';
            }
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . formatCurrency($detail->amount) . '</td>';
            if ($this->status == self::DA_DUYET) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . formatCurrency($detail->amount_approve) . '</td>';
            }
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($detail->supplier_id ? $detail->supplier->code . '-' . $detail->supplier->fullname : '') . '</td>';
            $rows .= '</tr>';
        }

        $title = '';
        $total = '';
        if ($this->status == self::DA_DUYET) {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Giá đề xuất mua trước VAT</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Giá duyệt</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Thành tiền đề xuất</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Thành tiền duyệt</b></td>';

            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="6"><b>Thành tiền</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . formatCurrency($this->summary['amount']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . formatCurrency($this->summary['amount_approve']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="6"><b>VAT (' . $this->vat_percent . ')</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . formatCurrency($this->summary['vat_cost']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . formatCurrency($this->summary['vat_cost_approve']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="6"><b>Tổng thanh toán</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . formatCurrency($this->summary['amount_after_vat']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . formatCurrency($this->summary['amount_approve_after_vat']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
        } else {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Giá đề xuất mua trước VAT</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Thành tiền đề xuất</b></td>';

            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="5"><b>Thành tiền</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . formatCurrency($this->summary['amount']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="5"><b>VAT (' . $this->vat_percent . ')</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . formatCurrency($this->summary['vat_cost']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="5"><b>Tổng thanh toán</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . formatCurrency($this->summary['amount_after_vat']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 250px"><b>Tên dịch vụ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Số lượng</b></td>
                    ' . $title . '
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 280px"><b>Nhà cung cấp</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows . $total .
            '</tbody>
        </table>';

        return $table;
    }

    public function getDetailTableExportAttribute()
    {
        $rows = '';
        foreach ($this->details as $index1 => $detail) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">' . ($index1 + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $detail->cost_name) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">Gói</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . ($detail->qty) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . ($detail->price) . '</td>';
            if ($this->status == self::DA_DUYET) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . ($detail->price_approve) . '</td>';
            }
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . ($detail->amount) . '</td>';
            if ($this->status == self::DA_DUYET) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">' . ($detail->amount_approve) . '</td>';
            }
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($detail->supplier_id ? $detail->supplier->code . '-' . $detail->supplier->fullname : '') . '</td>';
            $rows .= '</tr>';
        }

        $title = '';
        $total = '';
        if ($this->status == self::DA_DUYET) {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Giá đề xuất mua trước VAT</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Giá duyệt</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Thành tiền đề xuất</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Thành tiền duyệt</b></td>';

            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="6"><b>Thành tiền</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . ($this->summary['amount']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . ($this->summary['amount_approve']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="6"><b>VAT (' . $this->vat_percent . ')</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . ($this->summary['vat_cost']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . ($this->summary['vat_cost_approve']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="6"><b>Tổng thanh toán</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . ($this->summary['amount_after_vat']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . ($this->summary['amount_approve_after_vat']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
        } else {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Giá đề xuất mua trước VAT</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Thành tiền đề xuất</b></td>';

            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="5"><b>Thành tiền</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . ($this->summary['amount']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="5"><b>VAT (' . $this->vat_percent . ')</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . ($this->summary['vat_cost']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
            $total .= '<tr>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;" colspan="5"><b>Tổng thanh toán</b></td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;">' . ($this->summary['amount_after_vat']) . '</td>';
            $total .= '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black;"></td>';
            $total .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 250px"><b>Tên dịch vụ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Số lượng</b></td>
                    ' . $title . '
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 280px"><b>Nhà cung cấp</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows . $total .
            '</tbody>
        </table>';

        return $table;
    }

    public function getDataForContract($id)
    {
        $data = BuyServiceRequest::query()->where('id', $id)->with([
            'details' => function ($q) {
                $q->with([
                    'buy_service_request.employee_create' => withInfo(true)
                ]);
            }
        ])->first();
        $data->buy_service_request_id = $data->id;
        $data->buy_service_request_code = $data->code;
        foreach ($data->details as $detail) {
            $contracting_qty = BuyServiceContractDetailRequest::query()->from('buy_service_contract_detail_requests as bscdr')
                ->leftJoin('buy_service_contracts as bsc', 'bsc.id', '=', 'bscdr.buy_service_contract_id')
                ->where('bsc.status', BuyServiceContract::DANG_TAO)
                ->where('buy_service_request_detail_id', $detail->id)
                ->sum('bscdr.qty');
            $detail->buy_service_request = $data->buy_service_request;
            $detail->qty_request = $detail->qty;
            $detail->available_qty = $detail->qty - $detail->contracted_qty - $contracting_qty;
            $detail->qty = $detail->qty - $detail->contracted_qty - $contracting_qty;
            $detail->price = $detail->price_approve;
            $detail->amount = $detail->qty * $detail->price;
        }
        return $data;
    }
}
