<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\ExcelExports\WarrantyRepairRequestExcel;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Services\PrintTemplate\WarrantyRepairRequestPrint;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use Response;
use \stdClass;

class WarrantyRepairRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_repair_requests';

    public function index(Request $request)
    {
        $type = $request->type ?? "index";
        return view($this->view . '.index', compact(['type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $warrantyRepairRequests = WarrantyRepairRequest::searchByFilter($request);
        return Datatables::of($warrantyRepairRequests)
            ->editColumn('created_at', function ($warrantyRepairRequest) {
                return $warrantyRepairRequest->created_at ? $warrantyRepairRequest->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($warrantyRepairRequest) {
                return '<a href="' . route('warrantyRepairRequest.show',
                        $warrantyRepairRequest->id) . '" title="Xem" target="_blank">' . $warrantyRepairRequest->code . '</a>';
            })
            ->editColumn('customer_name', function ($warrantyRepairRequest) {
                return $warrantyRepairRequest->customer->code. ' - ' . $warrantyRepairRequest->customer->fullname;
            })
            ->editColumn('status', function ($warrantyRepairRequest) {
                return getStatus($warrantyRepairRequest->status, WarrantyRepairRequest::STATUSES);
            })
            ->editColumn('approved_time', function ($warrantyRepairRequest) {
                return $warrantyRepairRequest->approved_time ? Carbon::parse($warrantyRepairRequest->approved_time)->format('d/m/Y - H:i') : '';
            })
            ->editColumn('approver', function ($warrantyRepairRequest) {
                return $warrantyRepairRequest->approver_id ? $warrantyRepairRequest->approver->fullname.'<br>SĐT: '.$warrantyRepairRequest->approver->info->telephone : '';
            })
            ->editColumn('created_by', function ($warrantyRepairRequest) {
                return $warrantyRepairRequest->employee_create->fullname .'<br>SĐT: '.$warrantyRepairRequest->employee_create->info->telephone;
            })
            ->addColumn('products', function ($warrantyRepairRequest) {
                $data = $warrantyRepairRequest->products()->pluck('product_name')->toArray();
                $unique_data = array_unique($data);
                $string = '';
                foreach($unique_data as $p) {
                    $string .= '- ' . $p .'<br>';
                }
                return $string;
            })
            ->addColumn('action', function ($warrantyRepairRequest) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($warrantyRepairRequest->canEdit()) {
                    $result = $result . ' <a href="' . route('warrantyRepairRequest.edit',
                            $warrantyRepairRequest->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('warrantyRepairRequest.delete',
                            $warrantyRepairRequest->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($warrantyRepairRequest->canHandelRequest()) {
                    $result = $result . ' <a href="'. route('warrantyRepairHandleRequest.create') .'?warranty_repair_request_id='.$warrantyRepairRequest->id.'" title="Tạo phiếu xử lý yêu cầu"
                        class="dropdown-item"><i class ="fa fa-angle-right"></i> Tạo phiếu xử lý yêu cầu</a>';
                }
                if ($warrantyRepairRequest->canHandelRequest()) {
                    $result = $result . ' <a href="javascript:void(0)" data-href="'. route('warrantyRepairRequest.transferDepartmentReception', $warrantyRepairRequest->id) .'" title="Chuyển phòng tiếp nhận"
                        class="dropdown-item transfer-department-reception"><i class ="fa fa-angle-right"></i> Chuyển phòng tiếp nhận</a>';
                }

                $result = $result . ' <a href="' . route('warrantyRepairRequest.print', $warrantyRepairRequest->id) . '" title="In" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> In</a>';

                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'products', 'approver', 'created_by'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        $suppliers = Supplier::all();

        return view($this->view . '.create', compact('suppliers'));
    }

    /**
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function store(WarrantyRepairStoreRequest $request)
    {
        $storeData = $request->only([
            'customer_address',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'note',
            'delivery_place',
            'delivery_place_id',
            'status',
            'department_reception_id'
        ]);

        DB::beginTransaction();
        try {
            $warranty_repair_request = new WarrantyRepairRequest();
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $warranty_repair_request->fill($storeData);
            $warranty_repair_request->customer_type = $customer_type->customer_type;
            $warranty_repair_request->save();
            $warranty_repair_request->generateCode();

            // sync products
            $products = $request->products;

            $warranty_repair_request->syncProduct($products, $request->customer_id);
            if ($warranty_repair_request->status == WarrantyRepairRequest::STATUS_WAITING_HANDLE) {
                $warranty_repair_request->send_request_time = Carbon::now();
                $warranty_repair_request->save();

                $url = route('warrantyRepairRequest.show', $warranty_repair_request->id, false);
                NotificationHelper::sendNotifyWithDepartment('Xử lý yêu cầu sửa chữa', $url, 'Bạn có 1 yêu cầu sửa chữa - bảo hành cần xử lý', $request->department_reception_id);
            }

            DB::commit();
            return $this->responseSuccess($warranty_repair_request);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $warranty_repair_request = WarrantyRepairRequest::getForShow($id);
        $warranty_repair_request->customer_code = $warranty_repair_request->customer->code ?? '';
        return view($this->view . '.show', compact('warranty_repair_request'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $warranty_repair_request = WarrantyRepairRequest::getForEdit($id);
        $warranty_repair_request->customer_code = $warranty_repair_request->customer->code ?? '';
        $suppliers = Supplier::all();

        return view($this->view . '.edit', compact('warranty_repair_request', 'suppliers'));
    }

    /**
     * @param $id
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function update(WarrantyRepairStoreRequest $request, $id)
    {
        $warranty_repair_request = WarrantyRepairRequest::findOrFail($id);

        $storeData = $request->only([
            'customer_address',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'note',
            'delivery_place',
            'delivery_place_id',
            'status',
            'department_reception_id'
        ]);

        DB::beginTransaction();
        try {
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $warranty_repair_request->fill($storeData);
            $warranty_repair_request->customer_type = $customer_type->customer_type;
            $warranty_repair_request->save();

            // sync products
            $products = $request->products;
            $warranty_repair_request->syncProduct($products, $request->customer_id);

            if ($warranty_repair_request->status == WarrantyRepairRequest::STATUS_WAITING_HANDLE) {
                $warranty_repair_request->send_request_time = Carbon::now();
                $warranty_repair_request->save();

                $url = route('warrantyRepairRequest.show', $warranty_repair_request->id, false);
                NotificationHelper::sendNotifyWithDepartment('Xử lý yêu cầu sửa chữa', $url, 'Bạn có 1 yêu cầu sửa chữa - bảo hành cần xử lý', $request->department_reception_id);
            }

            DB::commit();
            return $this->responseSuccess($warranty_repair_request);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e);
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $warranty_repair_request = WarrantyRepairRequest::findOrFail($id);
        if($warranty_repair_request->status == WarrantyRepairRequest::STATUS_CREATING) {
            $warranty_repair_request->products()->delete();
            $warranty_repair_request->delete();
        }

        return redirect()->route('warrantyRepairRequest.index');
    }

    public function reject(Request $request, $id)
    {
        $rule = [
            'comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $object = WarrantyRepairRequest::findOrFail($id);
        $object->comment = $request->comment;
        $object->status = WarrantyRepairRequest::STATUS_CREATING;
        $object->save();
        return $this->responseSuccess($object, 'Thao tác thành công!');
    }

    public function printList(Request $request)
    {
        $objects = WarrantyRepairRequest::searchByFilter($request)->get();
        $result['THOI_GIAN'] = ($request->startDate ? Carbon::parse($request->startDate)->format('d/m/Y') : '') .' - ' . ($request->endDate ? Carbon::parse($request->endDate)->format('d/m/Y') : '');
        $result['PHONG_YEU_CAU'] = '';
        $result['CHI_TIET'] = WarrantyRepairRequest::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_YEU_CAU_KIEM_TRA_SC_BH)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = WarrantyRepairRequest::searchByFilter($request)->get();
        $result['THOI_GIAN'] = ($request->startDate ? Carbon::parse($request->startDate)->format('d/m/Y') : '') .' - ' . ($request->endDate ? Carbon::parse($request->endDate)->format('d/m/Y') : '');
        $result['PHONG_YEU_CAU'] = '';
        $result['CHI_TIET'] = WarrantyRepairRequest::getListTableAttribute($objects);

        return (new WarrantyRepairRequestExcel())
            ->forData($result)
            ->download('danh_sach_phieu_yeu_kiem_tra_sc_bh.xlsx');

    }

    public function print($id, Request $request)
    {
        $warranty_repair_request = WarrantyRepairRequest::getForShow($id);
        $warranty_repair_request->customer_code = $warranty_repair_request->customer->code ?? '';

        $printService = new WarrantyRepairRequestPrint();

        $data = $printService->getDataPrint($warranty_repair_request);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_YEU_CAU_KIEM_TRA_BH_SC)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function transferDepartmentReception(Request $request, $id)
    {
        $warranty_repair_request = WarrantyRepairRequest::findOrFail($id);

        if (!$warranty_repair_request->canHandelRequest()) {
            return $this->responseErrors('Không có quyền!');
        }

        if ($request->changed_department_reception_id == $warranty_repair_request->department_reception_id) {
            return $this->responseErrors('Thao tác thất bại!', ['changed_department_reception_id' => ['Trùng phòng tiếp nhận trước đó.']]);
        }

        $validate = Validator::make(
            $request->all(),
            [
                'changed_department_reception_id' => 'required|exists:departments,id',
            ],
            [
                'changed_department_reception_id.required' => 'Bắt buộc phải nhập',
                'changed_department_reception_id.exists' => 'Không tồn tại',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $department_reception_id = $request->changed_department_reception_id;

        if ($warranty_repair_request->status == WarrantyRepairRequest::STATUS_WAITING_HANDLE) {
            $warranty_repair_request->department_reception_id = $department_reception_id;
            $warranty_repair_request->send_request_time = Carbon::now();
            $warranty_repair_request->save();

            $url = route('warrantyRepairRequest.show', $warranty_repair_request->id, false);
            NotificationHelper::sendNotifyWithDepartment('Xử lý yêu cầu sửa chữa', $url, 'Bạn có 1 yêu cầu sửa chữa - bảo hành cần xử lý', $department_reception_id);
        }

        return $this->responseSuccess($warranty_repair_request, 'Thao tác thành công!');
    }
}
