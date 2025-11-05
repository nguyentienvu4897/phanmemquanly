<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Model\Product\Category;
use App\Model\Product\ProductCategory;
use Validator;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use Response;
use stdClass;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\ExcelImports\CategoriesImport;
use App\Http\Controllers\Controller;

class CategoriesController extends Controller
{
    public function index()
	{
		return view('catalogs.categories.index');
	}

	// Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$categories = Category::select([
			'id',
			'name',
			'status',
			'created_at',
			'updated_at',
			'created_by',
			'updated_by',
			'parent_id'
		])->with([
			'employee_create',
			'employee_update',
			'parent' => function($query) {
				$query->with('parent');
			}
		]);

		if (empty($request->get('order'))) {
            $categories = $categories->orderBy('created_at', 'DESC');
        }

		return Datatables::of($categories)
					->addColumn('lv_1', function ($category) {
						if ($category->parent && $category->parent->parent) return $category->parent->parent->name;
						if ($category->parent) return $category->parent->name;
						return '';
					}, 2)
					->addColumn('lv_2', function ($category) {
						if ($category->parent && $category->parent->parent) return $category->parent->name;
						return '';
					}, 3)
					->editColumn('updated_at', function ($category) {
						return $category->created_at->format("d/m/Y");
					})
					->editColumn('created_by', function ($category) {
						if($category->employee){
							return $category->employee->fullname;
						} else {
							return 'Admin';
						}
					})
					->addColumn('action', function ($category) {
						return '<a href="'. route('categoryEdit', $category->id) .'"title="Sửa danh mục" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
							'<a href="'. route('categoryDelete', $category->id) .'"title="Xóa danh mục" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
					})
					->addIndexColumn()
					->make(true);
	}

	// Xuất Excel
    public function exportExcel() {
        return (new FastExcel(Category::all()))->download('categories.xlsx', function ($category) {
            return [
                'ID' => $category->id,
                'Tên danh mục' => $category->name,
                'Vị trí' => $category->position,
                'Trạng thái' => $category->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> $category->created_at->format("d/m/Y"),
                'Người tạo'=> $category->created_by ? $category->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
		return (new FastExcel(Category::all()))->download('categories.csv', function ($category) {
            return [
                'ID' => $category->id,
                'Tên danh mục' => $category->name,
                'Vị trí' => $category->position,
                'Trạng thái' => $category->status == 0 ? 'Khóa' : 'Hoạt động',
                'Ngày tạo'=> $category->created_at->format("d/m/Y"),
                'Người tạo'=> $category->created_by ? $category->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $categories = Category::all();
        $pdf = PDF::loadView('catalogs.categories.pdf', compact('categories'));
        return $pdf->download('categories.pdf');
    }

	public function create()
	{
		$data = Category::getAll();
		$categories = Category::recursiveSelectOption($data, []);
		return view('catalogs.categories.create', compact('categories'));
	}

	public function edit($id)
	{
		$category = Category::findOrFail($id);
		$data = Category::getAll($id);
		$categories = Category::recursiveSelectOption($data, [$category->parent_id]);
		return view('catalogs.categories.edit', compact(['category', 'categories']));
	}

	public function store(Request $request)
	{
		$validate = Validator::make(
			$request->all(),
			[
                'name' => 'required|uniqueCategory',
                'parent_id' => 'nullable|exists:categories,id',
                'position' => 'nullable|numeric',
                'status' => 'nullable|numeric|in:0,1'
			],
			[
				'name.required' => 'Bắt buộc phải nhập',
                // 'name.unique' => 'Đã tồn tại trên hệ thống',
                'parent_id.exists' => 'Danh mục cha không tồn tại',
                'position.numeric' => 'Không hợp lệ',
                'status.numeric' => 'Không hợp lệ',
                'status.in' => 'Không hợp lệ'
			]
		);

		if ($validate->fails()) {
			$notificationMsg = array(
				"message" => "Tạo danh mục thất bại!",
				"alert-type" => "warning"
			);
			return back()
				->withErrors($validate)
				->with($notificationMsg)
				->withInput();
		}

		$category = new Category();

		$category->name = $request->name;
		$category->parent_id = $request->parent_id;
		$category->position = $request->position;
		$category->status = $request->status;

		$category->save();

		$notificationMsg = array(
			"message" => "Tạo danh mục thành công!",
			"alert-type" => "success"
		);
		return redirect()->route('categoryIndex')->with($notificationMsg);
	}

	public function update(Request $request, $id)
	{
		$validate = Validator::make(
			$request->all(),
			[
                'name' => 'required|uniqueCategory:'.$id,
                'parent_id' => 'nullable|exists:categories,id',
                'position' => 'nullable|numeric',
                'status' => 'nullable|numeric|in:0,1'
			],
			[
				'name.required' => 'Bắt buộc phải nhập',
                // 'name.unique' => 'Đã tồn tại trên hệ thống',
                'parent_id.exists' => 'Danh mục cha không tồn tại',
                'position.numeric' => 'Không hợp lệ',
                'status.numeric' => 'Không hợp lệệ',
                'status.in' => 'Không hợp lệ'
			]
		);

		if ($validate->fails()) {
			$notificationMsg = array(
				"message" => "Cập nhật danh mục thất bại!",
				"alert-type" => "warning"
			);
			return back()
				->withErrors($validate)
				->with($notificationMsg)
				->withInput();
		}

		$category = Category::findOrFail($id);

        $category->name = $request->name;
        $category->parent_id = $request->parent_id;
        $category->position = $request->position;
		$category->status = $request->status;

        $category->save();

		$notificationMsg = array(
			"message" => "Cập nhật danh mục thành công!",
			"alert-type" => "success"
		);
		return redirect()->route('categoryIndex')->with($notificationMsg);
	}

	public function delete($id)
    {
		$category = Category::findOrFail($id);

        if ($category->canDelete()) {
        	$category->delete();
            $message = array(
				"message" => "Xóa danh mục thành công!",
				"alert-type" => "success"
			);
        } else {
			$message = array(
                "message" => "Danh mục này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }
        // $category->delete();

        return redirect()->route('categoryIndex')->with($message);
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
			$import = new CategoriesImport;
			Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount(),
                'invalid' => $import->getInvalidCount(),
                'invalid_rows' => $import->getInvalidRows(),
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

	public function getChildren(Request $request)
	{
		$json = new stdClass();
		$select = ['id', 'name', 'parent_id', 'status'];
		$with = [
			'children' => function($query) {
				$query->select(['id', 'parent_id']);
			}
		];
		if (!empty($request->parent_id)) $categories = Category::where('parent_id', $request->parent_id)->with($with)->select($select)->orderBy('name', 'ASC')->get();
		else $categories = Category::where('parent_id', NULL)->with($with)->select($select)->orderBy('name', 'ASC')->get();

		$json->success = true;
		$json->data = $categories;
		return Response::json($json);
	}

	public function search(Request $request) {
		$json = new stdClass();
		$json->success = true;
		if (empty($request->name)) {
			$json->data = [];
			return Response::json($json);
		}

		$categories = Category::where('name', 'LIKE', '%'.$request->name.'%')->select(['id', 'name'])->orderBy('name', 'ASC')->get();
		$json->data = $categories;
		return Response::json($json);
	}
}
