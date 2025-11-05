<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Model\Common\Notification;
use App\Employee;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\SummaryAnnex;
use App\Model\Order\BuyContractAnnex;
use App\Model\Order\OrderRequest;
use Yajra\DataTables\DataTables;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class SummaryAnnexsController extends Controller
{
    public function index(Request $request) {
        return view('orders.summary_annexs.index');
    }

    public function forApprover(Request $request) {
        return view('orders.summary_annexs.approver_index');
    }

    public function forFirstApprover(Request $request) {
        return view('orders.summary_annexs.first_approver_index');
    }

    public function searchData(Request $request) {
        $objects = SummaryAnnex::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('summaryAnnex.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('parent', function ($object) {
                return '<a href="'.route('orderSummary.show', $object->parent->id).'">'.$object->parent->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver->fullname;
            })
            ->editColumn('first_approver', function ($object) {
                return $object->first_approver->fullname;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ tiếp nhận</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('summaryAnnex.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'parent', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function approve(Request $request, $id) {
        $json = new stdClass();
        $object = SummaryAnnex::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'status' => 'required|numeric|in:2,3',
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'comment' => 'required|max:255'
            ]);
        }

        $translate =
            [
                'comment.required' => 'Bắt buộc phải nhập',
                'comment.max' => 'Không được nhập quá 255 ký tự',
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
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->comment = $request->comment;
            $object->status = $request->status;
            $object->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("summaryAnnex.show", $object->id, false);
            if ($object->status == 2) $notification->content = Auth::user()->fullname." đã duyệt phụ lục điều chỉnh đặt hàng <b>$object->code</b>";
            else if ($object->status == 3) $notification->content = Auth::user()->fullname." không duyệt phụ lục điều chỉnh đặt hàng <b>$object->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            if ($object->status == 2) {
                $approver_notification = new Notification();
                $approver_notification->url = route("summaryAnnex.show", $object->id, false);
                $approver_notification->content = $object->employee_create->fullname." đã gửi phụ lục điều chỉnh đặt hàng <b>".$object->code."</b>";
                $approver_notification->status = 0;
                $approver_notification->receiver_id = $object->approver_id;
                $approver_notification->created_by = $object->created_by;

                $approver_notification->save();

                Redis::publish("user_notification_".$object->approver_id, messageFromNotification($approver_notification));
            }

            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = SummaryAnnex::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = SummaryAnnex::getDataForShow($id);
        return view('orders.summary_annexs.show', compact(['object', 'data']));
    }

    public function edit(Request $request, $id) {
        $object = SummaryAnnex::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = SummaryAnnex::getDataForEdit($id);
        return view('orders.summary_annexs.edit', compact(['object', 'data']));
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = SummaryAnnex::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền";
            return Response::json($json);
        }

        $rule = [
            'status' => 'required|in:3,5',
            'approver_id' => 'required|exists:employees,id',
            'first_approver_id' => 'required|exists:employees,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.qty' => 'required|numeric|min:0|max:9999',
            'products.*.addition' => 'required|numeric|min:0|max:9999',
            'products.*.reduction' => 'required|numeric|min:0|max:9999',
            'products.*.total_qty' => 'required|numeric|min:0|max:9999',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.request_id' => 'required|exists:order_requests,id',
            'products.*.details.*.reduction' => 'required|min:0|max:9999',
            'products.*.details.*.customers' => 'required|array|min:1',
            'products.*.details.*.customers.*.detail_id' => 'required|exists:order_request_product_details,id',
            'products.*.details.*.customers.*.reduction' => 'required|min:0|max:9999',
        ];

        $translate = [
            'first_approver_id.required' => 'Bắt buộc phải nhập',
            'approver_id.required' => 'Bắt buộc phải nhập',
            'products.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.qty.numeric' => 'Không hợp lệ',
            'products.*.qty.min' => 'Không hợp lệ',
            'products.*.qty.max' => 'Không hợp lệ',
            'products.*.addition.required' => 'Bắt buộc phải nhập',
            'products.*.addition.numeric' => 'Không hợp lệ',
            'products.*.addition.min' => 'Không hợp lệ',
            'products.*.addition.max' => 'Không hợp lệ',
            'products.*.reduction.required' => 'Bắt buộc phải nhập',
            'products.*.reduction.numeric' => 'Không hợp lệ',
            'products.*.reduction.min' => 'Không hợp lệ',
            'products.*.reduction.max' => 'Không hợp lệ',
            'products.*.total_qty.required' => 'Bắt buộc phải nhập',
            'products.*.total_qty.numeric' => 'Không hợp lệ',
            'products.*.total_qty.min' => 'Không hợp lệ',
            'products.*.total_qty.max' => 'Không hợp lệ',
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
            $json->message = "Tổng hợp thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->first_approver_id = $request->first_approver_id;
            $object->approver_id = $request->approver_id;
            $object->status = $request->status;
            $object->save();

            $data = $object->syncProducts($request->products);

            if (!$data['result']) {
                DB::rollback();
                $json->success = false;
                $json->message = "Dữ liệu không hợp lệ!";
                return Response::json($json);
            }

            $json->success = true;

            if ($object->status == 5) {

                $reduced_requests = OrderRequest::whereIn('id', $data['reduced_requests'])->get();
                foreach($reduced_requests as $req) {
                    $notification = new Notification();
                    $notification->url = route("orderRequest.show", $req->id, false);
                    $notification->content = "Phiếu yêu cầu đặt hàng <b>".$req->code."</b> có điều chỉnh số lượng";
                    $notification->status = 0;
                    $notification->receiver_id = $req->created_by;
                    $notification->created_by = Auth::user()->id;

                    $notification->save();

                    Redis::publish("user_notification_".$req->created_by, messageFromNotification($notification));
                }

                $notification = new Notification();
                $notification->url = route("summaryAnnex.show", $object->id, false);
                $notification->content = Auth::user()->fullname." đã gửi phụ lục điều chỉnh đặt hàng <b>".$object->code."</b>(điều chỉnh cho phiếu <b>".$object->parent->code."</b>)";
                $notification->status = 0;
                $notification->receiver_id = $object->first_approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$object->first_approver_id, messageFromNotification($notification));
                $json->message = "Phụ lục điều chỉnh đặt hàng của bạn đã được gửi";
            } else {
                $json->message = "Phụ lục điều chỉnh đặt hàng của bạn đã được lưu. Bạn cần gửi để được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function annexContract(Request $request, $id) {
        $object = SummaryAnnex::findOrFail($id);
        if (!$object->canAnnexContract()) return view('not_found');
        $data = SummaryAnnex::getDataForShow($id);
        return view('orders.summary_annexs.annex_contract', compact(['object', 'data']));
    }

    public function annexContractStore(Request $request, $id) {
        $json = new stdClass();
        $summary_annex = SummaryAnnex::findOrFail($id);
        if (!$summary_annex->canAnnexContract()) {
            $json->success = false;
            $json->message = "Không đủ quyền";
            return Response::json($json);
        }

        $rule = [
            'status' => 'required|in:3,2',
            'approver_id' => 'required|exists:employees,id',
        ];

        $translate = [
            'approver_id.required' => 'Bắt buộc phải nhập',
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
            $object = new BuyContractAnnex();
            $object->approver_id = $request->approver_id;
            $object->status = $request->status;
            $object->term = $request->term;
            $object->summary_annex_id = $summary_annex->id;
            $object->buy_contract_id = $summary_annex->buy_contract_id;
            $object->save();

            $json->success = true;

            if ($object->status == 2) {
                $notification = new Notification();
                $notification->url = route("buyContractAnnex.show", $object->id, false);
                $notification->content = Auth::user()->fullname." đã gửi phụ lục điều chỉnh cho hợp đồng mua hàng <b>".$object->contract->code."</b>)";
                $notification->status = 0;
                $notification->receiver_id = $object->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$object->approver_id, messageFromNotification($notification));
                $json->message = "Phụ lục của bạn đã được gửi";
            } else {
                $json->message = "Phụ lục của bạn đã được lưu. Bạn cần gửi để được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
