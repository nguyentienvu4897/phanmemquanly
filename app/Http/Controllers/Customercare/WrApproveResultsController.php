<?php

namespace App\Http\Controllers\Customercare;

use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;

use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Requests\WrAssignTaskStoreRequest;
use App\Http\Traits\ResponseTrait;

use App\Model\Assign\AssignBusiness;
use App\Model\Assign\AssignBusinessEmployee;
use App\Model\Assign\AssignBusinessTask;
use App\Model\Common\Serial;
use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\WrAssignTask;

use App\Model\Customers\WrAssignTaskProduct;

use App\Model\Customers\WrImportResult;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use AWS\CRT\Log;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Support\Facades\Log as IlluminateLog;
use Illuminate\Support\Facades\Validator;
use \stdClass;
use Response;

use function GuzzleHttp\json_decode;

class WrApproveResultsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.wr_approve_results';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact(['type']));
    }

    public function all()
    {
        return view($this->view . '.all');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = WrAssignTask::searchByFilter($request, 'approve_result');
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create ? $object->employee_create->fullname : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('WrApproveResults.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a>';
            })

            ->editColumn('wr_assign_task_code', function ($object) {
                if ($object->parent_id) {
                    return '<a href="' . route('WrAssignTasks.show', $object->parent_id) . '" title="Xem" target="_blank">' . $object->parent->code . '</a>';
                }
                return '';
            })

            ->editColumn('wr_contract_code', function ($object) {
                if ($object->wr_service_contract_id) {
                    if($object->wr_service_contract->type == 1) {
                        return '<a href="' . route('WarrantyRepairContracts.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                    } else if ($object->wr_service_contract->type == 2) {
                        return '<a href="' . route('WrWarrantys.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                    } else if ($object->wr_service_contract->type == 3) {
                        return '<a href="' . route('WarrantyRepairContractAdditionAnnex.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                    } else if ($object->wr_service_contract->type == 4) {
                        return '<a href="' . route('WarrantyRepairContractAnnex.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                    }
                }
                return '';
            })

            ->editColumn('request_code', function ($object) {
                if ($object->assembly_request_id) {
                    return '<a href="' . route('assemblyRequest.show', $object->assembly_request_id) . '" title="Xem" target="_blank">' . $object->assembly_request_id . '</a>';
                } else if ($object->assign_other_request_id) {
                    return '<a href="' . route('assignOtherRequest.show', $object->assign_other_request_id) . '" title="Xem" target="_blank">' . $object->assign_other_request->code . '</a>';
                }
                return '';
            })

            ->editColumn('status', function ($object) {
                return getStatus($object->status, WrAssignTask::APPROVE_STATUSES);
            })

            ->editColumn('requester', function ($object) {
                return $object->wr_service_contract->employee_create->fullname ?? '';
            })

            ->editColumn('executor', function ($object) {
                return $object->executors[0]->employee_name ?? '';
            })

            ->editColumn('customer', function ($object) {
                return $object->customer->code . '-' . $object->customer_name;
            })
            ->editColumn('expected_time', function ($object) {
                return Carbon::parse($object->expected_start_time)->format('d/m/Y').'-'.Carbon::parse($object->expected_end_time)->format('d/m/Y');
            })

            ->editColumn('sum_amount_rate_effort', function ($object) {
                return round($object->summary['rate_effort']['total'] ?? 0, 2);
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('WrApproveResults.edit', $object->id) .'" title="Duyệt kết quả" class="dropdown-item"><i class ="fa fa-angle-right"></i> Sửa Duyệt kết quả</a>';
                }
                if ($object->canBKSApproveResult()) {
                    $result = $result . ' <a href="' . route('WrApproveResults.show', $object->id) .'" title="BKS Duyệt kết quả" class="dropdown-item"><i class ="fa fa-angle-right"></i>  BKS Duyệt kết quả</a>';
                }
                if ($object->canAccountingService()) {
                    $result = $result . ' <a href="' . route('WrAccountingService.create') .'?wr_approve_result_id='. $object->id.'" title="Hạch toán dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Hạch toán dịch vụ</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })

            ->rawColumns(['code', 'status', 'wr_assign_task_code', 'action', 'wr_contract_code', 'request_code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $wr_import_result = WrImportResult::find($request->wr_import_result_id);
        if(!$wr_import_result->canApproveResult()) {
            return view('not_found');
        }
        $object = WrAssignTask::getForShow($wr_import_result->wr_assign_task_id);
        $object->wr_assign_task_id = $object->id;
        $object->wr_assign_task_code = $object->code;
        $object->wr_import_result_code = $wr_import_result->code;
        $object->wr_import_result_id = $wr_import_result->id;
        $object->wr_import_result = $wr_import_result;
        $data = WrAssignTask::mapImportResult($object);
        // $customer_products = Customer::getListProductOfCustomer($wr_import_result->customer_id);
        return view($this->view . '.create', compact(['object', 'data']));
    }

    /**
     * @param WrAssignTaskStoreRequest $request
     * @return JsonResponse
     */
    public function store(WrAssignTaskStoreRequest $request)
    {
        list($status, $message) = $this->checkValidateSerial($request);
        if (!$status) {
            return $this->responseErrors($message);
        }
        if (isset($request->assembly)) {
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
            'product_export_requests',
            'work_price',
            'performent_work',
            'summary'
        ]);

        if($request->get('wr_import_result_id')) {
            $wr_import_result_id = WrImportResult::query()->find($request->get('wr_import_result_id'));

            if(! $wr_import_result_id->canApproveResult()) {
                return $this->responseErrors('Không có quyền');
            }
        }

        DB::beginTransaction();
        try {
            $object = new WrAssignTask();
            $object->fill($storeData);
            $object->save();
            $object->generateCode('PDKQ');
            $object->parent_id = $request->wr_assign_task_id;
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

            if ($request->summary) {
                $object->sum_amount_rate_effort_approve = $request->summary['rate_effort']['repair_maintain_approve'];
                $object->sum_amount_rate_effort_result = $request->summary['rate_effort']['repair_maintain_result'];
                $object->sum_amount_rate_effort_sub_approve = $request->summary['rate_effort']['work_p3_approve'];
                $object->sum_amount_rate_effort_sub_result = $request->summary['rate_effort']['work_p3_result'];
            }

            if ($product_warrantys) {
                $object->syncProduct($product_warrantys, WrAssignTaskProduct::WARRANTY);
            }
            if ($product_repairs) {
                $object->syncProduct($product_repairs, WrAssignTaskProduct::REPAIR);
            }
            if ($extend_products) $object->syncExtendProducts($extend_products);
            if ($costs) $object->syncCosts($costs);
            if ($revenue_costs) $object->syncRevenueCosts($revenue_costs);
            if ($work_p3) $object->syncWorkP3($work_p3);
            if ($work_p12) $object->syncWorkP12($work_p12);
            if ($assembly) $object->syncAssembly($assembly);
            if ($executors) $object->syncExecutors($executors);

            // sync merchandises
            $merchandises = $request->merchandises;
            if ($merchandises) $object->syncMerchandise($merchandises);


            $s3Client = new CmcS3Helper();
            $wr_import_result = WrImportResult::query()->where('wr_assign_task_id', $object->parent_id)->first();
            $attachments = $wr_import_result->attachments ? json_decode($wr_import_result->attachments, true) : [];
            if ($request->attachments) {
                foreach ($request->attachments as $key => $attachment) {
                    foreach ($attachment as $index => $file) {
                        $result = $s3Client->putFile($file, 'wr_approve_results');
                        if ($result) {
                            if (isset($attachments[$key])) {
                                array_push($attachments[$key], $result);
                            } else {
                                $attachments[$key][] = $result;
                            }
                        };
                    }
                }
            }
            if ($attachments) {
                $object->attachments = json_encode($attachments);
            }
            $object->save();
            $wr_assign_task = $object->parent;
            $wr_import_result = WrImportResult::query()->where('wr_assign_task_id', $wr_assign_task->id)->first();

            if ($object->status == WrAssignTask::KQ_CHO_HACH_TOAN) {
                $wr_assign_task->status = WrAssignTask::DA_DUYET_KET_QUA;
                $wr_assign_task->sum_amount_rate_effort_approve = $object->sum_amount_rate_effort_approve;
                $wr_assign_task->sum_amount_rate_effort_result = $object->sum_amount_rate_effort_result;
                $wr_assign_task->sum_amount_rate_effort_sub_approve = $object->sum_amount_rate_effort_sub_approve;
                $wr_assign_task->sum_amount_rate_effort_sub_result = $object->sum_amount_rate_effort_sub_result;

                $wr_import_result->status = WrImportResult::DA_DUYET_KET_QUA;
                if ($object->wr_service_contract_id) {
                    $object->syncSerial();
                    $object->updateContract();
                }

                $url = route('WrApproveResults.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, 'Bạn có 1 phiếu kết quả giao việc cần hạch toán');
            }
            else if ($object->status == WrAssignTask::KQ_DA_HACH_TOAN) {
                $wr_assign_task->status = WrAssignTask::DA_DUYET_KET_QUA;
                $wr_import_result->status = WrImportResult::DA_DUYET_KET_QUA;
                $wr_assign_task->sum_amount_rate_effort_approve = $object->sum_amount_rate_effort_approve;
                $wr_assign_task->sum_amount_rate_effort_result = $object->sum_amount_rate_effort_result;
                $wr_assign_task->sum_amount_rate_effort_sub_approve = $object->sum_amount_rate_effort_sub_approve;
                $wr_assign_task->sum_amount_rate_effort_sub_result = $object->sum_amount_rate_effort_sub_result;
                $wr_assign_task->save();
                $wr_import_result->save();

                if ($object->assembly_request_id) {
                    $object->updateAssemblyRequest();
                    $assembly_request = $object->assembly_request;
                    $status = AssemblyRequest::DA_GIAO_VIEC;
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
            }
            else if ($object->status == WrAssignTask::KQ_DANG_TAO) {
                $wr_assign_task->status = WrAssignTask::DANG_DUYET_KET_QUA;
                $wr_import_result->status = WrImportResult::DANG_DUYET_KET_QUA;
            }
            $wr_assign_task->save();
            $wr_import_result->save();

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e);
        }
    }

    public function checkValidateSerial($request) {
        $message = '';

        $customer_products = Customer::getListProductOfCustomer($request->customer_id); // lấy danh sách thiết bị của khách hàng
        $arr = [];

        $product_repairs = $request->product_repairs; // Nếu có thiết bị sửa chữa được truyền vào
        if ($product_repairs) {
            foreach ($product_repairs as $obj) {
                if (empty($obj['serial_id'])) {
                    $_check = false;

                    // kiểm tra mục dịch vụ xem có mục nào được tích hoàn thành hay không
                    if (isset($obj['services'])) {
                        foreach ($obj['services'] as $service) {
                            if (isset($service['is_completed']) && $service['is_completed'] == 1) {
                                $_check = true;
                                break;
                            }
                        }
                    }

                    // kiểm tra mục vật tư xem có mục nào được tích hoàn thành hay không
                    if (isset($obj['items'])) {
                        foreach ($obj['items'] as $item) {
                            if (isset($item['is_completed']) && $item['is_completed'] == 1) {
                                $_check = true;
                                break;
                            }
                        }
                    }

                    if ($obj['is_completed'] || $_check) {
                        // Nếu có hoàn thành thì thêm vào mảng $arr
                        $item = [
                            'product_code'=>$obj['product_code'],
                            'product_name' => $obj['product_name'],
                            'product_id'=> $obj['product_id'],
                            'product_no_sale_name'=> @$obj['product_no_sale_name'] ?? '',
                            'type'=> $obj['type'],
                            'serial'=> $obj['serial'],
                            'serial_id'=> $obj['serial_id'],
                            'serial_old'=> $obj['serial_old'],
                        ];
                        array_push($arr, $item);
                    }
                }
            }
        }
        if ($request->product_warrantys) { // Nếu có thiết bị bảo hành được truyền vào
            foreach ($request->product_warrantys as $obj) {
                if (empty($obj['serial_id'])) {
                    $_check = false;
                    if (isset($obj['services'])) {
                        // kiểm tra mục dịch vụ xem có mục nào được tích hoàn thành hay không
                        foreach ($obj['services'] as $service) {
                            if (isset($service['is_completed']) && $service['is_completed'] == 1) {
                                $_check = true;
                                break;
                            }
                        }
                    }
                    if (isset($obj['items'])) {
                        // kiểm tra mục vật tư xem có mục nào được tích hoàn thành hay không
                        foreach ($obj['items'] as $item) {
                            if (isset($item['is_completed']) && $item['is_completed'] == 1) {
                                $_check = true;
                                break;
                            }
                        }
                    }
                    if ($obj['is_completed'] || $_check) {
                        // Nếu có hoàn thành thì thêm vào mảng $arr
                        $item = [
                            'product_code'=>$obj['product_code'],
                            'product_name' => $obj['product_name'],
                            'product_id'=> $obj['product_id'],
                            'product_no_sale_name'=> @$obj['product_no_sale_name'] ?? '',
                            'type'=> $obj['type'],
                            'serial'=> $obj['serial'],
                            'serial_id'=> $obj['serial_id'],
                            'serial_old'=> $obj['serial_old'],
                        ];
                        array_push($arr, $item);
                    }
                }
            }
        }
        if ($request->extend_products) { // Nếu có thiết bị bảo dưỡng được truyền vào
            foreach ($request->extend_products as $obj) {
                if (empty($obj['serial_id'])) {
                    $_check = false;
                    if (isset($obj['services'])) {
                        // kiểm tra mục dịch vụ xem có mục nào được tích hoàn thành hay không
                        foreach ($obj['services'] as $service) {
                            if (isset($service['is_completed']) && $service['is_completed'] == 1) {
                                $_check = true;
                                break;
                            }
                        }
                    }
                    if (isset($obj['is_completed']) && $obj['is_completed'] == 1 || $_check) {
                        // Nếu có hoàn thành thì thêm vào mảng $arr
                        $item = [
                            'product_code'=>$obj['product_code'],
                            'product_name' => $obj['product_name'],
                            'product_id'=> $obj['product_id'],
                            'product_no_sale_name'=> @$obj['product_no_sale_name'] ?? '',
                            'type'=> $obj['type'],
                            'serial'=> $obj['serial'],
                            'serial_id'=> $obj['serial_id'],
                            'serial_old'=> $obj['serial_old'],
                        ];
                        array_push($arr, $item);
                    }
                }
            }
        }

        $mergedItems = []; // khởi tạo mảng $mergedItems
        foreach ($arr as $item) {
            $key = $item['product_id'] .'-'. $item['product_code'] .'-'. $item['product_name'] . '-' .$item['product_no_sale_name'] .'-'. $item['type'] .'-'. $item['serial']; // tạo key để không bị trùng lặp

            if (!isset($mergedItems[$key])) { // nếu mảng $mergedItems không có key này thì thêm vào
                $mergedItems[$key] = $item;
            }
        }
        $arr = array_values($mergedItems); // chuyển mảng $arr thành mảng mới, loại bỏ các phần tử trùng lặp
        foreach ($customer_products as $product) { // lặp qua từng thiết bị của khách hàng
            $filter_new_arr_products = array_filter($arr, function($value) use ($product) {
                return $value['product_id'] == $product['product_id'] && $value['product_code'] == $product['code'] && (@$product['product_no_sale_name'] ? $product['product_no_sale_name'] == $value['product_no_sale_name'] : true) &&
                $product['type'] == $product['type'];
            }); // lọc mảng $arr để chỉ lấy các phần tử có product_id, product_code, product_no_sale_name, type giống với $product

            $uniqueSerials = [];
            $countUniqueSerials = 0;

            foreach ($filter_new_arr_products as $item) { // lặp qua từng phần tử của mảng $filter_new_arr_products
                if ($item['serial'] != '' && !in_array($item['serial'], $uniqueSerials) && !in_array($item['serial'], $product['serials']->pluck('serial')->toArray())) { // kiểm tra xem serial có tồn tại trong mảng $uniqueSerials và mảng $product['serials'] không
                    $uniqueSerials[] = $item['serial']; // thêm serial vào mảng $uniqueSerials (mảng serial của thiết bị cần thêm vào hệ thống)
                    $countUniqueSerials++; // tăng số lượng serial cần thêm vào hệ thống
                }
            }

            $count_serial_is_null = $product['qty'] - count($product['serials']); // tính số lượng serial còn lại của thiết bị (đang bị khuyết serial và có thể nhập serial mới)
            // if ($countUniqueSerials > $count_serial_is_null && $count_serial_is_null == 0) {
            //     $message = 'Do số lượng serial đã đủ không thể nhập serial mới, cần hủy phiếu duyệt kết quả này';
            //     return [false, $message];
            // }
            if ($countUniqueSerials > $count_serial_is_null && $count_serial_is_null > 0) { // nếu số lượng serial đã đủ không thể nhập serial mới, cần hủy phiếu duyệt kết quả này
                $message = 'Do số lượng serial đang nhập nhiều hơn số lượng thiết bị có, cần hủy phiếu duyệt kết quả này';
                return [false, $message];
            }
        }
        return [true, $message];
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = WrAssignTask::getForShow($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $object->wr_assign_task_id = $object->parent_id;
        $object->wr_assign_task_code = $object->parent->code;
        $wr_import_result = WrImportResult::query()->where('wr_assign_task_id',  $object->wr_assign_task_id)->first();
        $wr_assign_task = WrAssignTask::getForShow($object->wr_assign_task_id);
        $object->wr_import_result_code = $wr_import_result->code;
        $object->wr_import_result_id = $wr_import_result->id;
        if ($object->attachments) {
            $object->attachments = json_decode($object->attachments);
        }
        // $customer_products = Customer::getListProductOfCustomer($wr_import_result->customer_id);
        return view($this->view . '.edit', compact('object', 'wr_assign_task'));
    }

    /**
     * @param WrAssignTaskStoreRequest $request
     * @param $id
     * @return JsonResponse|void
     */
    public function update(WrAssignTaskStoreRequest $request, $id)
    {
        list($status, $message) = $this->checkValidateSerial($request);
        if (!$status) {
            return $this->responseErrors($message);
        }
        if (isset($request->assembly)) {
            $json = new stdClass();
            list($status, $data) = $this->hasProductExport($request);
            if (!$status) {
                $json->success = false;
                $json->type = 'check_product_export';
                $json->data = $data;
                return Response::json($json);
            }
        }

        if($request->get('wr_import_result_id')) {
            $wr_import_result = WrImportResult::query()->find($request->get('wr_import_result_id'));

            if(!$wr_import_result->canApproveResult()) {
                return $this->responseErrors(['Không thể tạo']);
            }
        }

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
        ]);

        DB::beginTransaction();
        try {
            $object->fill($storeData);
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
            if ($revenue_costs) $object->syncRevenueCosts($revenue_costs);
            if ($work_p3) $object->syncWorkP3($work_p3);
            if ($work_p12) $object->syncWorkP12($work_p12);
            if ($assembly) $object->syncAssembly($assembly);
            if ($executors) $object->syncExecutors($executors);
            // sync merchandises
            $merchandises = $request->merchandises;
            if ($merchandises) $object->syncMerchandise($merchandises);
            $s3Client = new CmcS3Helper();

            if ($request->attachments) {
                $attachments = $object->attachments ? json_decode($object->attachments, true) : [];
                foreach ($request->attachments as $key => $attachment) {
                    foreach ($attachment as $index => $file) {
                        $result = $s3Client->putFile($file, 'wr_approve_results');
                        if ($result) {
                            if (isset($attachments[$key])) {
                                array_push($attachments[$key], $result);
                            } else {
                                $attachments[$key][] = $result;
                            }
                        };
                    }
                }
                if ($attachments) {
                    $object->attachments = json_encode($attachments);
                }
            }

            if ($request->summary) {
                $object->sum_amount_rate_effort_approve = $request->summary['rate_effort']['repair_maintain_approve'];
                $object->sum_amount_rate_effort_result = $request->summary['rate_effort']['repair_maintain_result'];
                $object->sum_amount_rate_effort_sub_approve = $request->summary['rate_effort']['work_p3_approve'];
                $object->sum_amount_rate_effort_sub_result = $request->summary['rate_effort']['work_p3_result'];
            }

            $object->save();

            $wr_assign_task = $object->parent;
            $wr_import_result = WrImportResult::query()->where('wr_assign_task_id', $wr_assign_task->id)->first();

            if ($object->status == WrAssignTask::KQ_DA_HACH_TOAN) {
                $wr_assign_task->status = WrAssignTask::DA_DUYET_KET_QUA;
                $wr_import_result->status = WrImportResult::DA_DUYET_KET_QUA;
                $wr_assign_task->sum_amount_rate_effort_approve = $object->sum_amount_rate_effort_approve;
                $wr_assign_task->sum_amount_rate_effort_result = $object->sum_amount_rate_effort_result;
                $wr_assign_task->sum_amount_rate_effort_sub_approve = $object->sum_amount_rate_effort_sub_approve;
                $wr_assign_task->sum_amount_rate_effort_sub_result = $object->sum_amount_rate_effort_sub_result;
                $wr_assign_task->save();
                $wr_import_result->save();

                if ($object->assembly_request_id) {
                    $object->updateAssemblyRequest();
                    $assembly_request = $object->assembly_request;
                    $status = AssemblyRequest::DA_GIAO_VIEC;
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
            }
            else if ($object->status == WrAssignTask::KQ_CHO_HACH_TOAN) {
                $wr_assign_task->status = WrAssignTask::DA_DUYET_KET_QUA;
                $wr_assign_task->sum_amount_rate_effort_approve = $object->sum_amount_rate_effort_approve;
                $wr_assign_task->sum_amount_rate_effort_result = $object->sum_amount_rate_effort_result;
                $wr_assign_task->sum_amount_rate_effort_sub_approve = $object->sum_amount_rate_effort_sub_approve;
                $wr_assign_task->sum_amount_rate_effort_sub_result = $object->sum_amount_rate_effort_sub_result;

                $wr_import_result->status = WrImportResult::DA_DUYET_KET_QUA;
                if ($object->wr_service_contract_id) {
                    $object->syncSerial();
                    $object->updateContract();
                }

                $url = route('WrApproveResults.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, 'Bạn có 1 phiếu kết quả giao việc cần hạch toán');
            }
            else if ($object->status == WrAssignTask::KQ_DANG_TAO) {
                $wr_assign_task->status = WrAssignTask::DANG_DUYET_KET_QUA;
                $wr_import_result->status = WrImportResult::DANG_DUYET_KET_QUA;
            }
            $wr_assign_task->save();
            $wr_import_result->save();

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = WrAssignTask::getForShow($id);
        $object->wr_assign_task_id = $object->parent_id;
        $object->wr_assign_task_code = $object->parent->code;
        $wr_import_result = WrImportResult::query()->where('wr_assign_task_id',  $object->wr_assign_task_id)->first();
        $wr_assign_task = WrAssignTask::getForShow($object->wr_assign_task_id);
        $object->wr_import_result_code = $wr_import_result->code;
        $object->wr_import_result_id = $wr_import_result->id;
        $object->attachments = $object->attachments ? json_decode($object->attachments) : '';
        return view($this->view . '.show', compact('object', 'wr_assign_task'));
    }

    /**
     * @param $id
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function approve(Request $request, $id)
    {
        list($status, $message) = $this->checkValidateSerial($request);
        if (!$status) {
            return $this->responseErrors($message);
        }

        $object = WrAssignTask::findOrFail($id);

        DB::beginTransaction();
        try {
            $object->status = WrAssignTask::KQ_CHO_HACH_TOAN;
            $object->save();
            $costs = $request->costs;
            foreach ($object->costs as $cost) {
                $request_cost = collect($costs)->where('cost_id', $cost->cost_id)->first();
                $cost->approve_price = $request_cost['approve_price'];
                $cost->save();
            }
            $product_repairs = $request->product_repairs;
            foreach ($object->product_repairs as $product_repair) {
                $request_product_repair = collect($product_repairs)->where('product_id', $product_repair->product_id)->first();
                foreach ($product_repair->services as $service) {
                    $request_service = collect($request_product_repair['services'])->where('cost_name', $service->cost_name)->first();
                    $service->approve_price =  $request_service['approve_price'];
                    $service->save();
                }
            }

            $product_warrantys = $request->product_warrantys;
            foreach ($object->product_warrantys as $product_warranty) {
                $request_product_warranty = collect($product_warrantys)->where('product_id', $product_warranty->product_id)->first();
                foreach ($product_warranty->services as $service) {
                    $request_service = collect($request_product_warranty['services'])->where('cost_name', $service->cost_name)->first();
                    $service->approve_price =  $request_service['approve_price'];
                    $service->save();
                }
            }

            $object->updateContract();

            // cập nhật trạng thái phiếu giao việc
            $wr_assign_task = $object->parent;
            $wr_assign_task->status = WrAssignTask::DA_DUYET_KET_QUA;
            $wr_assign_task->sum_amount_rate_effort_approve = $object->sum_amount_rate_effort_approve;
            $wr_assign_task->sum_amount_rate_effort_result = $object->sum_amount_rate_effort_result;
            $wr_assign_task->sum_amount_rate_effort_sub_approve = $object->sum_amount_rate_effort_sub_approve;
            $wr_assign_task->sum_amount_rate_effort_sub_result = $object->sum_amount_rate_effort_sub_result;
            $wr_assign_task->save();

            // cập nhật trạng thái phiếu nhập kết quả
            $wr_import_result = WrImportResult::query()->where('wr_assign_task_id', $wr_assign_task->id)->first();
            $wr_import_result->status = WrImportResult::DA_DUYET_KET_QUA;
            $wr_import_result->save();

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function unApprove (Request $request) {
        DB::beginTransaction();
        try {
            $rule = [
                'wr_import_result_id' => 'required',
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
            $wr_import_result = WrImportResult::query()->where('id', $request->wr_import_result_id)->firstOrFail();
            if (!$wr_import_result->canApproveResult()) {
                return $this->responseErrors('Không có quyền!');
            }
            $wr_import_result->status = WrImportResult::KHONG_DUYET;
            $wr_import_result->approve_comment = $request->approve_comment;
            $wr_import_result->save();

            $url = route('WrImportResults.show', $wr_import_result->id, false);
            NotificationHelper::sendNotify($wr_import_result->created_by, $url, auth()->user()->fullname. ' vừa không duyệt phiếu nhập kết quả của bạn!');

            // xóa phiếu duyệt kết quả giao việc nếu có
            $wr_approve_result = WrAssignTask::query()->where('parent_id', $wr_import_result->wr_assign_task_id)->first();
            if ($wr_approve_result) {
                $wr_approve_result->deleteAll();
            }
            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }

    }

    public function refuseToAccount(Request $request) {
        DB::beginTransaction();
        try {
            $rule = [
                'wr_import_result_id' => 'required',
                'approve_comment' => 'required'
            ];

            $validate = Validator::make(
                $request->all(),
                $rule
            );

            if ($validate->fails()) {
                return $this->responseErrors('Thao tác thất bại!', $validate->errors());
            }

            /** @var WrAssignTask $wr_import_result */
            $wr_import_result = WrImportResult::where('id', $request->wr_import_result_id)->firstOrFail();
            $wr_approve_result = WrAssignTask::where('parent_id', $wr_import_result->wr_assign_task_id)->first();

            if (!$wr_approve_result->canAccountingService()) {
                return $this->responseErrors('Không có quyền!');
            }
            $wr_import_result->status = WrImportResult::DANG_TAO;
            $wr_import_result->approve_comment = $request->approve_comment;
            $wr_import_result->save();

            $wr_assign_task = $wr_import_result->wr_assign_task;
            $wr_assign_task->updateContractWhenUnApprove($request);

            $url = route('WrImportResults.show', $wr_import_result->id, false);
            NotificationHelper::sendNotify($wr_import_result->created_by, $url, auth()->user()->fullname. ' vừa không duyệt phiếu nhập kết quả của bạn!');

            // xóa phiếu duyệt kết quả giao việc nếu có
            if ($wr_approve_result) {
                $wr_approve_result->deleteAll();
            }
            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }

    }

    public function bksUnApprove (Request $request, $id) {
        DB::beginTransaction();
        try {
            $rule = [
                'bks_approve_comment' => 'required'
            ];

            $validate = Validator::make(
                $request->all(),
                $rule
            );

            if ($validate->fails()) {
                return $this->responseErrors('Thao tác thất bại!', $validate->errors());
            }

            /** @var WrAssignTask $wr_approve_result */
            $wr_approve_result = WrAssignTask::query()->find($id);
            if (!$wr_approve_result->canBKSApproveResult()) {
                return $this->responseErrors('Không có quyền!');
            }
            $wr_import_result = WrImportResult::query()->where('wr_assign_task_id', $wr_approve_result->parent_id)->firstOrFail();
            $wr_import_result->status = WrImportResult::DANG_DUYET_KET_QUA;
            $wr_import_result->save();

            $wr_assign_task = $wr_import_result->wr_assign_task;
            $wr_assign_task->status = WrAssignTask::DANG_DUYET_KET_QUA;
            $wr_assign_task->save();

            $wr_approve_result->status = WrAssignTask::KQ_DANG_TAO;
            $wr_approve_result->bks_approve_comment = $request->bks_approve_comment;
            $wr_approve_result->save();

            $url = route('WrApproveResults.edit', $wr_approve_result->id, false);
            NotificationHelper::sendNotify($wr_approve_result->created_by, $url, auth()->user()->fullname. ' vừa không duyệt phiếu duyệt kết quả của bạn!');
            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }

    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        /** @var WrAssignTask $object */
        $object = WrAssignTask::findOrFail($id);
        if ($object->canEdit()) {
            $object->deleteAll();
        }
        return redirect()->route('WrAssignTasks.index');
    }

    public function getDataExecutor(Request $request)
    {
        $employee_ids = $request->ids ?? [];
        $wr_assigns = WrAssignTask::getDataExecutor($employee_ids);
        return $this->responseSuccess($wr_assigns);
    }

    public function hasProductExport($request) {
        $status = true;
        $data = [];
        foreach ($request->assembly as $product) {
            if ($product['exportable_id']) {
                if($product['exportable_type'] == ProductExportRequest::class) {
                    $product_export_request = ProductExportRequest::find($product['exportable_id']);
                    if ($product_export_request->status != ProductExportRequest::DA_HACH_TOAN) {
                        $status = false;
                        $data[$product['exportable_id']] = "Phiếu yêu cầu xuất hàng '<b>".$product['exportable_code']."</b>' chưa được hạch toán";
                    }
                } else if ($product['exportable_type'] == BorrowSellRequest::class) {
                    if (!BorrowSell::where('borrow_sell_request_id', $product['exportable_id'])->exists()) {
                        $status = false;
                        $data[$product['exportable_id']] = "Phiếu yêu cầu xuất bán hàng mượn '<b>".$product['exportable_code']."</b>' chưa được hạch toán";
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
