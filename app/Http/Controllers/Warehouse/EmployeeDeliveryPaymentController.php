<?php

namespace App\Http\Controllers\Warehouse;

use App\Helpers\CmcS3Helper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\EmployeeDeliveryPayment as ThisModel;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseImport;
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
use App\Product;

class EmployeeDeliveryPaymentController extends Controller
{
    protected $view = 'warehouse.employee_delivery_payments';

    public function index() {
        return view($this->view.'.index', compact([]));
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
                return '<a href="'.route('employeeDeliveryPayment.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('for_employee', function ($object) {
                return $object->for_employee ? ($object->for_employee->info->department->code.' - '.$object->for_employee->fullname) : '';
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
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('employeeDeliveryPayment.approveForm', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                $result = $result.' <a href="'.route('employeeDeliveryPayment.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getDetails(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $data = DeliveryTrip::getDataForEmployeePayment($request);

        $json->data = [
            'details' => $data,
        ];
        return Response::json($json);
    }

    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function approveForm(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.approveForm', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'employee_id' => 'required|exists:employees,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after:from_date',
            'details' => 'required|array|min:1|max:9999',
            'details.*.warehouse_export_id' => 'required_without:details.*.warehouse_import_id|nullable|exists:warehouse_exports,id',
            'details.*.warehouse_import_id' => 'required_without:details.*.warehouse_export_id|nullable|exists:warehouse_imports,id',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf',
        ];

        $translate =
            [
                'employee_id.required' => 'Bắt buộc phải chọn',
                'from_date.required' => 'Bắt buộc phải chọn',
                'to_date.required' => 'Bắt buộc phải chọn',
                'to_date.after' => 'Phải lớn hơn ngày bắt đầu',
                'details.required' => 'Bắt buộc phải chọn',
                'details.array' => 'Không hợp lệ',
                'details.min' => 'Bắt buộc phải chọn',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $detail_valid = $this->validateDetails($request->details);
        if (!$detail_valid->success) {
            return Response::json($detail_valid);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->status = 2;
            $object->employee_id = $request->employee_id;
            $object->from_date = $request->from_date;
            $object->to_date = $request->to_date;
            $object->note = $request->note;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'employee_delivery_payments');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();

            $object->syncDetails($request->details);

            $object->send();

            $json->success = true;
            $json->message = "Đề nghị của bạn đã được gửi";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = 'Không có quyền';
            return Response::json($json);
        }

        $rule = [
            'details' => 'required|array|min:1|max:9999',
            'details.*.id' => 'required|exists:employee_delivery_payment_details,id',
            'details.*.trip_details' => 'required|array|min:1',
            'details.*.trip_details.*.id' => 'required|exists:employee_delivery_payment_detail_trips,id',
            'details.*.trip_details.*.approved_payer_employee_amount' => 'required|numeric|min:0',
            'details.*.trip_details.*.approved_payer_company_amount' => 'required|numeric|min:0',
        ];

        $translate =
            [
                'details.required' => 'Bắt buộc phải chọn',
                'details.array' => 'Không hợp lệ',
                'details.min' => 'Bắt buộc phải chọn',
                'details.*.trip_details.array' => 'Không hợp lệ',
                'details.*.trip_details.min' => 'Bắt buộc phải chọn',
                'details.*.trip_details.*.approved_payer_employee_amount.required' => 'Bắt buộc phải nhập',
                'details.*.trip_details.*.approved_payer_employee_amount.min' => 'Không được nhập âm',
                'details.*.trip_details.*.approved_payer_company_amount.required' => 'Bắt buộc phải nhập',
                'details.*.trip_details.*.approved_payer_company_amount.min' => 'Không được nhập âm',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Duyệt thất bại!";
            return Response::json($json);
        }

        $detail_valid = $this->validateDetails($request->details, 'approve');
        if (!$detail_valid->success) {
            return Response::json($detail_valid);
        }

        DB::beginTransaction();
        try {

            $object->approve($request->details);

            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = $object->print_template;
        return view('print_landscape', compact('template'));
    }

    public function validateDetails($details, $mode = 'create') {
        $json = new stdClass();
        $json->success = true;
        $empty = true;
        foreach($details as $d) {
            $object = null;
            if (($mode == 'create' && $d['need_payment'] == 'true') || $mode == 'approve') $empty = false;
            else continue;
            if (isset($d['warehouse_import_id'])) {
                $object = WarehouseImport::findOrFail($d['warehouse_import_id']);
            } else {
                $object = WarehouseExport::findOrFail($d['warehouse_export_id']);
            }
            if ($object->status != 1) {
                $json->success = false;
                $json->message = 'Phiếu '.$object->code.' chưa được hạch toán';
                return $json;
            }
            if ($object->employee_delivery_payment_status != 1) {
                $json->success = false;
                $json->message = 'Phiếu '.$object->code.' đã được thanh toán';
                return $json;
            }
        }
        if ($empty) {
            $json->success = false;
            $json->message = "Chưa chọn dữ liệu thanh toán";
            return $json;
        }
        return $json;
    }
}
