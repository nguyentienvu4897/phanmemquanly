<?php

namespace App\Http\Controllers\Sale\Firm;

use App\Employee;
use App\ExcelExports\ManufactureRequirementExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\Firm\Order\ZTDesignRequirement;
use App\Http\Requests\Sale\Firm\Order\ZTManufactureRequirementRequest;
use App\Http\Requests\Sale\Firm\Order\ZTPrincipleOrderStoreRequest;
use App\Http\Requests\Sale\Firm\Order\ZTPrincipleOrderUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WarrantyReport;
use App\Model\Product\CodeColor;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractArchTooth;
use App\Model\Sale\Firm\Contract\FirmContractBridgeTooth;
use App\Model\Sale\Firm\Contract\FirmContractInformationOrder;
use App\Model\Sale\Firm\Design\DesignRequirement;
use App\Model\Sale\Firm\Design\ManufactureRequirement;
use App\Model\Sale\Firm\Design\DesignRequirementProduct;
use App\Model\Sale\Firm\Design\ManufactureRequirementProduct;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Services\PrintTemplate\ZTFirmContractPrint;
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

class ZtecManufactureRequirementController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.firm.manufacture_requirements';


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
        $objects = ManufactureRequirement::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('clinic_name', function ($object) {
                return $object->clinic_name;
            })
            ->editColumn('patient_name', function ($object) {
                return $object->patient_name;
            })
            ->editColumn('zt_principle_order_id', function ($object) {
                return '<a href="' . route('zt.principleOrder.show',
                $object->zt_principle_order_id) . '" title="Xem">' . $object->zt_principle_order_code . '</a>';
            })
            ->editColumn('code', function ($object) {

                return '<a href="' . route('zt.manufactureRequirement.show',
                        $object->m_id) . '" title="Xem">' . $object->m_code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ManufactureRequirement::STATUSES);
            })->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result .= ' <a href="' . route('zt.manufactureRequirement.edit',
                                $object->m_id) . '" title="Chỉnh sửa thiết kế" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>   Sửa sản xuất</a>';
                }
                if ($object->canDelete()) {
                    $result .= ' <a href="' . route('zt.manufactureRequirement.delete',
                            $object->m_id) . '" title="Xóa thiết kế" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa sản xuất</a>';
                }

                if ($object->canImport()) {
                    $result = $result. ' <a href="'.route('productImportRequest.create').'?type=16&ztec_manufacture_requirement_id='.$object->m_id.'" class="dropdown-item" title="Yêu cầu nhập hàng"><i class="fa fa-angle-right"></i> Yêu cầu nhập hàng</a>';
                }

                $result = $result . '
                    <a href="' . route('zt.manufactureRequirement.print', $object->id) . '" data-id="' . $object->id . '" title="In phiếu đặt xưởng" class="dropdown-item" target="_blank">
                        <i class ="fa fa-angle-right"></i> In phiếu đặt xưởng
                    </a>
                ';

                $result = $result . '</div></div>';
                return $result;
            })->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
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
     * @param ZTManufactureRequirementRequest $request
     * @param ZTPrincipleOrderService $principleOrderService
     * @return JsonResponse
     */
    public function store(ZTManufactureRequirementRequest $request): JsonResponse
    {
        $json = new stdClass();
        if ($request->design_requirement_id) {
            $data = ManufactureRequirement::query()->where('design_requirement_id', $request->design_requirement_id)->first();
            if ($data) {
                $json->success = false;
                $json->message = "Yêu cầu thiết kế này đã có sản xuất!";
                return Response::json($json);
            }
        }
        DB::beginTransaction();
        try {
            $input = $request->all();
            $object = new ManufactureRequirement();
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->design_requirement_id = $request->design_requirement_id;
            $object->supplier_id = $request->supplier_id;
            $object->set_time = Carbon::createFromFormat('H:i d/m/Y', $request->set_time)->format('Y-m-d H:i:s');
            $object->sample_received = Carbon::createFromFormat('H:i d/m/Y', $request->sample_received)->format('Y-m-d H:i:s');
            $object->completed_received = Carbon::createFromFormat('H:i d/m/Y', $request->completed_received)->format('Y-m-d H:i:s');
            $object->request = $input['request'];
            $object->save();
            $object->generateCode();
            $object->syncDetails($request->products);
            $json->success = true;
            $json->message = "Tạo yêu cầu sản xuất thành công";
            $design = DesignRequirement::where('id', $request->design_requirement_id)->first();
            if ( $object->status == 1) {
                $design->status = DesignRequirement::DANG_SAN_XUAT;
            } else if ($object->status == 2) {
                $design->status = DesignRequirement::DA_SAN_XUAT;
            }
            $design->save();
            DB::commit();
            return Response::json($json);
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
        $object = ManufactureRequirement::query()->findOrFail($id);
        if (!$object->canView()) {
            return view('not_found');
        }
        $data = $object->getForShow($object->id);

        $designFist = DesignRequirement::query()->findOrFail($object->design_requirement_id);
        $design = $designFist->getForShow($designFist->id);

        $design['medicals']= $design['medicals'] ? json_decode($design['medicals'], true) : [];
        $design['roars'] = $design['roars'] ? json_decode($design['roars'], true) : [];

        $archListI = FirmContract::archListI();
        $archListII = FirmContract::archListII();
        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $designFist->zt_principle_order_id)
                ->where('supply', [1, 2])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListI as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListI[$key]['product_id'] = $arc['product_id'];
                    $archListI[$key]['jaw'] = $arc['jaw'];
                }
            }
        }

        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $designFist->zt_principle_order_id)
                ->where('supply', [3, 4])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListII as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListII[$key]['product_id'] = $arc['product_id'];
                    $archListII[$key]['jaw'] = $arc['jaw'];
                }
            }
        }
        $selectedIds = FirmContractBridgeTooth::query()->where('firm_contract_id', $designFist->zt_principle_order_id)->pluck('id_number')->toArray();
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
        $design['archListI'] = $archListI;
        $design['archListII'] = $archListII;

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
                'object',
                'design'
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
        $object = ManufactureRequirement::query()->findOrFail($id);
        if (!$object->canView()) {
            return view('not_found');
        }
        $data = $object->getForShow($object->id);

        $designFist = DesignRequirement::query()->findOrFail($object->design_requirement_id);
        $design = $designFist->getForShow($designFist->id);

        $design['medicals']= $design['medicals'] ? json_decode($design['medicals'], true) : [];
        $design['roars'] = $design['roars'] ? json_decode($design['roars'], true) : [];

        $archListI = FirmContract::archListI();
        $archListII = FirmContract::archListII();
        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $designFist->zt_principle_order_id)
                ->where('supply', [1, 2])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListI as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListI[$key]['product_id'] = $arc['product_id'];
                    $archListI[$key]['jaw'] = $arc['jaw'];
                }
            }
        }

        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $designFist->zt_principle_order_id)
                ->where('supply', [3, 4])
                ->get();
        foreach ($archTooths as $arc) {
            foreach ($archListII as $key => $ai) {
                if ($ai['id'] == $arc['id_number']) {
                    $archListII[$key]['product_id'] = $arc['product_id'];
                    $archListII[$key]['jaw'] = $arc['jaw'];
                }
            }
        }
        $selectedIds = FirmContractBridgeTooth::query()->where('firm_contract_id', $designFist->zt_principle_order_id)->pluck('id_number')->toArray();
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
        $design['archListI'] = $archListI;
        $design['archListII'] = $archListII;

        $medicalHistory = FirmContract::medicalHistory();
        $roar = FirmContract::roar();
        return view(
            $this->view . '.edit',
            compact([
                'data',
                'archListI',
                'archListII',
                'medicalHistory',
                'roar',
                'object',
                'design'
            ])
        );
    }

    /**
     * @param $id
     * @param ZTPrincipleOrderUpdateRequest $request
     * @param ZTPrincipleOrderService $principleOrderService
     * @return Application|Factory|JsonResponse|View
     */
    public function update($id, ZTManufactureRequirementRequest $request)
    {
        $object = ManufactureRequirement::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }

        DB::beginTransaction();
        try {
            $input = $request->all();
            $object->status = $request->status;
            $object->design_requirement_id = $request->design_requirement_id;
            $object->supplier_id = $request->supplier_id;
            $object->set_time = Carbon::createFromFormat('H:i d/m/Y', $request->set_time)->format('Y-m-d H:i:s');
            $object->sample_received = Carbon::createFromFormat('H:i d/m/Y', $request->sample_received)->format('Y-m-d H:i:s');
            $object->completed_received = Carbon::createFromFormat('H:i d/m/Y', $request->completed_received)->format('Y-m-d H:i:s');
            $object->request = $input['request'];
            $object->save();
            $object->syncDetails($request->products);
            $design = DesignRequirement::where('id', $request->design_requirement_id)->first();
            if ($object->status == 2) {
                $design->status = DesignRequirement::DA_SAN_XUAT;
            }
            $design->save();
            $json = new stdClass();
            $json->success = true;
            $json->message = "Chỉnh sửa yêu cầu sản xuất thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }

    }

    public function complete(Request $request, $id)
    {
        $json = new stdClass();
        $object = ManufactureRequirement::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền thực hiện hành động này!";
            return Response::json($json);
        };

        DB::beginTransaction();
        try {
            $object->status = ManufactureRequirement::DA_DUYET;
            $object->approved_comment = $request->approved_comment;
            $object->approved_time = Carbon::now();
            $object->approved_by = Auth::user()->id;
            $object->save();
            $current_user = auth()->user();
            $url = route("zt.designRequirement.show", $object->id, false);
            $content = $current_user->fullname . " Duyệt sản xuất của bạn.";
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
        $req = ManufactureRequirement::findOrFail($id);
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
        $object = ManufactureRequirement::findOrFail($id);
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
        $object = ManufactureRequirement::findOrFail($id);
        if (!$object->canDelete()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        ManufactureRequirementProduct::where('manufacture_requirement_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu sản xuất thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('zt.manufactureRequirement.index')->with($message);
    }

    public function getDataForImport($id) {
        $object = ManufactureRequirement::findOrFail($id);
        if (!$object->canImport()) return $this->responseErrors('Không có quyền');
        $result = ManufactureRequirement::getDataForProductImport($id);

        return $this->responseSuccess($result);
    }

    public function printList(Request $request) {
        $data = ManufactureRequirement::searchByFilter($request)->get();
        $result['CHI_TIET'] = ManufactureRequirement::getTableList($data);
        $result['HEADER'] = auth()->user()->info->company->header;
        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_SAN_XUAT);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ManufactureRequirement::searchByFilter($request)->get();
        $result['CHI_TIET'] = ManufactureRequirement::getTableList($data);
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['COLSPAN'] = 8;

        return (new ManufactureRequirementExcel())
            ->forData($result)
            ->download('danh_sach_yeu_cau_san_xuat.xlsx');
    }

    /**
     * @param $id
     * @param FirmContractPrint $printService
     * @return Application|Factory|View
     */
    public function print($id, ZTFirmContractPrint $printService)
    {
        $object = ManufactureRequirement::with([
            'design_requirement.principle_order',
            'products'
        ])->findOrFail($id);
        $firm_contract_id = object_get($object, 'design_requirement.principle_order.id');
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($firm_contract_id);
        $firmContractService = new ZTFirmContractService();
        $parent_contract = $firmContractService->getDataForPrincipleOrder($firm_contract->parent_contract_id);
        list($templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->ztPrepareDataForCreate();
        //list($department_main, $departments_support) = $firmContractService->prepareDepartmentEmp($firm_contract->parent_contract_id, $firm_contract);
        $data = $firmContractService->getDataForShow($firm_contract->id);
        $data['department_main'] = $department_main;
        $data['departments_support'] = $departments_support;
        $contract_type = FirmContract::DON_HANG_NGUYEN_TAC;
        $firm_contract->getLogApproves($firm_contract->id, FirmContract::class);
        $data['log_approves'] = $firm_contract->log_approves;
        $data['docter_name'] = $data['parent_contract']['customer_contact_name'] ?? '';
        $data['docter_phone'] = $data['parent_contract']['customer_contact_phone'] ?? '';
        $data['clinic_name'] = $data['parent_contract']['customer_name'] ?? '';
        $data['clinic_address'] = $data['parent_contract']['customer_address'] ?? '';
        $department_lead_approve_principle_order = auth()->user()->info->department->department_lead_approve_principle_order ?? false;

        // Lấy thông tin đặt hàng
        $informationOrder = FirmContractInformationOrder::where('firm_contract_id', $firm_contract->id)->first()->toArray();
        if ($informationOrder) {
            $data['is_patient'] = $informationOrder['is_patient'];
            $data['job_application_file'] = $informationOrder['job_application_file'] ?? '';
            $data['patient_name']= $informationOrder['patient_name'] ?? '';
            $data['patient_gender'] = $informationOrder['patient_gender'] ?? '';
            $data['patient_mobile'] = $informationOrder['patient_mobile'] ?? '';
            $data['patient_birthday']= $informationOrder['patient_birthday'] ?? NULL;
            $data['patient_order_date'] = $informationOrder['patient_order_date'] ?? NULL;
            $data['patient_order_date'] = $informationOrder['patient_order_date'] ?? NULL;
            $data['patient_delivery_date'] = $informationOrder['patient_delivery_date'] ?? NULL;
            $data['medicals']= $informationOrder['medicals'] ? json_decode($informationOrder['medicals'], true) : [];
            $data['roars'] = $informationOrder['roars'] ? json_decode($informationOrder['roars'], true) : [];
            $data['patient_note']= $informationOrder['patient_note'] ?? NULL;
            $data['tooth_color_id'] = $informationOrder['tooth_color_id'] ?? NULL;
            $data['color_guide'] = $informationOrder['color_guide'] ?? NULL;
            $data['tooth_pulp_color_id'] = $informationOrder['tooth_pulp_color_id'] ?? NULL;
            $data['fake_gum_color_id']= $informationOrder['fake_gum_color_id'] ?? NULL;
            $data['desired_dental'] = $informationOrder['desired_dental'] ?? NULL;
            $data['color_id'] = $informationOrder['color_id'] ?? NULL;
            $data['open_biting'] = $informationOrder['open_biting'] ?? NULL;
            $data['patient_address'] = $informationOrder['patient_address'] ?? NULL;
        }
        $codeColor = CodeColor::getForDataSelect();
        $data['tooth_color_name'] = $codeColor[$data['tooth_color_id']] ?? '';
        $data['tooth_pulp_color_name'] = $codeColor[$data['tooth_pulp_color_id']] ?? '';
        $data['fake_gum_color_name'] = $codeColor[$data['fake_gum_color_id']] ?? '';
        $data['color_name'] = $codeColor[$data['color_id']] ?? '';

        $archListI = FirmContract::archListI();
        $archListII = FirmContract::archListII();
        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $firm_contract->id)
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

        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $firm_contract->id)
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
        $data['archListI'] = $archListI;
        $data['archListII'] = $archListII;

        $final_products = [];
        foreach ($data['tabs'] as $tabs) {
            foreach ($tabs['products'] as $products) {
                if ($products['quantity'] > 0) {
                    if (!($final_products[$products['product_id']] ?? '')) {
                        $final_products[$products['product_id']] = $products;
                    }
                }
            }
        }
        $data['info_final_products'] = array_values($final_products);
        $selectedIds = FirmContractBridgeTooth::query()->where('firm_contract_id', $firm_contract->id)->pluck('id_number')->toArray();

        $medicalHistory = FirmContract::medicalHistory();
        $roar = FirmContract::roar();

        $dataPrint = [];
        $createdBy = Employee::query()->findOrFail(auth()->id());
       // $dataPrint['HEADER'] = isset($createdBy) ? $createdBy->info->company->logo : '';
        $dataPrint['HEADER'] = auth()->user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DAT_HANG_NHA_KHOA)->firstOrFail();
        $template = fillReport($template->template, $dataPrint);
        $template = clearNull($template);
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

        //return view('print', compact('template'));
        return view(
            $this->view . '.print_manufacture',
            compact([
                'object',
                'data',
                'parent_contract',
                'provinces',
                'firm_contract',
                'archListI',
                'archListII',
                'medicalHistory',
                'roar',
                'selectedIds',
                'template'
            ])
        );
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
