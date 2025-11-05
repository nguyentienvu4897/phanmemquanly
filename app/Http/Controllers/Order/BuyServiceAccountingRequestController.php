<?php

namespace App\Http\Controllers\Order;

use App\Employee;
use App\ExcelExports\BuyServiceAccountingRequestExcel;
use App\ExcelExports\BuyServiceRequestExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\BuyServiceAccountingRequestStoreRequest;
use App\Http\Requests\Order\BuyServiceRequestStoreRequest;

use App\Http\Traits\ResponseTrait;

use App\Model\Common\ReportTemplate;
use App\Model\Insurance\InsurancePrincipleAdditional;
use App\Model\Insurance\InsurancePrincipleForm;
use App\Model\Order\BuyContract2;
use App\Model\Sale\BuyServiceAccountingRequest;
use App\Model\Sale\BuyServiceAccountingRequestDetail;
use App\Model\Sale\BuyServiceAccountingRequestDetailRequest;
use App\Model\Sale\BuyServiceRequest;
use App\Model\Sale\BuyServiceRequestDetail;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use Validator;


class BuyServiceAccountingRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.buy_service_accounting_requests';

    public function index(Request $request)
    {
        $type = $request->get('type', 'index');
        return view($this->view . '.index', compact('type'));
    }

    public function create(Request $request)
    {
        return view($this->view . '.create');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $buyServiceAccountingRequest = BuyServiceAccountingRequest::searchByFilter($request);

        return Datatables::of($buyServiceAccountingRequest)

            ->editColumn('code', function ($buyServiceAccountingRequest) {
                return '<a href="' . route('buyServiceAccountingRequest.show',
                $buyServiceAccountingRequest->id) . '" title="Xem">'.$buyServiceAccountingRequest->code.'</a>';
            })

            ->editColumn('status', function ($buyServiceAccountingRequest) {
                return getStatus($buyServiceAccountingRequest->status, BuyServiceAccountingRequest::STATUSES);
            })
            ->editColumn('type', function ($buyServiceAccountingRequest) {
                $types = BuyServiceAccountingRequest::TYPES;
                $obj = array_find_el($types, function($el) use ($buyServiceAccountingRequest) {
                    return $el['id'] == $buyServiceAccountingRequest->type;
                });
                if (!$obj) return '';
                return $obj['name'];
            })
            ->editColumn('supplier', function ($buyServiceAccountingRequest) {
                if ($buyServiceAccountingRequest->supplier) {
                    return $buyServiceAccountingRequest->supplier->code . ' - ' .$buyServiceAccountingRequest->supplier_name;
                }
                return '';
            })
            ->editColumn('buy_service_contract_code', function ($buyServiceAccountingRequest) {
                return $buyServiceAccountingRequest->type == 1
                ? '<div><a href="' . route('insurance.principleContract.show', $buyServiceAccountingRequest->insurance_principle_contract_id ?? 0) . '" title="Xem" target="_blank">' . $buyServiceAccountingRequest->insurance_principle_contract_code . '</a></div>'
                : '<a href="' . route('buyServiceContract.show',
                $buyServiceAccountingRequest->buy_service_contract_id) . '" title="Xem">'.$buyServiceAccountingRequest->buy_service_contract_code.'</a>';
            })

            ->editColumn('payed_cost', function ($buyServiceAccountingRequest) {
                return $buyServiceAccountingRequest->type == 1 ? number_format($buyServiceAccountingRequest->total_after_tax) : number_format($buyServiceAccountingRequest->summary['amount_after_vat']);
            })
            ->editColumn('created_at', function ($buyServiceAccountingRequest) {
                return Carbon::parse($buyServiceAccountingRequest->created_at)->format('d/m/Y H:i');
            })
            ->editColumn('approved_time', function ($buyServiceAccountingRequest) {
                return $buyServiceAccountingRequest->approved_time ? Carbon::parse($buyServiceAccountingRequest->approved_time)->format('d/m/Y H:i') : '';
            })
            ->editColumn('approver', function ($buyServiceAccountingRequest) {
                if ($buyServiceAccountingRequest->approver) {
                    return $buyServiceAccountingRequest->approver->fullname;
                }
                return '';
            })
            ->editColumn('created_by', function ($buyServiceAccountingRequest) {
                return $buyServiceAccountingRequest->employee_create->info->fullname;
            })
            ->addColumn('action', function ($buyServiceAccountingRequest) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($buyServiceAccountingRequest->canEdit()) {
                    $result = $result . ' <a href="' . route('buyServiceAccountingRequest.edit',
                            $buyServiceAccountingRequest->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i> Sửa</a>';
                }

                if ($buyServiceAccountingRequest->canDelete()) {
                    $result = $result . ' <a href="' . route('buyServiceAccountingRequest.delete',
                            $buyServiceAccountingRequest->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i> Xóa</a>';
                }

                if ($buyServiceAccountingRequest->canAccounting()) {
                    $result = $result . ' <a href="' . route('buyServiceAccounting.create') . '?buy_service_accounting_request_id='. $buyServiceAccountingRequest->id .'" title="Hạch toán" class="dropdown-item"><i class ="fa fa-angle-right"></i> Hạch toán</a>';
                }

                $result = $result . ' <a href="' . route('buyServiceAccountingRequest.print',
                            $buyServiceAccountingRequest->id) . '" title="In" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> In</a>';

                return $result;
            })
            ->rawColumns(['status', 'action', 'code', 'buy_service_contract_code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param BuyServiceAccountingRequestStoreRequest $request
     * @return JsonResponse
     */
    public function store(BuyServiceAccountingRequestStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $dataInsert = $request->except('attachments');
            $object = new BuyServiceAccountingRequest();
            if ($request->type == 1) {
                $object->status = $request->status;
                $object->type = $request->type;
                $object->buy_service_contract_id = $request->insurance_principle_contract_id ?? '';
                $object->buy_service_contract_code = $request->insurance_principle_contract_code ?? '';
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
                $object->has_vat = $request->has_vat ?? '';
                $object->total_before_tax = $request->total_before_tax ?? '';
                $object->total_after_tax = $request->total_after_tax ?? '';
                $object->contractable_type = BuyContract2::class;
                $object->contractable_id = $request->buy_contract2_id ?? '';

                if ($request->insurance_vat_percent) {
                    $object->insurance_vat_percent = $request->insurance_vat_percent ?? '';
                }
                $object->save();
                $object->generateCode();

            } else {
                $object->fill($dataInsert);
                $object->save();

                $object->generateCode();
            }
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_service_accounting_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            if ($request->type == 1 && $request->status == BuyServiceAccountingRequest::CHO_DUYET) {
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
                $content = "Bạn có một yêu cầu hạch toán mua dich vụ cần duyệt từ" . auth()->user()->fullname;
                $url = route("buyServiceAccountingRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Hạch toán mua dịch vụ', $url, $content);
            } else {
                if ($request->details) {
                    $object->syncDetails($request->details);
                }

                if ($object->status == BuyServiceAccountingRequest::CHO_DUYET) {
                    $content = "Bạn có một yêu cầu hạch toán mua dich vụ cần duyệt từ" . auth()->user()->fullname;
                    $url = route("buyServiceAccountingRequest.show", $object->id, false);
                    NotificationHelper::sendNotifyWithPermission('Hạch toán mua dịch vụ', $url, $content);
                }
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = BuyServiceAccountingRequest::getDataForShow($id);

        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = BuyServiceAccountingRequest::query()->find($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = BuyServiceAccountingRequest::getDataForShow($id);
        return view($this->view . '.edit', compact('object', 'data'));
    }

    /**
     * @param $id
     * @param BuyServiceRequestUpdateRequest $request
     * @return JsonResponse
     */
    public function update(BuyServiceAccountingRequestStoreRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $object = BuyServiceAccountingRequest::query()->find($id);
            $dataInsert = $request->except('attachments');
            if ($request->type == 1) {
                $object->status = $request->status;
                $object->type = $request->type;
                $object->buy_service_contract_id = $request->insurance_principle_contract_id ?? '';
                $object->buy_service_contract_code = $request->insurance_principle_contract_code ?? '';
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
                $object->has_vat = $request->has_vat ?? '';
                $object->total_before_tax = $request->total_before_tax ?? '';
                $object->total_after_tax = $request->total_after_tax ?? '';
                $object->contractable_type = BuyContract2::class;
                $object->contractable_id = $request->buy_contract2_id ?? '';

                if ($request->insurance_vat_percent) {
                    $object->insurance_vat_percent = $request->insurance_vat_percent ?? '';
                }
                $object->save();

            } else {
                $object->fill($dataInsert);
                $object->save();
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_service_accounting_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            if ($request->type == 1 && $request->status == BuyServiceAccountingRequest::CHO_DUYET) {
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
                $content = "Bạn có một yêu cầu hạch toán mua dich vụ cần duyệt từ" . auth()->user()->fullname;
                $url = route("buyServiceAccountingRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Hạch toán mua dịch vụ', $url, $content);
            } else {
                if ($request->details) {
                    $object->syncDetails($request->details);
                }

                if ($object->status == BuyServiceAccountingRequest::CHO_DUYET) {
                    $content = "Bạn có một yêu cầu hạch toán mua dich vụ cần duyệt từ" . auth()->user()->fullname;
                    $url = route("buyServiceAccountingRequest.show", $object->id, false);
                    NotificationHelper::sendNotifyWithPermission('Hạch toán mua dịch vụ', $url, $content);
                }
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }


    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $buyServiceRequest = BuyServiceAccountingRequest::findOrFail($id);
        BuyServiceAccountingRequestDetail::query()->where('parent_id', $id)->delete();
        BuyServiceAccountingRequestDetailRequest::query()->where('buy_service_accounting_request_id')->delete();
        $buyServiceRequest->delete();

        return redirect()->back();
    }

    public function getDataForAccounting($id)
    {
        $object = BuyServiceAccountingRequest::findOrFail($id);
        if (!$object->canAccounting()) {
            return $this->responseErrors('Không có quyền');
        }
        $data = BuyServiceAccountingRequest::getDataForAccounting($id);
        return $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function reject (Request $request, $id)
    {
        $rule = [
            'comment' => 'required'
        ];

        $validator = Validator::make($request->all(), $rule);
        if ($validator->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validator->errors());
        }
        $object = BuyServiceAccountingRequest::query()->find($id);
        if (!$object->canAccounting()) {
            return $this->responseErrors('Không có quyền!');
        }

        $object->status = BuyServiceAccountingRequest::KHONG_DUYET;
        $object->comment = $request->comment;
        $object->save();

        $content = "Yêu cầu mua dich vụ đã bị " . auth()->user()->fullname . " từ chối duyệt";
        $url = route("buyServiceRequest.show", $object->id, false);
        NotificationHelper::sendNotify($object->created_by, $url, $content);

        return $this->responseSuccess('Thao tác thành công!');
    }

    public function printList(Request $request) {
        $data = BuyServiceAccountingRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = BuyServiceAccountingRequest::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_YEU_CAU_HACH_TOAN_MUA_DICH_VU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = BuyServiceAccountingRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = BuyServiceAccountingRequest::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách yêu cầu hạch toán mua dịch vụ';
        $result['COLSPAN'] = 11;
        $result['WIDTH'] = 1390;

        return (new BuyServiceAccountingRequestExcel())
            ->forData($result)
            ->download('danh_sach_yeu_cau_hach_toan_mua_dich_vu.xlsx');
    }

    public function print(Request $request, $id) {
        $object = BuyServiceAccountingRequest::findOrFail($id);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_YEU_CAU_HACH_TOAN_MUA_DICH_VU)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }
}
