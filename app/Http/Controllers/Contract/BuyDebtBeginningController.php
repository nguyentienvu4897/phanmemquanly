<?php

namespace App\Http\Controllers\Contract;

use App\ExcelExports\BuyDebtContractBeginningExcel;
use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\BuyDebtBeginningRequest;
use App\Http\Requests\Accounting\BuyDebtBeginningUpdateRequest;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\ReportTemplate;
use App\Model\Contract\BuyDebtContractBeginning;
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
use Illuminate\Support\Facades\Auth;
use stdClass;
use Response;

class BuyDebtBeginningController extends Controller
{
    use ResponseTrait;

    /**
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view('contracts.buyDebtBeginning.index', compact('type'));
    }

    public function searchData(Request $request)
    {
        $objects = BuyDebtContractBeginning::searchByFilter($request)->orderBy('created_at', 'desc');

        return Datatables::of($objects)
            ->addColumn('action', function ($object) {
                return '<a href="' . route('buyDebtBeginning.edit', $object->id) . '" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('buyDebtBeginning.delete', $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })->editColumn('created_by', function ($object) {
                return $object->createBy->fullname;
            })->editColumn('supplier_id', function ($object) {
                return $object->customer->code . ' - ' . $object->customer->fullname;
            })->editColumn('sign_date', function ($object) {
                return Carbon::parse($object->sign_date)->format("d/m/Y");
            })->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y");
            })->editColumn('updated_at', function ($object) {
                return $object->updated_at ? $object->updated_at->format("d/m/Y") : '';
            })
            ->editColumn('updated_by', function ($object) {
                return $object->updated_by ? $object->updatedBy->fullname : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('buyDebtBeginning.show', $object->id) . '">'.$object->code.'</a>';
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
        return view('contracts.buyDebtBeginning.create');
    }

    public function show($id)
    {
        $object = BuyDebtContractBeginning::query()->with('customer')->findOrFail($id);
        return view('contracts.buyDebtBeginning.show', compact(['object']));
    }

    public function edit($id)
    {
        if(AccountDetail::query()->where([
            'invoiceable_type' => BuyDebtBeginningRequest::class,
            'invoiceable_id' => $id,
        ])->exists()) {
            $message = array(
                "message" => "Không được sửa do đã hạch toán hợp đồng mua đầu kỳ",
                "alert-type" => "warning"
            );

            return redirect()->route('buyDebtBeginning.index')->with($message);

        }

        $object = BuyDebtContractBeginning::query()->with('customer')->findOrFail($id);

        return view('contracts.buyDebtBeginning.edit', compact(['object']));
    }

    public function store(BuyDebtBeginningRequest $request)
    {
        try {
            $data = $request->only(['code', 'sign_date', 'supplier_id', 'phone', 'address']);

            $contract = new BuyDebtContractBeginning();
            $contract->newQuery()->create($data);

            return $this->responseSuccess();
        } catch (Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(BuyDebtBeginningUpdateRequest $request, $id)
    {
        try {
            $data = $request->only(['code', 'sign_date', 'supplier_id', 'phone', 'address']);

            $currency = BuyDebtContractBeginning::findOrFail($id);
            $currency->fill($data)->save();

            return $this->responseSuccess();
        } catch (Exception $e) {
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function delete($id)
    {
        if(AccountDetail::query()->where([
            'invoiceable_type' => BuyDebtBeginningRequest::class,
            'invoiceable_id' => $id,
        ])->exists()) {
            $message = array(
                "message" => "Không được xóa do đã hạch toán hợp đồng mua đầu kỳ",
                "alert-type" => "warning"
            );

            return redirect()->route('buyDebtBeginning.index')->with($message);

        }

        BuyDebtContractBeginning::destroy($id);

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('buyDebtBeginning.index')->with($message);
    }

    public function printList(Request $request) {
        $data = BuyDebtContractBeginning::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = BuyDebtContractBeginning::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_HOP_DONG_MUA_DAU_KY);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = BuyDebtContractBeginning::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = BuyDebtContractBeginning::getTableList($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG MUA ĐẦU KỲ';
        $result['COLSPAN'] = 8;

        return (new BuyDebtContractBeginningExcel())
            ->forData($result)
            ->download('danh_sach_hop_dong_mua_dau_ky.xlsx');
    }

    public function getDataForBillPaymentRequest($id, Request $request)
    {
        $json = new stdClass();
        /** @var BuyDebtContractBeginning $contract */
        $contract = BuyDebtContractBeginning::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'supplier_id')->first();

        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request);
        $contract->payment_money = $data;
        $json->success = $status;
        $json->message = $message;
        $json->data = $contract;
        return Response::json($json);
    }
}
