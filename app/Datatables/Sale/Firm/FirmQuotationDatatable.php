<?php

namespace App\Datatables\Sale\Firm;

use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\Firm\Quotation\FirmQuotationGroupProduct;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class FirmQuotationDatatable
{

    /**
     * @param $request
     * @return mixed
     * @throws \Exception
     */
    public function dataTable($request)
    {
        $objects = $this->searchByFilter($request);
        $user = Auth::user();
        return Datatables::of($objects)
            ->addColumn('customer_phone', function ($quotation) {
                return $quotation->customer_contact_phone ?: $quotation->customer_mobile;
            }, 4)
            ->editColumn('code', function ($quotation) {
                return '<span><a target="_blank" href="' . route('firmQuotation.show', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></span>';
            })
            ->editColumn('created_at', function ($quotation) {
                if ($quotation->created_at) {
                    return $quotation->created_at->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('approved_time', function ($quotation) {
                return $quotation->approved_time ? $quotation->approved_time->format("d/m/Y") : '';
            })
            ->editColumn('customer_id', function ($quotation) {
                return $quotation->customer ? $quotation->customer->code . " - " . $quotation->customer_name : '';
            })
            ->editColumn('created_by', function ($quotation) {
                if ($quotation->employee_create) {
                    return $quotation->employee_create->info->department->code . ' - ' . $quotation->employee_create->fullname;
                }
            })
            ->editColumn('total_after_vat', function ($quotation) {
                return formatCurrency($quotation->total_after_vat);
            })
            ->editColumn('status', function ($quotation) {
                return getStatus($quotation->status, FirmQuotation::STATUSES);
            })
            ->addColumn('action', function ($quotation) use ($user) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result . '<a href="' . route('firmQuotation.print', $quotation->id) . '" title="In báo giá" class="dropdown-item print-quotation" data-id="' . $quotation->id . '"><i class ="fa fa-angle-right"></i>   In báo giá</a> ';
                if ($user->can('Xuất Excel báo giá')) {
                    $result = $result . '<a href="#" title="Xuất Excel" class="dropdown-item export-quotation" data-id="' . $quotation->id . '"><i class ="fa fa-angle-right"></i>   Xuất Excel</a> ';
                }

                if($quotation->canCopy() || $user->id == $quotation->created_by) {
                    $result = $result . '<a href="' . route('firmQuotation.create') . '?copy=' . $quotation->id . '&quotation_type='.$quotation->quotation_type.'" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                }

                if ($quotation->canEdit()) {
                    $result = $result . ' <a href="' . route('firmQuotation.edit', $quotation->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                    $result = $result . ' <a href="' . route('firmQuotation.delete', $quotation->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                }

                if ($user->id == $quotation->created_by && in_array($quotation->status, [FirmQuotation::DA_DUYET, FirmQuotation::DA_LAP_HD])) {
                    $result = $result . '<a href="javascript:void(0)" title="Đăng ký khách hàng" data-quotation="' . $quotation->id . '" class="dropdown-item customer-register"><i class ="fa fa-angle-right"></i> Đăng ký khách hàng</a>';
                }

                if ($quotation->canCreateContract()) {
                    if ($quotation->quotation_type == FirmQuotation::BG_HD_NGUYEN_TAC) {
                        $result = $result . '<a href="' . route('principleContract.create', ['firm-quotation' => $quotation->id]) . '" title="Lập hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Lập hợp đồng</a> ';
                        $result = $result . '<a href="' . route('zt.principleContract.create', ['firm-quotation' => $quotation->id]) . '" title="Lập hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Lập hợp đồng NT nha khoa</a> ';
                    } else {
                        $contract_type = $quotation->quotation_type == FirmQuotation::BG_DU_AN ? FirmContract::HOP_DONG_DU_AN : FirmContract::HOP_DONG;
                        $result = $result . '<a href="' . route('firmContract.create', ['firm-quotation' => $quotation->id, 'contract_type' => $contract_type]) . '" title="Lập hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Lập hợp đồng</a> ';
                    }
                }
                $result = $result . '</div>';
                return $result . '</div>';
            })
            ->rawColumns(['code', 'status', 'action', 'customer_id'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param $request
     * @return Builder
     */
    private function searchByFilter($request)
    {
        $query = FirmQuotation::query()
            ->with([
                'employee_create' => withInfo(true),
                'employee_update' => withInfo(true),
                'products' => function ($query) {
                    $query->select('tmp_product_id');
                },
                'customer',
                'groups',
                'costs'
            ]);

        $logged_user = Auth::user();
        $request_type = $request->type;

        if ($request_type == 'department' && $logged_user->isRole('Trưởng phòng')) {
            $query->whereIn('department_id', $logged_user->manage_departments)
                ->where('status', '!=', FirmQuotation::DANG_TAO);
        } else if ($request_type == 'all') {
            if ($logged_user->can('Xem tất cả báo giá')) {
            } else if ($logged_user->can('Xem báo giá công ty')) {
                $query->where('company_id', $logged_user->info->company_id);
            } else if ($logged_user->can('Xem báo giá phòng')) {
                $query->where(function ($q) use ($logged_user) {
                    $q->whereIn('department_id', $logged_user->manage_departments)
                        ->orWhere('created_by', $logged_user->id);
                });
            } else if ($logged_user->can('Xem báo giá bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id',
                    $logged_user->id)->pluck('part_id')->toArray();
                $query->whereIn('part_id', $part_ids);
            } else {
                $query->where('created_by', '=', $logged_user->id);
            }
            $query->where(function ($q) use ($logged_user) {
                $q->where('status', '!=', FirmQuotation::DANG_TAO)->orWhere(function ($q1) use ($logged_user) {
                    $q1->where('status', FirmQuotation::DANG_TAO)->where('created_by', $logged_user->id);
                });
            });
        } else if ($request_type == 'contract') {
            $query->where('created_by', $logged_user->id)
                ->where('status', FirmQuotation::DA_DUYET);
        } else {
            $query->where('created_by', $logged_user->id);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->quotation_type)) {
            $query->where('quotation_type', $request->quotation_type);
        }

        if (!empty($request->price_type)) {
            $query->where('price_type', $request->price_type);
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->product)) {
            $ids = FirmQuotationGroupProduct::where('product_name', 'like', '%' . $request->product . '%')
                ->orWhere('code', 'like', '%' . $request->product . '%')->pluck('firm_quotation_id')->toArray();
            $query->whereIn('id', $ids);
        }

        if (!empty($request->productName)) {
            $ids = FirmQuotationGroupProduct::where('product_name', 'like', '%' . $request->productName . '%')
                ->pluck('firm_quotation_id')->toArray();
            $query->whereIn('id', $ids);
        }

        if (!empty($request->productCode)) {
            $ids = FirmQuotationGroupProduct::where('code', 'like', '%' . $request->productCode . '%')
                ->pluck('firm_quotation_id')->toArray();
            $query->whereIn('id', $ids);
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->customer_phone)) {
            $phone = $request->customer_phone;
            $query->where(function ($q) use ($phone) {
                $q->where('customer_contact_phone', 'like', '%' . $phone . '%')
                    ->orWhere('customer_mobile', 'like', '%' . $phone . '%');
            });
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }
}
