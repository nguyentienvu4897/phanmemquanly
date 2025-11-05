<?php

namespace App\Http\Controllers\Order;


use App\Contract;

use App\CustomClasses\Report;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Model\Accounting\AccountDetail;
use App\Model\Order\BuyContract2;
use App\Model\Order\ImportRecord;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;

use Illuminate\Support\Facades\View;
use PhpOffice\PhpWord\Reader\Word2007\Document;

use PhpOffice\PhpWord\TemplateProcessor;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\OrderSummaryProductCustomerDetail2;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use App\Model\Common\ReportTemplate;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\CompanyAccount;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\OrderRequestDetailHistory;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\PurchaseInvoiceProductDeliveryCustomer;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Sale\BuyServiceContract as ThisModel;
use App\Model\Sale\BuyServiceContract;
use App\Model\Sale\BuyServiceRequest;
use App\Model\Sale\BuyServiceRequestDetail;
use Exception;
use Illuminate\Support\Facades\Log;

class BuyServiceContractController extends Controller
{
    use ResponseTrait;
    protected $view = 'orders.buy_service_contracts';

	public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a href="'.route('buyServiceContract.show', $object->id).'">'.$object->code.'</a>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('payed_cost', function ($object) {
                return formatCurrency($object->payed_cost, 2)." ".$object->currency;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y') : '';
            })
            ->editColumn('supplier', function ($object) {
                if ($object->supplier_id) {
                    $supplier = Supplier::findOrFail($object->supplier_id);
                    return $supplier->code .' - '.$supplier->fullname;
                }
                return '';
            })

            ->editColumn('status', function ($object) {
               return getStatus($object->status, ThisModel::STATUSES);
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('buyServiceContract.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result. ' <a href="' . route('buyServiceContract.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('buyServiceContract.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt </a>';
                }
                if ($object->canAccountingRequest()) {
                    $result = $result. ' <a href="'.route('buyServiceAccountingRequest.create').'?buy_service_contract_id='.$object->id.'" class="dropdown-item" title="Yêu cầu hạch toán dịch vụ"><i class="fa fa-angle-right"></i> Yêu cầu hạch toán dịch vụ </a>';
                }
                $result = $result. ' <a href="" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create() {
        return view($this->view.'.create');
    }

    public function store(Request $request) {
        $rule = [
            'code' => 'required|unique:buy_service_contracts,code',
            'date' => 'required|date_format:Y-m-d',
            'lang' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'status' => 'required|in:1,2',
            'buy_service_request_ids' => 'required|array',
            'buy_service_request_ids.*' => 'required|exists:buy_service_requests,id',
			'payments' => 'required|array',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.note' => 'nullable|max:255',
            'details' => 'required_if:only_promotion,0|array',
            'details.*.cost_id' => 'required|exists:costs,id',
            'details.*.qty' => 'required',
            'details.*.requests' => 'required|array',
            'details.*.requests.*.qty' => 'required|min:0|not_in:0',
            'details.*.requests.*.buy_service_request_id' => 'required',
            'details.*.requests.*.buy_service_request_detail_id' => 'required',
            'details.*.requests' => 'required|array',
            'details.*.requests.*.qty' => 'required|min:0|not_in:0',
            'details.*.requests.*.buy_service_request_id' => 'required',
            'details.*.requests.*.buy_service_request_detail_id' => 'required',

            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:20000',

            'deputy_id' => 'required_if:supplier_type,2',
            'deputy_name' => 'required_if:supplier_type,2',
            'deputy_role' => 'required_if:supplier_type,2',
            'company_account_id' => 'required',
            // 'approver_id' => 'required',
            'signer_id' => 'required|exists:employees,id',
            'signer_role_id' => 'required|exists:roles,id',
        ];

        if ($request->payments) {
            foreach ($request->payments as $key => $payment) {
                if ($payment['amount'] > 0) {
                    $rule['payments.'.$key.'.payment_method'] = 'required';
                    $rule['payments.'.$key.'.payment_time'] = 'required';
                }
            }
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo hợp đồng thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $dataInsert = $request->except('attachments');
            $object = new BuyServiceContract();
            $object->fill($dataInsert);
            $company_account = CompanyAccount::query()->find($request->company_account_id);
            $object->company_account_number = $company_account->account_number;
            $object->company_bank_name = $company_account->bank_name;
            $object->company_bank_branch = $company_account->bank_branch;
            $object->company_account_name = $company_account->account_name;
            $object->save();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_service_contract');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();
            $object->generateCode();

            $object->syncDetails($request->details);
            $object->syncPayments($request->payments);
            $object->syncBuyServiceRequests($request->buy_service_request_ids);

            $message = 'Thao tác thành công!';
            if ($object->status == 1) {
                $message = "Hợp đồng của bạn đã được lưu";
            } else if ($object->status == 2) {
                NotificationHelper::sendNotifyWithPermission('Duyệt hợp đồng mua dịch vụ',route("buyServiceContract.show", $object->id, false),
                    $object->employee_create->fullname." đã gửi hợp đồng mua dịch vụ <b>".$object->code."</b>"
                );
                $message = "Hợp đồng của bạn đã được gửi duyệt";
            }
            // cập nhật trạng thái về yêu cầu
            $object->updateBuyServiceRequests();
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object', 'data']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.edit', compact(['object', 'data']));
    }

    public function update(Request $request, $id) {
        $rule = [
            'code' => 'required|unique:buy_service_contracts,code,'.$id,
            'date' => 'required|date_format:Y-m-d',
            'lang' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'status' => 'required|in:1,2',
            'buy_service_request_ids' => 'required|array',
            'buy_service_request_ids.*' => 'required|exists:buy_service_requests,id',
			'payments' => 'required|array',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.note' => 'nullable|max:255',
            'details' => 'required_if:only_promotion,0|array',
            'details.*.cost_id' => 'required|exists:costs,id',
            'details.*.qty' => 'required',

            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:20000',

            'deputy_id' => 'required_if:supplier_type,2',
            'deputy_name' => 'required_if:supplier_type,2',
            'deputy_role' => 'required_if:supplier_type,2',
            'company_account_id' => 'required',
            // 'approver_id' => 'required',
            'signer_id' => 'required|exists:employees,id',
            'signer_role_id' => 'required|exists:roles,id',
        ];
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không đủ quyền!');
        }

        if ($request->payments) {
            foreach ($request->payments as $key => $payment) {
                if ($payment['amount'] > 0) {
                    $rule['payments.'.$key.'.payment_method'] = 'required';
                    $rule['payments.'.$key.'.payment_time'] = 'required';
                }
            }
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Sửa hợp đồng thất bại!', $validate->errors());
        }



        DB::beginTransaction();
        try {
            $dataUpdate = $request->except('attachments');
            $object->fill($dataUpdate);
            $company_account = CompanyAccount::query()->find($request->company_account_id);
            $object->company_account_number = $company_account->account_number;
            $object->company_bank_name = $company_account->bank_name;
            $object->company_bank_branch = $company_account->bank_branch;
            $object->company_account_name = $company_account->account_name;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_contract2s');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();
            $object->generateCode();

            $object->syncDetails($request->details);
            $object->syncPayments($request->payments);
            $object->syncBuyServiceRequests($request->buy_service_request_ids);


            $message = 'Thao tác thành công!';
            if ($object->status == 1) {
                $message = "Hợp đồng của bạn đã được lưu";
            } else if ($object->status == 2) {
                NotificationHelper::sendNotifyWithPermission('Duyệt hợp đồng mua dịch vụ', route("buyServiceContract.show", $object->id, false),
                    $object->employee_create->fullname." đã gửi hợp đồng mua dịch vụ <b>".$object->code."</b>",
                );
                $object->save();
                $message = "Hợp đồng của bạn đã được gửi duyệt";
            }
            $object->updateBuyServiceRequests();
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            throw new Exception($e->getMessage());
        }
    }

    public function updateFile(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        DB::beginTransaction();
        try {
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_contract2s');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không đủ quyền!');
        }
        $rule = [
            'comment' => [
                Rule::requiredIf($request->status == 4),
                'max:255'
            ],
            'status' => 'required|in:4,3'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {

            $object->comment = $request->comment;
            $object->status = $request->status;
            $object->approver_id = Auth::user()->id;
            $object->approver_role_id = Auth::user()->roles[0]->id;
            $object->approver_role = Auth::user()->roles[0]->display_name;
            if ($object->status == 3) $object->approved_time = Carbon::now();
            $object->save();


            $url = route("buyServiceContract.show", $object->id, false);
            if ($object->status == 3) {
                $content = Auth::user()->fullname." đã duyệt hợp đồng mua dịch vụ <b>".$object->code."</b>";
            } else {
                $content = Auth::user()->fullname." không duyệt hợp đồng mua dịch vụ <b>".$object->code."</b>";
                // update số lượng chưa lập hợp đồng về yêu cầu
                foreach ($object->requests as $request) {
                    $buy_service_request_detail = BuyServiceRequestDetail::query()->find($request->buy_service_request_detail_id);
                    $buy_service_request_detail->contracted_qty -= $request->qty;
                    $buy_service_request_detail->save();
                }

                foreach ($object->buy_service_requests as $item) {
                    $qty = 0;
                    $contracted_qty = 0;
                    $buy_service_request = $item->buy_service_request;
                    foreach ($buy_service_request->details as $detail) {
                        $qty += $detail->qty;
                        $contracted_qty += $detail->contracted_qty;
                    }

                    if ($contracted_qty) {
                        if ($qty != $contracted_qty) {
                            $buy_service_request->status = BuyServiceRequest::DANG_LAP_HOP_DONG;
                        } else {
                            $buy_service_request->status = BuyServiceRequest::DA_LAP_HOP_DONG;
                        }
                        $buy_service_request->save();
                    }
                }
            }

            NotificationHelper::sendNotify($object->created_by, $url, $content);

            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }



    public function print(Request $request, $id) {
        $object = ThisModel::query()->find($id);
        if (!$object->canView()) return view('not_found');
        $template = fillReport($object->template, $object->print_data);
        $template = clearNull($template);

        return view('print', compact('template'));
    }






    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $object->attachments = join(", ", $attachments);
        $object->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $object;
        return Response::json($json);
    }


    public function delete(Request $request, $id) {
        $object = ThisModel::query()->find($id);

        if (!$object->canDelete()) {
            return $this->responseErrors('Không có quyền');
        }
        DB::beginTransaction();
        try {
            foreach (object_get($object, 'buy_service_requests') as $item) {
                $buy_service_request = BuyServiceRequest::find($item->buy_service_request_id);
                $buy_service_request->status = BuyServiceRequest::DA_DUYET;
                $buy_service_request->save();
            }
            foreach ($object->requests as $bsd_request) {
                $request_detail = BuyServiceRequestDetail::query()->find($bsd_request->buy_service_request_detail_id);
                $request_detail->contracted_qty -= $bsd_request->qty;
                $request_detail->save();
            }
            $object->details()->delete();
            $object->payments()->delete();
            $object->buy_service_requests()->delete();
            $object->requests()->delete();
            $object->delete();


            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            throw new Exception($e->getMessage());
        }

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('buyServiceContract.index')->with($message);
    }

    public function getDataForAccountingRequest ($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canAccountingRequest()) {
            return $this->responseErrors('Không có quyền');
        }
        $data = BuyServiceContract::getDataForAccountingRequest($id);
        return $this->responseSuccess($data);
    }

    public function getDataForBillPaymentRequest($id, Request $request)
    {
        $json = new stdClass();
        /** @var BuyServiceContract $contract */
        $contract = BuyServiceContract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'supplier_id')->first();

        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request);
        $contract->payment_money = $data;
        $json->success = $status;
        $json->message = $message;
        $json->data = $contract;
        return Response::json($json);
    }

}
