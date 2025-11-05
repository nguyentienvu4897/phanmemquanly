<?php

namespace App\Http\Controllers\IncomeExpenditure;

use App\Contract;
use App\CustomClasses\Report;
use App\Http\Controllers\Controller;
use App\Http\Requests\IncomeExpenditure\BillPaymentAuthorizations\BillPaymentAuthorizationStoreRequest;
use App\Http\Requests\IncomeExpenditure\BillPaymentAuthorizations\BillPaymentAuthorizationUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\IncomeExpenditure\BillPaymentRequest;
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

class BillPaymentAuthorizationController extends Controller
{
    use ResponseTrait;

    protected $view = 'income_expenditure.bill_payment_authorizations';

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
        $bill_payment_authorization = BillPaymentAuthorization::searchByFilter($request);

        return Datatables::of($bill_payment_authorization)
            ->editColumn('type', function ($object) {
                if ($object->bill_payment_request) {
                    return BillPaymentRequest::TYPE[$object->bill_payment_request->type];
                }
                return BillPaymentRequest::TYPE[$object->type];
            })
            ->editColumn('code_bill_payment_request', function ($object) {
                if ($object->bill_payment_request_id) {
                    return '<a href="'.route('bill_payment_request.show', $object->bill_payment_request_id).'">'.$object->bill_payment_request->code.'</a>';
                }
                return '';
            })
            ->editColumn('created_by_request', function ($object) {
                if ($object->bill_payment_request_id) {
                    return $object->bill_payment_request->employee_create->fullname;
                }
                return '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_payment_authorization.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillPaymentAuthorization::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $html.= ' <a href="' . route('bill_payment_authorization.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa </a>';
                }
                if ($object->canDelete()) {
                    $html.= ' <a href="' . route('bill_payment_authorization.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }

                return $html;
            })
            ->rawColumns(['action', 'code', 'status', 'code_bill_payment_request'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $data = BillPaymentAuthorization::getDataForEdit($id);
        return view($this->view.'.show', compact('data'));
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
    public function store(BillPaymentAuthorizationStoreRequest $request)
    {
        $message = 'Thêm phiếu ủy nhiệm chi tiền thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            /** @var BillPaymentAuthorization $bill_payment_authorization */
            $bill_payment_authorization = BillPaymentAuthorization::create(array_merge([
                'code' => BillPaymentAuthorization::generateCode()
            ], $data));

            $bill_payment_authorization->syncDetails($request->details);


            if ($bill_payment_authorization->status == BillPaymentAuthorization::STATUS_APPROVED) {
                $bill_payment_authorization->updateStatus($request);
                if (in_array($bill_payment_authorization->type, [1,2,3,6,12])) {
                    $bill_payment_authorization->syncPaymentMoneyApprove($request->details);
                    $bill_payment_authorization->saveAccountsDetail();
                } else if ($bill_payment_authorization->type == 4){
                    $bill_payment_authorization->saveAccountsDetailEmployee();
                }

                $message = "Duyệt phiếu ủy nhiệm chi thành công!";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return $this->responseErrors('Thêm phiếu ủy nhiệm chi thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $data = BillPaymentAuthorization::getDataForEdit($id);
        return view($this->view. '.edit', compact('data'));
    }

    /**
     * @param BillPaymentAuthorizationStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillPaymentAuthorizationStoreRequest $request, $id)
    {
        $message = 'Cập nhật phiếu ủy nhiệm chi tiền thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();

            /** @var BillPaymentAuthorization $bill_payment_authorization */
            $bill_payment_authorization = BillPaymentAuthorization::query()->where('id', $id)->first();

            $bill_payment_authorization->syncDetails($request->details);

            $bill_payment_authorization->update($data);

//            if ($bill_payment_authorization->status == BillPaymentAuthorization::STATUS_AWAITING_APPROVE) {
//                $bill_payment_authorization->updateStatusAndSendNotifyBillPaymentRequest($request->bill_payment_request_id);
//                $message = "Phiếu ủy nhiệm chi tiền tạo thành công!";
//            }

            if ($bill_payment_authorization->status == BillPaymentAuthorization::STATUS_APPROVED) {

                $bill_payment_authorization->updateStatus($request);

                if (in_array($bill_payment_authorization->type, [1,2,3,6])) {
                    $bill_payment_authorization->syncPaymentMoneyApprove($request->details);
                    $bill_payment_authorization->saveAccountsDetail();
                } else {
                    if ($bill_payment_authorization->type == 4) {
                        $bill_payment_authorization->saveAccountsDetailEmployee();
                    }
                }

                $message = "Duyệt phiếu ủy nhiệm chi thành công!";
            }

//            if ($bill_payment_authorization->status == BillPaymentAuthorization::STATUS_CANCEL) {
//                BillPaymentRequest::query()->where('id', $request->bill_payment_request_id)->update(['status' => BillPaymentRequest::STATUS_CANCEL]);
//                $message = "Hủy phiếu ủy nhiệm chi thành công!";
//            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return $this->responseErrors('Cập nhật phiếu ủy nhiệm chi thất bại!');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        BillPaymentAuthorization::query()->where('id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Xóa phiếu ủy nhiệm chi thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @return Application|Factory|View
     */
    public function forApproved()
    {
        return view($this->view.'.forApproved');
    }

    /**
     * @return Application|Factory|View
     */
    public function approved()
    {
        return view($this->view.'.approved');
    }

}
