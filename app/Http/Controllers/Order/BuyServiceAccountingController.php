<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\BuyServiceAccountingExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\BuyServiceAccountingRequestStoreRequest;
use App\Http\Requests\Order\BuyServiceAccountingStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Order\BuyContract2;
use App\Model\Sale\BuyServiceAccounting;
use App\Model\Sale\BuyServiceAccountingDetail;
use App\Model\Sale\BuyServiceAccountingDetailRequest;
use App\Model\Sale\BuyServiceAccountingRequest;

use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;


class BuyServiceAccountingController extends Controller
{
    use ResponseTrait;

protected $view = 'orders.buy_service_accountings';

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
        $buyServiceAccounting = BuyServiceAccounting::searchByFilter($request);
        return Datatables::of($buyServiceAccounting)

            ->editColumn('code', function ($buyServiceAccounting) {
                return '<a target="_blank" href="' . route('buyServiceAccounting.show',
                $buyServiceAccounting->id) . '" title="Xem">'.$buyServiceAccounting->code.'</a>';
            })

            ->editColumn('status', function ($buyServiceAccounting) {
                return getStatus($buyServiceAccounting->status, BuyServiceAccounting::STATUSES);
            })
            ->editColumn('type', function ($buyServiceAccounting) {
                $types = BuyServiceAccountingRequest::TYPES;
                $obj = array_find_el($types, function($el) use ($buyServiceAccounting) {
                    return $el['id'] == $buyServiceAccounting->type;
                });
                if (!$obj) return '';
                return $obj['name'];
            })
            ->editColumn('supplier', function ($buyServiceAccounting) {
                if ($buyServiceAccounting->supplier) {
                    return $buyServiceAccounting->supplier->code .' - '. $buyServiceAccounting->supplier_name;
                }
                return '-';
            })
            ->editColumn('buy_service_contract_code', function ($buyServiceAccounting) {
                return $buyServiceAccounting->type == 1
                ? '<div><a href="' . route('insurance.principleContract.show', $buyServiceAccounting->insurance_principle_contract_id ?? 0) . '" title="Xem" target="_blank">' . $buyServiceAccounting->insurance_principle_contract_code . '</a></div>'
                : '<a href="' . route('buyServiceContract.show',
                $buyServiceAccounting->buy_service_contract_id) . '" title="Xem">'.$buyServiceAccounting->buy_service_contract_code.'</a>';
            })
            ->editColumn('buy_service_accounting_request_code', function ($buyServiceAccounting) {
                return '<a target="_blank" href="' . route('buyServiceAccountingRequest.show',
                $buyServiceAccounting->buy_service_accounting_request_id) . '" title="Xem">'.$buyServiceAccounting->buy_service_accounting_request_code.'</a>';
            })
            ->editColumn('payed_cost', function ($buyServiceAccounting) {
                return $buyServiceAccounting->type == 1 ? number_format($buyServiceAccounting->total_after_tax) : number_format($buyServiceAccounting->summary['amount_after_vat']);
            })
            ->editColumn('created_at', function ($buyServiceAccounting) {
                return Carbon::parse($buyServiceAccounting->created_at)->format('d/m/Y H:i');
            })
            ->editColumn('date_accounting', function ($buyServiceAccounting) {
                return $buyServiceAccounting->date_accounting ? Carbon::parse($buyServiceAccounting->date_accounting)->format('d/m/Y H:i') : '';
            })
            ->editColumn('created_by', function ($buyServiceAccounting) {
                return $buyServiceAccounting->employee_create->info->fullname;
            })
            ->addColumn('action', function ($buyServiceAccounting) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($buyServiceAccounting->canEdit()) {
                    $result = $result . ' <a href="' . route('buyServiceAccounting.edit',
                            $buyServiceAccounting->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i> Sửa</a>';
                }

                if ($buyServiceAccounting->canDelete()) {
                    $result = $result . ' <a href="' . route('buyServiceAccounting.delete',
                            $buyServiceAccounting->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result . ' <a href="' . route('buyServiceAccounting.print',
                $buyServiceAccounting->id) . '" title="In" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> In</a>';

                return $result;
            })
            ->rawColumns(['status', 'action', 'code', 'buy_service_contract_code', 'buy_service_accounting_request_code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param BuyServiceAccountingRequestStoreRequest $request
     * @return JsonResponse
     */
    public function store(BuyServiceAccountingStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $dataInsert = $request->except('attachments');
            $object = new BuyServiceAccounting();

            if ($request->type == 1) {
                $this->saveInsurance($object, $request);
                $object->generateCode();
            } else {
                $object->fill($dataInsert);
                $object->save();
                $object->generateCode();

            }
            $results = [];
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_service_accounting_requests');
                $results[] = $object->attachments;
            }
            $buy_service_accounting_request = BuyServiceAccountingRequest::query()->find($object->buy_service_accounting_request_id);
            $results[] = $buy_service_accounting_request->attachments;
            $object->attachments = join(', ', $results);
            $object->save();

            if ($request->type != 1) {
                if ($request->details) {
                    $object->syncDetails($request->details);
                }
            }

            $accounting_request = $object->buy_service_accounting_request;
            if ($object->status == BuyServiceAccounting::DANG_TAO) {
                $accounting_request->status = BuyServiceAccountingRequest::DANG_HACH_TOAN;
                $accounting_request->save();
            }
            if ($object->status == BuyServiceAccounting::DA_DUYET) {
                $accounting_request->approver_id = auth()->user()->id;
                $accounting_request->status = BuyServiceAccountingRequest::DA_HACH_TOAN;
                $accounting_request->save();
                if ($object->type != 1) {
                    // hach toan
                    $object->handleAccounting();
                } else {
                    // hach toan
                    $object->handleInsuranceAccounting();
                }
                $object->date_accounting = Carbon::now();
                $object->save();

                // update sl đã hạch toán về hợp đồng
                $object->updateContract();
            }


            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = BuyServiceAccounting::getDataForShow($id);

        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = BuyServiceAccounting::query()->find($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = BuyServiceAccounting::getDataForShow($id);
        return view($this->view . '.edit', compact('object', 'data'));
    }

    /**
     * @param $id
     * @param BuyServiceRequestUpdateRequest $request
     * @return JsonResponse
     */
    public function update(BuyServiceAccountingStoreRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $object = BuyServiceAccounting::query()->find($id);

            $dataInsert = $request->except('attachments');
            if ($request->type == 1) {
                $this->saveInsurance($object, $request);
            } else {
                $object->fill($dataInsert);
                $object->save();

            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_service_accountings');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            if ($request->type != 1) {
                if ($request->details) {
                    $object->syncDetails($request->details);
                }
            }

            $accounting_request = $object->buy_service_accounting_request;
            if ($object->status == BuyServiceAccounting::DANG_TAO) {
                $accounting_request->status = BuyServiceAccountingRequest::DANG_HACH_TOAN;
                $accounting_request->save();
            }

            if ($object->status == BuyServiceAccounting::DA_DUYET) {
                $accounting_request->approver_id = auth()->user()->id;
                $accounting_request->status = BuyServiceAccountingRequest::DA_HACH_TOAN;
                $accounting_request->save();
                if ($object->type != 1) {
                    // hach toan
                    $object->handleAccounting();
                } else {
                    // hach toan
                    $object->handleInsuranceAccounting();
                }
                $object->date_accounting = Carbon::now();
                $object->save();

                // update sl đã hạch toán về hợp đồng
                $object->updateContract();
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
        $buyServiceAccounting = BuyServiceAccounting::findOrFail($id);

        // Update phiếu yêu cầu hạch toán
        $accounting_request = $buyServiceAccounting->buy_service_accounting_request;
        $accounting_request->status = BuyServiceAccountingRequest::CHO_DUYET;
        $accounting_request->save();
        BuyServiceAccountingDetail::query()->where('parent_id')->delete();
        BuyServiceAccountingDetailRequest::query()->where('buy_service_accounting_id')->delete();

        $buyServiceAccounting->delete();


        return redirect()->back();
    }

    public function saveInsurance($object, $request) {
        $object->status = $request->status;
        $object->type = $request->type;
        $object->buy_service_accounting_request_id = $request->buy_service_accounting_request_id ?? '';
        $object->buy_service_accounting_request_code = $request->buy_service_accounting_request_code ?? '';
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
        $object->total_after_tax = $request->total_after_tax ?? '';
        $object->contractable_type = BuyContract2::class;
        $object->contractable_id = $request->buy_contract2_id ?? '';
        $object->account_debt = $request->account_debt ?? '';
        $object->account_has = $request->account_has ?? '';
        $object->cost_debt_id = $request->cost_debt_id ?? '';
        $object->work_id = $request->work_id ?? '';

        if ($request->insurance_vat_percent) {
            $object->insurance_vat_percent = $request->insurance_vat_percent ?? '';
        }

        $object->save();
    }

    public function printList(Request $request) {
        $data = BuyServiceAccounting::searchByFilter($request)->get();
        $result['CHI_TIET'] = BuyServiceAccounting::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_HACH_TOAN_MUA_DICH_VU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = BuyServiceAccounting::searchByFilter($request)->get();
        $result['CHI_TIET'] = BuyServiceAccounting::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách hạch toán mua dịch vụ';
        $result['COLSPAN'] = 11;
        $result['WIDTH'] = 1450;

        return (new BuyServiceAccountingExcel())
            ->forData($result)
            ->download('danh_sach_hach_toan_mua_dich_vu.xlsx');
    }

    public function print(Request $request, $id) {
        $object = BuyServiceAccounting::findOrFail($id);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_HACH_TOAN_MUA_DICH_VU)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }
}
