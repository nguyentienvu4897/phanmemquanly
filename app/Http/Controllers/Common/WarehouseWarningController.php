<?php

namespace App\Http\Controllers\Common;

use App\ExcelExports\WarehouseWarningExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\BenefitRateHasGroupProducts;
use App\Model\Common\ReportTemplate;
use App\Model\Common\WarehouseWarning as ThisModel;
use App\Model\Product\Group;
use Exception;
use Yajra\DataTables\DataTables;
use stdClass;
use Validator;
use Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WarehouseWarningController extends Controller
{
    use ResponseTrait;

    protected $view = 'common.warehouse_warnings';

    public function index()
    {
        return view($this->view . '.index');
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);
        return DataTables::of($objects)
            ->editColumn('product_name', function ($object) {
                return $object->product_name;
            })
            ->editColumn('model_name', function ($object) {
                return $object->model_name;
            })
            ->editColumn('product_code', function ($object) {
                return $object->product_code;
            })
            ->addColumn('action', function ($object) {
                return
                    '<a href="' . route('warehouse_warning.delete',
                        $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove" ></i></a>';
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        $productIds = ThisModel::pluck('product_id')->toArray();
        return view($this->view.'.create', ['productIds' => $productIds]);
    }

    public function store(Request $request)
    {
        $attributes = $request->all();
        $validate = Validator::make(
            $request->all(),
            [
                'products' => 'required|array',
            ],
        );
        if ($validate->fails()) {
            $message = "Tạo thất bại!";
            return $this->responseErrors($message);
        }

        DB::beginTransaction();
        try {
            foreach ($attributes['products'] as $p) {
                $product = new ThisModel();
                $product->product_id = $p['product_id'];
                $product->model_name = $p['model_name'];
                $product->product_name = $p['product_name'];
                $product->product_code = $p['product_code'];
                $product->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $message = "Có lỗi xảy ra!";
            return $this->responseErrors($message);
        }
  

        return $this->responseSuccess($product);
    }

    public function delete($id)
    {
        $object = ThisModel::query()->find($id);

        $object->delete();
        $message = array(
            "message" => "Xóa hàng không cảnh báo đặt tồn kho thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('warehouse_warning.index')->with($message);
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_HANG_CANH_BAO_DAT_TON_KHO)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách hàng không cảnh báo đặt tồn kho';
        $result['COLSPAN'] = 9;

        return (new WarehouseWarningExcel())
            ->forData($result)
            ->download('danh_sach_hang_khong_canh_bao_dat_ton_kho.xlsx');
    }
}
