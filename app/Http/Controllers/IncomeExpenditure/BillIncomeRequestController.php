<?php

namespace App\Http\Controllers\IncomeExpenditure;

use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeExpenditure\BillIncomeRequest\BillIncomeRequestChangeStatusRequest;
use App\Http\Requests\IncomeExpenditure\BillIncomeRequest\BillIncomeRequestStoreRequest;
use App\Http\Requests\IncomeExpenditure\BillIncomeRequest\BillProfitStoreRequest;
use App\Http\Requests\IncomeExpenditure\BillIncomeRequest\BillIncomeRequestUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\IncomeExpenditure\BillIncomeRequest;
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
use App\Model\IncomeExpenditure\BillIncomeRequestDetail;

class BillIncomeRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'income_expenditure.bill_income_requests';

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
        $bill_income_request = BillIncomeRequest::searchByFilter($request);

        return Datatables::of($bill_income_request)
            ->editColumn('type', function ($object) {
                return $object->type ? BillIncomeRequest::TYPE[$object->type] : null;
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
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_income_request.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillIncomeRequest::STATUSES);
            })
            ->addColumn('customer', function ($object) {
                if ($object->type == 1) {
                    $customer = $object->details[0]->customer ?? null;
                    return $customer ? $customer->code.'-'.$customer->fullname : '';
                } elseif ($object->type == 2) {
                    $supplier = $object->details[0]->supplier ?? null;
                    return $supplier ? $supplier->code.'-'.$supplier->fullname : '';
                } else {
                    return '';
                }
            })
            ->addColumn('total_income_money_request', function ($object) {
                return number_format($object->details->sum('income_money_request_exchange'), 2);
                // return 0;
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                $html .= ' <a href="' . route('bill_income_request.print',
                        $object->id) . '" class="dropdown-item" title="In">  In</a>';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('bill_income_request.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa</a>';
                }

                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('bill_income_request.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }
                if ($object->canCreateBillIncome()) {
                    $html .= ' <a href="' . route('bill_income.create') . '?bill_income_request_id=' . $object->id . '" class="dropdown-item" title="Tạo phiếu thu">  Tạo phiếu thu</a>';
                }
                return $html;
            })
            ->rawColumns(['action', 'code', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $data = BillIncomeRequest::getDataForEdit($id);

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
     * @param BillIncomeRequestStoreRequest $request
     * @return JsonResponse
     */
    public function store(BillIncomeRequestStoreRequest $request)
    {
        $message = 'Thêm phiếu đề nghị thu tiền thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            /** @var BillIncomeRequest $bill_income_request */

            $bill_income_request = BillIncomeRequest::create(array_merge([
                'code' => BillIncomeRequest::generateCode()
            ], $data));
            $bill_income_request->syncDetails($request->details);

            if ($bill_income_request->status == BillIncomeRequest::STATUS_AWAITING_APPROVE) {
                // gui thong bao
                $content = "Bạn có một phiếu đề nghị thu tiền cần duyệt từ " . auth()->user()->fullname;
                $url = route("bill_income_request.show", $bill_income_request->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán thanh toán', $url, $content);
                $message = "Phiếu đề nghị thu tiền tạo thành công! Phiếu đề nghị cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm phiếu đề nghị thu thất bại!');
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(Request $request, $id)
    {
        $data = BillIncomeRequest::getDataForEdit($id);

        return view($this->view . '.edit', compact('data'));
    }

    /**
     * @param BillIncomeRequestStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillIncomeRequestStoreRequest $request, $id)
    {
        $message = 'Cập nhật phiếu đề nghị thu tiền thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            /** @var BillIncomeRequest $bill_income_request */
            $bill_income_request = BillIncomeRequest::query()->where('id', $id)->first();
            $bill_income_request->syncDetails($request->details);
            $bill_income_request->update($data);
            if ($bill_income_request->status == BillIncomeRequest::STATUS_AWAITING_APPROVE) {
                // gui thong bao
                $content = "Bạn có một phiếu đề nghị thu tiền cần duyệt từ " . auth()->user()->fullname;
                $url = route("bill_income_request.show", $bill_income_request->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán thanh toán', $url, $content);
                $message = "Phiếu đề nghị thu tiền tạo thành công! Phiếu đề nghị cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật phiếu đề nghị thu thất bại!');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        BillIncomeRequest::query()->where('id', $id)->delete();
        BillIncomeRequestDetail::query()->where('parent_id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Xóa phiếu đề nghị thu thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function forAccounting(Request $request)
    {
        return view($this->view . '.forAccounting');
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function approved(Request $request)
    {
        return view($this->view . '.approved');
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getData(Request $request, $id)
    {
        $data = BillIncomeRequest::query()->where('status', BillIncomeRequest::STATUS_AWAITING_APPROVE)
            ->with([
                'details',
                'employee_create',
                'details.customer',
                'details.supplier',
                'details.employee.info',
                'details.objectable',
                'details.product_export_requests'
            ])->findOrFail($id);

        foreach ($data->details as $detail) {
            $detail->contract_type = $detail->objectable->type ?? null;
            $detail->is_income_begin = (bool)$detail->is_income_begin;
            foreach($detail->product_export_requests as $product_export_request) {
                $product_export_request->total_income_money = $product_export_request->objectable->get_total_income_money();
                $product_export_request->product_export_request_code = $product_export_request->objectable->code;
                $product_export_request->objectable_code = $product_export_request->objectable->code;
            }
        }

        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function print($id)
    {
        $object = BillIncomeRequest::findOrFail($id);

        // nếu phiếu đề nghị thu type = 1 (thu tiền bán hàng)
        if ($object->type == 1) {
            // nếu type_money_id == 1 (VND)
            if ($object->type_money_id == 1) {
                $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DE_NGHI_THU_TIEN_BAN_HANG)->firstOrFail();
            } else {
                $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DE_NGHI_THU_TIEN_BAN_HANG_NGOAI_TE)->firstOrFail();
            }
        } else {
            if ($object->type_money_id == 1) {
                $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DE_NGHI_THU_TIEN_NHA_CUNG_CAP)->firstOrFail();
            } else {
                $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DE_NGHI_THU_TIEN_NHA_CUNG_CAP_NGOAI_TE)->firstOrFail();
            }
        }

        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function changeStatus($id, BillIncomeRequestChangeStatusRequest $request)
    {
        $bill = BillIncomeRequest::query()->where('id', $id)->first();
        $bill->status = $request->status;
        $bill->note = $request->note;
        $bill->save();
        return $this->responseSuccess();
    }

}
