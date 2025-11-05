<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Requests\ApprovePrepickExtendRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Quotation;
use App\Contract;
use App\Model\Sale\Customer;
use App\Employee;
use App\Product;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\PrepickExtendRequest as ThisModel;
use App\Model\Warehouse\PrepickExtendRequestDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\PrepickStockDetail;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\ExcelExports\PrepickExtendRequestExcel;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\Config;
use App\Helpers\CmcS3Helper;
use App\Model\Warehouse\ProductImportDirectDetail;

class PrepickExtendRequestController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.prepick_extend_requests';

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function forAccounting(Request $request) {
        $type = $request->get('type', 'accounting');

        return view($this->view.'.forAccounting', compact(['type']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('prepickExtendRequest.show', $object->id).'">'.$object->code.'</a>';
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
                    return '<span class="bg-warning status-span">Chờ KT duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-warning status-span">Chờ BGĐ duyệt</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-warning status-span">Chờ TP duyệt</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if($object->canEdit()) {
                    $result = $result .'<a href="'. route('prepickExtendRequest.edit', $object->id) .'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result .'<a href="' . route('prepickExtendRequest.delete', $object->id) . '" class="dropdown-item" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if($object->canApprove() || $object->canBKSApprove() || $object->canTPApprove()) {
                    $result = $result .' <a href="'.route('prepickExtendRequest.show', $object->id).'" class="dropdown-item" title="Duyệt yêu cầu"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if($object->canView()) {
                    $result = $result .'<a href="'. route('prepickExtendRequest.print', $object->id) .'" class="dropdown-item" title="In" target="_blank"><i class="fa fa-angle-right"></i> In</a>';
                    $result = $result .'<a href="' . route('prepickExtendRequest.export', $object->id) . '" class="dropdown-item" title="Xuất excel" target="_blank"><i class="fa fa-angle-right"></i> Xuất excel</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'contract'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        $data = ThisModel::getDataToCreate();
        return view($this->view.'.create', compact(['data']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object', 'data']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        if ($object->canApprove() || $object->canBKSApprove()) {
            $data = ThisModel::getDataForShowForApprove($id);
        } else {
            $data = ThisModel::getDataForShow($id);
        }
        
        $approver_comments = [];
        if ($data->manager_approver_id && $data->manager_approved_comment) {
            $approver_comments[] = [
                'approver' => $data->manager_approver->fullname,
                'approver_comment' => $data->manager_approved_comment
            ];
        }
        if ($data->board_of_manager_approver_id && $data->board_of_manager_approved_comment) {
            $approver_comments[] = [
                'approver' => $data->board_of_manager_approver->fullname,
                'approver_comment' => $data->board_of_manager_approved_comment
            ];
        }
        if ($data->approver_id && $data->approver_comment) {
            $approver_comments[] = [
                'approver' => $data->approver->fullname,
                'approver_comment' => $data->comment
            ];
        }
        $data->approver_comments = $approver_comments;
        return view($this->view.'.show', compact(['object', 'data']));
    }

    public function store(Request $request) {
        $rule = [
            'status' => 'required|in:5,3',
            'products' => 'required|array|min:1',
            'products.*.extend_qty' => 'required|numeric|min:0|max:999999',
            'products.*.new_expire_date' => 'required_if:products.*.need_extend,true|nullable|date|after:today',
            'note' => 'nullable|max:255',
            'attachments' => 'nullable|array|min:0',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];

        $translate =
            [
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.extend_qty.numeric' => 'Không hợp lệ',
                'products.*.extend_qty.min' => 'Phải lớn hơn 0',
                'products.*.extend_qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.extend_qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'products.*.new_expire_date.required_if' => 'Bắt buộc phải nhập',
                'products.*.new_expire_date.date' => 'Không hợp lệ',
                'products.*.new_expire_date.after' => 'Phải nhập ngày tương lai',
                'attachments.*.max' => 'File đính kèm không được quá 13 MB.',
                'attachments.*.mimes' => 'File đính kèm phải là file PDF, PNG, JPG, DOCX, DOC, XLS, XLSX, JPEG.',
                'attachments.*.required' => 'Bắt buộc phải đính kèm.',
            ];
        $products = json_decode($request->products, true);
        $data = $request->all();
        $data['products'] = $products;
        $validate = Validator::make(
            $data,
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

        $config = Config::getConfig();
        $max_prepick = Carbon::now()->addDays($config->max_prepick_date);
        foreach($products as $p) {
            if ($p['need_extend'] != 'true') continue;
            if ($p['new_expire_date'] > $max_prepick) {
                $json->success = false;
                $json->message = "Không thể giữ quá ".$max_prepick->format('d/m/Y');
                return Response::json($json);
            }
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->note = $request->note;
            $object->company_id = Auth::user()->info->company_id;
            $object->department_id = Auth::user()->info->department_id;
            $object->status = $request->status;

            $results = [];
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'prepick_extend_request');
            }
            $results[] = $object->attachments;
            $object->attachments = join(', ', $results);

            $object->save();
            $object->generateCode();

            if (!$object->validateProducts($products)['result']) {
                DB::rollBack();
                $json->success = false;
                $json->message = $object->validateProducts($products)['message'];
                return Response::json($json);
            }

            $object->syncProducts($products);

            $json->success = true;
            if($object->status == 5) {
                $json->message = "Yêu cầu của bạn đã được gửi";
                // $object->send();
                $content = 'Bạn có 1 phiếu yêu cầu gia hạn hàng giữ cần duyệt: <b>'.$object->code.'</b>';
                $url = route('prepickExtendRequest.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt hàng giữ', $url, $content, true);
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
            $json->mesage = "Bạn không có quyền sửa phiếu này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|in:5,3',
            'products' => 'required|array|min:1',
            'products.*.extend_qty' => 'required|numeric|min:0|max:999999',
            'products.*.new_expire_date' => 'required_if:products.*.need_extend,true|nullable|date|after:today',
            'note' => 'nullable|max:255',
            'attachments' => 'nullable|array|min:0',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];

        $translate =
            [
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.extend_qty.numeric' => 'Không hợp lệ',
                'products.*.extend_qty.min' => 'Phải lớn hơn 0',
                'products.*.extend_qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.extend_qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'products.*.new_expire_date.required_if' => 'Bắt buộc phải nhập',
                'products.*.new_expire_date.date' => 'Không hợp lệ',
                'products.*.new_expire_date.after' => 'Phải nhập ngày tương lai',
                'attachments.*.max' => 'File đính kèm không được quá 13 MB.',
                'attachments.*.mimes' => 'File đính kèm phải là file PDF, PNG, JPG, DOCX, DOC, XLS, XLSX, JPEG.',
                'attachments.*.required' => 'Bắt buộc phải đính kèm.',
            ];

        $products = json_decode($request->products, true);
        $data = $request->all();
        $data['products'] = $products;
        $validate = Validator::make(
            $data,
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        $config = Config::getConfig();
        $max_prepick = Carbon::now()->addDays($config->max_prepick_date);
        foreach($products as $p) {
            if ($p['need_extend'] != 'true') continue;
            if ($p['new_expire_date'] > $max_prepick) {
                $json->success = false;
                $json->message = "Không thể giữ quá ".$max_prepick->format('d/m/Y');
                return Response::json($json);
            }
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->note = $request->note;

            $results = [];
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'prepick_extend_request');
            }
            $results[] = $object->attachments;
            $object->attachments = join(', ', $results);

            $object->save();

            if (!$object->validateProducts($products)['result']) {
                DB::rollBack();
                $json->success = false;
                $json->message = $object->validateProducts($products)['message'];
                return Response::json($json);
            }

            $object->syncProducts($products);

            $json->success = true;
            if($object->status == 5) {
                $json->message = "Yêu cầu của bạn đã được gửi";

                $content = 'Bạn có 1 phiếu yêu cầu gia hạn hàng giữ cần duyệt: <b>'.$object->code.'</b>';
                $url = route('prepickExtendRequest.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt hàng giữ', $url, $content, true);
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

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove() && !$object->canBKSApprove() && !$object->canTPApprove()) {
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

        if ($object->status == 2) {
            $object->approver_id = Auth::user()->id;
            $object->approved_time = Carbon::now();
            $object->comment = $request->comment;
        }
        if ($object->status == 4) {
            $object->board_of_manager_approver_id = Auth::user()->id;
            $object->board_of_manager_approved_time = Carbon::now();
            $object->board_of_manager_approved_comment = $request->comment;
        }
        if ($object->status == 5) {
            $object->manager_approver_id = Auth::user()->id;
            $object->manager_approved_time = Carbon::now();
            $object->manager_approved_comment = $request->comment;
        }
        $object->status = 3;
        $object->save();

        $notification = new Notification();
        $notification->url = route("prepickExtendRequest.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối yêu cầu gia hạn hàng giữ: <b>'.$object->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function delete($id) {
        $object = ThisModel::findOrFail($id);

        DB::beginTransaction();
        try {
            if ($object->canEdit()) {
                PrepickExtendRequestDetail::where('parent_id', $object->id)->delete();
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
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
        }

        return redirect()->back()->with($message);
    }

    public function approve(ApprovePrepickExtendRequest $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove() && !$object->canBKSApprove() && !$object->canTPApprove()) {
            return $this->responseErrors('Không đủ quyền!');
        }

        $rule = [
            'products.*.new_expire_date' => 'required_if:products.*.need_extend,true|nullable|date|after:today',
        ];

        $data = $request->all();
        $data['products'] = json_decode($request->products, true);
        $validate = Validator::make(
            $data,
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $json = new stdClass();
            if ($request->status == 5) {
                if ($object->checkSwitchApprove()) {
                    $object->status = 4;
                    $object->manager_approver_id = auth()->user()->id;
                    $object->manager_approved_time = Carbon::now();
                    $object->save();
                    if ($object->status == 4) {
                        $json->message = "Yêu cầu đã được chuyển đến BGĐ";
                        $content = "Bạn có một yêu gia hạn hàng giữ cần duyệt: <b>".$object->code."</b>";
                        $url = route("prepickExtendRequest.show", $object->id, false);
                        NotificationHelper::sendNotifyWithPermission('Ban giám đốc duyệt hàng giữ', $url, $content);
                    }
                } else {
                    $object->status = 2;
                    $object->manager_approver_id = auth()->user()->id;
                    $object->manager_approved_time = Carbon::now();
                    $object->save();
                    $json->message = "Yêu cầu đã được chuyển đến Kế toán";
                    $content = "Bạn có một yêu gia hạn hàng giữ cần duyệt: <b>".$object->code."</b>";
                    $url = route("prepickExtendRequest.show", $object->id, false);
                    NotificationHelper::sendNotifyWithPermission('Kế toán duyệt hàng giữ', $url, $content);
                }

            }
            if ($request->status == 4) {
                $object->status = 2;
                $object->board_of_manager_approver_id = auth()->user()->id;
                $object->board_of_manager_approved_time = Carbon::now();
                $object->save();
                $json->message = "Yêu cầu đã được chuyển đến Kế toán";
                $content = "Bạn có một yêu gia hạn hàng giữ cần duyệt: <b>".$object->code."</b>";
                $url = route("prepickExtendRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán duyệt hàng giữ', $url, $content);
            }

            // cho phép cập nhật hạn giữ mới
            $object->syncProducts(json_decode($request->products, true));

            if (!$object->validateApproveProducts($object->products)['result']) {
                $message = $object->validateApproveProducts($object->products)['message'];
                return $this->responseErrors($message);
            }
            if ($request->status == 2) {
                $object->status = 1;
                $object->approver_id = Auth::user()->id;
                $object->approved_time = Carbon::now();
                $object->save();
                $object->updateWarehouse();
                $json->message = "Thao tác thành công!";
                $content = Auth::user()->fullname.' vừa duyệt yêu cầu gia hạn hàng giữ: <b>'.$object->code.'</b>';
                $url = route("prepickExtendRequest.show", $object->id, false);
                NotificationHelper::sendNotify($object->created_by, $url, $content);
            }
            $json->success = true;
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataToCreate(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $config = Config::getConfig();
        $employee_id = $request->employee_id ? $request->employee_id : Auth::user()->id;
        $date = addDays(Carbon::now(), $config->warning_day)->format('Y-m-d');

        $json->data = ThisModel::getDataToCreate($employee_id);
        return Response::json($json);
    }

    public function deleteFile(Request $request, $id)
    {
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

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_YEU_CAU_GIA_HAN_GIU)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $result = $object->print_data;

        return (new PrepickExtendRequestExcel())
            ->forData($result)
            ->download('phieu_yeu_cau_gia_han_giu.xlsx');
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_YEU_CAU_GIA_HAN_GIU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách yêu cầu gia hạn giữ';
        $result['COLSPAN'] = 7;
        $result['WIDTH'] = 790;

        return (new PrepickExtendRequestExcel())
            ->forData($result)
            ->download('danh_sach_yeu_cau_gia_han_giu.xlsx');
    }
}
