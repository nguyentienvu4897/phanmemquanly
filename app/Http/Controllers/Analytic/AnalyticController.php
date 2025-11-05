<?php

namespace App\Http\Controllers\Analytic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Model\Common\Department;
use App\Model\Sale\CustomerGroup;
use App\Model\Product\Group;
use App\Model\Product\Category;
use App\Model\Sale\Customer;

class AnalyticController extends Controller
{
    //Danh sách các loại báo cáo
    public function index() {
        return view('analytics.list');
    }

    // Báo cáo doanh thu theo khách hàng
    public function revenueByCustomer() {
        $groups = CustomerGroup::select(['id', 'name'])->get();
        return view('analytics.revenue_by_customer', compact(['groups']));
    }

    // Báo cáo doanh thu theo nhân viên
    public function revenueByEmployee() {
        $departments = Department::select(['id', 'name'])
            ->with(['members' => function($query) {
                $query->select(['id', 'department_id', 'fullname'])
                    ->with(['account' => function($q) {
                        $q->select(['id', 'employee_info_id']);
                    }]);
            }])
            ->orderBy('name', 'ASC')
            ->get();
        $roles = Role::select(['id', 'name'])->orderBy('sort_order', 'DESC')->get();
        return view('analytics.revenue_by_employee', compact(['departments', 'roles']));
    }

    // Báo cáo doanh thu theo hàng hóa
    public function revenueByProduct() {
        $groups = Group::select(['id', 'name'])->get();
        $data = Category::getAll();
		$categories = Category::recursiveSelectOption($data);
        return view('analytics.revenue_by_product', compact(['categories', 'groups']));
    }
}
