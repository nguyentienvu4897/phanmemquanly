<?php

namespace App\Http\Controllers\Order;

use App\Helpers\NotificationHelper;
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
use App\Model\Order\BuyContractAnnex2;
use App\Model\Order\SummaryAnnex;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use App\Model\Common\ReportTemplate;

class BuyContractAnnex2Controller extends Controller
{
    public function index(Request $request) {
        $type = $request->type ?: 'index';
        return view('orders.buy_contract_annex2.index', compact(['type']));
    }

    public function forApprover(Request $request) {
        $type = $request->type ?: 'forApprover';
        return view('orders.buy_contract_annex2.approver_index', compact(['type']));
    }

    public function searchData(Request $request) {
        $objects = BuyContractAnnex2::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('code', function ($object) {
                return '<a href="'.route('buyContractAnnex2.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : null;
            })
            ->editColumn('approved_date', function ($object) {
                return $object->approved_date ? Carbon::parse($object->approved_date)->format('d/m/Y') : null;
            })
            ->editColumn('contract', function ($object) {
                $result = '<a href="'.route('buyContract2.show', $object->contract->id).'">'.$object->contract->code.'</a>';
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
                    $result = $result. ' <a href="'.route('buyContractAnnex2.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                    $result = $result. ' <a href="'.route('buyContractAnnex2.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['contract', 'status', 'action', 'code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show(Request $request, $id) {
        $object = BuyContractAnnex2::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $object = BuyContractAnnex2::getData($id);
        return view('orders.buy_contract_annex2.show', compact(['object']));
    }

    public function create() {
        return view('orders.buy_contract_annex2.create');
    }

    public function store(Request $request) {
        $rule = [
            'status' => 'required|in:3,2',
            'buy_contract2_id' => 'required|exists:buy_contract2,id',
            'code' => 'required|unique:buy_contract_annex2,code',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thêm mới thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new BuyContractAnnex2();
            $object->status = $request->status;
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->code = $request->code;
            $object->total_decrease = $request->total_decrease;
            $object->contract_value_before_annex = $request->contract_value_before_annex;
            $object->contract_value_after_annex = $request->contract_value_after_annex;
            $object->save();

            $object->syncProducts($request->products);

            $json->success = true;

            if ($object->status == 2) {
                NotificationHelper::sendNotifyWithPermission(
                    'Duyệt phụ lục hợp đồng mua hàng',
                    route('buyContractAnnex2.show', $object->id),
                    'Bạn có một phụ lục hợp đồng mua hàng cần duyệt từ '. auth()->user()->fullname
                );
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

    public function edit(Request $request, $id) {
        $object = BuyContractAnnex2::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = BuyContractAnnex2::getData($id);
        return view('orders.buy_contract_annex2.edit', compact(['object']));
    }

    public function update(Request $request, $id) {
        $object = BuyContractAnnex2::findOrFail($id);
        $json = new stdClass();
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }

        $rule = [
            'status' => 'required|in:3,2',
            'code' => 'required|unique:buy_contract_annex2,code,'.$id.',id',
            'buy_contract2_id' => 'required|exists:buy_contract2,id'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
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
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->code = $request->code;
            $object->status = $request->status;
            $object->total_decrease = $request->total_decrease;
            $object->contract_value_before_annex = $request->contract_value_before_annex;
            $object->contract_value_after_annex = $request->contract_value_after_annex;
            $object->save();

            $object->syncProducts($request->products);

            $json->success = true;
            if ($object->status == 2) {
                NotificationHelper::sendNotifyWithPermission(
                    'Duyệt phụ lục hợp đồng mua hàng',
                    route('buyContractAnnex2.show', $object->id),
                    'Bạn có một phụ lục hợp đồng mua hàng cần duyệt từ '. auth()->user()->fullname
                );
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
        $object = BuyContractAnnex2::findOrFail($id);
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
                $object->approved_date = Carbon::now();
                $object->approver_id = auth()->user()->id;
            }
            $object->save();

            foreach ($object->products as $product) {
                $buy_contract_product2 = $product->buy_contract_product2;
                $buy_contract_product2->annex_qty += $product->qty;
                $buy_contract_product2->available_qty -= $product->qty;
                $buy_contract_product2->save();
                foreach ($product->details as $detail) {
                    $buy_contract_detail2 = $detail->buy_contract_detail2;
                    $buy_contract_detail2->annex_qty += $detail->qty;
                    $buy_contract_detail2->available_qty -= $detail->qty;
                    $buy_contract_detail2->save();
                }
            }

            $json->success = true;
            $json->message = "Thao tác thành công";

            $notification = new Notification();
            $notification->url = route("buyContractAnnex2.show", $object->id, false);
            if ($object->status == 1) {
                $notification->content = Auth::user()->fullname." đã duyệt phụ lục giảm ".$object->index." cho hợp đồng mua hàng <b>".$object->contract->code."</b>";
            } else {
                $notification->content = Auth::user()->fullname." không duyệt phụ lục giảm cho hợp đồng mua hàng <b>".$object->contract->code."</b>";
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
        $annex = BuyContractAnnex2::findOrFail($id);
        if (!Auth::user()->canViewBuyContractAnnex2($annex)) return view('not_found');
        $report = ReportTemplate::findOrFail(ReportTemplate::DE_XUAT_DAT_HANG);
        $template = fillReport($report->template, $annex->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function delete(Request $request, $id) {
        $object = BuyContractAnnex2::query()->findOrFail($id);

        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền');
        }
        DB::beginTransaction();
        try {
            $object->product_details()->delete();
            $object->products()->delete();
            $object->delete();
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }
}
