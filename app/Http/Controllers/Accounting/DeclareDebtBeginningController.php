<?php

namespace App\Http\Controllers\Accounting;

use App\Contract;
use App\Http\Requests\Accounting\DeclareDeptStoreRequest;
use App\Http\Requests\Accounting\DeclareDeptUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\OpeningContract;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class DeclareDebtBeginningController extends Controller
{
    use ResponseTrait;

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('accounting.declare-debt-beginning.index');
    }

    public function searchData(Request $request)
    {
        $objects = DeclareDebtBeginning::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('contract_type', function ($object) {
                return $object->deptable_type === Contract::class ? 1 : 2;
            })
            ->editColumn('contract_id', function ($object) {
                return $object->deptable_id;
            })
            ->editColumn('customer_name', function ($object) {
                $customer = $object->getCustomer($object->customer_id);
                return $customer ? $customer->code . ' - ' .$customer->fullname : null ;
            })
            ->editColumn('account_name', function ($object) {
                return $object->account ? $object->account->identify_number. ' - ' .$object->account->name : null;
            })
            ->editColumn('deptable_id', function ($object) {
                return $object->deptable ? DeclareDebtBeginning::getDeptAbleType($object)['link'] : null;
                return '';
            })
            ->editColumn('deptable_type', function ($object) {
                return $object->deptable ? DeclareDebtBeginning::getDeptAbleType($object)['type'] : null;
            })
            ->editColumn('dept', function ($object) {
                return $object->type_dept == 1 ? formatCurrency($object->dept_value) : null;
            })
            ->editColumn('dept_have', function ($object) {
                return $object->type_dept == 2 ? formatCurrency($object->dept_value) : null;
            })
            ->editColumn('employee_create', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('employee_update', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format('d/m/Y H:i:s');
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at->format('d/m/Y H:i:s');
            })
            ->addColumn('action', function ($object) use ($request) {
                $result = '';
                if ($request->type != 'request-export') {
                    $result .= '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                }
                $result .= '<a href="' . route('declareDebtBeginning.delete', $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                return $result;
            })
            ->addIndexColumn()
            ->rawColumns(['name', 'action','deptable_id'])
            ->make(true);
    }

    /**
     * @param DeclareDeptStoreRequest $request
     * @return JsonResponse
     */
    public function store(DeclareDeptStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $customer_id = $request->customer_id;
            $items = $request->items;
            $errors = [];
            foreach ($items as $key => $item) {
                $item['deptable_type'] = $item['contract_type'];
                $item['deptable_id'] = $item['contract_id'];

                $declare = DeclareDebtBeginning::query()->where([
                    'account_id' => $item['account_id'],
                    'customer_id' => $customer_id,
                    'deptable_id' => $item['deptable_id'],
                    'deptable_type' => $item['deptable_type'],
                ])->first();

                if ($declare) {
                    $errors["items.$key.account_id"] = ["Đã khai báo đầu kỳ cho tài khoản này"];
                    continue;
                }

                $declare = new DeclareDebtBeginning();
                $declare->fill($item);
                $declare->code = DeclareDebtBeginning::generateCode();
                $declare->customer_id = $customer_id;
                $declare->save();

                $account_detail = AccountDetail::firstOrNew([
                    'contractable_id' => $declare->deptable_id,
                    'contractable_type' => $declare->deptable_type,
                    'account_id' => $declare->account_id,
                    'customer_id' => $declare->customer_id,
                    'invoiceable_type' => DeclareDebtBeginning::class
                ]);
                $account_detail->type = $declare->type_dept;
                $account_detail->money_value = $declare->dept_value;
                $account_detail->money_value_exchange = $declare->dept_value;
                $account_detail->currency_id = 1;
                $account_detail->exchange_rate = 1;
                $account_detail->invoiceable_id = $declare->id;
                $account_detail->save();
            }
            if ($errors) {
                DB::rollBack();
                return $this->responseErrors("", $errors);
            } else {
                DB::commit();
                return $this->responseSuccess([], 'Thêm công nợ thành công!');
            }

        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm công nợ thất bại!');
        }
    }

    /**
     * @param DeclareDeptUpdateRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(DeclareDeptUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $declare = DeclareDebtBeginning::query()->findOrFail($id);
            $items = $request->items;
            foreach ($items as $item) {
                $old_account_id = $declare->account_id;
                $declare->account_id = $item['account_id'];
                $declare->type_dept = $item['type_dept'];
                $declare->dept_value = $item['dept_value'];
                $declare->save();

                $account_detail = AccountDetail::query()
                    ->where([
                        'account_id' => $old_account_id,
                        'customer_id' => $declare->customer_id,
                        'invoiceable_id' => $declare->id,
                        'invoiceable_type' => DeclareDebtBeginning::class
                    ])->first();

                $account_detail->account_id = $declare->account_id;
                $account_detail->type = $declare->type_dept;
                $account_detail->money_value = $declare->dept_value;
                $account_detail->money_value_exchange = $declare->dept_value;
                $account_detail->save();
            }
            DB::commit();
            return $this->responseSuccess([], 'Cập nhật công nợ thành công!');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật công nợ thất bại!');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $declare = DeclareDebtBeginning::findOrFail($id);
        $declare->delete();

        AccountDetail::query()->where([
            'account_id' => $declare->account_id,
            'customer_id' => $declare->customer_id,
            'invoiceable_id' => $declare->id,
            'invoiceable_type' => DeclareDebtBeginning::class
        ])->delete();

        return redirect()->route('declareDebtBeginning.index')->with([
            "message" => "Xóa công nợ thành công!",
            "alert-type" => "success"
        ]);
    }
}
