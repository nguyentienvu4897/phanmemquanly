<?php

namespace App\Http\Controllers\Accounting;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;
use \stdClass;
use App\Model\Accounting\Receipt;
use App\Model\Accounting\ReceiptPayment;
use Yajra\DataTables\DataTables;
use Response;
use App\Model\Sale\Customer;
use App\Employee;
use \Carbon\Carbon;
use DB;

class ReceiptsController extends Controller
{

    public function index() {
        $created_by = Receipt::leftJoin('employees', 'employees.id', '=', 'receipts.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        return view('accounting.receipts.index', compact(['created_by']));
    }

    public function searchData(Request $request)
	{
		$receipts = Receipt::searchByFilter($request);

        return Datatables::of($receipts)
            ->editColumn('code', function ($receipt) {
                return '<a href="'.route('receipt.show', $receipt->id).'">'.$receipt->code.'</a>';
            })
            ->editColumn('created_at', function ($receipt) {
                return Carbon::parse($receipt->created_at)->format("d/m/Y");
            })
            ->editColumn('payed_time', function ($receipt) {
                return Carbon::parse($receipt->payed_time)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($receipt) {
                if($receipt->employee_create){
                    return $receipt->employee_create->fullname;
                }
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        return view('accounting.receipts.create');
    }

    public function store(Request $request) {
        $validate = Validator::make(
            $request->all(),
            [
                'customer_id' => 'required|exists:customers,id',
                'contract_id' => 'required|exists:contracts,id',
                'payed_time' => 'required|date|before_or_equal:today',
                'note' => 'nullable|max:255',
                'payments' => 'required|array|min:1',
                'payments.*.amount' => 'required|numeric|min:1|max:999999999999',
                'payments.*.payment_id' => 'required|exists:contract_process_payments,id'
            ],
            [
                'customer_id.required' => 'Bắt buộc phải nhập',
                'customer_id.exists' => 'Không tồn tại',
                'contract_id.required' => 'Bắt buộc phải nhập',
                'contract_id.exists' => 'Không tồn tại',
                'payed_time.required' => 'Bắt buộc phải nhập',
                'payed_time.date' => 'Không hợp lệ',
                'payed_time.before_or_equal' => 'Không được nhập ngày tương lai',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'payments.required' => 'Bắt buộc phải nhập',
                'payments.array' => 'Không hợp lệ',
                'payments.min' => 'Bắt buộc phải nhập',
                'payments.*.amount.required' => 'Bắt buộc phải nhập',
                'payments.*.amount.numeric' => 'Không hợp lệ',
                'payments.*.amount.min' => 'Phải lớn hơn 0',
                'payments.*.amount.max' => 'Không được vượt quá 12 chữ số',
                'payments.*.payment_id.required' => 'Bắt buộc phải nhập',
                'payments.*.payment_id.exists' => 'Không tồn tại',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo phiếu thu thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $customer = Customer::findOrFail($request->customer_id);
            $receipt = new Receipt();
            $receipt->code = generateReceiptCode($request->contract_id);
            $receipt->customer_id = $request->customer_id;
            $receipt->contract_id = $request->contract_id;
            $receipt->customer_code = $customer->code;
            $receipt->customer_name = $customer->fullname;
            $receipt->payed_time = $request->payed_time;
            $receipt->note = $request->note;
            $receipt->save();

            foreach($request->payments as $index => $payment) {
                $p = new ReceiptPayment();
                $p->index = $index;
                $p->payment_id = $payment['payment_id'];
                $p->receipt_id = $receipt->id;
                $p->amount = $payment['amount'];
                $p->save();
            }

            DB::commit();

            $json->success = true;
            $json->message = "Tạo phiếu thu thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";

        return Response::json($json);
    }

    public function show(Request $request, $id) {
        $receipt = Receipt::getData($id);
        return view('accounting.receipts.show', compact(['receipt']));
    }
}
