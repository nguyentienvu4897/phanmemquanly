<?php

namespace App\Http\Controllers\Order;

use App\Contract;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Product;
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
use App\Model\Order\InlandOrderRequest2;
use App\Model\Order\InlandOrderRequestProduct2;
use App\Model\Order\InlandOrderNotification2;
use App\Model\Order\InlandOrderSummary2 as ThisModel;
use App\Model\Order\InlandOrderSummaryProduct2;
use App\Model\Order\InlandOrderSummaryProductCustomerDetail2;
use App\Model\Order\InlandOrderSummaryProductDetail2;
use App\Model\Order\RuleInlandBuyContract;
use Yajra\DataTables\DataTables;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\ExcelExports\OrderSummaryQuotation;

class InlandOrderSummary2Controller extends Controller
{
    protected $view = 'orders.inland_order_summary2';

    public function index(Request $request) {
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();

        return view($this->view.'.index', compact(['suppliers']));
    }

    public function forApprover(Request $request) {
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        $ruleContracts = Contract::query()->where('type', Contract::HOP_DONG_NGUYEN_TAC)->get();
        return view($this->view.'.approver_index', compact(['suppliers', 'ruleContracts']));
    }

    public function forFirstApprover(Request $request) {
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        // $ruleContracts = Contract::query()->where('type', Contract::HOP_DONG_NGUYEN_TAC)->get();
        return view($this->view.'.first_approver_index', compact(['suppliers']));
    }

    public function ofDepartment(Request $request) {
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        $ruleContracts = Contract::query()->where('type', Contract::HOP_DONG_NGUYEN_TAC)->get();
        return view($this->view.'.of_department', compact(['suppliers', 'ruleContracts']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('inlandOrderSummary2.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('first_received_time', function ($object) {
                return $object->first_received_time ? Carbon::parse($object->first_received_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('first_approved_time', function ($object) {
                return $object->first_approved_time ? Carbon::parse($object->first_approved_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('received_time', function ($object) {
                return $object->received_time ? Carbon::parse($object->received_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('object', function ($object) {
                return $object->approver->fullname;
            })
            ->editColumn('brand', function ($object) {
                return $object->brand->name;
            })
            ->editColumn('manufacture', function ($object) {
                return $object->notification->manufacture ? $object->notification->manufacture->name : '';
            })
            ->editColumn('first_approver', function ($object) {
                return $object->first_approver ? $object->first_approver->fullname : '';
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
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
                } else if ($object->status == 0) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandOrderSummary2.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($object->canPrintQuotation()) {
                    $result = $result. ' <a href="javascript:void(0)" class="dropdown-item printQuotation" data-id="'.$object->id.'" title="In yêu cầu báo giá"><i class="fa fa-angle-right"></i> In yêu cầu báo giá</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function firstApprove(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canFirstApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'status' => 'required|numeric|in:2,3',
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'first_approver_comment' => 'required|max:255'
            ]);
        }

        $translate =
            [
                'first_approver_comment.required' => 'Bắt buộc phải nhập',
                'first_approver_comment.max' => 'Không được nhập quá 255 ký tự',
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
            $object->first_approver_comment = $request->first_approver_comment;
            $object->status = $request->status;
            $object->first_approver_id = Auth::user()->id;

            if ($object->status == 2) {
                $object->first_approved_time = Carbon::now();
                $object->received_time = Carbon::now();
            }

            $object->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("inlandOrderSummary2.show", $object->id, false);
            if ($object->status == 2) $notification->content = Auth::user()->fullname." đã duyệt phiếu tổng hợp đặt hàng <b>$object->code</b>";
            else if ($object->status == 3) $notification->content = Auth::user()->fullname." không duyệt phiếu tổng hợp đặt hàng <b>$object->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            if ($object->status == 2) {
                $approver_notification = new Notification();
                $approver_notification->url = route("inlandOrderSummary2.show", $object->id, false);
                $approver_notification->content = $object->employee_create->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$object->code."</b>";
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

    public function reject(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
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
            $object->approver_comment = $request->approver_comment;
            $object->status = 3;
            $object->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("inlandOrderSummary2.show", $object->id, false);
            $notification->content = Auth::user()->fullname." không duyệt phiếu tổng hợp đặt hàng <b>$object->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        return view($this->view.'.show', compact(['object', 'suppliers', 'data']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object', 'data']));
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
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
            'products.*.details.*.inland_order_request2_id' => 'required|exists:inland_order_request2,id',
            'products.*.details.*.reduction' => 'required|min:0|max:9999',
            'products.*.details.*.customers' => 'required|array|min:1',
            'products.*.details.*.customers.*.detail_id' => 'required|exists:inland_order_request_product_detail2,id',
            'products.*.details.*.customers.*.reduction' => 'required|min:0|max:9999',
            'products.*.details.*.customers.*.reduction_note' => 'required_unless:products.*.details.*.customers.*.reduction,0',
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
            'products.*.details.*.customers.*.reduction_note.required_unless' => 'Ghi chú bắt buộc nhập'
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
            $object->approver_id = $request->approver_id;
            $object->status = $request->status;
            $object->note = $request->note;
            if ($object->status == 5) $object->first_received_time = Carbon::now();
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

                $reduced_requests = InlandOrderRequest2::whereIn('id', $data['reduced_requests'])->get();
                foreach($reduced_requests as $req) {
                    $notification = new Notification();
                    $notification->url = route("inlandOrderRequest2.show", $req->id, false);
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
                        'url' => route("inlandOrderSummary2.show", $object->id, false),
                        'content' => Auth::user()->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$object->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $object->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("inlandOrderSummary2.show", $object->id, false),
                    'content' => Auth::user()->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$object->code."</b>",
                    'sender_name' => $object->employee_create->fullname,
                    'sender_avatar' => $object->employee_create->avatar,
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

    public function printQuotation(Request $request, $id) {
        if (empty($request->supplier)) return view('not_found');
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        if ($request->export_type == 3) $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_BG_CALTEXT)->firstOrFail();
        else if ($request->export_type == 4) $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_BG_JX)->firstOrFail();
        else if ($request->lang == 'en') $template = ReportTemplate::where('id', ReportTemplate::YCBG_NCC_EN)->firstOrFail();
        else $template = ReportTemplate::where('id', ReportTemplate::YCBG_NCC_VI)->firstOrFail();

        $vat = empty($request->vat) ? 0 : $request->vat;
        $place = empty($request->place) ? '' : $request->place;
        $order_type = empty($request->order_type) ? '' : $request->order_type;
        $note = empty($request->note) ? '' : $request->note;
        $po_number = empty($request->po_number) ? '' : $request->po_number;

        $template = fillReport($template->template, $object->printQuotation($request->supplier, $request->contact_id, $request->lang, $request->export_type, $vat, $place, $order_type, $note, $po_number, $request->contract_id));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function exportQuotation(Request $request, $id) {
        if (empty($request->supplier)) return view('not_found');
        $object = ThisModel::findOrFail($id);
        $vat = empty($request->vat) ? 0 : $request->vat;
        $place = empty($request->place) ? '' : $request->place;
        $order_type = empty($request->order_type) ? '' : $request->order_type;
        $note = empty($request->note) ? '' : $request->note;
        $po_number = empty($request->po_number) ? '' : $request->po_number;
        if (!$object->canView()) return view('not_found');
        return (new OrderSummaryQuotation)
            ->forData($object->printQuotation($request->supplier, $request->contact_id, $request->lang, $request->export_type, $vat, $place, $order_type, $note, $po_number))
            ->forLanguage($request->lang ? $request->lang : 'vi')
            ->forType($request->export_type ? $request->export_type : '1')
            ->download('Bao_gia.xlsx');
    }

    public function validateLanguage(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        $json->success = true;
        if ($object->validateLanguage($request->lang)) {
            $json->valid = true;
            return Response::json($json);
        } else {
            $json->valid = false;
            $json->message = "Chưa đủ thông tin ngôn ngữ!";
            return Response::json($json);
        }
    }

    public function getDataForContract(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể duyệt đơn hàng hãng này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForContract($id);
        return Response::json($json);
    }

    public function getDataForArrive(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canCreateProductArrivedNotify()) {
            $json->success = false;
            $json->message = "Không thể tạo phiếu báo hàng về cho đơn hàng này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForArrive($id);
        return Response::json($json);
    }

    public function useRuleInlandBuyContract(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể duyệt đơn hàng hãng này";
            return Response::json($json);
        }
        if (!$request->contract_id) {
            $json->success = false;
            $json->message = "Chưa chọn hợp đồng";
            return Response::json($json);
        }
        $can_use = $object->canUseContract($request->contract_id);
        if (!$can_use->success) {
            return Response::json($can_use);
        }
        DB::beginTransaction();
        try {
            $object->type = ThisModel::HDNT;
            $object->rule_inland_buy_contract_id = $request->contract_id;
            $object->save();
            $object->approve();
            $json->success = true;
            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
