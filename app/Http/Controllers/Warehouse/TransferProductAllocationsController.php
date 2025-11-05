<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;;
use App\Employee;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\TransferProductAllocation as ThisModel;
use App\Model\Warehouse\TransferProductAllocationDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportRequest;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class TransferProductAllocationsController extends Controller
{
    protected $view = 'warehouse.transfer_product_allocations';

    public function index() {
        $created_by = Employee::getAll();
        return view($this->view.'.index', compact(['created_by']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('transferProductAllocation.show', $object->id).'">'.$object->code.'</a>';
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
                    $result = $result.' <a href="'.route('transferProductAllocation.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                // $result = $result.' <a href="'.route('transferProductAllocation.print', $object->id).'" class="dropdown-item" title="In yêu cầu"><i class="fa fa-angle-right"></i> In yêu cầu</a>';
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
        if (!$import->canCreateTransferProductAllocation()) return view('not_found');
        $data = ProductImport::getDataForTransferProductAllocation($request->import_id);
        return view($this->view.'.create', compact(['data']));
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
            'products.*.requests.*.request_id' => 'required|exists:product_transfer_requests,id',
            'products.*.requests.*.customers' => 'required|array|min:0',
            'products.*.requests.*.customers.*.customer_id' => 'required|exists:customers,id',
            'products.*.requests.*.customers.*.allocate_qty' => 'required|numeric|min:0|max:999999999',
            'products.*.requests.*.customers.*.expire_date' => 'required|date|after_or_equal:tomorrow',
            'products.*.requests.*.customers.*.detail_id' => 'required|exists:product_transfer_request_product_details,id',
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
        if (!$product_import->canCreateTransferProductAllocation()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }

        $product_import_request = ProductImportRequest::findOrFail($product_import->product_import_request_id);

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->product_import_id = $request->product_import_id;
            $object->product_export_request_id = $product_import_request->product_export_request_id;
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
        $allocation = ThisModel::findOrFail($id);
        if (!$allocation->canView()) return view('not_found');
        $object = ThisModel::getData($id);
        return view($this->view.'.show', compact(['object', 'allocation']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ThisModel::getData($id);
        return view($this->view.'.edit', compact(['object']));
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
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
            'products.*.requests.*.request_id' => 'required|exists:product_transfer_requests,id',
            'products.*.requests.*.customers' => 'required|array|min:0',
            'products.*.requests.*.customers.*.customer_id' => 'required|exists:customers,id',
            'products.*.requests.*.customers.*.allocate_qty' => 'required|numeric|min:0|max:999999999',
            'products.*.requests.*.customers.*.expire_date' => 'required|date|after_or_equal:tomorrow',
            'products.*.requests.*.customers.*.detail_id' => 'required|exists:product_transfer_request_product_details,id',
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
}
