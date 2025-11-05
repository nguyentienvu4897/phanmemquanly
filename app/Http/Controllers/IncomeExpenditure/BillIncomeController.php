<?php

namespace App\Http\Controllers\IncomeExpenditure;

use App\Contract;
use App\CustomClasses\Report;
use App\ExcelExports\BillIncomeExcel;
use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeExpenditure\BillIncomes\BillIncomeStoreRequest;
use App\Http\Requests\IncomeExpenditure\BillIncomes\BillIncomeUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\CustomerDept;
use App\Model\Common\ReportTemplate;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeRequest;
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
use App\Model\IncomeExpenditure\BillIncomeDetail;

class BillIncomeController extends Controller
{
    use ResponseTrait;

    protected $view = 'income_expenditure.bill_incomes';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $_type = $request->get('_type', 'index');
        return view($this->view.'.index', compact(['_type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws Exception
     */
    public function searchData(Request $request)
    {
        $bill_income_request = BillIncome::searchByFilter($request);

        return Datatables::of($bill_income_request)
            ->editColumn('type', function ($object) {
                return BillIncomeRequest::TYPE[$object->bill_income_request->type];
            })
            ->editColumn('code_bill_income_request', function ($object) {
                return '<a href="'.route('bill_income_request.show', $object->bill_income_request_id).'" target="_blank">'.$object->bill_income_request->code.'</a>';
            })
            ->editColumn('created_by_request', function ($object) {
                return $object->bill_income_request->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_income.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillIncome::STATUSES);
            })
            ->editColumn('customer', function ($object) {
                $customer = $object->details[0]->customer ?? null;
                return $customer ? $customer->code .' - '.$customer->fullname : null;
            })
            ->editColumn('sum_money', function ($object) {
               return number_format($object->sum_money);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $html.= ' <a href="' . route('bill_income.print',
                        $object->id) . '" class="dropdown-item" title="In">  In</a>';
                $html .= '<a href="'.route('bill_income.export', $object->id).'" title="Xuất Excel" class="dropdown-item export-billcome"
                data-id="' . $object->id . '"> Xuất Excel</a> ';
                if ($object->canEdit()) {
                    $html.= ' <a href="' . route('bill_income.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa phiếu thu</a>';
                }
                if ($object->canDelete()) {
                    $html.= ' <a href="' . route('bill_income.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }

                return $html;
            })
            ->rawColumns(['action', 'code', 'status', 'code_bill_income_request'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show(Request $request, $id)
    {
        $data = BillIncome::getDataForEdit($id);
        return view($this->view.'.show', compact(['data']));
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        return view($this->view.'.create');
    }

    /**
     * @return JsonResponse
     */
    public function store(BillIncomeStoreRequest $request)
    {
        if ($request->bill_income_request_id) {
            $bill_request = BillIncome::where('bill_income_request_id', $request->bill_income_request_id)->exists();
            if ($bill_request) {
                return $this->responseErrors('Đề nghị thu tiền đã lập phiếu thu tiền');
            }
        }
        $message = 'Thêm phiếu thu tiền thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();

            /** @var BillIncome $bill_income */
            $bill_income = BillIncome::create(array_merge([
                'code' => BillIncome::generateCode()
            ], $data));

            $bill_income->syncDetails($request->details);

            if ($bill_income->status == BillIncome::STATUS_AWAITING_APPROVE) {
                $bill_income->updateStatusAndSendNotifyBillIncomeRequest($request->bill_income_request_id);
                $message = "Phiếu thu tiền tạo thành công! Phiếu thu tiền cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Thêm phiếu thu thất bại!');
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(Request $request, $id)
    {
        $data = BillIncome::getDataForEdit($id);

        return view($this->view. '.edit', compact('data'));
    }

    /**
     * @param BillIncomeStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillIncomeStoreRequest $request, $id)
    {
        if ($request->bill_income_request_id) {
            $bill_request = BillIncome::where('bill_income_request_id', $request->bill_income_request_id)->where('id', '!=', $id)->exists();
            if ($bill_request) {
                return $this->responseErrors('Đề nghị thu tiền đã lập phiếu thu tiền');
            }
        }
        $message = 'Cập nhật phiếu thu tiền thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();

            /** @var BillIncome $bill_income */
            $bill_income = BillIncome::query()->where('id', $id)->first();
            if ($bill_income->status == 3 && $request->status == 3) {
                return $this->responseErrors('Phiếu thu tiền đã được duyệt!');
            }

            $bill_income->syncDetails($request->details);

            $bill_income->update($data);


            if ($bill_income->status == BillIncome::STATUS_AWAITING_APPROVE) {
                $bill_income->updateStatusAndSendNotifyBillIncomeRequest($request->bill_income_request_id);
                $message = "Phiếu thu tiền tạo thành công!";
            }

            if ($bill_income->status == BillIncome::STATUS_APPROVED) {
                $bill_income->date_accounting = Carbon::now()->format('Y-m-d');
                $bill_income->approved_id = auth()->user()->id;
                $bill_income->save();
                BillIncomeRequest::query()->where('id', $request->bill_income_request_id)->update(['status' => BillIncomeRequest::STATUS_APPROVED]);

                $bill_income->saveAccountsDetail();

                $bill_income->syncIncomeMoneyReal($request->details);

                $message = "Duyệt phiếu thu thành công!";
            }

            if ($bill_income->status == BillIncome::STATUS_CANCEL) {
                BillIncomeRequest::query()->where('id', $request->bill_income_request_id)->update(['status' => BillIncomeRequest::STATUS_CANCEL]);
                $message = "Hủy phiếu thu thành công!";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return $this->responseErrors('Cập nhật phiếu đề nghị thu thất bại!');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        BillIncome::query()->where('id', $id)->delete();
        BillIncomeDetail::query()->where('parent_id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Xóa phiếu thu thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function forApproved(Request $request)
    {
        return view($this->view.'.forApproved');
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function approved(Request $request)
    {
        return view($this->view.'.approved');
    }

    public function print($id)
    {
        /** @var BillIncome $billIncome */
        $billIncome = BillIncome::findOrFail($id);

        // nếu phiếu thu là loại bán hàng
        if($billIncome->isTypeCustomer()) {
            if($billIncome->details()->count() > 1) {
                $templatePrint = ReportTemplate::where('id', ReportTemplate::PHIEU_THU_TIEN_BAN_HANG_NHIEU_KHACH_HANG)->firstOrFail();
            } else {
                $templatePrint = ReportTemplate::where('id', ReportTemplate::PHIEU_THU_TIEN_BAN_HANG_1_KHACH_HANG)->firstOrFail();
            }
        } elseif ($billIncome->isTypeSupplier()) {
            if($billIncome->details()->count() > 1) {
                $templatePrint = ReportTemplate::where('id', ReportTemplate::PHIEU_THU_TIEN_NHA_CUNG_CAP_NHIEU_NHA_CUNG_CAP)->firstOrFail();
            } else {
                $templatePrint = ReportTemplate::where('id', ReportTemplate::PHIEU_THU_TIEN_NHA_CUNG_CAP_1_NHA_CUNG_CAP)->firstOrFail();
            }
        }

        $template = fillReport($templatePrint->template, $billIncome->getPrintData(1));
        $template = clearNull($template);

        $template_ = fillReport($templatePrint->template, $billIncome->getPrintData(2));
        $template_ = clearNull($template_);

        // nếu phiếu có 1 khách in liên trên cùng 1 trang a4
        if($billIncome->details()->count() == 1) {
            $template .= '<br><br><br><br><br><br><br><br><br>'.$template_;
        } else {
            $template .= '<br><div class="page-break active"></div>'. $template_;
        }

        return view('print', compact('template'));
    }

    public function export($id, Request $request)
    {
        $billIncome = BillIncome::findOrFail($id);

        return (new BillIncomeExcel())
            ->forData($billIncome->excel_data, $billIncome)
            ->download('phieu_thu.xlsx');
    }
}
