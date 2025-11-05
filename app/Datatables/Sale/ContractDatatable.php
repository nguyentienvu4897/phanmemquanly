<?php

namespace App\Datatables\Sale;

use App\Contract;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class ContractDatatable
{

    public function dataTable($request)
    {
        $contracts = Contract::searchByFilter($request);
        $isBoss = Auth::user()->isRole('Giám đốc');

        return Datatables::of($contracts)
            ->editColumn('code', function ($contract) {
                return $contract->link;
            })
            ->editColumn('parent_contract', function ($contract) {
                return $contract->parent_contract ? $contract->parent_contract->link : '';
            })
            ->editColumn('created_at', function ($contract) {
                if ($contract->created_at) {
                    return $contract->created_at->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('approved_date', function ($contract) {
                if($contract->type == Contract::PL_HDNT) {
                    if($contract->status != 1) {
                        return '';
                    } else {
                        if ($contract->approved_date) {
                            return Carbon::parse($contract->approved_date)->format("d/m/Y");
                        } else {
                            return '';
                        }
                    }
                } else {
                    if ($contract->approved_date) {
                        return Carbon::parse($contract->approved_date)->format("d/m/Y");
                    } else {
                        return '';
                    }
                }
            })
            ->editColumn('valid_date', function ($contract) {
                if ($contract->status != 7 && $contract->valid_date) {
                    return Carbon::parse($contract->valid_date)->format("d/m/Y");
                } else {
                    return '';
                }
            })
            ->editColumn('customer_id', function ($contract) {
                return $contract->customer ? $contract->customer->code . ' - ' . $contract->customer->fullname : '';
            })
            ->editColumn('created_by', function ($contract) {
                return $contract->employee_create->fullname;
            })
            ->editColumn('approver', function ($contract) {
                return $contract->approver->fullname;
            })
            ->editColumn('valid_approver', function ($contract) {
                if($contract->status == Contract::CO_HIEU_LUC) {
                    return $contract->valid_approver ? $contract->valid_approver->fullname : '';
                }
                return '';
            })
            ->editColumn('payed_cost', function ($contract) {
                return formatCurrency($contract->payed_cost);
            })
            ->editColumn('status', function ($contract) {
                return getStatus($contract->status, Contract::STATUSES);
            })
            ->addColumn('action', function ($contract) use ($request, $isBoss) {
                $columns = $request->columns;
                $has_column_action = array_search('action', array_column($columns, 'data'));
                if (!$has_column_action) {
                    return '';
                }
                $quotations = $contract->quotations->map(function ($q) {
                    return [
                        'id' => $q->id,
                        'code' => $q->code,
                    ];
                });
                /**
                 * @var Contract $contract
                 */
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($contract->type == Contract::DON_HANG) {
                    $result = $result . '<a href="' . route('saleOrder.print', $contract->id) . '" title="In"
                    data-id="' . $contract->id . '" class="dropdown-item print-contract"><i class ="fa fa-angle-right"></i>   In</a> ';
                } else {
                    if ($contract->type == Contract::PL_BO_SUNG) {
                        $result = $result . '<a href="' . route('ContractAdditionAnnex.print', $contract->id) . '" title="In"
                    data-quotations=\'' . json_encode($quotations) . '\'
                    data-id="' . $contract->id . '" data-contract_type="' . $contract->contract_type . '" class="dropdown-item print-contract"><i class ="fa fa-angle-right"></i>   In</a> ';
                    } else {
                        $result = $result . '<a href="' . route('contract.print', $contract->id) . '" title="In"
                    data-quotations=\'' . json_encode($quotations) . '\'
                    data-id="' . $contract->id . '" data-contract_type="' . $contract->contract_type . '" class="dropdown-item print-contract"><i class ="fa fa-angle-right"></i>   In</a> ';
                    }
                }
                if ($contract->type == Contract::HOP_DONG) {

                    $result = $result . '<a href="#" title="Xuất Excel" data-quotations=\'' . json_encode($quotations) . '\'
                    data-id="' . $contract->id . '" class="dropdown-item export-contract"><i class ="fa fa-angle-right"></i>   Xuất Excel</a> ';
                    $result = $result . ' <a href="#" class="dropdown-item print-acceptance-report"
                        data-object-id="' . $contract->id . '"
                        title="In biên bản giao nhận - bàn giao"><i class="fa fa-angle-right"></i>  In biên bản giao nhận - bàn giao</a>';
                    if ($contract->status == Contract::CO_HIEU_LUC) {
                        $result = $result . '<a href="' . route('contract.printGuarantee', $contract->id) . '" title="In phiếu bảo hành"
                                data-id="' . $contract->id . '" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In phiếu bảo hành</a> ';
                    }
                    if ($contract->canEdit()) {
                        $result = $result . ' <a href="' . route('contractEdit',
                                $contract->id) . '" title="Chỉnh sửa hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa hợp đồng</a>';
                        $result = $result . ' <a href="' . route('contractDelete',
                                $contract->id) . '" title="Xóa hợp đồng" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa hợp đồng</a>';
                        $result = $result . ' <a href="' . route('contract.requestApprove',
                                $contract->id) . '" title="Gửi duyệt" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Gửi duyệt</a>';
                    }
                    if ($contract->canProductPrepick()) {
                        $result = $result . ' <a href="' . route('productPrepickRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất giữ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất giữ</a>';
                    }
                    if ($contract->canProductExport()) {
                        $result = $result . ' <a href="' . route('productExportRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                        $result = $result . ' <a href="' . route('serviceExportRequest.create') . '?contract=' . $contract->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu làm dịch vụ</a>';
                        $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?contract=' . $contract->id . '" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';
                        if ($contract->canRequestAccountingDelivery()) {
                            $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?contract=' . $contract->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
                        }
                    }
                    if ($contract->canBorrowSell()) {
                        $result = $result . ' <a href="' . route('borrowSellRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                    }
                    if ($contract->canManagePayment()) {
                        $result = $result . ' <a href="' . route('contract.paymentManage',
                                $contract->id) . '" title="Quản lý hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                    }
                    if ($contract->canValidApproveForm($isBoss)) {
                        $result = $result . ' <a href="' . route('contract.validApprove',
                                $contract->id) . '" title="Duyệt hiệu lực" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt hiệu lực</a>';
                    }
                    if ($contract->canRequestValidApprove()) {
                        $result = $result . ' <a href="javascript:void(0)" title="Gửi duyệt hiệu lực" class="dropdown-item valid-date" data-id="' . $contract->id . '"><i class ="fa fa-angle-right"></i>   Gửi duyệt hiệu lực</a>';
                    }
                    if ($contract->canViewSupportAccounting()) {
                        $result = $result . ' <a href="' . route('supportAccounting.preview',
                                $contract->id) . "?type=contract" . '" title="Xem hỗ trợ hạch toán""><i class ="fa fa-angle-right"></i>   Xem hỗ trợ hạch toán</a>';
                    }
                    if ($contract->canApprove()) {
                        $result = $result . ' <a href="' . route('contract.approve',
                                $contract->id) . '" title="Duyệt hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                    }
                } else {
                    if ($contract->type == Contract::DON_HANG) {
                        $result = $result . ' <a href="#" class="dropdown-item print-acceptance-report"
                        data-object-id="' . $contract->id . '"
                        title="In biên bản giao nhận - bàn giao"><i class="fa fa-angle-right"></i>  In biên bản giao nhận - bàn giao</a>';
                        if ($contract->canEdit()) {
                            $result = $result . ' <a href="' . route('saleOrder.edit',
                                    $contract->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                        }
                        if ($contract->canDelete()) {
                            $result = $result . ' <a href="' . route('saleOrder.delete',
                                    $contract->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                        }
                        if ($contract->canProductExport()) {
                            $result = $result . ' <a href="' . route('productExportRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                        }
                        if ($contract->canBorrowSell()) {
                            $result = $result . ' <a href="' . route('borrowSellRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                        }
                        if ($contract->canProductExport()) {
                            $result = $result . ' <a href="' . route('serviceExportRequest.create') . '?sale_order=' . $contract->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu làm dịch vụ</a>';
                            $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?sale_order=' . $contract->id . '" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';
                            if ($contract->canRequestAccountingDelivery()) {
                                $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?sale_order=' . $contract->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
                            }
                        }
                        if ($contract->canManagePayment()) {
                            $result = $result . ' <a href="' . route('saleOrder.paymentManage',
                                    $contract->id) . '" title="Quản lý đơn hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý đơn hàng</a>';
                        }
                        if ($contract->canViewSupportAccounting()) {
                            $result = $result . ' <a href="' . route('supportAccounting.preview',
                                    $contract->id) . "?type=contract" . '" title="Xem hỗ trợ hạch toán""><i class ="fa fa-angle-right"></i>   Xem hỗ trợ hạch toán</a>';
                        }

                        if ($contract->canApprove()) {
                            $result = $result . ' <a href="' . route('saleOrder.approve',
                                    $contract->id) . '" title="Duyệt hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                        }


                    } else {
                        if ($contract->type == Contract::HOP_DONG_NGUYEN_TAC) {
                            if ($contract->canEdit()) {
                                $result = $result . ' <a href="' . route('ruleContract.edit',
                                        $contract->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                            }
                            if ($contract->canDelete()) {
                                $result = $result . ' <a href="' . route('ruleContract.delete',
                                        $contract->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                            }

                            if ($contract->canBorrowSell()) {
                                $result = $result . ' <a href="' . route('borrowSellRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                            }
                            if ($contract->canProductPrepick()) {
                                $result = $result . ' <a href="' . route('productPrepickRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất giữ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất giữ</a>';
                            }
                            if ($contract->canProductExport()) {
                                $result = $result . ' <a href="' . route('productExportRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                            }
                            if ($contract->canViewSupportAccounting()) {
                                $result = $result . ' <a href="' . route('supportAccounting.preview',
                                        $contract->id) . "?type=contract" . '" title="Xem hỗ trợ hạch toán""><i class ="fa fa-angle-right"></i>   Xem hỗ trợ hạch toán</a>';
                            }

                            if ($contract->canApprove()) {
                                $result = $result . ' <a href="' . route('ruleContract.approver',
                                        $contract->id) . '" title="Duyệt hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                            }

                            if ($contract->canManagePayment()) {
                                $result = $result . ' <a href="' . route('ruleContract.paymentManage',
                                        $contract->id) . '" title="Quản lý hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                            }

                            // action đóng hợp đồng nguyên tắc

                        } else {
                            if ($contract->type == Contract::HOP_DONG_THANH_LY) {

                                $result = $result . '<a href="#" title="Xuất Excel" data-quotations=\'' . json_encode($quotations) . '\'
                    data-id="' . $contract->id . '" class="dropdown-item export-contract"><i class ="fa fa-angle-right"></i>   Xuất Excel</a> ';
                                $result = $result . ' <a href="#" class="dropdown-item print-acceptance-report"
                        data-object-id="' . $contract->id . '"
                        title="In biên bản giao nhận - bàn giao"><i class="fa fa-angle-right"></i>  In biên bản giao nhận - bàn giao</a>';

                                if ($contract->canEdit()) {
                                    $result = $result . ' <a href="' . route('liquidationContractEdit',
                                            $contract->id) . '" title="Chỉnh sửa hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa hợp đồng</a>';
                                    $result = $result . ' <a href="' . route('liquidationContractDelete',
                                            $contract->id) . '" title="Xóa hợp đồng" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa hợp đồng</a>';
                                    $result = $result . ' <a href="' . route('liquidationContract.requestApprove',
                                            $contract->id) . '" title="Gửi duyệt" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Gửi duyệt</a>';
                                }

                                if ($contract->canBorrowSell()) {
                                    $result = $result . ' <a href="' . route('borrowSellRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                                }
                                if ($contract->canProductExport()) {
                                    $result = $result . ' <a href="' . route('productExportRequest.create',
                                            ['contract' => $contract->id]) . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                                    $result = $result . ' <a href="' . route('serviceExportRequest.create') . '?liquidation_order=' . $contract->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu làm dịch vụ</a>';
                                    $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?liquidation_order=' . $contract->id . '" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';
                                    if ($contract->canRequestAccountingDelivery()) {
                                        $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?liquidation_order=' . $contract->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
                                    }
                                }
                                if ($contract->canManagePayment()) {
                                    $result = $result . ' <a href="' . route('liquidationContract.paymentManage',
                                            $contract->id) . '" title="Quản lý hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                                }
                                if ($contract->canValidApproveForm($isBoss)) {
                                    $result = $result . ' <a href="' . route('liquidationContract.validApprove',
                                            $contract->id) . '" title="Duyệt hiệu lực" class="dropdown-item" data-id="' . $contract->id . '"><i class ="fa fa-angle-right"></i>   Duyệt hiệu lực</a>';
                                }
                                if ($contract->canRequestValidApprove()) {
                                    $result = $result . ' <a href="javascript:void(0)" title="Gửi duyệt hiệu lực" class="dropdown-item valid-date" data-id="' . $contract->id . '"><i class ="fa fa-angle-right"></i>   Gửi duyệt hiệu lực</a>';
                                }
                                if ($contract->canViewSupportAccounting()) {
                                    $result = $result . ' <a href="' . route('supportAccounting.preview',
                                            $contract->id) . "?type=contract" . '" title="Xem hỗ trợ hạch toán""><i class ="fa fa-angle-right"></i>   Xem hỗ trợ hạch toán</a>';
                                }

                                if ($contract->canApprove()) {

                                    $result = $result . ' <a href="' . route('liquidationContract.approve',
                                            $contract->id) . '" title="Duyệt hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                                }
                            } else {
                                if ($contract->type == Contract::DON_HANG_THANH_LY) {
                                    // $result = $result. '<a href="'.route('liquidationOrder.print', $contract->id).'" title="In đơn hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In đơn hàng</a> ';
                                    if ($contract->canEdit()) {
                                        $result = $result . ' <a href="' . route('liquidationOrder.edit',
                                                $contract->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                                    }
                                    if ($contract->canDelete()) {
                                        $result = $result . ' <a href="' . route('liquidationOrder.delete',
                                                $contract->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                                    }
                                    if ($contract->canBorrowSell()) {
                                        $result = $result . ' <a href="' . route('borrowSellRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                                    }
                                    if ($contract->canProductExport()) {
                                        $result = $result . ' <a href="' . route('productExportRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                                        $result = $result . ' <a href="' . route('serviceExportRequest.create') . '?liquidation_order=' . $contract->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu làm dịch vụ</a>';
                                        $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?liquidation_order=' . $contract->id . '" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';
                                        if ($contract->canRequestAccountingDelivery()) {
                                            $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?liquidation_order=' . $contract->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
                                        }
                                    }
                                    if ($contract->canManagePayment()) {
                                        $result = $result . ' <a href="' . route('liquidationOrder.paymentManage',
                                                $contract->id) . '" title="Quản lý đơn hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý đơn hàng</a>';
                                    }
                                    if ($contract->canViewSupportAccounting()) {
                                        $result = $result . ' <a href="' . route('supportAccounting.preview',
                                                $contract->id) . "?type=contract" . '" title="Xem hỗ trợ hạch toán""><i class ="fa fa-angle-right"></i>   Xem hỗ trợ hạch toán</a>';
                                    }

                                    if ($contract->canApprove()) {
                                        $result = $result . ' <a href="' . route('liquidationOrder.approve',
                                                $contract->id) . '" title="Duyệt đơn hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                                    }

                                } else {
                                    if ($contract->type == Contract::PL_BO_SUNG) {
                                        if ($contract->canEdit()) {
                                            $result = $result . ' <a href="' . route('ContractAdditionAnnex.edit',
                                                    $contract->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                                        }
                                        if ($contract->canDelete()) {
                                            $result = $result . ' <a href="' . route('ContractAdditionAnnex.delete',
                                                    $contract->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                                        }
                                        if ($contract->canProductExport()) {
                                            $result = $result . ' <a href="' . route('productExportRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                                        }
                                        if ($contract->canProductPrepick()) {
                                            $result = $result . ' <a href="' . route('productPrepickRequest.create') . '?contract_addition_annexe=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất giữ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất giữ</a>';
                                        }
                                        if ($contract->canBorrowSell()) {
                                            $result = $result . ' <a href="' . route('borrowSellRequest.create') . '?contract=' . $contract->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                                        }
                                        if ($contract->canRequestValidApprove()) {
                                            $result = $result . ' <a href="javascript:void(0)" title="Gửi duyệt hiệu lực" class="dropdown-item valid-date" data-id="' . $contract->id . '"><i class ="fa fa-angle-right"></i>   Gửi duyệt hiệu lực</a>';
                                        }
                                        if ($contract->canValidApproveForm($isBoss)) {
                                            $result = $result . ' <a href="' . route('ContractAdditionAnnex.validApprove',
                                                    $contract->id) . '" title="Duyệt hiệu lực" class="dropdown-item" data-id="' . $contract->id . '"><i class ="fa fa-angle-right"></i>   Duyệt hiệu lực</a>';
                                        }
                                        if ($contract->canProductExport()) {
                                            $result = $result . ' <a href="' . route('serviceExportRequest.create') . '?contract=' . $contract->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu làm dịch vụ</a>';
                                            $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?contract=' . $contract->id . '" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';
                                            if ($contract->canRequestAccountingDelivery()) {
                                                $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?contract=' . $contract->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
                                            }
                                        }
                                        if ($contract->canViewSupportAccounting()) {
                                            $result = $result . ' <a href="' . route('supportAccounting.preview',
                                                    $contract->id) . "?type=contract" . '" title="Xem hỗ trợ hạch toán"><i class ="fa fa-angle-right"></i>   Xem hỗ trợ hạch toán</a>';
                                        }

                                        if ($contract->canApprove()) {

                                            $result = $result . ' <a href="' . route('ContractAdditionAnnex.approver',
                                                    $contract->id) . '" title="Duyệt hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                                        }

                                        if ($contract->canManagePayment()) {
                                            $result = $result . ' <a href="' . route('ContractAdditionAnnex.paymentManage',
                                                    $contract->id) . '" title="Quản lý hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                                        }
                                        // if ($contract->canManagePayment()) $result = $result.' <a href="'.route('saleOrder.paymentManage', $contract->id).'" title="Quản lý đơn hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý đơn hàng</a>';
                                    } else {
                                        if ($contract->type == Contract::PL_HDNT) {
                                            if ($contract->canEdit()) {
                                                $result = $result . ' <a href="' . route('RuleContractAnnex.edit',
                                                        $contract->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                                            }
                                            if ($contract->canDelete()) {
                                                $result = $result . ' <a href="' . route('RuleContractAnnex.delete',
                                                        $contract->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                                            }
                                            if ($contract->canProductExport()) {
                                                $result = $result . ' <a href="' . route('productExportRequest.create') . '?contract=' . $contract->parent_contract_id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                                            }
                                            // if ($contract->canManagePayment()) $result = $result.' <a href="'.route('saleOrder.paymentManage', $contract->id).'" title="Quản lý đơn hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý đơn hàng</a>';
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                if ($contract->canAnnex()) {
                    $result = $result . ' <a href="' . route('ContractAnnex.create') . '?contract_id=' . $contract->id . '" title="Lập phụ lục giảm" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục giảm</a>';
                }
                if ($contract->canSaleOrderAnnex()) {
                    $result = $result . ' <a href="' . route('ContractAnnex.create') . '?type_contract=sale_order&contract_id=' . $contract->id . '" title="Lập phụ lục giảm" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục giảm</a>';
                }
                if ($contract->canRuleContractAnnex()) {
                    $result = $result . ' <a href="' . route('RuleContractAnnex.create') . '?contract_id=' . $contract->id . '" title="Lập phụ lục giảm" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục</a>';
                }
                if ($contract->canAdditionAnnex()) {
                    $result = $result . ' <a href="' . route('ContractAdditionAnnex.create') . '?contract_id=' . $contract->id . '" title="Lập phụ lục bổ sung" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục bổ sung</a>';
                }
                if ($contract->canTermAnnex()) {
                    $result = $result . ' <a href="' . route('ContractTermAnnex.create') . '?contract_id=' . $contract->id . '" title="Lập phụ lục điều khoản" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục điều khoản</a>';
                }
                if ($contract->canInstallEstimate()) {
                    $result = $result . ' <a href="' . route('InstallEstimate.create') . '?contract_id=' . $contract->id . '" title="Dự toán chi phí lắp đặt" class="dropdown-item"><i class ="fa fa-angle-right"></i> Dự toán chi phí lắp đặt</a>';
                }
                if ($contract->canManageDelivery()) {
                    $result = $result . ' <a href="' . route('contract.deliveryManage',
                            $contract->id) . '" title="Quản lý vận chuyển" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý vận chuyển</a>';
                }
                if ($contract->canLiquidationRecord()) {
                    $result = $result . ' <a href="' . route('liquidationRecord.create',
                            ['contract_id' => $contract->id]) . '" title="Biên bản thanh lý HĐ" class="dropdown-item"><i class ="fa fa-angle-right"></i> Biên bản thanh lý HĐ</a>';
                }
                if ($contract->canSettlementContract()) {
                    $result = $result . ' <a href="' . route('settlementContract.create',
                            ['contract_id' => $contract->id]) . '" title="Quyết toán hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quyết toán hợp đồng</a>';
                }
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'status', 'action', 'parent_contract'])
            ->addIndexColumn()
            ->make(true);
    }
}
