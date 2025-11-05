<?php

namespace App\Http\Controllers\Insurance;

use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Currency;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Insurance\InsurancePrincipleContract;
use App\Model\Insurance\InsurancePrincipleRequest;
use App\Services\PrintTemplate\InsurancePrincipleFormPrint;
use App\Services\PrintTemplate\InsurancePrincipleRequestPrint;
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

class InsurancePrincipleRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'insurance.requests.principle';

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
        $objects = InsurancePrincipleRequest::searchByFilter($request)->orderBy('created_at', 'desc');
        return DataTables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('insurance.principleRequest.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('contract_code', function ($object) {
                return '<div><a href="' . route('insurance.principleContract.show', $object->insurance_principle_contract_id) . '" title="Xem" target="_blank">' . $object->contract_code . '</a></div>';
            })
            ->editColumn('invoice2_code', function ($object) {
                return $object->invoice2_id ? '<div><a href="' . route('invoice2.show', $object->invoice2_id) . '" title="Xem" target="_blank">' . $object->invoice2_code . '</a></div>' : $object->invoice2_code;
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
                return getStatus($object->status, InsurancePrincipleRequest::STATUSES);
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('insurance.principleRequest.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                     $result = $result. ' <a href="' . route('insurance.principleRequest.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }

                if ($object->canInsuranceForm()) {
                    $result = $result. ' <a href="'.route('insurance.principleForm.create', ['insurance-principle-form' => $object->id]).'" class="dropdown-item" title="Tạo đơn bảo hiểm"><i class="fa fa-angle-right"></i> Tạo đơn bảo hiểm</a>';
                }
                $result = $result . ' <a href="' . route('insurance.principleRequest.print', $object->id) . '" title="In" class="dropdown-item print-principleForm" data-id="'.$object->id.'"><i class ="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'contract_code','invoice2_code', 'action'])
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
        $dataInsurances = InsurancePrincipleContract::where('type', InsurancePrincipleContract::DA_DUYET)
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['id'];
            $supplierId[$key]['contract_code'] = $d['code_input'];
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
            $supplierId[$key]['customer_contact_email'] = $d['customer_contact_email'];
            $supplierId[$key]['customer_agent_position'] = $d['customer_agent_position'];
            $supplierId[$key]['code_input'] = $d['code_input'];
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
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'contract_code' => 'required',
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
                'waybill_number' =>  'nullable|max:30',
                // 'weight' =>  'required',
                'package_number' =>  'nullable|max:30',
                'company_account_id' =>  'required',
                'product_name' =>  'required|max:100',
                'insurance_number' =>  'required|numeric|min:1',
                'warehouse_id' =>  'required',
                'note' => 'nullable|max:100',
                'customer_contact_name' => 'required|max:255',
                'customer_contact_phone' => 'required|max:255',
                'email' => 'nullable|email|max:255',
                'customer_agent_name' => 'nullable|max:255',
                'total_insurance_number' => 'required|numeric|min:1',
                'address_province_id' => 'required',
                'lc_number' => 'nullable|max:50',
                'packaging_label' => 'nullable|max:50',
                'queuing_method' => 'nullable|max:50',
            ];
        }
        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'product_name.max' => 'Không nhập quá 100 ký tự',
                'waybill_number.max' => 'Không nhập quá 30 ký tự',
                'package_number.max' => 'Không nhập quá 30 ký tự',
                'lc_number.max' => 'Không nhập quá 50 ký tự',
                'packaging_label.max' => 'Không nhập quá 50 ký tự',
                'queuing_method.max' => 'Không nhập quá 50 ký tự'
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Lập phiếu yêu cầu bảo hiểm thất bại!', $validate->errors());
        }

        $message = 'Lập phiếu yêu cầu bảo hiểm thành công!';
        DB::beginTransaction();
        try {
            $insurancePrincipleRequest = new InsurancePrincipleRequest();
            $insurancePrincipleRequest->status = $request->status;
            $insurancePrincipleRequest->contract_code = $request->contract_code;
            $insurancePrincipleRequest->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $insurancePrincipleRequest->contract_signing_date = $request->contract_signing_date ?? '';
            $insurancePrincipleRequest->note = $request->note ?? '';
            $insurancePrincipleRequest->supplier_id = $request->supplier_id ?? '';
            $insurancePrincipleRequest->account_number = $request->account_number ?? '';
            $insurancePrincipleRequest->tax_code = $request->tax_code ?? '';
            $insurancePrincipleRequest->account_name = $request->account_name ?? '';
            $insurancePrincipleRequest->business_address = $request->business_address ?? '';
            $insurancePrincipleRequest->bank_name = $request->bank_name ?? '';
            $insurancePrincipleRequest->customer_mobile = $request->customer_mobile ?? '';
            $insurancePrincipleRequest->bank_province_id = $request->bank_province_id ?? '';
            $insurancePrincipleRequest->bank_branch = $request->bank_branch ?? '';
            $insurancePrincipleRequest->customer_contact_name = $request->customer_contact_name ?? '';
            $insurancePrincipleRequest->customer_contact_phone = $request->customer_contact_phone ?? '';
            $insurancePrincipleRequest->customer_contact_email = $request->customer_contact_email ?? '';
            $insurancePrincipleRequest->customer_agent_name = $request->customer_agent_name ?? '';
            $insurancePrincipleRequest->customer_agent_position = $request->customer_agent_position ?? '';
            $insurancePrincipleRequest->lc_number = $request->lc_number ?? '';
            $insurancePrincipleRequest->invoice2_code = $request->invoice2_code ?? '';
            $insurancePrincipleRequest->buy_contract2_code = $request->buy_contract2_code ?? '';
            $insurancePrincipleRequest->waybill_number = $request->waybill_number ?? '';
            $insurancePrincipleRequest->package_number = $request->package_number ?? '';
            $insurancePrincipleRequest->weight = $request->weight ?? '';
            $insurancePrincipleRequest->product_name = $request->product_name ?? '';
            $insurancePrincipleRequest->insurance_number = $request->insurance_number ?? '';
            $insurancePrincipleRequest->insurance_number_currency_id = $request->insurance_number_currency_id ?? '';
            $insurancePrincipleRequest->currency_id = $request->currency_id ?? '';
            $insurancePrincipleRequest->nation_id = $request->nation_id ?? '';
            $insurancePrincipleRequest->start_port_id = $request->start_port_id ?? '';
            $insurancePrincipleRequest->end_port_id = $request->end_port_id ?? '';
            $insurancePrincipleRequest->convey = $request->convey ?? '';
            $insurancePrincipleRequest->packaging_label = $request->packaging_label ?? '';
            $insurancePrincipleRequest->queuing_method = $request->queuing_method ?? '';
            $insurancePrincipleRequest->shipping_method = $request->shipping_method ?? '';
            $insurancePrincipleRequest->vehicle_number_name = $request->vehicle_number_name ?? '';
            $insurancePrincipleRequest->total_insurance_number = $request->total_insurance_number ?? '';
            $insurancePrincipleRequest->address_province_id = $request->address_province_id ?? '';
            $insurancePrincipleRequest->invoice2_id = $request->invoice2_id ?? '';
            $insurancePrincipleRequest->buy_contract2_id = $request->buy_contract2_id ?? '';
            $insurancePrincipleRequest->invoice2_date = $request->invoice2_date ?? '';
            if ($request->company_account_id) {
                $insurancePrincipleRequest->company_account_id = $request->company_account_id ?? '';
            }

            if ($request->start_date) {
                $insurancePrincipleRequest->start_date = $request->start_date ?? '';
            }

            if ($request->dealine_date) {
                $insurancePrincipleRequest->dealine_date = $request->dealine_date ?? '';
            }

            if ($request->warehouse_id) {
                $insurancePrincipleRequest->warehouse_id = $request->warehouse_id ?? '';
            }

            $insurancePrincipleRequest->save();

            $insurancePrincipleRequest->generateCode();
            if ($request->status == InsurancePrincipleRequest::DA_DUYET) {
                $insurancePrincipleRequest->approved_time = Carbon::now();
                $insurancePrincipleRequest->approved_by = auth()->user()->id;
                $insurancePrincipleRequest->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Lập phiếu yêu cầu bảo hiểm thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show(FirmContractService $firmContractService, $id)
    {
        $object = InsurancePrincipleRequest::query()->with('supplier')->findOrFail($id);
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        // Danh sách tổng hợp hợp đồng bảo hiểm
        $dataInsurances = InsurancePrincipleContract::where('type', InsurancePrincipleContract::DA_DUYET)
            ->with(['supplier'])
            ->get()
            ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['id'];
            $supplierId[$key]['contract_code'] = $d['code_input'];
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
            $supplierId[$key]['code_input'] = $d['code_input'];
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
        $object = InsurancePrincipleRequest::query()->with('supplier')->findOrFail($id);
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        // Danh sách tổng hợp hợp đồng bảo hiểm
        $dataInsurances = InsurancePrincipleContract::where('type', InsurancePrincipleContract::DA_DUYET)
        ->with(['supplier'])
        ->get()
        ->toArray();
        $supplierId = [];
        foreach ($dataInsurances as $key => $d) {
            $supplierId[$key] = $d['supplier'];
            $supplierId[$key]['insurance_principle_contract_id'] = $d['id'];
            $supplierId[$key]['contract_code'] = $d['code_input'];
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
            $supplierId[$key]['code_input'] = $d['code_input'];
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
        $object = InsurancePrincipleRequest::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        // khi lưu và gửi duyệt -> bắt validate
        if($request->status == 1) {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'supplier_id' => 'required',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'contract_code' => 'required',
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
                'waybill_number' =>  'nullable|max:30',
                // 'weight' =>  'required',
                'package_number' =>  'nullable|max:30',
                'company_account_id' =>  'required',
                'product_name' =>  'required|max:100',
                'insurance_number' =>  'required|numeric|min:1',
                'warehouse_id' =>  'required',
                'note' => 'nullable|max:100',
                'customer_contact_name' => 'required|max:255',
                'customer_contact_phone' => 'required|max:255',
                'email' => 'nullable|email|max:255',
                'customer_agent_name' => 'nullable|max:255',
                'total_insurance_number' => 'required|numeric|min:1',
                'address_province_id' => 'required',
                'lc_number' => 'nullable|max:50',
                'packaging_label' => 'nullable|max:50',
                'queuing_method' => 'nullable|max:50',
            ];
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'product_name.max' => 'Không nhập quá 100 ký tự',
                'waybill_number.max' => 'Không nhập quá 30 ký tự',
                'package_number.max' => 'Không nhập quá 30 ký tự',
                'lc_number.max' => 'Không nhập quá 50 ký tự',
                'packaging_label.max' => 'Không nhập quá 50 ký tự',
                'queuing_method.max' => 'Không nhập quá 50 ký tự'
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Lập phiếu yêu cầu bảo hiểm thất bại!', $validate->errors());
        }
        $message = 'Lập phiếu yêu cầu bảo hiểm thành công!';
        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->contract_code = $request->contract_code;
            $object->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $object->contract_signing_date = $request->contract_signing_date ?? '';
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
            $object->package_number = $request->package_number ?? '';
            $object->weight = $request->weight ?? '';
            $object->product_name = $request->product_name ?? '';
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
            $object->total_insurance_number = $request->total_insurance_number ?? '';
            $object->address_province_id = $request->address_province_id ?? '';
            $object->invoice2_id = $request->invoice2_id ?? '';
            $object->buy_contract2_id = $request->buy_contract2_id ?? '';
            $object->invoice2_date = $request->invoice2_date ?? '';
            if ($request->company_account_id) {
                $object->company_account_id = $request->company_account_id ?? '';
            }
            if ($request->start_date) {
                $object->start_date = $request->start_date ?? '';
            }

            if ($request->dealine_date) {
                $object->dealine_date = $request->dealine_date ?? '';
            }

            if ($request->warehouse_id) {
                $object->warehouse_id = $request->warehouse_id ?? '';
            }

            $object->save();

            if ($request->status == InsurancePrincipleRequest::DA_DUYET) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Lập phiếu yêu cầu bảo hiểm thất bại!');
        }
    }


    public function delete($id)
    {
        $object = InsurancePrincipleRequest::find($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa HĐ yêu cầu bảo hiểm này!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        $object->delete();

        $message = array(
            "message" => "Xóa phiêu yêu cầu bảo hiểm thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('insurance.principleRequest.index')->with($message);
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

    public function print($id, Request $request)
    {
        try {
            $currency = Currency::query()->pluck('name', 'id')->toArray();
            $province = Province::query()->pluck('name', 'id')->toArray();

            $object = InsurancePrincipleRequest::query()->with(['supplier', 'nation', 'warehouse', 'start_port', 'end_port'])->findOrFail($id);
            // $object = InsurancePrincipleForm::query()->with(['supplier', 'nation', 'warehouse', 'start_port', 'end_port'])->findOrFail($id);
            if (isset($request->print_type) && $request->print_type == 'form_1') {
                $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_BAO_HIEM_MAU_1)->firstOrFail();
                $printService = new InsurancePrincipleRequestPrint();
                $data = $printService->getDataPrint($object, $currency, $province);
                $template = fillReport($template->template, $data);
                $template = clearNull($template);
                return view('print', compact('template'));
            }

            if (isset($request->print_type) && $request->print_type == 'form_2') {
                $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_BAO_HIEM_MAU_2)->firstOrFail();
                $printService = new InsurancePrincipleRequestPrint();
                $data = $printService->getDataPrint($object, $currency, $province);
                $template = fillReport($template->template, $data);
                $template = clearNull($template);
                return view('print', compact('template'));
            }
        }catch (\Exception $exception) {
            dd($exception);
        }
    }

    public function printList(Request $request) {
        $objects = InsurancePrincipleRequest::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        $result['CHI_TIET'] = InsurancePrincipleFormPrint::printList($objects);
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_DON_BAO_HIEM)->firstOrFail();
        $template = fillReport($template->template,$result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        // $objects = InsurancePrincipleForm::searchByFilter($request)->orderBy('created_at', 'desc')->get();
        // $result['CHI_TIET'] = InsurancePrincipleFormPrint::printList($objects);
        // $result['HEADER'] = Auth::user()->info->company->header;
        // $result['TITLE'] = 'DANH SÁCH ĐƠN BẢO HIỂM';
        // $result['COLSPAN'] = 8;

        // return (new InsurancePrincipleFormExcel())
        //     ->forData($result)
        //     ->download('danh_sach_don_bao_hiem.xlsx');
    }
}
