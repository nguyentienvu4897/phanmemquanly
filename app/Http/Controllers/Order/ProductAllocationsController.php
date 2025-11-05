<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\Model\Common\Province;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Company;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\ProductAllocation;
use App\Model\Order\ProductAllocationDetail;
use App\Model\Warehouse\ProductImport;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class ProductAllocationsController extends Controller
{
    public function index() {
        $created_by = ProductAllocation::leftJoin('employees', 'employees.id', '=', 'product_allocations.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        return view('orders.product_allocations.index', compact(['created_by']));
    }

    public function all() {
        return view('orders.product_allocations.all');
    }

    public function forAccounting() {
        $created_by = ProductAllocation::leftJoin('employees', 'employees.id', '=', 'product_allocations.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        return view('orders.product_allocations.forAccounting', compact(['created_by']));
    }

    public function searchData(Request $request) {
        $objects = ProductAllocation::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('productAllocation.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('product_import', function ($object) {
                return '<a href="'.route('productImport.show', $object->product_import->id).'">'.$object->product_import->code.'</a>';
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
                    $result = $result.' <a href="'.route('productAllocation.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                // $result = $result.' <a href="'.route('productAllocation.print', $object->id).'" class="dropdown-item" title="In yêu cầu"><i class="fa fa-angle-right"></i> In yêu cầu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'product_import'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        if (!$request->import_id) return view('not_found');
        $import = ProductImport::findOrFail($request->import_id);
        if (!$import->canCreateProductAllocation()) return view('not_found');
        $data = ProductImport::getDataForProductAllocation($request->import_id);
        return view('orders.product_allocations.create', compact(['data']));
    }

    public function store(Request $request) {
        $rule = [
            'product_import_id' => 'required|exists:product_imports,id',
            'note' => 'nullable|max:255',
            'products' => 'required|array|min:0',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.requests' => 'required|array|min:0',
            'products.*.requests.*.employee_id' => 'required|exists:employees,id',
            'products.*.requests.*.request_id' => 'required|exists:order_requests,id',
            'products.*.requests.*.customers' => 'required|array|min:0',
            'products.*.requests.*.customers.*.customer_id' => 'required|exists:customers,id',
            'products.*.requests.*.customers.*.allocate_qty' => 'required|numeric|min:0|max:999999999',
            'products.*.requests.*.customers.*.expire_date' => 'required|date|after_or_equal:tomorrow',
            'products.*.requests.*.customers.*.detail_id' => 'required|exists:order_request_product_details,id',
            'status' => 'required|in:1,3'
        ];

        $translate = [
            'product_import_id.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Không được nhập quá 255 ký tự',
            'products.*.requests.*.customers.*.allocate_qty.required' => 'Bắt buộc phải nhập',
            'products.*.requests.*.customers.*.allocate_qty.numeric' => 'Không hợp lệ',
            'products.*.requests.*.customers.*.allocate_qty.min' => 'Bắt buộc phải nhập',
            'products.*.requests.*.customers.*.allocate_qty.max' => 'Không được vượt quá 9 chữ số',
            'products.*.requests.*.customers.*.expire_date.required' => 'Bắt buộc phải nhập',
            'products.*.requests.*.customers.*.expire_date.date' => 'Không hợp lệ',
            'products.*.requests.*.customers.*.expire_date.after_or_equal' => 'Phải nhập ngày tương lai',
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

        $product_import = ProductImport::findOrFail($request->product_import_id);
        if (!$product_import->canCreateProductAllocation()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ProductAllocation();
            $object->product_import_id = $request->product_import_id;
            $object->order_notification_id = $product_import->order_notification_id;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->code = randomString(16);
            $object->save();

            $object->generateCode();

            if (!$object->validateDetails($request->products)) {
                DB::rollback();
                $json->success = false;
                $json->message = "Dữ liệu không hợp lệ!";
                return Response::json($json);
            }

            $object->syncDetails($request->products);

            if ($object->status == 1) {
                $json->message = "Phân bổ hoàn tất";
                // $object->approver_id = Auth::user()->id;
                // $object->approved_time = Carbon::now();
                // $object->save();
                $object->approve();
            }

            if ($object->status == 3) {
                $json->message = "Phiếu đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            $json->success = true;

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $allocation = ProductAllocation::findOrFail($id);
        if (!$allocation->canView()) return view('not_found');
        $object = ProductAllocation::getData($id);
        return view('orders.product_allocations.show', compact(['object', 'allocation']));
    }

    public function edit(Request $request, $id) {
        $object = ProductAllocation::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ProductAllocation::getData($id);
        return view('orders.product_allocations.edit', compact(['object']));
    }

    public function update(Request $request, $id) {
        $object = ProductAllocation::findOrFail($id);
        $json = new stdClass();
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'note' => 'nullable|max:255',
            'products' => 'required|array|min:0',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.requests' => 'required|array|min:0',
            'products.*.requests.*.employee_id' => 'required|exists:employees,id',
            'products.*.requests.*.request_id' => 'required|exists:order_requests,id',
            'products.*.requests.*.customers' => 'required|array|min:0',
            'products.*.requests.*.customers.*.customer_id' => 'required|exists:customers,id',
            'products.*.requests.*.customers.*.allocate_qty' => 'required|numeric|min:0|max:999999999',
            'products.*.requests.*.customers.*.expire_date' => 'required|date|after_or_equal:tomorrow',
            'products.*.requests.*.customers.*.detail_id' => 'required|exists:order_request_product_details,id',
            'status' => 'required|in:1,3'
        ];

        $translate = [
            'note.max' => 'Không được nhập quá 255 ký tự',
            'products.*.requests.*.customers.*.allocate_qty.required' => 'Bắt buộc phải nhập',
            'products.*.requests.*.customers.*.allocate_qty.numeric' => 'Không hợp lệ',
            'products.*.requests.*.customers.*.allocate_qty.min' => 'Bắt buộc phải nhập',
            'products.*.requests.*.customers.*.allocate_qty.max' => 'Không được vượt quá 9 chữ số',
            'products.*.requests.*.customers.*.expire_date.required' => 'Bắt buộc phải nhập',
            'products.*.requests.*.customers.*.expire_date.date' => 'Không hợp lệ',
            'products.*.requests.*.customers.*.expire_date.after_or_equal' => 'Phải nhập ngày tương lai',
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

        if (!$object->validateDetails($request->products)) {
            $json->success = false;
            $json->message = "Dữ liệu không hợp lệ!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->note = $request->note;
            $object->status = $request->status;
            $object->save();

            $object->syncDetails($request->products);

            if ($object->status == 1) {
                $json->message = "Phân bổ hoàn tất";
                // $object->approver_id = Auth::user()->id;
                // $object->approved_time = Carbon::now();
                // $object->save();
                $object->approve();
            }

            if ($object->status == 3) {
                $json->message = "Phiếu đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            $json->success = true;

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    // public function approve(Request $request, $id) {
    //     $object = ProductAllocation::findOrFail($id);
    //     $json = new stdClass();
    //     if (!$object->canApprove()) {
    //         $json->success = false;
    //         $json->message = "Không đủ quyền!";
    //         return Response::json($json);
    //     }
    //     $rule = [
    //         'comment' => [
    //             Rule::requiredIf($request->status == 3),
    //             'max:255'
    //         ],
    //         'status' => 'required|in:1,3'
    //     ];

    //     $translate = [
    //         'comment.required' => 'Bắt buộc phải nhập',
    //         'comment.max' => 'Không được nhập quá 255 ký tự',
    //     ];

    //     $validate = Validator::make(
    //         $request->all(),
    //         $rule,
    //         $translate
    //     );

    //     $json = new stdClass();

    //     if ($validate->fails()) {
    //         $json->success = false;
    //         $json->errors = $validate->errors();
    //         $json->message = "Thao tác thất bại!";
    //         return Response::json($json);
    //     }

    //     DB::beginTransaction();
    //     try {
    //         $object->comment = $request->comment;
    //         $object->status = $request->status;
    //         if ($object->status == 1) {
    //             $object->approver_id = Auth::user()->id;
    //             $object->approved_time = Carbon::now();
    //             $object->approve();
    //         }
    //         $object->save();

    //         $json->success = true;
    //         $json->message = "Thao tác thành công";

    //         $notification = new Notification();
    //         $notification->url = route("productAllocation.show", $object->id, false);
    //         if ($object->status == 1) {
    //             $notification->content = Auth::user()->fullname." đã duyệt phân bổ hàng <b>".$object->code."</b>";
    //         } else {
    //             $notification->content = Auth::user()->fullname." không duyệt phân bổ hàng <b>".$object->code."</b>";
    //         }
    //         $notification->status = 0;
    //         $notification->receiver_id = $object->created_by;
    //         $notification->created_by = Auth::user()->id;

    //         $notification->save();

    //         Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

    //         DB::commit();
    //         return Response::json($json);
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         throw new Exception($e->getMessage());
    //     }
    // }
}
