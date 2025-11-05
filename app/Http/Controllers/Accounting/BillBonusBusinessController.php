<?php

namespace App\Http\Controllers\Accounting;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\BillBonusBusinessStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\BillBonusBusiness;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Http\Requests\Accounting\ContractSettlementRequest;
use App\Model\Accounting\BillBonusBusinessContract;

class BillBonusBusinessController extends Controller
{
    use ResponseTrait;

    protected $view = 'accounting.bill_bonus_business';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $_type = $request->get('_type', 'index');
        return view($this->view . '.index', compact(['_type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws Exception
     */
    public function searchData(Request $request)
    {
        $bill_bonus_business = BillBonusBusiness::searchByFilter($request);

        return Datatables::of($bill_bonus_business)
            ->editColumn('accounting_obj_name', function ($object) {
                return $object->accounting_obj_name ?? '';
            })
            ->editColumn('accounting_date', function ($object) {
                return $object->accounting_date;
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_bonus_business.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillBonusBusiness::STATUSES);
            })
            ->editColumn('total_bonus', function ($object) {
                return number_format($object->total_bonus);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('bill_bonus_business.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa</a>';
                }

                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('bill_bonus_business.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }

                return $html;
            })
            ->rawColumns(['action', 'code', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        ini_set('memory_limit', '-1');
        $data = BillBonusBusiness::getDataForShow($id);
        return view($this->view . '.show', compact('data'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        if (!auth()->user()->can('Kế toán')) return view('not_found');

        $object = [
            'type' => 1,
            'accounting_date' => Carbon::now()->format('Y/m/d'),
            'debt_account' => 216,
            'has_account' => 117
        ];
        return view($this->view . '.create', compact('object'));
    }

    /**
     * @param BillBonusBusinessStoreRequest $request
     * @return JsonResponse
     */
    public function store(BillBonusBusinessStoreRequest $request)
    {
        $bill_contracts = json_decode($request->bill_contracts, true);
        if (count($bill_contracts) == 0) {
            return $this->responseErrors('Không có dữ liệu hợp dồng');
        }
        $message = 'Tạo phiếu tính thưởng kết quả kinh doanh thành công!';
        DB::beginTransaction();
        try {
            list($status, $mess) = $this->validateRequest($request, 'create');
            if (!$status) {
                return $this->responseErrors($mess);
            }

            $data = $request->all();
            $accounting_obj_name = '';
            if ($data['type'] == 1) {
                $obj_employee = Employee::query()->with('info')->find($data['accounting_obj_id']);
                $info = $obj_employee->info;
                $accounting_obj_name = $info->code . ' - ' .  $info->fullname;
                $data['accounting_obj_type'] = 'e';
            } else {
                $typeObject = BillBonusBusiness::getTypeObjects();
                $accounting_obj_id= $request->accounting_obj_id;
                $accounting_obj_ary = array_filter($typeObject, function ($item) use ($accounting_obj_id) {
                    return $item['id'] === $accounting_obj_id;
                });
                $accounting_obj_ary = array_values($accounting_obj_ary);
                $accounting_obj_name = '';
                $accounting_obj_type = '';
                if (!empty($accounting_obj_ary)) {
                   $accounting_obj_name = $accounting_obj_ary[0]['name'];
                }
                if (strpos($accounting_obj_id, 'e') !== false) {
                    $accounting_obj_id = str_replace('e', '', $accounting_obj_id);
                    $accounting_obj_type = 'e';
                }
                if (strpos($accounting_obj_id, 'd') !== false) {
                    $accounting_obj_id = str_replace('d', '', $accounting_obj_id);
                    $accounting_obj_type = 'd';
                }
                $data['accounting_obj_id'] = $accounting_obj_id;
                $data['accounting_obj_type'] = $accounting_obj_type;
            }
            /** @var BillBonusBusiness $bill_bonus_business */
            $bill_bonus_business = BillBonusBusiness::create(array_merge([
                'code' => BillBonusBusiness::generateCode(),
                'accounting_obj_name' => $accounting_obj_name,
            ], $data));
            $bill_bonus_business->syncContracts($request);

            if ($bill_bonus_business->status == BillBonusBusiness::STATUS_CREATED) {
                $bill_bonus_business->saveAccounting($request);
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Tạo phiếu tính thưởng kết quả kinh doanh thất bại!');
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(Request $request, $id)
    {
        $data = BillBonusBusiness::getDataForEdit($id);
        return view($this->view . '.edit', compact('data'));
    }

    /**
     * @param BillBonusBusinessStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillBonusBusinessStoreRequest $request, $id)
    {
        ini_set('memory_limit', '-1');
        $bill_contracts = json_decode($request->bill_contracts, true);
        if (count($bill_contracts) == 0) {
            return $this->responseErrors('Không có dữ liệu hợp dồng');
        }
        $message = 'Sửa phiếu tính thưởng kết quả kinh doanh thành công!';
        DB::beginTransaction();
        try {
            list($status, $mess) = $this->validateRequest($request);
            if (!$status) {
                return $this->responseErrors($mess);
            }
            $data = $request->all();
            $accounting_obj_name = '';
            if ($data['type'] == 1) {
                $obj_employee = Employee::query()->with('info')->find($data['accounting_obj_id']);
                $info = $obj_employee->info;
                $accounting_obj_name = $info->code . ' - ' .  $info->fullname;
                $data['accounting_obj_type'] = 'e';
            } else {
                $typeObject = BillBonusBusiness::getTypeObjects();
                $accounting_obj_id= $request->accounting_obj_id;
                $accounting_obj_ary = array_filter($typeObject, function ($item) use ($accounting_obj_id) {
                    return $item['id'] === $accounting_obj_id;
                });
                $accounting_obj_ary = array_values($accounting_obj_ary);
                $accounting_obj_type = '';
                if (!empty($accounting_obj_ary)) {
                   $accounting_obj_name = $accounting_obj_ary[0]['name'];
                }
                if (strpos($accounting_obj_id, 'e') !== false) {
                    $accounting_obj_id = str_replace('e', '', $accounting_obj_id);
                    $accounting_obj_type = 'e';
                }
                if (strpos($accounting_obj_id, 'd') !== false) {
                    $accounting_obj_id = str_replace('d', '', $accounting_obj_id);
                    $accounting_obj_type = 'd';
                }
                $data['accounting_obj_id'] = $accounting_obj_id;
                $data['accounting_obj_type'] = $accounting_obj_type;
            }
            $data['accounting_obj_name'] = $accounting_obj_name;
            /** @var BillBonusBusiness $bill_bonus_business */
            $bill_bonus_business = BillBonusBusiness::query()->where('id', $id)->first();

            $bill_bonus_business->syncContracts($request);
            $bill_bonus_business->update($data);

            if ($bill_bonus_business->status == BillBonusBusiness::STATUS_CREATED) {
                $bill_bonus_business->saveAccounting($request);
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật tính thưởng kết quả kinh doanh thất bại!');
        }
    }

    public function validateRequest($request, $type = 'edit')
    {
        $status = true;
        $message = '';
        $request_date_to = $request->date_to;
        $accounting_date = $request->accounting_date;

        if ($accounting_date < $request_date_to) {
            $status = false;
            $message = 'Ngày hạch toán không được nhỏ hơn ngày đến '.$request->date_to;
        }
        // thưởng tháng
        $monthPercent = (float) $request->month_percent ?? 0;
        $quarterlyPercent = (float) $request->quarterly_percent ?? 0;
        if (($monthPercent + $quarterlyPercent) <= 0) {
            $status = false;
            $message = '% Thưởng tháng + % Thưởng quý phải > 0';
        }
        if ($request->type == 1 && $type != 'edit') {
            $bill = BillBonusBusiness::query()
                ->where('accounting_obj_id', $request->employee_id)
                ->where('date_to', '>=', $request->date_to)
                ->first();
            if ($bill) {
                $status = false;
                $message = 'Đã lập phiếu tính thưởng cho nhân viên trong khoảng thời gian này!';
            }
        }

        // $bill_commission_settlement_quarters = BillBonusBusiness::query()
        //     ->where('department_id', $request->department_id)->where('status', BillBonusBusiness::STATUS_CREATED)->get();
        // foreach ($bill_commission_settlement_quarters as $bill) {
        //     $date_from = Carbon::createFromFormat('d/m/Y', $bill->date_from)->format('Y-m-d');
        //     $date_to = Carbon::createFromFormat('d/m/Y', $bill->date_to)->format('Y-m-d');
        //     if (($request_date_from >= $date_from && $request_date_from <= $date_to) || ($request_date_from < $date_from && $request_date_to > $date_from)) {
        //         $employees = $bill->employees->pluck('employee_id')->toArray();
        //         $request_employees = json_decode($request->employees, true);
        //         foreach ($request_employees as $employee) {
        //             if (in_array($employee['employee_id'], $employees)) {
        //                 $status = false;
        //                 $message = 'Nhân viên "'.$employee['employee_code'].'-'.$employee['employee_name'].'" đã được lập quyết toán quý trong khoảng thời gian này';
        //                 break;
        //             }
        //         }
        //     }
        // }

        return [$status, $message];
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        BillBonusBusinessContract::query()->where('parent_id', $id)->delete();
        BillBonusBusiness::query()->where('id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Xóa phiếu tính thưởng kết quả kinh doanh thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function forAccounting(Request $request)
    {
        return view($this->view . '.forAccounting');
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function approved(Request $request)
    {
        return view($this->view . '.approved');
    }


     /**
     * @param ContractSettlementRequest $request
     * @return JsonResponse
     */
    public function contractSettlement(ContractSettlementRequest $request)
    {
        ini_set('max_execution_time', 300);
        
        if ($request->type == 1) {
            $data = BillBonusBusiness::contractSettlementEmployee($request);
        } else {
            $data = BillBonusBusiness::contractSettlementDepartment($request);
        }
        // if (!$status) {
        //     return $this->responseErrors($data);
        // }
        ini_set('max_execution_time', 30);
        return $this->responseSuccess($data);
    }
}
