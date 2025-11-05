<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\Group;
use App\Model\Product\Category;
use App\Model\Common\Notification;
use App\Employee;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderRequestProduct;
use App\Model\Order\OrderNotification;
use App\Model\Order\OrderSummary;
use App\Model\Order\SummaryAnnex;
use App\Model\Order\BuyRequest;
use App\Model\Order\BuyContract;
use App\Model\Order\BuyContractAnnex;
use Yajra\DataTables\DataTables;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\ExcelExports\OrderSummaryQuotation;

class OrderSummariesController extends Controller
{
    public function index(Request $request) {
        $approver = OrderSummary::leftJoin('employees', 'employees.id', '=', 'order_summaries.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $brands = Brand::select(['id', 'name'])->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        return view('orders.order_summaries.index', compact(['approver', 'brands', 'suppliers']));
    }

    public function forApprover(Request $request) {
        $created_by = OrderSummary::leftJoin('employees', 'employees.id', '=', 'order_summaries.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $brands = Brand::select(['id', 'name'])->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        return view('orders.order_summaries.approver_index', compact(['created_by', 'brands', 'suppliers']));
    }

    public function forFirstApprover(Request $request) {
        $created_by = OrderSummary::leftJoin('employees', 'employees.id', '=', 'order_summaries.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $brands = Brand::select(['id', 'name'])->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        return view('orders.order_summaries.first_approver_index', compact(['created_by', 'brands', 'suppliers']));
    }

    public function ofDepartment(Request $request) {
        $created_by = OrderSummary::leftJoin('employees', 'employees.id', '=', 'order_summaries.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $first_approver = OrderSummary::leftJoin('employees', 'employees.id', '=', 'order_summaries.first_approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->where('order_summaries.first_approver_id', '!=', null)
            ->distinct()
            ->get();
        $approver = OrderSummary::leftJoin('employees', 'employees.id', '=', 'order_summaries.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $brands = Brand::select(['id', 'name'])->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        return view('orders.order_summaries.of_department', compact(['created_by', 'brands', 'suppliers', 'first_approver', 'approver']));
    }

    public function searchData(Request $request) {
        $orders = OrderSummary::searchByFilter($request);

        return Datatables::of($orders)
            ->editColumn('code', function ($order) {
                return '<a href="'.route('orderSummary.show', $order->id).'">'.$order->code.'</a>';
            })
            ->editColumn('created_at', function ($order) {
                return Carbon::parse($order->created_at)->format("d/m/Y");
            })
            ->editColumn('send_time', function ($order) {
                return $order->send_time ? Carbon::parse($order->send_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('first_approve_time', function ($order) {
                return $order->first_approve_time ? Carbon::parse($order->first_approve_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('created_by', function ($order) {
                return $order->employee_create->fullname;
            })
            ->editColumn('approver', function ($order) {
                return $order->approver->fullname;
            })
            ->editColumn('brand', function ($order) {
                return $order->brand->name;
            })
            ->editColumn('first_approver', function ($order) {
                return $order->first_approver ? $order->first_approver->fullname : '';
            })
            ->editColumn('status', function ($order) {
                if ($order->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($order->status == 2) {
                    return '<span class="bg-danger status-span">Chờ tiếp nhận</span>';
                } else if ($order->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($order->status == 4) {
                    return '<span class="bg-warning status-span">Đang đề xuất</span>';
                } else if ($order->status == 5) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($order->status == 0) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                }
            })
            ->addColumn('action', function ($order) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($order->canEdit()) {
                    $result = $result. ' <a href="'.route('orderSummary.edit', $order->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($order->canAdjust()) {
                    $result = $result. ' <a href="'.route('orderSummary.adjust', $order->id).'" class="dropdown-item" title="Điều chỉnh"><i class="fa fa-angle-right"></i> Điều chỉnh</a>';
                }
                if ($order->canPrintQuotation()) {
                    $result = $result. ' <a href="javascript:void(0)" class="dropdown-item printQuotation" data-id="'.$order->id.'" title="In yêu cầu báo giá"><i class="fa fa-angle-right"></i> In yêu cầu báo giá</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function approve(Request $request, $id) {
        $json = new stdClass();
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canApprove()) {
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
            $summary->comment = $request->comment;
            $summary->status = $request->status;
            $summary->first_approver_id = Auth::user()->id;

            if ($summary->status == 2) {
                $summary->first_approve_time = Carbon::now();
            }

            $summary->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("orderSummary.show", $summary->id, false);
            if ($summary->status == 2) $notification->content = Auth::user()->fullname." đã duyệt phiếu tổng hợp đặt hàng <b>$summary->code</b>";
            else if ($summary->status == 3) $notification->content = Auth::user()->fullname." không duyệt phiếu tổng hợp đặt hàng <b>$summary->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $summary->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$summary->created_by, messageFromNotification($notification));

            if ($summary->status == 2) {
                $approver_notification = new Notification();
                $approver_notification->url = route("orderSummary.show", $summary->id, false);
                $approver_notification->content = $summary->employee_create->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$summary->code."</b>";
                $approver_notification->status = 0;
                $approver_notification->receiver_id = $summary->approver_id;
                $approver_notification->created_by = $summary->created_by;

                $approver_notification->save();

                Redis::publish("user_notification_".$summary->approver_id, messageFromNotification($approver_notification));
            }

            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function reject(Request $request, $id) {
        $json = new stdClass();
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canSuggest()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'approver_comment' => 'required|max:255'
        ];

        $translate =
            [
                'approver_comment.required' => 'Bắt buộc phải nhập',
                'approver_comment.max' => 'Không được nhập quá 255 ký tự',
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
            $summary->approver_comment = $request->approver_comment;
            $summary->status = 3;
            $summary->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("orderSummary.show", $summary->id, false);
            $notification->content = Auth::user()->fullname." không duyệt phiếu tổng hợp đặt hàng <b>$summary->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $summary->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$summary->created_by, messageFromNotification($notification));

            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canView()) return view('not_found');
        $data = OrderSummary::getDataForShow($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        return view('orders.order_summaries.show', compact(['summary', 'suppliers', 'data']));
    }

    public function edit(Request $request, $id) {
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canEdit()) return view('not_found');
        $data = OrderSummary::getDataForEdit($id);
        return view('orders.order_summaries.edit', compact(['summary', 'data']));
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền";
            return Response::json($json);
        }

        $rule = [
            'status' => 'required|in:3,5',
            'approver_id' => 'required|exists:employees,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.qty' => 'required|numeric|min:0|max:9999',
            'products.*.addition' => 'required|numeric|min:0|max:9999',
            'products.*.reduction' => 'required|numeric|min:0|max:9999',
            'products.*.total_qty' => 'required|numeric|min:0|max:9999',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.request_id' => 'required|exists:order_requests,id',
            'products.*.details.*.reduction' => 'required|min:0|max:9999',
            'products.*.details.*.customers' => 'required|array|min:1',
            'products.*.details.*.customers.*.detail_id' => 'required|exists:order_request_product_details,id',
            'products.*.details.*.customers.*.reduction' => 'required|min:0|max:9999',
            'note' => 'nullable|max:255'
        ];

        $translate = [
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
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $summary->approver_id = $request->approver_id;
            $summary->status = $request->status;
            $summary->note = $request->note;
            if ($summary->status == 5) $summary->send_time = Carbon::now();
            $summary->save();

            $data = $summary->syncProducts($request->products);

            if (!$data['result']) {
                DB::rollback();
                $json->success = false;
                $json->message = "Dữ liệu không hợp lệ!";
                return Response::json($json);
            }

            $json->success = true;

            if ($summary->status == 5) {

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

                $notifications = [];
                foreach(Employee::withPermission('Duyệt đơn hàng theo hãng') as $user) {
                    $notification = [
                        'url' => route("orderSummary.show", $summary->id, false),
                        'content' => Auth::user()->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$summary->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $summary->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("orderSummary.show", $summary->id, false),
                    'content' => Auth::user()->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$summary->code."</b>",
                    'sender_name' => $summary->employee_create->fullname,
                    'sender_avatar' => $summary->employee_create->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("don_hang_hang", json_encode($message));
                $json->message = "Phiếu tổng hợp đặt hàng của bạn đã được gửi";
            } else {
                $json->message = "Phiếu tổng hợp đặt hàng của bạn đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function adjust(Request $request, $id) {
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canAdjust()) return view('not_found');
        $data = OrderSummary::getDataForEdit($id);
        return view('orders.order_summaries.adjust', compact(['summary', 'data']));
    }

    public function adjustStore(Request $request, $id) {
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canAdjust()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }

        $rule = [
            'status' => 'required|in:3,5',
            'approver_id' => 'required|exists:employees,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.qty' => 'required|numeric|min:0|max:9999',
            'products.*.addition' => 'required|numeric|min:0|max:9999',
            'products.*.reduction' => 'required|numeric|min:0|max:9999',
            'products.*.total_qty' => 'required|numeric|min:0|max:9999',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.request_id' => 'required|exists:order_requests,id',
            'products.*.details.*.reduction' => 'required|min:0|max:9999',
            'products.*.details.*.customers' => 'required|array|min:1',
            'products.*.details.*.customers.*.detail_id' => 'required|exists:order_request_product_details,id',
            'products.*.details.*.customers.*.reduction' => 'required|min:0|max:9999',
            'note' => 'nullable|max:255'
        ];

        $translate = [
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
            $new_summary = new OrderSummary();
            $new_summary->approver_id = $request->approver_id;
            $new_summary->brand_id = $summary->brand_id;
            $new_summary->order_notification_id = $summary->order_notification_id;
            $new_summary->code = randomString(16);
            $new_summary->status = $request->status;
            $new_summary->comment = $summary->comment;
            $new_summary->parent_id = $summary->id;
            $new_summary->note = $request->note;
            if ($new_summary->status == 5) $new_summary->send_time = Carbon::now();
            $new_summary->save();

            $new_summary->generateCode();

            $data = $new_summary->syncProducts($request->products);

            if (!$data['result']) {
                DB::rollback();
                $json->success = false;
                $json->message = "Dữ liệu không hợp lệ!";
                return Response::json($json);
            }

            $json->success = true;

            $summary->cancel();

            if ($new_summary->status == 5) {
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
                $notifications = [];
                foreach(Employee::withPermission('Duyệt đơn hàng theo hãng') as $user) {
                    $notification = [
                        'url' => route("orderSummary.show", $new_summary->id, false),
                        'content' => Auth::user()->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$new_summary->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $new_summary->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("orderSummary.show", $new_summary->id, false),
                    'content' => Auth::user()->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$new_summary->code."</b>",
                    'sender_name' => $new_summary->employee_create->fullname,
                    'sender_avatar' => $new_summary->employee_create->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("don_hang_hang", json_encode($message));
                $json->message = "Phiếu điều chỉnh đặt hàng của bạn đã được gửi";
            } else {
                $json->message = "Phiếu điều chỉnh đặt hàng của bạn đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function printQuotation(Request $request, $id) {
        if (empty($request->supplier)) return view('not_found');
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canView()) return view('not_found');
        if ($request->lang == 'en') $template = ReportTemplate::where('id', ReportTemplate::YCBG_NCC_EN)->firstOrFail();
        else $template = ReportTemplate::where('id', ReportTemplate::YCBG_NCC_VI)->firstOrFail();
        $template = fillReport($template->template, $summary->printQuotation($request->supplier, $request->contact_id, $request->lang, $request->export_type));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function exportQuotation(Request $request, $id) {
        if (empty($request->supplier)) return view('not_found');
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canView()) return view('not_found');
        return (new OrderSummaryQuotation)
            ->forData($summary->printQuotation($request->supplier, $request->contact_id, $request->lang, $request->export_type))
            ->forLanguage($request->lang ? $request->lang : 'vi')
            ->forType($request->export_type ? $request->export_type : '1')
            ->download('Bao_gia.xlsx');
    }

    public function buyRequest(Request $request, $id) {
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canSuggest()) return view('not_found');
        $summary = OrderSummary::getDataForShow($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])->orderBy('fullname', 'ASC')->get();
        return view('orders.order_summaries.buyRequest', compact(['summary', 'suppliers']));
    }

    public function validateLanguage(Request $request, $id) {
        $summary = OrderSummary::findOrFail($id);
        $json = new stdClass();
        $json->success = true;
        if ($summary->validateLanguage($request->lang)) {
            $json->valid = true;
            return Response::json($json);
        } else {
            $json->valid = false;
            $json->message = "Chưa đủ thông tin ngôn ngữ!";
            return Response::json($json);
        }
    }

    public function annex(Request $request, $id) {
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canAnnex()) return view('not_found');
        $data = OrderSummary::getDataForEdit($id);
        $contract = BuyContract::getDataForAnnex($summary->signed_contract->id);
        return view('orders.order_summaries.annex', compact(['summary', 'contract', 'data']));
    }

    public function annexStore(Request $request, $id) {
        $summary = OrderSummary::findOrFail($id);
        if (!$summary->canAnnex()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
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
            $annex = new SummaryAnnex();
            $annex->first_approver_id = $request->first_approver_id;
            $annex->approver_id = $request->approver_id;
            $annex->code = randomString(16);
            $annex->buy_contract_id = $summary->signed_contract->id;
            $annex->status = $request->status;
            $annex->parent_id = $summary->id;
            $annex->save();

            $annex->generateCode();

            $data = $annex->syncProducts($request->products);

            if (!$data['result']) {
                DB::rollback();
                $json->success = false;
                $json->message = "Dữ liệu không hợp lệ!";
                return Response::json($json);
            }

            $json->success = true;

            if ($annex->status == 5) {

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
                $notification->url = route("summaryAnnex.show", $annex->id, false);
                $notification->content = Auth::user()->fullname." đã gửi phụ lục điều chỉnh đặt hàng <b>".$annex->code."</b>(điều chỉnh cho phiếu <b>".$summary->code."</b>)";
                $notification->status = 0;
                $notification->receiver_id = $annex->first_approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$annex->first_approver_id, messageFromNotification($notification));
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
}
