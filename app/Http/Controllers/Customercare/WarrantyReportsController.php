<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\Helpers\FileHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyReportRequest;
use App\Http\Requests\WarrantyReportUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\File;
use App\Model\Common\Notification;
use App\Model\Customers\WarrantyReport;
use App\Model\Customers\WarrantyReportCost;
use App\Model\Customers\WarrantyReportExternalProduct;
use App\Model\Customers\WarrantyReportDescription;
use App\Model\Customers\WarrantyWork;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Yajra\DataTables\DataTables;
use App\Model\Customers\HandoverAcceptanceRecord;

class WarrantyReportsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_reports';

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
        $warrantyReports = WarrantyReport::searchByFilter($request);
        return Datatables::of($warrantyReports)
            ->editColumn('created_at', function ($warrantyReport) {
                return $warrantyReport->created_at ? $warrantyReport->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($warrantyReport) {
                return '<a href="' . route('warrantyReport.show',
                        $warrantyReport->id) . '" title="Xem">' . $warrantyReport->code . '</a>';
            })
            ->editColumn('status', function ($warrantyReport) {
                return getStatus($warrantyReport->status, WarrantyReport::STATUSES);
            })->addColumn('action', function ($warrantyReport) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($warrantyReport->status == WarrantyReport::STATUS_CREATING || $warrantyReport->status == WarrantyReport::STATUS_REJECTED || $warrantyReport->status == WarrantyReport::STATUS_PAYMENT_REQUEST_REJECTED) {
                    $result = $result . ' <a href="' . route('warrantyReport.edit',
                            $warrantyReport->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('warrantyReport.delete',
                            $warrantyReport->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })->editColumn('created_by', function ($warrantyReport) {
                return $warrantyReport->employee_create->fullname;
            })->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $warranty_work_id = $request->get('warranty_work_id');
        $warranty_work = WarrantyWork::query()
            ->with(['rows', 'rows.product', 'customer', 'employees'])
            ->where('id', $warranty_work_id)
            ->firstOrFail();
        $products = HandoverAcceptanceRecord::getWarrantyDataReport($warranty_work);
        return view($this->view . '.create', compact('warranty_work', 'products'));
    }

    /**
     * @param WarrantyReportRequest $request
     * @return JsonResponse
     */
    public function store(WarrantyReportRequest $request)
    {
        $storeData = $request->only([
            'warranty_work_id',
            'status'
        ]);

        DB::beginTransaction();
        try {

            $warranty_work = WarrantyWork::query()
                ->with(['rows', 'rows.product'])
                ->where('id', $storeData['warranty_work_id'])
                ->firstOrFail();
            $storeData = array_merge($warranty_work->getAttributes(), $storeData);

            $warranty_report = new WarrantyReport();
            $warranty_report->fill($storeData);
            $warranty_report->save();
            $warranty_report->generateCode();

            if ($request->attachments) {
                FileHelper::uploadFiles($request->attachments, 'warranty_report', $warranty_report->id,
                    WarrantyReport::class);
            }

            $external_products = $request->external_products;
            if ($external_products) {
                foreach ($external_products as $external_product) {
                    if(!empty($external_product['external_products'])) {
                        foreach($external_product['external_products'] as $product) {
                            $product['warranty_report_id'] = $warranty_report->id;
                            $product['warranty_work_product_id'] = $external_product['warranty_work_product_id'];
                            $ep = new WarrantyReportExternalProduct();
                            $ep->fill($product);
                            $ep->save();
                        }
                    }
                }
            }

            $descriptions = $request->descriptions;
            if ($descriptions) {
                foreach ($descriptions as $description) {
                    $description['warranty_report_id'] = $warranty_report->id;
                    if (isset($description['execution_time_start'])) {
                        $description['execution_time_start'] = Carbon::createFromFormat('H:i d/m/Y',
                            $description['execution_time_start'])->format('Y-m-d H:i');
                    }

                    if (isset($description['execution_time_end'])) {
                        $description['execution_time_end'] = Carbon::createFromFormat('H:i d/m/Y',
                            $description['execution_time_end'])->format('Y-m-d H:i');
                    }
                    $d = new WarrantyReportDescription();
                    $d->fill($description);
                    $d->save();
                }
            }

            $warranty_report->syncCosts($request->costs);

            if ($warranty_report->status == WarrantyReport::STATUS_WAITING_APPROVE) {
                $this->sendNotifyToCustomerCare($warranty_report);
            }

            DB::commit();
            return $this->responseSuccess($warranty_report);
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
        $warranty_report = WarrantyReport::query()
            ->with([
                'externalProducts',
                'warrantyWork',
                'warrantyWork.employees',
                'warrantyWork.rows',
                'warrantyWork.rows.product',
                'attachments',
                'costs',
                'costs.attachments'
            ])
            ->where('id', $id)
            ->firstOrFail();
        if (!$warranty_report->canEdit()) {
            return view('not_found');
        }
        $warranty_report->execution_time_start = $warranty_report->execution_time_start ? Carbon::createFromFormat('Y-m-d H:i:s',
            $warranty_report->execution_time_start)->format('H:i d/m/Y') : null;
        $warranty_report->execution_time_end = $warranty_report->execution_time_end ? Carbon::createFromFormat('Y-m-d H:i:s',
            $warranty_report->execution_time_end)->format('H:i d/m/Y') : null;

        $warranty_work = $warranty_report->warrantyWork;
        $products = HandoverAcceptanceRecord::getWarrantyDataReport($warranty_work);
        $descriptions = $warranty_report->descriptions;
        foreach($descriptions as $index => $description) {
            $descriptions[$index]->execution_time_start = $descriptions[$index]->execution_time_start ? Carbon::createFromFormat('Y-m-d H:i:s',
                    $descriptions[$index]->execution_time_start)->format('H:i d/m/Y') : null;
            $descriptions[$index]->execution_time_end = $descriptions[$index]->execution_time_end ? Carbon::createFromFormat('Y-m-d H:i:s',
                    $descriptions[$index]->execution_time_end)->format('H:i d/m/Y') : null;
        }



        return view($this->view . '.edit', compact('warranty_report', 'warranty_work', 'products', 'descriptions'));
    }

    /**
     * @param $id
     * @param WarrantyReportUpdateRequest $request
     * @return JsonResponse
     */
    public function update(WarrantyReportUpdateRequest $request, $id)
    {
        $warranty_report = WarrantyReport::findOrFail($id);

        $storeData = $request->only([
            'description',
            'description_problem',
            'cause_analysis',
            'how_to_fix',
            'result',
            'to_improve_and_prevent',
            'recommendation',
            'customer_review',
            'execution_time_start',
            'execution_time_end',
            'status'
        ]);
        if (isset($storeData['execution_time_start'])) {
            $storeData['execution_time_start'] = Carbon::createFromFormat('H:i d/m/Y',
                $storeData['execution_time_start'])->format('Y-m-d H:i');
        }

        if (isset($storeData['execution_time_end'])) {
            $storeData['execution_time_end'] = Carbon::createFromFormat('H:i d/m/Y',
                $storeData['execution_time_end'])->format('Y-m-d H:i');
        }

        DB::beginTransaction();
        try {
            $warranty_report->fill($storeData);
            $warranty_report->save();

            if ($request->attachments_delete) {
                FileHelper::deleteFiles($request->attachments_delete, $warranty_report->id, WarrantyReport::class);
            }

            if ($request->attachments) {
                FileHelper::uploadFiles($request->attachments, 'warranty_report', $warranty_report->id,
                    WarrantyReport::class);
            }

            $external_products = $request->external_products;
            $warranty_report->externalProducts()->delete();
            $warranty_report->descriptions()->delete();
            if ($external_products) {
                foreach ($external_products as $external_product) {
                    if(!empty($external_product['external_products'])) {
                        foreach($external_product['external_products'] as $product) {
                            $product['warranty_report_id'] = $warranty_report->id;
                            $product['warranty_work_product_id'] = $external_product['warranty_work_product_id'];
                            $ep = new WarrantyReportExternalProduct();
                            $ep->fill($product);
                            $ep->save();
                        }
                    }
                }
            }

            $descriptions = $request->descriptions;
            if ($descriptions) {
                foreach ($descriptions as $description) {
                    $description['warranty_report_id'] = $warranty_report->id;
                    if (isset($description['execution_time_start'])) {
                        $description['execution_time_start'] = Carbon::createFromFormat('H:i d/m/Y',
                            $description['execution_time_start'])->format('Y-m-d H:i');
                    }

                    if (isset($description['execution_time_end'])) {
                        $description['execution_time_end'] = Carbon::createFromFormat('H:i d/m/Y',
                            $description['execution_time_end'])->format('Y-m-d H:i');
                    }
                    $d = new WarrantyReportDescription();
                    $d->fill($description);
                    $d->save();
                }
            }

            $warranty_report->syncCosts($request->costs);

            if ($warranty_report->status == WarrantyReport::STATUS_WAITING_APPROVE && !$warranty_report->attachments->count()) {
                DB::rollBack();
                return $this->responseErrors('Vui lòng upload tài liệu đính kèm',
                    ['attachments' => ['Vui lòng upload tài liệu đính kèm']]);
            }

            if ($warranty_report->status == WarrantyReport::STATUS_WAITING_APPROVE) {
                $this->sendNotifyToCustomerCare($warranty_report);
            }

            DB::commit();
            return $this->responseSuccess($warranty_report);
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
        $warranty_report = WarrantyReport::query()
            ->with([
                'warrantyWork',
                'warrantyWork.rows',
                'warrantyWork.rows.product',
                'externalProducts',
                'costs',
                'costs.attachments'
            ])
            ->where('id', $id)
            ->firstOrFail();

        $warranty_work = $warranty_report->warrantyWork;
        $products = HandoverAcceptanceRecord::getWarrantyDataReport($warranty_work);
        $descriptions = $warranty_report->descriptions;
        foreach($descriptions as $index => $description) {
            $descriptions[$index]->execution_time_start = $descriptions[$index]->execution_time_start ? Carbon::createFromFormat('Y-m-d H:i:s',
                    $descriptions[$index]->execution_time_start)->format('H:i d/m/Y') : null;
            $descriptions[$index]->execution_time_end = $descriptions[$index]->execution_time_end ? Carbon::createFromFormat('Y-m-d H:i:s',
                    $descriptions[$index]->execution_time_end)->format('H:i d/m/Y') : null;
        }
        return view($this->view . '.show', compact('warranty_report', 'warranty_work', 'products', 'descriptions'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function approve($id, Request $request)
    {
        $status = $request->get('status');
        if (!in_array($status, [WarrantyReport::STATUS_APPROVED, WarrantyReport::STATUS_REJECTED])) {
            abort(400);
        }
        $warranty_report = WarrantyReport::findOrFail($id);
        $warranty_report->status = $status;
        $warranty_report->approved_time = Carbon::now();
        $warranty_report->save();

        // gửi thông báo
        $notification = new Notification();
        $notification->url = route("warrantyReport.show", $warranty_report->id, false);
        $notification->content = "Biên bản sửa chữa bảo hành của bạn đã " . ($status == WarrantyReport::STATUS_APPROVED ? 'được duyệt' : 'bị từ chối');
        $notification->status = 0;
        $notification->receiver_id = $warranty_report->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $warranty_report->created_by,
            messageFromNotification($notification));

        return $this->responseSuccess($warranty_report);
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        WarrantyReportCost::where('parent_id', $id)->delete();
        WarrantyReportDescription::where('warranty_report_id', $id)->delete();
        WarrantyReportExternalProduct::where('warranty_report_id', $id)->delete();
        $warranty_report = WarrantyReport::findOrFail($id);
        $warranty_report->delete();

        return redirect()->route('warrantyReport.index');
    }

    public function sendNotifyToCustomerCare($warranty_report)
    {
        $users = Employee::whereHas('roles', function ($q) {
            $q->where('name', 'Chăm sóc khách hàng');
        })->get();

        foreach ($users as $user) {
            $notification = new Notification();
            $notification->url = route("warrantyReport.show", $warranty_report->id, false);
            $notification->content = "Bạn có một biên bản sửa chữa bảo hành cần duyệt từ " . Auth::user()->fullname;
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
     * @return JsonResponse
     */
    public function getDataForPaymentRequest($id) {
        $object = WarrantyReport::query()
            ->with(['externalProducts', 'costs', 'costs.cost', 'costs.attachments', 'employee_create', 'employee_create.info'])
            ->where('id', $id)
            ->firstOrFail();
        $result = [];
        if($object->costs) {
            foreach($object->costs as $costObj) {
                $result[] = [
                    'warranty_report_id' => $object->id,
                    'name' => $costObj->cost->name,
                    'note' => $costObj->note,
                    'customer_name' => $object->customer_name,
                    'quantity' => $costObj->quantity,
                    'price' => $costObj->price,
                    'vat_percent' => $costObj->vat_percent,
                    'total_amount' => $costObj->total_amount,
                    'warranty_report_code' => $object->code,
                ];
            }
        }
        if($object->externalProducts) {
            foreach($object->externalProducts as $external_product) {
                $result[] = [
                    'warranty_report_id' => $object->id,
                    'name' => $external_product->product_name,
                    'note' => '',
                    'quantity' => $external_product->quantity,
                    'price' => $external_product->price,
                    'vat_percent' => $external_product->vat_percent,
                    'total_amount' => $external_product->total_amount,
                    'customer_name' => $object->customer_name,
                    'warranty_report_code' => $object->code,
                ];
            }
        }
        $object['items'] = $result;
        return $this->responseSuccess($object);
    }
}
