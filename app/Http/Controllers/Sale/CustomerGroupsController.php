<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Sale\CustomerGroup;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;

class CustomerGroupsController extends Controller
{
    //Lấy danh sách nhóm khách hàng
    public function index()
    {
        return view('sale.customer_groups.index');
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $customer_groups = CustomerGroup::query();

        if (empty($request->get('order'))) {
            $customer_groups = $customer_groups->orderBy('created_at', 'DESC');
        }

        return Datatables::of($customer_groups)
            ->addColumn('action', function ($customer_group) {
                return '<a href="javascript:void(0)" title="Sửa nhóm khách hàng" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('customerGroupDelete', $customer_group->id) .'" title="Xóa nhóm khách hàng" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('updated_by', function ($customer_group) {
                if ($customer_group->employee) return $customer_group->employee->fullname;
                else return 'Admin';
            })
            ->make(true);
    }

    // Hàm tạo mới 1 nhóm khách hàng
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:180',
                    Rule::unique('customer_groups')
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 180 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo nhóm khách hàng thất bại!";
            return Response::json($json);
        }

        $customer_group = new CustomerGroup();

        $customer_group->name = $request->name;
		$customer_group->no_require_vat = $request->no_require_vat == "on";
        $customer_group->status = 1;
        $customer_group->save();

        $json->success = true;
        $json->message = "Tạo nhóm khách hàng thành công!";
        $json->data = $customer_group;

        return Response::json($json);
    }

    //    Hàm Update sửa nhóm khách hàng
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:180',
                    Rule::unique('customer_groups')->ignore($id),
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 180 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Cập nhật nhóm khách hàng thất bại!";
            return Response::json($json);
        }

        $customer_group = CustomerGroup::findOrFail($id);

        $customer_group->name = $request->name;
		$customer_group->no_require_vat = $request->no_require_vat == "on";
        $customer_group->status = $request->status;
        $customer_group->save();

        $json->success = true;
        $json->message = "Cập nhật nhóm khách hàng thành công!";

        return Response::json($json);
    }

    //    Hàm xóa nhóm khách hàng
    public function delete($id)
    {
        $customer_group = CustomerGroup::findOrFail($id);

        $customer_group->status = 0;
        $customer_group->save();

        $message = array(
            "message" => "Xóa nhóm khách hàng thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('customerGroupIndex')->with($message);
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(CustomerGroup::all()))->download('groups.xlsx', function ($group) {
            return [
                'ID' => $group->id,
                'Tên nhóm' => $group->name,
                'Trạng thái' => $group->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
		return (new FastExcel(CustomerGroup::all()))->download('groups.csv', function ($group) {
            return [
                'ID' => $group->id,
                'Tên nhóm' => $group->name,
                'Trạng thái' => $group->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $groups = CustomerGroup::all();
        $pdf = PDF::loadView('sale.customer_groups.pdf', compact('groups'));
        return $pdf->download('groups.pdf');
    }
}
