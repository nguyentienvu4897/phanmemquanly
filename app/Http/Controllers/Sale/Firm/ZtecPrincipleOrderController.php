<?php

namespace App\Http\Controllers\Sale\Firm;

use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\Firm\Order\ZTPrincipleOrderStoreRequest;
use App\Http\Requests\Sale\Firm\Order\ZTPrincipleOrderUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Product\CodeColor;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractArchTooth;
use App\Model\Sale\Firm\Contract\FirmContractBridgeTooth;
use App\Model\Sale\Firm\Contract\FirmContractInformationOrder;
use App\Model\Sale\Firm\Design\DesignRequirement;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Services\PrintTemplate\ZTFirmContractPrint;
use App\Services\Sale\Firm\Contract\ZTFirmContractService;
use App\Services\Sale\Firm\Contract\ZTFirmSupportAccountingService;
use App\Services\Sale\Firm\Order\ZTPrincipleOrderService;
use App\Traits\ImplementDepartmentTrait;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\View\View;
use stdClass;
use Response;

class ZtecPrincipleOrderController extends Controller
{
    use ResponseTrait, ImplementDepartmentTrait;

    protected $view = 'sale.firm.ztect_orders';

    /**
     * @param ZTFirmContractService $firmContractService
     * @return Application|Factory|View
     */
    public function create(ZTFirmContractService $firmContractService)
    {
        $contract_type = FirmContract::HOP_DONG_NGUYEN_TAC;
        $quotation_type = FirmQuotation::BG_HD_NGUYEN_TAC;
        list($templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        $department_main = [];
        $departments_support = [];
        $department_lead_approve_principle_order = auth()->user()->info->department->department_lead_approve_principle_order ?? false;
        // Lấy cung răng
        $archListI = FirmContract::archListI();
        $archListII = FirmContract::archListII();
        $medicalHistory = FirmContract::medicalHistory();
        $roar = FirmContract::roar();
        return view($this->view . '.create', compact([
            'templates',
            'accounts',
            'provinces',
            'department_main',
            'departments_support',
            'contract_type',
            'quotation_type',
            'department_lead_approve_principle_order',
            'archListI',
            'archListII',
            'medicalHistory',
            'roar'
        ]));
    }

    /**
     * @param ZTPrincipleOrderStoreRequest $request
     * @param ZTPrincipleOrderService $principleOrderService
     * @return JsonResponse
     */
    public function store(ZTPrincipleOrderStoreRequest $request, ZTPrincipleOrderService $principleOrderService): JsonResponse
    {
        if ($request->parent_contract_id && $request->status == FirmContract::CHO_DUYET) {
            //Kiêm tra xem HĐNT còn hiệu lực không
            $firmContract = FirmContract::query()->find($request->parent_contract_id);
            if ($firmContract) {
                if ($firmContract->status == FirmContract::HET_HIEU_LUC) {
                    return $this->responseErrors('Bạn không thể gữi & duyệt đơn hàng hợp đồng này vì HĐNT đã hết hiệu lực!');
                }
            }
        }

        $status = false;
        $tabProduct = false;
        if (isset($request->tabs)) {
            foreach ($request->tabs as $tIndex => $tab) {
                if (isset ($tab['products'])) {
                    $tabProduct = true;
                    foreach ($tab['products'] as $pIndex => $product) {
                        if ($product['quantity'] > 0 ) {
                            $status = true;
                        }

                    }
                }
            }
        }

        $error = [];
        if (isset($request->department_main)) {
            $emp = $request->department_main['employees'] ?? [];
            $percent = 0;
            foreach ($emp as $e) {
                $percent += $e['contribution_rate'];
            }
            if ($percent != 100) {
                $error['department_main'][] = 'Tổng % hưởng chưa bằng 100%';
            }
        }

        if (isset($request->departments_support)) {
            $emp = $request->departments_support[0]['employees'] ?? [];
            $percent = 0;
            foreach ($emp as $e) {
                $percent += (float) $e['contribution_rate'];
            }
            if ($percent != 100) {
                $error['department_support'][] = 'Tổng % hưởng chưa bằng 100%';
            }
        }

        if ($error) {
            return $this->responseErrors('% hường ở tab Nhân sự tham gia chưa bằng 100%!', $error);
        }

        if ($tabProduct === true && $status === false) {
            return $this->responseErrors('Vui lòng nhập số lượng ở tab hàng hoá!');
        }

        $storeValues = $request->only([
            'parent_contract_id',
            'firm_quotation_id',
            'code',
            'note',
            'status',
            'has_invoice',

            'signer_id',
            'signer_role_id',

            'total_product_discount',
            // vận chuyển
            'delivery_cost',
            'delivery_vat_percent',
            'delivery_vat',

            'market_costs',
            'tabs',
            'groups',
            'revenue_costs',
            'firm_contract_promotions',
            'combo_categories'
        ]);
        DB::beginTransaction();
        try {
            $storeValues['type'] = FirmContract::DON_HANG_NGUYEN_TAC;
            $firm_contract = $principleOrderService->store($storeValues, null);
            $firm_contract->ztSyncImplement($request, FirmContract::class);
            // Save thông tin đặt hàng
            $storeInformationValue = $request->only([
                'firm_contract_id',
                'is_patient',
                'patient_name',
                'patient_address',
                'patient_gender',
                'patient_mobile',
                'patient_birthday',
                'patient_order_date',
                'patient_delivery_date',
                'job_application_file',
                'medicals',
                'patient_note',
                'tooth_color_id',
                'color_guide',
                'tooth_pulp_color_id',
                'fake_gum_color_id',
                'desired_dental',
                'color_id',
                'open_biting',
                'roars',
                'archListI',
                'archListII',
                'selectedIds'
            ]);
            $firm_contract_information = $principleOrderService->syncInformationOrder($firm_contract, $storeInformationValue);
            DB::commit();
            $department_lead_approve_principle_order = auth()->user()->info->department->department_lead_approve_principle_order ?? false;

            // $redirect = !$department_lead_approve_principle_order ? route('zt.principleOrder.supportAccounting',
            //     $firm_contract->id) : '';
            $object = FirmContract::query()->findOrFail($firm_contract->id);
            $redirect = '';
            if ($object->status == FirmContract::CHO_DUYET && $object->canApprove()) {
                $redirect = route('zt.principleOrder.supportAccounting',
                    $firm_contract->id);
            }
            return $this->responseSuccess(['redirect' => $redirect]);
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
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canView()) {
            return view('not_found');
        }
        $parent_contract = $firmContractService->getDataForPrincipleOrder($firm_contract->parent_contract_id);
        list($templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->ztPrepareDataForCreate($firm_contract);
        //list($department_main, $departments_support) = $firmContractService->prepareDepartmentEmp($firm_contract->parent_contract_id, $firm_contract);
        $data = $firmContractService->getDataForShow($firm_contract->id);
        $data['department_main'] = $department_main;
        $data['departments_support'] = $departments_support;
        $contract_type = FirmContract::DON_HANG_NGUYEN_TAC;
        $firm_contract->getLogApproves($firm_contract->id, FirmContract::class);
        $data['log_approves'] = $firm_contract->log_approves;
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
        return view(
            $this->view . '.show',
            compact([
                'templates',
                'accounts',
                'data',
                'parent_contract',
                'provinces',
                'firm_contract',
                'contract_type',
                'department_lead_approve_principle_order',
                'archListI',
                'archListII',
                'medicalHistory',
                'roar',
                'selectedIds'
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
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }
        $parent_contract = $firmContractService->getDataForPrincipleOrder($firm_contract->parent_contract_id);
        list($templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->ztPrepareDataForCreate($firm_contract);
        //list($department_main, $departments_support) = $firmContractService->prepareDepartmentEmp($firm_contract->parent_contract_id, $firm_contract);
        $data = $firmContractService->getDataForEdit($firm_contract->id);
        $data['department_main'] = $department_main;
        $data['departments_support'] = $departments_support;
        $contract_type = $firm_contract->type;
        $quotation_type = $contract_type == FirmContract::HOP_DONG ? FirmQuotation::BG_HANG : FirmQuotation::BG_DU_AN;

        $firm_contract->getLogApproves($firm_contract->id, FirmContract::class);
        $data['log_approves'] = $firm_contract->log_approves;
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
        return view(
            $this->view . '.edit',
            compact([
                'templates',
                'accounts',
                'data',
                'parent_contract',
                'provinces',
                'firm_contract',
                'contract_type',
                'quotation_type',
                'department_lead_approve_principle_order',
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
    public function update($id, ZTPrincipleOrderUpdateRequest $request, ZTPrincipleOrderService $principleOrderService)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }

        if ($firm_contract->parent_contract_id && $request->status == FirmContract::CHO_DUYET) {
            //Kiêm tra xem HĐNT còn hiệu lực không
            $firmContract = FirmContract::query()->find($request->parent_contract_id);
            if ($firmContract) {
                if ($firmContract->status == FirmContract::HET_HIEU_LUC) {
                    return $this->responseErrors('Bạn không thể gữi & duyệt đơn hàng hợp đồng này vì HĐNT đã hết hiệu lực!');
                }
            }
        }

        $status = false;
        $tabProduct = false;
        if (isset($request->tabs)) {
            foreach ($request->tabs as $tIndex => $tab) {
                if (isset ($tab['products'])) {
                    $tabProduct = true;
                    foreach ($tab['products'] as $pIndex => $product) {
                        if ($product['quantity'] > 0 ) {
                            $status = true;
                        }

                    }
                }
            }
        }

        $error = [];
        if (isset($request->department_main)) {
            $emp = $request->department_main['employees'] ?? [];
            $percent = 0;
            foreach ($emp as $e) {
                $percent += $e['contribution_rate'];
            }
            if ($percent != 100) {
                $error['department_main'][] = 'Tổng % hưởng chưa bằng 100%';
            }
        }

        if (isset($request->departments_support)) {
            $emp = $request->departments_support[0]['employees'] ?? [];
            $percent = 0;
            foreach ($emp as $e) {
                $percent += (float) $e['contribution_rate'];
            }
            if ($percent != 100) {
                $error['department_support'][] = 'Tổng % hưởng chưa bằng 100%';
            }
        }

        if ($error) {
            return $this->responseErrors('% hường ở tab Nhân sự tham gia chưa bằng 100%!', $error);
        }

        if ($tabProduct === true && $status === false) {
            return $this->responseErrors('Vui lòng nhập số lượng ở tab hàng hoá!');
        }


        $storeValues = $request->only([
            'parent_contract_id',
            'firm_quotation_id',
            'code',
            'note',
            'status',
            'has_invoice',

            'signer_id',
            'signer_role_id',

            'total_product_discount',
            // vận chuyển
            'delivery_cost',
            'delivery_vat_percent',
            'delivery_vat',

            'market_costs',
            'tabs',
            'groups',
            'revenue_costs',
            'firm_contract_promotions',
            'combo_categories'
        ]);

        DB::beginTransaction();
        try {
            $firm_contract = $principleOrderService->update($firm_contract, $storeValues);
            $firm_contract->ztSyncImplement($request, FirmContract::class);
            // Save thông tin đặt hàng
            $storeInformationValue = $request->only([
                'firm_contract_id',
                'is_patient',
                'patient_name',
                'patient_address',
                'patient_gender',
                'patient_mobile',
                'patient_birthday',
                'patient_order_date',
                'patient_delivery_date',
                'job_application_file',
                'medicals',
                'patient_note',
                'tooth_color_id',
                'color_guide',
                'tooth_pulp_color_id',
                'fake_gum_color_id',
                'desired_dental',
                'color_id',
                'open_biting',
                'roars',
                'archListI',
                'archListII',
                'selectedIds'
            ]);

            $firm_contract_information = $principleOrderService->syncInformationOrder($firm_contract, $storeInformationValue);
            DB::commit();
            $department_lead_approve_principle_order = auth()->user()->info->department->department_lead_approve_principle_order ?? false;
            // $redirect = !$department_lead_approve_principle_order ? route('zt.principleOrder.supportAccounting',
            //     $firm_contract->id) : '';
            $redirect = '';
            if ($firm_contract->status == FirmContract::CHO_DUYET && $firm_contract->canApprove()) {
                $redirect = route('zt.principleOrder.supportAccounting',
                    $firm_contract->id);
            }
            return $this->responseSuccess(['redirect' => $redirect]);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param ZTFirmSupportAccountingService $firmSupportAccountingService
     * @param $id
     * @return Application|Factory|View
     */
    public function supportAccounting(ZTFirmSupportAccountingService $firmSupportAccountingService, $id)
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->with('customer')->findOrFail($id);
        if (!$contract->canView()) {
            return view('not_found');
        }
        $support_accounting = $firmSupportAccountingService->getAccountingInfo($contract);
        $contract->getLogApproves($contract->id, FirmContract::class);
        $title = 'Hỗ trợ hạch toán';
        $support_accounting['type'] = $contract->type;
        return view($this->view . '.support-accounting', compact(['contract', 'support_accounting', 'title']));
    }


     /**
     * @param ZTFirmContractService $firmContractService
     * @param $id
     * @return JsonResponse
     */
    public function getDataForPrincipleOrder(ZTFirmContractService $firmContractService, $id): JsonResponse
    {
        $designRequirement = DesignRequirement::where('status', '!=', 3)
                        ->where('zt_principle_order_id', $id)
                        ->first();
        if ($designRequirement) {
            return $this->responseErrors('Đơn hàng này đã có yêu cầu thiết kế!');
        }

        /** @var FirmContract $contract */
        $object = FirmContract::query()->where('id', $id)
            ->with([
                'customer' => function ($q) {
                    $q->with([
                        'deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        },
                        'parent' => function ($q1) {
                            $q1->with([
                                'deputies' => function ($q2) {
                                    $q2->select(['name', 'role', 'id', 'customer_id']);
                                }
                            ]);
                        }
                    ]);
                },
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        }
                    ]);
                },
                'groups',
                'final_products',
                'revenue_costs',
                'signer.info',
                'signer.roles',
                'collaborators',
                'employee_create' => withInfo(true),
                'parent_contract' => function ($q) {
                    $q->with(['employee_create' => withInfo(true)]);
                }
            ])
            ->first();

        $data = $object->toArray();

        // // Lấy nhân viên kính doanh
        // $salespersonData = $this->getImplements($data['id'], FirmContract::class, 'edit');
        $salespersonDatas = $data['parent_contract']['employee_create'] ?? [];
        $salespersonDataContract = [];
        if ($salespersonDatas) {
            $salespersonDataContract = [
                'id' => $salespersonDatas['id'],
                'fullname' => $salespersonDatas['info']['fullname']
            ];
        }
        $salespersonDataCTV = [];
        if (($salespersonDataContract['id'] ?? '') != $data['employee_create']['id']) {
            $salespersonDataCTV = [
                'id' => $data['employee_create']['id'],
                'fullname' => $data['employee_create']['info']['fullname']
            ];
        }
        $data['salespersonDataContract'] = $salespersonDataContract;
        $data['salespersonDataCTV'] = $salespersonDataCTV;
        // Lấy thông tin đặt hàng
        $informationOrder = FirmContractInformationOrder::where('firm_contract_id', $object->id)->first()->toArray();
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
            $data['fake_gum_color_id ']= $informationOrder['fake_gum_color_id'] ?? NULL;
            $data['desired_dental'] = $informationOrder['desired_dental'] ?? NULL;
            $data['color_id'] = $informationOrder['color_id'] ?? NULL;
            $data['open_biting'] = $informationOrder['open_biting'] ?? NULL;
            $data['patient_address'] = $informationOrder['patient_address'] ?? NULL;
        }
        $data['docter_name'] = $data['parent_contract']['customer_contact_name'] ?? '';
        $data['docter_phone'] = $data['parent_contract']['customer_contact_phone'] ?? '';
        $data['clinic_name'] = $data['parent_contract']['customer_name'] ?? '';
        $data['clinic_address'] = $data['parent_contract']['customer_address'] ?? '';

        $final_products = [];
        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $object->id)
            ->get()
            ->toArray();
        foreach ($data['tabs'] as $tabs) {
            foreach ($tabs['products'] as $products) {
                if (!($final_products[$products['product_id']] ?? '')) {
                    $productId = $products['product_id'];
                    $filteredData = array_filter($archTooths, function($item) use ($productId) {
                        return $item['product_id'] == $productId;
                    });
                    if ($filteredData) {
                        $groupedData = [];
                        foreach ($filteredData as $item) {
                            $supply = $item['name'];
                            // Nếu chưa có nhóm với supply này, khởi tạo một mảng trống
                            if (!isset($groupedData[$supply])) {
                                $groupedData[$supply] = [];
                            }
                            // Thêm item vào nhóm
                            $groupedData[$supply][] = $item;
                        }

                        $positionStr = '';
                        $num = 1;
                        foreach ($groupedData as $key => $itemData) {
                            $positionStr .=  $key . ' - ';
                            foreach ($itemData as $k => $i) {
                                if (count($itemData) == ($k + 1)) {
                                    $positionStr .= $i['number'];
                                } else {
                                    $positionStr .= $i['number'] . ',';
                                }
                            }
                            if (count($groupedData) == ($num)) {
                                $positionStr .=  '';
                            } else {
                                $positionStr .= ', ';
                            }
                            $num = $num + 1;
                        }

                        $final_products[$products['product_id']] = $products;
                        $final_products[$products['product_id']]['position'] = $positionStr;
                    }

                }
            }
        }
        $data['info_final_products'] = array_values($final_products);

        $archListI = FirmContract::archListI();
        $archListII = FirmContract::archListII();
        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $object->id)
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

        $archTooths = FirmContractArchTooth::query()->where('firm_contract_id', $object->id)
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

        $selectedIds = FirmContractBridgeTooth::query()->where('firm_contract_id', $object->id)->pluck('id_number')->toArray();
        $data['selectedIds'] = $selectedIds;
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

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = FirmContractInformationOrder::where('firm_contract_id', $id)->first();

        $attachments = explode(", ", $req->job_application_file);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->job_application_file = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;
        return Response::json($json);
    }

     /**
     * @param $id
     * @param FirmContractPrint $printService
     * @return Application|Factory|View
     */
    public function print($id, ZTFirmContractPrint $printService)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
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
        //return view('print', compact('template'));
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

        return view(
            $this->view . '.print_order',
            compact([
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
