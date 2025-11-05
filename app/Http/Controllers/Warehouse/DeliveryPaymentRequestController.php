<?php

namespace App\Http\Controllers\Warehouse;

use App\Helpers\CmcS3Helper;
use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\DeliveryPaymentRequest as ThisModel;
use App\Model\Warehouse\DeliveryPaymentRequestDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\DeliveryTrip;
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

class DeliveryPaymentRequestController extends Controller
{
    protected $view = 'warehouse.delivery_payment_requests';

    public function index() {
        return view($this->view.'.index', compact([]));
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
                return '<a href="'.route('deliveryPaymentRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('supplier', function ($object) {
                return $object->supplier ? $object->supplier->fullname : '';
            })
            ->editColumn('company', function ($object) {
                return $object->company ? $object->company->name : '';
            })
            ->editColumn('driver', function ($object) {
                if ($object->driver_type == 1) return $object->driver->name ?? '';
                if ($object->driver_type == 2) return $object->company_driver->fullname ?? '';
                return null;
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
                    $result = $result.' <a href="'.route('deliveryPaymentRequest.approveForm', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                $result = $result.' <a href="'.route('deliveryPaymentRequest.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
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

        $data = DeliveryTrip::getDataForPaymentRequest($request)->get();

        $data = $data->map(function($item) {
            $item->road2 = \App\Model\Warehouse\DeliveryTrip::getRoadInfo($item->id, $item->road_id);
            return $item;
        });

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
            'supplier_id' => 'required_without:company_id|nullable|exists:customers,id',
            'company_id' => 'required_without:supplier_id|nullable|exists:companies,id',
            'supplier_type' => 'required|in:1,2',
            'driver_type' => 'required_if:supplier_type,1|nullable|in:1,2',
            'driver_id' => 'required_if:driver_type,1|nullable|exists:drives,id',
            'company_driver_id' => 'required_if:driver_type,2|nullable|exists:employee_infos,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after:from_date',
            'details' => 'required|array|min:1|max:9999',
            'details.*.delivery_trip_id' => 'required|exists:delivery_trips,id',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf',
        ];

        $translate =
            [
                'supplier_type.required' => 'Bắt buộc phải chọn',
                'driver_type.required_if' => 'Bắt buộc phải chọn',
                'supplier_id.required_without' => 'Bắt buộc phải chọn',
                'company_id.required_without' => 'Bắt buộc phải chọn',
                'driver_id.required_if' => 'Bắt buộc phải chọn',
                'company_driver_id.required_if' => 'Bắt buộc phải chọn',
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

        if (!$this->validateDetails($request->details)['result']) {
            $json->success = false;
            $json->message = $this->validateDetails($request->details)['reason'];
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->status = 2;
            $object->supplier_type = $request->supplier_type;
            $object->supplier_id = $request->supplier_id;
            $object->company_id = $request->company_id;
            $object->driver_type = $request->driver_type;
            $object->driver_id = $request->driver_id;
            $object->company_driver_id = $request->company_driver_id;
            $object->from_date = $request->from_date;
            $object->to_date = $request->to_date;
            $object->note = $request->note;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_payment_requests');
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
            'details.*.delivery_trip_id' => 'required|exists:delivery_trips,id'
        ];

        $translate =
            [
                'details.required' => 'Bắt buộc phải chọn',
                'details.array' => 'Không hợp lệ',
                'details.min' => 'Bắt buộc phải chọn',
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

        foreach($request->details as $d) {
            $trip = DeliveryTrip::find($d['delivery_trip_id']);
            if ($trip->payment_status != DeliveryTrip::CHUA_THANH_TOAN && $d['approved'] == 'true') {
                $json->success = false;
                $json->message = 'Chuyến xe '.$trip->name.' đã thanh toán CPVC';
                return Response::json($json);
            }
        }

        DB::beginTransaction();
        try {
            foreach($request->details as $detail) {
                $d = DeliveryPaymentRequestDetail::where('parent_id', $object->id)
                    ->where('delivery_trip_id', $detail['delivery_trip_id'])
                    ->firstOrFail();
                $d->approved = $detail['approved'] == 'true';
                $d->save();
            }

            $object->approve();

            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không đủ quyền!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->status = 3;
            $object->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("deliveryPaymentRequest.show", $object->id, false);
            $notification->content = Auth::user()->fullname . " không duyệt phiếu đề nghị thanh toán <b>" . $object->code . "</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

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

    public function validateDetails($details) {
        foreach($details as $d) {
            $trip = DeliveryTrip::find($d['delivery_trip_id']);
            if ($trip->payment_status != DeliveryTrip::CHUA_THANH_TOAN) {
                return [
                    'result' => false,
                    'reason' => 'Chuyến xe '.$trip->name.' đã thanh toán CPVC'
                ];
            }
        }
        return [
            'result' => true
        ];
    }
}
