<?php

namespace App\Http\Controllers\Accounting;

use App\Contract;
use App\ExcelExports\BillCommissionSettlementMonthsExcel;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\BillCommissionSettlementMonthStoreRequest;
use App\Http\Requests\Accounting\CalculateSettlementRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementMonth;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\LiquidationContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Supplier;
use App\Services\Accounting\PrintBillCommissionSettlementMonth;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use phpDocumentor\Reflection\Types\Collection;
use Yajra\DataTables\DataTables;
use App\Helpers\NotificationHelper;
use App\Http\Requests\Accounting\CalculateSettlementMonthRequest;
use App\Jobs\SaveCommissionSettlementMonth;
use App\Services\Accounting\BillCommissionSettlementMonthService;

class BillCommissionSettlementMonthsController extends Controller
{
    use ResponseTrait;

    protected $view = 'accounting.bill_commission_settlement_months';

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
        $bill_commission_settlement_month = BillCommissionSettlementMonth::searchByFilter($request);

        return Datatables::of($bill_commission_settlement_month)
            ->editColumn('department_name', function ($object) {
                return $object->department_settlement->name ?? '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('bill_commission_settlement_months.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BillCommissionSettlementMonth::STATUSES);
            })
            ->editColumn('date_to', function ($object) {
                return Carbon::parse($object->date_to)->format("d/m/Y");;
            })

            ->editColumn('date_accounting', function ($object) {
                return Carbon::parse($object->date_accounting)->format("d/m/Y");;
            })

            ->editColumn('sum_commission_month', function ($object) {
                return number_format($object->sum_commission_month, 2);
            })

            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('bill_commission_settlement_months.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa</a>';
                }

                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('bill_commission_settlement_months.delete',
                            $object->id) . '" class="dropdown-item delete" title="Xóa">  Xóa</a>';
                }

                $html = $html. ' <a href="' . route('bill_commission_settlement_months.print', $object->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In</a>';
                $html = $html. ' <a href="' . route('bill_commission_settlement_months.export', $object->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất excel</a>';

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
        $data = BillCommissionSettlementMonth::getDataForEdit($id);
        return view($this->view . '.show', compact('data'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        if (!auth()->user()->can('Tạo quyết toán hoa hồng tháng')) return view('not_found');

        return view($this->view . '.create');
    }

    /**
     * @param BillCommissionSettlementMonthStoreRequest $request
     * @return JsonResponse
     */
    public function store(BillCommissionSettlementMonthStoreRequest $request)
    {
        $message = 'Tạo quyết toán hoa hồng tháng thành công!';
        DB::beginTransaction();
         try {
            list($status, $mess) = $this->validateRequest($request);
            if (!$status) {
                return $this->responseErrors($mess);
            }

            $data = $request->all();
            unset($data['attachments']);
            /** @var BillCommissionSettlementMonth $bill_commission_settlement_month */
            $bill_commission_settlement_month = BillCommissionSettlementMonth::create(array_merge([
                'code' => BillCommissionSettlementMonth::generateCode()
            ], $data));
            $bill_commission_settlement_month->syncEmployees($request);
            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$bill_commission_settlement_month->attachments];
                foreach($request->file('attachments') as  $file) {
                    $result = $s3Client->putFile($file, 'bill_commission_settlement_month');
                    if ($result) array_push($attachments, $result);
                }
                $bill_commission_settlement_month->attachments = join(', ', $attachments);
            }
            $bill_commission_settlement_month->save();

            if ($bill_commission_settlement_month->status == BillCommissionSettlementMonth::STATUS_CREATED) {
                SaveCommissionSettlementMonth::dispatch($bill_commission_settlement_month);
            }
             DB::commit();
             return $this->responseSuccess([], $message);
         } catch (Exception $e) {
             Log::error($e);
             DB::rollBack();
             return $this->responseErrors('Thêm quyết toán hoa hồng tháng thất bại!');
         }
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(Request $request, $id)
    {
        $data = BillCommissionSettlementMonth::getDataForEdit($id);

        return view($this->view . '.edit', compact('data'));
    }

    /**
     * @param BillCommissionSettlementMonthStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(BillCommissionSettlementMonthStoreRequest $request, $id)
    {
        $message = 'Cập nhật quyết toán hoa hồng tháng thành công!';
        DB::beginTransaction();
        try {
            list($status, $mess) = $this->validateRequest($request);
            if (!$status) {
                return $this->responseErrors($mess);
            }
            $data = $request->all();
            unset($data['attachments']);
            /** @var BillCommissionSettlementMonth $bill_commission_settlement_month */
            $bill_commission_settlement_month = BillCommissionSettlementMonth::query()->where('id', $id)->first();

            $bill_commission_settlement_month->syncEmployees($request);
            $bill_commission_settlement_month->update($data);


            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$bill_commission_settlement_month->attachments];
                foreach($request->file('attachments') as $index => $file) {
                    $result = $s3Client->putFile($file, 'bill_commission_settlement_month');
                    if ($result) array_push($attachments, $result);
                }
                $bill_commission_settlement_month->attachments = join(', ', $attachments);
            }
            $bill_commission_settlement_month->save();

            if ($bill_commission_settlement_month->status == BillCommissionSettlementMonth::STATUS_CREATED) {
                SaveCommissionSettlementMonth::dispatch($bill_commission_settlement_month);
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật quyết toán hoa hồng tháng thất bại!');
        }
    }

    public function validateRequest($request)
    {
        $status = true;
        $message = '';
        $request_date_to = $request->date_to;
        $date_accounting = $request->date_accounting;
        $now = Carbon::now()->format('Y-m-d');

        if ($date_accounting < $request_date_to) {
            $status = false;
            $message = 'Ngày hạch toán không được nhỏ hơn ngày đến '.$request->date_to;
        }

        if ($request_date_to > $now) {
            $status = false;
            $message = 'Ngày đến không được chọn ngày tương lai';
        }

        // check đã quuyết toán trong khoảng thời gian được chọn
        $last_settlement = BillCommissionSettlementMonth::query()->where('department_settlement_id', $request->department_settlement_id)
        ->orderBy('id', 'desc')->first();
        if ($last_settlement && $request_date_to <= Carbon::parse($last_settlement->date_to)->format('Y-m-d')) {
            $status = false;
            $message = 'Ngày đến không được chọn trong khoảng thời gian đã được quyết toán';
        }

        if ($request->employees && count(json_decode($request->employees, true)) == 0) {
            $status = false;
            $message = 'Không có dữ liệu quyết toán';
        }

        return [$status, $message];
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        BillCommissionSettlementMonth::query()->where('id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Xóa quyết toán hoa hồng tháng thành công!',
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
    public function calculateSettlement(CalculateSettlementMonthRequest $request)
    {
        $service = new BillCommissionSettlementMonthService();

        $result = $service->getDataSettlement($request);

        return $this->responseSuccess($result);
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
        $bill = BillCommissionSettlementMonth::query()->where('id', $id)->firstOrFail();
        $bill->status = BillCommissionSettlementMonth::STATUS_CREATING;
        $bill->save();
        // gui thong bao
        $content = "Bạn có một phiếu quyết toán hoa hồng bị từ chối từ " . auth()->user()->fullname;
        $url = route("bill_commission_settlement_months.show", $bill->id, false);
        NotificationHelper::sendNotify($bill->created_by, $url, $content);
        return $this->responseSuccess('Thao tác thành công!');

    }

    public function print(Request $request, $id) {
        $data = BillCommissionSettlementMonth::getDataForEdit($id);

        $printService = new PrintBillCommissionSettlementMonth($data);
        $department = Department::query()->find($data['department_settlement_id']);
        $part = Part::query()->find($data['part_settlement_id']);

        $result['SO_PHIEU'] = $data['code'];
        $result['DEN_NGAY'] = Carbon::parse($data->date_to)->format('d/m/Y');
        $result['NGAY_HACH_TOAN'] = Carbon::parse($data->date_accounting)->format('d/m/Y');
        $result['PHONG_BAN'] = $department->name ?? '';
        $result['BO_PHAN'] = $part->name ?? '';
        $result['GHI_CHU'] = $data['note'];
        $result['CHI_TIET'] = $printService->getData4Print();
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_QUYET_TOAN_HOA_HONG_THANG)->firstOrFail();

        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function export(Request $request, $id)
    {
        $data = BillCommissionSettlementMonth::getDataForEdit($id);

        $printService = new PrintBillCommissionSettlementMonth($data);
        $department = Department::query()->find($data['department_settlement_id']);
        $part = Part::query()->find($data['part_settlement_id']);

        $result['SO_PHIEU'] = $data['code'];
        $result['DEN_NGAY'] = Carbon::parse($data->date_to)->format('d/m/Y');
        $result['NGAY_HACH_TOAN'] = Carbon::parse($data->date_accounting)->format('d/m/Y');
        $result['PHONG_BAN'] = $department->name ?? '';
        $result['BO_PHAN'] = $part->name ?? '';
        $result['GHI_CHU'] = $data['note'];
        list($result['CHI_TIET'], $countRows) = $printService->getData4Excel();

        return (new BillCommissionSettlementMonthsExcel())
            ->forData($result, $countRows)
            ->download('chi_tiet_quyet_toan_hoa_hong_thang.xlsx');
    }
}
