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
use App\Model\Insurance\InsurancePrincipleContract;
use App\Model\Insurance\InsurancePrincipleForm;
use App\Model\Insurance\InsurancePrincipleFormAfter;
use App\Model\Insurance\InsurancePrincipleRequest;
use App\Services\PrintTemplate\InsurancePrincipleFormAfterPrint;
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

class InsurancePrincipleFormAfterController extends Controller
{
    use ResponseTrait;

    protected $view = 'insurance.afters.principle';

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
        $objects = InsurancePrincipleFormAfter::searchByFilter($request)->orderBy('created_at', 'desc');
        return DataTables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('insurance.principleFormAfter.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('contract_code', function ($object) {
                return '<div><a href="' . route('insurance.principleContract.show', $object->insurance_principle_contract_id) . '" title="Xem" target="_blank">' . $object->contract_code . '</a></div>';
            })
            ->editColumn('invoice2_code', function ($object) {
                return $object->invoice2_id ? '<div><a href="' . route('invoice2.show', $object->invoice2_id) . '" title="Xem" target="_blank">' . $object->invoice2_code . '</a></div>' : $object->invoice2_code;
            })
            ->editColumn('insurance_principle_form_code', function ($object) {
                return '<div><a href="' . route('insurance.principleForm.show', $object->insurance_principle_form_id) . '" title="Xem" target="_blank">' . $object->insurance_principle_form_code . '</a></div>';
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->code .' - '. $object->employee_create->fullname;
            })
            ->editColumn('supplier_id', function ($object) {
                return $object->supplier->code . ' - ' . $object->supplier->fullname;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->type, InsurancePrincipleFormAfter::TYPES);
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('insurance.principleFormAfter.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                     $result = $result. ' <a href="' . route('insurance.principleFormAfter.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApproved()) {
                    $result = $result. ' <a href="'.route('insurance.principleAdditional.create', ['insurance-principle-additional' => $object->id]).'" class="dropdown-item" title="Tạo phục lục BS"><i class="fa fa-angle-right"></i> Tạo phục lục BS</a>';
                }
                $result = $result . ' <a href="' . route('insurance.principleFormAfter.print', $object->id) . '" title="In phiếu BS" target="_blank" class="dropdown-item"><i class ="fa fa-angle-right"></i> In phiếu BS</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'contract_code', 'action', 'insurance_principle_form_code', 'invoice2_code'])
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
            $supplierId[$key]['insurance_principle_form_id'] = $d['id'];
            $supplierId[$key]['insurance_principle_form_code'] = $d['form_code'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['insurance_principle_contract_id'];
            $supplierId[$key]['contract_code'] = $d['contract_code'];
            $supplierId[$key]['insurance_principle_request_id'] = $d['insurance_principle_request_id'];
            $supplierId[$key]['insurance_principle_request_code'] = $d['insurance_principle_request_code'];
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
            $supplierId[$key]['customer_contact_email'] = $d['customer_contact_email'];
            $supplierId[$key]['premium_rate'] = $d['premium_rate'];
            $supplierId[$key]['invoice2_id'] = $d['invoice2_id'];
            $supplierId[$key]['buy_contract2_id'] = $d['buy_contract2_id'];
            $supplierId[$key]['invoice2_date'] = $d['invoice2_date'];
            $supplierId[$key]['invoice2_code'] = $d['invoice2_code'];
            $supplierId[$key]['buy_contract2_code'] = $d['buy_contract2_code'];
            $supplierId[$key]['start_port_id'] = $d['start_port_id'];
            $supplierId[$key]['end_port_id'] = $d['end_port_id'];
            $supplierId[$key]['release_address'] = $d['supplier']['fullname'];
            $supplierId[$key]['weight'] = $d['weight'];
            $supplierId[$key]['waybill_number'] = $d['waybill_number'];
            $supplierId[$key]['product_name'] = $d['product_name'];
            $supplierId[$key]['insurance_number'] = $d['insurance_number'];
            $supplierId[$key]['insurance_number_currency_id'] = $d['insurance_number_currency_id'];
            $supplierId[$key]['package_number'] = $d['package_number'];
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
                'insurance_principle_form_code' => 'required',
                'contract_code' => 'required',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'contract_code' => 'required',
                'insurance_principle_form_code' => 'required',
                'insurance_principle_request_code' => 'required',
                'contract_signing_date' => 'required|date',
                'supplier_id' => 'required|exists:customers,id',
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
                'insurance_condition' => 'required',
                'release_time' => 'required',
                'release_address' => 'required',
                'total_insurance_foreign_number' => 'required|numeric|min:1',
                'total_insurance_country_number' => 'required',
                'address_province_id' => 'required',
                'note' => 'nullable|max:100',
                'customer_contact_name' => 'required|max:255',
                'customer_contact_phone' => 'required|max:255',
                'email' => 'nullable|email|max:255',
                'customer_agent_name' => 'nullable|max:255',
            ];
        }
        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu báo sau thất bại!', $validate->errors());
        }
        $message = 'Tạo phiếu báo sau thành công!';
        DB::beginTransaction();
        try {
            $insurancePrincipleFormAfter = new InsurancePrincipleFormAfter();
            $insurancePrincipleFormAfter->status = $request->status;
            $insurancePrincipleFormAfter->type = $request->status;
            $insurancePrincipleFormAfter->contract_code = $request->contract_code;
            $insurancePrincipleFormAfter->insurance_principle_form_code = $request->insurance_principle_form_code ?? '';
            $insurancePrincipleFormAfter->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $insurancePrincipleFormAfter->insurance_principle_request_id = $request->insurance_principle_request_id ?? '';
            $insurancePrincipleFormAfter->insurance_principle_request_code = $request->insurance_principle_request_code ?? '';
            $insurancePrincipleFormAfter->contract_signing_date = $request->contract_signing_date ?? '';
            $insurancePrincipleFormAfter->insurance_principle_form_id = $request->insurance_principle_form_id;
            $insurancePrincipleFormAfter->note = $request->note ?? '';
            $insurancePrincipleFormAfter->supplier_id = $request->supplier_id ?? '';
            $insurancePrincipleFormAfter->account_number = $request->account_number ?? '';
            $insurancePrincipleFormAfter->tax_code = $request->tax_code ?? '';
            $insurancePrincipleFormAfter->account_name = $request->account_name ?? '';
            $insurancePrincipleFormAfter->business_address = $request->business_address ?? '';
            $insurancePrincipleFormAfter->bank_name = $request->bank_name ?? '';
            $insurancePrincipleFormAfter->customer_mobile = $request->customer_mobile ?? '';
            $insurancePrincipleFormAfter->bank_province_id = $request->bank_province_id ?? '';
            $insurancePrincipleFormAfter->bank_branch = $request->bank_branch ?? '';
            $insurancePrincipleFormAfter->customer_contact_name = $request->customer_contact_name ?? '';
            $insurancePrincipleFormAfter->customer_contact_phone = $request->customer_contact_phone ?? '';
            $insurancePrincipleFormAfter->customer_contact_email = $request->customer_contact_email ?? '';
            $insurancePrincipleFormAfter->customer_agent_name = $request->customer_agent_name ?? '';
            $insurancePrincipleFormAfter->customer_agent_position = $request->customer_agent_position ?? '';
            $insurancePrincipleFormAfter->lc_number = $request->lc_number ?? '';
            $insurancePrincipleFormAfter->invoice2_code = $request->invoice2_code ?? '';
            $insurancePrincipleFormAfter->buy_contract2_code = $request->buy_contract2_code ?? '';
            $insurancePrincipleFormAfter->waybill_number = $request->waybill_number ?? '';
            $insurancePrincipleFormAfter->product_name = $request->product_name ?? '';
            $insurancePrincipleFormAfter->weight = $request->weight ?? '';
            $insurancePrincipleFormAfter->insurance_number = $request->insurance_number ?? '';
            $insurancePrincipleFormAfter->insurance_number_currency_id = $request->insurance_number_currency_id ?? '';
            $insurancePrincipleFormAfter->currency_id = $request->currency_id ?? '';
            $insurancePrincipleFormAfter->nation_id = $request->nation_id ?? '';
            $insurancePrincipleFormAfter->start_port_id = $request->start_port_id ?? '';
            $insurancePrincipleFormAfter->end_port_id = $request->end_port_id ?? '';
            $insurancePrincipleFormAfter->convey = $request->convey ?? '';
            $insurancePrincipleFormAfter->packaging_label = $request->packaging_label ?? '';
            $insurancePrincipleFormAfter->queuing_method = $request->queuing_method ?? '';
            $insurancePrincipleFormAfter->shipping_method = $request->shipping_method ?? '';
            $insurancePrincipleFormAfter->vehicle_number_name = $request->vehicle_number_name ?? '';
            $insurancePrincipleFormAfter->release_address = $request->release_address ?? '';
            $insurancePrincipleFormAfter->total_insurance_foreign_number = $request->total_insurance_foreign_number ?? '';
            $insurancePrincipleFormAfter->insurance_condition = $request->insurance_condition ?? '';
            $insurancePrincipleFormAfter->total_insurance_country_number = $request->total_insurance_country_number ?? '';
            $insurancePrincipleFormAfter->address_province_id = $request->address_province_id ?? '';
            $insurancePrincipleFormAfter->invoice2_id = $request->invoice2_id ?? '';
            $insurancePrincipleFormAfter->buy_contract2_id = $request->buy_contract2_id ?? '';
            $insurancePrincipleFormAfter->package_number = $request->package_number ?? '';

            if ($request->start_date) {
                $insurancePrincipleFormAfter->start_date = $request->start_date ?? '';
            }

            if ($request->dealine_date) {
                $insurancePrincipleFormAfter->dealine_date = $request->dealine_date ?? '';
            }

            if ($request->invoice2_date) {
                $insurancePrincipleFormAfter->invoice2_date = $request->invoice2_date ?? '';
            }

            if ($request->release_time) {
                $insurancePrincipleFormAfter->release_time = $request->release_time ?? '';
            }

            if ($request->warehouse_id) {
                $insurancePrincipleFormAfter->warehouse_id = $request->warehouse_id ?? '';
            }

            if ($request->currency_rate) {
                $insurancePrincipleFormAfter->currency_rate = $request->currency_rate ?? '';
            }

            if ($request->insurance_vat_percent) {
                $insurancePrincipleFormAfter->insurance_vat_percent = $request->insurance_vat_percent ?? '';
            }

            $insurancePrincipleFormAfter->save();

            $insurancePrincipleFormAfter->generateCode();
            if ($request->status == InsurancePrincipleFormAfter::DA_DUYET) {
                // Check supplier cũ
                $dataInsurancePrincipleForm = InsurancePrincipleFormAfter::where('type', InsurancePrincipleFormAfter::DA_DUYET)
                ->where('supplier_id', $request->supplier_id)
                ->where('id', '!=', $insurancePrincipleFormAfter->id)
                ->first();
                if ($dataInsurancePrincipleForm) {
                    $dataInsurancePrincipleForm->type = InsurancePrincipleFormAfter::DA_HUY;
                    $dataInsurancePrincipleForm->save();
                }
                $insurancePrincipleFormAfter->approved_time = Carbon::now();
                $insurancePrincipleFormAfter->approved_by = auth()->user()->id;
                $insurancePrincipleFormAfter->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo phiếu báo sau thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show(FirmContractService $firmContractService, $id)
    {
        $object = InsurancePrincipleFormAfter::query()->with('supplier')->findOrFail($id);
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        // Danh sách tổng hợp hợp đồng bảo hiểm
        $dataInsurances = InsurancePrincipleForm::where('type', InsurancePrincipleForm::DA_DUYET)
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_form_id'] = $d['id'];
            $supplierId[$key]['insurance_principle_form_code'] = $d['form_code'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['insurance_principle_contract_id'];
            $supplierId[$key]['contract_code'] = $d['contract_code'];
            $supplierId[$key]['insurance_principle_request_id'] = $d['insurance_principle_request_id'];
            $supplierId[$key]['insurance_principle_request_code'] = $d['insurance_principle_request_code'];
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
            $supplierId[$key]['customer_contact_email'] = $d['customer_contact_email'];
            $supplierId[$key]['premium_rate'] = $d['premium_rate'];
            $supplierId[$key]['invoice2_id'] = $d['invoice2_id'];
            $supplierId[$key]['buy_contract2_id'] = $d['buy_contract2_id'];
            $supplierId[$key]['invoice2_date'] = $d['invoice2_date'];
            $supplierId[$key]['invoice2_code'] = $d['invoice2_code'];
            $supplierId[$key]['buy_contract2_code'] = $d['buy_contract2_code'];
            $supplierId[$key]['start_port_id'] = $d['start_port_id'];
            $supplierId[$key]['end_port_id'] = $d['end_port_id'];
            $supplierId[$key]['release_address'] = $d['supplier']['fullname'];
            $supplierId[$key]['weight'] = $d['weight'];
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
        $object = InsurancePrincipleFormAfter::query()->with('supplier')->findOrFail($id);
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        // Danh sách tổng hợp hợp đồng bảo hiểm
        $dataInsurances = InsurancePrincipleForm::where('type', InsurancePrincipleForm::DA_DUYET)
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_form_id'] = $d['id'];
            $supplierId[$key]['insurance_principle_form_code'] = $d['form_code'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['insurance_principle_contract_id'];
            $supplierId[$key]['contract_code'] = $d['contract_code'];
            $supplierId[$key]['insurance_principle_request_id'] = $d['insurance_principle_request_id'];
            $supplierId[$key]['insurance_principle_request_code'] = $d['insurance_principle_request_code'];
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
            $supplierId[$key]['customer_contact_email'] = $d['customer_contact_email'];
            $supplierId[$key]['premium_rate'] = $d['premium_rate'];
            $supplierId[$key]['invoice2_id'] = $d['invoice2_id'];
            $supplierId[$key]['buy_contract2_id'] = $d['buy_contract2_id'];
            $supplierId[$key]['invoice2_date'] = $d['invoice2_date'];
            $supplierId[$key]['invoice2_code'] = $d['invoice2_code'];
            $supplierId[$key]['buy_contract2_code'] = $d['buy_contract2_code'];
            $supplierId[$key]['start_port_id'] = $d['start_port_id'];
            $supplierId[$key]['end_port_id'] = $d['end_port_id'];
            $supplierId[$key]['release_address'] = $d['supplier']['fullname'];
            $supplierId[$key]['weight'] = $d['weight'];
            $supplierId[$key]['waybill_number'] = $d['waybill_number'];
            $supplierId[$key]['product_name'] = $d['product_name'];
            $supplierId[$key]['insurance_number'] = $d['insurance_number'];
            $supplierId[$key]['insurance_number_currency_id'] = $d['insurance_number_currency_id'];
            $supplierId[$key]['package_number'] = $d['package_number'];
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
        $object = InsurancePrincipleFormAfter::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        // khi lưu và gửi duyệt -> bắt validate
        if($request->status == 1) {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'supplier_id' => 'required',
                'insurance_principle_form_code' => 'required',
                'contract_code' => 'required',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'contract_code' => 'required',
                'insurance_principle_form_code' => 'required',
                'insurance_principle_request_code' => 'required',
                'contract_signing_date' => 'required|date',
                'supplier_id' => 'required|exists:customers,id',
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
                'insurance_condition' => 'required',
                'release_time' => 'required',
                'release_address' => 'required',
                'total_insurance_foreign_number' => 'required|numeric|min:1',
                'total_insurance_country_number' => 'required',
                'address_province_id' => 'required',
                'note' => 'nullable|max:100',
                'customer_contact_name' => 'required|max:255',
                'customer_contact_phone' => 'required|max:255',
                'email' => 'nullable|email|max:255',
                'customer_agent_name' => 'nullable|max:255',
            ];
        }
        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu báo sau thất bại!', $validate->errors());
        }
        $message = 'Tạo phiếu báo sau thành công!';
        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->type = $request->status;
            $object->contract_code = $request->contract_code;
            $object->insurance_principle_form_code = $request->insurance_principle_form_code ?? '';
            $object->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $object->insurance_principle_request_id = $request->insurance_principle_request_id ?? '';
            $object->insurance_principle_request_code = $request->insurance_principle_request_code ?? '';
            $object->contract_signing_date = $request->contract_signing_date ?? '';
            $object->insurance_principle_form_id = $request->insurance_principle_form_id;
            $object->note = $request->note ?? '';
            $object->supplier_id = $request->supplier_id ?? '';
            $object->account_number = $request->account_number ?? '';
            $object->tax_code = $request->tax_code ?? '';
            $object->account_name = $request->account_name ?? '';
            $object->business_address = $request->business_address ?? '';
            $object->bank_name = $request->bank_name ?? '';
            $object->package_number = $request->package_number ?? '';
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
            $object->weight = $request->weight ?? '';
            $object->insurance_number = $request->insurance_number ?? '';
            $object->insurance_number_currency_id = $request->insurance_number_currency_id ?? '';
            $object->currency_id = $request->currency_id ?? '';
            $object->nation_id = $request->nation_id ?? '';
            $object->start_port_id = $request->start_port_id ?? '';
            $object->end_port_id = $request->end_port_id ?? '';
            $object->convey = $request->convey ?? '';
            $object->packaging_label = $request->packaging_label ?? '';
            $object->queuing_method = $request->queuing_method ?? '';
            $object->shipping_method = $request->shipping_method ?? '';
            $object->vehicle_number_name = $request->vehicle_number_name ?? '';
            $object->release_address = $request->release_address ?? '';
            $object->total_insurance_foreign_number = $request->total_insurance_foreign_number ?? '';
            $object->insurance_condition = $request->insurance_condition ?? '';
            $object->total_insurance_country_number = $request->total_insurance_country_number ?? '';
            $object->address_province_id = $request->address_province_id ?? '';
            $object->invoice2_id = $request->invoice2_id ?? '';
            $object->buy_contract2_id = $request->buy_contract2_id ?? '';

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
                // Check supplier cũ
                $dataInsurancePrincipleForm = InsurancePrincipleFormAfter::where('type', InsurancePrincipleFormAfter::DA_DUYET)
                ->where('supplier_id', $request->supplier_id)
                ->where('id', '!=', $object->id)
                ->first();
                if ($dataInsurancePrincipleForm) {
                    $dataInsurancePrincipleForm->type = InsurancePrincipleFormAfter::DA_HUY;
                    $dataInsurancePrincipleForm->save();
                }
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo phiếu báo sau thất bại!');
        }
    }


    public function delete($id)
    {
        $object = InsurancePrincipleFormAfter::find($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa phiếu báo sau này!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        $object->delete();

        $message = array(
            "message" => "Xóa phiếu báo sau thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('insurance.principleFormAfter.index')->with($message);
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

    public function print($id, Request $request)
    {
        try {
            $currency = Currency::query()->pluck('name', 'id')->toArray();
            $province = Province::query()->pluck('name', 'id')->toArray();
            $object = InsurancePrincipleFormAfter::with(['supplier', 'nation', 'warehouse', 'start_port', 'end_port'])->orderBy('created_at', 'desc')->firstOrFail();
            $objectForm = InsurancePrincipleForm::query()->with(['supplier', 'nation', 'warehouse', 'start_port', 'end_port'])->where('id', $object->insurance_principle_form_id)->first();
            $printService = new InsurancePrincipleFormAfterPrint();
            $data = $printService->getDataPrint($object, $objectForm, $currency, $request->print_type);
            $template = ReportTemplate::where('id', ReportTemplate::PHIEU_BAO_SAU_BAO_HIEM)->firstOrFail();
            $template = fillReport($template->template, $data);
            $template = clearNull($template);
            return view('print', compact('template'));
        }catch (\Exception $exception) {
            dd($exception);
        }
    }

    public function printList(Request $request) {
        $objects = InsurancePrincipleFormAfter::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = InsurancePrincipleFormAfterPrint::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_BAO_SAU)->firstOrFail();
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $objects = InsurancePrincipleFormAfter::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = InsurancePrincipleFormAfterPrint::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'DANH SÁCH PHIẾU BÁO SAU';
        $result['COLSPAN'] = 8;

        return (new InsurancePrincipleFormExcel())
            ->forData($result)
            ->download('danh_sach_phieu_bao_sau.xlsx');
    }
}
