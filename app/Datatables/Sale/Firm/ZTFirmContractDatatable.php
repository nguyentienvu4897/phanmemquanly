<?php

namespace App\Datatables\Sale\Firm;

use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCollaborator;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\Design\DesignRequirement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class ZTFirmContractDatatable
{
    protected $route = 'zt.firmContract';

    public function dataTable($request)
    {
        $firm_contracts = $this->searchByFilter($request);
        return Datatables::of($firm_contracts)
            ->editColumn('created_at', function ($firm_contract) {
                if ($firm_contract->created_at) {
                    return $firm_contract->created_at->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('code', function ($firm_contract) {
                if ($firm_contract->type === FirmContract::HOP_DONG_NGUYEN_TAC) {
                    return '<a href="' . route('zt.principleContract.show',
                            $firm_contract->id) . '" title="Xem">' . $firm_contract->code . '</a>';
                } elseif ($firm_contract->type === FirmContract::DON_HANG_NGUYEN_TAC) {
                    return '<a href="' . route('zt.principleOrder.show',
                            $firm_contract->id) . '" title="Xem">' . $firm_contract->code . '</a>';
                } else {
                    return '<a href="' . route($this->route . '.show',
                            $firm_contract->id) . '" title="Xem">' . $firm_contract->code . '</a>';
                }
            })
            ->editColumn('patient_name', function ($firm_contract) {
                return object_get($firm_contract, 'information_order.patient_name');
            })
            ->editColumn('customer_id', function ($firm_contract) {
                return $firm_contract->customer ? $firm_contract->customer->code . ' - ' . $firm_contract->customer->fullname : '';
            })
            ->editColumn('total_after_vat', function ($firm_contract) {
                return formatCurrency($firm_contract->total_after_vat);
            })
            ->editColumn('approver', function ($firm_contract) {
                return $firm_contract->approver ? $firm_contract->approver->fullname : '';
            })
            ->editColumn('created_at', function ($firm_contract) {
                return Carbon::parse($firm_contract->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($firm_contract) {
                return $firm_contract->employee_create->fullname;
            })
            ->editColumn('until_date', function ($firm_contract) {
                if ($firm_contract->until_date) {
                    return Carbon::parse($firm_contract->until_date)->format("d/m/Y");
                } else {
                    return '';
                }
            })
            ->editColumn('price_type', function ($firm_contract) {
                return $firm_contract->price_types ? $firm_contract->price_types->name : '';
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
                if ($object->type == FirmContract::HOP_DONG_NGUYEN_TAC) {
                    $result = $this->getPrincipleContractActions($object);
                } else {
                    $result = $this->getFirmContractActions($object);
                }
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param $object
     * @return string
     */
    private function getFirmContractActions($object): string
    {
        $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
        $result = $result . ' <a href="#" class="dropdown-item print-acceptance-report"
                        data-object-id="' . $object->id . '"
                        title="In biên bản giao nhận - bàn giao"><i class="fa fa-angle-right"></i>  In biên bản giao nhận - bàn giao</a>';

        if ($object->canView()) {
            if ($object->type == FirmContract::HOP_DONG_DU_AN) {
                $title = 'Xem Phân tích giá';
            } else {
                $title = 'Xem HTHT';
            }
            if ($object->type == FirmContract::DON_HANG_NGUYEN_TAC) {
                $result .= ' <a href="' . route('zt.principleOrder.supportAccounting',
                        $object->id) . '" title="Xem HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>  ' . $title . '</a>';
            } else if($object->status != 3) {
                $result .= ' <a href="' . route($this->route . '.supportAccounting',
                        $object->id) . '" title="Xem HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>  ' . $title . '</a>';
            }
        }
        if ($object->canApprove()) {

            if ($object->type == FirmContract::DON_HANG_NGUYEN_TAC) {
                $result .= ' <a href="' . route('zt.principleOrder.supportAccounting',
                        $object->id) . '" title="Xem HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Duyệt</a>';
            } else {
                $result .= ' <a href="' . route($this->route . '.supportAccounting',
                        $object->id) . '" title="Xem HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>  Duyệt</a>';
            }
        }
        if ($object->canEdit()) {
            if ($object->type == FirmContract::DON_HANG_NGUYEN_TAC) {
                $result .= ' <a href="' . route('zt.principleOrder.edit',
                        $object->id) . '" title="Chỉnh sửa đơn hàng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Sửa đơn hàng</a>';
            } else {
                $result .= ' <a href="' . route($this->route . '.edit',
                        $object->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Sửa hợp đồng</a>';
            }
        }
        if ($object->canDelete()) {
            $result .= ' <a href="' . route( $this->route . '.delete',
                    $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
        }

        if (!in_array($object->status,
            [FirmContract::DANG_TAO, FirmContract::CHO_DUYET, FirmContract::TU_CHOI])) {
            $result .= ' <a href="' . route('firmContract.paymentManage',
                    $object->id) . '" title="Quản lý hợp đồng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
            $result .= ' <a href="#" title="Quản lý vận chuyển" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quản lý vận chuyển</a>';
        }

        if ($object->canProductPrepick()) {
            $result = $result . ' <a href="' . route('productPrepickRequest.create') . '?firm_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất giữ" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất giữ</a>';
        }
        if ($object->canProductExport()) {
            $result .= ' <a href="' . route('productExportRequest.create') . '?firm_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
            $result .= ' <a href="' . route('borrowSellRequest.create') . '?firm_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
            $result .= ' <a href="' . route('serviceAccountingRequest.create') . '?firm_contract=' . $object->id . '&type=1" title="Yêu cầu hạch toán dịch vụ" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán dịch vụ</a>';
            if ($object->type != FirmContract::DON_HANG_NGUYEN_TAC)
                $result .= ' <a href="' . route('serviceAccountingRequest.create') . '?firm_contract=' . $object->id . '" title="Yêu cầu hạch toán chi phí" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';
            if ($object->canRequestAccountingDelivery()) {
                $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?firm_contract=' . $object->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
            }
        }
        if ($object->canProductExportPromotion()) {
            $result .= ' <a href="' . route('productExportRequest.create') . '?firm_contract_promotion=' . $object->id . '" title="Tạo phiếu yêu cầu xuất hàng khuyến mại" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng khuyến mại</a>';
        }
        if ($object->canAdditionAnnex()) {
            if ($object->type != FirmContract::DON_HANG_NGUYEN_TAC)
                $result = $result . ' <a href="' . route('zt.firmContractAdditionAnnexes.create') . '?firm_contract_id=' . $object->id . '&contract_type=' . $object->type . '" title="Lập phụ lục bổ sung" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục bổ sung</a>';
                $result = $result . ' <a href="' . route('zt.firmContractAnnexes.create') . '?firm_contract_id=' . $object->id . '&contract_type=' . $object->type . '" title="Lập phụ lục bổ sung" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục giảm</a>';
        }
        if ($object->canLiquidationRecord()) {
            $result = $result . ' <a href="' . route('liquidationRecord.create',
                    ['firm_contract_id' => $object->id]) . '" title="Biên bản thanh lý HĐ" class="dropdown-item"><i class ="fa fa-angle-right"></i> Biên bản thanh lý HĐ</a>';
        }
        if ($object->canSettlementContract()) {
            $result = $result . ' <a href="' . route('settlementContract.create',
                    ['firm_contract_id' => $object->id]) . '" title="Quyết toán hợp đồng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quyết toán hợp đồng</a>';
        }
        $created_at = Carbon::parse($object->created_at)->format('d/m/Y');
        if ($object->canViewReportAnalysis()) {
            $result = $result . ' <a href="' . route('report.analysisProfitContract') . '?contract_code=' . $object->code . '&created_at=' . $created_at . '" title="Báo cáo phân tích lãi/lỗ" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Báo cáo phân tích lãi/lỗ</a>';
        }
        $result = $result . '
            <a href="' . route($this->route . '.print', $object->id) . '" data-id="' . $object->id . '" title="In hợp đồng" class="dropdown-item print-contract">
                <i class ="fa fa-angle-right"></i> In hợp đồng & phụ lục
            </a>
        ';
        if ($object->status == FirmContract::CO_HIEU_LUC) {
            $result = $result . '
                <a href="' . route('zt.principleOrder.print', $object->id) . '" data-id="' . $object->id . '" title="In phiếu đặt hàng" class="dropdown-item" target="_blank">
                    <i class ="fa fa-angle-right"></i> In phiếu đặt hàng
                </a>
            ';
        }

        if ($object->canClose()) {
            $result .= ' <a href="' . route('firmContract.close',
                    $object->id) . '" title="Đóng hợp đồng" class="dropdown-item confirm_close"><i class ="fa fa-angle-right"></i>   Đóng hợp đồng</a>';
        }
        // if ($object->canCancelApprove()) {
        //     $result .= ' <a href="' . route('zt.principleOrder.show',
        //             $object->id) . '" title="Hủy duyệt" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Hủy duyệt hợp đồng</a>';
        // }

        if ($object->canCancelApprove()) {
            $result .= ' <a href="#" data-url="'.route('firmContract.cancelApprove',
                    $object->id).'" title="Hủy duyệt hợp đồng" class="dropdown-item cancel_approve"><i class ="fa fa-angle-right"></i>   Hủy duyệt hợp đồng</a>';
        }

        if ($object->type == FirmContract::DON_HANG_NGUYEN_TAC AND $object->status == FirmContract::CO_HIEU_LUC) {
            $result .= ' <a href="' . route('zt.designRequirement.create',
            ['firm_contract_id' => $object->id]) . '" title="Lập yêu cầu TK" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Lập yêu cầu thiết kế</a>';
        }
        return $result . '</div></div>';
    }

    /**
     * @param $object
     * @return string
     */
    private function getPrincipleContractActions($object): string
    {
        $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
        $result = $result . ' <a href="#" class="dropdown-item print-acceptance-report"
                        data-object-id="' . $object->id . '"
                        title="In biên bản giao nhận - bàn giao"><i class="fa fa-angle-right"></i>  In biên bản giao nhận - bàn giao</a>';

        if ($object->canView()) {
            $result .= ' <a href="' . route('zt.principleContract.supportAccounting',
                    $object->id) . '" title="Xem HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>  Xem HTHT</a>';
        }
        if ($object->canPreApprove()) {
            $result .= ' <a href="' . route('zt.principleContract.supportAccounting',
                    $object->id) . '" title="Duyệt HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
        }

        if ($object->canEdit()) {
            $result .= ' <a href="' . route('zt.principleContract.edit',
                    $object->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Sửa hợp đồng</a>';
        }
        if ($object->canDelete()) {
            $result .= ' <a href="' . route($this->route . '.delete',
                    $object->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa hợp đồng</a>';
        }

        if ($object->canCreatePrincipleOrder()) {
            $result = $result . ' <a href="' . route('zt.principleOrder.create') . '?firm_contract_id=' . $object->id . '" title="Tạo đơn hàng nha khoa" class="dropdown-item"><i class ="fa fa-angle-right"></i> Tạo đơn hàng nha khoa</a>';
        }

        if ($object->canExtend()) {
            $result = $result.' <a href="javascript:void(0)" class="dropdown-item extend" title="Gia hạn"><i class="fa fa-angle-right"></i> Gia hạn</a>';
        }

        if ($object->canExtendApproved()) {
            $result .= ' <a href="' . route('zt.principleContract.show',
                    $object->id) . '" title="Xem HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>  Duyệt gia hạn HĐNT</a>';
        }

        if (!in_array($object->status,
            [FirmContract::DANG_TAO, FirmContract::CHO_DUYET, FirmContract::TU_CHOI])) {
            $result .= ' <a href="' . route('firmContract.paymentManage',
                    $object->id) . '" title="Quản lý hợp đồng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
            $result .= ' <a href="#" title="Quản lý vận chuyển" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quản lý vận chuyển</a>';
        }

        if ($object->canUpdateCollaborators()) {
            $result .= ' <a href="' . route('zt.principleContract.show',
                $object->id) . '" title="Cập nhật cộng tác viên" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>  Cập nhật cộng tác viên</a>';
        }

        if ($object->canAdditionAnnex()) {
            $result = $result . ' <a href="' . route('zt.firmContractAdditionAnnexes.create') . '?firm_contract_id=' . $object->id . '&contract_type=' . $object->type . '" title="Lập phụ lục bổ sung" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục bổ sung</a>';
        }

        if ($object->canClose()) {
            $result .= ' <a href="' . route('firmContract.close',
                    $object->id) . '" title="Đóng hợp đồng" class="dropdown-item confirm_close"><i class ="fa fa-angle-right"></i>   Đóng hợp đồng</a>';
        }
        if ($object->canCancelApprove()) {
            $result .= ' <a href="#" data-url="'.route('firmContract.cancelApprove',
                    $object->id).'" title="Hủy duyệt hợp đồng" class="dropdown-item cancel_approve"><i class ="fa fa-angle-right"></i>   Hủy duyệt hợp đồng</a>';
        }

        $result = $result . '
                    <a href="' . route($this->route . '.print', $object->id) . '" data-id="' . $object->id . '" title="In hợp đồng" class="dropdown-item print-contract">
                        <i class ="fa fa-angle-right"></i> In hợp đồng & phụ lục
                    </a>
                ';
        return $result . '</div></div>';
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = FirmContract::query()
            ->select('*', 'approved_time as approved_date')
            ->with([
                'information_order',
                'price_types',
                'parent_contract',
                'customer',
                'employee_create',
                'approver' => withInfo(),
            ])
            ->where('is_zt', 1);

        $logged_user = Auth::user();
        $request_type = $request->type;
        if ($request_type == 'approve') {
            $query->whereIn('status', [2, 3, 4, 8, 9])->where('approver_id', $logged_user->id);
        } elseif ($request_type == 'approved') {
            $query->whereIn('status', [3, 4, 6, 7, 8, 9])->where('approver_id', $logged_user->id);
        } elseif ($request_type == 'rejected') {
            $query->where('status', 4)->where('approver_id', $logged_user->id);
        } elseif ($request_type == 'waiting') {
            $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', $logged_user->id)
                ->pluck('department_id')
                ->toArray();

            $query->where('type', $request->contract_type)
                ->where('status', FirmContract::CHO_DUYET)
                ->where('company_id', $logged_user->info->company_id)
                ->where(function ($q) use ($logged_user, $department_ids) {
                    $q->where('approver_id', $logged_user->id)
                        ->orWhereIn('department_id', $department_ids);
                });
        } elseif ($request_type == 'extend') {
            $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', $logged_user->id)
                ->pluck('department_id')
                ->toArray();

            $query->where('status', FirmContract::GIA_HAN_CHO_DUYET);
        } elseif ($request_type == 'department') {
            if ($logged_user->isRole('Trưởng phòng')) {
                $query->whereIn('created_by', $logged_user->department_members)->where('status', '!=',
                    3);
            }
        } elseif ($request_type == 'all') {
            if ($logged_user->can('Xem tất cả hợp đồng')) {

            } else if ($logged_user->can('Xem hợp đồng công ty')) {
                    $query->where('company_id', $logged_user->info->company_id);
            } else if ($logged_user->can('Xem hợp đồng phòng')) {
                    $department_ids = EmployeeManageDepartment::where('employee_id', $logged_user->id)->where('company_id', $logged_user->info->company_id)->pluck('department_id')->toArray();
                    $query->whereIn('department_id', $department_ids);
            } else if ($logged_user->can('Xem hợp đồng bộ phận')) {
                    $part_ids = EmployeeManagePart::where('employee_id', $logged_user->id)->where('company_id', $logged_user->info->company_id)->pluck('part_id')->toArray();
                    $query->whereIn('part_id', $part_ids);
            } else {
                $collaborator_ids = FirmContractCollaborator::where('collaborator_employee_id', $logged_user->id)->pluck('firm_contract_id')->toArray();
                $query->where(function ($q) use ($logged_user, $collaborator_ids) {
                    $q->where('created_by', $logged_user->id)->orWhereIn('id', $collaborator_ids);
                });
            }

            // $query->where('status', '!=', FirmContract::DANG_TAO)->where('created_by', '!=', config('admin'));
            $query->where(function ($qu) {
                $qu->where('status', '!=', FirmContract::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', FirmContract::DANG_TAO);
                });
            });

            if (!empty($request->department)) {
                // $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=',
                //     'employee_infos.id')
                //     ->where('department_id', $request->department)
                //     ->select(['e.id'])
                //     ->pluck('id')
                //     ->toArray();
                $query->where('department_id', $request->department);
            }
            if (!empty($request->company)) {
                $query->where('company_id', $request->company);
            }

        } elseif ($request_type == 'handover_record') {
            $query->whereIn('status', [FirmContract::CO_HIEU_LUC, FirmContract::DA_THANH_LY])
                ->whereIn('created_by', $logged_user->company_members)
                ->whereNotIn('type', [FirmContract::PL_GIAM, FirmContract::HDDA_PLG, FirmContract::DHNT_PLG]);
        } elseif ($request_type == 'create_bill') {
            $condition = [FirmContract::HOP_DONG, FirmContract::HOP_DONG_DU_AN];
            if($request->contract_type === 'firm_contract_annexes') {
                array_push($condition, FirmContract::DON_HANG_NGUYEN_TAC);
            }

            $query->where('status', '!=', FirmContract::DANG_TAO)
                ->where('created_by', $logged_user->id)
                ->whereIn('type', $condition);
        } else if ($request_type == 'declare-debt-beginning') {
            $query->where('status', '=', FirmContract::CO_HIEU_LUC)
                ->whereIn('type', [FirmContract::HOP_DONG, FirmContract::HOP_DONG_DU_AN]);
        } else if ($request_type == 'can_prepick') {
            $query->whereIn('status', [2,3])->where('created_by', auth()->user()->id);
        } else if ($request_type == 'has_costs') {
            $query->whereHas('all_costs')->where('status', '=', FirmContract::CO_HIEU_LUC)->where('created_by', auth()->user()->id);
        } else {
            if ($request_type == 'can_export') {
                $query->where('status', FirmContract::CO_HIEU_LUC)
                    ->where('created_by', $logged_user->id)
                    ->whereIn('type', [
                        FirmContract::HOP_DONG,
                        FirmContract::PL_BO_SUNG,
                        FirmContract::HOP_DONG_DU_AN,
                        FirmContract::HDDA_PLBS,
                        FirmContract::DON_HANG_NGUYEN_TAC
                    ]);
            } else {
                if ($request_type == 'create_bill_not_auth') {
                    $query->where('status', '<>', FirmContract::DANG_TAO);
                } else if ($request_type == 'zt_orders') {
                    $ids = FirmContractCollaborator::where('collaborator_employee_id', auth()->user()->id)
                        ->pluck('firm_contract_id')
                        ->toArray();
                    $query->where(function($q) use ($ids, $logged_user) {
                        if ($ids) {
                            $q->where('created_by', $logged_user->id)
                            ->orWhereIn('id', $ids);
                        } else {
                            $q->where('created_by', $logged_user->id);
                        }
                    });
                } else if ($request_type == 'request_design') {
                    $ids = DesignRequirement::where('status', '!=', 3)
                        ->pluck('zt_principle_order_id')
                        ->toArray();
                    $query->where(function($q) use ($ids, $logged_user) {
                    if ($ids) {
                        $q->where('created_by', $logged_user->id)
                            ->whereNotIn('id', $ids);
                    } else {
                        $q->where('created_by', $logged_user->id);
                    }
                });
            } else {
                    $query->where('created_by', $logged_user->id);
                }
            }
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->productName)) {
            $ids = FirmContractTabProduct::where('product_name', 'like',
                '%' . $request->productName . '%')->pluck('firm_contract_id')->toArray();
            $query->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = FirmContractTabProduct::where('code', 'like',
                '%' . $request->productCode . '%')->pluck('firm_contract_id')->toArray();
            $query->whereIn('id', array_unique($ids));
        }

        if (!empty($request->price_type)) {
            $query->where('price_type', $request->price_type);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->parent_contract)) {
            $query->whereHas('parent_contract', function ($q) use ($request) {
                $q->where('code', 'like', '%' . $request->parent_contract . '%');
            });
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->customer)) {
            $query->where('customer_id', $request->customer);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->approver_id)) {
            $query->where('approver_id', $request->approver_id);
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (empty($request->get('contract_type')) && empty($request->get('type'))) {
            $query->where('type', FirmContract::HOP_DONG);
        } elseif (!empty($request->contract_type)) {
            if($request->contract_type != 'firm_contract_annexes') {
                $query->where('type',
                    is_numeric($request->get('contract_type')) ? $request->get('contract_type') : FirmContract::HOP_DONG);
            }
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }
}
