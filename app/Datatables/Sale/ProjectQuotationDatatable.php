<?php

namespace App\Datatables\Sale;

use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\ProjectQuotation;
use App\Model\Sale\ProjectQuotationGroupProduct;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class ProjectQuotationDatatable
{
    protected $route = 'ProjectQuotation';

//    public function dataTable($request)
//    {
//        $objects = $this->searchByFilter($request);
//
//        return Datatables::of($objects)
//            ->addColumn('customer_phone', function ($object) {
//                return $object->customer_contact_phone ?: $object->customer_mobile;
//            }, 4)
//            ->editColumn('code', function ($object) {
//                return '<div><a href="' . route($this->route . '.show',
//                        $object->id) . '" title="Xem báo giá">' . $object->code . '</a></div>';
//            })
//            ->editColumn('created_at', function ($object) {
//                return $object->created_at->format("d/m/Y - H:i");
//            })
//            ->editColumn('updated_at', function ($object) {
//                return $object->updated_at->format("d/m/Y - H:i");
//            })
//            ->editColumn('approved_time', function ($object) {
//                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y - H:i") : '';
//            })
//            ->editColumn('received_time', function ($object) {
//                return $object->received_time ? Carbon::parse($object->received_time)->format("d/m/Y - H:i") : '';
//            })
//            ->editColumn('customer_id', function ($object) {
//                return $object->customer ? $object->customer->code . ' - ' . $object->customer_name : '';
//            })
//            ->editColumn('created_by', function ($object) {
//                return $object->employee_create->fullname;
//            })
//            ->editColumn('updated_by', function ($object) {
//                return $object->employee_update->fullname;
//            })
//            ->editColumn('approver_id', function ($object) {
//                return $object->approver ? $object->approver->fullname : '';
//            })
//            ->editColumn('valid_approver', function ($contract) {
//                return $contract->valid_approver ? $contract->valid_approver->fullname : '';
//            })
//            ->editColumn('valid_date', function ($contract) {
//                return $contract->valid_date ? Carbon::parse($contract->valid_date)->format("d/m/Y") : '';
//            })
//            ->editColumn('payed_cost', function ($object) {
//                return formatCurrency($object->payed_cost);
//            })
//            ->editColumn('status', function ($object) {
//                return getStatus($object->status, ProjectQuotation::STATUSES);
//            })
//            ->addColumn('action', function ($object) {
//
//                $products_vat_percent = $object->groups->pluck('vat_percent')->toArray();
//                $products_vat_percent = $products_vat_percent ?: [];
//                $other_vat_percent = $object->costs->pluck('discount')->toArray();
//                $other_vat_percent = $other_vat_percent ?: [];
//                $result = '<div class="btn-group btn-action">
//                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
//                <i class = "fa fa-cog"></i>
//                </button>
//                <div class="dropdown-menu">';
//
//                $result = $result . '<a href="' . route($this->route . '.print',
//                        $object->id) . '?type=detail" title="In báo giá" class="dropdown-item print-project-quotation" data-id="' . $object->id . '">
//                            <i class ="fa fa-angle-right"></i>   In báo giá </a> ';
//
//                if (!$object->is_template) {
//                    $result = $result . '<a href="' . route($this->route . '.printExtraContent',
//                            $object->id) . '" data-options=\'' . json_encode($products_vat_percent) . '\' data-type="vat" title="In Phụ lục hàng hóa (theo VAT)" class="dropdown-item print-extra-content"><i class ="fa fa-angle-right"></i>   In Phụ lục hàng hóa (theo VAT)</a> ';
//                    $result = $result . '<a href="' . route($this->route . '.printExtraContent',
//                            $object->id) . '" data-options=\'' . json_encode($products_vat_percent) . '\' data-type="vat" data-price="1" title="In Phụ lục thông số kỹ thuật có giá (theo VAT)" class="dropdown-item print-extra-content"><i class ="fa fa-angle-right"></i>   In Phụ lục thông số kỹ thuật có giá (theo VAT)</a> ';
//                    $result = $result . '<a href="' . route($this->route . '.printExtraContent',
//                            $object->id) . '" data-options=\'' . json_encode($other_vat_percent) . '\' data-type="other" data-price="1" title="In Phụ lục chi phí" class="dropdown-item print-extra-content"><i class ="fa fa-angle-right"></i>   In Phụ lục chi phí</a> ';
//                    if ($object->canCreateAnalysis()) {
//                        $result = $result . ' <a href="' . route('ProjectAnalysis.create') . '?project_quotation_id=' . $object->id . '" title="Phân tích giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Phân tích giá</a>';
//                    } elseif ($object->support_accounting) {
//                        $result = $result . ' <a href="' . route('supportAccounting.show', ['id' => $object->support_accounting->id]) . '" title="Xem HTHT" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xem phân tích giá</a>';
//                    }
//                    if ($object->canCreateContract()) {
//                        $result = $result . ' <a href="' . route('projectContracts.create') . '?project_quotation=' . $object->id . '" title="Tạo hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo hợp đồng</a>';
//                    }
//                }
//
//                if (Auth::id() == $object->created_by) {
//                    $result = $result . '<a href="' . route($this->route . '.create') . '?copy=' . $object->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
//                }
//                if ($object->canEdit()) {
//                    if($object->is_template) {
//                        $result = $result . ' <a href="' . route($this->route . '.edit',
//                                $object->id) . '?type=template" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
//                    } else{
//                        $result = $result . ' <a href="' . route($this->route . '.edit',
//                                $object->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
//                    }
//
//                }
//                if ($object->canDelete()) {
//                    $result = $result . ' <a href="' . route($this->route . '.delete',
//                            $object->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
//                }
//
//                return $result . '</div></div>';
//            })
//            ->rawColumns(['code', 'status', 'action', 'customer_id'])
//            ->addIndexColumn()
//            ->make(true);
//    }

    public function dataTable($request)
    {
        $objects = $this->searchByFilter($request);

        return Datatables::of($objects)
            ->addColumn('customer_phone', function ($object) {
                return $object->customer_contact_phone ?: $object->customer_mobile;
            }, 4)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route($this->route . '.show',
                        $object->id) . '" title="Xem báo giá">' . $object->code . '</a></div>';
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y - H:i");
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at->format("d/m/Y - H:i");
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y - H:i") : '';
            })
            ->editColumn('received_time', function ($object) {
                return $object->received_time ? Carbon::parse($object->received_time)->format("d/m/Y - H:i") : '';
            })
            ->editColumn('customer_id', function ($object) {
                return $object->customer ? $object->customer->code . ' - ' . $object->customer_name : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('valid_approver', function ($contract) {
                return $contract->valid_approver ? $contract->valid_approver->fullname : '';
            })
            ->editColumn('valid_date', function ($contract) {
                return $contract->valid_date ? Carbon::parse($contract->valid_date)->format("d/m/Y") : '';
            })
            ->editColumn('payed_cost', function ($object) {
                return formatCurrency($object->payed_cost);
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ProjectQuotation::STATUSES);
            })
            ->addColumn('action', function ($object) {

                $products_vat_percent = $object->groups->pluck('vat_percent')->toArray();
                $products_vat_percent = $products_vat_percent ?: [];
                $other_vat_percent = $object->costs->pluck('discount')->toArray();
                $other_vat_percent = $other_vat_percent ?: [];
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                $result = $result . '<a href="' . route($this->route . '.print',
                        $object->id) . '?type=detail" title="In báo giá" class="dropdown-item print-project-quotation" data-id="' . $object->id . '">
                            <i class ="fa fa-angle-right"></i>   In báo giá </a> ';

                if (!$object->is_template) {
                    $result = $result . '<a href="' . route($this->route . '.printExtraContent',
                            $object->id) . '" data-options=\'' . json_encode($products_vat_percent) . '\' data-type="vat" title="In Phụ lục hàng hóa (theo VAT)" class="dropdown-item print-extra-content"><i class ="fa fa-angle-right"></i>   In Phụ lục hàng hóa (theo VAT)</a> ';
                    $result = $result . '<a href="' . route($this->route . '.printExtraContent',
                            $object->id) . '" data-options=\'' . json_encode($products_vat_percent) . '\' data-type="vat" data-price="1" title="In Phụ lục thông số kỹ thuật có giá (theo VAT)" class="dropdown-item print-extra-content"><i class ="fa fa-angle-right"></i>   In Phụ lục thông số kỹ thuật có giá (theo VAT)</a> ';
                    $result = $result . '<a href="' . route($this->route . '.printExtraContent',
                            $object->id) . '" data-options=\'' . json_encode($other_vat_percent) . '\' data-type="other" data-price="1" title="In Phụ lục chi phí" class="dropdown-item print-extra-content"><i class ="fa fa-angle-right"></i>   In Phụ lục chi phí</a> ';
                    if ($object->canCreateAnalysis()) {
                        $result = $result . ' <a href="' . route('ProjectAnalysis.create') . '?project_quotation_id=' . $object->id . '" title="Phân tích giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Phân tích giá</a>';
                    } elseif ($object->support_accounting) {
                        $result = $result . ' <a href="' . route('supportAccounting.show', ['id' => $object->support_accounting->id]) . '" title="Xem HTHT" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xem phân tích giá</a>';
                    }
                    if ($object->canCreateContract()) {
                        $result = $result . ' <a href="' . route('projectContracts.create') . '?project_quotation=' . $object->id . '" title="Tạo hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo hợp đồng</a>';
                    }
                }

                if(! $object->is_template) {
                    if($object->canCopy() || auth()->id() == $object->created_by) {
                        $result = $result . '<a href="' . route($this->route . '.create') . '?copy=' . $object->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                    }
                }

                if ($object->canEdit()) {

                    if($object->is_template) {
                        $result = $result . ' <a href="' . route($this->route . '.edit',
                                $object->id) . '?type=template" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                    } else{
                        $result = $result . ' <a href="' . route($this->route . '.edit',
                                $object->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                    }
                }
                if ($object->canDelete()) {
                    if(! $object->is_template) {
                        $result = $result . ' <a href="' . route($this->route . '.delete',
                                $object->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                    }
                }

                if($object->is_template) {
                    $result = $result . '<a href="' . route($this->route . '.create') . '?copy=' . $object->id . '&type=template" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';

                    $result = $result . ' <a href="' . route($this->route . '.delete',
                            $object->id) . '?type=template" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                }

                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'status', 'action', 'customer_id'])
            ->addIndexColumn()
            ->make(true);
    }


    /**
     * @param $request
     * @return Builder
     */
    public function searchByFilter($request)
    {
        $query = ProjectQuotation::query()
            ->with([
                'employee_create' => withInfo(),
                'employee_update' => withInfo(),
                'approver' => withInfo(),
                'valid_approver' => withInfo(),
                'project_analysis',
                'customer',
                'groups',
                'costs'
            ]);

        $logged_user = Auth::user();
        $request_type = $request->type;
        if ($request_type == 'template') {
            $company_id = $logged_user->info->company_id;
            $query->where('is_template', true);
            if (!empty($request->template_quotation_name)) {
                $query->where('template_quotation_name', 'LIKE', '%' . $request->template_quotation_name . '%');
            }
        } else {
            $query->where('is_template', false);
            $quotation_type = $request->get('quotation_type', ProjectQuotation::TYPE_PROJECT);
            $query->where('quotation_type', $quotation_type);
            if ($request_type == 'department' && $logged_user->isRole('Trưởng phòng')) {
                $query->whereIn('created_by', $logged_user->department_members)
                    ->where('status', '!=', ProjectQuotation::DANG_TAO);
            } else {
                if ($request_type == 'analysis' && $logged_user->can('Duyệt hiệu lực báo giá dự án')) {
                    $query->whereDoesntHave('project_analysis')
                        ->whereIn('created_by', $logged_user->department_members)
                        ->where('status', '!=', ProjectQuotation::DANG_TAO);
                } else {
                    if ($request_type == 'all') {
                        if ($logged_user->can('Xem tất cả báo giá')) {
                            if (!empty($request->company)) {
                                $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=',
                                    'employee_infos.id')
                                    ->where('company_id', $request->company)
                                    ->select(['e.id'])
                                    ->pluck('id')
                                    ->toArray();
                                $query->whereIn('created_by', $employees);
                            }
                        } else {
                            if ($logged_user->can('Xem báo giá công ty')) {
                                $query->whereIn('created_by', $logged_user->company_members);
                            } else {
                                if ($logged_user->can('Xem báo giá phòng')) {
                                    $department_ids = EmployeeManageDepartment::where('employee_id',
                                        $logged_user->id)->pluck('department_id')->toArray();
                                    $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=',
                                        'employee_infos.id')
                                        ->whereIn('department_id', $department_ids)
                                        ->select(['e.id'])
                                        ->pluck('id')
                                        ->toArray();
                                    $query->whereIn('created_by', $employee_ids)->whereIn('created_by',
                                        $logged_user->company_members);
                                } else {
                                    if ($logged_user->can('Xem báo giá bộ phận')) {
                                        $part_ids = EmployeeManagePart::where('employee_id',
                                            $logged_user->id)->pluck('part_id')->toArray();
                                        $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id',
                                            '=', 'employee_infos.id')
                                            ->whereIn('part_id', $part_ids)
                                            ->select(['e.id'])
                                            ->pluck('id')
                                            ->toArray();
                                        $query->whereIn('created_by', $employee_ids);
                                    } else {
                                        $query->where('status', '!=', 3)->where('created_by', '=', $logged_user->id);
                                    }
                                }
                            }
                        }
                        if (!empty($request->department)) {
                            $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=',
                                'employee_infos.id')
                                ->where('department_id', $request->department)
                                ->select(['e.id'])
                                ->pluck('id')
                                ->toArray();
                            $query->whereIn('created_by', $employee_ids);
                        }
                    } else {
                        if ($request_type == 'contract') {
                            $query->where('created_by', $logged_user->id)
                                ->where('status', 1);
                        } else {
                            if ($request_type == 'forApprover') {
                                $query->where(function ($q) use ($logged_user) {
                                    return $q->orWhere([
                                        'approver_id' => $logged_user->id,
                                        'valid_approver_id' => $logged_user->id,
                                    ])->whereIn('status', [ProjectQuotation::CHO_DUYET, ProjectQuotation::CHO_HIEU_LUC]);
                                });
                            } else {
                                $query->where('created_by', $logged_user->id);
                            }
                        }
                    }
                }
            }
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
            $ids = ProjectQuotationGroupProduct::where('product_name', 'like', '%' . $request->product . '%')
                ->orWhere('code', 'like', '%' . $request->product . '%')->pluck('project_quotation_id')->toArray();
            $query->whereIn('id', $ids);
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->updated_by)) {
            $query->where('updated_by', $request->updated_by);
        }

        if (!empty($request->approver_id)) {
            $query->where('approver_id', $request->approver_id);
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
