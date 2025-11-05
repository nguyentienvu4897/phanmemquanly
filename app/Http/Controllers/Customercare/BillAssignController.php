<?php

namespace App\Http\Controllers\Customercare;

use App\CustomClasses\Report;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BillAssignRequest;
use App\Http\Requests\WarrantyWorkRequest;
use App\Http\Requests\WarrantyWorkUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\BillAssign;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyWork;
use App\Model\Warehouse\ProductExport as ThisModel;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class BillAssignController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.bill_assign';

    public function index(Request $request)
    {
        $type = $request->get('type', 'index');

        if($type == 'all') {
            if( ! auth()->user()->can('Xem tất cả thông báo hoàn thiện hồ sơ')) return view('not_found');
        }

        return view($this->view . '.index', compact('type'));
    }

    public function create() {
        if (! auth()->user()->can('Tạo thông báo hoàn thiện hồ sơ'))  return view('not_found');

        return view($this->view . '.create');
    }
    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $billAssigns = BillAssign::searchByFilter($request);

        return Datatables::of($billAssigns)
            ->editColumn('code', function ($billAssign) {
                return '<a href="'.route('bill-assigns.show', $billAssign->id).'" target="_blank">'.$billAssign->code.'</a>';
            })
            ->editColumn('employee_id', function ($billAssign) {
                return $billAssign->employee->info->fullname;
            })
            ->editColumn('employee_request_id', function ($billAssign) {
                return $billAssign->employeeRequest->info->fullname;
            })
            ->editColumn('status', function ($billAssign) {
                return getStatus($billAssign->status, BillAssign::STATUSES);
            })
            ->editColumn('deadline', function ($billAssign) {
                return $billAssign->deadline;
            })
            ->editColumn('department', function ($billAssign) {
                return $billAssign->employee->info->department->name;
            })
            ->editColumn('created_at', function ($billAssign) {
                return $billAssign->created_at->format("d/m/Y");
            })
            ->addColumn('action', function ($billAssign) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if($billAssign->canEdit()) {
                    $result = $result . ' <a href="' . route('bill-assigns.edit',
                            $billAssign->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }

                if($billAssign->canClose()) {
                    $result = $result . ' <a href="javascript:void(0)" title="Đóng" class="dropdown-item close-bill"><i class ="fa fa-angle-right"></i>  Đóng</a>';

                }

                if($billAssign->canDelete()) {
                    $result = $result . ' <a href="' . route('bill-assigns.delete',
                            $billAssign->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param BillAssignRequest $request
     * @return JsonResponse
     */
    public function store(BillAssignRequest $request)
    {
        $data = $request->all();

        $data['deadline'] = Carbon::createFromFormat('d/m/Y', $data['deadline'])->format('Y-m-d');

        DB::beginTransaction();
        try {
            unset($data['attachments']);
            $bill_assign = BillAssign::create(array_merge([
                'code' => BillAssign::generateCode(),
                'employee_request_id' => auth()->id()
            ], $data));

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$bill_assign->attachments];
                foreach($request->file('attachments') as  $file) {
                    $result = $s3Client->putFile($file, 'bill_assigns');
                    if ($result) array_push($attachments, $result);
                }
                $bill_assign->attachments = join(', ', $attachments);
            }
            $bill_assign->save();

            DB::commit();
            return $this->responseSuccess($bill_assign);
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
        $billAssign = BillAssign::query()->with('employeeRequest', 'employee')
            ->where('id', $id)
            ->firstOrFail();
        $billAssign->employee_request = $billAssign->employeeRequest->info->fullname;
        $billAssign->department_name = $billAssign->employee->info->department->name;

        return view($this->view . '.show', compact('billAssign'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $billAssign = BillAssign::query()
            ->where('id', $id)
            ->firstOrFail();

        $billAssign->employee_request = $billAssign->employeeRequest->info->fullname;
        $billAssign->department_name = $billAssign->employee->info->department->name;

        if (! $billAssign->canEdit())  return view('not_found');

        return view($this->view . '.edit', compact('billAssign'));
    }

    /**
     * @param $id
     * @param WarrantyWorkUpdateRequest $request
     * @return JsonResponse
     */
    public function update(Request $request, $id)
    {
        $billAssign = BillAssign::findOrFail($id);
        $data = $request->all();

        $data['deadline'] = Carbon::createFromFormat('d/m/Y', $data['deadline'])->format('Y-m-d');

        DB::beginTransaction();
        try {
            unset($data['attachments']);

            $bill_assign = $billAssign->fill($data);

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$bill_assign->attachments];
                foreach($request->file('attachments') as  $file) {
                    $result = $s3Client->putFile($file, 'bill_assigns');
                    if ($result) array_push($attachments, $result);
                }
                $bill_assign->attachments = join(', ', $attachments);
            }

            $bill_assign->save();

            // gửi thông báo cho nvkd
            // form sẽ có button đã giải quyết (click sẽ chuyển về status đã giải quyết)
            if($request->status == BillAssign::STATUS_WAIT_HANDLE) {
                // gui thong bao
                $content = "Bạn có một thông báo hồ sơ cần hoàn thiện từ " . auth()->user()->fullname;
                $url = route("bill-assigns.show", $bill_assign->id, false);
                NotificationHelper::sendNotify($bill_assign->employee_id, $url, $content);
            }

            DB::commit();
            return $this->responseSuccess($bill_assign);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function deleteFile(Request $request, $id) {
        $json = new \stdClass();
        $req = BillAssign::findOrFail($id);

        $attachments = explode(", ", $req->attachments);

        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return \Response::json($json);
        }

        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->attachments = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;

        return \Response::json($json);
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $billAssign = BillAssign::findOrFail($id);
        $billAssign->delete();

        return redirect()->back();
    }

    public function close($id)
    {
        $billAssign = BillAssign::findOrFail($id);
        $billAssign->status = BillAssign::STATUS_CLOSED;

        $billAssign->save();

        return $this->responseSuccess();
    }

    public function getDepartmentFromEmployee(Request $request, $employeeId) {
        $employee = Employee::query()->find($employeeId);
        $department = $employee->info->department;

        return $this->responseSuccess($department);

    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function print($id) {
        $object = WarrantyWork::findOrFail($id);
        $template = ReportTemplate::where('id', ReportTemplate::BIEN_BAN_SUA_CHUA_BAO_HANH)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }
}
