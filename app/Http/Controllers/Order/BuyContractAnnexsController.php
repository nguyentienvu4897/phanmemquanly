<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\BuyContractAnnex;
use App\Model\Order\SummaryAnnex;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use App\Model\Common\ReportTemplate;

class BuyContractAnnexsController extends Controller
{
    public function index(Request $request) {
        return view('orders.buy_contract_annexs.index');
    }

    public function forApprover(Request $request) {
        return view('orders.buy_contract_annexs.approver_index');
    }

    public function searchData(Request $request) {
        $objects = BuyContractAnnex::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->addColumn('annex_index', function ($object) {
                $index = 'Chưa có số';
                if (!empty($object->index)) {
                    $index = "Phụ lục ".$object->index;
                }
                return '<a href="'.route('buyContractAnnex.show', $object->id).'">'.$index.'</a>';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver->fullname;
            })
            ->editColumn('contract', function ($object) {
                $result = '<a href="'.route('buyContract.show', $object->contract->id).'">'.$object->contract->code.'</a>';
                return $result;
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
                    $result = $result. ' <a href="'.route('buyContractAnnex.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['contract', 'annex_index', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show(Request $request, $id) {
        $object = BuyContractAnnex::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $object = BuyContractAnnex::getData($id);
        return view('orders.buy_contract_annexs.show', compact(['object']));
    }

    public function edit(Request $request, $id) {
        $object = BuyContractAnnex::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = BuyContractAnnex::getData($id);
        return view('orders.buy_contract_annexs.edit', compact(['object']));
    }

    public function update(Request $request, $id) {
        $object = BuyContractAnnex::findOrFail($id);
        $json = new stdClass();
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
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
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->approver_id = $request->approver_id;
            $object->status = $request->status;
            $object->term = $request->term;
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

    public function approve(Request $request, $id) {
        $object = BuyContractAnnex::findOrFail($id);
        $json = new stdClass();
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => [
                Rule::requiredIf($request->status == 3),
                'max:255'
            ],
            'status' => 'required|in:1,3'
        ];

        $translate = [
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
            if ($object->status == 1) {
                $object->approved_time = Carbon::now();
                $summary_annex = SummaryAnnex::where('id', $object->summary_annex_id)->firstOrFail();
                $summary_annex->status = 1;
                $summary_annex->save();
                $summary_annex->approve();
            }
            $object->save();

            $json->success = true;
            $json->message = "Thao tác thành công";

            $notification = new Notification();
            $notification->url = route("buyContractAnnex.show", $object->id, false);
            if ($object->status == 1) {
                $notification->content = Auth::user()->fullname." đã duyệt phụ lục ".$object->index." cho hợp đồng <b>".$object->contract->code."</b>";
            } else {
                $notification->content = Auth::user()->fullname." không duyệt phụ lục điều chỉnh cho hợp đồng <b>".$object->contract->code."</b>";
            }
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print(Request $request, $id) {
        $annex = BuyContractAnnex::findOrFail($id);
        if (!Auth::user()->canViewBuyContractAnnex($annex)) return view('not_found');
        $report = ReportTemplate::findOrFail(ReportTemplate::DE_XUAT_DAT_HANG);
        $template = fillReport($report->template, $annex->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }
}
