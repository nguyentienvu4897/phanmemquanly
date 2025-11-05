<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\ImportExportTypeExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Order\ImportExportType;
use App\Model\Order\RevenueCollectionCategory;
use Illuminate\Support\Facades\Auth;
use stdClass;
use Validator;
use Response;
use Yajra\DataTables\DataTables;

class RevenueCollectionCategoryController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.revenue_collection_categories';

    public function index()
    {
        $canCreate = auth()->user()->can('Quản lý danh mục thu nộp ngân sách');
        return view($this->view . '.index', compact('canCreate'));
    }

    public function store(Request $request)
    {
        $rule = [
            'type_name' => 'required|unique:revenue_collection_categories,type_name,'. $request->id,
            'account_number' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        $json = new stdClass();
        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }
        $store_data = $request->only([
            'parent_id',
            'type_name',
            'account_number',
            'subsection_code',
        ]);
        if (isset($request->id)) {
            $object = RevenueCollectionCategory::findOrFail($request->id);
        } else {
            $object = new RevenueCollectionCategory();
        }
        $object->fill($store_data);
        $object->status = RevenueCollectionCategory::HOAT_DONG;
        $object->company_id = auth()->user()->info->company_id;
        $object->save();

        return $this->responseSuccess($object);
    }

    public function searchData(Request $request)
    {
        $objects = RevenueCollectionCategory::searchByFilter($request);
        return DataTables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, RevenueCollectionCategory::STATUSES);
            })
            ->addColumn('action', function ($object) {
                if (auth()->user()->can('Quản lý danh mục thu nộp ngân sách')) {
                    $string = '<a href="javascript:void(0);" title="Sửa" class="btn btn-mini btn-primary edit-item"><i class="fa fa-pencil"></i></a> ';
                    if ($object->status) {
                        $string .='<a href="' .($object->status ? route('RevenueCollectionCategory.delete',
                                $object->id) : 'javascript:void(0);') . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove" ></i></a>';
                    }

                    return $string;
                }
            })
            ->rawColumns(['status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $object = RevenueCollectionCategory::findOrFail($id);

        return $this->responseSuccess($object);
    }

    public function delete($id)
    {
        $object = RevenueCollectionCategory::findOrFail($id);
        // $warehouse_arrange_deliveries = WarehouseImportExportArrangeDelivery::where('arrange_type', $object->id)->exists();
        // $product_arrange_deliveries = ProductImportExportArrangeDelivery::where('arrange_type', $object->id)->exists();
        // if ($warehouse_arrange_deliveries || $product_arrange_deliveries) {
            // $object->status = 0;
            // $object->save();
            // $message = array(
            //     "message" => "Phiếu đã phát sinh, không thể xóa!",
            //     "alert-type" => "warning"
            // );
        // } else {
            $object->delete();
            $message = array(
                "message" => "Xóa phiếu thành công!",
                "alert-type" => "success"
            );
        // }

        return redirect()->route('RevenueCollectionCategory.index')->with($message);
    }

    public function printList(Request $request) {
        $data = RevenueCollectionCategory::searchByFilter($request);
        $result['CHI_TIET'] = RevenueCollectionCategory::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_MUC_THU_NOP_NGAN_SACH);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function exportList(Request $request) {
        $data = RevenueCollectionCategory::searchByFilter($request);
        $result['CHI_TIET'] = RevenueCollectionCategory::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH MỤC THU NỘP NGÂN SÁCH';
        $result['COLSPAN'] = 4;

        return (new ImportExportTypeExcel())
            ->forData($result)
            ->download('danh_muc_thu_nop_ngan_sach.xlsx');
    }
}
