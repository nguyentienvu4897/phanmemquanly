<?php

namespace App\Http\Controllers\Insurance;

use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Province;
use App\Model\Insurance\InsurancePrincipleAccountingRequest;
use App\Model\Insurance\InsurancePrincipleAdditional;
use App\Model\Insurance\InsurancePrincipleContract;
use App\Model\Insurance\InsurancePrincipleForm;
use App\Model\Insurance\InsurancePrincipleFormAfter;
use App\Model\Insurance\InsurancePrincipleRequest;
use App\Model\Order\BuyContract2;
use App\Model\Sale\BuyServiceAccountingRequest;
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

class InsurancePrincipleAccountingRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'insurance.accountings.request';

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
        $objects = InsurancePrincipleAccountingRequest::searchByFilter($request)->orderBy('created_at', 'desc');
        return DataTables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('insurance.principleAccountingRequest.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('type', function ($object) {
                return $object->type == 1 ? 'Công nợ bảo hiểm' : '';
            })
            ->editColumn('insurance_principle_contract_code', function ($object) {
                return '<div><a href="' . route('insurance.principleContract.show', $object->insurance_principle_contract_id) . '" title="Xem" target="_blank">' . $object->insurance_principle_contract_code . '</a></div>';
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
            ->addColumn('total_after_tax', function ($object) {
                return number_format($object->total_after_tax);
            })
            ->editColumn('approved_by', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, InsurancePrincipleAccountingRequest::STATUSES);
            })
            ->editColumn('accounting_date', function ($object) {
                return  $object->accounting_date ? $object->accounting_date->format("d/m/Y H:i") : '';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('insurance.principleAccountingRequest.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                     $result = $result. ' <a href="' . route('insurance.principleAccountingRequest.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canAccounting()) {
                    $result = $result . ' <a href="' . route(
                            'serviceAccounting.create',
                            ['service_accounting_request' => $object->id]
                        ) . '" title="Lập phiếu hạch toán" class="dropdown-item"><i class ="fa fa-angle-right"></i>Lập phiếu hạch toán</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'contract_code','insurance_principle_contract_code', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        return view($this->view . '.create');
    }

    /**
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $rule =  [
            'status' => 'required|numeric|in:1,2',
            'type' => 'required',
            'invoice_vat' => 'required',
            'insurance_principle_form_code' => 'required',
            'buy_contract2_code' => 'required',
        ];

        if ($request->invoice_vat == 1) {
            $rule['attachments'] = 'required|array|min:1';
            $rule['attachments.*'] = 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240';
        } else {
            $rule['attachments'] = 'nullable|array|min:1';
            $rule['attachments.*'] = 'nullable|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240';
        }
        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu hạch toán công nợ bảo hiểm thất bại!', $validate->errors());
        }
        $message = 'Tạo yêu cầu hạch toán công nợ bảo hiểm thành công!';
        DB::beginTransaction();
        try {
            $insurancePrincipleAccountingRequest = new InsurancePrincipleAccountingRequest();
            $insurancePrincipleAccountingRequest->status = $request->status;
            $insurancePrincipleAccountingRequest->type = $request->type;
            $insurancePrincipleAccountingRequest->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $insurancePrincipleAccountingRequest->insurance_principle_contract_code = $request->insurance_principle_contract_code ?? '';
            $insurancePrincipleAccountingRequest->insurance_principle_form_id = $request->insurance_principle_form_id ?? '';
            $insurancePrincipleAccountingRequest->insurance_principle_form_code = $request->insurance_principle_form_code ?? '';
            $insurancePrincipleAccountingRequest->insurance_principle_additional_id = $request->insurance_principle_additional_id ?? '';
            $insurancePrincipleAccountingRequest->insurance_principle_additional_code = $request->insurance_principle_additional_code ?? '';
            $insurancePrincipleAccountingRequest->note = $request->note ?? '';
            $insurancePrincipleAccountingRequest->supplier_id = $request->supplier_id ?? '';
            $insurancePrincipleAccountingRequest->supplier_code = $request->supplier_code ?? '';
            $insurancePrincipleAccountingRequest->supplier_name = $request->supplier_name ?? '';
            $insurancePrincipleAccountingRequest->account_number = $request->account_number ?? '';
            $insurancePrincipleAccountingRequest->tax_code = $request->tax_code ?? '';
            $insurancePrincipleAccountingRequest->account_name = $request->account_name ?? '';
            $insurancePrincipleAccountingRequest->business_address = $request->business_address ?? '';
            $insurancePrincipleAccountingRequest->bank_name = $request->bank_name ?? '';
            $insurancePrincipleAccountingRequest->customer_mobile = $request->customer_mobile ?? '';
            $insurancePrincipleAccountingRequest->bank_province_id = $request->bank_province_id ?? '';
            $insurancePrincipleAccountingRequest->bank_province_name = $request->bank_province_name ?? '';
            $insurancePrincipleAccountingRequest->bank_branch = $request->bank_branch ?? '';
            $insurancePrincipleAccountingRequest->customer_contact_name = $request->customer_contact_name ?? '';
            $insurancePrincipleAccountingRequest->customer_contact_phone = $request->customer_contact_phone ?? '';
            $insurancePrincipleAccountingRequest->customer_contact_email = $request->customer_contact_email ?? '';
            $insurancePrincipleAccountingRequest->customer_agent_name = $request->customer_agent_name ?? '';
            $insurancePrincipleAccountingRequest->customer_agent_position = $request->customer_agent_position ?? '';
            $insurancePrincipleAccountingRequest->buy_contract2_code = $request->buy_contract2_code ?? '';
            $insurancePrincipleAccountingRequest->insurance_fee = $request->insurance_fee ?? '';
            $insurancePrincipleAccountingRequest->insurance_vat_money = $request->insurance_vat_money ?? '';
            $insurancePrincipleAccountingRequest->deductible_level = $request->deductible_level ?? '';
            $insurancePrincipleAccountingRequest->total_insurance_number = $request->total_insurance_number ?? '';
            $insurancePrincipleAccountingRequest->buy_contract2_id = $request->buy_contract2_id ?? '';
            $insurancePrincipleAccountingRequest->invoice_vat = $request->invoice_vat ?? '';
            $insurancePrincipleAccountingRequest->total_before_tax = $request->total_before_tax ?? '';
            $insurancePrincipleAccountingRequest->total_after_tax = $request->total_after_tax ?? '';
            $insurancePrincipleAccountingRequest->contractable_type = BuyContract2::class;
            $insurancePrincipleAccountingRequest->contractable_id = $request->buy_contract2_id ?? '';

            if ($request->insurance_vat_percent) {
                $insurancePrincipleAccountingRequest->insurance_vat_percent = $request->insurance_vat_percent ?? '';
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'insurance_principle_accounting_request');
                $results[] = $insurancePrincipleAccountingRequest->attachments;
                $insurancePrincipleAccountingRequest->attachments = join(', ', $results);
            }

            $insurancePrincipleAccountingRequest->save();

            $insurancePrincipleAccountingRequest->generateCode();
            if ($request->status == InsurancePrincipleAccountingRequest::CHO_DUYET) {
                // Check supplier cũ
                // $dataInsurancePrincipleForm = insurancePrincipleAccountingRequest::where('type', insurancePrincipleAccountingRequest::DA_DUYET)
                //     ->where('supplier_id', $request->supplier_id)
                //     ->where('id', '!=', $insurancePrincipleAccountingRequest->id)
                //     ->first();
                // if ($insurancePrincipleAccountingRequest) {
                //     $insurancePrincipleAccountingRequest->type = InsurancePrincipleForm::DA_HUY;
                //     $insurancePrincipleAccountingRequest->save();
                // }
                // Update đơn bảo hiểm
                if ($request->insurance_principle_form_id) {
                    $insurance_principle_form_id_obj = InsurancePrincipleForm::find($request->insurance_principle_form_id);
                    if ($insurance_principle_form_id_obj) {
                        $insurance_principle_form_id_obj->status = InsurancePrincipleForm::DANG_HACH_TOAN;
                        $insurance_principle_form_id_obj->type = InsurancePrincipleForm::DANG_HACH_TOAN;
                        $insurance_principle_form_id_obj->save();
                    }
                    if ($request->insurance_principle_additional_id) {
                        $insurance_principle_additional_id_obj = InsurancePrincipleAdditional::find($request->insurance_principle_additional_id);
                        if ($insurance_principle_additional_id_obj) {
                            $insurance_principle_additional_id_obj->status = InsurancePrincipleAdditional::DANG_HACH_TOAN;
                            $insurance_principle_additional_id_obj->type = InsurancePrincipleAdditional::DANG_HACH_TOAN;
                            $insurance_principle_additional_id_obj->save();
                        }
                    }
                }
                // Update phục lục bổ sung
                $content = "Bạn có một phiếu yêu cầu hạch toán công nợ bảo hiểm cần duyệt từ " . auth()->user()->fullname;
                $url = route("insurance.principleAccountingRequest.show", $insurancePrincipleAccountingRequest->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt yêu cầu hạch toán dịch vụ cần mua', $url, $content);
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Lập yêu cầu hạch toán công nợ bảo hiểm thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = InsurancePrincipleAccountingRequest::query()->with('supplier')->findOrFail($id);
        return view($this->view . '.show', compact([
            'object',
        ]));
    }


    /**
     * @param FirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = InsurancePrincipleAccountingRequest::query()->with('supplier')->findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        return view($this->view . '.edit', compact([
            'object',
        ]));
    }

    /**
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(Request $request, $id)
    {
        $object = InsurancePrincipleAccountingRequest::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule =  [
            'status' => 'required|numeric|in:1,2',
            'type' => 'required',
            'invoice_vat' => 'required',
            'insurance_principle_form_code' => 'required',
            'buy_contract2_code' => 'required'
        ];

        if ($request->invoice_vat == 1) {
            if ($object->attachments) {
                $rule['attachments'] = 'nullable|array|min:1';
                $rule['attachments.*'] = 'nullable|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240';
            } else {
                $rule['attachments'] = 'required|array|min:1';
                $rule['attachments.*'] = 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240';
            }
           
        } else {
            $rule['attachments'] = 'nullable|array|min:1';
            $rule['attachments.*'] = 'nullable|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240';
        }
        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Chỉnh sửa yêu cầu hạch toán công nợ bảo hiểm thất bại!', $validate->errors());
        }

        $message = 'Chỉnh sửa yêu cầu hạch toán công nợ bảo hiểm thành công!';
        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->type = $request->type;
            $object->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $object->insurance_principle_contract_code = $request->insurance_principle_contract_code ?? '';
            $object->insurance_principle_form_id = $request->insurance_principle_form_id ?? '';
            $object->insurance_principle_form_code = $request->insurance_principle_form_code ?? '';
            $object->insurance_principle_additional_id = $request->insurance_principle_additional_id ?? '';
            $object->insurance_principle_additional_code = $request->insurance_principle_additional_code ?? '';
            $object->note = $request->note ?? '';
            $object->supplier_id = $request->supplier_id ?? '';
            $object->supplier_code = $request->supplier_code ?? '';
            $object->supplier_name = $request->supplier_name ?? '';
            $object->account_number = $request->account_number ?? '';
            $object->tax_code = $request->tax_code ?? '';
            $object->account_name = $request->account_name ?? '';
            $object->business_address = $request->business_address ?? '';
            $object->bank_name = $request->bank_name ?? '';
            $object->customer_mobile = $request->customer_mobile ?? '';
            $object->bank_province_id = $request->bank_province_id ?? '';
            $object->bank_province_name = $request->bank_province_name ?? '';
            $object->bank_branch = $request->bank_branch ?? '';
            $object->customer_contact_name = $request->customer_contact_name ?? '';
            $object->customer_contact_phone = $request->customer_contact_phone ?? '';
            $object->customer_contact_email = $request->customer_contact_email ?? '';
            $object->customer_agent_name = $request->customer_agent_name ?? '';
            $object->customer_agent_position = $request->customer_agent_position ?? '';
            $object->buy_contract2_code = $request->buy_contract2_code ?? '';
            $object->insurance_fee = $request->insurance_fee ?? '';
            $object->insurance_vat_money = $request->insurance_vat_money ?? '';
            $object->deductible_level = $request->deductible_level ?? '';
            $object->total_insurance_number = $request->total_insurance_number ?? '';
            $object->buy_contract2_id = $request->buy_contract2_id ?? '';
            $object->invoice_vat = $request->invoice_vat ?? '';
            $object->total_before_tax = $request->total_before_tax ?? '';
            $object->total_after_tax = $request->total_after_tax ?? '';
            $object->contractable_type = BuyContract2::class;
            $object->contractable_id = $request->buy_contract2_id ?? '';

            if ($request->insurance_vat_percent) {
                $object->insurance_vat_percent = $request->insurance_vat_percent ?? '';
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'insurance_principle_accounting_request');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();
            if ($request->status == InsurancePrincipleAccountingRequest::CHO_DUYET) {
                // Update đơn bảo hiểm
                if ($request->insurance_principle_form_id) {
                    $insurance_principle_form_id_obj = InsurancePrincipleForm::find($request->insurance_principle_form_id);
                    if ($insurance_principle_form_id_obj) {
                        $insurance_principle_form_id_obj->status = InsurancePrincipleForm::DANG_HACH_TOAN;
                        $insurance_principle_form_id_obj->type = InsurancePrincipleForm::DANG_HACH_TOAN;
                        $insurance_principle_form_id_obj->save();
                    }
                    if ($request->insurance_principle_additional_id) {
                        $insurance_principle_additional_id_obj = InsurancePrincipleAdditional::find($request->insurance_principle_additional_id);
                        if ($insurance_principle_additional_id_obj) {
                            $insurance_principle_additional_id_obj->status = InsurancePrincipleAdditional::DANG_HACH_TOAN;
                            $insurance_principle_additional_id_obj->type = InsurancePrincipleAdditional::DANG_HACH_TOAN;
                            $insurance_principle_additional_id_obj->save();
                        }
                    }
                }
                $content = "Bạn có một phiếu yêu cầu hạch toán cần duyệt từ " . auth()->user()->fullname;
                $url = route("insurance.principleAccountingRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt yêu cầu hạch toán dịch vụ cần mua', $url, $content);
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Chỉnh sửa yêu cầu hạch toán công nợ bảo hiểm thất bại!');
        }
    }


    public function delete($id)
    {
        $object = InsurancePrincipleAccountingRequest::find($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu hạch toán dịch vụ này!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu hạch toán dịch vụ thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('insurance.principleAccountingRequest.index')->with($message);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = BuyServiceAccountingRequest::findOrFail($id);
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
        $result = InsurancePrincipleFormAfter::query()->with('supplier')->findOrFail($id);
        return $this->responseSuccess($result);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function reject(Request $request, $id)
    {
        $object = InsurancePrincipleAccountingRequest::find($id);

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $rule = [
            'comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thất bại!', $validate->errors());
        }

        $object->comment = $request->comment;
        $object->status = InsurancePrincipleAccountingRequest::DANG_TAO;
        $object->save();

        $content = "Phiếu yêu cầu hạch toán dịch cần mua của bạn không được duyệt ";
        $url = route("insurance.principleAccountingRequest.show", $object->id, false);
        NotificationHelper::sendNotify($object->employee_create, $url, $content);
        return $this->responseSuccess($object);
    }

    public function searchDataAccouting(Request $request)
    {
        $objects = InsurancePrincipleAccountingRequest::searchByFilterData($request)->orderBy('created_at', 'desc');
        return DataTables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('insurance.principleAccountingRequest.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('insurance_principle_form_code', function ($object) {
                return $object->insurance_principle_form_id ? '<div><a href="' . route('insurance.principleForm.show', $object->insurance_principle_form_id) . '" title="Xem" target="_blank">' . $object->insurance_principle_form_code . '</a></div>' : '';
            })
            ->editColumn('insurance_principle_additional_code', function ($object) {
                return $object->insurance_principle_additional_code ?  '<div><a href="' . route('insurance.principleAdditional.show', $object->insurance_principle_additional_id) . '" title="Xem" target="_blank">' . $object->insurance_principle_additional_code . '</a></div>' : '';
            })
            ->editColumn('buy_contract2_code', function ($object) {
                return $object->buy_contract2_code ?  '<div><a href="' . route('buyContract2.show', $object->buy_contract2_id) . '" title="Xem" target="_blank">' . $object->buy_contract2_code . '</a></div>' : '';
            })
            ->rawColumns(['code', 'insurance_principle_form_code','insurance_principle_additional_code','buy_contract2_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getDataForPrincipleAccounting($id)
    {
        $result = InsurancePrincipleAccountingRequest::query()->with(['supplier'])->findOrFail($id);
        $data = [];
        $data['insurance_principle_accounting_request_code'] =  $result->code;
        $data['insurance_principle_accounting_request_id'] =  $result->id;
        $data['insurance_principle_form_code'] =  $result->insurance_principle_form_code;
        $data['insurance_principle_form_id'] =  $result->insurance_principle_form_id;
        $data['insurance_principle_additional_code'] =  $result->insurance_principle_additional_code;
        $data['insurance_principle_additional_id'] =  $result->insurance_principle_additional_id;
        $data['buy_contract2_code'] =  $result->buy_contract2_code;
        $data['buy_contract2_id'] =  $result->buy_contract2_id;
        $data['supplier_id'] =  $result->supplier_id;
        $data['supplier_code'] =  $result->supplier_code;
        $data['supplier_name'] =  $result->supplier_name;
        $data['account_number'] =  $result->account_number;
        $data['tax_code'] =  $result->tax_code;
        $data['account_name'] =  $result->account_name;
        $data['business_address'] =  $result->business_address;
        $data['bank_name'] =  $result->bank_name;
        $data['customer_mobile'] =  $result->customer_mobile;
        $data['bank_province_id'] =  $result->bank_province_id;
        $data['bank_province_name'] =  $result->bank_province_name;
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
        $data['insurance_principle_contract_code'] =  $result->insurance_principle_contract_code;
        return $this->responseSuccess($data);
    }
}
