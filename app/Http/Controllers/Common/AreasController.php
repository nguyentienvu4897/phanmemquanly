<?php

namespace App\Http\Controllers\Common;

use App\ExcelExports\ImportExportTypeExcel;
use App\Http\Controllers\Controller;
use App\Model\Common\Area as ThisModel;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use stdClass;
use Validator;
use Response;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class AreasController extends Controller
{
    use ResponseTrait;

    protected $view = 'common.areas';

    public function index()
    {
        return view($this->view . '.index');
    }

    public function store(Request $request)
    {
        $rule = [
            'nation_id' => 'required',
            'name' => [
                'required',
                Rule::unique('areas')->ignore($request->input('id'), 'id')->where(function ($query) use ($request) {
                    return $query->where('nation_id', $request->input('nation_id'));
                }),
            ],
        ];
        if (isset($request->id) && isset($request->nation_id)) {
            $area = ThisModel::findOrFail($request->id);
            if ($area->nation_id != $request->nation_id) {
                $exist = Province::where('area_id', $request->id)->exists();
                if ($exist) {
                    $rule = array_merge($rule, [
                        'nation_id' => 'required|boolean',
                    ]);
                }
            }
        }
        $message = [
            'nation_id.boolean' => 'Đã phát sinh trong luồng, không được sửa quốc gia.',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $message
        );

        $json = new stdClass();
        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }
        $store_data = $request->only([
            'name',
            'nation_id',
            'nation_name',
        ]);
        if (isset($request->id)) {
            $object = ThisModel::findOrFail($request->id);
            $object->fill($store_data);
        } else {
            $object = new ThisModel();
            $object->fill($store_data);
            $object->status = 1;
        }
        $object->save();

        return $this->responseSuccess($object);
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);
        return DataTables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $string = '<a href="javascript:void(0);" title="Sửa" class="btn btn-mini btn-primary edit-item"><i class="fa fa-pencil"></i></a> ';
                if ($object->status) {
                    $string .='<a href="' .($object->status ? route('areasDelete',
                            $object->id) : 'javascript:void(0);') . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove" ></i></a>';
                }

                return $string;
            })
            ->rawColumns(['status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $object = ThisModel::findOrFail($id);

        return $this->responseSuccess($object);
    }

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        $exist = Province::where('area_id', $id)->exists();
        if ($exist) {
            $object->status = 0;
            $object->save();
            $message = array(
                "message" => "Đã phát sinh trong luồng, không thể xóa!",
                "alert-type" => "warning"
            );
        } else {
            $object->delete();
            $message = array(
                "message" => "Xóa phiếu thành công!",
                "alert-type" => "success"
            );
        }

        return redirect()->route('areasIndex')->with($message);
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_KHU_VUC);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH KHU VỰC';
        $result['COLSPAN'] = 6;

        return (new ImportExportTypeExcel())
            ->forData($result)
            ->download('danh_sach_khu_vuc.xlsx');
    }
}
