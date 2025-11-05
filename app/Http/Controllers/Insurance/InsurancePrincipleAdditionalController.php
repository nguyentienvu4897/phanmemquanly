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
use App\Model\Insurance\InsurancePrincipleFormAfter;
use App\Model\Insurance\InsurancePrincipleRequest;
use App\Services\PrintTemplate\InsurancePrincipleAdditionalPrint;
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

class InsurancePrincipleAdditionalController extends Controller
{
    use ResponseTrait;

    protected $view = 'insurance.additionals.principle';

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
        $objects = InsurancePrincipleAdditional::searchByFilter($request)->orderBy('created_at', 'desc');
        return DataTables::of($objects)
            ->editColumn('additional_code', function ($object) {
                return '<div><a href="' . route('insurance.principleAdditional.show', $object->id) . '" title="Xem" target="_blank">' . $object->additional_code . '</a></div>';
            })
            ->editColumn('insurance_principle_form_code', function ($object) {
                return '<div><a href="' . route('insurance.principleForm.show', $object->insurance_principle_form_id) . '" title="Xem" target="_blank">' . $object->insurance_principle_form_code . '</a></div>';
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
                return getStatus($object->type, InsurancePrincipleAdditional::TYPES);
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('insurance.principleAdditional.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                     $result = $result. ' <a href="' . route('insurance.principleAdditional.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApproved()) {
                    $result = $result. ' <a href="'.route('buyServiceAccountingRequest.create', ['buy_service_insurance_id' => $object->insurance_principle_form_id]).'" class="dropdown-item" title="Tạo yêu cầu hạch toán"><i class="fa fa-angle-right"></i> Tạo yêu cầu hạch toán</a>';
                    $result = $result . ' <a href="' . route('insurance.principleAdditional.print', $object->id) . '" title="In phục lục bổ sung" target="_blank" class="dropdown-item"><i class ="fa fa-angle-right"></i> In phục lục</a>';
                $result = $result. '</div></div>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['additional_code', 'status', 'contract_code','insurance_principle_form_code', 'action'])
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
        $dataInsurances = InsurancePrincipleForm::where('type', InsurancePrincipleForm::DA_DUYET)
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['insurance_principle_contract_id'];
            $supplierId[$key]['contract_code'] = $d['contract_code'];
            $supplierId[$key]['insurance_principle_request_id'] = $d['insurance_principle_request_id'];
            $supplierId[$key]['insurance_principle_request_code'] = $d['insurance_principle_request_code'];
            $supplierId[$key]['insurance_principle_form_id'] = $d['id'];
            $supplierId[$key]['insurance_principle_form_code'] = $d['form_code'];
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
                'additional_code' => 'required|min:5|max:25',
                'insurance_principle_form_after_code' => 'required',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'contract_code' => 'required',
                'additional_code' => 'required|min:5|max:25',
                'insurance_principle_form_after_code' => 'required',
                'supplier_id' => 'required|exists:customers,id',
                // 'weight' =>  'required',
                'account_name' => 'required',
                'revision_date' => 'required',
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

        $translate = [
            'additional_code.min' => 'Nhập lớn hơn 5 ký tự',
            'additional_code.max' => 'Không nhập quá 25 ký tự',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phục lục bổ sung thất bại!', $validate->errors());
        }
        $message = 'Tạo phục lục bổ sung thành công!';
        DB::beginTransaction();
        try {
            $insurancePrincipleAdditional = new InsurancePrincipleAdditional();
            $insurancePrincipleAdditional->status = $request->status;
            $insurancePrincipleAdditional->type = $request->status;
            $insurancePrincipleAdditional->contract_code = $request->contract_code;
            $insurancePrincipleAdditional->weight = $request->weight ?? '';
            $insurancePrincipleAdditional->additional_code = $request->additional_code;
            $insurancePrincipleAdditional->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $insurancePrincipleAdditional->insurance_principle_request_id = $request->insurance_principle_request_id ?? '';
            $insurancePrincipleAdditional->insurance_principle_request_code = $request->insurance_principle_request_code ?? '';
            $insurancePrincipleAdditional->insurance_principle_form_id = $request->insurance_principle_form_id ?? '';
            $insurancePrincipleAdditional->insurance_principle_form_code = $request->insurance_principle_form_code ?? '';
            $insurancePrincipleAdditional->insurance_principle_form_after_id = $request->insurance_principle_form_after_id ?? '';
            $insurancePrincipleAdditional->insurance_principle_form_after_code = $request->insurance_principle_form_after_code ?? '';
            $insurancePrincipleAdditional->premium_rate = $request->premium_rate ?? '';
            $insurancePrincipleAdditional->note = $request->note ?? '';
            $insurancePrincipleAdditional->supplier_id = $request->supplier_id ?? '';
            $insurancePrincipleAdditional->account_number = $request->account_number ?? '';
            $insurancePrincipleAdditional->tax_code = $request->tax_code ?? '';
            $insurancePrincipleAdditional->account_name = $request->account_name ?? '';
            $insurancePrincipleAdditional->business_address = $request->business_address ?? '';
            $insurancePrincipleAdditional->bank_name = $request->bank_name ?? '';
            $insurancePrincipleAdditional->customer_mobile = $request->customer_mobile ?? '';
            $insurancePrincipleAdditional->bank_province_id = $request->bank_province_id ?? '';
            $insurancePrincipleAdditional->bank_branch = $request->bank_branch ?? '';
            $insurancePrincipleAdditional->customer_contact_name = $request->customer_contact_name ?? '';
            $insurancePrincipleAdditional->customer_contact_phone = $request->customer_contact_phone ?? '';
            $insurancePrincipleAdditional->customer_contact_email = $request->customer_contact_email ?? '';
            $insurancePrincipleAdditional->customer_agent_name = $request->customer_agent_name ?? '';
            $insurancePrincipleAdditional->customer_agent_position = $request->customer_agent_position ?? '';
            $insurancePrincipleAdditional->lc_number = $request->lc_number ?? '';
            $insurancePrincipleAdditional->invoice2_code = $request->invoice2_code ?? '';
            $insurancePrincipleAdditional->buy_contract2_code = $request->buy_contract2_code ?? '';
            $insurancePrincipleAdditional->waybill_number = $request->waybill_number ?? '';
            $insurancePrincipleAdditional->product_name = $request->product_name ?? '';
            $insurancePrincipleAdditional->insurance_number = $request->insurance_number ?? '';
            $insurancePrincipleAdditional->insurance_number_currency_id = $request->insurance_number_currency_id ?? '';
            $insurancePrincipleAdditional->currency_id = $request->currency_id ?? '';
            $insurancePrincipleAdditional->nation_id = $request->nation_id ?? '';
            $insurancePrincipleAdditional->start_port_id = $request->start_port_id ?? '';
            $insurancePrincipleAdditional->end_port_id = $request->end_port_id ?? '';
            $insurancePrincipleAdditional->convey = $request->convey ?? '';
            $insurancePrincipleAdditional->packaging_label = $request->packaging_label ?? '';
            $insurancePrincipleAdditional->vehicle_number_name = $request->vehicle_number_name ?? '';
            $insurancePrincipleAdditional->release_address = $request->release_address ?? '';
            $insurancePrincipleAdditional->total_insurance_foreign_number = $request->total_insurance_foreign_number ?? '';
            $insurancePrincipleAdditional->insurance_condition = $request->insurance_condition ?? '';
            $insurancePrincipleAdditional->total_insurance_country_number = $request->total_insurance_country_number ?? '';
            $insurancePrincipleAdditional->insurance_fee = $request->insurance_fee ?? '';
            $insurancePrincipleAdditional->insurance_vat_money = $request->insurance_vat_money ?? '';
            $insurancePrincipleAdditional->deductible_level = $request->deductible_level ?? '';
            $insurancePrincipleAdditional->inspection_agency = $request->inspection_agency ?? '';
            $insurancePrincipleAdditional->compensation_agency = $request->compensation_agency ?? '';
            $insurancePrincipleAdditional->total_insurance_number = $request->total_insurance_number ?? '';
            $insurancePrincipleAdditional->address_province_id = $request->address_province_id ?? '';
            $insurancePrincipleAdditional->invoice2_id = $request->invoice2_id ?? '';
            $insurancePrincipleAdditional->buy_contract2_id = $request->buy_contract2_id ?? '';

            if ($request->company_account_id) {
                $insurancePrincipleAdditional->company_account_id = $request->company_account_id ?? '';
            }

            if ($request->start_date) {
                $insurancePrincipleAdditional->start_date = $request->start_date ?? '';
            }

            if ($request->dealine_date) {
                $insurancePrincipleAdditional->dealine_date = $request->dealine_date ?? '';
            }

            if ($request->invoice2_date) {
                $insurancePrincipleAdditional->invoice2_date = $request->invoice2_date ?? '';
            }

            if ($request->release_time) {
                $insurancePrincipleAdditional->release_time = $request->release_time ?? '';
            }

            if ($request->warehouse_id) {
                $insurancePrincipleAdditional->warehouse_id = $request->warehouse_id ?? '';
            }

            if ($request->currency_rate) {
                $insurancePrincipleAdditional->currency_rate = $request->currency_rate ?? '';
            }

            if ($request->insurance_vat_percent) {
                $insurancePrincipleAdditional->insurance_vat_percent = $request->insurance_vat_percent ?? '';
            }

            if ($request->revision_date) {
                $insurancePrincipleAdditional->revision_date = $request->revision_date ?? '';
            }

            $insurancePrincipleAdditional->save();

            $insurancePrincipleAdditional->generateCode();
            if ($request->status == InsurancePrincipleAdditional::DA_DUYET) {
                // Check supplier cũ
                // $dataInsurancePrincipleForm = InsurancePrincipleAdditional::where('type', InsurancePrincipleAdditional::DA_DUYET)
                //     ->where('supplier_id', $request->supplier_id)
                //     ->where('id', '!=', $insurancePrincipleAdditional->id)
                //     ->first();
                // if ($insurancePrincipleAdditional) {
                //     $insurancePrincipleAdditional->type = InsurancePrincipleForm::DA_HUY;
                //     $insurancePrincipleAdditional->save();
                // }

                $insurancePrincipleAdditional->approved_time = Carbon::now();
                $insurancePrincipleAdditional->approved_by = auth()->user()->id;
                $insurancePrincipleAdditional->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo phục lục bổ sung thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show(FirmContractService $firmContractService, $id)
    {
        $object = InsurancePrincipleAdditional::query()->with('supplier')->findOrFail($id);
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        $fullName = auth()->user()->info->fullname;
        // Danh sách tổng hợp hợp đồng bảo hiểm
        $dataInsurances = InsurancePrincipleForm::where('type', InsurancePrincipleForm::DA_DUYET)
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['insurance_principle_contract_id'];
            $supplierId[$key]['contract_code'] = $d['contract_code'];
            $supplierId[$key]['insurance_principle_request_id'] = $d['insurance_principle_request_id'];
            $supplierId[$key]['insurance_principle_request_code'] = $d['insurance_principle_request_code'];
            $supplierId[$key]['insurance_principle_form_id'] = $d['id'];
            $supplierId[$key]['insurance_principle_form_code'] = $d['form_code'];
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
            $supplierId[$key]['premium_rate'] = $d['premium_rate'];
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
        $object = InsurancePrincipleAdditional::query()->with('supplier')->findOrFail($id);
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        $fullName = auth()->user()->info->fullname;
        // Danh sách tổng hợp hợp đồng bảo hiểm
        $dataInsurances = InsurancePrincipleForm::where('type', InsurancePrincipleForm::DA_DUYET)
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['insurance_principle_contract_id'];
            $supplierId[$key]['contract_code'] = $d['contract_code'];
            $supplierId[$key]['insurance_principle_request_id'] = $d['insurance_principle_request_id'];
            $supplierId[$key]['insurance_principle_request_code'] = $d['insurance_principle_request_code'];
            $supplierId[$key]['insurance_principle_form_id'] = $d['id'];
            $supplierId[$key]['insurance_principle_form_code'] = $d['form_code'];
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
            $supplierId[$key]['premium_rate'] = $d['premium_rate'];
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
        $object = InsurancePrincipleAdditional::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        if($request->status == 1) {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'supplier_id' => 'required',
                'additional_code' => 'required|min:5|max:25',
                'insurance_principle_form_after_code' => 'required',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'contract_code' => 'required',
                'additional_code' => 'required|min:5|max:25',
                'insurance_principle_form_after_code' => 'required',
                'supplier_id' => 'required|exists:customers,id',
                // 'weight' =>  'required',
                'account_name' => 'required',
                'revision_date' => 'required',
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

        $translate = [
            'additional_code.min' => 'Nhập lớn hơn 5 ký tự',
            'additional_code.max' => 'Không nhập quá 25 ký tự',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phục lục bổ sung thất bại!', $validate->errors());
        }
        $message = 'Tạo phục lục bổ sung thành công!';
        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->type = $request->status;
            $object->contract_code = $request->contract_code;
            $object->weight = $request->weight ?? '';
            $object->additional_code = $request->additional_code;
            $object->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $object->insurance_principle_request_id = $request->insurance_principle_request_id ?? '';
            $object->insurance_principle_request_code = $request->insurance_principle_request_code ?? '';
            $object->insurance_principle_form_id = $request->insurance_principle_form_id ?? '';
            $object->insurance_principle_form_code = $request->insurance_principle_form_code ?? '';
            $object->insurance_principle_form_after_id = $request->insurance_principle_form_after_id ?? '';
            $object->insurance_principle_form_after_code = $request->insurance_principle_form_after_code ?? '';
            $object->premium_rate = $request->premium_rate ?? '';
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

            if ($request->revision_date) {
                $object->revision_date = $request->revision_date ?? '';
            }
            $object->save();

            if ($request->status == InsurancePrincipleAdditional::DA_DUYET) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo phục lục bổ sung thất bại!');
        }
    }


    public function delete($id)
    {
        $object = InsurancePrincipleAdditional::find($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa phục lục bổ sung này!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        $object->delete();

        $message = array(
            "message" => "Xóa phục lục bổ sung thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('insurance.principleAdditional.index')->with($message);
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

    public function getDataForPrincipleAdditional($id)
    {
        $result = InsurancePrincipleFormAfter::query()->with('supplier')
            ->select(['insurance_principle_form_afters.*', 'insurance_principle_forms.premium_rate'])
            ->join('insurance_principle_forms', 'insurance_principle_forms.id', '=', 'insurance_principle_form_afters.insurance_principle_form_id')
            ->findOrFail($id);
        return $this->responseSuccess($result);
    }

    public function print($id, Request $request)
    {
        try {
            $currency = Currency::query()->pluck('name', 'id')->toArray();
            $province = Province::query()->pluck('name', 'id')->toArray();
            $object = InsurancePrincipleAdditional::with(['supplier', 'nation', 'warehouse', 'start_port', 'end_port'])->orderBy('created_at', 'desc')->firstOrFail();
            $objectForm = InsurancePrincipleForm::query()->with(['supplier', 'nation', 'warehouse', 'start_port', 'end_port'])->where('id', $object->insurance_principle_form_id)->first();
            $printService = new InsurancePrincipleAdditionalPrint();
            $data = $printService->getDataPrint($object, $currency, $request->print_type);
            $template = ReportTemplate::where('id', ReportTemplate::PHUC_LUC_BO_SUNG_BAO_HIEM)->firstOrFail();
            $template = fillReport($template->template, $data);
            $template = clearNull($template);
            return view('print', compact('template'));
        }catch (\Exception $exception) {
            dd($exception);
        }
    }

    public function printList(Request $request) {
        $objects = InsurancePrincipleAdditional::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = InsurancePrincipleAdditionalPrint::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_BO_SUNG_BAO_HIEM)->firstOrFail();
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $objects = InsurancePrincipleFormAfter::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = InsurancePrincipleAdditionalPrint::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH PHỤC LỤC BỔ SUNG';
        $result['COLSPAN'] = 8;

        return (new InsurancePrincipleFormExcel())
            ->forData($result)
            ->download('danh_sach_phuc_luc_bo_sung.xlsx');
    }
}
