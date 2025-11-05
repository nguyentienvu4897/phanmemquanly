<?php

namespace App\Http\Controllers\Sale;

use App\Employee;
use App\ExcelExports\QuotationTemplateExcel;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\ProjectQuotation;
use App\Model\Sale\QuotationTemplate;
use App\Model\Sale\QuotationTemplate as ThisModel;
use App\Model\Sale\QuotationTemplateProduct;
use App\Model\Sale\QuotationTemplateRelation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Validator;
use Auth;
use App\Product;
use \stdClass;
use Response;
use DB;
use \Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Http\Controllers\Controller;

class QuotationTemplateController extends Controller
{
    use ResponseTrait;
    protected $view = 'sale.quotation_templates';
    protected $route = 'QuotationTemplate';

    public function index() {
        return view($this->view.'.index', compact([]));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('name', function ($object) {
                return '<a href="'.route($this->route.'.show', $object->id).'">'.$object->name.'</a>';
            })
            ->editColumn('updated_at', function ($object) {
                return Carbon::parse($object->updated_at)->format("d/m/Y - H:i");
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee ? $object->employee->fullname : '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y - H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create ? $object->employee_create->fullname : '';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result.' <a href="'.route($this->route.'.show', $object->id).'" class="dropdown-item" title="Xem"><i class="fa fa-angle-right"></i> Xem</a>';
                $result = $result.' <a href="'.route($this->route.'.print', $object->id).'" class="dropdown-item" title="In tổng hợp" target="_blank"><i class="fa fa-angle-right"></i> In tổng hợp</a>';
                $result = $result.' <a href="'.route($this->route.'.print', $object->id).'?type=print_short" class="dropdown-item" title="In rút gọn" target="_blank"><i class="fa fa-angle-right"></i> In rút gọn</a>';
                if($object->type == ThisModel::PARENT_TYPE) $result = $result.' <a href="'.route($this->route.'.print', $object->id).'?type=detail" class="dropdown-item" title="In theo nhóm" target="_blank"><i class="fa fa-angle-right"></i> In theo nhóm</a>';
                $result = $result. ' <a href="'. route($this->route.'.copy', $object->id) . '" title="Sao chép" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép</a>';
                $result = $result. ' <a href="'. route($this->route.'.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                $result = $result. ' <a href="' . route($this->route.'.delete', $object->id) . '" title="Xóa" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['action', 'name'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.show',  compact(['object']));
    }

    public function create() {
        return view($this->view.'.create',  compact([]));
    }

    public function store(Request $request) {


        if($request->type == ThisModel::CHILD_TYPE) {
            $rule = [
                'name' => 'required|unique:quotation_templates,name',
                'products' => 'required|array|min:1',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.qty' => 'required|numeric|min:1|max:99999999',
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240'
            ];
        } else {
            $rule = [
                'name' => 'required|unique:quotation_templates,name',
                'quotation_templates' => 'required|array|min:1',
                'quotation_templates.*' => 'required|exists:quotation_templates,id'
            ];
        }

        $translate =
            [
                'products.min' => 'Bắt buộc phải chọn',
                'quotation_templates.min' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ'
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }


        DB::beginTransaction();
        try {

            $object = new ThisModel();
            $object->name = $request->name;
            $object->type = $request->type;
            $object->note = $request->note;
            $object->save();

            if($object->type == ThisModel::CHILD_TYPE) {
                $object->syncProducts($request->products);
                $object->syncAttachments(setDefault($request, 'attachments'), setDefault($request, 'delete_attachments'));

            } else {
                $object->syncQuotationTemplate($request->quotation_templates);
            }

            $json->success = true;
            $json->message = "Lưu thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id, Request $request) {
        $object = ThisModel::findOrFail($id);
        $type = $request->type;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_GIA_MAU)->firstOrFail();
        $template = fillReport($template->template, ThisModel::printData($object, $type));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function edit($id)
    {
        $object = ThisModel::getDataForEdit($id);

        if(!$object) return view('not_found');

        return view($this->view.'.edit',  compact(['object']));
    }

    public function copy($id)
    {
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.copy',  compact(['object']));
    }

    public function update(Request $request, $id) {
        if($request->type == ThisModel::CHILD_TYPE) {
            $rule = [
                'name' => 'required|unique:quotation_templates,name,'.$id,
                'products' => 'required|array|min:1',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.qty' => 'required|numeric|min:1|max:99999999',
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240'
            ];
        } else {
            $rule = [
                'name' => 'required|unique:quotation_templates,name,'.$id,
                'quotation_templates' => 'required|array|min:1',
                'quotation_templates.*' => 'required|exists:quotation_templates,id'
            ];
        }

        $translate =
            [
                'products.min' => 'Bắt buộc phải chọn',
                'quotation_templates.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ'
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $object = ThisModel::findOrFail($id);

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Chỉnh sửa báo giá thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object->name = $request->name;
            $object->note = $request->note;
            $object->save();

            if($object->type == ThisModel::CHILD_TYPE) {
                $object->syncProducts($request->products);
                $object->syncAttachments(setDefault($request, 'attachments'), setDefault($request, 'delete_attachments'));
                $object->updateParent();
            } else {
                $object->syncQuotationTemplate($request->quotation_templates);
            }

            $json->success = true;
            $json->message = "Sửa thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id)
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        $object = ThisModel::findOrFail($id);
        QuotationTemplateProduct::where('parent_id', $id)->delete();
        if($object->type == ThisModel::PARENT_TYPE) QuotationTemplateRelation::where('parent_id', $id)->delete();
        $object->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route($this->route.'.index')->with($message);
    }

    public function deleteAjax($id)
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        $object = ThisModel::findOrFail($id);
        QuotationTemplateProduct::where('parent_id', $id)->delete();
        if($object->type == ThisModel::PARENT_TYPE) QuotationTemplateRelation::where('parent_id', $id)->delete();
        $object->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        return $this->responseSuccess([], "Xóa thành công!");
    }

    public function getDataForUse($id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        $data = ThisModel::getDataForUse($id);
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }

    /**
     * @return Application|Factory|View
     * in danh sách báo giá mẫu
     */
    public function printQuotationTemplate()
    {
        $printData = QuotationTemplate::getTableQuotationTemplate();
        $result['CHI_TIET'] = $printData;
        $result['TITLE'] = 'DANH SÁCH BÁO GIÁ MẪU';
        $result['HEADER'] = ProjectQuotation::query()->where('is_template', true)->first()->header ?? '';

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_BAO_GIA_MAU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     * xuất excel danh sách báo giá mẫu
     */
    public function exportQuotationTemplate(Request $request) {
        $data = QuotationTemplate::query()->latest()->get();

        return (new QuotationTemplateExcel())
            ->forData($data)
            ->download('ds_bao_gia_mau.xlsx');
    }
}
