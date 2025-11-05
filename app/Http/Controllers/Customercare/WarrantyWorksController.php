<?php

namespace App\Http\Controllers\Customercare;

use App\CustomClasses\Report;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyWorkRequest;
use App\Http\Requests\WarrantyWorkUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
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
use App\Model\Customers\HandoverAcceptanceRecord;

class WarrantyWorksController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_works';

    public function index()
    {
        return view($this->view . '.index');
    }

    public function all()
    {
        return view($this->view . '.all');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $warrantyWorks = WarrantyWork::searchByFilter($request);
        return Datatables::of($warrantyWorks)
            ->editColumn('created_at', function ($warrantyWork) {
                return $warrantyWork->created_at ? $warrantyWork->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($warrantyWork) {
                return '<a href="' . route('warrantyWork.show',
                        $warrantyWork->id) . '" title="Xem">' . $warrantyWork->code . '</a>';
            })
            ->editColumn('status', function ($warrantyWork) {
                return getStatus($warrantyWork->status, WarrantyWork::STATUSES);
            })->addColumn('action', function ($warrantyWork) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($warrantyWork->status == WarrantyWork::STATUS_CREATING || $warrantyWork->status == WarrantyWork::STATUS_REJECTED) {
                    $result = $result . ' <a href="' . route('warrantyWork.edit',
                            $warrantyWork->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('warrantyWork.delete',
                            $warrantyWork->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                } elseif ($warrantyWork->status == WarrantyWork::STATUS_APPROVED) {
                    $result = $result . ' <a href="'.route('warrantyWork.print', $warrantyWork->id).'" title="In phiếu giao việc" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In phiếu giao việc</a>';
                    $result = $result . ' <a href="'.route('warrantyReport.create', ['warranty_work_id' => $warrantyWork->id]).'" title="In phiếu giao việc" class="dropdown-item"><i class ="fa fa-angle-right"></i>  Báo cáo công việc bảo hành</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })->editColumn('created_by', function ($warrantyWork) {
                return $warrantyWork->employee_create->fullname;
            })->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $warranty_request_id = $request->get('warranty_request_id');
        $warranty_request = WarrantyRequest::query()
            ->with(['rows', 'rows.product', 'customer'])
            ->where('id', $warranty_request_id)
            ->firstOrFail();
        $products = HandoverAcceptanceRecord::getWarrantyData($warranty_request);
        return view($this->view . '.create', compact('warranty_request', 'products'));
    }

    /**
     * @param WarrantyWorkRequest $request
     * @return JsonResponse
     */
    public function store(WarrantyWorkRequest $request)
    {
        $storeData = $request->only([
            'warranty_request_id',
            'request_time',
            'description',
            'leader_id',
            'status',
            'note'
        ]);
        if (isset($storeData['request_time'])) {
            $storeData['request_time'] = Carbon::createFromFormat('H:i d/m/Y', $storeData['request_time'])->format('Y-m-d H:i:s');
        }

        DB::beginTransaction();
        try {

            $warranty_request = WarrantyRequest::query()
                ->with(['rows', 'rows.product'])
                ->where('id', $storeData['warranty_request_id'])
                ->firstOrFail();
            $storeData = array_merge($warranty_request->getAttributes(), $storeData);
            // unset($storeData['status']);

            $warranty_work = new WarrantyWork();
            $warranty_work->fill($storeData);
            $warranty_work->save();
            $warranty_work->generateCode();

            // sync products
            $rows = $warranty_request->rows;
            $productsSync = [];
            foreach ($rows as $row) {
                $attr = $row->getAttributes();
                unset($attr['id']);
                unset($attr['warranty_request_id']);
                $productsSync[$row->product_id] = $attr;
            }
            $warranty_work->products()->sync($productsSync);

            if ($warranty_work->status == WarrantyWork::STATUS_WAITING_APPROVE) {
                $this->sendNotifyToCustomerCare($warranty_work);
            }

            // sync employees
            $employee_ids = $request->employee_ids;
            $warranty_work->employees()->sync($employee_ids);

            DB::commit();
            return $this->responseSuccess($warranty_work);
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
        $warranty_work = WarrantyWork::query()
            ->with(['rows', 'rows.product'])
            ->where('id', $id)
            ->firstOrFail();
        $products = HandoverAcceptanceRecord::getWarrantyData($warranty_work);
        $employees = [];

        foreach ($warranty_work->employees as $employee) {
            $info = $employee->info;
            $info->id = $employee->id;
            $employees[] = $info;
        }
        return view($this->view . '.show', compact('warranty_work', 'products', 'employees'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function approve($id, Request $request)
    {
        $status = $request->get('status');
        if (!in_array($status, [WarrantyWork::STATUS_APPROVED, WarrantyWork::STATUS_REJECTED])) {
            abort(400);
        }
        $warranty_work = WarrantyWork::findOrFail($id);
        $warranty_work->status = $status;
        $warranty_work->approved_time = Carbon::now();
        $warranty_work->save();

        // gửi thông báo
        $notification = new Notification();
        $notification->url = route("warrantyWork.show", $warranty_work->id, false);
        $notification->content = "Yêu cầu công việc bảo hành của bạn đã " . ($status == WarrantyWork::STATUS_APPROVED ? 'được duyệt' : 'bị từ chối');
        $notification->status = 0;
        $notification->receiver_id = $warranty_work->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $warranty_work->created_by,
            messageFromNotification($notification));

        if ($warranty_work->status == WarrantyWork::STATUS_APPROVED) {
            $users = $warranty_work->employees;
            foreach ($users as $user) {
                $notification = new Notification();
                $notification->url = route("warrantyWork.show", $warranty_work->id, false);
                $notification->content = "Bạn có một công việc bảo hành mới.";
                $notification->status = 0;
                $notification->receiver_id = $user->id;
                $notification->created_by = Auth::user()->id;

                $notification->save();
                Redis::publish("user_notification_" . $user->id,
                    messageFromNotification($notification));
            }
        }

        return $this->responseSuccess($warranty_work);
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $warranty_work = WarrantyWork::query()
            ->with(['rows', 'rows.product', 'customer'])
            ->where('id', $id)
            ->firstOrFail();
        $warranty_work->request_time = $warranty_work->request_time ? Carbon::createFromFormat('Y-m-d H:i:s', $warranty_work->request_time)->format('H:i d/m/Y') : null;
        $employees = [];

        foreach ($warranty_work->employees as $employee) {
            $info = $employee->info;
            $info->id = $employee->id;
            $employees[] = $info;
        }

        $products = HandoverAcceptanceRecord::getWarrantyData($warranty_work);
        return view($this->view . '.edit', compact('warranty_work', 'products', 'employees'));
    }

    /**
     * @param $id
     * @param WarrantyWorkUpdateRequest $request
     * @return JsonResponse
     */
    public function update(WarrantyWorkUpdateRequest $request, $id)
    {
        $warranty_work = WarrantyWork::findOrFail($id);

        $storeData = $request->only([
            'request_time',
            'description',
            'note',
            'leader_id',
            'status'
        ]);
        if (isset($storeData['request_time'])) {
            $storeData['request_time'] = Carbon::createFromFormat('H:i d/m/Y', $storeData['request_time'])->format('Y-m-d H:i:s');
        }

        DB::beginTransaction();
        try {
            $warranty_work->fill($storeData);
            $warranty_work->save();

            // sync employees
            $employee_ids = $request->employee_ids;
            $warranty_work->employees()->sync($employee_ids);

            if ($warranty_work->status == WarrantyWork::STATUS_WAITING_APPROVE) {
                $this->sendNotifyToCustomerCare($warranty_work);
            }

            DB::commit();
            return $this->responseSuccess($warranty_work);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $warranty_work = WarrantyWork::findOrFail($id);
        $warranty_work->list_employees()->delete();
        $warranty_work->rows()->delete();
        $warranty_work->delete();

        return redirect()->route('warrantyWork.index');
    }

    public function sendNotifyToCustomerCare($warranty_work)
    {
        $users = Employee::whereHas('roles', function ($q) {
            $q->where('name', 'Chăm sóc khách hàng');
        })->get();

        foreach ($users as $user) {
            $notification = new Notification();
            $notification->url = route("warrantyWork.show", $warranty_work->id, false);
            $notification->content = "Bạn có một yêu cầu công việc bảo hành cần duyệt từ " . Auth::user()->fullname;
            $notification->status = 0;
            $notification->receiver_id = $user->id;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $user->id,
                messageFromNotification($notification));
        }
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
