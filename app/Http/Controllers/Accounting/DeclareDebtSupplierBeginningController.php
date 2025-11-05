<?php

namespace App\Http\Controllers\Accounting;

use App\Contract;
use App\Http\Requests\Accounting\DeclareDeptSupplierStoreRequest;
use App\Http\Requests\Accounting\DeclareDeptUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\DeclareDeptSupplierUpdateRequest;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Currency;
use App\Model\Accounting\DeclareDebtSupplierBeginning;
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

class DeclareDebtSupplierBeginningController extends Controller
{
    use ResponseTrait;

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        $dataBeginning = DeclareDebtSupplierBeginning::get()->toArray();
        return view('accounting.declare-debt-suppilier-beginning.index', ['dataBeginning' => $dataBeginning]);
    }

    public function searchData(Request $request)
    {
        $objects = DeclareDebtSupplierBeginning::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('contract_type', function ($object) {
                return $object->deptable_type === Contract::class ? 1 : 2;
            })
            ->editColumn('contract_id', function ($object) {
                return $object->deptable_id;
            })
            ->editColumn('supplier_name', function ($object) {
                $customer = $object->getCustomer($object->supplier_id);
                return $customer ? $customer->code . ' - ' .$customer->fullname : null ;
            })
            ->editColumn('account_name', function ($object) {
                return $object->account ? $object->account->identify_number. ' - ' .$object->account->name : null;
            })
            ->editColumn('deptable_id', function ($object) {
                return $object->deptable ? DeclareDebtSupplierBeginning::getDeptAbleType($object)['link'] : null;
                return '';
            })
            ->editColumn('contractable_employee_name', function ($object) {
                return $object->contractable_employee_name ? $object->contractable_employee_code . ' - ' . $object->contractable_employee_name : null;
            })
            ->editColumn('currency', function ($object) {
                return $object->currency ? $object->currency->name : null;
            })
            ->editColumn('dept', function ($object) {
                return $object->type_dept == 1 ? formatCurrency($object->dept_value, 2) : null;
            })
            ->editColumn('dept_have', function ($object) {
                return $object->type_dept == 2 ? formatCurrency($object->dept_value, 2) : null;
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
                return $object->created_at->format('d/m/Y H:i:s');
            })
            ->addColumn('action', function ($object) use ($request) {
                $result = '';
                if ($object->canEdit()) {
                    $result .= '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                }
                if ($object->canDelete()) {
                    $result .= '<a href="' . route('declareDebtSupplierBeginning.delete', $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                }

                return $result;
            })
            ->addIndexColumn()
            ->rawColumns(['name', 'action','deptable_id'])
            ->make(true);
    }

    /**
     * @param DeclareDeptSupplierStoreRequest $request
     * @return JsonResponse
     */
    public function store(DeclareDeptSupplierStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $supplier_id = $request->supplier_id;
            $items = $request->items;
            $errors = [];
            foreach ($items as $key => $item) {
                $item['deptable_type'] = $item['contract_type'];
                $item['deptable_id'] = $item['contract_id'];
                $declare = DeclareDebtSupplierBeginning::query()->where([
                    'account_id' => $item['account_id'],
                    'supplier_id' => $supplier_id,
                    'deptable_id' => $item['deptable_id'],
                    'deptable_type' => $item['deptable_type'] ?? '',
                ])->first();
                if ($declare) {
                    $errors["items.$key.account_id"] = ["Đã khai báo đầu kỳ cho tài khoản này"];
                    continue;
                }

                $declare = new DeclareDebtSupplierBeginning();
                $declare->fill($item);
                $declare->code = DeclareDebtSupplierBeginning::generateCode();
                $declare->supplier_id = $supplier_id;
                $declare->save();
                $account_detail = AccountDetail::firstOrNew([
                    'contractable_id' => $declare->deptable_id,
                    'contractable_type' => $declare->deptable_type ?? '',
                    'account_id' => $declare->account_id,
                    'customer_id' => $declare->customer_id,
                    'supplier_id' => $declare->supplier_id,
                    'invoiceable_type' => DeclareDebtSupplierBeginning::class
                ]);
                $account_detail->type = $declare->type_dept;
                $account_detail->money_value = $declare->dept_value;
                $account_detail->money_value_exchange = $declare->dept_value * $declare->exchange_rate;
                $account_detail->currency_id = $declare->currency_id;
                $account_detail->exchange_rate = $declare->exchange_rate;
                $account_detail->invoiceable_id = $declare->id;
                $account_detail->save();
            }
            if ($errors) {
                DB::rollBack();
                return $this->responseErrors("", $errors);
            } else {
                DB::commit();
                $dataBeginning = DeclareDebtSupplierBeginning::get()->toArray();
                return $this->responseSuccess(['data' => $dataBeginning], 'Thêm công nợ thành công!');
            }

        } catch (\Exception $e) {
            dd($e);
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
    public function show($id)
    {
        $object = DeclareDebtSupplierBeginning::with(['customer', 'employee_create', 'employee_update', 'deptable', 'account', 'currency'])
        ->findOrFail($id);
        if (!$object) return view('not_found');
        $object['deptable_link'] = $object->deptable ?  DeclareDebtSupplierBeginning::getDeptAbleType($object)['link'] : null;
        return view('accounting.declare-debt-suppilier-beginning.show', compact(['object']));
    }

    /**
     * @param DeclareDeptUpdateRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(DeclareDeptSupplierUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $declare = DeclareDebtSupplierBeginning::query()->findOrFail($id);
            $items = $request->items;
            foreach ($items as $item) {
                $old_account_id = $declare->account_id;
                $declare->account_id = $item['account_id'];
                $declare->type_dept = $item['type_dept'];
                $declare->dept_value = $item['dept_value'];
                $declare->currency_id = $item['currency_id'] ?? 1;
                $declare->exchange_rate = $item['exchange_rate'] ?? 1;
                $declare->save();

                $account_detail = AccountDetail::query()
                    ->where([
                        'account_id' => $old_account_id,
                        'supplier_id' => $declare->supplier_id,
                        'invoiceable_id' => $declare->id,
                        'invoiceable_type' => DeclareDebtSupplierBeginning::class
                    ])->first();

                $account_detail->account_id = $declare->account_id;
                $account_detail->type = $declare->type_dept;
                $account_detail->money_value = $declare->dept_value;
                $account_detail->money_value_exchange = $declare->dept_value * $declare->exchange_rate;
                $account_detail->currency_id = $declare->currency_id;
                $account_detail->exchange_rate = $declare->exchange_rate;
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
        $declare = DeclareDebtSupplierBeginning::findOrFail($id);

        AccountDetail::query()->where([
            'account_id' => $declare->account_id,
            'supplier_id' => $declare->supplier_id,
            'invoiceable_id' => $declare->id,
            'invoiceable_type' => DeclareDebtSupplierBeginning::class
        ])->delete();
        $declare->delete();
        return redirect()->back()->with([
            "message" => "Xóa công nợ nhà cung cấp thành công!",
            "alert-type" => "success"
        ]);
    }
}
