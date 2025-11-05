<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\OpeningContractCreateRequest;
use App\Http\Requests\Accounting\OpeningContractUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\OpeningContract;
use App\Model\Accounting\OpeningContract as ThisModel;
use Carbon\Carbon;
use DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class OpeningContractController extends Controller
{
    use ResponseTrait;

    protected $view = 'accounting.opening_contracts';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact('type'));
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request)->orderBy('created_at', 'desc');

        return Datatables::of($objects)
            ->addColumn('action', function ($object) {
                return '<a href="' . route('openingContracts.edit', $object->id) . '" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('openingContracts.delete', $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })->editColumn('created_by', function ($object) {
                return $object->createBy->fullname;
            })->editColumn('customer_id', function ($object) {
                return $object->customer->code . ' - ' . $object->customer->fullname;
            })->editColumn('sign_day', function ($object) {
                return Carbon::parse($object->sign_day)->format("d/m/Y");
            })->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y");
            })->editColumn('updated_at', function ($object) {
                return $object->updated_at ? $object->updated_at->format("d/m/Y") : '';
            })
            ->editColumn('updated_by', function ($object) {
                return $object->updated_by ? $object->updatedBy->fullname : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('openingContracts.show', $object->id) . '">'.$object->code.'</a>';
            })
            ->editColumn('department_name', function ($object) {
                return $object->employee_create->info->department->name ?? null;
            })
            ->rawColumns(['action', 'code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        return view($this->view . '.create');
    }

    public function show($id)
    {
        $object = ThisModel::query()->with('customer')->findOrFail($id);
        $collections = collect([$object]);
        $object = $collections->map(function ($object) {
            $object->customer->address = $object->customer->getAddressAttribute();
            return $object;
        })->first();

        return view($this->view . '.show', compact(['object']));
    }

    public function edit($id)
    {
        // nếu đã khai báo công nợ đầu kỳ => k đc xóa
        if(DeclareDebtBeginning::query()->where([
            'deptable_type' => OpeningContract::class,
            'deptable_id' => $id,
        ])->exists()) {
            $message = array(
                "message" => "Không được sửa do đã khai báo công nợ đầu kỳ",
                "alert-type" => "warning"
            );

            return redirect()->route('openingContracts.index')->with($message);
        }

        $object = ThisModel::query()->with('customer')->findOrFail($id);
        $collections = collect([$object]);
        $object = $collections->map(function ($object) {
           $object->customer->address = $object->customer->getAddressAttribute();
           return $object;
        })->first();

        return view($this->view . '.edit', compact(['object']));
    }

    public function store(OpeningContractCreateRequest $request)
    {
        try {
            $data = $request->only(['code', 'note', 'sign_day', 'customer_id']);

            /** @var OpeningContract $currency */
            $contract = new ThisModel();
            $contract->newQuery()->create($data);

            return $this->responseSuccess();
        } catch (Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(OpeningContractUpdateRequest $request, $id)
    {
        try {
            $data = $request->only(['code', 'note', 'sign_day', 'customer_id']);

            /** @var OpeningContract $currency */
            $currency = ThisModel::findOrFail($id);
            $currency->fill($data)->save();

            return $this->responseSuccess();
        } catch (Exception $e) {
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function delete($id)
    {
        // nếu đã khai báo công nợ đầu kỳ => k đc xóa
        if(DeclareDebtBeginning::query()->where([
            'deptable_type' => OpeningContract::class,
            'deptable_id' => $id,
        ])->exists()) {
            $message = array(
                "message" => "Không được xóa do đã khai báo công nợ đầu kỳ",
                "alert-type" => "warning"
            );

            return redirect()->route('openingContracts.index')->with($message);

        }

        ThisModel::destroy($id);

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('openingContracts.index')->with($message);
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBillIncomeRequest($id)
    {
        /** @var OpeningContract $contract */
        $contract = OpeningContract::query()->where('id', $id)
            ->with(['customer'])
            ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
            ->with(['employee_create.info'])
            ->first();
        list($status, $message, $data) = AccountDetail::getDebtAfterIncomeMoney($contract->id, OpeningContract::class, $contract->customer_id);
        $contract->dept_after_income_money = $data;
        $contract->object_type = OpeningContract::class;
        $contract->contract_created_by = $contract->employee_create->info->fullname;
        return $this->responseSuccess($contract);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function getDataForBillPaymentRequest(Request $request, $id)
    {
        /** @var OpeningContract $contract */
        $contract = OpeningContract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'customer_id')->first();

        $contract->contract_created_by = $contract->employee_create->info->fullname;
        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request->type, $request);
        $contract->payment_money = $data;
        if (!$status) {
            return $this->responseErrors($message);
        }
        return  $this->responseSuccess($contract);
    }

    public function getDataForBillAdjustDeptRequest($id)
    {
        $data = OpeningContract::getDataForBillAdjustDeptRequest($id);
        return $this->responseSuccess($data);
    }

}
