<?php

namespace App\Http\Controllers\Customercare;

use App\Contract;
use App\CustomClasses\Report;
use App\Employee;
use App\ExcelExports\BillPaymentExcel;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerCare\WarrantyPaymentStoreRequest;
use App\Http\Requests\IncomeExpenditure\BillPayments\BillPaymentUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\ReportTemplate;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentRequest;

use App\Model\Customers\WarrantyPayment;
use App\Model\Customers\WarrantyPaymentRequest;
use App\Model\Customers\WarrantyPaymentDetail;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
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

class WarrantyPaymentsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_payments';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $_type = $request->get('_type', 'index');
        return view($this->view . '.index', compact(['_type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws Exception
     */
    public function searchData(Request $request)
    {
        $bill_payment = WarrantyPayment::searchByFilter($request);

        return Datatables::of($bill_payment)
            ->editColumn('type', function ($object) {
                if ($object->bill_payment_request) {
                    return WarrantyPaymentRequest::TYPE[$object->bill_payment_request->type];
                } else {
                    return WarrantyPaymentRequest::TYPE[$object->type];
                }

            })
            ->editColumn('code_warranty_payment_request', function ($object) {
                if ($object->warranty_payment_request_id) {
                    return '<a href="' . route('warrantyPaymentRequest.show', $object->warranty_payment_request_id) . '" target="_blank">' . $object->warranty_payment_request->code . '</a>';
                }
                return '';
            })
            ->addColumn('total_payment_money_approve', function ($object) {
                if($object->status != 3) {
                    return formatCurrency($object->sum_payment_money_request_exchange);
                }
                return formatCurrency($object->sum_payment_money_approve_exchange) ?? 0;
            })
            ->addColumn('department', function ($object) {
//                if ($object->type == 4) {
//                    return $object->department_id ? $object->department->name : null;
//                }
//                return $object->bill_payment_request ? $object->bill_payment_request->department->name : null;
                return $object->warranty_payment_request ? $object->warranty_payment_request->department->name : ( $object->payment_department->name ?? null);
            })
            ->editColumn('created_by_request', function ($object) {
                return $object->warranty_payment_request ? $object->warranty_payment_request->employee_create->fullname : null;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('warranty_payments.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, WarrantyPayment::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                $html .= ' <a href="' . route('warranty_payments.print',
                        $object->id) . '" class="dropdown-item" title="In">  In</a>';
                $html .= '<a href="' . route('warranty_payments.export', $object->id) . '" title="Xuất Excel" class="dropdown-item export-billcome"
                data-id="' . $object->id . '"> Xuất Excel</a> ';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('warranty_payments.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa phiếu chi</a>';
                }
                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('warranty_payments.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }

                return $html;
            })
            ->rawColumns(['action', 'code', 'status', 'code_warranty_payment_request'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $data = WarrantyPayment::getDataForEdit($id);

        return view($this->view . '.show', compact('data'));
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
    public function store(WarrantyPaymentStoreRequest $request)
    {
        $message = 'Thêm phiếu chi bảo hành, sửa chữa thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();

            $warranty_payment = WarrantyPayment::create(array_merge([
                'code' => WarrantyPayment::generateCode()
            ], $data));
            $warranty_payment->syncDetails($request->details);

            if ($warranty_payment->status == WarrantyPayment::STATUS_AWAITING_APPROVE) {
                $warranty_payment->updateStatusAndSendNotifyWarrantyPaymentRequest($request->bill_payment_request_id);
                $message = "Phiếu chi bảo hành, sửa chữa tạo thành công!";
            }

            if ($warranty_payment->status == WarrantyPayment::STATUS_AWAITING_ACCOUNTING_APPROVE) {
                $content = "Bạn có một phiếu chi bảo hành, sửa chữa cần duyệt từ " . auth()->user()->fullname;
                $url = route("warranty_payments.show", $warranty_payment->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán trưởng duyệt phiếu chi', $url, $content);
                $warranty_payment->accounting_approved_id = auth()->user()->id;
                $warranty_payment->save();
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm phiếu chi thất bại!');
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(Request $request, $id)
    {
        $data = WarrantyPayment::getDataForEdit($id);

        return view($this->view . '.edit', compact('data'));
    }


    public function update(WarrantyPaymentStoreRequest $request, $id)
    {
        $message = 'Cập nhật phiếu chi bảo hành, sửa chữa thành công!';
        DB::beginTransaction();
        try {
            $data = $request->only(['warranty_payment_request_id', 'account_has', 'status', 'receiver_id']);

            /** @var BillPayment $bill_payment */
            $warranty_payment = WarrantyPayment::query()->where('id', $id)->first();

            $warranty_payment->syncDetails($request->details);

            $warranty_payment->update($data);

            if ($warranty_payment->status == BillPayment::STATUS_AWAITING_APPROVE) {
                $warranty_payment->updateStatusAndSendNotifyWarrantyPaymentRequest($request->warranty_payment_request_id);
                $message = "Phiếu chi tiền tạo thành công! Phiếu chi tiền cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
                if ($warranty_payment->type == 4) {
                    $warranty_payment->accounting_approved_id = auth()->user()->id;
                    $warranty_payment->save();
                }
            }

            if ($warranty_payment->status == BillPayment::STATUS_AWAITING_ACCOUNTING_APPROVE) {
                $employee_create = $warranty_payment->employee_create->info->fullname;
                $content = "Bạn có một phiếu chi tiền cần duyệt từ " . $employee_create;
                $url = route("warranty_payments.show", $warranty_payment->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán trưởng duyệt phiếu chi', $url, $content);
            }

            if ($warranty_payment->status == BillPayment::STATUS_APPROVED) {
                $warranty_payment->date_accounting = Carbon::now()->format('Y-m-d');
                $warranty_payment->approved_id = auth()->user()->id;
                $warranty_payment->save();
                // TODO: check lai
                // if (in_array($warranty_payment->type, [1,2,3])) {
                //     WarrantyPaymentRequest::query()->where('id', $request->warranty_payment_request_id)->update(['status' => WarrantyPaymentRequest::STATUS_APPROVED_WARRANTY_PAYMENT]);
                //     $warranty_payment->saveAccountsDetail();
                //     $warranty_payment->syncPaymentMoneyApprove($request->details);
                // } else {
                //     if ($warranty_payment->type == 4) {
                //         $warranty_payment->saveAccountsDetailEmployee();
                //     }
                // }
                $message = "Duyệt phiếu chi thành công!";
            }

            if ($warranty_payment->status == WarrantyPaymentRequest::STATUS_CANCEL) {
              WarrantyPaymentRequest::query()->where('id', $request->bill_payment_request_id)->update(['status' => WarrantyPaymentRequest::STATUS_CANCEL]);
                $message = "Hủy phiếu chi thành công!";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return $this->responseErrors('Cập nhật phiếu chi thất bại!');
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function delete($id, Request $request)
    {
        WarrantyPayment::query()->where('id', $id)->delete();

        if($request->type == 'ajax') {
             return $this->responseSuccess();
        }

        return redirect()->back()->with([
            'message' => 'Xóa phiếu chi thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @return Application|Factory|View
     */
    public function forApproved()
    {
        return view($this->view . '.forApproved');
    }

    /**
     * @return Application|Factory|View
     */
    public function approved()
    {
        return view($this->view . '.approved');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getDataPaymentEmployee(Request $request): JsonResponse
    {
        $department_id = $request->get('department_id');
        if (!$department_id) {
            return $this->responseErrors('Không tìm thấy phòng ban');
        }

        $data_ad_payment_employees = AccountDetail::getDataAdPaymentEmployee();

        $employees = Employee::query()
            ->whereHas('info', function ($q) use ($department_id) {
            $q->where('department_id', $department_id);
        })->get();
        $details = [];
        $employee_ids = [];
        foreach ($employees as $employee) {
            $data_ad_payment_employee = $data_ad_payment_employees[$employee->id] ?? null;
            $payment_request = ($data_ad_payment_employee['diff_employee'] ?? 0) + ($data_ad_payment_employee['commission_month'] ?? 0) + ($data_ad_payment_employee['commission_quarter'] ?? 0) + ($data_ad_payment_employee['commission_bonus_quarter'] ?? 0);
            if ($payment_request <= 0) {
                continue;
            }
            $employee_ids[$employee->id] = true;
            $item_common = [
                'employee_id' => $employee->id,
                'employee_code' => $employee->info->code,
                'employee_name' => $employee->info->fullname,
                'account_number' => $employee->info->account_number,
                'bank_name' => $employee->info->bank_name,
                'bank_branch' => $employee->info->bank_branch,
                'diff_employee' => floatval($data_ad_payment_employee['diff_employee'] ?? 0),
                'commission_month' => floatval($data_ad_payment_employee['commission_month'] ?? 0),
                'commission_quarter' => floatval($data_ad_payment_employee['commission_quarter'] ?? 0),
                'commission_bonus_quarter' => floatval($data_ad_payment_employee['commission_bonus_quarter'] ?? 0),
                'payment_money_request' => floatval($payment_request),
                'payment_money_approve' => floatval($payment_request),
                'payment_diff_employee' => floatval($data_ad_payment_employee['diff_employee'] ?? 0),
                'payment_commission_month' => floatval($data_ad_payment_employee['commission_month'] ?? 0),
                'payment_commission_quarter' => floatval($data_ad_payment_employee['commission_quarter'] ?? 0),
                'payment_commission_bonus_quarter' => floatval($data_ad_payment_employee['commission_bonus_quarter'] ?? 0),
            ];
            array_push($details, $item_common);
        }

        return $this->responseSuccess(compact(['employee_ids', 'details']));
    }

    /** in phiếu */
    public function print($id)
    {
        $billPayment = BillPayment::getDataForEdit($id);
        // in 1 hoặc nhiều khách hàng

        if(in_array($billPayment->type, [1,2,3]) || ! $billPayment->type) {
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
        $billPayment = BillPayment::getDataForEdit($id);

        return (new BillPaymentExcel())
            ->forData($billPayment->getPrintData($billPayment, 1, 'export'), $billPayment)
            ->download('phieu_chi_tien_' . $billPayment->code . '.xlsx');
    }

}
