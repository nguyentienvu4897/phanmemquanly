<?php

namespace App\Http\Controllers\Sale;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\LiquidationRecordApproveRequest;
use App\Http\Requests\Sale\LiquidationRecordStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ServiceContract;
use App\Services\Sale\Firm\Contract\FirmContractService;
use App\Services\Sale\LiquidationRecordService;
use App\Services\Sale\PrintLiquidationRecordService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class LiquidationRecordsController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.liquidation_records';
    protected $route = 'liquidationRecord';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = LiquidationRecord::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route(
                        $this->route . '.show',
                        $object->id
                    ) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('contractable', function ($object) {
                if ($object->contractable_type === ServiceContract::class) {
                    $url = route('serviceContract.show', $object->contractable_id, false);
                    return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                } else {
                    return $object->contractable->link;
                }
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y - H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code . ' - ' . $object->employee_create->fullname;
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, LiquidationRecord::STATUSES);
            })
            ->addColumn('customer', function ($object) {
                return $object->contractable->customer->code . ' - ' . $object->contractable->customer->fullname;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route(
                            $this->route . '.edit',
                            $object->id
                        ) . '" title="Chỉnh sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }
                if ($object->canDelete()) {
                    $result = $result . ' <a href="' . route(
                            $this->route . '.delete',
                            $object->id
                        ) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
                $result = $result . '<a href="' . route($this->route . '.print', $object->id) . '" title="In"
                    data-id="' . $object->id . '" class="dropdown-item print-contract"><i class ="fa fa-angle-right"></i>   In</a> ';
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'contractable', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        $record = new LiquidationRecord();
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getTemplateLiquidationRecords())->select([
            'id',
            'template',
            'name'
        ])->get();

        return view($this->view . '.create', compact([
            'record',
            'templates'
        ]));
    }

    /**
     * @param LiquidationRecordStoreRequest $request
     * @return JsonResponse
     */
    public function store(LiquidationRecordStoreRequest $request)
    {
        $data = $request->only([
            'status',
            'contractable_id',
            'contractable_type',
            'contract_code',
            'customer_id',
            'customer_name',
            'identity_card_number',
            'customer_address',
            'customer_mobile',
            'employee_name',
            'department_name',
            'payed_cost',
            'total_amount_processed',
            'total_amount_paid',
            'amount_purchaser_fine',
            'amount_seller_fine',
            'amount_left_to_pay',
            'note',
            'print_template_id',
            'print_template'
        ]);

        $exists = LiquidationRecord::query()
            ->where([
                'contractable_id' => $data['contractable_id'],
                'contractable_type' => $data['contractable_type']
            ])->first();
        if ($exists) {
            return $this->responseErrors("Không thể tạo biên bản thanh lý cho hợp đồng này");
        }

        $record = new LiquidationRecord();
        DB::beginTransaction();
        try {
            $record->fill($data);
            $record->code = LiquidationRecord::generateCode();
            $record->save();

            if ($record->status == LiquidationRecord::CHO_DUYET) {
                $record->sendApprove();
            }
            DB::commit();
            return $this->responseSuccess($record);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = LiquidationRecord::query()->findOrFail($id);
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getTemplateLiquidationRecords())->select([
            'id',
            'template',
            'name'
        ])->get();

        if (!$object->canEdit()) {
            return view('not_found');
        }

        $data = $object->toArray();

        return view($this->view . '.edit', compact(['data', 'templates']));
    }

    /**
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(LiquidationRecordStoreRequest $request, $id)
    {
        $record = LiquidationRecord::query()->findOrFail($id);
        if (!$record->canEdit()) {
            return view('not_found');
        }

        $data = $request->only([
            'status',
            'contractable_id',
            'contractable_type',
            'contract_code',
            'customer_id',
            'customer_name',
            'identity_card_number',
            'customer_address',
            'customer_mobile',
            'employee_name',
            'department_name',
            'payed_cost',
            'total_amount_processed',
            'total_amount_paid',
            'amount_purchaser_fine',
            'amount_seller_fine',
            'amount_left_to_pay',
            'note',
            'print_template_id',
            'print_template'
        ]);

        $exists = LiquidationRecord::query()
            ->where([
                'contractable_id' => $data['contractable_id'],
                'contractable_type' => $data['contractable_type']
            ])->first();
        if ($exists && $exists->id !== $record->id) {
            return $this->responseErrors("Không thể tạo biên bản thanh lý cho hợp đồng này");
        }

        DB::beginTransaction();
        try {
            $record->fill($data);
            $record->save();

            if ($record->status == LiquidationRecord::CHO_DUYET) {
                $record->sendApprove();
            }
            DB::commit();
            return $this->responseSuccess($record);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = LiquidationRecord::query()
            ->with([
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.work',
            ])
            ->findOrFail($id);
        $data = $object->toArray();
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getTemplateLiquidationRecords())->select([
            'id',
            'template',
            'name'
        ])->get();

        return view($this->view . '.show', compact(['data', 'templates']));
    }

    /**
     * @param LiquidationRecordApproveRequest $request
     * @param $id
     * @return JsonResponse
     * @throws Exception
     */
    public function approve(LiquidationRecordApproveRequest $request, $id)
    {
        $record = LiquidationRecord::query()->findOrFail($id);
        DB::beginTransaction();
        try {
            $record->status = $request->status;
            $record->approved_comment = $request->comment;
            $record->approver_id = Auth::id();
            $record->approved_time = Carbon::now();
            $record->save();

            if ($record->status == LiquidationRecord::TU_CHOI) {
                $content = "Biên bản thanh lý hợp đồng của bạn không được duyệt.";

            } else {
                $content = "Biên bản thanh lý hợp đồng của bạn đã được duyệt ";
                $data = $record->getDataCreateDept();
                if (count($data)) {
                    AccountDetail::saveAccountDetail($data, $record->id, LiquidationRecord::class,
                        $record->contractable_id, $record->contractable_type);
                }
                $record->contractable->markLiquidationRecord();
            }
            $url = route($this->route . ".show", $record->id, false);
            NotificationHelper::sendNotify($record->employee_create, $url, $content);

            DB::commit();
            return $this->responseSuccess($record);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = LiquidationRecord::query()->findOrFail($id);
        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->route . '.index')->with($message);
        }

        DB::beginTransaction();

        try {
            $object->delete();
            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "error"
            );
            Log::error($e);
        }

        return redirect()->route($this->route . '.index')->with($message);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function print($id)
    {
        $object = LiquidationRecord::query()->findOrFail($id);

        $template = (new PrintLiquidationRecordService($object))->getPrintTemplate();

        return view('print', compact('template'));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getDataForLiquidationRecord(Request $request)
    {
        $contractable_id = $request->get('contractable_id');
        $contractable_type = $request->get('contractable_type');
        if ($contractable_id && $contractable_type) {
            if ($contractable_type === FirmContract::class) {
                list ($status, $data) = FirmContractService::canCreateLiquidationRecord($contractable_id);
            } else {
                list ($status, $data) = LiquidationRecordService::canCreateLiquidationRecord($contractable_id,
                    $contractable_type);
            }
            if (!$status) {
                return $this->responseErrors($data);
            }
            $data = LiquidationRecordService::getDataForLiquidationRecord($data, get_class($data));
            return $this->responseSuccess($data);
        }
    }
}
