<?php

namespace App\Http\Controllers\Customercare;

use App\CustomClasses\Report;
use App\Employee;
use App\Helpers\FileHelper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyPaymentRequestApproveRequest;
use App\Http\Requests\WarrantyPaymentRequestRequest;
use App\Http\Requests\WarrantyPaymentRequestUpdateRequest;
use App\Http\Requests\WarrantyReportUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\File;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WarrantyPaymentRequest;
use App\Model\Customers\WarrantyPaymentRequestCostDetail;
use App\Model\Customers\WarrantyPaymentRequestCostSummary;
use App\Model\Customers\WarrantyPaymentRequestDetail;
use App\Model\Customers\WarrantyReport;
use App\Model\Customers\WarrantyReportCost;
use App\Model\Customers\WarrantyReportExternalProduct;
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

class WarrantyPaymentRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_payment_requests';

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
        $warrantyPaymentRequests = WarrantyPaymentRequest::searchByFilter($request);
        return Datatables::of($warrantyPaymentRequests)
            ->editColumn('created_at', function ($warrantyPaymentRequest) {
                return $warrantyPaymentRequest->created_at ? $warrantyPaymentRequest->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($warrantyPaymentRequest) {
                return '<a href="' . route('warrantyPaymentRequest.show',
                        $warrantyPaymentRequest->id) . '" title="Xem">' . $warrantyPaymentRequest->code . '</a>';
            })
            ->editColumn('employeeRequest', function ($warrantyPaymentRequest) {
                return $warrantyPaymentRequest->employeeRequest->info->fullname;
            })
            ->editColumn('status', function ($warrantyPaymentRequest) {
                return getStatus($warrantyPaymentRequest->status, WarrantyPaymentRequest::STATUSES);
            })->addColumn('action', function ($warrantyPaymentRequest) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($warrantyPaymentRequest->status == WarrantyPaymentRequest::STATUS_CREATING) {
                    $result = $result . ' <a href="' . route('warrantyPaymentRequest.edit',
                            $warrantyPaymentRequest->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('warrantyPaymentRequest.delete',
                            $warrantyPaymentRequest->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                } elseif ($warrantyPaymentRequest->status == WarrantyPaymentRequest::STATUS_WAITING_APPROVE || $warrantyPaymentRequest->status == WarrantyPaymentRequest::STATUS_APPROVED) {
                    $result = $result . ' <a href="' . route('warrantyPaymentRequest.print',
                            $warrantyPaymentRequest->id) . '" title="In đề nghị" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In đề nghị</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })->editColumn('created_by', function ($warrantyPaymentRequest) {
                return $warrantyPaymentRequest->employee_create->fullname;
            })->rawColumns(['code', 'status', 'action'])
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
     * @param WarrantyPaymentRequestRequest $request
     * @return JsonResponse
     */
    public function store(WarrantyPaymentRequestRequest $request)
    {
        $storeData = $request->only([
            'type',
            'type_payment',
            'type_money_id',
            'exchange_rate',
            'reason',
            'employee_request_id',
            'note',
            'status'
        ]);

        DB::beginTransaction();
        try {
            $warranty_payment_request = new WarrantyPaymentRequest();
            $warranty_payment_request->fill($storeData);
            $warranty_payment_request->save();
            $warranty_payment_request->generateCode();

            $warranty_payment_request->warranty_report_lists()->sync($request->warranty_report_ids);
            $warranty_payment_request->warranty_report_lists()->update(['warranty_reports.status' => WarrantyReport::STATUS_PAYMENT_REQUESTING]);
            $warranty_payment_request->syncCosts($request->costs);
            $warranty_payment_request_details = $request->warranty_payment_request_details;
            if ($warranty_payment_request_details) {
                foreach ($warranty_payment_request_details as $warranty_payment_request_detail) {
                    $warranty_payment_request_detail['warranty_payment_request_id'] = $warranty_payment_request->id;
                    $ep = new WarrantyPaymentRequestCostDetail();
                    $ep->fill($warranty_payment_request_detail);
                    $ep->save();
                }
            }

            if ($request->attachments) {
                FileHelper::uploadFiles($request->attachments, 'warranty_payment_request', $warranty_payment_request->id,
                WarrantyPaymentRequest::class);
            }

            if ($warranty_payment_request->status == WarrantyPaymentRequest::STATUS_WAITING_APPROVE) {
                $warranty_payment_request->sendNotifyToAccounting();
            }

            DB::commit();
            return $this->responseSuccess($warranty_payment_request);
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
        $warranty_payment_request = WarrantyPaymentRequest::query()
            ->with([
                'employeeRequest',
                'employeeRequest.info',
                'warranty_report_lists',
                'warranty_report_lists.employee_create',
                'warranty_report_lists.employee_create.info',
                'warranty_reports',
                'warranty_reports.warranty_report',
                'attachments',
                'costs',
                'costs.attachments'
            ])
            ->where('id', $id)
            ->firstOrFail();
        if (!$warranty_payment_request->canEdit()) {
            return view('not_found');
        }

        $warranty_payment_request['department_name'] = $warranty_payment_request->department->name;

        foreach($warranty_payment_request->warranty_reports as $warranty_report) {
            $warranty_report['warranty_report_code'] = $warranty_report->warranty_report->code;
            $warranty_report['customer_name'] = $warranty_report->warranty_report->customer_name;
        }

        return view($this->view . '.edit', compact('warranty_payment_request'));
    }

    /**
     * @param $id
     * @param WarrantyPaymentRequestRequest $request
     * @return JsonResponse
     */
    public function update(WarrantyPaymentRequestUpdateRequest $request, $id)
    {
        $warranty_payment_request = WarrantyPaymentRequest::findOrFail($id);

        $storeData = $request->only([
            'type',
            'type_payment',
            'type_money_id',
            'exchange_rate',
            'reason',
            'employee_request_id',
            'note',
            'status'
        ]);

        DB::beginTransaction();
        try {
            $warranty_payment_request->fill($storeData);
            $warranty_payment_request->save();

            $warranty_payment_request->warranty_report_lists()->sync($request->warranty_report_ids);
            $warranty_payment_request->warranty_report_lists()->update(['warranty_reports.status' => WarrantyReport::STATUS_PAYMENT_REQUESTING]);
            $warranty_payment_request->syncCosts($request->costs);
            $warranty_payment_request->warranty_reports()->delete();
            $warranty_payment_request_details = $request->warranty_payment_request_details;
            if ($warranty_payment_request_details) {
                foreach ($warranty_payment_request_details as $warranty_payment_request_detail) {
                    $warranty_payment_request_detail['warranty_payment_request_id'] = $warranty_payment_request->id;
                    $ep = new WarrantyPaymentRequestCostDetail();
                    $ep->fill($warranty_payment_request_detail);
                    $ep->save();
                }
            }

            if ($request->attachments) {
                FileHelper::uploadFiles($request->attachments, 'warranty_payment_request', $warranty_payment_request->id,
                WarrantyPaymentRequest::class);
            }

            if ($warranty_payment_request->status == WarrantyPaymentRequest::STATUS_WAITING_APPROVE) {
                $warranty_payment_request->sendNotifyToAccounting();
            }

            DB::commit();
            return $this->responseSuccess($warranty_payment_request);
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
        $warranty_payment_request = WarrantyPaymentRequest::query()
            ->with([
                'employeeRequest',
                'employeeRequest.info',
                'warranty_report_lists',
                'warranty_report_lists.employee_create',
                'warranty_report_lists.employee_create.info',
                'warranty_reports',
                'warranty_reports.warranty_report',
                'attachments',
                'costs',
                'costs.attachments'
            ])
            ->where('id', $id)
            ->firstOrFail();
        $warranty_payment_request['department_name'] = $warranty_payment_request->department->name;
        foreach($warranty_payment_request->warranty_reports as $warranty_report) {
            $warranty_report['warranty_report_code'] = $warranty_report->warranty_report->code;
            $warranty_report['customer_name'] = $warranty_report->warranty_report->customer_name;
        }
        return view($this->view . '.show', compact('warranty_payment_request'));
    }

    public function getData($id)
    {
        $data = WarrantyPaymentRequest::query()->where('status', WarrantyPaymentRequest::STATUS_APPROVED)
            ->with([
                'employee_create'
            ])->findOrFail($id);
        $data->created_by_name = $data->employee_create->fullname;
        $data->department_name = $data->employee_create->info->department->name;
        $details = [];
        $costs = $data->costs;
        $warranty_reports = $data->warranty_reports;
        foreach($warranty_reports as $obj) {
            $item = [
                'customer_name' => $obj->warranty_report->customer_name,
                'customer_code' => $obj->warranty_report->customer->code,
                'warranty_report_code' => $obj->warranty_report->code,
                'customer_id' => $obj->warranty_report->customer_id,
                'costtable_type' => WarrantyPaymentRequestCostDetail::class,
                'costtable_id' => $obj->id,
                'warranty_report_code' => $obj->warranty_report->code,
                'note' => $obj->note,
                'description' => '',
                'payment_money_request' => $obj->quantity*$obj->price,
                'is_vat' => false
            ];
            $item['description'] = $obj->name. '-' .$item['warranty_report_code'].'-'.$item['customer_code'].'-'.$item['customer_name'];
            array_push($details, $item);
            if($obj->vat_percent > 0) {
                $item['payment_money_request'] = $obj->total_amount - $item['payment_money_request'];
                $item['is_vat'] = true;
                array_push($details, $item);
            }
        }
        foreach($costs as $cost) {
            $item = [
                'customer_name' => null,
                'customer_code' => null,
                'warranty_report_code' => null,
                'customer_id' => null,
                'costtable_type' => WarrantyPaymentRequestCostSummary::class,
                'costtable_id' => $cost->id,
                'warranty_report_code' => null,
                'note' => $cost->note,
                'description' => '',
                'payment_money_request' => $cost->quantity*$cost->price,
                'is_vat' => false
            ];
            $item['description'] = $cost->cost->name;
            array_push($details, $item);
            if($cost->vat_percent > 0) {
                $item['payment_money_request'] = $cost->total_amount - $item['payment_money_request'];
                $item['is_vat'] = true;
                array_push($details, $item);
            }
        }
        $data->details = $details;
        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @param WarrantyPaymentRequestApproveRequest $request
     * @return JsonResponse
     */
    public function approve($id, WarrantyPaymentRequestApproveRequest $request)
    {
        $status = $request->get('status');
        $warranty_payment_request = WarrantyPaymentRequest::findOrFail($id);
        DB::beginTransaction();
        try {
            $warranty_payment_request->status = $status;
            $warranty_payment_request->approved_time = Carbon::now();
            $warranty_payment_request->approver_id = Auth::id();
            $warranty_payment_request->save();

            if ($status == WarrantyPaymentRequest::STATUS_REJECTED) {
                $warranty_payment_request->warranty_report_lists()
                    ->update(['warranty_reports.status' => WarrantyReport::STATUS_PAYMENT_REQUEST_REJECTED]);
                WarrantyPaymentRequestDetail::query()
                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                    ->update(['status' => WarrantyPaymentRequestDetail::STATUS_REJECTED]);
                WarrantyPaymentRequestCostDetail::query()
                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                    ->update(['status' => WarrantyPaymentRequestDetail::STATUS_REJECTED]);
                WarrantyPaymentRequestCostSummary::query()
                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                    ->update(['status' => WarrantyPaymentRequestDetail::STATUS_REJECTED]);
            } else {
                $costs = $request->costs;
                $warranty_payment_request_details = $request->warranty_payment_request_details;
                $warranty_report_approved_ids = [];
                $cost_id_approve = [];
                $cost_id_reject = [];
                $detail_approve_ids = [];
                $detail_reject_ids = [];
                if(!empty($costs)) {
                    foreach($costs as $cost) {
                        if($cost['status'] == 'true') {
                            array_push($cost_id_approve, $cost['id']);
                        } else {
                            array_push($cost_id_reject, $cost['id']);
                        }
                    }
                }
                if(!empty($warranty_payment_request_details)) {
                    foreach($warranty_payment_request_details as $detail) {
                        if($detail['status'] == 'true') {
                            array_push($detail_approve_ids, $detail['id']);
                            array_push($warranty_report_approved_ids, $detail['warranty_report_id']);
                        } else {
                            array_push($detail_reject_ids, $detail['id']);
                        }
                    }
                }

                $warranty_report_reject_ids = WarrantyPaymentRequestDetail::query()
                                                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                                                    ->whereNotIn('id', $warranty_report_approved_ids)
                                                    ->pluck('id')->all();
                
                // update detail

                WarrantyPaymentRequestDetail::query()
                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                    ->whereIn('id', $warranty_report_approved_ids)
                    ->update(['status' => WarrantyPaymentRequestDetail::STATUS_APPROVED]);
                WarrantyPaymentRequestDetail::query()
                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                    ->whereIn('id', $warranty_report_reject_ids)
                    ->update(['status' => WarrantyPaymentRequestDetail::STATUS_REJECTED]);
                // update cost detail

                WarrantyPaymentRequestCostDetail::query()
                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                    ->whereIn('id', $detail_approve_ids)
                    ->update(['status' => WarrantyPaymentRequestDetail::STATUS_APPROVED]);
                WarrantyPaymentRequestCostDetail::query()
                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                    ->whereIn('id', $detail_reject_ids)
                    ->update(['status' => WarrantyPaymentRequestDetail::STATUS_REJECTED]);
                
                // update cost summary

                WarrantyPaymentRequestCostSummary::query()
                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                    ->whereIn('id', $cost_id_approve)
                    ->update(['status' => WarrantyPaymentRequestDetail::STATUS_APPROVED]);
                    WarrantyPaymentRequestCostSummary::query()
                    ->where('warranty_payment_request_id', $warranty_payment_request->id)
                    ->whereIn('id', $cost_id_reject)
                    ->update(['status' => WarrantyPaymentRequestDetail::STATUS_REJECTED]);

                $warranty_payment_request->warranty_report_lists()
                    ->whereIn('warranty_reports.id', $warranty_report_approved_ids)
                    ->update(['warranty_reports.status' => WarrantyReport::STATUS_PAYMENT_REQUEST_APPROVED]);


                if (count($warranty_report_reject_ids)) {
                    $warranty_payment_request->warranty_report_lists()
                        ->whereIn('warranty_reports.id', $warranty_report_reject_ids)
                        ->update(['warranty_reports.status' => WarrantyReport::STATUS_PAYMENT_REQUEST_REJECTED]);
                }
            }

            // gửi thông báo
            $content = "Đề nghị thanh toán chi phí đi bảo hành của bạn đã " . ($status == WarrantyPaymentRequest::STATUS_APPROVED ? 'được duyệt' : 'bị từ chối');
            NotificationHelper::sendNotify($warranty_payment_request->employee_create,
                route("warrantyPaymentRequest.show", $warranty_payment_request->id, false), $content);

            DB::commit();
            return $this->responseSuccess($warranty_payment_request);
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
        $warranty_payment_request = WarrantyPaymentRequest::findOrFail($id);
        $warranty_payment_request->delete();

        return redirect()->route('warrantyPaymentRequest.index');
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function print($id)
    {
        $object = WarrantyPaymentRequest::findOrFail($id);
        $template = ReportTemplate::where('id', ReportTemplate::DNTTCPBH)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }
}
