<?php

namespace App\Http\Controllers\Insurance;

use App\ExcelExports\InsurancePrincipleFormExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Currency;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Insurance\InsurancePrincipleAdditional;
use App\Model\Insurance\InsurancePrincipleContract;
use App\Model\Insurance\InsurancePrincipleForm;
use App\Model\Insurance\InsurancePrincipleRequest;
use App\Model\Warehouse\ExcShortageWarehouseImport;
use App\Services\PrintTemplate\InsurancePrincipleFormPrint;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use stdClass;
use Response;
use Yajra\DataTables\Facades\DataTables;

class InsurancePrincipleFormController extends Controller
{
    use ResponseTrait;

    protected $view = 'insurance.forms.principle';

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['_type']));
    }

    public function list(Request $request)
    {
        $_type = 'list';
        return view($this->view . '.index', compact(['_type']));
    }

    public function searchData(Request $request)
    {
        $objects = InsurancePrincipleForm::searchByFilter($request)->orderBy('created_at', 'desc');
        return DataTables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('insurance.principleForm.show', $object->id) . '" title="Xem" target="_blank">' . $object->form_code . '</a></div>';
            })
            ->editColumn('contract_code', function ($object) {
                return '<div><a href="' . route('insurance.principleContract.show', $object->insurance_principle_contract_id) . '" title="Xem" target="_blank">' . $object->contract_code . '</a></div>';
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->code .' - '. $object->employee_create->fullname;
            })
            ->editColumn('premium_rate', function ($object) {
                return $object->premium_rate ? $object->premium_rate . '%' : '';
            })
            ->editColumn('supplier_id', function ($object) {
                return $object->supplier->code . ' - ' . $object->supplier->fullname;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->type, InsurancePrincipleForm::TYPES);
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('insurance.principleForm.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                     $result = $result. ' <a href="' . route('insurance.principleForm.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApproved()) {
                    $result = $result. ' <a href="'.route('insurance.principleFormAfter.create', ['insurance-principle-after' => $object->id]).'" class="dropdown-item" title="Tạo phiếu báo sau"><i class="fa fa-angle-right"></i> Tạo phiếu báo sau</a>';
                    $result = $result. ' <a href="'.route('buyServiceAccountingRequest.create', ['buy_service_insurance_id' => $object->id]).'" class="dropdown-item" title="Tạo yêu cầu hạch toán"><i class="fa fa-angle-right"></i> Tạo yêu cầu hạch toán</a>';
                }
                $result = $result . ' <a href="' . route('insurance.principleForm.print', $object->id) . '" title="In" class="dropdown-item print-principleForm" data-id="'.$object->id.'"><i class ="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'contract_code', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getFormSearchData(Request $request)
    {
        $objects = InsurancePrincipleForm::getFormSearchData($request);
        return DataTables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('insurance.principleForm.show', $object->id) . '" title="Xem" target="_blank">' . $object->form_code . '</a></div>';
            })
            ->editColumn('insurance_principle_additional_code', function ($object) {
                return $object->insurance_principle_additional ?  '<div><a href="' . route('insurance.principleAdditional.show', $object->insurance_principle_additional->id) . '" title="Xem" target="_blank">' . $object->insurance_principle_additional->additional_code . '</a></div>' : '';
            })
            ->editColumn('buy_contract2_code', function ($object) {
                return $object->buy_contract2_code ?  '<div><a href="' . route('buyContract2.show', $object->buy_contract2_id) . '" title="Xem" target="_blank">' . $object->buy_contract2_code . '</a></div>' : '';
            })
            ->rawColumns(['code', 'insurance_principle_additional_code', 'buy_contract2_code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param FirmContractService $firmContractService
     * @return Application|Factory|View
     */
    public function create(FirmContractService $firmContractService)
    {
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        $fullName = auth()->user()->info->fullname;
        // Danh sách tổng hợp hợp đồng bảo hiểm
        $dataInsurances = InsurancePrincipleRequest::where('insurance_principle_requests.status', InsurancePrincipleRequest::DA_DUYET)
            ->select(['insurance_principle_requests.*', 'insurance_principle_contracts.premium_rate'])
            ->join('insurance_principle_contracts', 'insurance_principle_contracts.id', '=', 'insurance_principle_requests.insurance_principle_contract_id')
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_request_id'] = $d['id'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['insurance_principle_contract_id'];
            $supplierId[$key]['contract_code'] = $d['contract_code'];
            $supplierId[$key]['contract_signing_date'] = $d['contract_signing_date'];
            $supplierId[$key]['account_number'] = $d['account_number'];
            $supplierId[$key]['tax_code'] = $d['tax_code'];
            $supplierId[$key]['account_name'] = $d['account_name'];
            $supplierId[$key]['business_address'] = $d['business_address'];
            $supplierId[$key]['bank_name'] = $d['bank_name'];
            $supplierId[$key]['customer_mobile'] = $d['customer_mobile'];
            $supplierId[$key]['bank_province_id'] = $d['bank_province_id'];
            $supplierId[$key]['bank_branch'] = $d['bank_branch'];
            $supplierId[$key]['customer_contact_name'] = $d['customer_contact_name'];
            $supplierId[$key]['customer_contact_phone'] = $d['customer_contact_phone'];
            $supplierId[$key]['customer_contact_email'] = $d['customer_contact_email'];
            $supplierId[$key]['customer_agent_name'] = $d['customer_agent_name'];
            $supplierId[$key]['customer_agent_position'] = $d['customer_agent_position'];
            $supplierId[$key]['code_input'] = $d['contract_code'];
            $supplierId[$key]['premium_rate'] = $d['premium_rate'];
        }
        return view($this->view . '.create', compact([
            'templates',
            'accounts',
            'provinces',
            'fullName',
            'department_main',
            'departments_support',
            'supplierId'
        ]));
    }

    /**
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $rule = [];
        // khi lưu và gửi duyệt -> bắt validate
        if($request->status == 1) {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'supplier_id' => 'required',
                'form_code' => 'required',
                'insurance_principle_request_code' => 'required',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'contract_code' => 'required',
                'form_code' => 'required',
                'insurance_principle_request_code' => 'required',
                'contract_signing_date' => 'required|date',
                'supplier_id' => 'required|exists:customers,id',
                // 'weight' =>  'required',
                'account_name' => 'required',
                'tax_code' => 'required',
                'account_number' => 'required',
                'business_address' => 'required',
                'customer_mobile' => 'required',
                'bank_name' =>  'required',
                'invoice2_code' =>  'required',
                'buy_contract2_code' =>  'required',
                'product_name' =>  'required',
                'insurance_number' =>  'required',
                'warehouse_id' =>  'required',
                'currency_rate' =>  'required',
                'insurance_condition' => 'required',
                'release_time' => 'required',
                'release_address' => 'required',
                'total_insurance_foreign_number' => 'required',
                'total_insurance_country_number' => 'required',
                'insurance_fee' => 'required',
                'inspection_agency' => 'required',
                'compensation_agency' => 'required',
                'address_province_id' => 'required',
                'insurance_vat_percent' => 'required',
                'note' => 'nullable|max:100',
                'customer_contact_name' => 'required|max:255',
                'customer_contact_phone' => 'required|max:255',
                'email' => 'nullable|email|max:255',
                'customer_agent_name' => 'nullable|max:255',
                'total_insurance_number' => 'required',
            ];
        }
        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo đơn bảo hiểm thất bại!', $validate->errors());
        }
        $message = 'Tạo đơn bảo hiểm thành công!';
        DB::beginTransaction();
        try {
            $insurancePrincipleForm = new InsurancePrincipleForm();
            $insurancePrincipleForm->status = $request->status;
            $insurancePrincipleForm->type = $request->status;
            $insurancePrincipleForm->contract_code = $request->contract_code;
            $insurancePrincipleForm->weight = $request->weight ?? '';
            $insurancePrincipleForm->form_code = $request->form_code;
            $insurancePrincipleForm->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $insurancePrincipleForm->insurance_principle_request_id = $request->insurance_principle_request_id ?? '';
            $insurancePrincipleForm->insurance_principle_request_code = $request->insurance_principle_request_code ?? '';
            $insurancePrincipleForm->contract_signing_date = $request->contract_signing_date ?? '';
            $insurancePrincipleForm->premium_rate = $request->premium_rate ?? '';
            $insurancePrincipleForm->note = $request->note ?? '';
            $insurancePrincipleForm->supplier_id = $request->supplier_id ?? '';
            $insurancePrincipleForm->account_number = $request->account_number ?? '';
            $insurancePrincipleForm->tax_code = $request->tax_code ?? '';
            $insurancePrincipleForm->account_name = $request->account_name ?? '';
            $insurancePrincipleForm->business_address = $request->business_address ?? '';
            $insurancePrincipleForm->bank_name = $request->bank_name ?? '';
            $insurancePrincipleForm->customer_mobile = $request->customer_mobile ?? '';
            $insurancePrincipleForm->bank_province_id = $request->bank_province_id ?? '';
            $insurancePrincipleForm->bank_branch = $request->bank_branch ?? '';
            $insurancePrincipleForm->customer_contact_name = $request->customer_contact_name ?? '';
            $insurancePrincipleForm->customer_contact_phone = $request->customer_contact_phone ?? '';
            $insurancePrincipleForm->customer_contact_email = $request->customer_contact_email ?? '';
            $insurancePrincipleForm->customer_agent_name = $request->customer_agent_name ?? '';
            $insurancePrincipleForm->customer_agent_position = $request->customer_agent_position ?? '';
            $insurancePrincipleForm->lc_number = $request->lc_number ?? '';
            $insurancePrincipleForm->invoice2_code = $request->invoice2_code ?? '';
            $insurancePrincipleForm->buy_contract2_code = $request->buy_contract2_code ?? '';
            $insurancePrincipleForm->waybill_number = $request->waybill_number ?? '';
            $insurancePrincipleForm->product_name = $request->product_name ?? '';
            $insurancePrincipleForm->insurance_number = $request->insurance_number ?? '';
            $insurancePrincipleForm->insurance_number_currency_id = $request->insurance_number_currency_id ?? '';
            $insurancePrincipleForm->currency_id = $request->currency_id ?? '';
            $insurancePrincipleForm->nation_id = $request->nation_id ?? '';
            $insurancePrincipleForm->start_port_id = $request->start_port_id ?? '';
            $insurancePrincipleForm->end_port_id = $request->end_port_id ?? '';
            $insurancePrincipleForm->convey = $request->convey ?? '';
            $insurancePrincipleForm->packaging_label = $request->packaging_label ?? '';
            $insurancePrincipleForm->vehicle_number_name = $request->vehicle_number_name ?? '';
            $insurancePrincipleForm->release_address = $request->release_address ?? '';
            $insurancePrincipleForm->total_insurance_foreign_number = $request->total_insurance_foreign_number ?? '';
            $insurancePrincipleForm->insurance_condition = $request->insurance_condition ?? '';
            $insurancePrincipleForm->total_insurance_country_number = $request->total_insurance_country_number ?? '';
            $insurancePrincipleForm->insurance_fee = $request->insurance_fee ?? '';
            $insurancePrincipleForm->insurance_vat_money = $request->insurance_vat_money ?? '';
            $insurancePrincipleForm->deductible_level = $request->deductible_level ?? '';
            $insurancePrincipleForm->inspection_agency = $request->inspection_agency ?? '';
            $insurancePrincipleForm->compensation_agency = $request->compensation_agency ?? '';
            $insurancePrincipleForm->total_insurance_number = $request->total_insurance_number ?? '';
            $insurancePrincipleForm->address_province_id = $request->address_province_id ?? '';
            $insurancePrincipleForm->invoice2_id = $request->invoice2_id ?? '';
            $insurancePrincipleForm->buy_contract2_id = $request->buy_contract2_id ?? '';
            $insurancePrincipleForm->weight = $request->weight ?? '';

            if ($request->company_account_id) {
                $insurancePrincipleForm->company_account_id = $request->company_account_id ?? '';
            }

            if ($request->start_date) {
                $insurancePrincipleForm->start_date = $request->start_date ?? '';
            }

            if ($request->dealine_date) {
                $insurancePrincipleForm->dealine_date = $request->dealine_date ?? '';
            }

            if ($request->invoice2_date) {
                $insurancePrincipleForm->invoice2_date = $request->invoice2_date ?? '';
            }

            if ($request->release_time) {
                $insurancePrincipleForm->release_time = $request->release_time ?? '';
            }

            if ($request->warehouse_id) {
                $insurancePrincipleForm->warehouse_id = $request->warehouse_id ?? '';
            }

            if ($request->currency_rate) {
                $insurancePrincipleForm->currency_rate = $request->currency_rate ?? '';
            }

            if ($request->insurance_vat_percent) {
                $insurancePrincipleForm->insurance_vat_percent = $request->insurance_vat_percent ?? '';
            }

            $insurancePrincipleForm->save();

            $insurancePrincipleForm->generateCode();
            if ($request->status == InsurancePrincipleForm::DA_DUYET) {
                $insurancePrincipleForm->approved_time = Carbon::now();
                $insurancePrincipleForm->approved_by = auth()->user()->id;
                $insurancePrincipleForm->save();
            }
            // Chuyển trạng thái cho phiếu yêu cầu
            $insurancePrincipleFormObj = InsurancePrincipleRequest::find($request->insurance_principle_request_id);
            if ($insurancePrincipleFormObj) {
                $insurancePrincipleFormObj->status = InsurancePrincipleRequest::DA_CO_DON;
                $insurancePrincipleFormObj->save();
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo đơn bảo hiểm thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show(FirmContractService $firmContractService, $id)
    {
        $object = InsurancePrincipleForm::query()->with('supplier')->findOrFail($id);
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        // Danh sách tổng hợp hợp đồng bảo hiểm
        $dataInsurances = InsurancePrincipleRequest::where('id', $object->insurance_principle_request_id)
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['id'];
            $supplierId[$key]['contract_code'] = $d['code_input'] ?? '';
            $supplierId[$key]['contract_signing_date'] = $d['contract_signing_date'];
            $supplierId[$key]['account_number'] = $d['account_number'];
            $supplierId[$key]['tax_code'] = $d['tax_code'];
            $supplierId[$key]['account_name'] = $d['account_name'];
            $supplierId[$key]['business_address'] = $d['business_address'];
            $supplierId[$key]['bank_name'] = $d['bank_name'];
            $supplierId[$key]['customer_mobile'] = $d['customer_mobile'];
            $supplierId[$key]['bank_province_id'] = $d['bank_province_id'];
            $supplierId[$key]['bank_branch'] = $d['bank_branch'];
            $supplierId[$key]['customer_contact_name'] = $d['customer_contact_name'];
            $supplierId[$key]['customer_contact_phone'] = $d['customer_contact_phone'];
            $supplierId[$key]['customer_agent_name'] = $d['customer_agent_name'];
            $supplierId[$key]['customer_agent_position'] = $d['customer_agent_position'];
            $supplierId[$key]['code_input'] = $d['code_input'] ?? '';
        }
        return view($this->view . '.show', compact([
            'templates',
            'accounts',
            'provinces',
            'department_main',
            'departments_support',
            'object',
            'supplierId'
        ]));
    }


    /**
     * @param FirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(FirmContractService $firmContractService, $id)
    {
        $object = InsurancePrincipleForm::query()->with('supplier')->findOrFail($id);
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        // Danh sách tổng hợp hợp đồng bảo hiểm
        $dataInsurances = InsurancePrincipleRequest::where('id', $object->insurance_principle_request_id)
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_request_id'] = $d['id'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['insurance_principle_contract_id'];
            $supplierId[$key]['contract_code'] = $d['contract_code'];
            $supplierId[$key]['contract_signing_date'] = $d['contract_signing_date'];
            $supplierId[$key]['account_number'] = $d['account_number'];
            $supplierId[$key]['tax_code'] = $d['tax_code'];
            $supplierId[$key]['account_name'] = $d['account_name'];
            $supplierId[$key]['business_address'] = $d['business_address'];
            $supplierId[$key]['bank_name'] = $d['bank_name'];
            $supplierId[$key]['customer_mobile'] = $d['customer_mobile'];
            $supplierId[$key]['bank_province_id'] = $d['bank_province_id'];
            $supplierId[$key]['bank_branch'] = $d['bank_branch'];
            $supplierId[$key]['customer_contact_name'] = $d['customer_contact_name'];
            $supplierId[$key]['customer_contact_phone'] = $d['customer_contact_phone'];
            $supplierId[$key]['customer_contact_email'] = $d['customer_contact_email'];
            $supplierId[$key]['customer_agent_name'] = $d['customer_agent_name'];
            $supplierId[$key]['customer_agent_position'] = $d['customer_agent_position'];
            $supplierId[$key]['code_input'] = $d['contract_code'];
        }
        return view($this->view . '.edit', compact([
            'templates',
            'accounts',
            'provinces',
            'department_main',
            'departments_support',
            'object',
            'supplierId'
        ]));
    }

    /**
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(Request $request, $id)
    {
        $object = InsurancePrincipleForm::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        // khi lưu và gửi duyệt -> bắt validate
        if($request->status == 1) {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'supplier_id' => 'required',
                'form_code' => 'required',
                'insurance_principle_request_code' => 'required',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'contract_code' => 'required',
                'form_code' => 'required',
                'insurance_principle_request_code' => 'required',
                'contract_signing_date' => 'required|date',
                'supplier_id' => 'required|exists:customers,id',
                'account_name' => 'required',
                // 'weight' =>  'required',
                'tax_code' => 'required',
                'account_number' => 'required',
                'business_address' => 'required',
                'customer_mobile' => 'required',
                'bank_name' =>  'required',
                'invoice2_code' =>  'required',
                'buy_contract2_code' =>  'required',
                'product_name' =>  'required',
                'insurance_number' =>  'required',
                'warehouse_id' =>  'required',
                'currency_rate' =>  'required',
                'insurance_condition' => 'required',
                'release_time' => 'required',
                'release_address' => 'required',
                'total_insurance_foreign_number' => 'required',
                'total_insurance_country_number' => 'required',
                'insurance_fee' => 'required',
                'inspection_agency' => 'required',
                'compensation_agency' => 'required',
                'address_province_id' => 'required',
                'insurance_vat_percent' => 'required',
                'note' => 'nullable|max:100',
                'customer_contact_name' => 'required|max:255',
                'customer_contact_phone' => 'required|max:255',
                'email' => 'nullable|email|max:255',
                'customer_agent_name' => 'nullable|max:255',
                'total_insurance_number' => 'required',
            ];
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo đơn bảo hiểm thất bại!', $validate->errors());
        }
        $message = 'Tạo đơn bảo hiểm thành công!';
        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->type = $request->status;
            $object->contract_code = $request->contract_code;
            $object->form_code = $request->form_code;
            $object->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $object->insurance_principle_request_id = $request->insurance_principle_request_id ?? '';
            $object->insurance_principle_request_code = $request->insurance_principle_request_code ?? '';
            $object->contract_signing_date = $request->contract_signing_date ?? '';
            $object->premium_rate = $request->premium_rate ?? '';
            $object->weight = $request->weight ?? '';
            $object->note = $request->note ?? '';
            $object->supplier_id = $request->supplier_id ?? '';
            $object->account_number = $request->account_number ?? '';
            $object->tax_code = $request->tax_code ?? '';
            $object->account_name = $request->account_name ?? '';
            $object->business_address = $request->business_address ?? '';
            $object->bank_name = $request->bank_name ?? '';
            $object->customer_mobile = $request->customer_mobile ?? '';
            $object->bank_province_id = $request->bank_province_id ?? '';
            $object->bank_branch = $request->bank_branch ?? '';
            $object->customer_contact_name = $request->customer_contact_name ?? '';
            $object->customer_contact_phone = $request->customer_contact_phone ?? '';
            $object->customer_contact_email = $request->customer_contact_email ?? '';
            $object->customer_agent_name = $request->customer_agent_name ?? '';
            $object->customer_agent_position = $request->customer_agent_position ?? '';
            $object->lc_number = $request->lc_number ?? '';
            $object->invoice2_code = $request->invoice2_code ?? '';
            $object->buy_contract2_code = $request->buy_contract2_code ?? '';
            $object->waybill_number = $request->waybill_number ?? '';
            $object->product_name = $request->product_name ?? '';
            $object->insurance_number = $request->insurance_number ?? '';
            $object->insurance_number_currency_id = $request->insurance_number_currency_id ?? '';
            $object->currency_id = $request->currency_id ?? '';
            $object->nation_id = $request->nation_id ?? '';
            $object->start_port_id = $request->start_port_id ?? '';
            $object->end_port_id = $request->end_port_id ?? '';
            $object->convey = $request->convey ?? '';
            $object->packaging_label = $request->packaging_label ?? '';
            $object->vehicle_number_name = $request->vehicle_number_name ?? '';
            $object->release_address = $request->release_address ?? '';
            $object->total_insurance_foreign_number = $request->total_insurance_foreign_number ?? '';
            $object->insurance_condition = $request->insurance_condition ?? '';
            $object->total_insurance_country_number = $request->total_insurance_country_number ?? '';
            $object->insurance_fee = $request->insurance_fee ?? '';
            $object->insurance_vat_money = $request->insurance_vat_money ?? '';
            $object->deductible_level = $request->deductible_level ?? '';
            $object->inspection_agency = $request->inspection_agency ?? '';
            $object->compensation_agency = $request->compensation_agency ?? '';
            $object->total_insurance_number = $request->total_insurance_number ?? '';
            $object->address_province_id = $request->address_province_id ?? '';
            $object->invoice2_id = $request->invoice2_id ?? '';
            $object->buy_contract2_id = $request->buy_contract2_id ?? '';

            if ($request->company_account_id) {
                $object->company_account_id = $request->company_account_id ?? '';
            }

            if ($request->start_date) {
                $object->start_date = $request->start_date ?? '';
            }

            if ($request->dealine_date) {
                $object->dealine_date = $request->dealine_date ?? '';
            }

            if ($request->invoice2_date) {
                $object->invoice2_date = $request->invoice2_date ?? '';
            }

            if ($request->release_time) {
                $object->release_time = $request->release_time ?? '';
            }

            if ($request->warehouse_id) {
                $object->warehouse_id = $request->warehouse_id ?? '';
            }

            if ($request->currency_rate) {
                $object->currency_rate = $request->currency_rate ?? '';
            }

            if ($request->insurance_vat_percent) {
                $object->insurance_vat_percent = $request->insurance_vat_percent ?? '';
            }
            $object->save();

            if ($request->status == InsurancePrincipleForm::DA_DUYET) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();
            }

            // Chuyển trạng thái cho phiếu yêu cầu
            $insurancePrincipleFormObj = InsurancePrincipleRequest::find($request->insurance_principle_request_id);
            if ($insurancePrincipleFormObj) {
                $insurancePrincipleFormObj->status = InsurancePrincipleRequest::DA_CO_DON;
                $insurancePrincipleFormObj->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo đơn bảo hiểm thất bại!');
        }
    }


    public function delete($id)
    {
        $object = InsurancePrincipleForm::find($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa đơn bảo hiểm này!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        $object->delete();

        $message = array(
            "message" => "Xóa đơn bảo hiểm thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('insurance.principleForm.index')->with($message);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = InsurancePrincipleContract::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $object->attachments = join(", ", $attachments);
        $object->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $object;
        return Response::json($json);
    }

    public function getDataForPrincipleRequest($id)
    {
        $result = InsurancePrincipleRequest::query()->with('supplier')->findOrFail($id);
        return $this->responseSuccess($result);
    }

    public function getDataForPrincipleForm($id)
    {
        $result = InsurancePrincipleForm::query()->with(['supplier', 'insurance_principle_additional'])->findOrFail($id);
        $data = [];
        $data['insurance_principle_form_code'] =  $result->form_code;
        $data['insurance_principle_form_id'] =  $result->id;
        if ($result->insurance_principle_additional) {
            $result = InsurancePrincipleAdditional::query()->with(['supplier'])->findOrFail($result->insurance_principle_additional->id);
            $data['insurance_principle_additional_code'] =  $result->additional_code;
            $data['insurance_principle_additional_id'] =  $result->id;
        }
        $bank_province_name = '';
        if ($result->bank_province_id) {
            $province = Province::find($result->bank_province_id);
            $bank_province_name = $province->name;
        }
        $data['buy_contract2_code'] =  $result->buy_contract2_code;
        $data['buy_contract2_id'] =  $result->buy_contract2_id;
        $data['supplier_id'] =  $result->supplier->id;
        $data['supplier_code'] =  $result->supplier->code;
        $data['supplier_name'] =  $result->supplier->fullname;
        $data['account_number'] =  $result->account_number;
        $data['tax_code'] =  $result->tax_code;
        $data['account_name'] =  $result->account_name;
        $data['business_address'] =  $result->business_address;
        $data['bank_name'] =  $result->bank_name;
        $data['customer_mobile'] =  $result->customer_mobile;
        $data['bank_province_id'] =  $result->bank_province_id;
        $data['bank_province_name'] =  $bank_province_name;
        $data['bank_branch'] =  $result->bank_branch;
        $data['customer_contact_name'] =  $result->customer_contact_name;
        $data['customer_contact_phone'] =  $result->customer_contact_phone;
        $data['customer_contact_email'] =  $result->customer_contact_email;
        $data['customer_agent_name'] =  $result->customer_agent_name;
        $data['customer_agent_position'] =  $result->customer_agent_position;
        $data['insurance_fee'] =  $result->insurance_fee;
        $data['deductible_level'] =  $result->deductible_level;
        $data['total_insurance_number'] =  $result->total_insurance_number;
        $data['insurance_vat_percent'] =  $result->insurance_vat_percent;
        $data['insurance_vat_money'] =  $result->insurance_vat_money;
        $data['insurance_principle_contract_id'] =  $result->insurance_principle_contract_id;
        $data['insurance_principle_contract_code'] =  $result->contract_code;
        return $this->responseSuccess($data);
    }

    public function print($id, Request $request)
    {
        try {
            $currency = Currency::query()->pluck('name', 'id')->toArray();
            $province = Province::query()->pluck('name', 'id')->toArray();
            $object = InsurancePrincipleForm::query()->with(['supplier', 'nation', 'warehouse', 'start_port', 'end_port'])->findOrFail($id);
            if (isset($request->print_type) && $request->print_type == 'form_1') {
                // $printService = new InsurancePrincipleFormPrint();

                // $data = $printService->getDataPrint($object, $request->print_type);

                // $template = ReportTemplate::where('id', ReportTemplate::DON_BAO_HIEM_MAU_1)->firstOrFail();

                // $template = fillReport($template->template, $data);
                // $template = clearNull($template);
                return view($this->view.'.print', compact('object', 'currency', 'province'));
            }
            if (isset($request->print_type) && $request->print_type == 'form_2') {
                $printService = new InsurancePrincipleFormPrint();

                //$data = $printService->getDataPrint($object, $request->print_type);

                $template = ReportTemplate::where('id', ReportTemplate::DON_BAO_HIEM_MAU_2)->firstOrFail();

                $template = fillReport($template->template, []);
                $template = clearNull($template);
                //return view('print', compact('template'));
                return view($this->view.'.print_two', compact('object', 'currency', 'province'));
            }
        }catch (\Exception $exception) {
            dd($exception);
        }
    }

    public function printList(Request $request) {
        $objects = InsurancePrincipleForm::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = InsurancePrincipleFormPrint::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_DON_BAO_HIEM)->firstOrFail();
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $objects = InsurancePrincipleForm::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = InsurancePrincipleFormPrint::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH ĐƠN BẢO HIỂM';
        $result['COLSPAN'] = 8;

        return (new InsurancePrincipleFormExcel())
            ->forData($result)
            ->download('danh_sach_don_bao_hiem.xlsx');
    }

    public function getDataForBillPaymentRequest($id, Request $request)
    {
        $json = new stdClass();
        /** @var InsurancePrincipleForm $contract */
        $contract = InsurancePrincipleForm::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'supplier_id')->first();

        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request);
        $contract->payment_money = $data;
        $json->success = $status;
        $json->message = $message;
        $json->data = $contract;
        return Response::json($json);
    }
}
