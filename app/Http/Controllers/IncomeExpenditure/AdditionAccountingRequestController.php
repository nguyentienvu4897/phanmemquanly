<?php

namespace App\Http\Controllers\IncomeExpenditure;

use App\Contract;
use App\CustomClasses\Report;
use App\Employee;
use App\ExcelExports\BillPaymentExcel;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeExpenditure\BillPayments\BillPaymentStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\ReportTemplate;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Helpers\NotificationHelper;
use App\Http\Requests\IncomeExpenditure\AdditionAccountingRequest\AdditionAccountingStoreRequest;
use App\Model\Accounting\Currency;
use App\Model\IncomeExpenditure\AdditionAccountingRequest;
use App\Model\IncomeExpenditure\AdditionAccountingRequestDepartment;
use App\Model\IncomeExpenditure\AdditionAccountingRequestEmployee;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use Illuminate\Support\Facades\Validator;
use Matrix\Operators\Addition;
use stdClass;
use Response;

class AdditionAccountingRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'income_expenditure.addition_accounting_requests';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'index');
        return view($this->view . '.index', compact(['type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws Exception
     */
    public function searchData(Request $request)
    {
        $data = AdditionAccountingRequest::searchByFilter($request);
        return Datatables::of($data)

            ->editColumn('code', function ($object) {
                return '<a href="' . route('additionAccountingRequest.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('type', function ($object) {
                return $object->type ? AdditionAccountingRequest::TYPE[$object->type] : '';
            })
            ->editColumn('object', function ($object) {
                if ($object->supplier_id) return $object->supplier_code.' - '.$object->supplier_name;
                if ($object->customer_id) return $object->customer_code.' - '.$object->customer_name;
                if ($object->employee_id) return $object->employee_code.' - '.$object->employee_name;
                if ($object->details->count()) {
                    $detail0 = $object->details[0];
                    return $detail0->objectable_code.' - '.$detail0->objectable_name;
                }
                return '';
            })
            ->editColumn('note', function ($object) {
                if ($object->details->count()) {
                    $detail0 = $object->details[0];
                    return $detail0->note;
                }
                if ($object->note) return $object->note;
                return '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, AdditionAccountingRequest::STATUSES);
            })
            ->editColumn('send_date', function ($object) {
                return $object->send_date ? Carbon::parse($object->send_date)->format('d/m/Y') : null;
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? Carbon::parse($object->created_at)->format('d/m/Y') : null;
            })
            ->editColumn('created_by', function ($object) {
                return $object->created_by ? $object->employee_create->fullname : null;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : null;
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approver_time ? Carbon::parse($object->approver_time)->format('d/m/Y') : null;
            })
            ->editColumn('money', function ($object) {
                return formatCurrency($object->money, 2);
            })

            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                $html .= ' <a href="' . route('additionAccountingRequest.print',
                        $object->id) . '" class="dropdown-item" title="In">  In</a>';
                $html .= '<a href="' . route('additionAccountingRequest.export', $object->id) . '" title="Xuất Excel" class="dropdown-item export-billcome"
                data-id="' . $object->id . '"> Xuất Excel</a> ';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('additionAccountingRequest.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa </a>';
                }
                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('additionAccountingRequest.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }

                if ($object->canApprove() && $object->type != 7) {
                    $html .= ' <a href="' . route('bill_adjust_dept.create') . '?addition_accounting_request_id='.$object->id.'" class="dropdown-item" title="Lập phiếu kế toán">  Lập phiếu kế toán</a>';
                }

                if ($object->canApproveSupport() && $object->type == 7) {
                    $html .= ' <a href="' . route('bill_adjust_dept.create') . '?addition_accounting_request_id='.$object->id.'" class="dropdown-item" title="Lập phiếu kế toán">  Lập phiếu kế toán</a>';
                }

                return $html;
            })
            ->rawColumns(['action', 'code', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $object = AdditionAccountingRequest::find($id);
        if ($object->type === 7) {
            $data = AdditionAccountingRequest::getDataForCoordination($id);
            return view($this->view . '.show_accouting', compact('data', 'object'));
        }
        $data = AdditionAccountingRequest::getDataForEdit($id);
        return view($this->view . '.show', compact('data', 'object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        return view($this->view . '.create');
    }

    /**
     * @return JsonResponse
     */
    public function store(AdditionAccountingStoreRequest $request)
    {
        $message = 'Thao tác thành công!';
        DB::beginTransaction();
        try {
            $object = new AdditionAccountingRequest();
            $object->type = $request->type;
            $object->firm_warranty_confirm_id = $request->firm_warranty_confirm_id;
            $object->firm_warranty_confirm_code = $request->firm_warranty_confirm_code;
            $object->object_type = $request->object_type;
            $object->supplier_id = $request->supplier_id;
            $object->customer_id = $request->customer_id;
            $object->employee_id = $request->employee_id;
            $object->money = $request->money;
            $object->note = $request->note;
            $object->inventory_discrepancy_handling_import_id = $request->inventory_discrepancy_handling_import_id;
            $object->inventory_discrepancy_handling_import_code = $request->inventory_discrepancy_handling_import_code;
            $object->currency = $request->currency;
            $object->type_money_id = $request->type_money_id;
            $object->exchange_rate = $request->exchange_rate;


            $object->code = randomString();
            $object->status = $request->status;
            $object->save();

            $object->generateCode();

            $supplier = Supplier::query()->find($request->supplier_id);
            if ($supplier) {
                $object->supplier_code = $supplier->code;
                $object->supplier_name = $supplier->fullname;
                $object->save();
            }

            $customer = Customer::query()->find($request->customer_id);
            if ($customer) {
                $object->customer_code = $customer->code;
                $object->customer_name = $customer->fullname;
                $object->save();
            }

            $employee = Employee::query()->with(['info'])->find($request->employee_id);
            if ($employee) {
                $object->employee_code = $employee->info->code;
                $object->employee_name = $employee->info->fullname;
                $object->save();
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'addiiton_accounting_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }



            $object->save();
            if ($request->details) {
                $object->syncDetails($request->details);
            }

            if ($object->status == AdditionAccountingRequest::CHO_DUYET) {
                $content = "Bạn có một phiếu yêu cầu hạch toán bổ sung cần duyệt từ " . auth()->user()->fullname;
                $url = route("additionAccountingRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, $content);
                $object->send_date = Carbon::now();
                $object->save();
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            dd($e);

            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thao tác thất bại!');
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(Request $request, $id)
    {
        $data = AdditionAccountingRequest::getDataForEdit($id);

        return view($this->view . '.edit', compact('data'));
    }

    /**
     * @param BillPaymentStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(AdditionAccountingStoreRequest $request, $id)
    {
        $message = 'Thao tác thành công!';
        DB::beginTransaction();
        try {
            $object = AdditionAccountingRequest::query()->where('id', $id)->first();
            $object->type = $request->type;
            $object->firm_warranty_confirm_id = $request->firm_warranty_confirm_id;
            $object->firm_warranty_confirm_code = $request->firm_warranty_confirm_code;
            $object->object_type = $request->object_type;
            $object->supplier_id = $request->supplier_id;
            $object->customer_id = $request->customer_id;
            $object->employee_id = $request->employee_id;
            $object->note = $request->note;
            $object->money = $request->money;
            $object->status = $request->status;
            $object->inventory_discrepancy_handling_import_id = $request->inventory_discrepancy_handling_import_id;
            $object->inventory_discrepancy_handling_import_code = $request->inventory_discrepancy_handling_import_code;
            $object->currency = $request->currency;
            $object->type_money_id = $request->type_money_id;
            $object->exchange_rate = $request->exchange_rate;
            $object->save();
            $supplier = Supplier::query()->find($request->supplier_id);
            if ($supplier) {
                $object->supplier_code = $supplier->code;
                $object->supplier_name = $supplier->fullname;
                $object->save();
            }
            $employee = Employee::query()->find($request->employee_id);
            if ($employee) {
                $object->employee_code = $employee->info->code;
                $object->employee_name = $employee->info->fullname;
                $object->save();
            }


            $customer = Customer::query()->find($request->customer_id);
            if ($customer) {
                $object->customer_code = $customer->code;
                $object->customer_name = $customer->fullname;
                $object->save();
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'addiiton_accounting_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();
            if ($request->details) {
                $object->syncDetails($request->details);
            }
            if ($object->status == AdditionAccountingRequest::CHO_DUYET) {
                $content = "Bạn có một phiếu yêu cầu hạch toán bổ sung cần duyệt từ " . auth()->user()->fullname;
                $url = route("additionAccountingRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, $content);
                $object->send_date = Carbon::now();
                $object->save();
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return $this->responseErrors('Thao tác thất bại!');
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function delete($id, Request $request)
    {
        AdditionAccountingRequest::query()->where('id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Thao tác thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function deleteCombine($id, Request $request)
    {
        AdditionAccountingRequestEmployee::where('addition_accounting_request_id', $id)->delete();
        AdditionAccountingRequestDepartment::where('parent_id', $id)->delete();
        AdditionAccountingRequest::query()->where('id', $id)->delete();
    }

    public function deleteFile(Request $request, $id) {
        $object = AdditionAccountingRequest::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền');
        };
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            return $this->responseErrors('Không có file');
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $object->attachments = join(", ", $attachments);
        $object->save();

        return $this->responseSuccess('Xóa thành công');
    }




    /** in phiếu */
    public function print($id)
    {
        $billPayment = AdditionAccountingRequest::getDataForEdit($id);
        // in 1 hoặc nhiều khách hàng

        if(in_array($billPayment->type, [1,2,3,6]) || ! $billPayment->type) {
            // nếu phiếu có 1 khách in liên trên cùng 1 trang a4
            if($billPayment->details()->count() == 1) {
                $template_ = ReportTemplate::where('id', ReportTemplate::PHIEU_CHI_TIEN)->firstOrFail();
                $template_ = fillReport($template_->template, $billPayment->getPrintData($billPayment, 2));
                $template_ = clearNull($template_);

                $template = ReportTemplate::where('id', ReportTemplate::PHIEU_CHI_TIEN)->firstOrFail();
                $template = fillReport($template->template, $billPayment->getPrintData($billPayment, 1));
                $template = clearNull($template);
                $template .= '<br><br><br><br><br><br><br><br><br>'.$template_;
            } else {
                $template_ = ReportTemplate::where('id', ReportTemplate::PHIEU_CHI_TIEN_NHIEU_KHACH_HANG)->firstOrFail();
                $template_ = fillReport($template_->template, $billPayment->getPrintData($billPayment, 2));
                $template_ = clearNull($template_);

                $template = ReportTemplate::where('id', ReportTemplate::PHIEU_CHI_TIEN_NHIEU_KHACH_HANG)->firstOrFail();
                $template = fillReport($template->template, $billPayment->getPrintData($billPayment, 1));
                $template = clearNull($template);
                $template .= '<br><div class="page-break active"></div>'. $template_;
            }
        } else if(in_array($billPayment->type, [12])) {
            $template_ = ReportTemplate::where('id', ReportTemplate::PHIEU_CHI_TIEN)->firstOrFail();
            $template_ = fillReport($template_->template, $billPayment->getPrintData($billPayment, 2));
            $template_ = clearNull($template_);

            $template = ReportTemplate::where('id', ReportTemplate::PHIEU_CHI_TIEN)->firstOrFail();
            $template = fillReport($template->template, $billPayment->getPrintData($billPayment, 1));
            $template = clearNull($template);
            $template .= '<br><br><br><br><br><br><br><br><br>'.$template_;
        } else {
            // in phiếu chi loại chi thu nhập cho nhân viên
            $template = ReportTemplate::where('id', ReportTemplate::PHIEU_CHI_THU_NHAP_NHAN_VIEN)->firstOrFail();

            $template = fillReport($template->template, $billPayment->getPrintData($billPayment, 1));
            $template = clearNull($template);
        }


        return view('print', compact('template'));
    }

    public function export($id, Request $request)
    {
        $billPayment = AdditionAccountingRequest::getDataForEdit($id);

        return (new BillPaymentExcel())
            ->forData($billPayment->getPrintData($billPayment, 1, 'export'), $billPayment)
            ->download('phieu_chi_tien_' . $billPayment->code . '.xlsx');
    }

    public function getForBillAdjustDept ($id)
    {
        $object = AdditionAccountingRequest::find($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền');
        }
        if ($object->type == 7) {
            $data = AdditionAccountingRequest::getDataForCoordination($id);
            $details = $object->getForBillAdjustDeptCoordination($data);
        } else {
            $details = $object->getForBillAdjustDept();
        }
        
        $data = $object->toArray();
        if ($object->type == 7) {
            $data['date_accounting'] = Carbon::now()->format('d/m/Y');
        }
        $data['type_money_id'] = $object->type_money_id;
        $data['details'] = $details;
        return $this->responseSuccess($data);
    }

    public function reject($id, Request $request)
    {
        $object = AdditionAccountingRequest::find($id);

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $rule = [
            'comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo hợp đồng thất bại!', $validate->errors());
        }

        $object->comment = $request->comment;
        $object->status = AdditionAccountingRequest::DANG_TAO;
        $object->save();

        $url = route("additionAccountingRequest.show", $object->id, false);
        $content =  auth()->user()->fullname." không duyệt phiếu yêu cầu hạch toán bổ sung: <b>$object->code</b>";
        NotificationHelper::sendNotify($object->created_by, $url, $content, auth()->user()->id);

        return $this->responseSuccess([], 'Thao tác thành công!');

    }

}
