<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairContractStoreRequest;
use App\Http\Requests\WarrantyRepairServiceContractStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Requests\WrAssignTaskStoreRequest;
use App\Http\Requests\WrImportResultRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\Serial;
use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrAssignTaskAssemble;
use App\Model\Customers\WrAssignTaskExecutor;
use App\Model\Customers\WrAssignTaskExtendProduct;
use App\Model\Customers\WrImportResult;
use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrImportResultCost;
use App\Model\Customers\WrImportResultExecutor;
use App\Model\Customers\WrImportResultItem;
use App\Model\Customers\WrImportResultProduct;
use App\Model\Customers\WrImportResultProductDeviceError;
use App\Model\Customers\WrImportResultService;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Product\Unit;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Product;
use Aws\Result;
use Illuminate\Support\Facades\Log;
use \stdClass;
use Response;
use Validator;

class WrImportResultsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_repair_import_results';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact(['type']));
    }


    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = WrImportResult::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('WrImportResults.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('assign_task_code', function ($object) {
                return '<a href="' . route('WrAssignTasks.show', $object->wr_assign_task_id) . '" title="Xem" target="_blank">' . $object->wr_assign_task_code . '</a>';
            })
            ->editColumn('wr_contract_code', function ($object) {
                if ($object->wr_assign_task->wr_service_contract_id) {
                    if($object->wr_assign_task->wr_service_contract->type == 1) {
                        return '<a href="' . route('WarrantyRepairContracts.show', $object->wr_assign_task->wr_service_contract_id) . '" title="Xem">' . $object->wr_assign_task->wr_service_contract->code . '</a>';
                    } else if ($object->wr_assign_task->wr_service_contract->type == 2) {
                        return '<a href="' . route('WrWarrantys.show', $object->wr_assign_task->wr_service_contract_id) . '" title="Xem">' . $object->wr_assign_task->wr_service_contract->code . '</a>';
                    } else if ($object->wr_assign_task->wr_service_contract->type == 3) {
                        return '<a href="' . route('WarrantyRepairContractAdditionAnnex.show', $object->wr_assign_task->wr_service_contract_id) . '" title="Xem">' . $object->wr_assign_task->wr_service_contract->code . '</a>';
                    } else if ($object->wr_assign_task->wr_service_contract->type == 4) {
                        return '<a href="' . route('WarrantyRepairContractAnnex.show', $object->wr_assign_task->wr_service_contract_id) . '" title="Xem">' . $object->wr_assign_task->wr_service_contract->code . '</a>';
                    }
                }
                return '';
            })
            ->editColumn('request_code', function ($object) {
                if ($object->wr_assign_task->assembly_request_id) {
                    return '<a href="' . route('assemblyRequest.show', $object->wr_assign_task->assembly_request_id) . '" title="Xem" target="_blank">' . $object->wr_assign_task->assembly_request->code . '</a>';
                } else if ($object->wr_assign_task->assign_other_request_id) {
                    return '<a href="' . route('assignOtherRequest.show', $object->wr_assign_task->assign_other_request_id) . '" title="Xem" target="_blank">' . $object->wr_assign_task->assign_other_request->code . '</a>';
                }
                return '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, WrImportResult::STATUSES);
            })
            ->editColumn('customer', function ($object) {
                return $object->customer_code . '-' . $object->customer_name;
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname ?? '';
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('WrImportResults.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('WrImportResults.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                if ($object->canApproveResult()) {
                    $result = $result . ' <a href="' . route('WrApproveResults.create') . '?wr_import_result_id='.$object->id.'" title="Duyệt kết quả" class="dropdown-item"><i class ="fa fa-angle-right"></i>  Duyệt kết quả</a>';
                    $result = $result . ' <a href="javascript:void(0);" data-href="' . route('WrImportResults.reject', $object->id) . '" title="Không duyệt kết quả" class="dropdown-item un-approve"><i class ="fa fa-angle-right"></i>   Không duyệt kết quả</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })

            ->rawColumns(['code', 'status', 'action', 'assign_task_code', 'wr_contract_code', 'request_code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $wr_assign_task = WrAssignTask::getForDataImportResult($request->wr_assign_task_id);
        return view($this->view . '.create', compact(['wr_assign_task']));
    }

    /**
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function store(WrImportResultRequest $request)
    {
        if (WrImportResult::where('wr_assign_task_id', $request->wr_assign_task_id)->exists()) {
            return $this->responseErrors('Phiếu nhập kết quả đã tồn tại');
        }
        if (!empty($request->product_assembly)) {
            $json = new stdClass();
            list($status, $data) = $this->hasProductExport($request);
            if (!$status) {
                $json->success = false;
                $json->type = 'check_product_export';
                $json->data = $data;
                return Response::json($json);
            }
        }
        $storeData = $request->only([
            'wr_assign_task_id',
            'wr_assign_task_code',
            'customer_id',
            'customer_name',
            'customer_code',
            'sw_note',
            'sr_note',
            'status',
        ]);

        DB::beginTransaction();
        try {
            $object = new WrImportResult();
            $object->fill($storeData);
            $object->save();

            $object->generateCode();

            if (!empty($request->product_warrantys)) {
                $object->syncProduct($request->product_warrantys, 1);
            }
            if (!empty($request->product_repairs)) {
                $object->syncProduct($request->product_repairs, 2);
            }
            if (!empty($request->product_assembly)) {
                $object->syncProduct($request->product_assembly, 3);
            }
            if ($request->item_warrantys) {
                $object->syncItem($request->item_warrantys, 1);
            }
            if ($request->item_repairs) {
                $object->syncItem($request->item_repairs, 2);
            }
            if ($request->item_extends) {
                $object->syncItem($request->item_extends, 3);
            }
            if ($request->service_warrantys) {
                $object->syncService($request->service_warrantys, 1);
            }
            if ($request->service_repairs) {
                $object->syncService($request->service_repairs, 2);
            }
            if ($request->costs) {
                $object->syncCost($request->costs);
            }
            if ($request->revenue_costs) {
                $object->syncRevenueCost($request->revenue_costs);
            }
            if ($request->works) {
                $object->syncWork($request->works);
            }
            if ($request->executors) {
                $object->syncExecutor($request->executors);
            }
            if ($request->wr_assign_task_timesheet) {
                $object->syncTimesheet($request->wr_assign_task_timesheet);
            }

            if ($object->status == WrImportResult::DANG_TAO) {
                $wr_assign_task = $object->wr_assign_task;
                $wr_assign_task->status = WrAssignTask::DANG_NHAP_KET_QUA;
                $wr_assign_task->save();
            }

            if ($object->status == WrImportResult::CHO_DUYET_KET_QUA) {
                $wr_assign_task = $object->wr_assign_task;
                $wr_assign_task->status = WrAssignTask::DA_NHAP_KET_QUA;
                $wr_assign_task->save();

                $url = route('WrApproveResults.create', false).'?wr_import_result_id='. $object->id;
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu nhập kết quả', $url, 'Bạn có 1 phiếu kết quả giao việc cần duyệt');
            }

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = json_decode($object->attachments, true);
                foreach ($request->attachments as $key => $attachment) {
                    foreach ($attachment as $index => $file) {
                        $result = $s3Client->putFile($file, 'wr_import_results');
                        if ($result) {
                            if (isset($attachments[$key])) {
                                array_push($attachments[$key], $result);
                            } else {
                                $attachments[$key][] = $result;
                            }
                        };
                    }
                }
                $object->attachments = json_encode($attachments);
                $object->save();
            }


            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = WrImportResult::getForShow($id);
        $wr_assign_task = WrAssignTask::getForShow($object->wr_assign_task_id);
        return view($this->view . '.show', compact('object', 'wr_assign_task'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = WrImportResult::getForEdit($id);
        $wr_assign_task = WrAssignTask::getForShow($object->wr_assign_task_id);
        foreach ($object->product_repairs as $product) {
            if (isset($product->device_error_id)) {
                $item = WrAssignTaskProduct::where('wr_assign_task_id', $wr_assign_task->id)
                    ->where('product_id', $product->product_id)
                    ->where('device_error_id', $product->device_error_id)
                    ->where('serial_old', $product->serial_old)
                    ->where('handle_type', 1)
                    ->first();
                if ($item) {
                    $product->rate_effort = $item->rate_effort;
                }
            } else {
                $item = WrAssignTaskExtendProduct::with('services')->where('wr_assign_task_id', $wr_assign_task->id)
                    ->where('product_id', $product->product_id)
                    ->where('serial_old', $product->serial_old)
                    ->first();
                if ($item) {
                    $rate_effort = $item->services->reduce(function($acc, $cur) {
                            return $acc + ($cur->qty ? ($cur->rate_effort || 0) : 0);
                        }, 0);
                    $product->rate_effort = $rate_effort;
                }
            }
        }
        foreach ($object->product_warrantys as $product) {
            $item = WrAssignTaskProduct::where('wr_assign_task_id', $wr_assign_task->id)
                    ->where('product_id', $product->product_id)
                    ->where('device_error_id', $product->device_error_id)
                    ->where('serial_old', $product->serial_old)
                    ->where('handle_type', 0)
                    ->first();
                if ($item) {
                    $product->rate_effort = $item->rate_effort;
                }
        }
        foreach ($object->product_assembly as $product) {
            $item = WrAssignTaskAssemble::where('wr_assign_task_id', $wr_assign_task->id)
                ->where('product_id', $product->product_id)
                ->first();
            if ($item) {
                $product->rate_effort = $item->rate_effort;
                $product->exportable_id = $item->exportable_id;
                $product->exportable_code = $item->exportable_code;
                $product->exportable_type = $item->exportable_type;
            }
        }
        $wr_assign_task_works = $wr_assign_task->work_p3->pluck('work_name')->toArray();
        foreach ($object->works as $work) {
            if (!in_array($work->work_name, $wr_assign_task_works)) {
                $work->new = true;
            }
        }
        if (!$object->canEdit()) {
            return view('not_found');
        }
        return view($this->view . '.edit', compact('object', 'wr_assign_task'));
    }

    /**
     * @param $id
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function update(WrImportResultRequest $request, $id)
    {
        
        if (WrImportResult::where('wr_assign_task_id', $request->wr_assign_task_id)->where('id', '!=', $id)->exists()) {
            return $this->responseErrors('Phiếu nhập kết quả đã tồn tại');
        }
        if (!empty($request->product_assembly)) {
            $json = new stdClass();
            list($status, $data) = $this->hasProductExport($request);
            if (!$status) {
                $json->success = false;
                $json->type = 'check_product_export';
                $json->data = $data;
                return Response::json($json);
            }
        }
        $object = WrImportResult::findOrFail($id);

        $storeData = $request->only([
            'wr_assign_task_id',
            'wr_assign_task_code',
            'customer_id',
            'customer_name',
            'customer_code',
            'sw_note',
            'sr_note',
            'status',
        ]);

        DB::beginTransaction();
        try {
            $object->fill($storeData);
            $object->save();

            if (!empty($request->product_warrantys)) {
                $object->syncProduct($request->product_warrantys, 1);
            }
            if (!empty($request->product_repairs)) {
                $object->syncProduct($request->product_repairs, 2);
            }
            if (!empty($request->product_assembly)) {
                $object->syncProduct($request->product_assembly, 3);
            }
            if ($request->item_warrantys) {
                $object->syncItem($request->item_warrantys, 1);
            }
            if ($request->item_repairs) {
                $object->syncItem($request->item_repairs, 2);
            }
            if ($request->item_extends) {
                $object->syncItem($request->item_extends, 3);
            }
            if ($request->service_warrantys) {
                $object->syncService($request->service_warrantys, 1);
            }
            if ($request->service_repairs) {
                $object->syncService($request->service_repairs, 2);
            }
            if ($request->costs) {
                $object->syncCost($request->costs);
            }
            if ($request->revenue_costs) {
                $object->syncRevenueCost($request->revenue_costs);
            }
            if ($request->works) {
                $object->syncWork($request->works);
            }
            if ($request->executors) {
                $object->syncExecutor($request->executors);
            }
            if ($request->wr_assign_task_timesheet) {
                $object->syncTimesheet($request->wr_assign_task_timesheet);
            }

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = json_decode($object->attachments, true);
                foreach ($request->attachments as $key => $attachment) {
                    foreach ($attachment as $index => $file) {
                        $result = $s3Client->putFile($file, 'wr_import_results');
                        if ($result) {
                            if (isset($attachments[$key])) {
                                array_push($attachments[$key], $result);
                            } else {
                                $attachments[$key][] = $result;
                            }
                        };
                    }
                }
                $object->attachments = json_encode($attachments);
                $object->save();
            }

            if ($object->status == WrImportResult::DANG_TAO) {
                $wr_assign_task = $object->wr_assign_task;
                $wr_assign_task->status = WrAssignTask::DANG_NHAP_KET_QUA;
                $wr_assign_task->save();
            }

            if ($object->status == WrImportResult::CHO_DUYET_KET_QUA) {
                $wr_assign_task = $object->wr_assign_task;
                $wr_assign_task->status = WrAssignTask::DA_NHAP_KET_QUA;
                $wr_assign_task->save();

                $url = route('WrApproveResults.create', false).'?wr_import_result_id='. $object->id;
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu nhập kết quả', $url, 'Bạn có 1 phiếu kết quả giao việc cần duyệt');
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $object = WrImportResult::findOrFail($id);
        if ($object->canEdit()) {
            WrImportResultItem::where('wr_import_result_id', $object->id)->delete();
            WrImportResultProduct::where('wr_import_result_id', $object->id)->delete();
            WrImportResultService::where('wr_import_result_id', $object->id)->delete();
            WrImportResultProductDeviceError::where('wr_import_result_id', $object->id)->delete();
            $object->costs()->delete();
            $object->executors()->delete();
            $object->works()->delete();
            $object->delete();

            $wr_assign_task = $object->wr_assign_task;
            $wr_assign_task->status = WrAssignTask::DANG_GIAO;
            $wr_assign_task->save();
        }
        return redirect()->route('WrImportResults.index');
    }

    public function reject(Request $request, $id) {
        DB::beginTransaction();
        try {
            $rule = [
                'approve_comment' => 'required'
            ];

            $validate = Validator::make(
                $request->all(),
                $rule
            );

            if ($validate->fails()) {
                return $this->responseErrors('Thao tác thất bại!', $validate->errors());
            }

            /** @var WrImportResult $wr_import_result */
            $wr_import_result = WrImportResult::query()->findOrFail($id);
            if (!$wr_import_result->canApproveResult()) {
                return $this->responseErrors('Không có quyền!');
            }
            $wr_import_result->status = WrImportResult::KHONG_DUYET;
            $wr_import_result->approve_comment = $request->approve_comment;
            $wr_import_result->save();

            $url = route('WrImportResults.show', $wr_import_result->id, false);
            NotificationHelper::sendNotify($wr_import_result->created_by, $url, auth()->user()->fullname. ' vừa không duyệt phiếu nhập kết quả của bạn!');

            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }

    }

    public function apiShow($id)
    {
        $object = WrImportResult::getForEdit($id);
        $wr_assign_task = WrAssignTask::getForShow($object->wr_assign_task_id);
        foreach ($object->product_repairs as $product) {
            if (isset($product->device_error_id)) {
                $item = WrAssignTaskProduct::where('wr_assign_task_id', $wr_assign_task->id)
                    ->where('product_id', $product->product_id)
                    ->where('device_error_id', $product->device_error_id)
                    ->where('serial_old', $product->serial_old)
                    ->where('handle_type', 1)
                    ->first();
                if ($item) {
                    $product->rate_effort = $item->rate_effort;
                }
            } else {
                $item = WrAssignTaskExtendProduct::with('services')->where('wr_assign_task_id', $wr_assign_task->id)
                    ->where('product_id', $product->product_id)
                    ->where('serial_old', $product->serial_old)
                    ->first();
                if ($item) {
                    $rate_effort = $item->services->reduce(function($acc, $cur) {
                            return $acc + ($cur->qty ? ($cur->rate_effort || 0) : 0);
                        }, 0);
                    $product->rate_effort = $rate_effort;
                }
            }
        }
        foreach ($object->product_warrantys as $product) {
            $item = WrAssignTaskProduct::where('wr_assign_task_id', $wr_assign_task->id)
                    ->where('product_id', $product->product_id)
                    ->where('device_error_id', $product->device_error_id)
                    ->where('serial_old', $product->serial_old)
                    ->where('handle_type', 0)
                    ->first();
                if ($item) {
                    $product->rate_effort = $item->rate_effort;
                }
        }
        foreach ($object->product_assembly as $product) {
            $item = WrAssignTaskAssemble::where('wr_assign_task_id', $wr_assign_task->id)
                ->where('product_id', $product->product_id)
                ->first();
            if ($item) {
                $product->rate_effort = $item->rate_effort;
                $product->exportable_id = $item->exportable_id;
                $product->exportable_code = $item->exportable_code;
                $product->exportable_type = $item->exportable_type;
            }
        }
        $data = [
            'object' => $object,
            'wr_assign_task' => $wr_assign_task,
        ];
        return response()->json($data);
    }
    public function apiStore(WrImportResultRequest $request) {
        // \Log::error($request->employee_info_id);
        // \Log::info($request->all());
        $employee = Employee::where('employee_info_id', '=', $request->employee_info_id)->first();
        if (WrImportResult::where('wr_assign_task_id', $request->wr_assign_task_id)->exists()) {
            return $this->responseErrors('Phiếu nhập kết quả đã tồn tại');
        }
        if (isset($request->product_assembly)) {
            $json = new stdClass();
            list($status, $data) = $this->hasProductExport($request);
            if (!$status) {
                $json->success = false;
                $json->type = 'check_product_export';
                $json->data = $data;
                return Response::json($json);
            }
        }

        session(['current_employee' => $employee]);
        $storeData = $request->only([
            'wr_assign_task_id',
            'wr_assign_task_code',
            'customer_id',
            'customer_name',
            'customer_code',
            'sw_note',
            'sr_note',
            'status',
        ]);
        DB::beginTransaction();
        try {
            $object = new WrImportResult();
            $object->fill($storeData);
            $object->created_by = $employee->id;
            $object->updated_by = $employee->id;
            $object->save();

            $object->generateCode();

            if ($request->product_warrantys) {
                $object->syncProduct($request->product_warrantys, 1);
            }
            if ($request->product_repairs) {
                $object->syncProduct($request->product_repairs, 2);
            }
            if ($request->product_assembly) {
                $object->syncProduct($request->product_assembly, 3);
            }
            if ($request->item_warrantys) {
                $object->syncItem($request->item_warrantys, 1);
            }
            if ($request->item_repairs) {
                $object->syncItem($request->item_repairs, 2);
            }
            if ($request->item_extends) {
                $object->syncItem($request->item_extends, 3);
            }
            if ($request->service_warrantys) {
                $object->syncService($request->service_warrantys, 1);
            }
            if ($request->service_repairs) {
                $object->syncService($request->service_repairs, 2);
            }
            if ($request->costs) {
                $object->syncCost($request->costs);
            }
            if ($request->revenue_costs) {
                $object->syncRevenueCost($request->revenue_costs);
            }
            if ($request->works) {
                $object->syncWork($request->works);
            }
            if ($request->executors) {
                $object->syncExecutor($request->executors);
            }
            if ($request->wr_assign_task_timesheet) {
                $object->syncTimesheet($request->wr_assign_task_timesheet);
            }

            if ($object->status == WrImportResult::DANG_TAO) {
                $wr_assign_task = $object->wr_assign_task;
                $wr_assign_task->status = WrAssignTask::DANG_NHAP_KET_QUA;
                $wr_assign_task->save();
            }

            if ($object->status == WrImportResult::CHO_DUYET_KET_QUA) {
                $wr_assign_task = $object->wr_assign_task;
                $wr_assign_task->status = WrAssignTask::DA_NHAP_KET_QUA;
                $wr_assign_task->save();

                $url = route('WrApproveResults.create', false).'?wr_import_result_id='. $object->id;
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu nhập kết quả', $url, 'Bạn có 1 phiếu kết quả giao việc cần duyệt');
            }

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = json_decode($object->attachments, true);
                foreach ($request->attachments as $key => $attachment) {
                    foreach ($attachment as $index => $file) {
                        $result = $s3Client->putFile($file, 'wr_import_results');
                        if ($result) {
                            if (isset($attachments[$key])) {
                                array_push($attachments[$key], $result);
                            } else {
                                $attachments[$key][] = $result;
                            }
                        };
                    }
                }
                $object->attachments = json_encode($attachments);
                $object->save();
            }


            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            \Log::error($e);
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function apiUpdate(WrImportResultRequest $request, $id) {
        // \Log::error($request->employee_info_id);
        // \Log::info($request->all());
        $employee = Employee::where('employee_info_id', '=', $request->employee_info_id)->first();

        session(['current_employee' => $employee]);
        $object = WrImportResult::findOrFail($id);
        if (WrImportResult::where('wr_assign_task_id', $request->wr_assign_task_id)->where('id', '!=', $id)->exists()) {
            return $this->responseErrors('Phiếu nhập kết quả đã tồn tại');
        }
        if (isset($request->product_assembly)) {
            $json = new stdClass();
            list($status, $data) = $this->hasProductExport($request);
            if (!$status) {
                $json->success = false;
                $json->type = 'check_product_export';
                $json->data = $data;
                return Response::json($json);
            }
        }

        $storeData = $request->only([
            'wr_assign_task_id',
            'wr_assign_task_code',
            'customer_id',
            'customer_name',
            'customer_code',
            'sw_note',
            'sr_note',
            'status',
        ]);

        DB::beginTransaction();
        try {
            $object->fill($storeData);
            $object->updated_by = $employee->id;
            $object->save();

            if ($request->product_warrantys) {
                $object->syncProduct($request->product_warrantys, 1);
            }
            if ($request->product_repairs) {
                $object->syncProduct($request->product_repairs, 2);
            }
            if ($request->product_assembly) {
                $object->syncProduct($request->product_assembly, 3);
            }
            if ($request->item_warrantys) {
                $object->syncItem($request->item_warrantys, 1);
            }
            if ($request->item_repairs) {
                $object->syncItem($request->item_repairs, 2);
            }
            if ($request->item_extends) {
                $object->syncItem($request->item_extends, 3);
            }
            if ($request->service_warrantys) {
                $object->syncService($request->service_warrantys, 1);
            }
            if ($request->service_repairs) {
                $object->syncService($request->service_repairs, 2);
            }
            if ($request->costs) {
                $object->syncCost($request->costs);
            }
            if ($request->revenue_costs) {
                $object->syncRevenueCost($request->revenue_costs);
            }
            if ($request->works) {
                $object->syncWork($request->works);
            }
            if ($request->executors) {
                $object->syncExecutor($request->executors);
            }
            if ($request->wr_assign_task_timesheet) {
                $object->syncTimesheet($request->wr_assign_task_timesheet);
            }

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = json_decode($object->attachments, true);
                foreach ($request->attachments as $key => $attachment) {
                    foreach ($attachment as $index => $file) {
                        $result = $s3Client->putFile($file, 'wr_import_results');
                        if ($result) {
                            if (isset($attachments[$key])) {
                                array_push($attachments[$key], $result);
                            } else {
                                $attachments[$key][] = $result;
                            }
                        };
                    }
                }
                $object->attachments = json_encode($attachments);
                $object->save();
            }

            if ($object->status == WrImportResult::DANG_TAO) {
                $wr_assign_task = $object->wr_assign_task;
                $wr_assign_task->status = WrAssignTask::DANG_NHAP_KET_QUA;
                $wr_assign_task->save();
            }

            if ($object->status == WrImportResult::CHO_DUYET_KET_QUA) {
                $wr_assign_task = $object->wr_assign_task;
                $wr_assign_task->status = WrAssignTask::DA_NHAP_KET_QUA;
                $wr_assign_task->save();

                $url = route('WrApproveResults.create', false).'?wr_import_result_id='. $object->id;
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu nhập kết quả', $url, 'Bạn có 1 phiếu kết quả giao việc cần duyệt');
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->responseErrors($e->getMessage());
        }
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = WrImportResult::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = json_decode($object->attachments, true);
        if (!$request->file || !in_array($request->file, $attachments[$request->position])) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments[$request->position] = array_diff($attachments[$request->position], [$request->file]);
        $object->attachments = json_encode($attachments);
        $object->save();

        $object->attachments = json_decode($object->attachments, true);
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $object;
        return Response::json($json);
    }

    public function hasProductExport($request) {
        $status = true;
        $data = [];
        // dd($request->all());
        // $request_arr = [
        //     'customer_id' => $request->customer_id
        // ];
        // $list_product_export_of_customer = ProductExportRequest::getReportDetailData2($request_arr);
        // $wr_assign_task = WrAssignTask::find($request->wr_assign_task_id);
        // $firm_contract_id = $wr_assign_task->assembly_request->firm_contract_id;
        // $firm_contracts = FirmContract::where('parent_contract_id', $firm_contract_id)->pluck('id')->toArray() ?? [];
        // array_push($firm_contracts, $firm_contract_id);
        // $firm_contract_ids = $firm_contracts;

        // $product_assembly_serials = array_map(function ($product) {
        //     return [
        //         'product_id'=>$product['product_id'],
        //         'product_name'=>$product['product_name'],
        //         'is_completed' => $product['is_completed'],
        //     ];
        // }, $request->product_assembly);

        foreach ($request->product_assembly as $product) {
            if ($product['is_completed']) {
                // $list_product_export = \DB::query()->fromSub($list_product_export_of_customer, 'subquery')
                //     ->where('product_id', $product['product_id'])
                //     ->whereIn('contract_id', $firm_contract_ids)
                //     ->where(function ($query) {
                //         $query->where('contract_type', 'firm_contract')
                //             ->orWhere('contract_type', FirmContract::class);
                //     })
                //     ->get();
                // $list_product_export = $list_product_export->map(function ($item) {
                //     $newItem = new stdClass;
                //     $newItem->product_id = $item->product_id;
                //     $newItem->product_name = $item->product_name;
                //     $newItem->customer_id = $item->customer_id;
                //     $newItem->qty = $item->exported_qty;
                //     $newItem->invoiceable_id = $item->parent_id;
                //     $newItem->invoiceable_type = $item->type == 'borrow' ? (BorrowSellRequest::class) : (ProductExportRequest::class);
                //     return $newItem;
                // });

                // $list_serial = Serial::where('product_type', 'tp')->where('status', Serial::STATUS_DANG_SU_DUNG)->where('customer_id', $request->customer_id)->where('product_id', $product['product_id'])->select(
                //     'product_id',
                //     'product_name',
                //     'customer_id',
                //     \DB::raw("COUNT(*) as qty"),
                //     'invoiceable_id',
                //     'invoiceable_type'
                // )->groupBy('product_id', 'product_name', 'customer_id', 'invoiceable_id', 'invoiceable_type')->get();

                // $list_serial = $list_serial->map(function($item) {
                //     $newItem = new stdClass;
                //     $newItem->product_id = $item->product_id;
                //     $newItem->product_name = $item->product_name;
                //     $newItem->customer_id = $item->customer_id;
                //     $newItem->qty = $item->qty;
                //     $newItem->invoiceable_id = $item->invoiceable_id;
                //     $newItem->invoiceable_type = $item->invoiceable_type;
                //     return $newItem;
                // });

                // $list_product_export_has_not_serial = $list_product_export->reject(function ($item) use ($list_serial) {
                //     return $list_serial->contains($item);
                // });

                // $qty_product_export_has_not_serial = $list_product_export_has_not_serial->sum('qty');

                // $qty_product_assembly_serials = array_reduce($product_assembly_serials, function($carry, $item) use ($product) {
                //     if ($item['is_completed'] && $item['product_id'] == $product['product_id'] && $item['product_name'] == $product['product_name']) {
                //         return $carry + 1;
                //     }
                //     return $carry;
                // }, 0);

                // if (count($list_product_export_has_not_serial) <= 0) {
                //     $status = false;
                //     if (!isset($data[$product['product_id']])) {
                //         $data[$product['product_id']] = 'Hàng '.$product['product_name'].' chưa có phiếu xuất hàng';
                //     }
                // } else if ($qty_product_assembly_serials > $qty_product_export_has_not_serial) {
                //     $status = false;
                //     if (!isset($data[$product['product_id']])) {
                //         $data[$product['product_id']] = "Hàng '".$product['product_name']."' có SL xuất nhỏ hơn SL bàn giao (<span style='color: red; font-style: italic;'> Chỉ nhập serial cho SL đã xuất = ".$qty_product_export_has_not_serial."</span>)";
                //     }
                // }

                if ($product['exportable_id']) {
                    if($product['exportable_type'] == ProductExportRequest::class) {
                        $product_export_request = ProductExportRequest::find($product['exportable_id']);
                        if ($product_export_request->status != ProductExportRequest::DA_HACH_TOAN) {
                            $status = false;
                            $data[$product['exportable_id']] = "Phiếu yêu cầu xuất hàng '<b>".$product['exportable_code']."</b>' chưa được hạch toán";
                        }
                    } else if ($product['exportable_type'] == BorrowSellRequest::class) {
                        if (! BorrowSell::where('borrow_sell_request_id', $product['exportable_id'])->exists()) {
                            $status = false;
                            $data[$product['exportable_id']] = "Phiếu yêu cầu xuất bán hàng mượn '<b>".$product['exportable_code']."</b>' chưa được hạch toán";
                        }
                    }
                }
            }
        }
        return [
            $status,
            $data
        ];
    }
}
