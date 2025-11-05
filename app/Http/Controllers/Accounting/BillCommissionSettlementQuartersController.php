<?php

namespace App\Http\Controllers\Accounting;


use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\BillCommissionSettlementQuarterStoreRequest;
use App\Http\Requests\Accounting\CalculateSettlementRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;

use App\Model\Accounting\BillCommissionSettlementQuarter;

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
use App\Helpers\NotificationHelper;

class BillCommissionSettlementQuartersController extends Controller
{
    use ResponseTrait;

    protected $view = 'accounting.bill_commission_settlement_quarters';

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
        $bill_commission_settlement_quarter = BillCommissionSettlementQuarter::searchByFilter($request);

        return Datatables::of($bill_commission_settlement_quarter)
            ->editColumn('department_name', function ($object) {
                return $object->department->name ?? '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_commission_settlement_quarters.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillCommissionSettlementQuarter::STATUSES);
            })
            ->editColumn('date_range', function ($object) {
                return $object->date_from. '-' .$object->date_to;
            })

            ->editColumn('sum_commission_employee', function ($object) {
                return number_format($object->sum_commission_employee);
            })

            ->editColumn('sum_commission_bonus_employee', function ($object) {
                return number_format($object->sum_commission_bonus_employee);
            })

            ->editColumn('approved_by', function ($object) {
                return $object->approvedBy->info->fullname ?? null;
            })

            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('bill_commission_settlement_quarters.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa</a>';
                }

                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('bill_commission_settlement_quarters.delete',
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
        $data = BillCommissionSettlementQuarter::getDataForEdit($id);
        return view($this->view . '.show', compact('data'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        if (!auth()->user()->can('Tạo quyết toán hoa hồng quý')) return view('not_found');

        return view($this->view . '.create');
    }

    /**
     * @param BillCommissionSettlementQuarterStoreRequest $request
     * @return JsonResponse
     */
    public function store(BillCommissionSettlementQuarterStoreRequest $request)
    {
        $rules = [];
        $employees = json_decode($request->employees, true);
        if (count($employees) == 0) {
            return $this->responseErrors('Không có dữ liệu quyết toán');
        }
        if (isset($employees)) {
            foreach ($employees as $key => $employee) {
                if ($request->status == BillCommissionSettlementQuarter::STATUS_WAITING_APPROVE) {
                    $rules['employees.'.$key.'.progressive_offer_percent'] = 'nullable|numeric|min:0';
                }
                if ($request->status == BillCommissionSettlementQuarter::STATUS_CREATED && !$request->save_and_approve) {
                    $rules['employees.'.$key.'.progressive_approval_percent'] = 'nullable|numeric|min:0';
                }
            }
        }

        $validator = Validator::make($employees, $rules);
        if ($validator->fails()) {
            return $this->responseErrors('Tạo quyết toán hoa hồng quý thất bại', $validator->errors());
        }
        $message = 'Tạo quyết toán hoa hồng quý thành công!';
        DB::beginTransaction();
        try {
            list($status, $mess) = $this->validateRequest($request);
            if (!$status) {
                return $this->responseErrors($mess);
            }

            $data = $request->all();
            unset($data['attachments']);
            /** @var BillCommissionSettlementQuarter $bill_commission_settlement_quarter */
            $bill_commission_settlement_quarter = BillCommissionSettlementQuarter::create(array_merge([
                'code' => BillCommissionSettlementQuarter::generateCode()
            ], $data));
            $bill_commission_settlement_quarter->syncEmployees($request);

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$bill_commission_settlement_quarter->attachments];
                foreach($request->file('attachments') as  $file) {
                    $result = $s3Client->putFile($file, 'bill_commission_settlement_quarter');
                    if ($result) array_push($attachments, $result);
                }
                $bill_commission_settlement_quarter->attachments = join(', ', $attachments);
            }
            $bill_commission_settlement_quarter->save();

            if ($bill_commission_settlement_quarter->status == BillCommissionSettlementQuarter::STATUS_WAITING_APPROVE) {
                // gui thong bao
                $content = "Bạn có một phiếu quyết toán hoa hồng quý cần duyệt từ " . auth()->user()->fullname;
                $url = route("bill_commission_settlement_quarters.show", $bill_commission_settlement_quarter->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt quyết toán hoa hồng quý', $url, $content);
            }

            if ($bill_commission_settlement_quarter->status == BillCommissionSettlementQuarter::STATUS_CREATED) {
                $bill_commission_settlement_quarter->approved_by = auth()->user()->id;
                $bill_commission_settlement_quarter->approved_at = Carbon::now();
                $bill_commission_settlement_quarter->save();
                $bill_commission_settlement_quarter->saveAccounting();
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm quyết toán hoa hồng quý thất bại!');
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(Request $request, $id)
    {
        $data = BillCommissionSettlementQuarter::getDataForEdit($id);

        return view($this->view . '.edit', compact('data'));
    }

    /**
     * @param BillCommissionSettlementQuarterStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillCommissionSettlementQuarterStoreRequest $request, $id)
    {
        $rules = [];
        $employees = json_decode($request->employees, true);
        if (count($employees) == 0) {
            return $this->responseErrors('Không có dữ liệu quyết toán');
        }
        if (isset($employees)) {
            foreach ($employees as $key => $employee) {
                if ($request->status == BillCommissionSettlementQuarter::STATUS_WAITING_APPROVE) {
                    $rules['employees.'.$key.'.progressive_offer_percent'] = 'nullable|numeric|min:0';
                }
                if ($request->status == BillCommissionSettlementQuarter::STATUS_CREATED && !$request->save_and_approve) {
                    $rules['employees.'.$key.'.progressive_approval_percent'] = 'nullable|numeric|min:0';
                }
            }
        }

        $validator = Validator::make($employees, $rules);
        if ($validator->fails()) {
            return $this->responseErrors('Cập nhật quyết toán hoa hồng quý thất bại!', $validator->errors());
        }

        $message = 'Cập nhật quyết toán hoa hồng quý thành công!';
        DB::beginTransaction();
        try {
            list($status, $mess) = $this->validateRequest($request);
            if (!$status) {
                return $this->responseErrors($mess);
            }
            $data = $request->all();
            unset($data['attachments']);
            /** @var BillCommissionSettlementQuarter $bill_commission_settlement_quarter */
            $bill_commission_settlement_quarter = BillCommissionSettlementQuarter::query()->where('id', $id)->first();

            $bill_commission_settlement_quarter->syncEmployees($request);
            $bill_commission_settlement_quarter->update($data);


            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$bill_commission_settlement_quarter->attachments];
                foreach($request->file('attachments') as $index => $file) {
                    $result = $s3Client->putFile($file, 'bill_commission_settlement_quarter');
                    if ($result) array_push($attachments, $result);
                }
                $bill_commission_settlement_quarter->attachments = join(', ', $attachments);
            }
            $bill_commission_settlement_quarter->save();

            if ($bill_commission_settlement_quarter->status == BillCommissionSettlementQuarter::STATUS_WAITING_APPROVE) {
                // gui thong bao
                $content = "Bạn có một phiếu quyết toán hoa hồng quý cần duyệt từ " . auth()->user()->fullname;
                $url = route("bill_commission_settlement_quarters.show", $bill_commission_settlement_quarter->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt quyết toán hoa hồng quý', $url, $content);
            }

            if ($bill_commission_settlement_quarter->status == BillCommissionSettlementQuarter::STATUS_CREATED) {
                $bill_commission_settlement_quarter->approved_by = auth()->user()->id;
                $bill_commission_settlement_quarter->approved_at = Carbon::now();
                $bill_commission_settlement_quarter->save();
                $bill_commission_settlement_quarter->saveAccounting();
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật quyết toán hoa hồng quý thất bại!');
        }
    }

    public function validateRequest($request)
    {
        $status = true;
        $message = '';
        $request_date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request_date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $date_accounting = Carbon::createFromFormat('d/m/Y', $request->date_accounting)->format('Y-m-d');
        $now = Carbon::now()->format('Y-m-d');

        if ($date_accounting < $request_date_to) {
            $status = false;
            $message = 'Ngày hạch toán không được nhỏ hơn ngày đến '.$request->date_to;
        }

        if ($request_date_from > $request_date_to) {
            $status = false;
            $message = 'Đến ngày không được nhỏ hơn '.$request->date_from;
        }

        if ($now <= $request_date_to) {
            $status = false;
            $message = 'Chưa kết thúc kỳ quyết toán';
        }

        $bill_commission_settlement_quarters = BillCommissionSettlementQuarter::query()
            ->where('department_id', $request->department_id)->where('status', BillCommissionSettlementQuarter::STATUS_CREATED)->get();
        foreach ($bill_commission_settlement_quarters as $bill) {
            $date_from = Carbon::createFromFormat('d/m/Y', $bill->date_from)->format('Y-m-d');
            $date_to = Carbon::createFromFormat('d/m/Y', $bill->date_to)->format('Y-m-d');
            if (($request_date_from >= $date_from && $request_date_from <= $date_to) || ($request_date_from < $date_from && $request_date_to > $date_from)) {
                $employees = $bill->employees->pluck('employee_id')->toArray();
                $request_employees = json_decode($request->employees, true);
                foreach ($request_employees as $employee) {
                    if (in_array($employee['employee_id'], $employees)) {
                        $status = false;
                        $message = 'Nhân viên "'.$employee['employee_code'].'-'.$employee['employee_name'].'" đã được lập quyết toán quý trong khoảng thời gian này';
                        break;
                    }
                }
            }
        }

        return [$status, $message];
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        BillCommissionSettlementQuarter::query()->where('id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Xóa quyết toán hoa hồng quý thành công!',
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
     * @param CalculateSettlementRequest $request
     * @return JsonResponse
     */
    public function calculateSettlement(CalculateSettlementRequest $request)
    {
        $account = Account::query()->where('identify_number', 3351)->first();
        if (!$account) {
            return $this->responseErrors('Tài khoản 3351 không tồn tại');
        }
        ini_set('max_execution_time', 300);

        if ($request->type_object == 1) {
            list($status, $data) = BillCommissionSettlementQuarter::calculateSettlement($request);
        } else {
            list($status, $data) = BillCommissionSettlementQuarter::calculateSettlementLead($request);
        }
        if (!$status) {
            return $this->responseErrors($data);
        }
        ini_set('max_execution_time', 30);
        return $this->responseSuccess($data);
    }

    public function deny(Request $request, $id)
    {
        $rule = [
            'note' => 'required'
        ];
        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $bill = BillCommissionSettlementQuarter::query()->where('id', $id)->firstOrFail();
        $bill->status = BillCommissionSettlementQuarter::STATUS_CREATING;
        $bill->save();
        // gui thong bao
        $content = "Bạn có một phiếu quyết toán hoa hồng bị từ chối từ " . auth()->user()->fullname;
        $url = route("bill_commission_settlement_quarters.show", $bill->id, false);
        NotificationHelper::sendNotify($bill->created_by, $url, $content);
        return $this->responseSuccess('Thao tác thành công!');

    }


}
