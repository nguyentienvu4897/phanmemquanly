<?php

namespace App\Http\Controllers\Warehouse;

use App\Helpers\CmcS3Helper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Contract;
use App\Model\Sale\Customer;
use App\Employee;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductTransferRequest as ThisModel;
use App\Model\Warehouse\ProductTransferRequestProduct;
use App\Model\Warehouse\ProductTransferRequestProductDetail;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\Warehouse;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Model\Common\Notification;
use App\Product;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Group;
use App\Model\Product\Origin;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\Barcode;
use App\Model\Product\ProductGroupClassify;
use App\Http\Traits\ResponseTrait;

class ProductTransferRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.product_transfer_requests';

    public function index(Request $request) {
        $type = $request->get('type', 'index');

        return view($this->view.'.index', compact(['type']));
    }

    public function all() {
        return view($this->view.'.all', compact([]));
    }

    public function forAccounting() {
        return view($this->view.'.forAccounting', compact([]));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('productTransferRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                if ($object->approver){
                    return $object->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y");
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('productTransferRequest.edit', $object->id).'" class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa yêu cầu</a>';
                    $result = $result.' <a href="'.route('productTransferRequest.delete', $object->id).'" class="dropdown-item delete" title="Xóa yêu cầu"><i class="fa fa-angle-right"></i> Xóa yêu cầu</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('productExportRequest.create').'?product_transfer_request_id='.$object->id.'" class="dropdown-item" title="Tổng hợp"><i class="fa fa-angle-right"></i> Tổng hợp</a>';
                }
                $result = $result.' <a href="'.route('productTransferRequest.print', $object->id).'" class="dropdown-item" title="In yêu cầu"><i class="fa fa-angle-right"></i> In yêu cầu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        $customers = Customer::getForSelect();
        return view($this->view.'.create', compact([]));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'status' => 'required|numeric|in:2,3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.customer_id' => 'required|exists:customers,id',
            'products.*.details.*.date_needed' => 'required|date|after:today',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.note' => 'required|max:255',
            'note' => 'nullable|max:255',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf',
        ];

        $translate =
            [
                'products.required' => 'Bắt buộc phải nhập',
                'products.min' => 'Bắt buộc phải nhập',
                'products.*.product_id.required' => 'Bắt buộc phải nhập',
                'products.*.unit_id.required' => 'Bắt buộc phải nhập',
                'products.*.details.required' => 'Bắt buộc phải nhập',
                'products.*.details.min' => 'Bắt buộc phải nhập',
                'products.*.details.*.customer_id.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.qty.numeric' => 'Không hợp lệ',
                'products.*.details.*.qty.min' => 'Không hợp lệ',
                'products.*.details.*.qty.max' => 'Không hợp lệ',
                'products.*.details.*.date_needed.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.date_needed.date' => 'Không hợp lệ',
                'products.*.details.*.date_needed.after' => 'Không hợp lệ',
                'products.*.details.*.note.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được nhập quá 255 ký tự',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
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
            $json->message = "Tạo yêu cầu thất bại!";
            return Response::json($json);
        }

        if (!$this->validateProducts($request->products)) {
            $json->success = false;
            $json->message = "Thông tin không hợp lệ!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->status = $request->status;
            $object->note = $request->note;


            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'product_transfer_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();

            $object->syncProducts($request->products);

            $json->success = true;
            if($object->status == 2) {
                $json->message = "Yêu cầu của bạn đã được gửi";
                $object->send();
            }

            if($object->status == 3) {
                $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa yêu cầu này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|numeric|in:2,3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.customer_id' => 'required|exists:customers,id',
            'products.*.details.*.date_needed' => 'required|date|after:today',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.note' => 'required|max:255',
            'note' => 'nullable|max:255',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf',
        ];

        $translate =
            [
                'products.required' => 'Bắt buộc phải nhập',
                'products.min' => 'Bắt buộc phải nhập',
                'products.*.product_id.required' => 'Bắt buộc phải nhập',
                'products.*.unit_id.required' => 'Bắt buộc phải nhập',
                'products.*.details.required' => 'Bắt buộc phải nhập',
                'products.*.details.min' => 'Bắt buộc phải nhập',
                'products.*.details.*.customer_id.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.qty.numeric' => 'Không hợp lệ',
                'products.*.details.*.qty.min' => 'Không hợp lệ',
                'products.*.details.*.qty.max' => 'Không hợp lệ',
                'products.*.details.*.date_needed.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.date_needed.date' => 'Không hợp lệ',
                'products.*.details.*.date_needed.after' => 'Không hợp lệ',
                'products.*.details.*.note.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được nhập quá 255 ký tự',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa yêu cầu thất bại!";
            return Response::json($json);
        }

        if (!$this->validateProducts($request->products)) {
            $json->success = false;
            $json->message = "Thông tin không hợp lệ!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->note = $request->note;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'product_transfer_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->syncProducts($request->products);

            $json->success = true;
            if($object->status == 2) {
                $json->message = "Yêu cầu của bạn đã được gửi";
                $object->send();
            }

            if ($object->status == 3) {
                $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForProductExportRequest(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForProductExportRequest($id);
        return Response::json($json);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = ThisModel::findOrFail($id);
        if (!$req->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $req->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->attachments = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;
        return Response::json($json);
    }

    public function print($id) {
        $req = ThisModel::where('id', $id)->firstOrFail();
        if (!$req->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_CHUYEN_HANG)->firstOrFail();
        $template = fillReport($template->template, $req->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function delete($id)
    {
        $req = ThisModel::findOrFail($id);

        if ($req->canEdit()) {
            $req->delete();
            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
        }

        return redirect()->back()->with($message);
    }

    public function validateProducts($products) {
        $arr = [];
        foreach($products as $p) {
            array_push($arr, $p['product_id']);
        }
        $unique_arr = array_unique($arr);
        if (count($unique_arr) != count($arr)) return false;
        return true;
    }

    public function reject(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors("Không có quyền");
        }

        $validate = Validator::make(
            $request->all(),
            [
                'comment' => 'required'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            return $this->responseErrors("Thao tác thất bại!", $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->status = 3;
            $object->comment = $request->comment;
            $object->approver_id = Auth::user()->id;
            $object->approved_time = Carbon::now();
            $object->save();

            $notification = new Notification();
            $notification->url = route("productTransferRequest.show", $object->id, false);
            $notification->content = Auth::user()->fullname.' vừa từ chối yêu cầu chuyển hàng: <b>'.$object->code.'</b>';
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;
            $notification->save();

            $notification->send();

            DB::commit();

            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
