<?php

namespace App\Http\Controllers\Sale\ProductInfo;

use App\Model\ProductInfo\PIAttribute;
use App\Model\ProductInfo\PIGroup;
use App\Model\ProductInfo\PIProductGroupClassify;
use App\Product;
use App\Model\Product\AttributeGroup;
use App\Model\Product\Attribute;
use Illuminate\Http\Request;
use App\Model\Product\Group;
use Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use \stdClass;
use Response;
use Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\ExcelImports\GroupsImport;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\ProductGroupClassify;
use App\Http\Controllers\Controller;

class GroupsController extends Controller
{
//    Gọi form tạo nhóm
    public function create()
    {
        $attributes = PIAttribute::where('status', 1)->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();

        return view('sale.product_infos.groups.create', compact(['attributes', 'scopes', 'chapters', 'job_groups', 'clusters']));
    }

//Lấy danh sách nhóm hàng hóa
    public function index()
    {
        $groups = PIGroup::orderBy('created_at', 'DESC')->get();

        return view('sale.product_infos.groups.list', compact('groups'));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $groups = PIGroup::searchByFilter($request);

        return Datatables::of($groups)
            ->editColumn('updated_at', function ($group) {
                return \Carbon\Carbon::parse($group->updated_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($group) {
                if($group->employee){
                    return $group->employee->fullname;
                }
            })
            ->editColumn('group_attributes', function ($group) {
                if (!$group->group_attributes) return '';
                $result = [];
                foreach ($group->group_attributes as $attr) {
                    array_push($result, $attr->name);
                }
                return join("; ", $result);
            })
            ->addColumn('action', function ($group) {
                return '<a href="'. route('pi-groups.groupEdit', $group->id) .'"title="Sửa nhóm hàng hóa" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('pi-groups.groupDelete', $group->id) .'"title="Xóa nhóm hàng hóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(PIGroup::all()))->download('pi-groups.xlsx', function ($group) {
            return [
                'ID' => $group->id,
                'Tên nhóm' => $group->name,
                'Vị trí' => $group->sort_order,
                'Trạng thái' => $group->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> \Carbon\Carbon::parse($group->created_at)->format("d/m/Y"),
                'Người tạo'=> $group->created_by ? $group->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
        return (new FastExcel(PIGroup::all()))->download('pi-groups.csv', function ($group) {
            return [
                'ID' => $group->id,
                'Tên nhóm' => $group->name,
                'Vị trí' => $group->sort_order,
                'Trạng thái' => $group->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> \Carbon\Carbon::parse($group->created_at)->format("d/m/Y"),
                'Người tạo'=> $group->created_by ? $group->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $groups = PIGroup::all();
        $pdf = PDF::loadView('catalogs.groups.pdf', compact('groups'));
        return $pdf->download('pi-groups.pdf');
    }

// Hàm tạo mới 1 nhóm hàng hóa
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:pi_groups|max:128',
                'ingredient' => 'max:255',
                'warning' => 'max:255',
                'user_manual' => 'max:255',
                'status' => 'required',
                'rate_liquidation' => 'nullable|numeric|between:0,100',
                'vat_percent' => 'nullable|numeric|between:0,100',
                'long_stock_days' => 'nullable|numeric|min:0',
                'group_attributes' => 'nullable|array',
                'group_attributes.*' => 'exists:pi_attributes,id',
            ],
            [
                'name.required' => 'Tên nhóm bắt buộc phải nhập',
                'name.unique' => 'Tên nhóm đã tồn tại trên hệ thống',
                'name.max' => 'Tên nhóm chỉ nhập tối đa 128 ký tự',
                'ingredient.max' => 'Nhập tối đa 255 ký tự',
                'warning.max' => 'Tên nhóm chỉ nhập tối đa 128 ký tự',
                'user_manual.max' => 'Tên nhóm chỉ nhập tối đa 128 ký tự',
                'status.required' => 'Trạng thái bắt buộc phải nhập',
                'rate_liquidation.between' => 'Vui lòng nhập giá trị trong khoảng từ 0 đến 100',
                'vat_percent.between' => 'Vui lòng nhập giá trị trong khoảng từ 0 đến 100',
                'long_stock_days.min' => 'Không được nhập số âm',
                // 'group_attributes.required' => 'Bắt buộc phải chọn',
                'group_attributes.*.exists' => 'Không tồn tại trên hệ thống',
                'classify.required' => 'Bắt buộc phải chọn',
                'classify.min' => 'Bắt buộc phải chọn',
                'classify.*.scope_id.required' => 'Bắt buộc phải chọn',
                'classify.*.chapter_id.required' => 'Bắt buộc phải chọn',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo nhóm thất bại!";
            return Response::json($json);
        }

        $group = new PIGroup();
        $group->name = $request->name;
        $group->position = $request->position;
        $group->status = $request->status;
        $group->barcode_template_type = $request->barcode_template_type ? $request->barcode_template_type : 1;
        $group->ingredient = $request->ingredient;
        $group->warning = $request->warning;
        $group->user_manual = $request->user_manual;
        $group->can_retail = $request->can_retail == "true";
        $group->must_serial = $request->must_serial == "true";
        $group->long_stock_days = $request->long_stock_days;
        $group->rate_liquidation = $request->get('rate_liquidation') ? floatval($request->get('rate_liquidation')) : null;
        $group->vat_percent = $request->vat_percent ?: 10;
        $group->save();
        $group->group_attributes()->sync($request->group_attributes);

        $json->success = true;
        $json->message = "Tạo nhóm thành công!";
        return Response::json($json);
    }

//    Hàm gọi form sửa Nhóm hàng hóa
    public function edit($id)
    {
        $group = PIGroup::where('id', $id)->with(['group_attributes'])->firstOrFail();
        $attributes = PIAttribute::where('status', 1)->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $classify = PIProductGroupClassify::where('group_id', $id)->get();

        return view('sale.product_infos.groups.edit', compact(['group', 'attributes', 'scopes', 'chapters', 'job_groups', 'clusters', 'classify']));
    }

//    Hàm Update sửa Nhóm hàng hóa
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:128',
                    Rule::unique('pi_groups')->ignore($id),
                ],
                'status' => 'required',
                'ingredient' => 'max:255',
                'warning' => 'max:255',
                'user_manual' => 'max:255',
                'rate_liquidation' => 'nullable|numeric|between:0,100',
                'vat_percent' => 'nullable|numeric|between:0,100',
                'long_stock_days' => 'nullable|numeric|min:0',
                'group_attributes' => 'nullable|array',
                'group_attributes.*' => 'exists:pi_attributes,id',
            ],
            [
                'name.required' => 'Tên nhóm bắt buộc phải nhập',
                'name.unique' => 'Tên nhóm đã tồn tại trên hệ thống',
                'name.max' => 'Tên nhóm chỉ nhập tối đa 128 ký tự',
                'ingredient.max' => 'Tên nhóm chỉ nhập tối đa 255 ký tự',
                'warning.max' => 'Tên nhóm chỉ nhập tối đa 128 ký tự',
                'user_manual.max' => 'Tên nhóm chỉ nhập tối đa 128 ký tự',
                'status.required' => 'Trạng thái bắt buộc phải nhập',
                'rate_liquidation.between' => 'Vui lòng nhập giá trị trong khoảng từ 0 đến 100',
                'vat_percent.between' => 'Vui lòng nhập giá trị trong khoảng từ 0 đến 100',
                'long_stock_days.min' => 'Không được nhập số âm',
                // 'group_attributes.required' => 'Bắt buộc phải chọn',
                'group_attributes.*.exists' => 'Không tồn tại trên hệ thống',
                'classify.required' => 'Bắt buộc phải chọn',
                'classify.min' => 'Bắt buộc phải chọn',
                'classify.*.scope_id.required' => 'Bắt buộc phải chọn',
                'classify.*.chapter_id.required' => 'Bắt buộc phải chọn',
            ]
        );
        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa nhóm thất bại!";
            return Response::json($json);
		}

        $group = PIGroup::findOrFail($id);

        $group->name = $request->name;
        $group->position = $request->position;
        $group->status = $request->status;
        $group->can_retail = $request->can_retail == "true";
        $group->must_serial = $request->must_serial == "true";
        $group->barcode_template_type = $request->barcode_template_type ? $request->barcode_template_type : 1;
        $group->ingredient = $request->ingredient;
        $group->warning = $request->warning;
        $group->user_manual = $request->user_manual;
        $group->long_stock_days = $request->long_stock_days;
        $group->rate_liquidation = $request->get('rate_liquidation') ? floatval($request->get('rate_liquidation')) : null;
        $group->vat_percent = $request->vat_percent ?: 10;
        $group->save();

        $group->group_attributes()->sync($request->group_attributes);

        $json->success = true;
        $json->message = "Sửa nhóm thành công!";
        return Response::json($json);
    }

//    Hàm xóa nhóm sản phẩm
    public function delete($id)
    {
        $group = PIGroup::findOrFail($id);

        if ($group->canDelete()) {
            $group->status = 0;
            $group->save();
            $message = array(
                "message" => "Xóa Nhóm hàng hóa thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Nhóm hàng hóa này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('pi-groups.groupIndex')->with($message);
    }

    // Tạo nhanh nhóm sản phẩm
    public function fastStore(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('pi_groups')
                ],
            ],
            [
                'name.required' => 'Tên nhóm bắt buộc phải nhập',
                'name.unique' => 'Tên nhóm đã tồn tại trên hệ thống',
                'name.max' => 'Tên nhóm chỉ nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo nhóm thất bại!";
            return Response::json($json);
        }

        $group = new PIGroup();

        $group->name = $request->name;
        $group->position = 1;
        $group->status = 1;
        $group->created_by = Auth::user()->id;
        $group->save();

        $json->success = true;
        $json->message = "Tạo nhóm thành công!";
        $json->data = $group;

        return Response::json($json);
    }

    // Import Excel
	public function importExcel(Request $request) {
		$validate = Validator::make(
			$request->all(),
			[
                'file' => 'required|file|mimes:xlsx,xls',
			],
			[
				'file.required' => 'Không được để trống',
				'file.file' => 'Không hợp lệ',
				'file.mimes' => 'Không hợp lệ',
			]
		);

		$json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
			$import = new GroupsImport;
			Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount(),
            ];
            $json->message = "Import thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
	}
}
