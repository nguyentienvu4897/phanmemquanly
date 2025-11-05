<?php

namespace App\Datatables\Sale;

use App\Model\Sale\ProjectContract;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class ProjectContractDatatable
{
    protected $route = 'projectContracts';

    public function dataTable($request)
    {
        $project_contracts = ProjectContract::searchByFilter($request);

        return Datatables::of($project_contracts)
            ->editColumn('code', function ($project_contract) {
                return '<a href="' . route($this->route . '.show',
                        $project_contract->id) . '" title="Xem">' . $project_contract->code . '</a>';
            })
            ->editColumn('created_at', function ($project_contract) {
                if ($project_contract->created_at) {
                    return $project_contract->created_at->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('approver', function ($project_contract) {
                return $project_contract->approver->fullname;
            })
            ->editColumn('approved_time', function ($project_contract) {
                if ($project_contract->approved_time) {
                    return Carbon::parse($project_contract->approved_time)->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('department_name', function ($object) {
                return $object->employee_create->info->department->name ?? null;
            })
            ->editColumn('customer_id', function ($project_contract) {
                return $project_contract->customer ? $project_contract->customer->code . ' - ' . $project_contract->customer->fullname : '';
            })
            ->editColumn('created_by', function ($project_contract) {
                return $project_contract->employee_create->fullname;
            })
            ->editColumn('approver', function ($project_contract) {
                return $project_contract->approver->fullname;
            })
            ->editColumn('payed_cost', function ($project_contract) {
                return formatCurrency($project_contract->payed_cost);
            })
            ->editColumn('status', function ($project_contract) {
                return getStatus($project_contract->status, ProjectContract::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route($this->route . '.edit',
                            $object->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa hợp đồng</a>';
                }
                if ($object->canDelete()) {
                    $result = $result . ' <a href="' . route($this->route . '.delete',
                            $object->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa hợp đồng</a>';
                }

                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('projectContracts.validApprove', $object->id) . '" title="Duyệt hiệu lực" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt hiệu lực</a>';
                }

                if ($object->canProductPrepick()) {
                    $result = $result . ' <a href="' . route('productPrepickRequest.create') . '?project_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất giữ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất giữ</a>';
                }
                if ($object->canProductExport()) {
                    $result .= ' <a href="' . route('productExportRequest.create') . '?project_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                    $result .= ' <a href="' . route('borrowSellRequest.create') . '?project_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                    $result .= ' <a href="' . route('serviceExportRequest.create') . '?project_contract=' . $object->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu làm dịch vụ</a>';
                    $result .= ' <a href="' . route('serviceAccountingRequest.create') . '?project_contract=' . $object->id . '" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';
                    if ($object->canRequestAccountingDelivery()) {
                        $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?project_contract=' . $object->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
                    }
                    $result .= ' <a href="#" title="Quản lý hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                    $result .= ' <a href="#" title="Quản lý vận chuyển" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý vận chuyển</a>';
                }
                if ($object->canSettlementContract()) {
                    $result = $result . ' <a href="' . route('settlementContract.create',
                            ['project_contract_id' => $object->id]) . '" title="Quyết toán hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quyết toán hợp đồng</a>';
                }
                $result = $result . '
                    <a href="' . route($this->route . '.print', $object->id) . '" data-id="' . $object->id . '" title="In hợp đồng" class="dropdown-item print-contract">
                        <i class ="fa fa-angle-right"></i> In hợp đồng & phụ lục
                    </a>
                ';
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }
}
