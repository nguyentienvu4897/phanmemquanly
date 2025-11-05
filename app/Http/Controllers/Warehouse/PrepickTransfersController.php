<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\PrepickTransfer as ThisModel;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Product\ProductUnit;
use App\Employee;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Product;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;;
use Yajra\DataTables\DataTables;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Group;
use App\Model\Product\Origin;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\Barcode;
use App\Model\Product\ProductGroupClassify;
use App\Model\Sale\Customer;

class PrepickTransfersController extends Controller
{
    protected $view = 'warehouse.prepick_transfers';

    public function create(Request $request) {
        $warehouses = Warehouse::all();
        $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = ProductModel::where('status', 1)->select(['id', 'name'])->orderBy('name', 'desc')->get();
        $brands = Brand::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $manufactures = Manufacture::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $origins = Origin::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $groups = Group::where('status', 1)->select(['id', 'name'])->orderBy('created_at', 'desc')->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        $customers = Customer::where('status', 1)->select(['id', 'fullname', 'code'])->get();
        $employees = Employee::leftJoin('employee_infos as i', 'employees.employee_info_id', '=', 'i.id')
            ->leftJoin('departments as d', 'i.department_id', '=', 'd.id')
            ->select(['employees.id', 'i.fullname as name', 'd.code as department_code'])
            ->distinct()
            ->get();
        return view($this->view.'.create', compact(['warehouses', 'brands', 'manufactures', 'origins', 'groups',
            'groupClassify', 'models', 'scopes', 'chapters', 'job_groups', 'clusters', 'barcodes', 'customers', 'employees']));
    }

    public function index() {
        $warehouses = Warehouse::all();
        $employees = Employee::leftJoin('employee_infos as i', 'employees.employee_info_id', '=', 'i.id')
            ->leftJoin('departments as d', 'i.department_id', '=', 'd.id')
            ->select(['employees.id', 'i.fullname as name', 'd.code as department_code'])
            ->distinct()
            ->get();
        $customers = Customer::where('status', 1)->select(['id', 'fullname as name', 'code'])->get();
        return view($this->view.'.index', compact(['employees', 'customers', 'warehouses']));
    }

    public function forAccounting() {
        $warehouses = Warehouse::all();
        $customers = Customer::where('status', 1)->select(['id', 'fullname as name', 'code'])->get();
        return view($this->view.'.forAccounting', compact(['customers', 'warehouses']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('expire_date', function ($object) {
                return Carbon::parse($object->expire_date)->format("d/m/Y");
            })
            ->editColumn('product', function ($object) {
                return $object->product->code.' - '.$object->product->name;
            })
            ->editColumn('unit', function ($object) {
                return $object->unit->name;
            })
            ->editColumn('warehouse', function ($object) {
                return $object->warehouse->name;
            })
            ->editColumn('from_employee', function ($object) {
                return $object->from_employee->info->department->code.' - '.$object->from_employee->fullname;
            })
            ->editColumn('from_customer', function ($object) {
                return $object->from_customer->fullname;
            })
            ->editColumn('to_employee', function ($object) {
                return $object->to_employee->info->department->code.' - '.$object->to_employee->fullname;
            })
            ->editColumn('to_customer', function ($object) {
                return $object->to_customer->fullname;
            })
            ->editColumn('qty', function ($object) {
                return formatCurrency($object->qty);
            })
            ->editColumn('from_employee', function ($object) {
                return $object->from_employee->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '';
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Không duyệt</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canView()) {
                    $result = $result.' <a href="'.route('prepickTransfer.show', $object->id).'" class="dropdown-item" title="Xem chi tiết"><i class="fa fa-angle-right"></i> Xem chi tiết</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'warehouse_id' => 'required|exists:warehouses,id',
            'product_id' => 'required|exists:products,id',
            'to_employee_id' => 'required|exists:employees,id',
            'to_customer_id' => 'required|exists:customers,id',
            'qty' => 'required|numeric|min:1',
            'expire_date' => 'required|date|after:today',
            'from_prepick_stock_detail_id' => 'required|exists:prepick_stock_details,id'
        ];

        $translate =
            [
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'product_id.required' => 'Bắt buộc phải chọn',
                'to_employee_id.required' => 'Bắt buộc phải chọn',
                'to_customer_id.required' => 'Bắt buộc phải chọn',
                'from_prepick_stock_detail_id.required' => 'Bắt buộc phải chọn',
                'qty.required' => 'Bắt buộc phải nhập',
                'qty.min' => 'Bắt buộc phải nhập',
                'expire_date.required' => 'Bắt buộc phải nhập',
                'expire_date.date' => 'Không hợp lệ',
                'expire_date.after' => 'Không hợp lệ',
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

        $prepick_stock_detail = PrepickStockDetail::from('prepick_stock_details as psd')
            ->join('stocks as s', 'psd.stock_id', '=', 's.id')
            ->where('psd.id', $request->from_prepick_stock_detail_id)
            ->where('s.warehouse_id', $request->warehouse_id)
            ->where('s.product_id', $request->product_id)
            ->where('psd.employee_id', Auth::user()->id)
            ->select(['psd.*'])
            ->first();

        if (!$prepick_stock_detail || $prepick_stock_detail->qty < $request->qty) {
            $json->success = false;
            $json->message = "Số liệu không hợp lệ. Vui lòng kiểm tra lại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $warehouse = Warehouse::find($request->warehouse_id);
            $product = Product::find($request->product_id);

            $object = new ThisModel();
            $object->warehouse_id = $request->warehouse_id;
            $object->product_id = $request->product_id;
            $object->unit_id = $product->base_unit->id;
            $object->from_prepick_stock_detail_id = $request->from_prepick_stock_detail_id;
            $object->from_employee_id = Auth::user()->id;
            $object->from_customer_id = $prepick_stock_detail->customer_id;
            $object->to_employee_id = $request->to_employee_id;
            $object->to_customer_id = $request->to_customer_id;
            $object->qty = $request->qty;
            $object->expire_date = $request->expire_date;
            $object->note = $request->note;
            $object->status = 2;
            $object->save();

            $object->send();

            $json->success = true;
            $json->message = "Yêu cầu đã được gửi";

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
        $object->approver_id = Auth::user()->id;
        $object->approved_time = Carbon::now();
        $object->save();

        $notification = new Notification();
        $notification->url = route("prepickTransfer.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối yêu cầu điều chuyển hàng giữ của bạn';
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
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        if ($object->prepick_stock_detail->qty < $object->qty) {
            $json->success = false;
            $json->message = "Không đủ số lượng!";
            return Response::json($json);
        }

        $object->comment = $request->comment;
        $object->approver_id = Auth::user()->id;
        $object->approved_time = Carbon::now();
        $object->status = 1;
        $object->save();

        $object->updateWarehouse();

        $notification = new Notification();
        $notification->url = route("prepickTransfer.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa chấp nhận yêu cầu điều chuyển hàng giữ của bạn';
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }
}
