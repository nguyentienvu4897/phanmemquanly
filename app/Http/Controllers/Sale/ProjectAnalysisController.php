<?php

namespace App\Http\Controllers\Sale;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectAnalysis\ProjectAnalysisStoreRequest;
use App\Http\Requests\Sale\SupportAccountingChangeApproverRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ProjectAnalysis\ProjectAnalysis;
use App\Model\Sale\ProjectAnalysis\ProjectAnalysis as ThisModel;
use App\Model\Sale\ProjectQuotation;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\SupportAccountingService;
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

class ProjectAnalysisController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.project_analysis';
    protected $route = 'ProjectAnalysis';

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
     * @throws Exception
     */
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route(
                        $this->route . '.show',
                        $object->id
                    ) . '" title="Xem">' . $object->code . '</a></div>';
            })
            ->editColumn('project_quotation_id', function ($object) {
                return '<div><a href="' . route(
                        'ProjectQuotation.show',
                        $object->project_quotation_id
                    ) . '" title="Xem báo giá">' . $object->project_quotation->code . '</a></div>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y - H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canDelete()) {
                    $result .= ' <a href="' . route($this->route . '.edit', $object->id) . '" title="Xóa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa phân tích giá</a>';
                }
                if ($object->canDelete()) {
                    $result .= ' <a href="' . route($this->route . '.delete', $object->id ) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa phân tích giá</a>';
                }
                $result .= '<a href="' . route($this->route . '.print', $object->id) . '?type=normal" title="In thường" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In thường</a> ';
                $result .= '<a href="' . route($this->route . '.print', $object->id) . '?type=detail" title="In chi tiết" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In chi tiết</a> ';

                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'project_quotation_id', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        return view($this->view . '.create', compact([]));
    }

    /**
     * @param ProjectAnalysisStoreRequest $request
     * @return JsonResponse
     */
    public function store(ProjectAnalysisStoreRequest $request)
    {
        $storeValues = $request->only([
            'project_quotation_id',
            'pre_payment',
            'supplier_name',
            'status',
            'approver_id'
        ]);

        DB::beginTransaction();
        try {
            $project_quotation = ProjectQuotation::query()->where('id',
                $storeValues['project_quotation_id'])->firstOrFail();
            if (!$project_quotation->canCreateAnalysis()) {
                return $this->responseErrors('Báo giá đã chọn không hợp lệ');
            }

            $project_quotation_ = clone $project_quotation;
            $project_quotation_->costs = $project_quotation_->costs->merge($project_quotation_->revenue_costs);
            $is_accept = $request->status == ThisModel::DA_DUYET;
            $support_accounting = SupportAccountingService::calculate($project_quotation_, ProjectQuotation::class,
                $request, $is_accept);

            $project_analysis = new ThisModel();
            $project_analysis->fill($storeValues);
            $project_analysis->support_accounting_id = $support_accounting->id;
            $project_analysis->status = $project_analysis->status ?: ThisModel::CHO_DUYET;
            $project_analysis->generateCode();
            $project_analysis->save();

            $tabs = $request->get('tabs');
            $project_analysis->syncDataFromProjectQuotation($tabs);

            if ($project_analysis->status == ThisModel::CHO_DUYET) {
                $project_quotation->sendApproveValid();
                $content = "Bạn có một phân tích giá dự án " . $project_analysis->code . " đang chờ duyệt";
                if ($project_analysis->approver_id) {
                    ContractApproveHistoryService::saveLogApprove($project_analysis->id, ProjectAnalysis::class, '', ContractApproveHistory::CHUYEN_DUYET, $project_analysis->approver_id);
                    NotificationHelper::sendNotify($project_analysis->approver_id,
                        route("ProjectAnalysis.show", $project_analysis->id), $content);
                }
            } elseif ($project_analysis->status == ThisModel::DA_DUYET) {
                $project_quotation->approveValid();
            }

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = ThisModel::query()
            ->where('id', $id)
            ->firstOrFail();
        $data = ThisModel::getDataForShow($object->id);
        $project_quotation = $data['project_quotation'];
        $object->project_quotation->costs = $object->project_quotation->costs->merge($object->project_quotation->revenue_costs);
        $support_accounting = SupportAccountingService::getAccountingInfo($object->project_quotation,
            ProjectQuotation::class);
        if ($object->status == ThisModel::DA_DUYET) {
            $support_accounting['status'] = 1;
        }
        $support_accounting['cost_price'] = $object->project_quotation->cost_price;
        $support_accounting['vat_cost_price'] = $object->project_quotation->vat_cost_price;
        if ($object->status == ThisModel::DA_DUYET) {
            $support_accounting['department_request'] = $support_accounting['department_approved'];
        }
        $accounting_data_json = json_decode($object->accounting_data_json, true);
        $object->getLogApproves($object->id, ThisModel::class);
        $data['log_approves'] = $object->log_approves;
        return view($this->view . '.show',
            compact(['object', 'data', 'project_quotation', 'support_accounting', 'accounting_data_json']));
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = ThisModel::query()
            ->where('id', $id)
            ->firstOrFail();
        $data = ThisModel::getDataForShow($object->id);
        $project_quotation = $data['project_quotation'];
        $object->project_quotation->costs = $object->project_quotation->costs->merge($object->project_quotation->revenue_costs);
        $support_accounting = SupportAccountingService::getAccountingInfo($object->project_quotation,
            ProjectQuotation::class);
        if ($object->status == ThisModel::DA_DUYET) {
            $support_accounting['status'] = 1;
        }
        $support_accounting['cost_price'] = $object->project_quotation->cost_price;
        $support_accounting['vat_cost_price'] = $object->project_quotation->vat_cost_price;
        if ($object->status == ThisModel::DA_DUYET) {
            $support_accounting['department_request'] = $support_accounting['department_approved'];
        }
        $accounting_data_json = json_decode($object->accounting_data_json, true);
        return view($this->view . '.edit',
            compact(['object', 'data', 'project_quotation', 'support_accounting', 'accounting_data_json']));
    }

    /**
     * @param SupportAccountingChangeApproverRequest $request
     * @param $id
     * @return mixed
     */
    public function update(Request $request, $id)
    {
        $object = ThisModel::query()->where('id', $id)->firstOrFail();
        DB::beginTransaction();
        try {
            $project_quotation = $object->project_quotation;
            $project_quotation_ = clone $project_quotation;
            $project_quotation_->costs = $project_quotation_->costs->merge($project_quotation_->revenue_costs);
            SupportAccountingService::calculate($project_quotation_, ProjectQuotation::class, $request);
            if ($object->approver_id) {
                $content = "Bạn có một phân tích giá dự án " . $object->code . " đang chờ duyệt";
                NotificationHelper::sendNotify($object->approver_id, route("ProjectAnalysis.show", $object->id),
                    $content);
            }
            $object->status = ThisModel::CHO_DUYET;
            $object->save();

            $project_quotation->sendApproveValid();

            DB::commit();
            return $this->responseSuccess('Lưu và gửi duyệt thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param SupportAccountingChangeApproverRequest $request
     * @param $id
     * @return mixed
     */
    public function changeValidApprover(Request $request, $id)
    {
        $object = ThisModel::query()->where('id', $id)->firstOrFail();
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền chuyển duyệt phân tích giá này!');
        }

        DB::beginTransaction();
        try {
            $project_quotation = $object->project_quotation;
            $project_quotation_ = clone $project_quotation;
            $project_quotation_->costs = $project_quotation_->costs->merge($project_quotation_->revenue_costs);
            SupportAccountingService::calculate($project_quotation_, ProjectQuotation::class, $request);

            $object->status = ThisModel::CHO_DUYET;
            $object->approver_id = $request->approver_id;
            $object->save();

            ContractApproveHistoryService::saveLogApprove($object->id, ProjectAnalysis::class, '', ContractApproveHistory::CHUYEN_DUYET, $object->approver_id);

            $content = "Bạn có một phân tích giá dự án " . $object->code . " đang chờ duyệt";
            NotificationHelper::sendNotify($object->approver_id, route("ProjectAnalysis.show", $object->id), $content);

            DB::commit();
            return $this->responseSuccess('Chuyển duyệt thành công!');
        } catch (\League\Flysystem\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function approve(Request $request, $id)
    {
        $object = ThisModel::query()->where('id', $id)->firstOrFail();
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền chuyển duyệt phân tích giá này!');
        }

        DB::beginTransaction();
        try {
            if ($request->status == ProjectAnalysis::DA_DUYET) {
                $project_quotation = $object->project_quotation;
                $project_quotation_ = clone $project_quotation;
                $project_quotation_->costs = $project_quotation_->costs->merge($project_quotation_->revenue_costs);
                SupportAccountingService::calculate($project_quotation_, ProjectQuotation::class, $request, true);
                $object->status = ProjectAnalysis::DA_DUYET;

                $content = "Phân tích giá dự án " . $object->code . " đã được duyệt";
                $object->project_quotation->approveValid();
                ContractApproveHistoryService::saveLogApprove($object->id, ProjectAnalysis::class, '', ContractApproveHistory::DUYET, $object->approver_id);
            } else {
                $content = "Phân tích giá dự án " . $object->code . " đã không được duyệt.";
                $object->status = ProjectAnalysis::TU_CHOI;
                $object->project_quotation->rejectValid('');
                ContractApproveHistoryService::saveLogApprove($object->id, ProjectAnalysis::class, $request->comment, ContractApproveHistory::KHONG_DUYET, $object->approver_id);
            }

            $object->approver_id = auth()->id();
            $object->save();
            NotificationHelper::sendNotify($object->created_by, route("ProjectAnalysis.show", $object->id), $content);
            DB::commit();
            return $this->responseSuccess('Chuyển duyệt thành công!');
        } catch (\League\Flysystem\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function print($id, Request $request)
    {
        $project_analysis = ThisModel::query()->with(['project_quotation'])->where('id', $id)->firstOrFail();

        $type = $request->get('type');

        if (!$project_analysis->canView()) {
            return view('not_found');
        }

        if ($type === 'detail') {
            $template = ReportTemplate::query()->where('id',
                ReportTemplate::PHAN_TICH_HD_DU_AN_CHI_TIET)->firstOrFail();
        } else {
            $template = ReportTemplate::query()->where('id', ReportTemplate::PHAN_TICH_HD_DU_AN)->firstOrFail();
        }
        $template = fillReport($template->template, ThisModel::printData($project_analysis, $type));

        $template = clearNull($template);

        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->route . '.index')->with($message);
        }

        DB::beginTransaction();

        try {
            $object->removeFromDB();
            $message = array(
                "message" => "Xóa phân tích giá thành công!",
                "alert-type" => "success"
            );
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "error"
            );
            Log::error($e);
        }

        return redirect()->route($this->route . '.index')->with($message);
    }
}
