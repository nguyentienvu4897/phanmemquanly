<?php

namespace App\Http\Controllers\Common;

use App\ExcelExports\HamletExcel;
use App\ExcelImports\HamletsImport;
use Illuminate\Http\Request;
use Response;
use App\Model\Common\Hamlet;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\District;
use App\Model\Common\Ward;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use App\Model\Common\ReportTemplate;
use Maatwebsite\Excel\Facades\Excel;

class HamletsController extends Controller
{
    //Lấy danh sách Thôn/Ấp
    public function index()
    {
        $nations = Nation::select(['id', 'name'])->get();
        return view('common.hamlets.index', compact(['nations']));
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $hamlets = Hamlet::searchByFilter($request);

        $hamlets = $hamlets->select([
            'id',
            'name',
            'ward_id',
            'status',
        ]);

        return Datatables::of($hamlets)
            ->editColumn('ward_name', function ($hamlet) {
                return $hamlet->ward->name;
            })
            ->editColumn('district_name', function ($hamlet) {
                return $hamlet->ward->district->name;
            })
            ->editColumn('province_name', function ($hamlet) {
                return $hamlet->ward->district->province->name;
            })
            ->editColumn('nation_name', function ($hamlet) {
                return $hamlet->ward->district->province->nation->name;
            })
            ->editColumn('status', function ($hamlet) {
                if ($hamlet->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                } else {
                    return '<span class="bg-danger status-span">Khóa</span>';
                }
            })
            ->addColumn('action', function ($hamlet) {
                return '<a href="javascript:void(0)" title="Sửa Thôn/Ấp" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('hamletDelete', $hamlet->id) .'" title="Xóa Thôn/Ấp" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addColumn('ward_value', function ($hamlet) {
                return $hamlet->ward_id;
            })
            ->addColumn('status_value', function ($hamlet) {
                return $hamlet->status;
            })
            ->rawColumns(['status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    // Hàm tạo mới 1 Thôn/Ấp
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'nation_id' => 'required',
                'province_id' => 'required',
                'district_id' => 'required',
                'ward' => 'required',
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('hamlets')->where(function ($query) use ($request) {
                        return $query->where('ward_id', $request->ward);
                    }),
                ],
            ],
            [
                'name.required' => 'Tên Thôn/Ấp bắt buộc phải nhập',
                'name.unique' => 'Tên Thôn/Ấp đã tồn tại trên hệ thống',
                'name.max' => 'Tên Thôn/Ấp chỉ nhập tối đa 255 ký tự',
                'nation_id.required' => 'Chưa chọn Quốc gia',
                'province_id.required' => 'Chưa chọn Tỉnh/Thành phố',
                'district_id.required' => 'Chưa chọn Quận/Huyện/Thị xã',
                'ward.required' => 'Chưa chọn Xã/Phường',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo Thôn/Ấp thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $hamlet = new Hamlet();

            $hamlet->name = $request->name;
            $hamlet->ward_id = $request->ward;
            $hamlet->status = 1;
            $hamlet->created_by = Auth::user()->id;
            $hamlet->save();
            DB::commit();

            $json->success = true;
            $json->message = "Tạo Thôn/Ấp thành công!";
            $json->data = $hamlet;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm Update sửa Thôn/Ấp
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'nation_id' => 'required',
                'province_id' => 'required',
                'district_id' => 'required',
                'ward_value' => 'required',
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('hamlets')->where(function ($query) use ($request) {
                        return $query->where('ward_id', $request->ward_value);
                    })->ignore($id),
                ],
            ],
            [
                'name.required' => 'Tên Thôn/Ấp bắt buộc phải nhập',
                'name.unique' => 'Tên Thôn/Ấp đã tồn tại trên hệ thống',
                'name.max' => 'Tên Thôn/Ấp chỉ nhập tối đa 255 ký tự',
                'nation_id.required' => 'Chưa chọn Quốc gia',
                'province_id.required' => 'Chưa chọn Tỉnh/Thành phố',
                'district_id.required' => 'Chưa chọn Quận/Huyện/Thị xã',
                'ward_value.required' => 'Chưa chọn Xã/Phường',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa Thôn/Ấp thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $hamlet = Hamlet::findOrFail($id);
            $hamlet->name = $request->name;
            $hamlet->ward_id = $request->ward_value;
            $hamlet->status = $request->status_value;
            $hamlet->updated_by = Auth::user()->id;
            $hamlet->save();
            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật Thôn/Ấp thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    //    Hàm xóa Thôn/Ấp
    public function delete($id)
    {
        $hamlet = Hamlet::findOrFail($id);
        $hamlet->status = 0;
        $hamlet->save();
        $message = array(
            "message" => "Xóa Thôn/Ấp thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('hamletsIndex')->with($message);
    }

    // Lấy danh sách tỉnh, huyện, xã liên quan để chọn
    public function getInfos($id) {
        $hamlet = Hamlet::findOrFail($id);
        $ward = Ward::findOrFail($hamlet->ward_id);
        $district = District::findOrFail($ward->district_id);
        $province = Province::findOrFail($district->province_id);
        $nation = Nation::findOrFail($province->nation_id);
        $provinces = Province::select(['id', 'name'])->where('nation_id', $nation->id)->get();
        $districts = District::select(['id', 'name'])->where('province_id', $province->id)->get();
        $wards = Ward::select(['id', 'name'])->where('district_id', $district->id)->get();
        $json = new stdClass();
        $json->success = true;
        $json->nation_id = $nation->id;
        $json->province_id = $province->id;
        $json->district_id = $district->id;
        $json->nations = Nation::select(['id', 'name'])->get();
        $json->provinces = $provinces;
        $json->districts = $districts;
        $json->wards = $wards;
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
			$import = new HamletsImport;
			Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount(),
                'invalid_rows' => $import->getInvalidRow(),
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

    // In danh sách thôn/ấp
    public function printList(Request $request) {
        $data = Hamlet::searchByFilter($request)->get();
        $result['CHI_TIET'] = Hamlet::getTableList($data);
        $result['HEADER'] = auth()->user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_DUONG_PHO_THON_XOM_TO);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    // Xuất danh sách thôn/ấp
    public function exportList(Request $request) {
        $data = Hamlet::searchByFilter($request)->get();
        $result['CHI_TIET'] = Hamlet::getTableList($data);
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['COLSPAN'] = 7;
        $result['WIDTH'] = 930;

        return (new HamletExcel())
            ->forData($result)
            ->download('danh_sach_duong_pho_thon_xom_to.xlsx');
    }
}
