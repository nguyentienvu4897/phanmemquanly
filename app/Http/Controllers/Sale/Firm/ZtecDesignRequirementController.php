<?php

namespace App\Http\Controllers\Sale\Firm;

use App\Employee;
use App\ExcelExports\DesignRequirementExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\Firm\Order\ZTDesignRequirement;
use App\Http\Requests\Sale\Firm\Order\ZTDesignRequirementRequest;
use App\Http\Requests\Sale\Firm\Order\ZTPrincipleOrderStoreRequest;
use App\Http\Requests\Sale\Firm\Order\ZTPrincipleOrderUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WarrantyReport;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractArchTooth;
use App\Model\Sale\Firm\Contract\FirmContractBridgeTooth;
use App\Model\Sale\Firm\Contract\FirmContractInformationOrder;
use App\Model\Sale\Firm\Design\DesignRequirement;
use App\Model\Sale\Firm\Design\DesignRequirementProduct;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Services\Sale\Firm\Contract\ZTFirmContractService;
use App\Services\Sale\Firm\Contract\ZTFirmSupportAccountingService;
use App\Services\Sale\Firm\Order\ZTPrincipleOrderService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use stdClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Response;

class ZtecDesignRequirementController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.firm.design_requirements';


    /**
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        return view($this->view . '.index');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $designRequirements = DesignRequirement::searchByFilter($request);
        return Datatables::of($designRequirements)
            ->editColumn('created_at', function ($designRequirement) {
                return $designRequirement->created_at ? $designRequirement->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('clinic_name', function ($designRequirement) {
                return $designRequirement->clinic_name;
            })
            ->editColumn('patient_name', function ($designRequirement) {
                return $designRequirement->patient_name;
            })
            ->editColumn('zt_principle_order_id', function ($designRequirement) {
                return '<a href="' . route('zt.principleOrder.show',
                $designRequirement->zt_principle_order_id) . '" title="Xem">' . $designRequirement->zt_principle_order_code . '</a>';
            })
            ->editColumn('code', function ($designRequirement) {
                return '<a href="' . route('zt.designRequirement.show',
                        $designRequirement->id) . '" title="Xem">' . $designRequirement->code . '</a>';
            })
            ->editColumn('status', function ($designRequirement) {
                return getStatus($designRequirement->status, DesignRequirement::STATUSES);
            })->addColumn('action', function ($designRequirement) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($designRequirement->canEdit()) {
                    $result .= ' <a href="' . route('zt.designRequirement.edit',
                                $designRequirement->id) . '" title="Chỉnh sửa thiết kế" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Sửa thiết kế</a>';
                }
                if ($designRequirement->canDelete()) {
                    $result .= ' <a href="' . route('zt.designRequirement.delete',
                            $designRequirement->id) . '" title="Xóa thiết kế" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa thiết kế</a>';
                }
                
                if ($designRequirement->designRejection()) {
                    $result = $result.' <a href="javascript:void(0)" class="dropdown-item reject" title="Từ chối" data-id="'.$designRequirement->id.'"><i class="fa fa-angle-right"></i> Từ chối thiết kế</a>';
                }
                if ($designRequirement->designConfirm()) {
                    $result = $result.' <a href="' . route('zt.designRequirement.confirm',
                    $designRequirement->id) . '" class="dropdown-item confirm" title="Xác nhận thiết kế"><i class="fa fa-angle-right"></i> Xác nhận thiết kế</a>';
                }
                if ($designRequirement->designComplete()) {
                    $result = $result.' <a href="javascript:void(0)" class="dropdown-item complete" title="Xác nhận thiết kế"><i class="fa fa-angle-right"></i> Hoàn thành thiết kế</a>';
                }

                if ($designRequirement->canManufacture()) {
                    $result .= ' <a href="' . route('zt.manufactureRequirement.create', ['design' => $designRequirement->id]) . '" title="yêu cầu sản xuất" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>Tạo yêu cầu sản xuất</a>';
                }

                if (!in_array($designRequirement->status, [DesignRequirement::DANG_TAO, DesignRequirement::TU_CHOI_THIET_KE])) {
                    $result = $result . '
                        <a href="' . route('zt.principleOrder.print', $designRequirement->zt_principle_order_id) . '" data-id="' . $designRequirement->zt_principle_order_id . '" title="In yêu cầu thiết kế" class="dropdown-item" target="_blank">
                            <i class ="fa fa-angle-right"></i> In yêu cầu thiết kế
                        </a>
                    ';
                }
                
                $result = $result . '</div></div>';
                return $result;
            })->editColumn('created_by', function ($designRequirement) {
                return $designRequirement->employee_create->fullname;
            })->rawColumns(['code', 'zt_principle_order_id', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param ZTFirmContractService $firmContractService
     * @return Application|Factory|View
     */
    public function create(ZTFirmContractService $firmContractService)
    {
        // Lấy cung răng
        $archListI = FirmContract::archListI();
        $archListII = FirmContract::archListII();
        $medicalHistory = FirmContract::medicalHistory();
        $roar = FirmContract::roar();
        return view($this->view . '.create', compact([
            'archListI',
            'archListII',
            'medicalHistory',
            'roar'
        ]));
    }

    /**
     * @param ZTDesignRequirementRequest $request
     * @param ZTPrincipleOrderService $principleOrderService
     * @return JsonResponse
     */
    public function store(ZTDesignRequirementRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $object = new DesignRequirement();
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->zt_principle_order_id = $request->zt_principle_order_id;
            $object->zt_principle_order_code = $request->zt_principle_order_code;
            $object->sales_employee_id = $request->sales_employee_id;
            $object->sales_employee_name = $request->sales_employee_name;
            $object->sales_employee_ctv_id = $request->sales_employee_ctv_id;
            $object->sales_employee_ctv_name = $request->sales_employee_ctv_name;
            $object->docter_name = $request->docter_name;
            $object->docter_phone = $request->docter_phone;
            $object->clinic_name = $request->clinic_name;
            $object->clinic_address = $request->clinic_address;
            $object->patient_name = $request->patient_name;
            $object->patient_gender = $request->patient_gender;
            $object->patient_mobile = $request->patient_mobile;
            $object->patient_address = $request->patient_address;
            $object->patient_birthday = $request->patient_birthday;
            $object->patient_order_date = $request->patient_order_date;
            $object->patient_delivery_date = $request->patient_delivery_date;
            $object->patient_note = $request->patient_note;
            $object->tooth_color_id = $request->tooth_color_id;
            $object->color_guide = $request->color_guide;
            $object->tooth_pulp_color_id = $request->tooth_pulp_color_id;
            $object->fake_gum_color_id = $request->fake_gum_color_id;
            $object->desired_dental = $request->desired_dental;
            $object->color_id = $request->color_id;
            $object->open_biting = $request->open_biting;
            $object->medicals = isset($request->medicals) ? json_encode($request->medicals) : null;
            $object->roars = isset($request->roars) ? json_encode($request->roars) : null;

            $results = [];
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'zt_information_order');
                $results[] = $object->attachments;
                
            }
            if ($request->job_application_file) {
                $results[] = $request->job_application_file;
            }
            if ($results)  {
                $object->attachments = join(', ', $results);
            }
            
            $object->save();
            $object->generateCode();
            $object->syncDetails($request->info_final_products);
            $json = new stdClass();
            $json->success = true;
            $json->message = "Tạo yêu cầu thiết kế thành công";
            if ($object->status == 2) {
                $permission = 'Duyệt yêu cầu thiết kế';
                $employees = Employee::permission($permission);
                $employees->leftJoin('employee_infos', 'employee_infos.id', '=', 'employees.employee_info_id')
                    ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
                    ->where('employees.status', 1);
                $employees = $employees->select(['employee_infos.fullname as name', 'employee_infos.code', 'employees.id', 'departments.name as department_name', 'departments.id as department_id'])
                    ->with([
                        'roles' => function ($query) use ($request) {
                            $query->orderBy('employee_has_roles.position');
                            if ($request->role_by_company_current == "true") {
                                $query->where('company_id', Auth::user()->info->company_id);
                            }
                        }
                    ])
                    ->get();
                foreach ($employees as $employee) {
                    $notification = new Notification();
                    $notification->url = route("zt.designRequirement.show", $object->id, false);
                    $notification->content = "Bạn có một yêu cầu thiết kế cần duyệt từ " . Auth::user()->fullname;
                    $notification->status = 0;
                    $notification->receiver_id = $employee->id;
                    $notification->created_by = Auth::user()->id;

                    $notification->save();

                    Redis::publish("user_notification_" . $employee->id, messageFromNotification($notification));
                    $json->message = "Yêu cầu thiết kế của bạn đã được gửi";
                }
            }
            DB::commit();

            return Response::json($json);
            return $this->responseSuccess($object, 'Tạo yêu cầu thiết kế thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param ZTFirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function show(ZTFirmContractService $firmContractService, $id)
    {
        $object = DesignRequirement::query()->findOrFail($id);
        if (!$object->canView()) {
            return view('not_found');
        }
        $data = $object->getForShow($object->id);

        $data['medicals']= $data['medicals'] ? json_decode($data['medicals'], true) : [];
        $data['roars'] = $data['roars'] ? json_decode($data['roars'], true) : [];

        // Lấy thông tin đặt hàng
        // $informationOrder = FirmContractInformationOrder::where('firm_contract_id', $object->zt_principle_order_id)->first()->toArray();
        // if ($informationOrder) {
        //     $data['medicals']= $informationOrder['medicals'] ? json_decode($informationOrder['medicals'], true) : [];
        //     $data['roars'] = $informationOrder['roars'] ? json_decode($informationOrder['roars'], true) : [];
        //     $data['tooth_color_id'] = $informationOrder['tooth_color_id'] ?? NULL;
        // }
        $archListI = FirmContract::archListI();
        $archListII = FirmContract::archListII();
        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $object->zt_principle_order_id)
                ->whereIn('supply', [1, 2])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListI as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListI[$key]['product_id'] = $arc['product_id'];
                    $archListI[$key]['jaw'] = $arc['jaw'];
                }
            }
        }

        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $object->zt_principle_order_id)
                ->whereIn('supply', [3, 4])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListII as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListII[$key]['product_id'] = $arc['product_id'];
                    $archListII[$key]['jaw'] = $arc['jaw'];
                }
            }
        }

        $selectedIds = FirmContractBridgeTooth::query()->where('firm_contract_id', $object->zt_principle_order_id)->pluck('id_number')->toArray();

        $supply1 = [];
        $supply2 = [];
        $supply3 = [];
        $supply4 = [];

        foreach ($archListI as $ar) {
            if ($ar['supply'] == 1) {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply1[] = $ar['id'];
                }
            } else {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply2[] = $ar['id'];
                }
            }

        }

        foreach ($archListII as $ar) {
            if ($ar['supply'] == 3) {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply3[] = $ar['id'];
                }
            } else {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply4[] = $ar['id'];
                }
            }
        }

        $supply1 = $this->arrayConsecutive($supply1);
        $supply2 = $this->arrayConsecutive($supply2);
        $supply3 = $this->arrayConsecutive($supply3);
        $supply4 = $this->arrayConsecutive($supply4);

        foreach ($archListI as $ki => $ar) {
            $isSelected = '';
            if ($ar['supply'] == 1) {
                foreach ($supply1 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            } else {
                foreach ($supply2 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            }
            $archListI[$ki]['isSelected'] = $isSelected;
        }


        foreach ($archListII as $k => $ar) {
            $isSelected = '';
            if ($ar['supply'] == 3) {
                foreach ($supply3 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            } else {
                foreach ($supply4 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            }
            $archListII[$k]['isSelected'] = $isSelected;
        }
        $data['archListI'] = $archListI;
        $data['archListII'] = $archListII;
        $medicalHistory = FirmContract::medicalHistory();
        $roar = FirmContract::roar();
        return view(
            $this->view . '.show',
            compact([
                'data',
                'archListI',
                'archListII',
                'medicalHistory',
                'roar',
                'selectedIds',
                'object'
            ])
        );
    }

    /**
     * @param ZTFirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(ZTFirmContractService $firmContractService, $id)
    {
        $object = DesignRequirement::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $data = $object->getDataForEdit($object->id);

        $data['medicals']= $data['medicals'] ? json_decode($data['medicals'], true) : [];
        $data['roars'] = $data['roars'] ? json_decode($data['roars'], true) : [];

        // Lấy thông tin đặt hàng
        $informationOrder = FirmContractInformationOrder::where('firm_contract_id', $object->zt_principle_order_id)->first()->toArray();
        if ($informationOrder) {
            $data['medicals']= $informationOrder['medicals'] ? json_decode($informationOrder['medicals'], true) : [];
            $data['roars'] = $informationOrder['roars'] ? json_decode($informationOrder['roars'], true) : [];
            $data['tooth_color_id'] = $informationOrder['tooth_color_id'] ?? NULL;
        }
        $archListI = FirmContract::archListI();
        $archListII = FirmContract::archListII();
        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $object->zt_principle_order_id)
                ->whereIn('supply', [1, 2])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListI as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListI[$key]['product_id'] = $arc['product_id'];
                    $archListI[$key]['jaw'] = $arc['jaw'];
                }
            }
        }

        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $object->zt_principle_order_id)
                ->whereIn('supply', [3, 4])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListII as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListII[$key]['product_id'] = $arc['product_id'];
                    $archListII[$key]['jaw'] = $arc['jaw'];
                }
            }
        }

        $selectedIds = FirmContractBridgeTooth::query()->where('firm_contract_id', $object->zt_principle_order_id)->pluck('id_number')->toArray();
        
        $supply1 = [];
        $supply2 = [];
        $supply3 = [];
        $supply4 = [];

        foreach ($archListI as $ar) {
            if ($ar['supply'] == 1) {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply1[] = $ar['id'];
                }
            } else {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply2[] = $ar['id'];
                }
            }

        }

        foreach ($archListII as $ar) {
            if ($ar['supply'] == 3) {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply3[] = $ar['id'];
                }
            } else {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply4[] = $ar['id'];
                }
            }
        }

        $supply1 = $this->arrayConsecutive($supply1);
        $supply2 = $this->arrayConsecutive($supply2);
        $supply3 = $this->arrayConsecutive($supply3);
        $supply4 = $this->arrayConsecutive($supply4);

        foreach ($archListI as $ki => $ar) {
            $isSelected = '';
            if ($ar['supply'] == 1) {
                foreach ($supply1 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            } else {
                foreach ($supply2 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            }
            $archListI[$ki]['isSelected'] = $isSelected;
        }


        foreach ($archListII as $k => $ar) {
            $isSelected = '';
            if ($ar['supply'] == 3) {
                foreach ($supply3 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            } else {
                foreach ($supply4 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            }
            $archListII[$k]['isSelected'] = $isSelected;
        }

        $medicalHistory = FirmContract::medicalHistory();
        $roar = FirmContract::roar();

        $data['archListI'] = $archListI;
        $data['archListII'] = $archListII;
        return view(
            $this->view . '.edit',
            compact([
                'data',
                'archListI',
                'archListII',
                'medicalHistory',
                'roar',
                'selectedIds'
            ])
        );
    }

    /**
     * @param $id
     * @param ZTPrincipleOrderUpdateRequest $request
     * @param ZTPrincipleOrderService $principleOrderService
     * @return Application|Factory|JsonResponse|View
     */
    public function update($id, ZTDesignRequirementRequest $request)
    {
        $object = DesignRequirement::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->zt_principle_order_id = $request->zt_principle_order_id;
            $object->zt_principle_order_code = $request->zt_principle_order_code;
            $object->sales_employee_id = $request->sales_employee_id;
            $object->sales_employee_name = $request->sales_employee_name;
            $object->sales_employee_ctv_id = $request->sales_employee_ctv_id;
            $object->sales_employee_ctv_name = $request->sales_employee_ctv_name;
            $object->docter_name = $request->docter_name;
            $object->docter_phone = $request->docter_phone;
            $object->clinic_name = $request->clinic_name;
            $object->clinic_address = $request->clinic_address;
            $object->patient_name = $request->patient_name;
            $object->patient_gender = $request->patient_gender;
            $object->patient_mobile = $request->patient_mobile;
            $object->patient_address = $request->patient_address;
            $object->patient_birthday = $request->patient_birthday;
            $object->patient_order_date = $request->patient_order_date;
            $object->patient_delivery_date = $request->patient_delivery_date;
            $object->patient_note = $request->patient_note;
            $object->tooth_color_id = $request->tooth_color_id;
            $object->color_guide = $request->color_guide;
            $object->tooth_pulp_color_id = $request->tooth_pulp_color_id;
            $object->fake_gum_color_id = $request->fake_gum_color_id;
            $object->desired_dental = $request->desired_dental;
            $object->color_id = $request->color_id;
            $object->open_biting = $request->open_biting;
            $object->medicals = isset($request->medicals) ? json_encode($request->medicals) : null;
            $object->roars = isset($request->roars) ? json_encode($request->roars) : null;

            $results = [];
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'zt_information_order');
                $results[] = $object->attachments;
                
            }
            if ($request->job_application_file) {
                $results[] = $request->job_application_file;
            }
            if ($results)  {
                $object->attachments = join(', ', $results);
            }
            
            $object->save();
            $object->syncDetails($request->info_final_products);
            $json = new stdClass();
            $json->success = true;
            $json->message = "Chỉnh sửa yêu cầu thiết kế thành công";
            if ($object->status == 2) {
                $permission = 'Duyệt yêu cầu thiết kế';
                $employees = Employee::permission($permission);
                $employees->leftJoin('employee_infos', 'employee_infos.id', '=', 'employees.employee_info_id')
                    ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
                    ->where('employees.status', 1);
                $employees = $employees->select(['employee_infos.fullname as name', 'employee_infos.code', 'employees.id', 'departments.name as department_name', 'departments.id as department_id'])
                    ->with([
                        'roles' => function ($query) use ($request) {
                            $query->orderBy('employee_has_roles.position');
                            if ($request->role_by_company_current == "true") {
                                $query->where('company_id', Auth::user()->info->company_id);
                            }
                        }
                    ])
                    ->get();
                foreach ($employees as $employee) {
                    $notification = new Notification();
                    $notification->url = route("zt.designRequirement.show", $object->id, false);
                    $notification->content = "Bạn có một yêu cầu thiết kế cần duyệt từ " . Auth::user()->fullname;
                    $notification->status = 0;
                    $notification->receiver_id = $employee->id;
                    $notification->created_by = Auth::user()->id;

                    $notification->save();

                    Redis::publish("user_notification_" . $employee->id, messageFromNotification($notification));
                    $json->message = "Yêu cầu của bạn đã được gửi";
                }
            }
            DB::commit();

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
        
    }


    public function reject(Request $request, $id)
    {
        $design = DesignRequirement::query()->findOrFail($id);
        if (!$design->designRejection()) {
            return $this->responseErrors('Bạn không có quyền thực hiện hành động này!');
        }
        $current_user = auth()->user();
        $design->status = DesignRequirement::TU_CHOI_THIET_KE;
        $design->approved_comment = $request->approved_comment;
        $design->approved_by = null;
        $design->save();
        $url = route("zt.designRequirement.show", $design->id, false);
        $content = $current_user->fullname . " từ chối thiết kế của bạn.";
        NotificationHelper::sendNotify($design->created_by, $url, $content);
        return $this->responseSuccess("Thành công!");

    }

    public function confirm(Request $request, $id)
    {

        $design = DesignRequirement::query()->findOrFail($id);
        if (!$design->designConfirm()) {
            return $this->responseErrors('Bạn không có quyền thực hiện hành động này!');
        }
        $current_user = auth()->user();
        $design->status = DesignRequirement::DANG_THIET_KE;
       // $design->approved_comment = $request->approved_comment;
        $design->approved_by = auth()->user()->id;
        $design->approved_time = Carbon::now();
        $design->save();
        $url = route("zt.designRequirement.show", $design->id, false);
        $content = $current_user->fullname . " Xác nhận thiết kế của bạn.";
        NotificationHelper::sendNotify($design->created_by, $url, $content);

        $message = array(
            "message" => "Xác nhận thiết kế thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('zt.designRequirement.index')->with($message);

    }


    public function complete(Request $request, $id)
    {
        $json = new stdClass();
        $object = DesignRequirement::findOrFail($id);
        if (!$object->designComplete()) {
            $json->success = false;
            $json->message = "Bạn không có quyền thực hiện hành động này!";
            return Response::json($json);
        };

        if ($object->attachments) {
            $rule = [
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip,docx,doc,xls,xlsx|max:30240'
            ];
        } else {
            $rule = [
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png,zip,docx,doc,xls,xlsx|max:30240'
            ];
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Hoàn thành thiết kế thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object->status = DesignRequirement::CHO_SAN_XUAT;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'zt_information_order');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();
            $current_user = auth()->user();
            $url = route("zt.designRequirement.show", $object->id, false);
            $content = $current_user->fullname . " hoàn thành thiết kế của bạn.";
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            DB::commit();
            $json->success = true;
            $json->message = "Thao tác thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = DesignRequirement::findOrFail($id);
        if (!$req->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $req->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->attachments = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;
        return Response::json($json);
    }

    public function updateFile(Request $request, $id)
    {
        $object = DesignRequirement::findOrFail($id);
        $rule = [
            'attachments.*' => 'nullable|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];
        $messages = [
            'attachments.*.max' => 'File đính kèm không được quá 13 MB.',
            'attachments.*.mimes' => 'File đính kèm phải là file PDF, PNG, JPG, DOCX, DOC, XLS, XLSX, JPEG.',
            'attachments.*.required' => 'Bắt buộc phải đính kèm.',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $messages
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật file thất bại!', $validate->errors());
        }
        DB::beginTransaction();
        try {
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'zt_information_order');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            DB::commit();
            return $this->responseSuccess($object, 'Cập nhật file thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id) {
        $object = DesignRequirement::findOrFail($id);
        if (!$object->canDelete()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        DesignRequirementProduct::where('design_requirement_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thiết kế thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('zt.designRequirement.index')->with($message);
    }


    /**
     * @param ZTFirmContractService $firmContractService
     * @param $id
     * @return JsonResponse
     */
    public function getDataForPrincipleOrder($id): JsonResponse
    {
        $object = DesignRequirement::query()->findOrFail($id);
        $data = $object->getForShow($object->id);

        $data['medicals']= $data['medicals'] ? json_decode($data['medicals'], true) : [];
        $data['roars'] = $data['roars'] ? json_decode($data['roars'], true) : [];

        $archListI = FirmContract::archListI();
        $archListII = FirmContract::archListII();
        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $object->zt_principle_order_id)
                ->whereIn('supply', [1, 2])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListI as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListI[$key]['product_id'] = $arc['product_id'];
                    $archListI[$key]['jaw'] = $arc['jaw'];
                }
            }
        }

        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $object->zt_principle_order_id)
                ->whereIn('supply', [3, 4])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListII as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListII[$key]['product_id'] = $arc['product_id'];
                    $archListII[$key]['jaw'] = $arc['jaw'];
                }
            }
        }

        $selectedIds = FirmContractBridgeTooth::query()->where('firm_contract_id', $object->zt_principle_order_id)->pluck('id_number')->toArray();
        $supply1 = [];
        $supply2 = [];
        $supply3 = [];
        $supply4 = [];

        foreach ($archListI as $ar) {
            if ($ar['supply'] == 1) {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply1[] = $ar['id'];
                }
            } else {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply2[] = $ar['id'];
                }
            }

        }

        foreach ($archListII as $ar) {
            if ($ar['supply'] == 3) {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply3[] = $ar['id'];
                }
            } else {
                if (in_array($ar['id'], $selectedIds)) {
                    $supply4[] = $ar['id'];
                }
            }
        }

        $supply1 = $this->arrayConsecutive($supply1);
        $supply2 = $this->arrayConsecutive($supply2);
        $supply3 = $this->arrayConsecutive($supply3);
        $supply4 = $this->arrayConsecutive($supply4);

        foreach ($archListI as $ki => $ar) {
            $isSelected = '';
            if ($ar['supply'] == 1) {
                foreach ($supply1 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            } else {
                foreach ($supply2 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            }
            $archListI[$ki]['isSelected'] = $isSelected;
        }


        foreach ($archListII as $k => $ar) {
            $isSelected = '';
            if ($ar['supply'] == 3) {
                foreach ($supply3 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            } else {
                foreach ($supply4 as $s) {
                    if (in_array($ar['id'], $s)) {
                        if (count($s) == 1) {
                            $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;border-right: 2px solid red !important;';
                        } else {
                            $key = array_search($ar['id'], $s);
                            if ($key === 0) {
                                $isSelected = 'border-top: 2px solid red !important;border-left: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } elseif ($key === count($s) - 1) {
                                $isSelected = 'border-top: 2px solid red !important;border-right: 2px solid red !important;border-bottom: 2px solid red !important;';
                            } else {
                                $isSelected = 'border-top: 2px solid red !important; border-bottom: 2px solid red !important;';
                            }
                        }
                    }
                }
            }
            $archListII[$k]['isSelected'] = $isSelected;
        }
        $data['archListI'] = $archListI;
        $data['archListII'] = $archListII;

        //$collaborators = $data['collaborators'];
        return $this->responseSuccess($data);
    }

    public function printList(Request $request) {
        $data = DesignRequirement::searchByFilter($request)->get();
        $result['CHI_TIET'] = DesignRequirement::getTableList($data);
        $result['HEADER'] = auth()->user()->info->company->header;
        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_THIET_KE);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = DesignRequirement::searchByFilter($request)->get();
        $result['CHI_TIET'] = DesignRequirement::getTableList($data);
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['COLSPAN'] = 7;

        return (new DesignRequirementExcel())
            ->forData($result)
            ->download('danh_sach_yeu_cau_thiet_ke.xlsx');
    }

    public function arrayConsecutive($data) {
        $result = [];
        $currentGroup = [];
        foreach ($data as $key => $value) {
            // Nếu mảng con hiện tại rỗng, thêm giá trị đầu tiên vào
            if (empty($currentGroup)) {
                $currentGroup[] = $value;
            } else {
                // Lấy giá trị cuối cùng của mảng con hiện tại
                $lastValue = end($currentGroup);

                // Kiểm tra nếu giá trị hiện tại liên tiếp với giá trị cuối cùng
                if ($value === $lastValue + 1) {
                    $currentGroup[] = $value;
                } else {
                    // Nếu không liên tiếp, thêm mảng con hiện tại vào mảng kết quả
                    $result[] = $currentGroup;
                    // Tạo một mảng con mới bắt đầu với giá trị hiện tại
                    $currentGroup = [$value];
                }
            }
        }

        // Thêm nhóm cuối cùng vào kết quả
        if (!empty($currentGroup)) {
            $result[] = $currentGroup;
        }
        return $result;
    }

}
