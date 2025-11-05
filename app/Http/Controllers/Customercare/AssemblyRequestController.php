<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\ExcelExports\AssemblyRequestListExportExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssemblyRequestStoreRequest;
use App\Http\Requests\assemblyRequesttoreRequest;
use App\Http\Requests\WarrantyRepairServiceContractStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Requests\WrAssignTaskStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\BenefitRateHasGroupProducts;
use App\Model\Common\Department;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrAccountingServiceRequest;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrAssignTaskExecutor;
use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrImportResult;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Product\Unit;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use App\Model\Sale\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Product;
use Validator;
use \stdClass;
use Response;

class AssemblyRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.assembly_requests';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact(['type']));
    }


    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = AssemblyRequest::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })

            ->editColumn('date_expected', function ($object) {
                return $object->date_expected ? Carbon::parse($object->date_expected)->format("d/m/Y") : '';
            })

            ->editColumn('department_reception', function ($object) {
                $department = Department::findOrFail($object->department_reception_id);
                return $department->name;
            })

            ->editColumn('department_request', function ($object) {
                $department = Department::findOrFail($object->department_id);
                return $department->name;
            })

            ->editColumn('code', function ($object) {
                return '<a href="' . route('assemblyRequest.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })

            ->editColumn('contract_code', function ($object) {
                if ($object->firm_contract_id) {
                    return '<a href="' . route('firmContract.show', $object->firm_contract_id) . '" title="Xem">' . $object->firm_contract->code . '</a>';
                }
                return '';
            })

            ->editColumn('status', function ($object) {
                return getStatus($object->status, AssemblyRequest::STATUSES);
            })

            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname.' - ' .$object->employee_create->info->telephone;
            })

            ->editColumn('customer', function ($object) {
                return $object->customer->code . '-' . $object->customer_name;
            })


            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canAssignTask()) {
                    $result .= ' <a href="' . route('WrAssignTasks.create') . '?assembly_request_id='.$object->id.'" title="Tạo phiếu giao việc" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Tạo phiếu giao việc</a>';
                }

                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('assemblyRequest.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('assemblyRequest.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
                $result = $result . ' <a href="' . route('assemblyRequest.print', $object->id) . '" title="Sửa" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   In</a>';
                $result = $result . ' <a href="' . route('assemblyRequest.export', $object->id) . '" title="Xóa" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Xuất excel</a>';
                $result = $result . '</div></div>';
                return $result;
            })

            ->rawColumns(['code', 'status', 'contract_code', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        return view($this->view . '.create');
    }

    /**
     * @return JsonResponse
     */
    public function store(AssemblyRequestStoreRequest $request)
    {
        $all_need = false;
        foreach ($request->details as $detail) {
            if ($detail['need']) {
                $all_need = true;
                break;
            }
        }
        if (!$all_need) {
            return $this->responseErrors('Cần tích chọn ít nhất 1 thiết bị!');
        }
        $storeData = $request->only([
            "customer_id",
            "customer_code",
            "customer_name",
            "customer_address",
            "customer_contact_id",
            "customer_contact_name",
            "customer_contact_phones",
            "delivery_place",
            'delivery_place_id',
            "firm_contract_id",
            "firm_contract_code",
            // "exportable_id",
            // "exportable_type",
            // "exportable_code",
            "date_expected",
            "note",
            "department_reception_id",
            "status",
        ]);
        DB::beginTransaction();
        try {
            $object = new AssemblyRequest();
            $object->fill($storeData);
            $object->save();
            $object->generateCode();

            if ($request->details) $object->syncDetails($request->details);
            if ($request->exportables) $object->syncExportables($request->exportables);

            if ($object->status == AssemblyRequest::CHO_GIAO_VIEC) {
                // gui thong bao
                $content = "Bạn có một yêu cầu lắp đặt bàn giao cần giao việc " . auth()->user()->fullname;
                $url = route("assemblyRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithDepartment('Tạo phiếu giao việc', $url, $content, $object->department_reception_id);
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = AssemblyRequest::getForShow($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        return view($this->view . '.edit', compact('object'));
    }

    public function update(AssemblyRequestStoreRequest $request, $id)
    {
        $all_need = false;
        foreach ($request->details as $detail) {
            if ($detail['need']) {
                $all_need = true;
                break;
            }
        }
        if (!$all_need) {
            return $this->responseErrors('Cần tích chọn ít nhất 1 thiết bị!');
        }
        $object = AssemblyRequest::query()->find($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền!');
        }
        DB::beginTransaction();
        try {
            $object->fill($request->all());
            $object->save();

            if ($request->details) $object->syncDetails($request->details);
            if ($request->exportables) $object->syncExportables($request->exportables);

            if ($object->status == AssemblyRequest::CHO_GIAO_VIEC) {
                // gui thong bao
                $content = "Bạn có một yêu cầu lắp đặt bàn giao cần giao việc " . auth()->user()->fullname;
                $url = route("assemblyRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithDepartment('Tạo phiếu giao việc', $url, $content, $object->department_reception_id);
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function changeDepartmentApprove(Request $request, $id)
    {
        $rule = [
            'new_department_reception_id' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $object = AssemblyRequest::query()->find($id);
        if (!$object->canAssignTask()) {
            return $this->responseErrors('Không có quyền!');
        }
        DB::beginTransaction();
        try {
            $object->department_reception_id = $request->new_department_reception_id;
            $object->save();

            if ($object->status == AssemblyRequest::CHO_GIAO_VIEC) {
                // gui thong bao
                $content = "Bạn có một yêu cầu lắp đặt bàn giao cần giao việc " . auth()->user()->fullname;
                $url = route("assemblyRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithDepartment('Tạo phiếu giao việc', $url, $content, $object->department_reception_id);
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function unApprove(Request $request, $id)
    {
        $rule = [
            'approve_comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $object = AssemblyRequest::query()->find($id);
        if (!$object->canAssignTask()) {
            return $this->responseErrors('Không có quyền!');
        }
        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->approve_comment = $request->approve_comment;
            $object->save();

            if ($object->status == AssemblyRequest::TU_CHOI) {
                // gui thong bao
                $content = "Bạn có một yêu cầu lắp đặt bàn giao bị từ chối bởi " . auth()->user()->fullname;
                $url = route("assemblyRequest.show", $object->id, false);
                NotificationHelper::sendNotify($object->employee_create, $url, $content);
            }

            DB::commit();
            return $this->responseSuccess($object);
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
        $object = AssemblyRequest::getForShow($id);
        return view($this->view . '.show', compact('object'));
    }

    public function getDataAssignTask (Request $request, $id) {
        $object = AssemblyRequest::getForShow($id);
        if (!$object->canAssignTask()) {
            return $this->responseErrors('Không có quyền!');
        }
        $object->assembly_request_id = $object->id;
        $object->assembly_request_code = $object->code;
        $object->assembly = $object->details()->where('need', 1)->get();
        foreach ($object->assembly as $item) {
            $item->qty = $item->qty - $item->assign_qty - $item->getAssigningQty();
            $item->available_qty = $item->qty;
            $item->rate_effort = $item->product->norm;
            $item->benefit_rate = $item->product->tech_coefficient;
        }
        $object->assembly = $object->assembly->filter(function($item) {
            return $item->available_qty > 0;
        })->values()->toArray();
        $result = $object->toArray();
        $result['assembly'] = $object->assembly;
        return $this->responseSuccess($result);
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $object = AssemblyRequest::query()->findOrFail($id);
        if ($object->canEdit()) {
            $object->details()->delete();
            $object->delete();
        }

        return redirect()->route('assemblyRequest.index')->with('Xóa thành công');
    }

    public function printList(Request $request) {
        $data = AssemblyRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = AssemblyRequest::printListData($data, 'print');
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TU_NGAY'] = isset($request->startDate) ? Carbon::parse($request->startDate)->format('d/m/Y') : '...';
        $result['DEN_NGAY'] = isset($request->endDate) ? Carbon::parse($request->endDate)->format('d/m/Y') : '...';
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_YEU_CAU_LAP_DAT_BAN_GIAO)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = AssemblyRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = AssemblyRequest::printListData($data, 'export');
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TU_NGAY'] = isset($request->startDate) ? Carbon::parse($request->startDate)->format('d/m/Y') : '...';
        $result['DEN_NGAY'] = isset($request->endDate) ? Carbon::parse($request->endDate)->format('d/m/Y') : '...';

        return (new AssemblyRequestListExportExcel())
            ->forData($result, '')
            ->download('danh_sach_phieu_yeu_cau_lap_dat_ban_giao.xlsx');
    }

    public function print(Request $request, $id) {
        $object = AssemblyRequest::getForShow($id);
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_PHIEU_YEU_CAU_LAP_DAT_BAN_GIAO)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = AssemblyRequest::getForShow($id);
        $result = $object->print_data;

        return (new AssemblyRequestListExportExcel())
            ->forData($result, 'detail')
            ->download('phieu_yeu_cau_lap_dat_ban_giao_'.$object->code.'.xlsx');
    }
}
