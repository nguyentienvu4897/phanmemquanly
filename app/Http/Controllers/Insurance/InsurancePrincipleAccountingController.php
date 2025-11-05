<?php

namespace App\Http\Controllers\Insurance;

use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Insurance\InsurancePrincipleAccounting;
use App\Model\Insurance\InsurancePrincipleAccountingRequest;
use App\Model\Insurance\InsurancePrincipleAdditional;
use App\Model\Insurance\InsurancePrincipleContract;
use App\Model\Insurance\InsurancePrincipleForm;
use App\Model\Insurance\InsurancePrincipleFormAfter;
use App\Model\Insurance\InsurancePrincipleRequest;
use App\Model\Order\BuyContract2;
use App\Model\Sale\BuyServiceAccounting;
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

class InsurancePrincipleAccountingController extends Controller
{
    use ResponseTrait;

    protected $view = 'insurance.accountings.service';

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
        $objects = InsurancePrincipleAccounting::searchByFilter($request)->orderBy('created_at', 'desc');
        return DataTables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('insurance.principleAccounting.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('type', function ($object) {
                return $object->type == 1 ? 'Công nợ bảo hiểm' : '';
            })
            ->editColumn('insurance_principle_accounting_request_code', function ($object) {
                return '<div><a href="' . route('insurance.principleAccountingRequest.show', $object->insurance_principle_accounting_request_id) . '" title="Xem" target="_blank">' . $object->insurance_principle_accounting_request_code . '</a></div>';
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
            ->editColumn('status', function ($object) {
                return getStatus($object->status, InsurancePrincipleAccounting::STATUSES);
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
                    $result = $result. ' <a href="'.route('insurance.principleAccounting.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                     $result = $result. ' <a href="' . route('insurance.principleAccounting.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'contract_code','insurance_principle_accounting_request_code', 'insurance_principle_contract_code', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        $works = Work::getForSelect()->toArray();
        return view($this->view . '.create', ['works' => $works]);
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
            return $this->responseErrors('Tạo hạch toán mua dịch vụ thất bại!', $validate->errors());
        }
        $message = 'Tạo yêu cầu hạch toán mua dịch vụ thành công!';
        DB::beginTransaction();
        try {
            $insurancePrincipleAccounting = new InsurancePrincipleAccounting();
            $insurancePrincipleAccounting->status = $request->status;
            $insurancePrincipleAccounting->type = $request->type;
            $insurancePrincipleAccounting->insurance_principle_accounting_request_id = $request->insurance_principle_accounting_request_id ?? '';
            $insurancePrincipleAccounting->insurance_principle_accounting_request_code = $request->insurance_principle_accounting_request_code ?? '';
            $insurancePrincipleAccounting->insurance_principle_contract_id = $request->insurance_principle_contract_id ?? '';
            $insurancePrincipleAccounting->insurance_principle_contract_code = $request->insurance_principle_contract_code ?? '';
            $insurancePrincipleAccounting->insurance_principle_form_id = $request->insurance_principle_form_id ?? '';
            $insurancePrincipleAccounting->insurance_principle_form_code = $request->insurance_principle_form_code ?? '';
            $insurancePrincipleAccounting->insurance_principle_additional_id = $request->insurance_principle_additional_id ?? '';
            $insurancePrincipleAccounting->insurance_principle_additional_code = $request->insurance_principle_additional_code ?? '';
            $insurancePrincipleAccounting->note = $request->note ?? '';
            $insurancePrincipleAccounting->supplier_id = $request->supplier_id ?? '';
            $insurancePrincipleAccounting->supplier_code = $request->supplier_code ?? '';
            $insurancePrincipleAccounting->supplier_name = $request->supplier_name ?? '';
            $insurancePrincipleAccounting->account_number = $request->account_number ?? '';
            $insurancePrincipleAccounting->tax_code = $request->tax_code ?? '';
            $insurancePrincipleAccounting->account_name = $request->account_name ?? '';
            $insurancePrincipleAccounting->business_address = $request->business_address ?? '';
            $insurancePrincipleAccounting->bank_name = $request->bank_name ?? '';
            $insurancePrincipleAccounting->customer_mobile = $request->customer_mobile ?? '';
            $insurancePrincipleAccounting->bank_province_id = $request->bank_province_id ?? '';
            $insurancePrincipleAccounting->bank_province_name = $request->bank_province_name ?? '';
            $insurancePrincipleAccounting->bank_branch = $request->bank_branch ?? '';
            $insurancePrincipleAccounting->customer_contact_name = $request->customer_contact_name ?? '';
            $insurancePrincipleAccounting->customer_contact_phone = $request->customer_contact_phone ?? '';
            $insurancePrincipleAccounting->customer_contact_email = $request->customer_contact_email ?? '';
            $insurancePrincipleAccounting->customer_agent_name = $request->customer_agent_name ?? '';
            $insurancePrincipleAccounting->customer_agent_position = $request->customer_agent_position ?? '';
            $insurancePrincipleAccounting->buy_contract2_code = $request->buy_contract2_code ?? '';
            $insurancePrincipleAccounting->insurance_fee = $request->insurance_fee ?? '';
            $insurancePrincipleAccounting->insurance_vat_money = $request->insurance_vat_money ?? '';
            $insurancePrincipleAccounting->deductible_level = $request->deductible_level ?? '';
            $insurancePrincipleAccounting->total_insurance_number = $request->total_insurance_number ?? '';
            $insurancePrincipleAccounting->buy_contract2_id = $request->buy_contract2_id ?? '';
            $insurancePrincipleAccounting->invoice_vat = $request->invoice_vat ?? '';
            $insurancePrincipleAccounting->total_before_tax = $request->total_before_tax ?? '';
            $insurancePrincipleAccounting->total_after_tax = $request->total_after_tax ?? '';
            $insurancePrincipleAccounting->total_after_tax = $request->total_after_tax ?? '';
            $insurancePrincipleAccounting->contractable_type = BuyContract2::class;
            $insurancePrincipleAccounting->contractable_id = $request->buy_contract2_id ?? '';
            $insurancePrincipleAccounting->account_dept = $request->account_dept ?? '';
            $insurancePrincipleAccounting->account_has = $request->account_has ?? '';
            $insurancePrincipleAccounting->cost_debt_id = $request->cost_debt_id ?? '';
            $insurancePrincipleAccounting->work_id = $request->work_id ?? '';

            if ($request->insurance_vat_percent) {
                $insurancePrincipleAccounting->insurance_vat_percent = $request->insurance_vat_percent ?? '';
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'insurance_principle_accounting');
                $results[] = $insurancePrincipleAccounting->attachments;
                $insurancePrincipleAccounting->attachments = join(', ', $results);
            }

            $insurancePrincipleAccounting->save();

            $insurancePrincipleAccounting->generateCode();
            if ($request->status == InsurancePrincipleAccounting::DA_HACH_TOAN) {
                // Update phiếu yêu cầu
                if ($request->insurance_principle_accounting_request_id) {
                    $insurance_principle_accounting_request_id_obj = InsurancePrincipleAccountingRequest::find($request->insurance_principle_accounting_request_id);
                    if ($insurance_principle_accounting_request_id_obj) {
                        $insurance_principle_accounting_request_id_obj->status = InsurancePrincipleAccountingRequest::DA_HACH_TOAN;
                        $insurance_principle_accounting_request_id_obj->accounting_date = Carbon::now();
                        $insurance_principle_accounting_request_id_obj->save();
                    }
                }
                // Update đơn bảo hành
                if ($request->insurance_principle_form_id) {
                    $insurance_principle_form_id_obj = InsurancePrincipleForm::find($request->insurance_principle_form_id);
                    if ($insurance_principle_form_id_obj) {
                        $insurance_principle_form_id_obj->status = InsurancePrincipleForm::DA_HACH_TOAN;
                        $insurance_principle_form_id_obj->type = InsurancePrincipleForm::DA_HACH_TOAN;
                        $insurance_principle_form_id_obj->save();
                    }
                    // Update phục lục bổ sung
                    if ($request->insurance_principle_additional_id) {
                        $insurance_principle_additional_id_obj = InsurancePrincipleAdditional::find($request->insurance_principle_additional_id);
                        if ($insurance_principle_additional_id_obj) {
                            $insurance_principle_additional_id_obj->status = InsurancePrincipleAdditional::DA_HACH_TOAN;
                            $insurance_principle_additional_id_obj->type = InsurancePrincipleAdditional::DA_HACH_TOAN;
                            $insurance_principle_additional_id_obj->save();
                        }
                    }
                }
                $insurancePrincipleAccounting->accounting_date = Carbon::now();
                $insurancePrincipleAccounting->approved_time = Carbon::now();
                $insurancePrincipleAccounting->approved_by = auth()->user()->id;
                $insurancePrincipleAccounting->save();
                // Hạch toán  vào tài khoản nợ 1541
                $account_detail = AccountDetail::firstOrNew([
                    'contractable_id' => $insurancePrincipleAccounting->contractable_id,
                    'contractable_type' => $insurancePrincipleAccounting->contractable_type,
                    'account_id' => $insurancePrincipleAccounting->account_dept,
                    'invoiceable_type' => InsurancePrincipleAccounting::class,
                    'invoiceable_id' => $insurancePrincipleAccounting->id
                ]);
                $account_detail->type = AccountDetail::TYPE_DEPT;
                $account_detail->money_value = $insurancePrincipleAccounting->total_after_tax;
                $account_detail->money_value_exchange = $insurancePrincipleAccounting->total_after_tax;
                $account_detail->currency_id = 1;
                $account_detail->exchange_rate = 1;
                $account_detail->work_id = $request->work_id ?? null;
                $account_detail->cost_debt_id = $request->cost_debt_id ?? null;
                $account_detail->save();
                // Hạch toán  vào tài khoản có 3311
                //$account = Account::where('identify_number', $insurancePrincipleAccounting->account_has)->first();
                $account_detail = AccountDetail::firstOrNew([
                    'contractable_id' => $insurancePrincipleAccounting->contractable_id,
                    'contractable_type' => $insurancePrincipleAccounting->contractable_type,
                    'account_id' => $insurancePrincipleAccounting->account_has,
                    'invoiceable_type' => InsurancePrincipleAccounting::class,
                    'invoiceable_id' => $insurancePrincipleAccounting->id
                ]);
                $account_detail->type = AccountDetail::TYPE_HAS;
                $account_detail->money_value = $insurancePrincipleAccounting->total_after_tax;
                $account_detail->money_value_exchange = $insurancePrincipleAccounting->total_after_tax;
                $account_detail->currency_id = 1;
                $account_detail->exchange_rate = 1;
                $account_detail->work_id = $request->work_id ?? null;
                $account_detail->cost_debt_id = $request->cost_debt_id ?? null;
                $account_detail->save();
            } else {
                if ($request->insurance_principle_accounting_request_id) {
                    $insurance_principle_accounting_request_id_obj = InsurancePrincipleAccountingRequest::find($request->insurance_principle_accounting_request_id);
                    if ($insurance_principle_accounting_request_id_obj) {
                        $insurance_principle_accounting_request_id_obj->status = InsurancePrincipleAccountingRequest::DANG_HACH_TOAN;
                        $insurance_principle_accounting_request_id_obj->save();
                    }
                }
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            dd($e);
            DB::rollBack();
            return $this->responseErrors('Lập yêu cầu hạch toán mua dịch vụ thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = InsurancePrincipleAccounting::query()->with(
            [
                'supplier',
                'work',
                'cost_debt',
                'accounting.account',
                'accounting.refs',
                'accounting.work',
                'accounting.cost_debt',
                'accounting.contractable',
            ]
        )->findOrFail($id);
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
        $object = InsurancePrincipleAccounting::query()->with('supplier')->findOrFail($id);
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
        $object = InsurancePrincipleAccounting::query()->findOrFail($id);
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
            return $this->responseErrors('Chỉnh sửa yêu cầu hạch toán mua dịch vụ thất bại!', $validate->errors());
        }

        $message = 'Chỉnh sửa yêu cầu hạch toán mua dịch vụ thành công!';
        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->type = $request->type;
            $object->insurance_principle_accounting_request_id = $request->insurance_principle_accounting_request_id ?? '';
            $object->insurance_principle_accounting_request_code = $request->insurance_principle_accounting_request_code ?? '';
            $object->insurance_principle_accounting_request_id = $request->insurance_principle_accounting_request_id ?? '';
            $object->insurance_principle_accounting_request_code = $request->insurance_principle_accounting_request_code ?? '';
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
            $object->account_dept = $request->account_dept ?? '';
            $object->account_has = $request->account_has ?? '';
            $object->cost_debt_id = $request->cost_debt_id ?? '';
            $object->work_id = $request->work_id ?? '';

            if ($request->insurance_vat_percent) {
                $object->insurance_vat_percent = $request->insurance_vat_percent ?? '';
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'insurance_principle_accounting');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();
            if ($request->status == InsurancePrincipleAccounting::DA_HACH_TOAN) {
                // Update phiếu yêu cầu hạch toán
                if ($request->insurance_principle_accounting_request_id) {
                    $insurance_principle_accounting_request_id_obj = InsurancePrincipleAccountingRequest::find($request->insurance_principle_accounting_request_id);
                    if ($insurance_principle_accounting_request_id_obj) {
                        $insurance_principle_accounting_request_id_obj->status = InsurancePrincipleAccountingRequest::DA_HACH_TOAN;
                        $insurance_principle_accounting_request_id_obj->accounting_date = Carbon::now();
                        $insurance_principle_accounting_request_id_obj->save();
                    }
                }
                // Update đơn bảo hiểm
                if ($request->insurance_principle_form_id) {
                    $insurance_principle_form_id_obj = InsurancePrincipleForm::find($request->insurance_principle_form_id);
                    if ($insurance_principle_form_id_obj) {
                        $insurance_principle_form_id_obj->status = InsurancePrincipleForm::DA_HACH_TOAN;
                        $insurance_principle_form_id_obj->type = InsurancePrincipleForm::DA_HACH_TOAN;
                        $insurance_principle_form_id_obj->save();
                    }
                    // Update phục lục bổ sung
                    if ($request->insurance_principle_additional_id) {
                        $insurance_principle_additional_id_obj = InsurancePrincipleAdditional::find($request->insurance_principle_additional_id);
                        if ($insurance_principle_additional_id_obj) {
                            $insurance_principle_additional_id_obj->status = InsurancePrincipleAdditional::DA_HACH_TOAN;
                            $insurance_principle_additional_id_obj->type = InsurancePrincipleAdditional::DA_HACH_TOAN;
                            $insurance_principle_additional_id_obj->save();
                        }
                    }
                }
                $object->accounting_date = Carbon::now();
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();
                // Hạch toán  vào tài khoản nợ 1541
                $account_detail = AccountDetail::firstOrNew([
                    'contractable_id' => $object->contractable_id,
                    'contractable_type' => $object->contractable_type,
                    'account_id' => $object->account_dept,
                    'invoiceable_type' => InsurancePrincipleAccounting::class,
                    'invoiceable_id' => $object->id
                ]);
                $account_detail->type = AccountDetail::TYPE_DEPT;
                $account_detail->money_value = $object->total_after_tax;
                $account_detail->money_value_exchange = $object->total_after_tax;
                $account_detail->currency_id = 1;
                $account_detail->exchange_rate = 1;
                $account_detail->work_id = $request->work_id ?? null;
                $account_detail->cost_debt_id = $request->cost_debt_id ?? null;
                $account_detail->save();
                // Hạch toán  vào tài khoản có 3311
                //$account = Account::where('identify_number', $insurancePrincipleAccounting->account_has)->first();
                $account_detail = AccountDetail::firstOrNew([
                    'contractable_id' => $object->contractable_id,
                    'contractable_type' => $object->contractable_type,
                    'account_id' => $object->account_has,
                    'invoiceable_type' => InsurancePrincipleAccounting::class,
                    'invoiceable_id' => $object->id
                ]);
                $account_detail->type = AccountDetail::TYPE_HAS;
                $account_detail->money_value = $object->total_after_tax;
                $account_detail->money_value_exchange = $object->total_after_tax;
                $account_detail->currency_id = 1;
                $account_detail->exchange_rate = 1;
                $account_detail->work_id = $request->work_id ?? null;
                $account_detail->cost_debt_id = $request->cost_debt_id ?? null;
                $account_detail->save();
            } else {
                if ($request->insurance_principle_accounting_request_id) {
                    $insurance_principle_accounting_request_id_obj = InsurancePrincipleAccountingRequest::find($request->insurance_principle_accounting_request_id);
                    if ($insurance_principle_accounting_request_id_obj) {
                        $insurance_principle_accounting_request_id_obj->status = InsurancePrincipleAccountingRequest::DANG_HACH_TOAN;
                        $insurance_principle_accounting_request_id_obj->save();
                    }
                }
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Chỉnh sửa hạch toán mua dịch vụ thất bại!');
        }
    }


    public function delete($id)
    {
        $object = InsurancePrincipleAccounting::find($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa hạch toán dịch vụ này!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        // Update phiếu yêu cầu hạch toán
        if ($object->insurance_principle_accounting_request_id) {
            $insurance_principle_accounting_request_id_obj = InsurancePrincipleAccountingRequest::find($object->insurance_principle_accounting_request_id);
            if ($insurance_principle_accounting_request_id_obj) {
                $insurance_principle_accounting_request_id_obj->status = InsurancePrincipleAccountingRequest::CHO_DUYET;
                $insurance_principle_accounting_request_id_obj->save();
            }
        }
        // // Xoá hạch toán
        // AccountDetail::query()->where([
        //     'invoiceable_type' => InsurancePrincipleAccounting::class,
        //     'invoiceable_id' => $object->id,
        // ])->delete();

        $object->delete();

        $message = array(
            "message" => "Xóa hạch toán dịch vụ thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('insurance.principleAccounting.index')->with($message);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = BuyServiceAccounting::findOrFail($id);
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
        $object = InsurancePrincipleAccounting::find($id);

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
        $object->status = InsurancePrincipleAccounting::DANG_TAO;
        $object->save();

        $content = "Phiếu yêu cầu hạch toán dịch cần mua của bạn không được duyệt ";
        $url = route("insurance.principleAccountingRequest.show", $object->id, false);
        NotificationHelper::sendNotify($object->employee_create, $url, $content);
        return $this->responseSuccess($object);
    }
}
