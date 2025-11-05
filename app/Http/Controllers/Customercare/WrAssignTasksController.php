<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\ExcelExports\InsurancePrincipleFormExcel;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairContractStoreRequest;
use App\Http\Requests\WarrantyRepairServiceContractStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Requests\WrAssignTaskStoreRequestWithPlace;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\AssignOtherRequest;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrAssignTaskExecutor;
use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrImportResult;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceContractProductService;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Product\Unit;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use App\Model\Sale\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

use App\Product;
use App\Services\PrintTemplate\WrAssignTaskPrint;

class WrAssignTasksController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_repair_assign_tasks';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact(['type']));
    }

    public function wait()
    {
        // $has_repairs = WrServiceContract::getQuantityHasRepair();

        // $query = WrServiceContract::query()->where('status' , WrServiceContract::CO_HIEU_LUC)
        //     ->where('department_reception_id', auth()->user()->info->department_id)
        //     ->where(function ($q) use ($has_repairs) {
        //         $q->whereIn('id', $has_repairs);
        //     });

        // $has_assembly_request_ids = AssemblyRequest::getQuantityHasAssemblyRequest();

        // $count_warranty_repair_contract = clone $query;
        // $count_warranty_repair_contract_addition_annex = $query->where('type', WrServiceContract::PL_BO_SUNG)->count();
        // $count_warranty_repair_contract = $count_warranty_repair_contract->where('type', WrServiceContract::HOP_DONG)->count();
        // $count_wr_warranty = WrServiceContract::where('type', WrServiceContract::BAO_HANH)->where('status' , WrServiceContract::BH_DA_DUYET)->where('department_reception_id', auth()->user()->info->department_id)->count();
        // $count_assembly_request = AssemblyRequest::whereIn('id', $has_assembly_request_ids)->where('status', AssemblyRequest::CHO_GIAO_VIEC)->where('department_reception_id', auth()->user()->info->department_id)->count();
        // $count_assign_other_request = AssignOtherRequest::where('status', AssignOtherRequest::CHO_GIAO_VIEC)->where('department_reception_id', auth()->user()->info->department_id)->count();

        return view($this->view . '.wait', compact([]));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = WrAssignTask::searchByFilter($request, 'assign_task');

        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('WrAssignTasks.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })

            ->editColumn('wr_service_contract_code', function ($object) {
                if (isset($object->wr_service_contract)) {
                    if($object->wr_service_contract->type == 1) {
                        return '<a href="' . route('WarrantyRepairContracts.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                    } else if ($object->wr_service_contract->type == 2) {
                        return '<a href="' . route('WrWarrantys.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                    } else if ($object->wr_service_contract->type == 3) {
                        return '<a href="' . route('WarrantyRepairContractAdditionAnnex.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                    } else if ($object->wr_service_contract->type == 4) {
                        return '<a href="' . route('WarrantyRepairContractAnnex.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                    }
                } else if (isset($object->assembly_request)) {
                    return '<a href="' . route('firmContract.show', $object->assembly_request->firm_contract_id) . '" title="Xem">' . $object->assembly_request->firm_contract->code . '</a>';
                } else {
                    return '';
                }

            })
            ->editColumn('request_code', function ($object) {
                if ($object->assembly_request_id && $object->assembly_request) {
                    return '<a href="' . route('assemblyRequest.show', $object->assembly_request_id) . '" title="Xem">' . $object->assembly_request->code . '</a>';
                } else if ($object->assign_other_request_id && $object->assign_other_request) {
                    return '<a href="' . route('assignOtherRequest.show', $object->assign_other_request_id) . '" title="Xem">' . $object->assign_other_request->code . '</a>';
                }
                return '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname.' - '.$object->employee_create->info->telephone;
            })

            ->editColumn('status', function ($object) {
                return getStatus($object->status, WrAssignTask::STATUSES);
            })

            ->editColumn('requester', function ($object) {
                if ($object->wr_service_contract) {
                    return $object->wr_service_contract->employee_create->fullname.' - '.$object->wr_service_contract->employee_create->info->telephone;
                } else if ($object->assign_other_request) {
                    return $object->assign_other_request->employee_create->fullname.' - '.$object->assign_other_request->employee_create->info->telephone;
                } else if ($object->assembly_request) {
                    return $object->assembly_request->employee_create->fullname.' - '.$object->assembly_request->employee_create->info->telephone;
                }
                return '';
            })

            ->editColumn('executor', function ($object) {
                if ($object->executors->count()) {
                    $employee = Employee::query()->where('id', $object->executors[0]->employee_id)->first();
                    return $object->executors[0]->employee_name.' - '.$employee->info->telephone ?? '';
                }
                return '';
            })

            ->editColumn('sum_amount_rate_effort', function ($object) {
                return formatCurrency($object->sum_amount_rate_effort, 2);
            })
            ->editColumn('customer', function ($object) {
                return $object->customer->code . '-' . $object->customer_name;
            })
            ->editColumn('expected_time', function ($object) {
                return Carbon::parse($object->expected_start_time)->format('d/m/Y').'-'.Carbon::parse($object->expected_end_time)->format('d/m/Y');
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canImportResult()) {
                    $result = $result . ' <a href="' . route('WrImportResults.create') . '?wr_assign_task_id='.$object->id.'" title="Nhập kết quả" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Nhập kết quả</a>';
                }

                if ($object->canDelete()) {
                    $result = $result . ' <a href="' . route('WrAssignTasks.delete', ['id' => $object->id]) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                if ($object->status != WrAssignTask::DANG_GIAO && $object->status != WrAssignTask::HUY) {
                    $wr_import_result = WrImportResult::where('wr_assign_task_id', $object->id)->first();
                    $result = $result . ' <a href="' . route('WrImportResults.show', ['id' => $wr_import_result ? $wr_import_result->id : 0]) . '" title="Xem" class="dropdown-item"><i class ="fa fa-angle-right"></i> Xem phiếu nhập kết quả</a>';
                }

                $wr_approve_result = WrAssignTask::where('parent_id', $object->id)->first();
                if (isset($wr_approve_result) && $wr_approve_result->status != WrAssignTask::KQ_DANG_TAO) {
                    $result = $result . ' <a href="' . route('WrApproveResults.show', ['id' => $wr_approve_result->id ]) . '" title="Xem" class="dropdown-item"><i class ="fa fa-angle-right"></i> Xem phiếu duyệt kết quả</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })

            ->rawColumns(['code', 'status', 'action', 'wr_service_contract_code', 'request_code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        return view($this->view . '.create', compact([]));
    }

    /**
     * @return Application|Factory|View
     */
    public function checkCreate(Request $request)
    {
        $exist_wr_service_contract_annex = WrServiceContract::where('parent_id', $request->id)->where('type', WrServiceContract::PL_GIAM)->where('status', WrServiceContract::PLG_CHO_DUYET)->exists();
        if ($exist_wr_service_contract_annex) {
            return $this->responseErrors('Hợp đồng đang có PL giảm chờ duyệt!');
        }
        return $this->responseSuccess();
    }

    /**
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function store(WrAssignTaskStoreRequestWithPlace $request)
    {
        $storeData = $request->only([
            'wr_service_contract_id',
            'assembly_request_id',
            'assign_other_request_id',
            'customer_id',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_mobile',
            'customer_name',
            'delivery_place',
            'status',
            'shift_from',
            'shift_to',
            'expected_start_time',
            'expected_end_time',
            'sum_amount_rate_effort',
            'product_export_requests',
            'time_to_go',
            'timekeeping_begin_day',
            'full_timekeeper',
            'fixed_position'
        ]);

        DB::beginTransaction();
        try {
            $object = new WrAssignTask();
            $object->fill($storeData);
            $object->places = json_encode($request->get('places'));
            $object->save();
            $object->generateCode();

            $wr_service_contract = WrServiceContract::query()->find($request->wr_service_contract_id);
            if ($wr_service_contract) {
                $object->type = $wr_service_contract->type;
                $object->save();
            }

            if ($object->assembly_request_id) {
                $object->type = WrAssignTask::LAP_DAT;
                $object->save();
            }

            if ($object->assign_other_request_id) {
                $object->type = WrAssignTask::GIAO_VIEC_KHAC;
                $object->save();
                $assign_other_request = $object->assign_other_request;
                if ($assign_other_request) {
                    $assign_other_request->status = AssignOtherRequest::DA_GIAO_VIEC;
                    $assign_other_request->save();
                }
            }

            $extend_products = $request->extend_products;
            $costs = $request->costs;
            $revenue_costs = $request->revenue_costs;
            $product_repairs = $request->product_repairs;
            $product_warrantys = $request->product_warrantys;
            $work_p3 = $request->work_p3;
            $work_p12 = $request->work_p12;
            $assembly = $request->assembly;
            $executors = $request->executors;


            if ($product_warrantys) {
                $object->syncProduct($product_warrantys, WrAssignTaskProduct::WARRANTY);
            }
            if ($product_repairs) {
                $object->syncProduct($product_repairs, WrAssignTaskProduct::REPAIR);
            }
            if ($extend_products) $object->syncExtendProducts($extend_products);
            if ($costs) $object->syncCosts($costs);
            if ($work_p3) $object->syncWorkP3($work_p3);
            if ($work_p12) $object->syncWorkP12($work_p12);
            if ($assembly) $object->syncAssembly($assembly);
            if ($executors) $object->syncExecutors($executors);
            if ($revenue_costs) $object->syncRevenueCosts($revenue_costs);
            // sync merchandises
            $merchandises = $request->merchandises;
            if ($merchandises) $object->syncMerchandise($merchandises);

            if ($object->assembly_request_id) {
                $assembly_request = $object->assembly_request;
                $status = AssemblyRequest::DANG_GIAO_VIEC;
                if ($assembly_request && $assembly_request->details) {
                    foreach ($assembly_request->details as $detail) {
                        $available_qty = $detail->qty - $detail->assign_qty - $detail->getAssigningQty();
                        if ($available_qty > 0) {
                            $status = AssemblyRequest::CHO_GIAO_VIEC;
                        }
                    }
                }
                $assembly_request->status = $status;
                $assembly_request->save();
            }
            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = WrAssignTask::getForShow($id);
        $extend_products = $object->extend_products->filter(function($product) {
            return $product->can_assign_task;
        })->values()->toArray();
        $product_repairs = $object->product_repairs->filter(function($product_repair) {
            return $product_repair->can_assign_task;
        })->values()->toArray();
        $assembly = $object->assembly->filter(function($item) {
            return $item->qty > 0;
        })->values()->toArray();
        $object = $object->toArray();
        $object['extend_products'] = $extend_products;
        $object['product_repairs'] = $product_repairs;
        $object['assembly'] = $assembly;
        return view($this->view . '.show', compact('object'));
    }

    public function apiShow($id)
    {
        // $wr_assign_task = WrAssignTask::getForShow($id);
        $wr_assign_task = WrAssignTask::getForDataImportResult($id);
        $data = [
            'wr_assign_task' => $wr_assign_task,
        ];
        return response()->json($data);
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = WrAssignTask::getForEdit($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        return view($this->view . '.edit', compact('object'));
    }

    /**
     * @param $id
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function update(WrAssignTaskStoreRequestWithPlace $request, $id)
    {
        $object = WrAssignTask::findOrFail($id);

        $storeData = $request->only([
            'wr_service_contract_id',
            'assembly_request_id',
            'assign_other_request_id',
            'customer_id',
            'customer_contact_id',
            'customer_contact_name',
            'customer_mobile',
            'customer_name',
            'status',
            'shift_from',
            'shift_to',
            'wr_address',
            'expected_start_time',
            'expected_end_time',
            'sum_amount_rate_effort',
            'time_to_go',
            'timekeeping_begin_day',
            'full_timekeeper',
            'fixed_position'
        ]);

        DB::beginTransaction();
        try {
            $object->fill($storeData);
            $object->places = json_encode($request->get('places'));
            $object->save();

            $wr_service_contract = WrServiceContract::query()->find($request->wr_service_contract_id);
            if ($wr_service_contract) {
                $object->type = $wr_service_contract->type;
                $object->save();
            }

            if ($object->assembly_request_id) {
                $object->type = WrAssignTask::LAP_DAT;
                $object->save();
            }

            if ($object->assign_other_request_id) {
                $object->type = WrAssignTask::GIAO_VIEC_KHAC;
                $object->save();
                $assign_other_request = $object->assign_other_request;
                if ($assign_other_request) {
                    $assign_other_request->status = AssignOtherRequest::DA_GIAO_VIEC;
                    $assign_other_request->save();
                }
            }


            $extend_products = $request->extend_products;
            $costs = $request->costs;
            $revenue_costs = $request->revenue_costs;
            $product_repairs = $request->product_repairs;
            $product_warrantys = $request->product_warrantys;
            $work_p3 = $request->work_p3;
            $work_p12 = $request->work_p12;
            $assembly = $request->assembly;
            $executors = $request->executors;
            if ($product_warrantys) {
                $object->syncProduct($product_warrantys, WrAssignTaskProduct::WARRANTY);
            }
            if ($product_repairs) {
                $object->syncProduct($product_repairs, WrAssignTaskProduct::REPAIR);
            }
            if ($extend_products) $object->syncExtendProducts($extend_products);
            if ($costs) $object->syncCosts($costs);
            if ($work_p3) $object->syncWorkP3($work_p3);
            if ($work_p12) $object->syncWorkP12($work_p12);
            if ($assembly) $object->syncAssembly($assembly);
            if ($executors) $object->syncExecutors($executors);
            if ($revenue_costs) $object->syncRevenueCosts($revenue_costs);
            // sync merchandises
            $merchandises = $request->merchandises;
            if ($merchandises) $object->syncMerchandise($merchandises);

            if ($object->assembly_request_id) {
                $assembly_request = $object->assembly_request;
                $status = AssemblyRequest::DANG_GIAO_VIEC;
                if ($assembly_request && $assembly_request->details) {
                    foreach ($assembly_request->details as $detail) {
                        $available_qty = $detail->qty - $detail->assign_qty - $detail->getAssigningQty();
                        if ($available_qty > 0) {
                            $status = AssemblyRequest::CHO_GIAO_VIEC;
                        }
                    }
                }
                $assembly_request->status = $status;
                $assembly_request->save();
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $object = WrAssignTask::findOrFail($id);
        if (!$object->canDelete()) {
            return view('not_found');
        } else {
            $object->status = WrAssignTask::HUY;
            $object->save();
            if ($object->type == WrAssignTask::LAP_DAT) {
                $assembly_request = $object->assembly_request;
                if ($assembly_request) {
                    $assembly_request->status = AssemblyRequest::CHO_GIAO_VIEC;
                    $assembly_request->save();
                }
            }
            if ($object->type == WrAssignTask::GIAO_VIEC_KHAC) {
                $assign_other_request = $object->assign_other_request;
                if ($assign_other_request) {
                    $assign_other_request->status = AssignOtherRequest::CHO_GIAO_VIEC;
                    $assign_other_request->save();
                }
            }
        }
        return redirect()->back();
    }

    public function getDataExecutor(Request $request)
    {
        $employee_ids = $request->ids ?? [];
        $wr_assigns = WrAssignTask::getDataExecutor($employee_ids);
        return $this->responseSuccess($wr_assigns);

    }

    public function printList(Request $request) {
        $request->merge(['type' => 'all']);
        $objects = WrAssignTask::searchByFilter($request, 'assign_task')->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = WrAssignTaskPrint::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_GIAO_VIEC)->firstOrFail();
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $request->merge(['type' => 'all']);
        $objects = WrAssignTask::searchByFilter($request, 'assign_task')->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = WrAssignTaskPrint::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH PHIẾU GIAO VIỆC';
        $result['COLSPAN'] = 8;

        return (new InsurancePrincipleFormExcel())
            ->forData($result)
            ->download('danh_sach_phieu_giao_viec.xlsx');
    }
}
