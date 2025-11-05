<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\ImportExportTypeExcel;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Order\ImportExportType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use stdClass;
use Validator;
use Response;
use Yajra\DataTables\DataTables;


class ImportExportTypeController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.import_export_types';

    public function index()
    {
        $canCreate = auth()->user()->can('Quản lý danh sách loại hình XNK');
        return view($this->view . '.index', compact('canCreate'));
    }

    public function store(Request $request)
    {
        $rule = [
            'code' => 'required|unique:import_export_types,code',
            'type_name' => 'required',
        ];
        if (isset($request->id)) {
            $rule = array_merge($rule, [
                'code' => 'required|unique:import_export_types,code,'. $request->id,
            ]);
        }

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
            'type_name',
            'code',
            'combined_declaration',
            'instruct_using',
            'status',
            'note',
        ]);
        if (isset($request->id)) {
            $object = ImportExportType::findOrFail($request->id);
        } else {
            $object = new ImportExportType();
        }
        $object->fill($store_data);
        $object->company_id = auth()->user()->info->company_id;
        $object->save();

        return $this->responseSuccess($object);
    }

    public function searchData(Request $request)
    {
        $objects = ImportExportType::searchByFilter($request);
        return DataTables::of($objects)
            ->editColumn('instruct_using', function ($object) {
                // $string = '<p class="instruct_using-'.$object->id.' line-2 instruct_using">';
                $string = $object->instruct_using;
                // $string .= '</p>';
                // if (count($data) > 2) {
                //     $string .= '<a href="javascript:;" class="read-more" data-id="'.$deviceError->id.'">Xem thêm</a>';
                //     $string .= '<a href="javascript:;" class="read-collapse hidden">Thu gọn</a>';
                // }
                return $string;
            })
            ->editColumn('combined_declaration', function ($object) {
                $string = '<div class="border-checkbox-section text-center" title="Khai kết hợp">';
                $string .= '<div class="border-checkbox-group border-checkbox-group-primary">';
                $string .= '<input class="border-checkbox" type="checkbox" '.($object->combined_declaration ? 'checked' : '').'>';
                $string .= '<label class="border-checkbox-label m-0"></label>';
                $string .= '</div>';
                $string .= '</div>';
                return $string;
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ImportExportType::STATUSES);
            })
            ->addColumn('action', function ($object) {
                if (auth()->user()->can('Quản lý danh sách loại hình XNK')) {
                    $string = '<a href="javascript:void(0);" title="Sửa" class="btn btn-mini btn-primary edit-item"><i class="fa fa-pencil"></i></a> ';
                    if ($object->status) {
                        $string .='<a href="' .($object->status ? route('ImportExportType.delete',
                                $object->id) : 'javascript:void(0);') . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove" ></i></a>';
                    }

                    return $string;
                }
            })
            ->rawColumns(['status', 'action', 'instruct_using', 'combined_declaration'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $object = ImportExportType::findOrFail($id);

        return $this->responseSuccess($object);
    }

    public function delete($id)
    {
        $object = ImportExportType::findOrFail($id);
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

        return redirect()->route('ImportExportType.index')->with($message);
    }

    public function printList(Request $request) {
        $data = ImportExportType::searchByFilter($request)->get();
        $result['CHI_TIET'] = ImportExportType::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_LOAI_HINH_XNK);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ImportExportType::searchByFilter($request)->get();
        $result['CHI_TIET'] = ImportExportType::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH LOẠI HÌNH XNK';
        $result['COLSPAN'] = 9;

        return (new ImportExportTypeExcel())
            ->forData($result)
            ->download('danh_sach_loai_hinh_xnk.xlsx');
    }
}
