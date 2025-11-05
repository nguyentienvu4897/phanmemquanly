<?php

namespace App\Datatables\Sale\Firm;

use App\Model\Sale\Firm\Contract\FirmContract;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class ZTFirmContractAdditionAnnexDatatable
{
    protected $route = 'zt.firmContractAdditionAnnexes';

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
                return '<a href="' . route($this->route . '.show',
                        $firm_contract->id) . '" title="Xem">' . $firm_contract->code . '</a>';
            })
            ->editColumn('parent_contract_id', function ($firm_contract) {
                $parent_contract = $firm_contract->parent_contract;
                if($parent_contract) {
                    if ($parent_contract->type == FirmContract::HOP_DONG_NGUYEN_TAC) {
                        return '<a href="' . route('zt.principleContract.show',$parent_contract->id) . '" title="Xem">' . $parent_contract->code . '</a>';
                    } else {
                        return '<a href="' . route('zt.firmContract.show', $parent_contract->id) . '" title="Xem">' . $parent_contract->code . '</a>';
                    }
                }

                return '';
            })
            ->editColumn('customer_id', function ($firm_contract) {
                return $firm_contract->customer ? $firm_contract->customer->code . ' - ' . $firm_contract->customer->fullname : '';
            })
            ->editColumn('total_after_vat', function ($firm_contract) {
                return formatCurrency($firm_contract->total_after_vat);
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
                $result = $result . ' <a href="#" class="dropdown-item print-acceptance-report"
                        data-object-id="' . $object->id . '"
                        title="In biên bản giao nhận - bàn giao"><i class="fa fa-angle-right"></i>  In biên bản giao nhận - bàn giao</a>';
                if ($object->canView()) {
                    if ($object->type == FirmContract::PL_BO_SUNG || $object->type == FirmContract::HDNT_PLBS) {
                        $title = 'Xem HTHT';
                    } else {
                        $title = 'Xem phân tích giá';
                    }
                    if ($object->type == FirmContract::HDNT_PLBS) {
                        $route = route('zt.principleContract.supportAccounting', $object->id);
                    } else {
                        $route = route($this->route . '.supportAccounting', $object->id);
                    }
                    $result .= ' <a href="' . $route . '" title="Xem HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   '.$title.'</a>';
                }
                if ($object->canApprove()) {
                    if ($object->type == FirmContract::HDNT_PLBS) {
                        $route = route('zt.principleContract.supportAccounting', $object->id);
                    } else {
                        $route = route($this->route . '.supportAccounting', $object->id);
                    }
                    $result .= ' <a href="' . $route . '" title="Xóa báo giá" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                }
                if ($object->canEdit()) {
                    $result .= ' <a href="' . route($this->route . '.edit',
                            $object->id) . '" title="Sửa hợp đồng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Sửa hợp đồng</a>';
                }
                if ($object->canDelete()) {
                    $result .= ' <a href="' . route($this->route . '.delete',
                            $object->id) . '" title="Xóa hợp đồng" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa hợp đồng</a>';
                }
                if ($object->type != FirmContract::HDNT_PLBS) {
                    if (!in_array($object->status, [FirmContract::DANG_TAO, FirmContract::CHO_DUYET, FirmContract::TU_CHOI])) {
                        $result .= ' <a href="'.route('firmContract.paymentManage', $object->id).'" title="Quản lý hợp đồng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                        $result .= ' <a href="#" title="Quản lý vận chuyển" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quản lý vận chuyển</a>';
                    }
                    if ($object->canProductPrepick()) {
                        $result = $result . ' <a href="' . route('productPrepickRequest.create') . '?firm_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất giữ" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất giữ</a>';
                    }
                    if ($object->canProductExport()) {
                        $result .= ' <a href="' . route('productExportRequest.create') . '?firm_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                        $result .= ' <a href="' . route('borrowSellRequest.create') . '?firm_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                        $result .= ' <a href="' . route('serviceAccountingRequest.create') . '?firm_contract=' . $object->id . '&type=1" title="Yêu cầu hạch toán dịch vụ" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán dịch vụ</a>';
                        // $result .= ' <a href="' . route('serviceExportRequest.create') . '?firm_contract=' . $object->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu làm dịch vụ</a>';
                        $result .= ' <a href="' . route('serviceAccountingRequest.create') . '?firm_contract=' . $object->id . '" title="Yêu cầu hạch toán chi phí" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';
                        if ($object->canRequestAccountingDelivery()) {
                            $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?firm_contract=' . $object->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
                        }
                    }
                    if ($object->canProductExportPromotion()) {
                        $result .= ' <a href="' . route('productExportRequest.create') . '?firm_contract_promotion=' . $object->id . '" title="Tạo phiếu yêu cầu xuất hàng khuyến mại" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng khuyến mại</a>';
                    }
                    if ($object->canAdditionAnnex()) {
                        $result = $result . ' <a href="' . route('firmContractAnnexes.create') . '?firm_contract_id=' . $object->id . '&contract_type=' . $object->type . '" title="Lập phụ lục giảm" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục giảm</a>';
                    }
                    if (!in_array($object->status, [FirmContract::DANG_TAO, FirmContract::CHO_DUYET, FirmContract::TU_CHOI]))
                    {
                        $result .= ' <a href="'.route('firmContract.paymentManage', $object->id).'" title="Quản lý hợp đồng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                        $result .= ' <a href="#" title="Quản lý vận chuyển" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quản lý vận chuyển</a>';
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
