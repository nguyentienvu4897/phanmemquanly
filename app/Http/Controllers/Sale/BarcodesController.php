<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Product\Barcode;
use App\Model\Product\Manufacture;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;
use App\Product;
use App\Http\Traits\ResponseTrait;

class BarcodesController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $manufactures = Manufacture::where('status', 1)->select(['id', 'name'])->get();
        return view('sale.barcodes.index', compact(['manufactures']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $barcodes = Barcode::searchByfilter($request);

        return Datatables::of($barcodes)
            ->addColumn('action', function ($barcode) {
                return '<a href="javascript:void(0)" title="Sửa code đặt hàng" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('barcode.delete', $barcode->id) .'" title="Xóa code đặt hàng" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('updated_by', function ($barcode) {
                return $barcode->employee->fullname;
            })
            ->editColumn('updated_at', function ($barcode) {
                if ($barcode->updated_at) return \Carbon\Carbon::parse($barcode->updated_at)->format('d/m/Y');
                return \Carbon\Carbon::parse($barcode->created_at)->format('d/m/Y');
            })
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:64',
                    // 'regex:/^[^\s]+$/',
                    'uniqueBarcode:name,'.$request->manufacture_id
                ],
                'manufacture_id' => 'required|exists:manufactures,id'
            ],
            [

                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 64 ký tự',
                'name.unique' => 'Đã tồn tại',
                // 'name.regex' => 'Không hợp lệ',
                'manufacture_id.required' => 'Bắt buộc phải chọn',
                'manufacture_id.exists' => 'Không tồn tại'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo code đặt hàng thất bại!";
            return Response::json($json);
        }

        $barcode = new Barcode();
        $barcode->name = $request->name;
        $barcode->manufacture_id = $request->manufacture_id;
        $barcode->status = 1;
        $barcode->save();

        $json->success = true;
        $json->data = $barcode;
        $json->message = "Tạo code đặt hàng thành công!";

        return Response::json($json);
    }

    public function update(Request $request, $id)
    {
        $barcode = Barcode::findOrFail($id);
        $exist_barcode = Product::where('barcode_id', $id)->exists();
        if ($exist_barcode && $barcode->manufacture_id != $request->manufacture_id) {
            return $this->responseErrors('Code đặt hàng dã được sử dụng, không thể sửa hãng sản xuất');
        }
        $validate = Validator::make(
            $request->all(),
                [
                    'name' => [
                        'required',
                        'max:64',
                        // 'regex:/^[^\s]+$/',
                        'uniqueBarcode:name,'.$request->manufacture_id.','.$id
                    ],
                    'manufacture_id' => 'required|exists:manufactures,id'
                ],
                [

                    'name.required' => 'Bắt buộc phải nhập',
                    'name.max' => 'Nhập tối đa 64 ký tự',
                    'name.unique' => 'Đã tồn tại',
                    // 'name.regex' => 'Không hợp lệ',
                    'manufacture_id.required' => 'Bắt buộc phải chọn',
                    'manufacture_id.exists' => 'Không tồn tại'
                ]
            );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa code đặt hàng thất bại!";
            return Response::json($json);
        }

        $barcode->name = $request->name;
        $barcode->manufacture_id = $request->manufacture_id;
        $barcode->save();

        $json->success = true;
        $json->message = "Cập nhật code đặt hàng thành công!";

        return Response::json($json);
    }

    //    Hàm xóa code đặt hàng
    public function delete($id)
    {
        $barcode = Barcode::findOrFail($id);

        if ($barcode->canDelete()) {
            $barcode->delete();
            $message = array(
                "message" => "Xóa code đặt hàng thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Code đặt hàng này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('barcode.index')->with($message);
    }
}
