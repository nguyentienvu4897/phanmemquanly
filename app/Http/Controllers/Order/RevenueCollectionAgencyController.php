<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\ImportExportTypeExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Order\ImportExportType;
use App\Model\Order\RevenueCollectionAgency;
use Illuminate\Support\Facades\Auth;
use stdClass;
use Validator;
use Response;
use Yajra\DataTables\DataTables;

class RevenueCollectionAgencyController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.revenue_collection_agency';

    public function index()
    {
        $canCreate = auth()->user()->can('Quản lý đơn vị thu ngân sách');
        return view($this->view . '.index', compact('canCreate'));
    }

    public function store(Request $request)
    {
        $rule = [
            'revenue_unit_code' => 'required|unique:revenue_collection_agencies,revenue_unit_code,' . $request->id,
            'revenue_unit_name' => 'required',
            'treasury_id' => 'required',
            'treasury_code' => 'required',
            'treasury_name' => 'required',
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
            'revenue_unit_id',
            'revenue_unit_code',
            'revenue_unit_name',
            'revenue_unit_short_name',
            'treasury_id',
            'treasury_code',
            'treasury_name',
            'status',
        ]);
        if (isset($request->id)) {
            $object = RevenueCollectionAgency::findOrFail($request->id);
        } else {
            $object = new RevenueCollectionAgency();
        }
        $object->fill($store_data);
        $object->company_id = auth()->user()->info->company_id;
        $object->save();

        return $this->responseSuccess($object);
    }

    public function searchData(Request $request)
    {
        $objects = RevenueCollectionAgency::searchByFilter($request);
        return DataTables::of($objects)
            ->editColumn('treasury_fullname', function ($object) {
                $string = $object->treasury_code. ' - '. $object->treasury_name;
                return $string;
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, RevenueCollectionAgency::STATUSES);
            })
            ->addColumn('action', function ($object) {
                if (auth()->user()->can('Quản lý đơn vị thu ngân sách')) {
                    $string = '<a href="javascript:void(0);" title="Sửa" class="btn btn-mini btn-primary edit-item"><i class="fa fa-pencil"></i></a> ';
                    if ($object->status) {
                        $string .='<a href="' .($object->status ? route('RevenueCollectionAgency.delete',
                                $object->id) : 'javascript:void(0);') . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove" ></i></a>';
                    }

                    return $string;
                }
            })
            ->rawColumns(['status', 'action', 'revenue_unit_fullname', 'treasury_fullname'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $object = RevenueCollectionAgency::findOrFail($id);

        return $this->responseSuccess($object);
    }

    public function delete($id)
    {
        $object = RevenueCollectionAgency::findOrFail($id);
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

        return redirect()->route('RevenueCollectionAgency.index')->with($message);
    }

    public function printList(Request $request) {
        $data = RevenueCollectionAgency::searchByFilter($request)->get();
        $result['CHI_TIET'] = RevenueCollectionAgency::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_DON_VI_THU_NGAN_SACH);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function exportList(Request $request) {
        $data = RevenueCollectionAgency::searchByFilter($request)->get();
        $result['CHI_TIET'] = RevenueCollectionAgency::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH ĐƠN VỊ THU NGÂN SÁCH';
        $result['COLSPAN'] = 6;

        return (new ImportExportTypeExcel())
            ->forData($result)
            ->download('danh_sach_don_vi_thu_ngan_sach.xlsx');
    }

    public function getTreasury (Request $request) {
        if (!$request->revenue_unit_id) {
            return $this->responseErrors();
        }
        $data = RevenueCollectionAgency::query()->where('id', $request->revenue_unit_id)
        ->pluck('treasury_id')->toArray();

        return $this->responseSuccess($data);
    }
}
