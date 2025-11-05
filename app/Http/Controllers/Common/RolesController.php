<?php

namespace App\Http\Controllers\Common;

use App\Model\Common\Company;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Model\Common\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\DataTables;
use Validator;
use App\Employee;
use Auth;
use \stdClass;
use Response;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;

class RolesController extends Controller
{
	protected $view = 'common.roles';
	public function index()
	{
		return view($this->view.'.index');
	}

	// Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $roles = Role::searchByFilter($request);

        return Datatables::of($roles)
			->editColumn('created_by', function ($role) {
                if($role->employee_create){
                    return $role->employee_create->fullname;
                }
			})
			->editColumn('name', function ($role) {
                if($role->display_name) return $role->display_name;
                else return $role->name;
            })
            ->editColumn('created_at', function ($role) {
                return \Carbon\Carbon::parse($role->created_at)->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($role) {
                if($role->employee_update){
                    return $role->employee_update->fullname;
                }
            })
            ->editColumn('updated_at', function ($role) {
                return \Carbon\Carbon::parse($role->updated_at)->format("d/m/Y");
            })
            ->addColumn('action', function ($role) {
				return '<a href="' . route('roleEdit',$role->id) .'" title="Sửa chức vụ" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
					'<a href="'. route('roleCreate') .'?copy='. $role->id .'" title="Sao chép chức vụ" class="btn btn-mini btn-info"><i class="fa fa-files-o"></i></a> '.
                    '<a href="' . route('roleDelete', $role->id) . '" title="Xóa chức vụ" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

	public function create()
	{
		$permissions = Permission::all();
		$companies = Company::getForSelect();
		return view($this->view.'.create', compact('permissions', 'companies'));
	}

	public function edit($id)
	{
		$role = Role::findOrFail($id);
		$company_ids = $role->companies()->pluck('companies.id')->toArray();
        $rolePermissions = [];
		foreach ($company_ids as $company_id) {
            $rolePermissions[$company_id] = $role->permissions()->where('company_id', $company_id)->pluck('id');
        }
		$permissions = Permission::all();
        $companies = Company::getForSelect();
		return view($this->view.'.edit', compact(['role', 'rolePermissions', 'permissions', 'companies', 'company_ids']));
	}

	public function store(Request $request)
	{
		$validate = Validator::make(
			$request->all(),
			[
				// 'name' => 'required|unique:roles',
                'name' => [
                    'required',
                    Rule::unique('roles', 'name')->where(function ($query) {
                        return $query->where('display_name', request('name'))->orWhere('name', request('name'));
                    }),
                    Rule::unique('roles', 'display_name')->where(function ($query) {
                        return $query->where('display_name', request('name'))->orWhere('name', request('name'));
                    }),
                ],
				'permissions' => 'required',
				'sort_order' => 'nullable|numeric'
			],
			[
				'name.required' => 'Tên chức vụ bắt buộc phải nhập',
				'name.unique' => 'Tên chức vụ đã tồn tại trên hệ thống',
				'permissions.required' => 'Quyền bắt buộc phải nhập',
				'permissions.array' => 'Quyền không hợp lệ',
				'permissions.min' => 'Cần chọn ít nhất một quyền',
				'sort_order.numeric' => 'Vị trí sắp xếp không hợp lệ'
			]
		);

		$json = new stdClass();

		if ($validate->fails()) {
			$json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo chức vụ thất bại!";
            return Response::json($json);
		}

		$role = new Role();
		$role->display_name = $request->name;
		if (empty($role->name)) $role->name = $request->name;
		$role->description = $request->description;
		$role->sort_order = $request->sort_order;
		$role->created_by = Auth::user()->id;
		$role->save();

        $role->companies()->sync($request->company_ids);

        // đồng bộ lại permissions theo từng công ty
        $company_permissions = $request->permissions;
        foreach ($company_permissions as $company_id => $permissions) {
            $role->syncPermissionsByCompany($company_id, $permissions);
        }

		$json->success = true;
		$json->message = "Tạo chức vụ thành công!";
		return Response::json($json);
	}

	public function update(Request $request, $id)
	{
		$validate = Validator::make(
			$request->all(),
			[
				// 'name' => 'required|unique:roles,name,'.$id,
				// 'name' => 'required|unique:roles,display_name,'.$id,
                'name' => [
                    'required',
                    Rule::unique('roles', 'name')->where(function ($query) use ($id) {
                        return $query->where('display_name', request('name'))->orWhere('name', request('name'));
                    })->ignore($id),
                    Rule::unique('roles', 'display_name')->where(function ($query) use ($id) {
                        return $query->where('display_name', request('name'))->orWhere('name', request('name'));
                    })->ignore($id),
                ],
				'permissions' => 'required',
				'sort_order' => 'nullable|numeric',
				'status' => 'required',
                'company_ids' => 'required|array',
                'company_ids.*' => 'required|exists:companies,id',
			],
			[
				'name.required' => 'Tên chức vụ bắt buộc phải nhập',
				'name.unique' => 'Tên chức vụ đã tồn tại trên hệ thống',
				'permissions.required' => 'Quyền bắt buộc phải nhập',
				'permissions.array' => 'Quyền không hợp lệ',
				'permissions.min' => 'Cần chọn ít nhất một quyền',
				'sort_order.numeric' => 'Vị trí sắp xếp không hợp lệ',
				'status.required' => 'Bắt buộc phải nhập',
			]
		);

		$json = new stdClass();

		if ($validate->fails()) {
			$json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa chức vụ thất bại!";
            return Response::json($json);
		}

		$role = Role::findOrFail($id);
		if ($request->status == 0 && !$role->canDelete()) {
			$json->success = false;
			$json->message = "Không thể khóa chức vụ này!";
			return Response::json($json);
		}
		$role->display_name = $request->name;
        if (empty($role->name)) $role->name = $request->name;
		$role->description = $request->description;
		$role->sort_order = $request->sort_order;
		$role->status = $request->status;
		$role->updated_by = Auth::user()->id;
		$role->updated_at = Carbon::now();
        $role->save();

        $role->companies()->sync($request->company_ids);

        // xóa hết các permissions của các công ty bị xóa khỏi role
        $company_ids = \DB::table('role_has_permissions')->where('role_id', $role->id)->pluck('company_id')->toArray();
        $delete_company = array_diff($company_ids, $request->company_ids);
        if ($delete_company) {
            \DB::table('role_has_permissions')->where('role_id', $role->id)->whereIn('company_id', $delete_company)->delete();
        }
        // đồng bộ lại permissions theo từng công ty
		$company_permissions = $request->permissions;
		foreach ($company_permissions as $company_id => $permissions) {
            $role->syncPermissionsByCompany($company_id, $permissions);
        }

		$json->success = true;
		$json->message = "Sửa chức vụ thành công!";
		return Response::json($json);
	}

	public function delete($id)
    {
		$role = Role::findOrFail($id);
		if (!$role->canDelete()) {
			$message = array(
				"message" => "Đã có nhân viên nhận chức vụ này!",
				"alert-type" => "warning"
			);
		} else {
			$role->delete();
			$message = array(
				"message" => "Xóa chức vụ thành công!",
				"alert-type" => "success"
			);
		}
        return redirect()->route('roleIndex')->with($message);
	}

	public function copy($id)
    {
        $role = Role::findOrFail($id);
		$company_ids = $role->companies()->pluck('companies.id')->toArray();
        $rolePermissions = [];
		foreach ($company_ids as $company_id) {
            $rolePermissions[$company_id] = $role->permissions()->where('company_id', $company_id)->pluck('id');
        }
		$permissions = Permission::all();
        $companies = Company::getForSelect();

        $json = new stdClass();
        $json->role = $role;
        $json->rolePermissions = $rolePermissions;
        $json->permissions = $permissions;
        $json->companies = $companies;
        $json->company_ids = $company_ids;
        $json->success = true;
		$json->message = "Sửa chức vụ thành công!";
		return Response::json($json);


        // $role = Role::findOrFail($id);
		// $newRole = $role->replicate();
		// $newRole->syncPermissions($role->permissions);
		// $index = 1;
		// while (Role::where('name', '=', $role->name." ".$index)->exists()) {
		// 	$index++;
		// }
		// $newRole->name = $role->name." ".$index;
		// $newRole->display_name = $role->name." ".$index;
		// $newRole->save();
        // $message = array(
        //     "message" => "Sao chép chức vụ thành công!",
        //     "alert-type" => "success"
		// );

        // return redirect()->route('roleEdit', ['id' => $newRole->id])->with($message);
	}

	// Xuất Excel
    public function exportExcel() {
        return (new FastExcel(Role::all()))->download('roles.xlsx', function ($role) {
            return [
                'ID' => $role->id,
                'Tên chức vụ' => $role->display_name,
                'Trạng thái' => $role->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
		return (new FastExcel(Role::all()))->download('roles.csv', function ($role) {
            return [
                'ID' => $role->id,
                'Tên chức vụ' => $role->display_name,
                'Trạng thái' => $role->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $roles = Role::all();
        $pdf = PDF::loadView($this->view.'.pdf', compact('roles'));
        return $pdf->download('roles.pdf');
    }
}
