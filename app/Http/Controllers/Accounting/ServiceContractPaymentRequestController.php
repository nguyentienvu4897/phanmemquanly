<?php

namespace App\Http\Controllers\Accounting;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;
use \stdClass;
use App\Model\Accounting\ServiceContractPaymentRequest;
use Yajra\DataTables\DataTables;
use Response;
use App\Model\Sale\Customer;
use App\Employee;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use \Carbon\Carbon;

class ServiceContractPaymentRequestController extends Controller
{
    public function index() {
        $created_by = ServiceContractPaymentRequest::leftJoin('employees', 'employees.id', '=', 'service_contract_payment_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $customers = Customer::select(['id', 'fullname as name'])->get();
        return view('accounting.payment_requests.index', compact(['created_by', 'customers']));
    }

    public function searchData(Request $request)
    {
        $payment_requests = ServiceContractPaymentRequest::searchByFilter($request);

        return Datatables::of($payment_requests)
            ->editColumn('code', function ($payment_request) {
                return '<a href="javascript:void(0)" class="payment-request" data-id="'.$payment_request->id.'">'.$payment_request->code.'</a>';
            })
            ->editColumn('created_at', function ($payment_request) {
                return Carbon::parse($payment_request->created_at)->format("d/m/Y");
            })
            ->editColumn('amount', function ($payment_request) {
                return formatCurrency($payment_request->amount);
            })
            ->editColumn('created_by', function ($payment_request) {
                if($payment_request->employee_create){
                    return $payment_request->employee_create->fullname;
                }
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request) {
        $validate = Validator::make(
            $request->all(),
            [
                'customer_id' => 'required|exists:customers,id',
                'service_contract_id' => 'required|exists:service_contracts,id',
                'payment_id' => 'required|exists:service_contract_payments,id',
                'amount' => 'required|numeric|min:0|max:999999999999|not_in:0',
                'note' => 'nullable|max:255'
            ],
            [
                'customer_id.required' => 'Bắt buộc phải nhập',
                'customer_id.exists' => 'Không tồn tại',
                'service_contract_id.required' => 'Bắt buộc phải nhập',
                'service_contract_id.exists' => 'Không tồn tại',
                'payment_id.required' => 'Bắt buộc phải nhập',
                'payment_id.exists' => 'Không tồn tại',
                'amount.required' => 'Bắt buộc phải nhập',
                'amount.numeric' => 'Không hợp lệ',
                'amount.min' => 'Phải lớn hơn 0',
                'amount.not_in' => 'Phải lớn hơn 0',
                'amount.max' => 'Không được vượt quá 12 chữ số',
                'note.max' => 'Không được vượt quá 255 ký tự'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo phiếu thất bại!";
            return Response::json($json);
        }

        $customer = Customer::findOrFail($request->customer_id);
        $payment_request = new ServiceContractPaymentRequest();
        $payment_request->code = generateServiceContractPaymentRequestCode($request->service_contract_id);
        $payment_request->customer_id = $request->customer_id;
        $payment_request->service_contract_id = $request->service_contract_id;
        $payment_request->payment_id = $request->payment_id;
        $payment_request->amount = $request->amount;
        $payment_request->note = $request->note;
        $payment_request->save();

        $json->success = true;
        $json->data = $payment_request;
        $json->message = "Tạo phiếu thành công!";
        return Response::json($json);
    }

    public function show($id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = ServiceContractPaymentRequest::getdataForShow($id);
        return Response::json($json);
    }

    public function print($id) {
        $req = PaymentRequest::where('id', $id)->firstOrFail();
        $template = ReportTemplate::where('id', ReportTemplate::DE_NGHI_THANH_TOAN)->firstOrFail();
        $template = fillReport($template->template, $req->print_data);
        $template = clearNull($template);
        // $pdf = FastPDF::loadView('quotations.pdf', compact('template'))->setPaper('a4');
        // return $pdf->download('quotations.pdf');
        return view('print', compact('template'));
    }
}
