<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\ImportExportTypeExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Order\DeliverySpecification;
use Illuminate\Support\Facades\Auth;
use stdClass;
use Validator;
use Response;
use Yajra\DataTables\DataTables;


class DeliverySpecificationController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.delivery_specifications';

    public function index()
    {
        $canCreate = auth()->user()->can('Quản lý quy cách vận chuyển');
        return view($this->view . '.index', compact('canCreate'));
    }

    public function store(Request $request)
    {
        $rule = [
            'name' => 'required|unique:delivery_specifications,name,'. $request->id,
            'unit_id' => 'required',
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
            'unit_name',
            'unit_id',
            'name',
        ]);
        if (isset($request->id)) {
            $object = DeliverySpecification::findOrFail($request->id);
        } else {
            $object = new DeliverySpecification();
        }
        $object->fill($store_data);
        $object->status = DeliverySpecification::HOAT_DONG;
        $object->company_id = auth()->user()->info->company_id;
        $object->save();

        return $this->responseSuccess($object);
    }

    public function searchData(Request $request)
    {
        $objects = DeliverySpecification::searchByFilter($request);
        return DataTables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, DeliverySpecification::STATUSES);
            })
            ->addColumn('action', function ($object) {
                if (auth()->user()->can('Quản lý quy cách vận chuyển')) {
                    $string = '<a href="javascript:void(0);" title="Sửa" class="btn btn-mini btn-primary edit-item"><i class="fa fa-pencil"></i></a> ';
                    if ($object->status) {
                        $string .='<a href="' .($object->status ? route('DeliverySpecification.delete',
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
        $object = DeliverySpecification::findOrFail($id);

        return $this->responseSuccess($object);
    }

    public function delete($id)
    {
        $object = DeliverySpecification::findOrFail($id);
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

        return redirect()->route('DeliverySpecification.index')->with($message);
    }

    public function printList(Request $request) {
        $data = DeliverySpecification::searchByFilter($request)->get();
        $result['CHI_TIET'] = DeliverySpecification::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_QUY_CACH_VAN_CHUYEN);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function exportList(Request $request) {
        $data = DeliverySpecification::searchByFilter($request)->get();
        $result['CHI_TIET'] = DeliverySpecification::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH QUY CÁCH VẬN CHUYỂN';
        $result['COLSPAN'] = 6;

        return (new ImportExportTypeExcel())
            ->forData($result)
            ->download('danh_sach_quy_cach_van_chuyen.xlsx');
    }
}
