<?php

namespace App\Datatables\Sale\Firm;

use App\Model\Sale\Firm\Contract\FirmContract;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class ZTFirmContractAnnexDatatable
{
    protected $route = 'zt.firmContractAnnexes';

    public function dataTable($request)
    {
        $firm_contracts = (new ZTFirmContractDatatable())->searchByFilter($request);
        return Datatables::of($firm_contracts)
            ->editColumn('created_at', function ($firm_contract) {
                if ($firm_contract->created_at) {
                    return $firm_contract->created_at->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('code', function ($firm_contract) {
                if ($firm_contract->type == FirmContract::DON_HANG_NGUYEN_TAC) {
                    return ' <a href="' . route('zt.principleOrder.show',
                            $firm_contract->id) . '" title="Xem" > ' . $firm_contract->code . '</a>';
                } else {
                    return '<a href="' . route($this->route . '.show',
                            $firm_contract->id) . '" title="Xem">' . $firm_contract->code . '</a>';
                }
            })
            ->editColumn('parent_contract_id', function ($firm_contract) {
                return $firm_contract->parent_contract->link ?? '';
            })
            ->editColumn('customer_id', function ($firm_contract) {
                return $firm_contract->customer ? $firm_contract->customer->code . ' - ' . $firm_contract->customer->fullname : '';
            })
            ->editColumn('created_by', function ($firm_contract) {
                return $firm_contract->employee_create ? $firm_contract->employee_create->fullname : '';
            })
            ->editColumn('approver', function ($firm_contract) {
                return $firm_contract->approver ? $firm_contract->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($firm_contract) {
                if ($firm_contract->approved_time) {
                    return Carbon::parse($firm_contract->approved_time)->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('status', function ($firm_contract) {
                return getStatus($firm_contract->status, FirmContract::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result .= ' <a href="' . route($this->route . '.edit',
                            $object->id) . '" title="Sửa hợp đồng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Sửa phụ lục</a>';
                }
                if ($object->canDelete()) {
                    $result .= ' <a href="' . route($this->route . '.delete',
                            $object->id) . '" title="Xóa hợp đồng" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa phụ lục</a>';
                }
                if ($object->canApprove()) {
                    if ($object->type == FirmContract::DON_HANG_NGUYEN_TAC) {
                        $result .= ' <a href="' . route('zt.principleOrder.supportAccounting',
                                $object->id) . '" title="Xem HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Duyệt</a>';
                    } else {
                        $result .= ' <a href="' . route($this->route . '.show',
                                $object->id) . '" title="Duyệt" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                    }
                }

                $result = $result . '
                    <a href="' . route('firmContract.print', $object->id) . '" data-id="' . $object->id . '" title="In hợp đồng" class="dropdown-item print-contract">
                        <i class ="fa fa-angle-right"></i> In hợp đồng & phụ lục
                    </a>
                ';
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'status', 'action', 'parent_contract_id'])
            ->addIndexColumn()
            ->make(true);
    }

}
