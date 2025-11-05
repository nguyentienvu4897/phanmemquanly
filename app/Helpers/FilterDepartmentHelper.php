<?php

namespace App\Helpers;

use App\Contract;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FilterDepartmentHelper
{

    const ROLE_GENERAL_DIRECTOR = 'Tổng giám đốc'; // Xem tất cả các phiếu
    const ROLE_DIRECTOR = 'Giám đốc'; // Xem phiếu của công ty
    const ROLE_MANAGER = 'Trưởng phòng'; // Xem phiếu của phòng ban

    /**
     * @param $query
     * @param Request $request
     * @param bool $filter_employee_created_request
     * @return mixed
     */
    public static function applyFilterWithCreatedBy($query, $request, $filter_employee_created_request = true)
    {
        $user = Auth::user();

        if ($user->can('Xem tất cả phiếu')) {
        } elseif ($user->can('Xem tất cả phiếu của công ty')) {
            $query->where('company_id', $user->info->company_id);
        } elseif ($user->can('Xem tất cả phiếu của phòng ban')) {
            if ($filter_employee_created_request) {
                $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', $user->id)
                ->pluck('department_id')
                ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else {
                $query->whereIn('created_by', $user->department_members);
            }
        } else {
            $query->where('created_by', $user->id);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->part)) {
            $query->whereHas('employee.info', function ($sql) use ($request) {
                $sql->where('part_id', $request->part);
            });
        }
        // Chỉ lấy phiếu đang tạo của User hiện tại
        $query->where(function ($q) {
            $q->where('created_by', Auth::user()->id)
                ->orWhere('status','!=',3);
        });
    }

    /**
     * @param $query
     * @param Request $request
     * @return mixed
     */
    public static function applyFilterWidthCreatedByOrRequested($query, $request)
    {
        if (Auth::user()->can('Xem tất cả phiếu')) {
        } elseif (Auth::user()->can('Xem tất cả phiếu của công ty')) {
            $query->where('company_id', Auth::user()->info->company_id);
        } elseif (Auth::user()->can('Xem tất cả phiếu của phòng ban')) {
            $query->where('department_id', Auth::user()->info->department_id);
        } else {
            $query->where('created_by', Auth::user()->id);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->part)) {
            $query->where('part_id', $request->part);
        }

        if (!empty($request->member)) {
            $query->where('created_by', $request->member);
        }

        if (!empty($request->employee_created_request)) {
            $query->where('employee_created_request_id', $request->employee_created_request);
        }
    }

    /**
     * @param $query
     * @param $request
     * @param $corporationPermission
     * @param $companyPermission
     * @return mixed
     */
    public static function applyFilterCorporationCompanyPermission($query, $request, $corporationPermission, $companyPermission)
    {
        $user = Auth::user();

        if ($user->can($corporationPermission)) {

        } elseif ($user->can($companyPermission)) {
            $query->where('company_id', $user->info->company_id);
        } else {
            $query->where('created_by', $user->id);
        }

        if (!empty($request->companies)) {
            $query->whereIn('company_id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query->whereIn('department_id', $request->departments);
        }

        if (!empty($request->parts) && !in_array('not_in_part', $request->parts)) {
            $query->whereIn('part_id', $request->parts);
        }

        if (!empty($request->employees)) {
            $query->whereIn('contract_created_by', $request->employees);
        }
    }

    /**
     * @param $model
     * @param $parent
     */
    public static function saveInfo($model, $parent)
    {
        $model->employee_created_request_id = $parent->employee_created_request_id ?? $parent->created_by;
        $model->company_id = $parent->company_id;
        $model->department_id = $parent->department_id;
        $model->part_id = $parent->part_id;
        $model->save();
    }
}
