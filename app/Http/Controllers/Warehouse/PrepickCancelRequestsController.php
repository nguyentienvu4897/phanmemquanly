<?php

namespace App\Http\Controllers\Warehouse;

use App\Model\Warehouse\PrepickDetail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Sale\Customer;
use App\Employee;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\PrepickCancelRequest;
use App\Model\Warehouse\PrepickCancelRequestDetail;
use App\Model\Warehouse\PrepickCancel;
use App\Model\Warehouse\PrepickCancelDetail;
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

class PrepickCancelRequestsController extends Controller
{
    public function index(Request $request) {
        $type = $request->get('type', 'index');

        return view('warehouse.prepick_cancel_requests.index', compact(['type']));
    }

    public function forAccounting() {
        return view('warehouse.prepick_cancel_requests.forAccounting', compact([]));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = PrepickCancelRequest::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('prepickCancelRequest.show', $object->id).'">'.$object->code.'</a>';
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
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('prepickCancelRequest.edit', $object->id).'" class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa yêu cầu</a>';
                    $result = $result.' <a href="'.route('prepickCancelRequest.delete', $object->id).'" class="dropdown-item delete" title="Xóa yêu cầu"><i class="fa fa-angle-right"></i> Xóa yêu cầu</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('prepickCancel.create').'?prepick_cancel_request_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu hủy hàng giữ"><i class="fa fa-angle-right"></i> Tạo phiếu hủy hàng giữ</a>';
                }
                // $result = $result.' <a href="'.route('prepickCancelRequest.print', $object->id).'" class="dropdown-item" title="In yêu cầu"><i class="fa fa-angle-right"></i> In yêu cầu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        $customers = Customer::where('status', 1)->select(['id', 'fullname'])->get();
        return view('warehouse.prepick_cancel_requests.create', compact(['customers']));
    }

    public function edit(Request $request, $id) {
        $object = PrepickCancelRequest::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = PrepickCancelRequest::getDataForEdit($id);
        $customers = Customer::where('status', 1)->select(['id', 'fullname'])->get();
        return view('warehouse.prepick_cancel_requests.edit', compact(['data', 'object', 'customers']));
    }

    public function show(Request $request, $id) {
        $object = PrepickCancelRequest::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = PrepickCancelRequest::getDataForShow($id);
        return view('warehouse.prepick_cancel_requests.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'customer_id' => 'required|exists:customers,id',
            'status' => 'required|in:2,3',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255'
        ];

        $translate =
            [
                'customer_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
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

        DB::beginTransaction();
        try {
            $object = new PrepickCancelRequest();
            $object->code = randomString(20);
            $object->customer_id = $request->customer_id;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->save();

            $object->generateCode();

            if (!$object->validateProducts($request->products)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Số lượng không hợp lệ!";
                return Response::json($json);
            }

            $object->syncProducts($request->products);

            $json->success = true;
            if($object->status == 2) {
                $json->message = "Yêu cầu của bạn đã được gửi";

                $notifications = [];
                foreach(Warehouse::getAccountantIds($object->warehouse_id) as $user) {
                    $notification = [
                        'url' => route("prepickCancelRequest.show", $object->id, false),
                        'content' => Auth::user()->fullname." vừa tạo yêu cầu hủy hàng giữ: <b>".$object->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("prepickCancelRequest.show", $object->id, false),
                    'content' => Auth::user()->fullname." vừa tạo yêu cầu hủy hàng giữ: <b>".$object->code."</b>",
                    'sender_name' => Auth::user()->fullname,
                    'sender_avatar' => Auth::user()->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("ke_toan_kho".$object->warehouse_id, json_encode($message));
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
        $object = PrepickCancelRequest::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa yêu cầu này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|in:2,3',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255'
        ];

        $translate =
            [
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->note = $request->note;
            $object->save();

            if (!$object->validateProducts($request->products)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Số lượng không hợp lệ!";
                return Response::json($json);
            }

            $object->syncProducts($request->products);

            $json->success = true;
            if($object->status == 2) {
                $json->message = "Yêu cầu của bạn đã được gửi";

                $notifications = [];
                foreach(Warehouse::getAccountantIds($object->warehouse_id) as $user) {
                    $notification = [
                        'url' => route("prepickCancelRequest.show", $object->id, false),
                        'content' => Auth::user()->fullname." vừa tạo yêu cầu hủy hàng giữ: <b>".$object->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("prepickCancelRequest.show", $object->id, false),
                    'content' => Auth::user()->fullname." vừa tạo yêu cầu hủy hàng giữ: <b>".$object->code."</b>",
                    'sender_name' => Auth::user()->fullname,
                    'sender_avatar' => Auth::user()->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("ke_toan_kho".$object->warehouse_id, json_encode($message));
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

    public function getDataForPrepickCancel(Request $request, $id) {
        $json = new stdClass();
        $object = PrepickCancelRequest::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = PrepickCancelRequest::getDataForPrepickCancel($id);
        return Response::json($json);
    }

    public function print($id) {
        $object = PrepickCancelRequest::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_HUY_HANG_GIU)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $object = PrepickCancelRequest::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => 'required|max:255'
        ];

        $translate =
            [
                'comment.required' => 'Bắt buộc phải nhập',
                'comment.max' => 'Không được vượt quá 255 ký tự'
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        $object->comment = $request->comment;
        $object->status = 3;
        $object->save();

        $notification = new Notification();
        $notification->url = route("prepickCancelRequest.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối yêu cầu hủy hàng giữ: <b>'.$object->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function delete($id)
    {
        $object = PrepickCancelRequest::findOrFail($id);

        if ($object->canEdit()) {
            PrepickCancelRequestDetail::where('parent_id', $id)->delete();
            $object->delete();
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

    public function getApproveInfo($id) {
        $json = new stdClass();
        $json->success = true;
        $prepick_cancel = PrepickCancel::where('prepick_cancel_request_id', $id)->first();
        if ($prepick_cancel) {
            $json->data = PrepickCancelDetail::where('parent_id', $prepick_cancel->id)->get();
        } else {
            $json->data = [];
        }
        return Response::json($json);
    }

    public function searchProduct(Request $request) {
        $products = Product::from('products as p')
            ->leftJoin('prepick_details as pd', 'pd.product_id', '=', 'p.id')
            ->where('p.status', '!=', 0)
            ->where('pd.qty', '>', 0);

        if($request->employee_id) {
            $products = $products->where('pd.employee_id', $request->employee_id);
        } else {
            $products = $products->where('pd.employee_id', Auth::user()->id);
        }

        if($request->customer_id) {
            $products = $products->where('pd.customer_id', $request->customer_id);
        }

        if($request->company_id) {
            $products = $products->where('pd.company_id', $request->company_id);
        }

        if (!empty($request->name)) {
            $products = $products->where('p.name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->code)) {
            $products = $products->where('p.code', 'like', '%'.$request->code.'%');
        }
        $products = $products->with([
            'product_galleries', 'model', 'manufacture'
        ])
        ->select([
            'p.id', 'p.name', 'p.code', 'p.model_id', 'p.manufacture_id',
            DB::raw('SUM(pd.qty) as prepick_qty')
        ])
        ->groupBy([
            'p.id', 'p.name', 'p.code', 'p.model_id', 'p.manufacture_id',
        ])
        ->orderBy('p.name', 'asc');
        $result = Datatables::of($products)
            ->addColumn('product_name', function ($product) {
                return "<a href='javascript:void(0)' class='product_name'>$product->name</a>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Đặc điểm:</b></u></div>".
                        (empty($product->product_attributes) ? 'Chưa có đặc điểm' : $product->product_attributes)
                ."</div></div>";
            })
            ->editColumn('avatar', function ($product) {
                return $product->fancy_gallery;
            })
            ->editColumn('unit', function ($product) {
                return $product->base_unit->name;
            })
            ->editColumn('prepick_qty', function ($product) {
                return formatCurrency($product->prepick_qty);
            });

        return $result->addIndexColumn()
            ->rawColumns(['product_name', 'avatar'])
            ->make(true);
    }

}
