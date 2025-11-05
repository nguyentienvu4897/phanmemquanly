<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\CustomerDeptStoreRequest;
use App\Http\Requests\Accounting\CustomerDeptUpdateRequest;
use App\Model\Accounting\CustomerDept;
use App\Model\Common\ReportTemplate;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use stdClass;
use Response;

class CustomerDeptController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $type = $request->get('type');
        if ($type == 'request-export') {
            return view('accounting.depts.request-export');
        }
        return view('accounting.depts.index');
    }

    public function searchData(Request $request)
    {
        $objects = CustomerDept::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('customer_name', function ($object) {
                return $object->customer ? $object->customer->code . ' - ' .$object->customer->fullname : null ;
            })
            ->editColumn('address', function ($object) {
                return $object->customer ? $object->customer->address : '';
            })
            ->editColumn('dept', function ($object) {
                return $object->type_dept == CustomerDept::TYPE_DEPT ? formatCurrency($object->dept_value) : null;
            })
            ->editColumn('dept_exchange', function ($object) {
                return $object->type_dept == CustomerDept::TYPE_DEPT ? formatCurrency($object->dept_value_exchange) : null;
            })
            ->editColumn('dept_have', function ($object) {
                return $object->type_dept == CustomerDept::TYPE_HAS ? formatCurrency($object->dept_value) : null;
            })
            ->editColumn('dept_have_exchange', function ($object) {
                return $object->type_dept == CustomerDept::TYPE_HAS ? formatCurrency($object->dept_value_exchange) : null;
            })
            ->editColumn('account_name', function ($object) {
                return $object->account ? $object->account->identify_number. ' - ' .$object->account->name : null;
            })
            ->editColumn('contract_code', function ($object) {
                return $object->contract ? $object->contract->code : null;
            })
            ->editColumn('currency_id', function ($object) {
                return $object->currency ? $object->currency->code : null;
            })
            ->editColumn('deptable_id', function ($object) {
                return $object->deptable ? CustomerDept::getDeptAbleType($object)['link'] : null;
            })
            ->editColumn('deptable_type', function ($object) {
                return $object->deptable_type ? CustomerDept::getDeptAbleType($object)['type'] : null;
            })
            ->editColumn('account_ref_id', function ($object) {
                return $object->account_ref ? $object->account_ref->identify_number .' - '.$object->account_ref->name : null;
            })
            ->editColumn('type', function ($object) {
                return CustomerDept::TYPES[$object->type] ?? '';
            })
            ->editColumn('exchange_rate', function ($object) {
                return $object->exchange_rate ? formatCurrency($object->exchange_rate) : null;
            })
//            ->addColumn('action', function ($object) use ($request) {
//                $result = '';
//                if ($request->type != 'request-export') {
//                    $result .= '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
//                }
//                $result .= '<a href="' . route('customer-dept.delete', $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
//                return $result;
//            })
            ->addIndexColumn()
            ->rawColumns(['name', 'action','deptable_id'])
            ->make(true);
    }

    public function store(CustomerDeptStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $object = new CustomerDept();
            $object->saveDB($request);

            DB::commit();
            return $this->responseSuccess([], 'Thêm công nợ thành công!');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm công nợ thất bại!');
        }

    }

    public function update(CustomerDeptUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $object = CustomerDept::query()->findOrFail($id);
            $object->saveDB($request, true);
            DB::commit();
            return $this->responseSuccess([], 'Cập nhật công nợ thành công!');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật công nợ thất bại!');
        }


    }

    public function delete($id)
    {
        $object = CustomerDept::findOrFail($id);
        $object->delete();

        return redirect()->route('customer-dept')->with([
            "message" => "Xóa công nợ thành công!",
            "alert-type" => "success"
        ]);
    }


}
