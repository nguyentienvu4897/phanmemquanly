<?php

namespace App\Http\Controllers\IncomeExpenditure;

use App\Employee;
use App\ExcelExports\BillPaymentRequestExcel;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeExpenditure\BillPaymentRequest\BillPaymentRequestChangeStatusRequest;
use App\Http\Requests\IncomeExpenditure\BillPaymentRequest\BillPaymentRequestStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Department;
use App\Model\Common\LicensePlate;
use App\Model\Common\OtherDeliveryTrip;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Road;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncomeRequest;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use Carbon\Carbon;
use Exception;
use stdClass;
use Response;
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
use App\Model\Accounting\Currency;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;

class BillPaymentRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'income_expenditure.bill_payment_requests';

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
        $bill_payment_request = BillPaymentRequest::searchByFilter($request);
        return Datatables::of($bill_payment_request)
            ->editColumn('type_payment', function ($object) {
                return $object->type_payment ? BillPaymentRequest::TYPE_PAYMENT[$object->type_payment] : null;
            })
            ->editColumn('type', function ($object) {
                return $object->type ? BillPaymentRequest::TYPE[$object->type] : null;
            })
            ->addColumn('customer', function ($object) {
                if (in_array($object->type, [2, 3, 6])) {
                    if ($object->type_payment == 2) {
                        $customer = $object->customer ?? null;
                        return $customer ? $customer->code . ' - ' . $customer->fullname : null;
                    }
                    $customer = $object->details[0]->customer ?? null;
                    return $customer ? ($customer->code . ' - ' . $customer->fullname) : null;
                } else if (in_array($object->type, [1])) {
                    if ($object->type_payment == 2) {
                        return $object->supplier_code . ' - ' . $object->supplier_name;
                    }
                    $supplier = $object->details[0]->supplier;
                    return $supplier ? ($supplier->code . ' - ' . $supplier->fullname) : null;
                } else if ($object->type == 12) {
                    return $object->supplier_code . ' - ' . $object->supplier_name;
                } else {
                    return '';
                }
            })
            ->addColumn('total_payment_money_request', function ($object) {
                if ($object->status == BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE ) {
                    $money = $object->details->sum('payment_money_manage');
                } else if ($object->status == BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE
                || $object->status == BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE ) {
                    $money = $object->details->sum('payment_money_accountant_debt');
                } else if ($object->status == BillPaymentRequest::STATUS_AWAITING_CREATE_BILL_PAYMENT
                || $object->status == BillPaymentRequest::STATUS_AWAITING_APPROVE_BILL_PAYMENT
                || $object->status == BillPaymentRequest::STATUS_APPROVED_BILL_PAYMENT) {
                    $money = $object->details->sum('payment_money_chief_accountant');
                } else {
                    $money = $object->details->sum('payment_money_request');
                }
                $currency = Currency::findOrFail($object->type_money_id)->name;

                return formatCurrency($money, 2) .' '. $currency ;
            })
            ->editColumn('department_name', function ($object) {
                return $object->employee_create->info->department->name ?? '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('manage_approved_time', function ($object) {
                return $object->manage_approved_time ? Carbon::parse($object->manage_approved_time)->format("d/m/Y") : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_payment_request.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillPaymentRequest::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                $html .= ' <a href="' . route('bill_payment_request.print',
                        $object->id) . '" class="dropdown-item" title="In" target="_blank">  In</a>';
                $html .= '<a href="' . route('bill_payment_request.export', $object->id) . '" title="Xuất Excel" class="dropdown-item export-billcome"
                data-id="' . $object->id . '"> Xuất Excel</a> ';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('bill_payment_request.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa</a>';
                }

                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('bill_payment_request.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }

                if ($object->canCreateBillPayment()) {
                    if ($object->type_payment == 1) {
                        $html .= '<a href="' . route('bill_payment.create') . '?bill_payment_request_id=' . $object->id . '" class="dropdown-item" title="Tạo phiếu chi">  Tạo phiếu chi</a>';
                    } else {
                        $html .= '<a href="' . route('bill_payment_authorization.create') . '?bill_payment_request_id=' . $object->id . '" class="dropdown-item" title="Tạo phiếu ủy nhiệm chi">  Tạo phiếu ủy nhiệm chi</a>';
                    }
                    $html .= ' <a href="' . route('bill_payment_request.show',
                            $object->id) . '" class="dropdown-item" title="Không duyệt">  Không duyệt</a>';
                }
                return $html;
            })
            ->rawColumns(['action', 'code', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $data = BillPaymentRequest::getDataForEdit($id);
        return view($this->view . '.show', compact('data'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        return view($this->view . '.create');
    }

    /**
     * @param BillPaymentRequestStoreRequest $request
     * @return JsonResponse
     */
    public function store(BillPaymentRequestStoreRequest $request)
    {
        //validate hợp đồng loại chi thưởng thực hiện hợp đồng
        if (in_array($request->type, [3,6])) {
            list($status, $mes) = $this->validateDetails($request->details);
            if (!$status) {
                return $this->responseErrors($mes);
            }
        }

        $message = 'Thêm phiếu đề nghị thanh toán tiền thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            /** @var BillPaymentRequest $bill_payment_request */

            $bill_payment_request = BillPaymentRequest::create(array_merge([
                'code' => BillPaymentRequest::generateCode()
            ], $data));
            $bill_payment_request->syncDetails($request->details);
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'bill_payment_requests');
                $results[] = $bill_payment_request->attachments;
                $bill_payment_request->attachments = join(', ', $results);
            }
            $bill_payment_request->save();
            if ($bill_payment_request->canSendNotify()) {
                // gui thong bao
                $content = "Bạn có một phiếu đề nghị thanh toán cần duyệt từ " . auth()->user()->fullname;
                $url = route("bill_payment_request.show", $bill_payment_request->id, false);
                $message = "Phiếu đề nghị thanh toán đã được gửi đến trưởng phòng!";
                if ($bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE) {
                    NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt đề nghị thanh toán', $url, $content, true);
                }
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm phiếu đề nghị thanh toán thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $data = BillPaymentRequest::getDataForEdit($id);
        return view($this->view . '.edit', compact('data'));
    }

    /**
     * @param BillPaymentRequestStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillPaymentRequestStoreRequest $request, $id)
    {

        //validate hợp đồng loại chi thưởng thực hiện hợp đồng
        $column = 'payment_money_request';
        if ($request->status == BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE) {
            $column = 'payment_money_manage';
        } else if ($request->status == BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE) {
            $column = 'payment_money_accountant_debt';
        } else if ($request->status == BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE) {
            $column = 'payment_money_chief_accountant';
        } else if ($request->status == BillPaymentRequest::STATUS_AWAITING_CREATE_BILL_PAYMENT) {
            $column = 'payment_money_chief_accountant';
        }

        if (in_array($request->type, [3,6])) {
            list($status, $mes) = $this->validateDetails($request->details, $column);
            if (!$status) {
                return $this->responseErrors($mes);
            }
        }

        $message = 'Cập nhật phiếu đề nghị thanh toán thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            /** @var BillPaymentRequest $bill_payment_request */
            $bill_payment_request = BillPaymentRequest::query()->where('id', $id)->first();

            $bill_payment_request->syncDetails($request->details);

            $status_before = $bill_payment_request->status;

            $bill_payment_request->update($data);

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'bill_payment_requests');
                $results[] = $bill_payment_request->attachments;
                $bill_payment_request->attachments = join(', ', $results);
            }

            if ($bill_payment_request->canSendNotify()) {
                // gui thong bao
                $createdBy = $bill_payment_request->employee_create;
                $content = "Bạn có một phiếu đề nghị thanh toán cần duyệt từ " . $createdBy->fullname;
                $url = route("bill_payment_request.show", $bill_payment_request->id, false);
                $message = "Phiếu đề nghị thanh toán tạo thành công";
                // lập phiếu và gửi duyệt
                if ($bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE) {
                    NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt đề nghị thanh toán', $url, $content, true);
                    $message = "Phiếu đề nghị thanh toán đã được gửi đến trưởng phòng!";
                }
                // trưởng phòng đã duyệt
                if ($bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE) {
                    $bill_payment_request->manage_approved_id = auth()->user()->id;
                    $bill_payment_request->manage_approved_time = Carbon::now()->format('Y-m-d H:i:s');
                    NotificationHelper::sendNotifyWithPermission('Kế toán công nợ duyệt đề nghị thanh toán', $url, $content, true);
                    $message = "Phiếu đề nghị thanh toán đã được gửi đến kế toán công nợ!";
                    // gửi thông báo đến người lập phiếu
                    NotificationHelper::sendNotify($createdBy, $url, 'Đề nghị thanh toán bạn gửi đã được trưởng phòng duyệt');
                }
                // kế toán công nợ duyệt
                if ($bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE) {
                    $bill_payment_request->accounting_approved_id = auth()->user()->id;
                    NotificationHelper::sendNotifyWithPermission('Kế toán trưởng duyệt đề nghi thanh toán', $url, $content, true);
                    $message = "Phiếu đề nghị thanh toán đã được gửi đến kế toán trưởng!";

                    // gửi thông báo đến người lập phiếu
                    NotificationHelper::sendNotify($createdBy, $url, 'Đề nghị thanh toán bạn gửi đã được kế toán công nợ duyệt');

                    // gửi thông báo đến trưởng phòng
                    $userTo = Employee::query()->find($bill_payment_request->manage_approved_id);
                    NotificationHelper::sendNotify($userTo, $url, 'Đề nghị thanh toán bạn gửi đã được kế toán công nợ duyêt');
                }
                // kế toán trưởng chuyển duyệt
                if ($bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE) {
                    $bill_payment_request->chief_accounting_approved_id = auth()->user()->id;
                    NotificationHelper::sendNotifyWithPermission('Ban giám đốc duyệt đề nghi thanh toán', $url, $content, true);
                    $message = "Phiếu đề nghị thanh toán đã được gửi đến ban giám đốc!";

                    // gửi thông báo đến người lập phiếu
                    NotificationHelper::sendNotify($createdBy, $url, 'Đề nghị thanh toán bạn gửi đã được KT trưởng chuyển BGĐ duyệt');

                    // gửi thông báo đến kế toán công nợ
                    $userTo = Employee::query()->find($bill_payment_request->accounting_approved_id);
                    NotificationHelper::sendNotify($userTo, $url, 'Đề nghị thanh toán bạn gửi đã được KT trưởng chuyển BGĐ duyệt');
                }
                // ban giam đôc duyệt || kế toán trưởng duyệt
                if ($bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_CREATE_BILL_PAYMENT) {
                    if ($status_before == BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE) { // ban giam đốc duyệt
                        $bill_payment_request->board_of_manager_approved_id = auth()->user()->id;
                        // gửi thông báo đến kế toán trưởng
                        $userTo = Employee::query()->find($bill_payment_request->chief_accounting_approved_id);
                        NotificationHelper::sendNotify($userTo, $url, 'Đề nghị thanh toán bạn gửi đã được BGĐ duyệt');
                        // gửi thông báo đến người lập phiếu
                        NotificationHelper::sendNotify($createdBy, $url, 'Đề nghị thanh toán bạn gửi đã được BGĐ duyệt');
                    } else { // kế toán trưởng duyệt
                        $bill_payment_request->chief_accounting_approved_id = auth()->user()->id;
                        // gửi thông báo đến kế toán công nợ
                        $userTo = Employee::query()->find($bill_payment_request->accounting_approved_id);
                        NotificationHelper::sendNotify($userTo, $url, 'Đề nghị thanh toán bạn gửi đã được kế toán trưởng duyệt');
                        // gửi thông báo đến người lập phiếu
                        NotificationHelper::sendNotify($createdBy, $url, 'Đề nghị thanh toán bạn gửi đã được kế toán trưởng duyệt');
                    }
                    NotificationHelper::sendNotifyWithPermission('Kế toán thanh toán', $url, $content, true);
                    $message = "Phiếu đề nghị thanh toán đã được gửi đến kế toán thanh toán!";


                }
            }

            $bill_payment_request->save();

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật phiếu đề nghị thanh toán thất bại!');
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function delete($id, Request $request)
    {
        BillPaymentRequest::query()->where('id', $id)->delete();

        if ($request->type == 'ajax') {
            return $this->responseSuccess();
        }

        return redirect()->back()->with([
            'message' => 'Xóa phiếu đề nghị thanh toán thành công!',
            "alert-type" => "success"
        ]);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = BillPaymentRequest::findOrFail($id);
        if (!$req->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $req->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->attachments = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;
        return Response::json($json);
    }

    /**
     * @return Application|Factory|View
     */
    public function forApproved()
    {
        $departments = Department::select(['id', 'name'])->get();

        return view($this->view . '.forApproved', compact('departments'));
    }

    /**
     * @return Application|Factory|View
     */
    public function approved()
    {
        return view($this->view . '.approved');
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getData($id)
    {
        $data = BillPaymentRequest::query()->where('status', BillPaymentRequest::STATUS_AWAITING_CREATE_BILL_PAYMENT)
            ->with([
                'details',
                'employee_create',
                'supplier',
                'details.customer',
                'details.contractable',
                'details.product_export_requests'
            ])->findOrFail($id);

        $data->banks = $data->supplier ? $data->supplier->supplier_banks->where('is_main', 1)->all() : [];
        $data->mid_banks = $data->supplier ? $data->supplier->supplier_banks->where('is_main', 0)->all() : [];
        $data->supplier_type = $data->supplier ? $data->supplier->type : '';
        $data->created_by_name = $data->employee_create->fullname;
        $data->department_name = $data->employee_create->info->department->name;
        foreach ($data->details as $detail) {
            $detail->has_invoice = $detail->contractable->has_invoice ?? 0;
            $detail->contract_type = $detail->contractable->type ?? null;
            $detail->is_payment_begin = (bool)$detail->is_payment_begin;
            $detail->bill_payment_request_detail_id = $detail->id;
            foreach ($detail->product_export_requests as $product_export_request) {
                $product_export_request->product_export_request_code = $product_export_request->product_export_request->code;
                $product_export_request->can_payment_money = $product_export_request->product_export_request->get_can_payment_money($data->type);
            }
        }
        return $this->responseSuccess($data);
    }

    /** in */
    public function print($id)
    {
        /** @var BillPaymentRequest $billPaymentRequest */
        $billPaymentRequest = BillPaymentRequest::query()->findOrFail($id);
        $data = BillPaymentRequest::getDataForEdit($id);
        if ($data['type_payment'] == 1 && $data["type"] == 1 && $data["has_contract"] == 1) {
            $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DE_NGHI_THANH_TOAN_CHI_TRA_NCC_TIEN_MAT)->firstOrFail();
        } else if ($data['type_payment'] == 2 && $data["type"] == 1 && $data["has_contract"] == 1) {
            $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DE_NGHI_THANH_TOAN_CHI_TRA_NCC_CHUYEN_KHOAN)->firstOrFail();
        } else {
            $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DE_NGHI_THANH_TOAN)->firstOrFail();
        }

        $template = fillReport($template->template, $billPaymentRequest->getPrintData($data));
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export($id, Request $request)
    {
        $billPaymentRequest = BillPaymentRequest::query()->findOrFail($id);
        $data = BillPaymentRequest::getDataForEdit($id);

        return (new BillPaymentRequestExcel())
            ->forData($billPaymentRequest->getPrintData($data), $billPaymentRequest)
            ->download('phieu_de_nghi_thanh_toan_' . $billPaymentRequest->code . '.xlsx');
    }

    public function changeStatus(BillPaymentRequestChangeStatusRequest $request, $id)
    {
        /** @var BillPaymentRequest $bill_payment_request */
        $bill_payment_request = BillPaymentRequest::query()->where('id', $id)->first();

        $permissions = $bill_payment_request->getPermissionWhenCancel();

        $status_before_save = $bill_payment_request->status;

        $bill_payment_request->status = $request->status;
        $bill_payment_request->note_accountant_dept = $request->note_accountant_dept;
        $bill_payment_request->note_chief_accountant = $request->note_chief_accountant;
        $bill_payment_request->note_board_of_manager = $request->note_board_of_manager;
        $bill_payment_request->note = $request->note;
        $bill_payment_request->reject_comment = $request->reject_comment;

        $message = 'Cập nhật phiếu thành công!';
        if ($bill_payment_request->status == BillPaymentRequest::STATUS_CANCEL) {
            $content = "Phiếu đề nghị thanh toán không được duyệt từ " . auth()->user()->fullname;
            $url = route("bill_payment_request.show", $bill_payment_request->id, false);
            $message = "Không phiếu đề nghị thanh toán thành công!";
            foreach ($permissions as $permission) {
                NotificationHelper::sendNotifyWithPermission($permission, $url, $content);
            }
            if ($status_before_save == BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE) {
                $bill_payment_request->status = BillPaymentRequest::STATUS_CREATING;
            }
        }
        $bill_payment_request->save();
        return $this->responseSuccess([], $message);
    }

    public function validateDetails ($details, $column = 'payment_money_request') {

        foreach ($details as $detail) {
            if ($detail['contractable_type'] == WrServiceContract::class) {
                $contract = WrServiceContract::query()->find($detail['contractable_id']);
                if ($contract->status == WrServiceContract::DA_QUYET_TOAN && $detail[$column] > $detail['payment_money_foreign']) {
                    return [false, 'Hợp đồng '.$detail['contract_code']. ' đã quyết toán không thể chi vượt số lượng còn lại!'];
                }
            } else if ($detail['contractable_type'] == FirmContract::class) {
                $contract = FirmContract::query()->find($detail['contractable_id']);
                if ($contract->status == FirmContract::DA_QUYET_TOAN && $detail[$column] > $detail['payment_money_foreign']) {
                    return [false, 'Hợp đồng '.$detail['contract_code']. ' đã quyết toán không thể chi vượt số lượng còn lại!'];
                }
            }
        }
        return [true, ''];
    }


    public function getDeliveryTripAccountingDetails(Request $request) {
        $to_date = Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');

        // lấy phiếu hạch toán chuyến xe chuyến xe khác từ accountdetail
        $query = AccountDetail::query()->from('account_details as ad')
            ->leftJoin('delivery_trip_accounting as delic', function ($join) {
                $join->on('delic.id', '=', 'ad.invoiceable_id')
                    ->where('invoiceable_type', DeliveryTripAccounting::class);
            })
            ->leftJoin('other_delivery_trip_accounting as odelic', function ($join) {
                $join->on('odelic.id', '=', 'ad.invoiceable_id')
                    ->where('invoiceable_type', OtherDeliveryTripAccounting::class);
            })
            ->leftJoin('delivery_trips as de', function ($join) {
                $join->on('delic.delivery_trip_id', '=', 'de.id');
            })
            ->leftJoin('other_delivery_trips as ode', function ($join) {
                $join->on('odelic.other_delivery_trip_id', '=', 'ode.id');
            })
            ->whereIn('ad.invoiceable_type', [DeliveryTripAccounting::class, OtherDeliveryTripAccounting::class])
            ->where('account_id', 99)
            ->whereIn('ad.type', [1,2])
            ->where('money_value_exchange', '>', 0)
            ->whereDate('ad.created_at', '<=', $to_date)
            ->where(function ($q) use ($request){
                $q->where('de.vehicle_owner_id', $request->supplier_id);
                    $q->orWhere('ode.vehicle_owner_id', $request->supplier_id);
            })
            ->where(function ($q) use ($request) {
                $q->where('de.company_id', auth()->user()->info->company_id);
                    $q->orWhere('ode.company_id', auth()->user()->info->company_id);
            })
            ->select(['ad.id as account_detail_id', 'ad.invoiceable_code', 'ad.invoiceable_id', 'ad.invoiceable_type',
                'de.id as delivery_trip_id',
                'ode.id as other_delivery_trip_id',
                'de.code as delivery_trip_code', 'ode.code as other_delivery_trip_code',
                DB::raw('(de.total_cost_transition + de.delivery_tax) as total_cost_transition_delivery_trip'),
                DB::raw('(ode.total_cost_transition + ode.delivery_tax) as total_cost_transition_other_delivery_trip'),
            ])
            ->get();

        $query_ = AccountDetail::query()
            ->select('billable_id', 'billable_type', DB::raw('SUM(money_value_exchange) as money_value_exchange'))
            ->whereIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, BillAdjustDept::class])
            ->whereIn('billable_type', [DeliveryTripAccounting::class, OtherDeliveryTripAccounting::class])
            ->where(['account_id' => 99])
            ->whereIn('type', [1,2])
            ->groupBy('billable_id', 'billable_type')
            ->get();

        foreach ($query as $key => $q1) {
            $q1->money_payed = 0;
            if($q1->total_cost_transition_delivery_trip) {
                $q1->total_cost_transition = $q1->total_cost_transition_delivery_trip;
            } else {
                $q1->total_cost_transition = $q1->total_cost_transition_other_delivery_trip;
            }

            if($q1->invoiceable_type == OtherDeliveryTripAccounting::class) {
                $q1->other_delivery_trip_accounting_id = $q1->invoiceable_id;
                $q1->other_delivery_trip_accounting_code = $q1->invoiceable_code;

            } else {
                $q1->delivery_trip_accounting_id = $q1->invoiceable_id;
                $q1->delivery_trip_accounting_code = $q1->invoiceable_code;
            }

            foreach ($query_ as $q_) {
                if($q1->invoiceable_type == $q_->billable_type && $q1->invoiceable_id == $q_->billable_id) {
                    $q1->money_payed = $q_->money_value_exchange;
                }
            }

            // payment_money - số tiền còn phải thanh toán (tổng cước - tiền đã trả)
            $q1->payment_money = $q1->total_cost_transition - $q1->money_payed;

            $q1->payment_money_request = $q1->payment_money;
            if($q1->delivery_trip_id) {
                $q1->link_delivery_trip = '<a href="'.route('deliveryTrip.show', $q1->delivery_trip_id).'" target="_blank">'.$q1->delivery_trip_code.'</a>';
            } elseif ($q1->other_delivery_trip_id) {
                $q1->link_delivery_trip = '<a href="'.route('otherDeliveryTrip.show', $q1->other_delivery_trip_id).'" target="_blank">'.$q1->other_delivery_trip_code.'</a>';
            }
        }
        $collect = collect($query->toArray())->where('payment_money', '>', 0)->values()->all();

        return $this->responseSuccess($collect);
    }

    public function getDeliveryTripDetail(Request $request) {
        if($request->delivery_trip_id) {
            $data = DeliveryTrip::getDataForApprove($request->delivery_trip_id);
            $employee_create = [];
            foreach ($data['warehouse_exports'] as $warehouse_export) {
                $emp = $warehouse_export['warehouse_export_request']['product_export_request']['employee_create'];
                $customer_ = $warehouse_export['warehouse_export_request']['customer'] ?? '';
                $customer = '';
                if($customer_) {
                    $customer = $warehouse_export['warehouse_export_request']['customer']['code'] . ' - '. $warehouse_export['warehouse_export_request']['customer']['fullname'];
                }

                $employee_create[] = $emp['info']['code'] .' - '. $emp['info']['fullname'] . ' - ' . $warehouse_export['code'] . ' - '. $customer;
            }

            foreach ($data['warehouse_imports'] as $warehouse_import) {
                $emp = $warehouse_import['warehouse_import_request']['product_import_request']['employee_create'];
                $customer_ = $warehouse_import['warehouse_import_request']['customer'] ?? '';
                $customer = '';
                if($customer_) {
                    $customer =  $warehouse_import['warehouse_import_request']['customer']['code'] . ' - '. $warehouse_import['warehouse_import_request']['customer']['fullname'];
                }

                $employee_create[] = $emp['info']['code'] .' - '. $emp['info']['fullname'] . ' - ' .$warehouse_import['code']. ' - '.$customer ;
            }

            $data['employees'] = implode(', ', $employee_create);

        } elseif ($request->other_delivery_trip_id) {
            $data = OtherDeliveryTrip::getDataForShow($request->other_delivery_trip_id);
            $employee_create = [];
            foreach ($data['activities'] as $activity) {
                $emp = $activity['employee'];
                $code = '';
                $customer = '';
                if($activity['warehouse_export']) {
                    $code = $activity['warehouse_export']['code'];
                    $customer_ = $activity['warehouse_export']['warehouse_export_request']['customer'] ?? '';
                    $customer = '';
                    if($customer_) {
                        $customer = $activity['warehouse_export']['warehouse_export_request']['customer']['code'] . ' - '.  $activity['warehouse_export']['warehouse_export_request']['customer']['fullname'];
                    }
                }
                if($activity['warehouse_import']) {
                    $code = $activity['warehouse_import']['code'];
                    $customer_ = $activity['warehouse_import']['warehouse_import_request']['customer'] ?? '';
                    $customer = '';
                    if($customer_) {
                        $customer =  $activity['warehouse_import']['warehouse_import_request']['customer']['code'] . ' - '.  $activity['warehouse_import']['warehouse_import_request']['customer']['fullname'];
                    }
                }

                $employee_create[] = $emp['info']['code'] .' - '. $emp['info']['fullname'] . ' - '. $code . ' - ' .$customer;
            }

            $data['employees'] = implode(', ', $employee_create);
        }

        $now = Carbon::now()->format('Y-m-d');
        $priceList = PriceListValidDelivery::query()
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        if(! $priceList) {
            $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
        }

        $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $data['vehicle_category_id'])->first();
        $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $data['vehicle_payload_id'])->first();
        $priceListDeliveryVehiclePayloadRoad = $priceListDeliveryVehiclePayload->roads()->where('road_id', $data['road_id'])->first();

        $data['road']['cost'] = $priceListDeliveryVehiclePayloadRoad->cost;
        $data['road']['name'] = Road::query()->find($data['road_id'])->name;

        $data['license_plate'] = LicensePlate::query()->find($data['license_plate_id'])->name;
        if ($data['is_two_way']) {
            $data['delivery_recipe'] = $data['road']['cost'] ? $data['road']['cost'] * 2 : 0;
        } else {
            $data['delivery_recipe'] = $data['road']['cost'];
        }

        $data['total_cost_transition_after_vat'] = $data['total_cost_transition'] + $data['delivery_tax'];

        return $this->responseSuccess($data);
    }

}
