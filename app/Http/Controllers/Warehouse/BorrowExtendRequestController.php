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
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\BorrowExtendRequest as ThisModel;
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
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use App\Product;
use App\Model\Common\Config;
use App\Helpers\NotificationHelper;

class BorrowExtendRequestController extends Controller
{
    protected $view = 'warehouse.borrow_extend_requests';

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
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
                return '<a href="'.route('borrowExtendRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('product_export_request', function ($object) {
                return '<a href="'.route('productExportRequest.show', $object->product_export_request->id).'">'.$object->product_export_request->code.'</a>';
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
            ->editColumn('return_date', function ($object) {
                return Carbon::parse($object->return_date)->format("d/m/Y");
            })
            ->editColumn('new_return_date', function ($object) {
                return Carbon::parse($object->new_return_date)->format("d/m/Y");
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y");
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ KT duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Không duyệt</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-danger status-span">Chờ TP duyệt</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-danger status-span">Chờ BGD duyệt</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canTPApprove() || $object->canApprove() || $object->canBGDApprove()) {
                    $result = $result .' <a href="'.route('borrowExtendRequest.show', $object->id).'" class="dropdown-item" title="Duyệt yêu cầu"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'product_export_request'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $approver_comments = [];
        if ($data->manager_approver_id && $data->manager_approved_comment) {
            $approver_comments[] = [
                'approver' => $data->manager_approver->fullname,
                'approver_comment' => $data->manager_approved_comment
            ];
        }
        if ($data->approver_id && $data->comment) {
            $approver_comments[] = [
                'approver' => $data->approver->fullname,
                'approver_comment' => $data->comment
            ];
        }
        $data->approver_comments = $approver_comments;
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'product_export_request_id' => 'required|exists:product_export_requests,id',
            'new_return_date' => 'required|date|after:today',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf',
        ];

        $translate =
            [
                'product_export_request_id.required' => 'Bắt buộc phải chọn',
                'contract_id.required' => 'Bắt buộc phải chọn',
                'new_return_date.required' => 'Bắt buộc phải chọn',
                'new_return_date.after' => 'Không hợp lệ',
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

        $config = Config::getConfig();
        $max_borrow = Carbon::now()->addDays($config->max_borrow_date);
        if ($request->new_return_date > $max_borrow) {
            $json->success = false;
            $json->message = "Không thể mượn quá ".$max_borrow->format('d/m/Y');
            return Response::json($json);
        }

        $parent = ProductExportRequest::find($request->product_export_request_id);
        if (!$parent->can_borrow_extend) {
            $json->success = false;
            $json->message = "Không thể gia hạn yêu cầu này!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->status = 4;
            $object->product_export_request_id = $request->product_export_request_id;
            $object->note = $request->note;
            $object->return_date = $parent->return_date;
            $object->new_return_date = $request->new_return_date;
            $object->company_id = Auth::user()->info->company_id;
            $object->department_id = Auth::user()->info->department_id;
            $object->part_id = Auth::user()->info->part_id;


            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'product_export_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();

            // $object->send();
            $content = 'Bạn có 1 phiếu yêu cầu gia hạn hàng mượn cần duyệt: <b>'.$object->code.'</b>';
            $url = route('borrowExtendRequest.show', $object->id, false);
            NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt hàng mượn', $url, $content, true);

            $json->success = true;
            $json->message = "Yêu cầu của bạn đã được gửi";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove() && !$object->canTPApprove() && !$object->canBGDApprove()) {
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
        if ($object->status == 5) {
            $object->board_of_manager_approver_id = Auth::user()->id;
            $object->board_of_manager_approved_time = Carbon::now();
            $object->board_of_manager_approved_comment = $request->comment;
        }
        if ($object->status == 4) {
            $object->manager_approver_id = Auth::user()->id;
            $object->manager_approved_time = Carbon::now();
            $object->manager_approved_comment = $request->comment;
        }
        if ($object->status == 2) {
            $object->comment = $request->comment;
            $object->approver_id = Auth::user()->id;
            $object->approved_time = Carbon::now();
        }
        $object->status = 3;
        $object->save();

        $notification = new Notification();
        $notification->url = route("borrowExtendRequest.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối yêu cầu gia hạn hàng mượn: <b>'.$object->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function approve(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove() && !$object->canTPApprove() && !$object->canBGDApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }

        $object->comment = $request->comment;
        $object->new_return_date = Carbon::createFromFormat('d/m/Y', $request->new_return_date)->format('Y-m-d');
        $object->approve($request->status);

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }
}
