<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Mockery\Exception;
use Response;
use App\Model\Sale\ComboCampaign as ThisModel;
use App\Model\Sale\ComboCampaignProduct;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Auth;
use DB;
use \Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class ComboCampaignsController extends Controller {

    protected $view = 'sale.combo_campaigns';

    public function index() {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'. route('comboCampaign.show', $object->id) . '" title="Xem chi tiết">'.$object->code.'</a> ';
            })
            ->editColumn('category', function ($object) {
                return $object->category ? $object->category->name : '';
            })
            ->editColumn('from_date', function ($object) {
                return $object->category ? parseDate($object->category->from_date) : '';
            })
            ->editColumn('to_date', function ($object) {
                return $object->category ? parseDate($object->category->to_date) : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('comboCampaign.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('comboCampaign.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canChangeStatus()) {
                    $result = $result.' <a href="'.route('comboCampaign.changeStatus', $object->id).'?status='.($object->status == 1 ? 2 : 1).'" class="dropdown-item" title="'.($object->status == 1 ? "Tạm dừng" : "Tiếp tục").'"><i class="fa fa-angle-right"></i> '.($object->status == 1 ? "Tạm dừng" : "Tiếp tục").'</a>';
                }
                $result = $result.' <a href="'.route('comboCampaign.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->addIndexColumn()
            ->rawColumns(['code', 'action'])
            ->make(true);
    }

    public function create() {
        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function print($id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::CHUONG_TRINH_KHUYEN_MAI_COMBO)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|max:255|unique:combo_campaigns',
            'combo_category_id' => 'required|exists:combo_categories,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.qty' => 'required|numeric|min:1',
            'promotions' => 'required|array|min:1',
            'promotions.*.product_id' => 'required|exists:products,id',
            'promotions.*.unit_id' => 'required|exists:units,id',
            'promotions.*.qty' => 'required|numeric|min:1',
            'checkpoints' => 'required|array|min:1',
            'checkpoints.*.qty' => 'required|numeric|min:1|max:999999',
            'checkpoints.*.groups' => 'required|array|min:1',
            'checkpoints.*.groups.*.options' => 'required|array|min:1',
            'checkpoints.*.groups.*.options.*.products' => 'required|array|min:1',
            'checkpoints.*.groups.*.options.*.products.*.product_id' => 'required|exists:products,id',
            'checkpoints.*.groups.*.options.*.products.*.unit_id' => 'required|exists:units,id',
            'checkpoints.*.groups.*.options.*.products.*.qty' => 'required|numeric|min:1|max:999999',
        ];

        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại',
                'combo_category_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.required' => 'Bắt buộc phải chọn',
                'products.*.min' => 'Không hợp lệ',
                'promotions.*.min' => 'Không hợp lệ',
                'promotions.*.qty.required' => 'Không hợp lệ',
                'promotions.*.qty.min' => 'Không hợp lệ',
                'checkpoints.required' => 'Bắt buộc phải nhập',
                'checkpoints.min' => 'Bắt buộc phải nhập',
                'checkpoints.*.qty.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.qty.min' => 'Không hợp lệ',
                'checkpoints.*.qty.max' => 'Không hợp lệ',
                'checkpoints.*.unit_id.required' => 'Bắt buộc phải chọn',
                'checkpoints.*.groups.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.min' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.min' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.*.products.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.*.products.min' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.*.products.qty.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.*.products.qty.min' => 'Không hợp lệ',
                'checkpoints.*.groups.*.options.*.products.qty.max' => 'Không hợp lệ',
                'checkpoints.*.groups.*.options.*.products.unit_id.required' => 'Bắt buộc phải chọn',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
            ]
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
            $object->code = randomString(10);
            $object->combo_category_id = $request->combo_category_id;
            $object->name = $request->name;

            $object->save();

            $object->generateCode();

            $object->syncDetails($request->products, $request->checkpoints, $request->promotions);

            DB::commit();
            $json->success = true;
            $json->message = "Tạo thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function update(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa chương trình này";
            return Response::json($json);
        };

        $rule = [
            'name' => 'required|max:255|unique:combo_campaigns,name,'.$id,
            'combo_category_id' => 'required|exists:combo_categories,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.qty' => 'required|numeric|min:1',
            'promotions' => 'required|array|min:1',
            'promotions.*.product_id' => 'required|exists:products,id',
            'promotions.*.unit_id' => 'required|exists:units,id',
            'promotions.*.qty' => 'required|numeric|min:1',
            'checkpoints' => 'required|array|min:1',
            'checkpoints.*.qty' => 'required|numeric|min:1|max:999999',
            'checkpoints.*.groups' => 'required|array|min:1',
            'checkpoints.*.groups.*.options' => 'required|array|min:1',
            'checkpoints.*.groups.*.options.*.products' => 'required|array|min:1',
            'checkpoints.*.groups.*.options.*.products.*.product_id' => 'required|exists:products,id',
            'checkpoints.*.groups.*.options.*.products.*.unit_id' => 'required|exists:units,id',
            'checkpoints.*.groups.*.options.*.products.*.qty' => 'required|numeric|min:1|max:999999',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại',
                'combo_category_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.*.required' => 'Bắt buộc phải chọn',
                'products.*.min' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'promotions.*.min' => 'Không hợp lệ',
                'promotions.*.qty.required' => 'Không hợp lệ',
                'promotions.*.qty.min' => 'Không hợp lệ',
                'checkpoints.required' => 'Bắt buộc phải nhập',
                'checkpoints.min' => 'Bắt buộc phải nhập',
                'checkpoints.*.qty.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.qty.min' => 'Không hợp lệ',
                'checkpoints.*.qty.max' => 'Không hợp lệ',
                'checkpoints.*.unit_id.required' => 'Bắt buộc phải chọn',
                'checkpoints.*.groups.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.min' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.min' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.*.products.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.*.products.min' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.*.products.qty.required' => 'Bắt buộc phải nhập',
                'checkpoints.*.groups.*.options.*.products.qty.min' => 'Không hợp lệ',
                'checkpoints.*.groups.*.options.*.products.qty.max' => 'Không hợp lệ',
                'checkpoints.*.groups.*.options.*.products.unit_id.required' => 'Bắt buộc phải chọn',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object->combo_category_id = $request->combo_category_id;
            $object->name = $request->name;

            $object->save();

            $object->syncDetails($request->products, $request->checkpoints, $request->promotions);

            DB::commit();
            $json->success = true;
            $json->message = "Sửa thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function delete($id)
    {
        try {
            $object = ThisModel::query()->where('id', $id)->first();
            $object->delete();
            DB::commit();

            return redirect()->back()->with([
                'message' => 'Xóa thành công!',
                "alert-type" => "success"
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with([
                'message' => 'Đã có lỗi xảy ra!',
                "alert-type" => "error"
            ]);
        }

    }

    public function getListDataForUse(Request $request) {
        $json = new stdClass();
        $json->success = true;
        if (!$request->employee_id || !$request->customer_id) {
            $json->data = [];
        } else {
            $objects = ThisModel::getListDataForUse($request);
            $data = [];
            foreach($objects as $object) {
                if (ThisModel::checkActive($object->id, $request->customer_id, $request->employee_id)) {
                    array_push($data, $object);
                }
            }
            $json->data = $data;
        }
        return Response::json($json);
    }

    public function getDataForUse(Request $request, $id) {
        $json = new stdClass();
        if (!$request->customer_id) {
            $json->success = false;
            $json->message = "Chưa đủ thông tin khách hàng để kiểm tra";
            return Response::json($json);
        }

        if (!$request->employee_id || !$request->customer_id) {
            $json->success = false;
            $json->message = "Chưa đủ thông tin để kiểm tra";
            return Response::json($json);
        }
        if (!ThisModel::checkActive($id, $request->customer_id, $request->employee_id)) {
            $json->success = false;
            $json->message = "Không thuộc phạm vi áp dụng chương trình";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForUse($id);
        return Response::json($json);
    }

    public function changeStatus(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if ($object->canChangeStatus()) {
            $object->status = $request->status;
            $object->save();
            $message = array(
                "message" => "Thao tác thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Thao tác thất bại!",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('comboCampaign.index')->with($message);
    }
}
