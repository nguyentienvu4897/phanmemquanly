<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use App\Model\Sale\CustomerRegister;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class CustomerRegistersController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('Xem danh sách khách hàng đã đăng ký')) return view('not_found');

        return view('sale.customer_registers.index');
    }

    public function forEmployee()
    {
        return view('sale.customer_registers.forEmployee');
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $customer_registers = CustomerRegister::searchByFilter($request);

        return Datatables::of($customer_registers)
            ->editColumn('customer_name', function ($customer_register) {
                return '<div>' . $customer_register->customer_name . '</div><small><i>' . $customer_register->contact_name . '</i></small>';
            })
            ->editColumn('expired_date', function ($customer_register) {
                return \Carbon\Carbon::parse($customer_register->expired_date)->format("d/m/Y");
            })
            ->editColumn('quotation_code', function ($customer_register) {
               if($customer_register->quotation_code) return $customer_register->quotation_code;
               return $customer_register->firm_quotation_code;
            })
            ->editColumn('created_at', function ($customer_register) {
                return \Carbon\Carbon::parse($customer_register->created_at)->format("d/m/Y");
            })
            ->addColumn('action', function ($customer_register) {
                $result = '';
                if ($customer_register->canCancel()) {
                    $result .= '<a href="' . route('customerRegister.cancel', $customer_register->id) . '" title="Hủy đăng ký" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                }
                return $result;
            })
            ->rawColumns(['customer_name', 'action'])
            ->make(true);
    }

    public function cancel($id)
    {
        $register = CustomerRegister::findOrFail($id);
        if ($register->canCancel()) {
            $register->delete();
            $message = array(
                "message" => "Hủy đăng ký thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể hủy",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('customerRegister.forEmployee')->with($message);
    }
}
