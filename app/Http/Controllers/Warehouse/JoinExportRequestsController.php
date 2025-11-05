<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Contract;
use App\Model\Sale\Customer;
use App\Employee;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\JoinExportRequest as ThisModel;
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
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\JoinExportRequestProduct;
use App\Model\Warehouse\JoinExportRequestProductRecipe;
use App\Product;

class JoinExportRequestsController extends Controller
{
    protected $view = 'warehouse.join_export_requests';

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
                return '<a href="'.route('joinExportRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code.' - '.$object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                if ($object->approver){
                    return $object->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('warehouse', function ($object) {
                if (!$object->warehouse) return '';
                return $object->warehouse->code.' - '.$object->warehouse->name;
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
                    $result = $result.' <a href="'.route('joinExportRequest.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa </a>';
                }
                if ($object->canDelete()) {
                    $result = $result.' <a href="'.route('joinExportRequest.cancel', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    if ($object->is_export_direct) {
                        $result = $result.' <a href="'.route('productExport.create').'?join_export_request_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu xuất hàng"><i class="fa fa-angle-right"></i> Tạo phiếu xuất hàng</a>';
                    } else {
                        $result = $result.' <a href="'.route('warehouseExportRequest.create').'?join_export_request_id='.$object->id.'" class="dropdown-item" title="Tạo đề nghị xuất kho"><i class="fa fa-angle-right"></i> Tạo đề nghị xuất kho</a>';
                    }
                }

                // $result = $result.' <a href="'.route('joinExportRequest.print', $object->id).'" class="dropdown-item" title="In yêu cầu"><i class="fa fa-angle-right"></i> In yêu cầu</a>';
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
            'status' => 'required|in:2,3',
            'warehouse_id' => 'required_if:is_export_direct,0',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999|not_in:0',
            'products.*.unit_id' => 'required|exists:units,id',
            'note' => 'nullable|max:255',
            'products.*.recipe_products' => 'required|array|min:1',
            'products.*.recipe_products.*.qty' => 'required|numeric|min:0|max:999999|not_in:0',
            'products.*.recipe_products.*.base_qty' => 'required|numeric|min:0|max:999999|not_in:0',
            'products.*.recipe_products.*.unit_id' => 'required|exists:units,id',
        ];

        $translate =
            [
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'products.*.unit_id.required' => 'Bắt buộc chọn',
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

        if (!$this->validateProducts($request->products, $request->warehouse_id, $request->is_export_direct)) {
            $json->success = false;
            $json->message = "Kho không đủ hàng!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->warehouse_id = $request->warehouse_id;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->is_export_direct = $request->is_export_direct;
            $object->save();

            $object->generateCode();

            $object->syncProducts($request->products);

            $json->success = true;
            if ($object->status == 2) {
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

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa yêu cầu này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|in:2,3',
            'warehouse_id' => 'required_if:is_export_direct,0',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999',
            'products.*.unit_id' => 'required|exists:units,id',
            'note' => 'nullable|max:255',
            'products.*.recipe_products' => 'required|array|min:1',
            'products.*.recipe_products.*.qty' => 'required|numeric|min:0|max:999999',
            'products.*.recipe_products.*.base_qty' => 'required|numeric|min:0|max:999999',
            'products.*.recipe_products.*.unit_id' => 'required|exists:units,id',
        ];

        $translate =
            [
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'products.*.unit_id.required' => 'Bắt buộc chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo yêu cầu thất bại!";
            return Response::json($json);
        }

        if (!$this->validateProducts($request->products, $request->warehouse_id, $request->is_export_direct)) {
            $json->success = false;
            $json->message = "Kho không đủ hàng!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->note = $request->note;
            $object->warehouse_id = $request->warehouse_id;
            $object->is_export_direct = $request->is_export_direct;
            $object->save();

            $object->syncProducts($request->products);

            $json->success = true;
            if ($object->status == 2) {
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

    public function getDataForWarehouseExportRequest(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);
        return Response::json($json);
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_XUAT_GHEP)->firstOrFail();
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
        $object->status = 3;
        $object->save();

        $notification = new Notification();
        $notification->url = route("joinExportRequest.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối yêu cầu xuất ghép: <b>'.$object->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function cancel($id)
    {
        $object = ThisModel::findOrFail($id);

        if ($object->canDelete()) {
            JoinExportRequestProductRecipe::query()->where('join_export_request_id', $id)->delete();
            JoinExportRequestProduct::query()->where('parent_id', $id)->delete();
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
        $warehouse_export_request = WarehouseExportRequest::where('product_export_request_id', $id)->first();
        if ($warehouse_export_request) {
            $json->data = WarehouseExportRequestDetail::where('parent_id', $warehouse_export_request->id)
                ->where('need_export', true)
                ->get();
        } else {
            $json->data = [];
        }
        return Response::json($json);
    }

    public function validateProducts($products, $warehouse_id, $is_export_direct) {
        $arr = [];
        foreach($products as $p) {
            foreach($p['recipe_products'] as $rp) {
                $qty = $rp['qty'];
                $exist = array_find_index($arr, function($el) use ($rp) {
                    return $el['product_id'] == $rp['product_id'] && $el['unit_id'] == $rp['unit_id'];
                });
                if ($exist != -1) $arr[$exist]['qty'] += $qty;
                else array_push($arr, [
                    'product_id' => $rp['product_id'],
                    'unit_id' => $rp['unit_id'],
                    'qty' => $qty,
                ]);
            }
        }
        $user = auth()->user();
        foreach($arr as $a) {
            $params = [
                'unit_id' => $a['unit_id'],
            ];
            $accounting_warehouse_ids = AccountingWarehouse::query()
            ->where('warehouse_id', $warehouse_id)
            ->where('company_id', $user->info->company_id);
            if ($is_export_direct) {
                $company_id = $user->info->company_id;
                $accounting_warehouse_ids = AccountingWarehouse::query()
                ->where('company_id', $company_id)
                ->where('is_import_export_direct', 1);
            }
            $accounting_warehouse_ids = $accounting_warehouse_ids->pluck('id')->toArray();
            $stock = Product::getAccountingStockDetail($a['product_id'], $accounting_warehouse_ids, $params);
            if ($is_export_direct && isset($stock['in_stock'])) {
                $stock['in_stock'] = min($stock['in_warehouse'], $stock['import_direct']);
            }
            if (!$stock || $stock['in_stock'] < $a['qty']) return false;

        }
        return true;
    }
}
