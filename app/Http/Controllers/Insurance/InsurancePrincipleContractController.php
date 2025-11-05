<?php

namespace App\Http\Controllers\Insurance;

use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Insurance\InsurancePrincipleAdditional;
use App\Model\Insurance\InsurancePrincipleContract;
use App\Model\Insurance\InsurancePrincipleForm;
use App\Model\Insurance\InsurancePrincipleFormAfter;
use App\Model\Insurance\InsurancePrincipleRequest;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use stdClass;
use Response;
use Yajra\DataTables\Facades\DataTables;

class InsurancePrincipleContractController extends Controller
{
    use ResponseTrait;

    protected $view = 'insurance.contracts.principle';

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['_type']));
    }

    public function list(Request $request)
    {
        $_type = 'all';
        return view($this->view . '.list', compact(['_type']));
    }


    public function searchData(Request $request)
    {
        $objects = InsurancePrincipleContract::searchByFilter($request)->orderBy('created_at', 'desc');
        return DataTables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('insurance.principleContract.show', $object->id) . '" title="Xem" target="_blank">' . $object->code_input . '</a></div>';
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y");
            })
            ->editColumn('contract_signing_date', function ($object) {
                return $object->contract_signing_date ? $object->contract_signing_date->format("d/m/Y") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->code .' - '. $object->employee_create->fullname;
            })
            ->editColumn('supplier_id', function ($object) {
                return $object->supplier ? $object->supplier->code . ' - ' . $object->supplier->fullname : '';
            })
            ->editColumn('premium_rate', function ($object) {
                return $object->premium_rate ? $object->premium_rate . '%' : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->type, InsurancePrincipleContract::TYPES);
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('insurance.principleContract.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                     $result = $result. ' <a href="' . route('insurance.principleContract.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApproved()) {
                    $result = $result. ' <a href="'.route('insurance.principleRequest.create', ['insurance-principle-request' => $object->id]).'" class="dropdown-item" title="Tạo phiếu YCBH"><i class="fa fa-angle-right"></i> Tạo phiếu YCBH</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param FirmContractService $firmContractService
     * @return Application|Factory|View
     */
    public function create(FirmContractService $firmContractService)
    {
        $dataInsurances = InsurancePrincipleContract::where('type', InsurancePrincipleContract::DA_DUYET)
            ->get()
            ->toArray();
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        $fullName = auth()->user()->info->fullname;
        return view($this->view . '.create', compact([
            'templates',
            'accounts',
            'provinces',
            'fullName',
            'dataInsurances',
            'department_main',
            'departments_support',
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
                'code_input' => 'required|min:5|max:25',
                'supplier_id' => 'required|exists:customers,id',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'code_input' => 'required|min:5|max:25',
                'premium_rate' => 'required',
                'contract_signing_date' => 'required|date',
                'supplier_id' => 'required|exists:customers,id',
                'account_name' => 'required',
                'tax_code' => 'required',
                'account_number' => 'required',
                'business_address' => 'required',
                'customer_mobile' => 'required',
                'bank_name' =>  'required',
                'note' => 'nullable|max:100',
                'customer_contact_name' => 'required|max:255',
                'customer_contact_phone' => 'required|max:255',
                'email' => 'nullable|email|max:255',
                'customer_agent_name' => 'nullable|max:255',
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240',
            ];
        }

        $translate = [
            'code_input.min' => 'Nhập lớn hơn 5 ký tự',
            'code_input.max' => 'Không nhập quá 25 ký tự',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Lập hợp đồng nguyên tắc mua bảo hiểm thất bại!', $validate->errors());
        }
        $message = 'Lập hợp đồng nguyên tắc mua bảo hiểm thành công!';
        DB::beginTransaction();
        try {
            $insurancePrincipleContract = new InsurancePrincipleContract();
            $insurancePrincipleContract->status = $request->status;
            $insurancePrincipleContract->code_input = $request->code_input;
            $insurancePrincipleContract->type = $request->status;
            $insurancePrincipleContract->premium_rate = $request->premium_rate ?? '';
            $insurancePrincipleContract->contract_signing_date = $request->contract_signing_date ?? '';
            $insurancePrincipleContract->note = $request->note ?? '';
            $insurancePrincipleContract->supplier_id = $request->supplier_id ?? '';
            $insurancePrincipleContract->account_number = $request->account_number ?? '';
            $insurancePrincipleContract->tax_code = $request->tax_code ?? '';
            $insurancePrincipleContract->account_name = $request->account_name ?? '';
            $insurancePrincipleContract->business_address = $request->business_address ?? '';
            $insurancePrincipleContract->bank_name = $request->bank_name ?? '';
            $insurancePrincipleContract->customer_mobile = $request->customer_mobile ?? '';
            $insurancePrincipleContract->bank_province_id = $request->bank_province_id ?? '';
            $insurancePrincipleContract->bank_branch = $request->bank_branch ?? '';
            $insurancePrincipleContract->customer_contact_id = $request->customer_contact_id ?? '';
            $insurancePrincipleContract->customer_contact_name = $request->customer_contact_name ?? '';
            $insurancePrincipleContract->customer_contact_phone = $request->customer_contact_phone ?? '';
            $insurancePrincipleContract->customer_contact_email = $request->customer_contact_email ?? '';
            $insurancePrincipleContract->customer_agent_id = $request->customer_agent_id ?? '';
            $insurancePrincipleContract->customer_agent_name = $request->customer_agent_name ?? '';
            $insurancePrincipleContract->customer_agent_position = $request->customer_agent_position ?? '';
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'insurance_principle_contract');
                $results[] = $insurancePrincipleContract->attachments;
                $insurancePrincipleContract->attachments = join(', ', $results);
            }
            $insurancePrincipleContract->save();

            $insurancePrincipleContract->generateCode();
            if ($request->status == InsurancePrincipleContract::DA_DUYET) {
                // Check supplier cũ
                $dataInsuranceList = InsurancePrincipleContract::where('type', InsurancePrincipleContract::DA_DUYET)
                    ->where('supplier_id', $request->supplier_id)
                    ->where('id', '!=', $insurancePrincipleContract->id)
                    ->get();
                foreach ($dataInsuranceList as $dataInsurance) {
                    $dataInsurance->type = InsurancePrincipleContract::DA_HUY;
                    $dataInsurance->status = InsurancePrincipleContract::DA_HUY;
                    $dataInsurance->save();
                    // Check yêu cầu bảo hiểm
                    $insurancePrincipleRequests = InsurancePrincipleRequest::where('status',  [InsurancePrincipleRequest::DA_DUYET, InsurancePrincipleRequest::DA_CO_DON])
                    ->where('insurance_principle_contract_id', $dataInsurance->id)
                    ->first();
                    if ($insurancePrincipleRequests) {
                        $insurancePrincipleRequests->type = InsurancePrincipleRequest::DA_HUY;
                        $insurancePrincipleRequests->status = InsurancePrincipleRequest::DA_HUY;
                        $insurancePrincipleRequests->save();
                        // Check đơn bảo hiểm
                        $insurancePrincipleForm = InsurancePrincipleForm::where('type',  [InsurancePrincipleForm::DA_DUYET])
                            ->where('insurance_principle_request_id', $insurancePrincipleRequests->id)
                            ->first();
                        if ($insurancePrincipleForm) {
                            $insurancePrincipleForm->type = insurancePrincipleForm::DA_HUY;
                            $insurancePrincipleForm->status = insurancePrincipleForm::DA_HUY;
                            $insurancePrincipleForm->save();
                        }
                        // Check phiếu báo sau
                        $insurancePrincipleFormAfter = InsurancePrincipleFormAfter::whereIn('type',  [insurancePrincipleFormAfter::DA_DUYET, InsurancePrincipleFormAfter::CO_HIEU_LUC])
                            ->where('insurance_principle_request_id', $insurancePrincipleRequests->id)
                            ->first();
                        if ($insurancePrincipleFormAfter) {
                            $insurancePrincipleFormAfter->type = insurancePrincipleFormAfter::DA_HUY;
                            $insurancePrincipleFormAfter->status = insurancePrincipleFormAfter::DA_HUY;
                            $insurancePrincipleFormAfter->save();
                        }

                        // Check phục lục bổ sung
                        $insurancePrincipleFormAdditional = InsurancePrincipleAdditional::whereIn('type',  [InsurancePrincipleAdditional::DA_DUYET])
                            ->where('insurance_principle_request_id', $insurancePrincipleRequests->id)
                            ->first();
                        if ($insurancePrincipleFormAfter) {
                            $insurancePrincipleFormAdditional->type = InsurancePrincipleAdditional::DA_HUY;
                            $insurancePrincipleFormAdditional->status = InsurancePrincipleAdditional::DA_HUY;
                            $insurancePrincipleFormAdditional->save();
                        }
                    } else {
                        $insurancePrincipleRequests = InsurancePrincipleRequest::where('status',  [InsurancePrincipleRequest::DANG_TAO])
                        ->where('insurance_principle_contract_id', $dataInsurance->id)
                        ->first();
                        if ($insurancePrincipleRequests) {
                            $insurancePrincipleRequests->insurance_principle_contract_id = $insurancePrincipleContract->id;
                            $insurancePrincipleRequests->contract_code = $insurancePrincipleContract->code_input;
                            $insurancePrincipleRequests->contract_signing_date = $insurancePrincipleContract->contract_signing_date;
                            $insurancePrincipleRequests->supplier_id = $insurancePrincipleContract->supplier_id;
                            $insurancePrincipleRequests->account_number = $insurancePrincipleContract->account_number;
                            $insurancePrincipleRequests->tax_code = $insurancePrincipleContract->tax_code;
                            $insurancePrincipleRequests->account_name = $insurancePrincipleContract->account_name;
                            $insurancePrincipleRequests->business_address = $insurancePrincipleContract->business_address;
                            $insurancePrincipleRequests->bank_name = $insurancePrincipleContract->bank_name;
                            $insurancePrincipleRequests->customer_mobile = $insurancePrincipleContract->customer_mobile;
                            $insurancePrincipleRequests->bank_province_id = $insurancePrincipleContract->bank_province_id;
                            $insurancePrincipleRequests->bank_branch = $insurancePrincipleContract->bank_branch;
                            $insurancePrincipleRequests->customer_contact_name = $insurancePrincipleContract->customer_contact_name;
                            $insurancePrincipleRequests->customer_contact_phone = $insurancePrincipleContract->customer_contact_phone;
                            $insurancePrincipleRequests->customer_contact_email = $insurancePrincipleContract->customer_contact_email;
                            $insurancePrincipleRequests->customer_agent_name = $insurancePrincipleContract->customer_agent_name;
                            $insurancePrincipleRequests->customer_agent_position = $insurancePrincipleContract->customer_agent_position;
                            $insurancePrincipleRequests->save();
                        }
                    }

                }
                $insurancePrincipleContract->approved_time = Carbon::now();
                $insurancePrincipleContract->approved_by = auth()->user()->id;
                $insurancePrincipleContract->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Lập hợp đồng nguyên tắc mua bảo hiểm thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show(FirmContractService $firmContractService, $id)
    {
        $object = InsurancePrincipleContract::query()->with('supplier')->findOrFail($id);
        $dataInsurances = InsurancePrincipleContract::where('status', InsurancePrincipleContract::DA_DUYET)
            ->where('id', '!=', $object->id)
            ->get()
            ->toArray();
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        return view($this->view . '.show', compact([
            'templates',
            'accounts',
            'dataInsurances',
            'provinces',
            'department_main',
            'departments_support',
            'object'
        ]));
    }


    /**
     * @param FirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(FirmContractService $firmContractService, $id)
    {
        $object = InsurancePrincipleContract::query()->with('supplier')->findOrFail($id);
        $deputies = $object->supplier ? $object->supplier->deputies : [];
        $object->deputies = $deputies;
        $contacts = $object->supplier ? $object->supplier->contacts : [];
        $object->contacts = $contacts;
        $dataInsurances = InsurancePrincipleContract::where('type', InsurancePrincipleContract::DA_DUYET)
            ->where('id', '!=', $object->id)
            ->get()
            ->toArray();
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        return view($this->view . '.edit', compact([
            'templates',
            'accounts',
            'dataInsurances',
            'provinces',
            'department_main',
            'departments_support',
            'object'
        ]));
    }

    /**
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(Request $request, $id)
    {
        $object = InsurancePrincipleContract::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [];
        // khi lưu và gửi duyệt -> bắt validate
        if($request->status == 1) {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'code_input' => 'required|min:5|max:25',
                'supplier_id' => 'required|exists:customers,id',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'code_input' => 'required|min:5|max:25',
                'premium_rate' => 'required',
                'contract_signing_date' => 'required|date',
                'supplier_id' => 'required|exists:customers,id',
                'account_name' => 'required',
                'tax_code' => 'required',
                'account_number' => 'required',
                'business_address' => 'required',
                'customer_mobile' => 'required',
                'bank_name' =>  'required',
                'note' => 'nullable|max:100',
                'customer_contact_name' => 'required|max:255',
                'customer_contact_phone' => 'required|max:255',
                'email' => 'nullable|email|max:255',
                'customer_agent_name' => 'nullable|max:255',
                'attachments.*' => 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240',
            ];

            if ($object->attachments) {
                $rule['attachments'] = 'nullable|array|min:1';
            } else {
                $rule['attachments'] = 'required|array|min:1';
            }
        }
        $translate = [
            'code_input.min' => 'Nhập lớn hơn 5 ký tự',
            'code_input.max' => 'Không nhập quá 25 ký tự',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Lập hợp đồng nguyên tắc mua bảo hiểm thất bại!', $validate->errors());
        }
        $message = 'Lập hợp đồng nguyên tắc mua bảo hiểm thành công!';
        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->type = $request->status;
            $object->premium_rate = $request->premium_rate ?? '';
            $object->code_input = $request->code_input;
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
            $object->customer_contact_id = $request->customer_contact_id ?? '';
            $object->customer_contact_name = $request->customer_contact_name ?? '';
            $object->customer_contact_phone = $request->customer_contact_phone ?? '';
            $object->customer_contact_email = $request->customer_contact_email ?? '';
            $object->customer_agent_id = $request->customer_agent_id ?? '';
            $object->customer_agent_name = $request->customer_agent_name ?? '';
            $object->customer_agent_position = $request->customer_agent_position ?? '';
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'insurance_principle_contract');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            if ($request->status == InsurancePrincipleContract::DA_DUYET) {
                 // Check supplier cũ
                 $dataInsuranceList = InsurancePrincipleContract::where('type', InsurancePrincipleContract::DA_DUYET)
                 ->where('supplier_id', $request->supplier_id)
                 ->where('id', '!=', $object->id)
                 ->first();
                if ($dataInsuranceList) {
                    $dataInsuranceList->type = InsurancePrincipleContract::DA_HUY;
                    $dataInsuranceList->status = InsurancePrincipleContract::DA_HUY;
                    $dataInsuranceList->save();
                    // Check yêu cầu bảo hiểm
                    $insurancePrincipleRequests = InsurancePrincipleRequest::where('status',  [InsurancePrincipleRequest::DA_DUYET, InsurancePrincipleRequest::DA_CO_DON])
                        ->where('insurance_principle_contract_id', $dataInsuranceList->id)
                        ->first();
                    if ($insurancePrincipleRequests) {
                        $insurancePrincipleRequests->type = InsurancePrincipleRequest::DA_HUY;
                        $insurancePrincipleRequests->status = InsurancePrincipleRequest::DA_HUY;
                        $insurancePrincipleRequests->save();
                        // Check đơn bảo hiểm
                        $insurancePrincipleForm = InsurancePrincipleForm::where('type',  [InsurancePrincipleForm::DA_DUYET])
                            ->where('insurance_principle_request_id', $insurancePrincipleRequests->id)
                            ->first();
                        if ($insurancePrincipleForm) {
                            $insurancePrincipleForm->type = insurancePrincipleForm::DA_HUY;
                            $insurancePrincipleForm->status = insurancePrincipleForm::DA_HUY;
                            $insurancePrincipleForm->save();
                        }
                        // Check phiếu báo sau
                        $insurancePrincipleFormAfter = InsurancePrincipleFormAfter::whereIn('type',  [insurancePrincipleFormAfter::DA_DUYET, InsurancePrincipleFormAfter::CO_HIEU_LUC])
                            ->where('insurance_principle_request_id', $insurancePrincipleRequests->id)
                            ->first();
                        if ($insurancePrincipleFormAfter) {
                            $insurancePrincipleFormAfter->type = insurancePrincipleFormAfter::DA_HUY;
                            $insurancePrincipleFormAfter->status = insurancePrincipleFormAfter::DA_HUY;
                            $insurancePrincipleFormAfter->save();
                        }

                        // Check phục lục bổ sung
                        $insurancePrincipleFormAdditional = InsurancePrincipleAdditional::whereIn('type',  [InsurancePrincipleAdditional::DA_DUYET])
                            ->where('insurance_principle_request_id', $insurancePrincipleRequests->id)
                            ->first();
                        if ($insurancePrincipleFormAfter) {
                            $insurancePrincipleFormAdditional->type = InsurancePrincipleAdditional::DA_HUY;
                            $insurancePrincipleFormAdditional->status = InsurancePrincipleAdditional::DA_HUY;
                            $insurancePrincipleFormAdditional->save();
                        }
                    } else {
                        $insurancePrincipleRequests = InsurancePrincipleRequest::where('status',  [InsurancePrincipleRequest::DANG_TAO])
                        ->where('insurance_principle_contract_id', $dataInsuranceList->id)
                        ->first();
                        if ($insurancePrincipleRequests) {
                            $insurancePrincipleRequests->insurance_principle_contract_id = $object->id;
                            $insurancePrincipleRequests->contract_code = $object->code_input;
                            $insurancePrincipleRequests->contract_signing_date = $object->contract_signing_date;
                            $insurancePrincipleRequests->supplier_id = $object->supplier_id;
                            $insurancePrincipleRequests->account_number = $object->account_number;
                            $insurancePrincipleRequests->tax_code = $object->tax_code;
                            $insurancePrincipleRequests->account_name = $object->account_name;
                            $insurancePrincipleRequests->business_address = $object->business_address;
                            $insurancePrincipleRequests->bank_name = $object->bank_name;
                            $insurancePrincipleRequests->customer_mobile = $object->customer_mobile;
                            $insurancePrincipleRequests->bank_province_id = $object->bank_province_id;
                            $insurancePrincipleRequests->bank_branch = $object->bank_branch;
                            $insurancePrincipleRequests->customer_contact_name = $object->customer_contact_name;
                            $insurancePrincipleRequests->customer_contact_phone = $object->customer_contact_phone;
                            $insurancePrincipleRequests->customer_contact_email = $object->customer_contact_email;
                            $insurancePrincipleRequests->customer_agent_name = $object->customer_agent_name;
                            $insurancePrincipleRequests->customer_agent_position = $object->customer_agent_position;
                            $insurancePrincipleRequests->save();
                        }
                    }
                }
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Lập hợp đồng nguyên tắc mua bảo hiểm thất bại!');
        }
    }


    public function delete($id)
    {
        $object = InsurancePrincipleContract::find($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa HĐ nguyên tắc bảo hiểm này!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        $object->delete();

        $message = array(
            "message" => "Xóa HĐ nguyên tắc bảo hiểm thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('insurance.principleContract.index')->with($message);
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
}
