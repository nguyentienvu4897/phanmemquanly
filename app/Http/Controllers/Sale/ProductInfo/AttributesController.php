<?php
namespace App\Http\Controllers\Sale\ProductInfo;

use App\Model\Product\Unittech;
use App\Model\ProductInfo\PIAttribute;
use App\Model\ProductInfo\PIAttributeGroup;
use App\Model\ProductInfo\PIGroup;
use Illuminate\Http\Request;
use Response;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Model\Product\Attribute;
use App\Model\Product\Group;
use App\Model\Product\AttributeGroup;
use Validator;
use \stdClass;
use Auth;
use PDF;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\ExcelImports\AttributesImport;
use App\Http\Controllers\Controller;

class AttributesController extends Controller {
    public function index()
    {
        return view('sale.product_infos.attributes.list');
    }

    public function getByGroupId($groupId) {
        $groupIds = PIAttributeGroup::where('group_id', $groupId)->pluck('attribute_id');
        $attributes = PIAttribute::whereIn('id', $groupIds) -> get();

        return Response::json(array("attributes" => $attributes));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$attributes = PIAttribute::searchByFilter($request);

        return Datatables::of($attributes)
            ->editColumn('groups', function ($attribute) {
                $result = '<div class="d-flex flex-wrap">';
                foreach($attribute->groups as $group) {
                    $result = $result.'<div class="bg-default group">'.$group->name.'</div>';
                }
                return $result.'</div>';
            })
            ->editColumn('updated_at', function ($attribute) {
                return $attribute->updated_at->format("d/m/Y");
            })
            ->editColumn('created_by', function ($attribute) {
                return $attribute->employee->fullname;
            })
            ->addColumn('action', function ($attribute) {
                return '<a href="'. route('pi-attributes.attributeEdit', $attribute->id) .'" title="Sửa thuộc tính" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('pi-attributes.attributeDelete', $attribute->id) .'" title="Xóa thuộc tính" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->rawColumns(['groups', 'action'])
            ->addIndexColumn()
            ->make(true);
	}

	// Xuất Excel
    public function exportExcel() {
        return (new FastExcel(PIAttribute::all()))->download('pi-attributes.xlsx', function ($attribute) {
            return [
                'ID' => $attribute->id,
                'Tên thuộc tính' => $attribute->name,
                'Trạng thái' => $attribute->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> $attribute->created_at->format("d/m/Y"),
                'Người tạo'=> $attribute->created_by ? $attribute->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
		return (new FastExcel(PIAttribute::all()))->download('pi-attributes.csv', function ($attribute) {
            return [
                'ID' => $attribute->id,
                'Tên thuộc tính' => $attribute->name,
                'Trạng thái' => $attribute->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> $attribute->created_at->format("d/m/Y"),
                'Người tạo'=> $attribute->created_by ? $attribute->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $attributes = PIAttribute::all();
        $pdf = PDF::loadView('catalogs.attributes.pdf', compact('attributes'));
        return $pdf->download('attributes.pdf');
    }

    public function create() {
        $groups = PIGroup::where('status', 1)->get();
        return view('sale.product_infos.attributes.create', compact('groups'));
    }

    public function edit($id)
	{
        $attribute = PIAttribute::where('id', $id)->with('groups')->firstOrFail();
        $groups = PIGroup::where('status', 1)->get();

		return view('sale.product_infos.attributes.edit', compact(['attribute', 'groups']));
	}

	public function store(Request $request)
	{
		$validate = Validator::make(
			$request->all(),
			[
                'name' => 'required|unique:pi_attributes',
                'groups' => 'nullable|array',
                'groups.*' => 'exists:pi_groups,id',
                'status' => 'required|numeric|in:0,1'
			],
			[
				'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                // 'groups.required' => 'Bắt buộc phải chọn',
                'groups.*.exists' => 'Không tồn tại trên hệ thống',
                'status.required' => 'Bắt buộc phải chọn',
                'status.numeric' => 'Không hợp lệ',
                'status.in' => 'Không hợp lệ'
			]
		);

		if ($validate->fails()) {
			$notificationMsg = array(
				"message" => "Tạo thuộc tính thất bại!",
				"alert-type" => "warning"
			);
			return back()
				->withErrors($validate)
				->with($notificationMsg)
				->withInput();
        }

        DB::beginTransaction();
        try {
            $attribute = PIAttribute::create([
                'name' => $request->name,
                'status' => $request->status,
                'is_filter' => 0
            ]);

            $attribute->groups()->sync($request->groups);

            DB::commit();

            $notificationMsg = array(
                "message" => "Tạo thuộc tính thành công!",
                "alert-type" => "success"
            );
            return redirect()->route('pi-attributes.attributeIndex')->with($notificationMsg);

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

	public function update(Request $request, $id)
	{
		$validate = Validator::make(
			$request->all(),
			[
                'name' => 'required|unique:pi_attributes,name,'.$id,
                'groups' => 'nullable|array',
                'groups.*' => 'exists:pi_groups,id',
                'status' => 'required|numeric|in:0,1'
			],
			[
				'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                // 'groups.required' => 'Bắt buộc phải chọn',
                'groups.*.exists' => 'Không tồn tại trên hệ thống',
                'status.required' => 'Bắt buộc phải chọn',
                'status.numeric' => 'Không hợp lệ',
                'status.in' => 'Không hợp lệ'
			]
		);

		if ($validate->fails()) {
			$notificationMsg = array(
				"message" => "Cập nhật thất bại!",
				"alert-type" => "warning"
			);
			return back()
				->withErrors($validate)
				->with($notificationMsg)
				->withInput();
		}

        $attribute = PIAttribute::findOrFail($id);
        $attribute->name = $request->name;
        $attribute->status = $request->status;
        $attribute->save();

        $attribute->groups()->sync($request->groups);

		$notificationMsg = array(
			"message" => "Cập nhật thành công!",
			"alert-type" => "success"
		);

		return redirect()->route('pi-attributes.attributeIndex')->with($notificationMsg);
	}

	public function delete($id)
    {
        $attribute = PIAttribute::findOrFail($id);

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        if($attribute->canDelete()) {
            $attribute->delete();
        } else {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('pi-attributes.attributeIndex')->with($message);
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
			$import = new AttributesImport;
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
