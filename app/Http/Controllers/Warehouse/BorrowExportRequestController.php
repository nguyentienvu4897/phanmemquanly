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
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\BorrowExportRequest as ThisModel;
use App\Model\Warehouse\BorrowExportRequestProduct;
use App\Model\Warehouse\BorrowExportRequestProductDetail;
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
use App\Helpers\NotificationHelper;
use App\Model\Common\Notification;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use App\Product;
use App\Model\Product\Unit;

class BorrowExportRequestController extends Controller
{
    protected $view = 'warehouse.borrow_export_requests';

    public function index(Request $request) {
        $type = $request->get('type', '');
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
                return '<a href="'.route('borrowExportRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                if ($object->employee_create){
                    return $object->employee_create->info->department->code.' - '.$object->employee_create->fullname;
                }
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
                } else if ($object->status == 4) {
                    return '<span class="bg-danger status-span">Không duyệt</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                // if ($object->canEdit()) {
                //     $result = $result.' <a href="'.route('productExportRequest.edit', $object->id).'" class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa yêu cầu</a>';
                //     $result = $result.' <a href="'.route('productExportRequest.delete', $object->id).'" class="dropdown-item delete" title="Xóa yêu cầu"><i class="fa fa-angle-right"></i> Xóa yêu cầu</a>';
                // }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('borrowExport.create').'?borrow_export_request_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu xuất hàng mượn"><i class="fa fa-angle-right"></i> Tạo phiếu xuất hàng mượn</a>';
                }
                // $result = $result.' <a href="'.route('borrowExportRequest.print', $object->id).'" class="dropdown-item" title="In yêu cầu"><i class="fa fa-angle-right"></i> In yêu cầu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function edit(Request $request, $id) {
        // $object = ThisModel::findOrFail($id);
        // if (!$object->canEdit()) return view('not_found');
        // $data = ThisModel::getDataForEdit($id);
        // return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'products' => 'required|array|min:1',
            'products.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'required|max:255',
            'product_export_request_ids' => 'required|array|min:1',
            'product_export_request_ids.*' => 'required|exists:product_export_requests,id',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf',
        ];

        $translate =
            [
                'product_export_request_ids.required' => 'Bắt buộc phải chọn',
                'product_export_request_ids.min' => 'Bắt buộc phải chọn',
                'contract_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.details.*.qty.numeric' => 'Không hợp lệ',
                'products.*.details.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.details.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.details.*.qty.required' => 'Bắt buộc nhập',
                'note.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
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

        foreach ($request->product_export_request_ids as $id) {
            $export_request = ProductExportRequest::find($id);
            if (!$export_request->can_borrow_export) {
                $json->success = false;
                $json->message = "Có yêu cầu xuất mượn không hợp lệ!";
                return Response::json($json);
            }
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->status = 2;
            $object->note = $request->note;
            $object->company_id = auth()->user()->info->company_id;
            $object->department_id = auth()->user()->info->department_id;
            $object->part_id = auth()->user()->info->part_id;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'borrow_export_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            $object->generateCode();

            $object->product_export_requests()->sync($request->product_export_request_ids);

            $has_change = false;
            foreach ($request->products as $product) {
                if (!isset($product['details'])) continue;
                $pro = Product::findOrFail($product['product_id']);
                $unit = Unit::findOrFail($product['unit_id']);
                $p = new BorrowExportRequestProduct();
                $p->parent_id = $object->id;
                $p->product_id = $product['product_id'];
                $p->product_name = $pro->name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->name;
                $p->model_id = $pro->model_id;
                $p->model_name = $pro->model->name;
                $p->brand_id = $pro->brand_id;
                $p->brand_name = $pro->brand->name;
                $p->code = $pro->code;
                $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
                $p->qty = 0;
                $p->approved_qty = 0;
                $p->returned_qty = 0;
                $p->price = $product['price'];
                $p->export_price = 0;
                $p->save();
                $qty = 0;
                $total_export_price = 0;
                foreach ($product['details'] as $detail) {
                    if (!in_array($detail['product_export_request_id'], $request->product_export_request_ids)) {
                        DB::rollback();
                        $json->success = false;
                        $json->message = "Dữ liệu không hợp lệ";
                        return Response::json($json);
                    }
                    $request_product = ProductExportRequestDetail::where('parent_id', $detail['product_export_request_id'])
                        ->where('product_id', $p->product_id)
                        ->firstOrFail();
                    if (floor(($request_product->base_exported_qty - $request_product->borrow_returned_qty - $request_product->getReturningQty()) / $p->unit_coefficient) < $detail['qty']) {
                        DB::rollback();
                        $json->success = false;
                        $json->message = "Số lượng không hợp lệ";
                        return Response::json($json);
                    }
                    $qty += $detail['qty'];
                    $total_export_price += $detail['qty'] * $p->unit_coefficient * $request_product->export_price;
                    if ($detail['qty'] > 0) $has_change = true;
                    $d = new BorrowExportRequestProductDetail();
                    $d->parent_id = $p->id;
                    $d->request_id = $object->id;
                    $d->product_export_request_id = $detail['product_export_request_id'];
                    $d->product_export_request_detail_id = $request_product->id;
                    $d->unit_id = $request_product->unit_id;
                    $d->product_id = $p->product_id;
                    $d->qty = $detail['qty'];
                    $d->approved_qty = 0;
                    $d->save();
                }
                $p->qty = $qty;
                $p->export_price = $qty ? $total_export_price / $qty : 0;
                $p->save();
            }

            if (!$has_change) {
                DB::rollback();
                $json->success = false;
                $json->message = "Không có thay đổi";
                return Response::json($json);
            }

            $json->success = true;
            $json->message = "Yêu cầu của bạn đã được gửi";

            // $notifications = [];
            // foreach(Employee::withPermission('Kế toán kho') as $user) {
            //     $notification = Notification::create([
            //         'url' => route("borrowExportRequest.show", $object->id, false),
            //         'content' => Auth::user()->fullname." vừa tạo yêu cầu xuất hàng mượn: <b>".$object->code."</b>",
            //         'status' => 0,
            //         'receiver_id' => $user,
            //         'created_by' => Auth::user()->id,
            //         'created_at' => Carbon::now(),
            //         'updated_at' => Carbon::now()
            //     ]);

            //     Redis::publish("user_notification_".$user, messageFromNotification($notification));
            // }

            $content = Auth::user()->fullname." vừa tạo yêu cầu xuất hàng mượn: <b>".$object->code."</b>";
            $url = route("borrowExportRequest.show", $object->id, false);
            NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, $content);

            // $message = [
            //     'url' => route("borrowExportRequest.show", $object->id, false),
            //     'content' => Auth::user()->fullname." vừa tạo yêu cầu xuất hàng mượn: <b>".$object->code."</b>",
            //     'sender_name' => Auth::user()->fullname,
            //     'sender_avatar' => Auth::user()->avatar,
            //     'status' => 0,
            //     'created_at' => Carbon::now()
            // ];

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForBorrowExport(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForBorrowExport($id);
        return Response::json($json);
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_XUAT_HANG_MUON)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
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
        $object->approver_id = Auth::user()->id;
        $object->approved_time = Carbon::now();
        $object->status = 4;
        $object->save();

        $notification = new Notification();
        $notification->url = route("borrowExportRequest.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối yêu cầu xuất hàng mượn: <b>'.$object->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function getDataForReturn(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->canReturn()) {
            $json->success = false;
            $json->message = 'Không thể trả hàng cho yêu cầu này!';
            return Response::json($json);
        }
        $json->data = ThisModel::getDataForReturn($id);
        return Response::json($json);
    }

    // public function delete($id)
    // {
    //     $req = ProductExportRequest::findOrFail($id);

    //     if ($req->canEdit()) {
    //         ProductExportRequestDetail::where('parent_id', $id)->delete();
    //         $req->delete();
    //         $message = array(
    //             "message" => "Xóa thành công!",
    //             "alert-type" => "success"
    //         );
    //     } else {
    //         $message = array(
    //             "message" => "Không thể xóa!",
    //             "alert-type" => "warning"
    //         );
    //     }

    //     return redirect()->back()->with($message);
    // }

    // public function getApproveInfo($id) {
    //     $json = new stdClass();
    //     $json->success = true;
    //     $warehouse_export_request = WarehouseExportRequest::where('product_export_request_id', $id)->first();
    //     if ($warehouse_export_request) {
    //         $json->data = WarehouseExportRequestDetail::where('parent_id', $warehouse_export_request->id)->get();
    //     } else {
    //         $json->data = [];
    //     }
    //     return Response::json($json);
    // }
}
