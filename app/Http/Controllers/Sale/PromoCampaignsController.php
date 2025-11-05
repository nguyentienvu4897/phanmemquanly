<?php

namespace App\Http\Controllers\Sale;

use App\Helpers\CmcS3Helper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Mockery\Exception;
use Response;
use App\Model\Sale\PromoCampaign as ThisModel;
use App\Model\Sale\PromoCampaignProduct;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Auth;
use DB;
use \Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class PromoCampaignsController extends Controller {

    protected $view = 'sale.promo_campaigns';

    public function index() {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
             ->editColumn('code', function ($object) {
                return '<a href="'. route('promoCampaign.show', $object->id) . '" title="Xem chi tiết">'.$object->code.'</a> ';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('from_date', function ($object) {
                return Carbon::parse($object->from_date)->format('d/m/Y');
            })
            ->editColumn('to_date', function ($object) {
                return Carbon::parse($object->to_date)->format('d/m/Y');
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('promoCampaign.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                $result = $result.' <a href="'.route('promoCampaign.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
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
        $template = ReportTemplate::where('id', ReportTemplate::CHUONG_TRINH_KHUYEN_MAI)->firstOrFail();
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
            'name' => ['required', 'max:255'],
            'code' => 'required|max:50|unique:promo_campaigns,code|regex:/^[A-Z0-9]+$/',
            'from_date' => 'required|date|after_or_equal:today',
            'to_date' => 'required|date|after_or_equal:from_date',
            'status' => 'required|in:1,2',
            'scope' => 'required|in:1,2',
            'companies' => 'required_if:scope,2|nullable|array|min:1',
            'companies.*' => 'exists:companies,id',
            'customers' => 'required|in:1,2',
            'customer_groups' => 'required_if:customers,2|nullable|array|min:1',
            'customer_groups.*' => 'exists:customer_groups,id',
            'sellers' => 'required|in:1,2',
            'departments' => 'required_if:sellers,2|nullable|array|min:1',
            'departments.*' => 'exists:departments,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.checkpoints' => 'required|array|min:1',
            'products.*.checkpoints.*.qty' => 'required|numeric|min:1|max:999999',
            'products.*.checkpoints.*.unit_id' => 'required|exists:units,id',
            'products.*.checkpoints.*.groups' => 'required|array|min:1',
            'products.*.checkpoints.*.groups.*.options' => 'required|array|min:1',
            'products.*.checkpoints.*.groups.*.options.*.product_id' => 'required|exists:products,id',
            'products.*.checkpoints.*.groups.*.options.*.unit_id' => 'required|exists:units,id',
            'products.*.checkpoints.*.groups.*.options.*.qty' => 'required|numeric|min:1|max:999999',
        ];

        if ($request->approved == 1) {
            $rules = array_merge($rules, [
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
            ]);
        }
        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.max' => 'Nhập tối đa 50 ký tự',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.regex' => 'Không hợp lệ',
                'from_date.required' => 'Bắt buộc phải nhập',
                'from_date.date' => 'Không hợp lệ',
                'from_date.after_or_equal' => 'Không hợp lệ',
                'to_date.required' => 'Bắt buộc phải nhập',
                'to_date.date' => 'Không hợp lệ',
                'to_date.after_or_equal' => 'Phải kết thúc sau ngày bắt đầu',
                'status.required' => 'Bắt buộc phải chọn',
                'scope.required' => 'Bắt buộc phải chọn',
                'customers.required' => 'Bắt buộc phải chọn',
                'sellers.required' => 'Bắt buộc phải chọn',
                'companies.required_if' => 'Bắt buộc phải chọn',
                'customer_groups.required_if' => 'Bắt buộc phải chọn',
                'departments.required_if' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.checkpoints.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.min' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.qty.min' => 'Không hợp lệ',
                'products.*.checkpoints.*.qty.max' => 'Không hợp lệ',
                'products.*.checkpoints.*.unit_id.required' => 'Bắt buộc phải chọn',
                'products.*.checkpoints.*.groups.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.min' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.*.options.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.*.options.min' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.*.options.qty.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.*.options.qty.min' => 'Không hợp lệ',
                'products.*.checkpoints.*.groups.*.options.qty.max' => 'Không hợp lệ',
                'products.*.checkpoints.*.groups.*.options.unit_id.required' => 'Bắt buộc phải chọn',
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
            $object->name = $request->name;
            $object->code = $request->code;
            $object->from_date = $request->from_date;
            $object->to_date = $request->to_date;
            $object->scope = $request->scope;
            $object->sellers = $request->sellers;
            $object->customers = $request->customers;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->approved = $request->approved == 1;


            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'promo_campaigns');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            if ($object->scope == ThisModel::MOT_PHAN) {
                $object->companies()->sync($request->companies);
            }
            if ($object->sellers == ThisModel::MOT_PHAN) {
                $object->departments()->sync($request->departments);
            }
            if ($object->customers == ThisModel::MOT_PHAN) {
                $object->customer_groups()->sync($request->customer_groups);
            }

            $object->syncProducts($request->products);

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
            'name' => ['required', 'max:255'],
            'code' => 'required|max:50|regex:/^[A-Z0-9]+$/|unique:promo_campaigns,code,'.$id,
            'to_date' => 'required|date|after_or_equal:from_date',
            'status' => 'required|in:1,2',
            'scope' => 'required|in:1,2',
            'companies' => 'required_if:scope,2|nullable|array|min:1',
            'companies.*' => 'exists:companies,id',
            'customers' => 'required|in:1,2',
            'customer_groups' => 'required_if:customers,2|nullable|array|min:1',
            'customer_groups.*' => 'exists:customer_groups,id',
            'sellers' => 'required|in:1,2',
            'departments' => 'required_if:sellers,2|nullable|array|min:1',
            'departments.*' => 'exists:departments,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.checkpoints' => 'required|array|min:1',
            'products.*.checkpoints.*.qty' => 'required|numeric|min:1|max:999999',
            'products.*.checkpoints.*.unit_id' => 'required|exists:units,id',
            'products.*.checkpoints.*.groups' => 'required|array|min:1',
            'products.*.checkpoints.*.groups.*.options' => 'required|array|min:1',
            'products.*.checkpoints.*.groups.*.options.*.product_id' => 'required|exists:products,id',
            'products.*.checkpoints.*.groups.*.options.*.unit_id' => 'required|exists:units,id',
            'products.*.checkpoints.*.groups.*.options.*.qty' => 'required|numeric|min:1|max:999999',
        ];

        if ($object->from_date > date('Y-m-d')) {
            $rule = array_merge($rule, [
                'from_date' => 'required|date|after_or_equal:today',
            ]);
        } else {
            $rule = array_merge($rule, [
                'from_date' => 'required|date',
            ]);
        }

        if (!$object->attachments && $request->approved == 1) {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.max' => 'Nhập tối đa 50 ký tự',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.regex' => 'Không hợp lệ',
                'from_date.required' => 'Bắt buộc phải nhập',
                'from_date.date' => 'Không hợp lệ',
                'from_date.after_or_equal' => 'Không hợp lệ',
                'to_date.required' => 'Bắt buộc phải nhập',
                'to_date.date' => 'Không hợp lệ',
                'to_date.after_or_equal' => 'Phải kết thúc sau ngày bắt đầu',
                'status.required' => 'Bắt buộc phải chọn',
                'scope.required' => 'Bắt buộc phải chọn',
                'customers.required' => 'Bắt buộc phải chọn',
                'sellers.required' => 'Bắt buộc phải chọn',
                'company_id.required_if' => 'Bắt buộc phải chọn',
                'customer_group_id.required_if' => 'Bắt buộc phải chọn',
                'department_id.required_if' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.checkpoints.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.min' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.qty.min' => 'Không hợp lệ',
                'products.*.checkpoints.*.qty.max' => 'Không hợp lệ',
                'products.*.checkpoints.*.unit_id.required' => 'Bắt buộc phải chọn',
                'products.*.checkpoints.*.groups.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.min' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.*.options.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.*.options.min' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.*.options.qty.required' => 'Bắt buộc phải nhập',
                'products.*.checkpoints.*.groups.*.options.qty.min' => 'Không hợp lệ',
                'products.*.checkpoints.*.groups.*.options.qty.max' => 'Không hợp lệ',
                'products.*.checkpoints.*.groups.*.options.unit_id.required' => 'Bắt buộc phải chọn',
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
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object->name = $request->name;
            $object->code = $request->code;
            $object->from_date = $request->from_date;
            $object->to_date = $request->to_date;
            $object->scope = $request->scope;
            $object->sellers = $request->sellers;
            $object->customers = $request->customers;
            if ($object->scope == ThisModel::MOT_PHAN) {
                $object->companies()->sync($request->companies);
            }
            if ($object->sellers == ThisModel::MOT_PHAN) {
                $object->departments()->sync($request->departments);
            }
            if ($object->customers == ThisModel::MOT_PHAN) {
                $object->customer_groups()->sync($request->customer_groups);
            }
            $object->status = $request->status;
            $object->note = $request->note;
            $object->approved = $request->approved == 1;


            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'promo_campaigns');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->syncProducts($request->products);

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
        // $model = ProductModel::findOrFail($id);
        // if (!$model->canDelete()) {
        //     $message = array(
        //         "message" => "Model đã được sử dụng!",
        //         "alert-type" => "warning"
        //     );
        //     return redirect()->route('model.index')->with($message);
        // }
        // $model->status = 0;
        // $model->save();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('promoCampaign.index')->with($message);
    }

    public function checkPromoListProduct(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $result = [];
        foreach($request->products as $id) {
            $exist = PromoCampaignProduct::from('promo_campaign_products as pcp')
                ->join('promo_campaigns as pc', 'pcp.parent_id', '=', 'pc.id')
                ->where('pcp.product_id', $id)
                ->where('pc.status', 1)
                ->where('pc.from_date', '<=', date('Y-m-d'))
                ->where('pc.to_date', '>=', date('Y-m-d'))
                ->first();
            $result[$id] = !!$exist;
        }
        $json->data = $result;
        return Response::json($json);
    }

    public function searchPromoWithProduct(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->data = ThisModel::searchByFilter($request)->get();
        return Response::json($json);
    }

    public function getDataForUse(Request $request, $id) {
        $json = new stdClass();
        if (!$request->employee_id || !$request->customer_id) {
            $json->success = false;
            $json->message = "Chưa đủ thông tin kiểm tra";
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
}
