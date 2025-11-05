<?php

namespace App\Http\Controllers\Sale;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\ProjectAnalysis\ProjectAnalysis;
use App\Quotation;
use Illuminate\Http\Request;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Yajra\DataTables\DataTables;
use App\Model\Sale\ProjectQuotation;
use App\Model\Sale\ServiceQuotation;
use App\Services\Sale\QuotationAllService;
use Illuminate\Support\Facades\DB;
use SebastianBergmann\CodeCoverage\Report\Xml\Project;

class QuotationAllController extends Controller
{

    use ResponseTrait;

    public function index(Request $request)
    {
        $_type = $request->_type ?: 'index';
        $printMerchandiseIds = ReportTemplate::printProjectQuotationTemplates()['index'];

        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', $printMerchandiseIds)
            ->get();

        return view('sale.quotation_alls.index', compact(['_type', 'merchandiseTemplates']));
    }

    public function searchData(Request $request)
    {
        $project_analysis = ProjectAnalysis::query()->pluck('project_quotation_id')->toArray();

        $service = new QuotationAllService();
        $quotations = $service->searchDataAll($request);

        return Datatables::of($quotations)
        ->addColumn('customer_phone', function ($quotation) {
            return $quotation->customer_contact_phone ? $quotation->customer_contact_phone : $quotation->customer_mobile;
        }, 4)
        ->editColumn('code', function ($quotation) {
            $result = '';
            if ($quotation->quotation_type == Quotation::THUONG) {
                $result = '<div><a target="_blank" href="' . route('quotationShowData', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></div>';
                if ($quotation->root) {
                    $result = $result . '<small><i>Được tạo lại từ báo giá <a href="' . route('quotationShowData', $quotation->root_id) . '"><small>' . $quotation->root->code . '</small></a></i></small>';
                }
            } else if ($quotation->quotation_type == Quotation::THANH_LY) {
                $result = '<div><a target="_blank" href="' . route('liquidationQuotationShow', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></div>';
            } else if ($quotation->quotation_type == Quotation::SUA_CHUA) {
                $result = '<div><a target="_blank" href="' . route('quotationShowData', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></div>';
                if ($quotation->root) {
                    $result = $result . '<small><i>Được tạo lại từ báo giá <a href="' . route('quotationShowData', $quotation->root_id) . '"><small>' . $quotation->root->code . '</small></a></i></small>';
                }
            } else if ($quotation->quotation_type == 4) {
                $result = '<div><a href="' . route('serviceQuotation.show', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></div>';
            } else if ($quotation->quotation_type == 6) {
                $result = '<div><a href="' . route('firmQuotation.show', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></div>';
            }else {
                $result = '<div><a href="' . route('ProjectQuotation.show', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></div>';
            }
            return $result;
        })
        ->editColumn('created_at', function ($quotation) {
            if ($quotation->created_at) {
                return Carbon::parse($quotation->created_at)->format("d/m/Y - H:i");
            }
            return '';
        })
        ->editColumn('approved_date', function ($quotation) {
            if ($quotation->approved_date) {
                return Carbon::parse($quotation->approved_date)->format("d/m/Y");
            }
            return '';
        })
        ->editColumn('valid_date', function ($quotation) {
            if ($quotation->valid_date) {
                return Carbon::parse($quotation->valid_date)->format("d/m/Y");
            }
            return '';
        })
        ->editColumn('quotation_type', function ($quotation) {
            return getStatus($quotation->quotation_type, QuotationAllService::getQuotationType());
        })
        ->editColumn('customer_id', function ($quotation) {
            return $quotation->customer_code . " - " . $quotation->customer_name;
        })
        ->editColumn('created_by', function ($quotation) {
                return $quotation->employee_code . ' - ' . $quotation->employee_name;
        })
        ->editColumn('payed_cost', function ($quotation) {
            return formatCurrency($quotation->payed_cost);
        })
        ->editColumn('status', function ($quotation) {
            if ($quotation->quotation_type == 5) {
                return getStatus($quotation->status, ProjectQuotation::STATUSES);
            } else if ($quotation->quotation_type == 6) {
                return getStatus($quotation->status, FirmQuotation::STATUSES);
            } else {
                return getStatus($quotation->status, Quotation::STATUSES);
            }

        })
        ->addColumn('action', function ($quotation) use ($project_analysis) {
            $result = '<div class="btn-group btn-action">
            <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class = "fa fa-cog"></i>
            </button>
            <div class="dropdown-menu">';

            if($quotation->quotation_type != 6) {
                $result = $result . '<a href="' . route('quotation.print', $quotation->id) . '" title="In báo giá" class="dropdown-item print-quotation" data-id="' . $quotation->id . '" data-type="'.$quotation->quotation_type.'"><i class ="fa fa-angle-right"></i>   In báo giá</a> ';
                if (Auth::user()->can('Xuất Excel báo giá')) {
                    $result = $result . '<a href="#" title="Xuất Excel" class="dropdown-item export-quotation" data-id="' . $quotation->id . '"><i class ="fa fa-angle-right"></i>   Xuất Excel</a> ';
                }
            }

            if ($quotation->quotation_type == Quotation::THUONG) {
                if (Auth::user()->id == $quotation->created_by) {
                    $result = $result . '<a href="' . route('quotationCreate') . '?copy=' . $quotation->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                    if ($quotation->has_tmp_product && !$quotation->child) $result = $result . '<a href="' . route('quotation.tmpProductChange', $quotation->id) . '" title="Làm lại báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Làm lại báo giá</a> ';
                    if ($quotation->status == 3) {
                        $result = $result . ' <a href="' . route('quotationEdit', $quotation->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                        $result = $result . ' <a href="' . route('quotationDelete', $quotation->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                    }
                    if ($quotation->status == 1) {
                        $result = $result . '<a href="javascript:void(0)" title="Đăng ký khách hàng" data-quotation="' . $quotation->id . '" class="dropdown-item customer-register"><i class ="fa fa-angle-right"></i> Đăng ký khách hàng</a>';
                    }
                }

                if ($quotation->canCreateContract() || $quotation->canCreateSaleOrder() || $quotation->canCreateRuleContract()) {
                    $result = $result . '<a href="" title="Lập đơn hàng, hợp đồng" class="dropdown-item create-order-contract"
                    data-can_create_contract = "'.$quotation->canCreateContract().'"
                    data-can_sale_order = "' . $quotation->canCreateSaleOrder().'"
                    data-can_ruler_contract = "'.$quotation->canCreateRuleContract().'"
                 data-id="'.$quotation->id.'"><i class ="fa fa-angle-right"></i>   Lập đơn hàng, hợp đồng</a> ';
                }

            } else if ($quotation->quotation_type == Quotation::THANH_LY) {

                if (Auth::user()->id == $quotation->created_by) {
                    $result = $result . '<a href="' . route('liquidationQuotationCreate') . '?copy=' . $quotation->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                    if ($quotation->status == 3) {
                        $result = $result . ' <a href="' . route('liquidationQuotationEdit', $quotation->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                        $result = $result . ' <a href="' . route('liquidationQuotationDelete', $quotation->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                    }
                }

                if ($quotation->canCreateLiquidationContract() || $quotation->canCreateLiquidationOrder()) {
                    $result = $result . '<a href="" title="Lập đơn hàng, hợp đồng" class="dropdown-item create-order-contract"
                    data-type="'.$quotation->quotation_type.'"
                    data-can_create_contract = "'.$quotation->canCreateLiquidationContract().'"
                    data-can_sale_order = "'.$quotation->canCreateLiquidationOrder().'"

                 data-id="'.$quotation->id.'"><i class ="fa fa-angle-right"></i>   Lập đơn hàng, hợp đồng</a> ';
                }

            } else if ($quotation->quotation_type == Quotation::SUA_CHUA) {
                if (Auth::user()->id == $quotation->created_by) {
                    $result = $result . '<a href="' . route('quotationCreate') . '?copy=' . $quotation->id . '&quotation_type=cost-fix" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                    if ($quotation->has_tmp_product && !$quotation->child) $result = $result . '<a href="' . route('quotation.tmpProductChange', $quotation->id) . '" title="Làm lại báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Làm lại báo giá</a> ';
                    if ($quotation->status == 3) {
                        $result = $result . ' <a href="' . route('quotationEdit', $quotation->id) . '?quotation_type=cost-fix" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                        $result = $result . ' <a href="' . route('quotationDelete', $quotation->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                    }
                    if ($quotation->status == 1) {
                        $result = $result . '<a href="javascript:void(0)" title="Đăng ký khách hàng" data-quotation="' . $quotation->id . '" class="dropdown-item customer-register"><i class ="fa fa-angle-right"></i> Đăng ký khách hàng</a>';
                    }
                }

                if ($quotation->canCreateContract()) {
                    $result = $result . ' <a href="' . route('contractCreate') . '?quotation=' . $quotation->id . '" title="Tạo hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo hợp đồng</a>';
                }
                if ($quotation->canCreateSaleOrder()) {
                    $result = $result . ' <a href="' . route('saleOrder.create') . '?quotation=' . $quotation->id . '" title="Tạo đơn hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo đơn hàng</a>';
                }
            } else if ($quotation->quotation_type == 4) {
                if (Auth::user()->id == $quotation->created_by) {
                    $result = $result . '<a href="' . route('serviceQuotation.create') . '?copy=' . $quotation->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                    if ($quotation->status == 3) {
                        $result = $result . ' <a href="' . route('serviceQuotation.edit', $quotation->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                        $result = $result . ' <a href="' . route('serviceQuotation.delete', $quotation->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                    }
                    if ($quotation->status == 1) {
                        // $result = $result.'<a href="javascript:void(0)" title="Đăng ký khách hàng" data-quotation="'.$object->id.'" class="dropdown-item customer-register"><i class ="fa fa-angle-right"></i> Đăng ký khách hàng</a>';
                    }
                }
                if (Auth::user()->id == $quotation->created_by && $quotation->status == 1) {
                    $result = $result . ' <a href="' . route('serviceContract.create') . '?quotation=' . $quotation->id . '" title="Tạo hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo hợp đồng</a>';
                }
            } else if($quotation->quotation_type == 6) {
                $result = $result . '<a href="' . route('firmQuotation.print', $quotation->id) . '" title="In báo giá" class="dropdown-item print-firm-quotation" data-id="' . $quotation->id . '"><i class ="fa fa-angle-right"></i>   In báo giá</a> ';
                if (\Illuminate\Support\Facades\Auth::user()->can('Xuất Excel báo giá')) {
                    $result = $result . '<a href="#" title="Xuất Excel" class="dropdown-item export-firm-quotation" data-id="' . $quotation->id . '"><i class ="fa fa-angle-right"></i>   Xuất Excel</a> ';
                }
            }
             else {
                $result = $result . '<a href="' . route('ProjectQuotation.printExtraContent',
                        $quotation->id) . '" data-type="vat" data-id="'.$quotation->id.'" title="In Phụ lục hàng hóa (theo VAT)" class="dropdown-item print-extra-content"><i class ="fa fa-angle-right"></i>   In Phụ lục hàng hóa (theo VAT)</a> ';
                $result = $result . '<a href="' . route('ProjectQuotation.printExtraContent',
                        $quotation->id) . '" data-type="vat" data-price="1" data-id="'.$quotation->id.'" title="In Phụ lục thông số kỹ thuật có giá (theo VAT)" class="dropdown-item print-extra-content"><i class ="fa fa-angle-right"></i>   In Phụ lục thông số kỹ thuật có giá (theo VAT)</a> ';
                $result = $result . '<a href="' . route('ProjectQuotation.printExtraContent', $quotation->id) . '" data-type="other" data-price="1" data-id="'.$quotation->id.'" title="In Phụ lục chi phí" class="dropdown-item print-extra-content"><i class ="fa fa-angle-right"></i>   In Phụ lục chi phí</a> ';
                if (in_array($quotation->status, [ProjectQuotation::CHO_DUYET, ProjectQuotation::DA_DUYET, ProjectQuotation::CHO_HIEU_LUC]) && Auth::user()->can('Tạo phân tích dự án') && !in_array($quotation->id, $project_analysis)) {
                    $result = $result . ' <a href="' . route('ProjectAnalysis.create') . '?project_quotation_id=' . $quotation->id . '" title="Phân tích giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Phân tích giá</a>';
                }
                if ($quotation->created_by == Auth::user()->id && $quotation->status == ProjectQuotation::CO_HIEU_LUC) {
                    $result = $result . ' <a href="' . route('projectContracts.create') . '?project_quotation=' . $quotation->id . '" title="Tạo hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo hợp đồng</a>';
                }

                if ($quotation->status == ProjectQuotation::CO_HIEU_LUC && Auth::user()->can('Tạo phân tích dự án') && $quotation->support_accounting) {
                    $result = $result . ' <a href="' . route('supportAccounting.show', ['id' => $quotation->support_accounting->id]) . '" title="Xem HTHT" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xem HTHT</a>';
                }

                if (Auth::id() == $quotation->created_by) {
                    $result = $result . '<a href="' . route('ProjectQuotation.create') . '?copy=' . $quotation->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                }
                if ($quotation->created_by == Auth::user()->id && ($quotation->status == ProjectQuotation::DANG_TAO || $quotation->status == ProjectQuotation::TU_CHOI || $quotation->status == ProjectQuotation::TU_CHOI_DUYET_HIEU_LUC)) {
                    $result = $result . ' <a href="' . route('ProjectQuotation.edit', $quotation->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                }
                if ($quotation->created_by == Auth::user()->id && ($quotation->status == ProjectQuotation::DANG_TAO || $quotation->status == ProjectQuotation::TU_CHOI)) {
                    $result = $result . ' <a href="' . route('ProjectQuotation.delete', $quotation->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                }
            }
            return $result . '</div></div>';
        })
        ->rawColumns(['code', 'status', 'action', 'customer_id', 'quotation_type'])
        ->addIndexColumn()
        ->make(true);
    }

    public function getTemplateOptions(Request $request)
    {
        $quotation_type = $request->quotation_type;
        if ($quotation_type == 1) {
            $printMerchandiseIds = ReportTemplate::printMerchandiseTemplates();
        } else if ($quotation_type == 2) {
            $printMerchandiseIds = ReportTemplate::getMerchandisePromoteSale();
        } else if ($quotation_type == 3) {
            $printMerchandiseIds = ReportTemplate::printMerchandiseTemplates2();
        } else if ($quotation_type == 4) {
            $printMerchandiseIds = ReportTemplate::printServiceQuotationTemplates();
        } else {
            $printMerchandiseIds = ReportTemplate::printProjectQuotationTemplates()['index'];
        }
        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', $printMerchandiseIds)
            ->get();
        return $this->responseSuccess($merchandiseTemplates);
    }

    public function getVatOptions(Request $request, $id)
    {
        $type = $request->type;
        $quotation = ProjectQuotation::query()->with(['groups', 'costs'])->where('id', $id)->first();
        if ($type == 'vat') {
            $options_vat = $quotation->groups->pluck('vat_percent')->toArray() ?? [];
        } else {
            $options_vat = $quotation->costs->pluck('discount')->toArray() ?? [];
        }
        return $this->responseSuccess($options_vat);

    }

    public function getStatistical(Request $request)
    {
        $result = [
            'statistical_quotation' => Cache::get('statistical_quotation'),
            'statistical_liquidation_quotation' => Cache::get('statistical_liquidation_quotation'),
//            'statistical_fix_quotation' => Cache::get('statistical_fix_quotation'),
            'statistical_service_quotation' => Cache::get('statistical_service_quotation'),
            'statistical_project_quotation' => Cache::get('statistical_project_quotation'),
            'statistical_firm_quotation' => Cache::get('statistical_firm_quotation'),
        ];

        $resultCollect = collect($result);
        $result['sum_record_qty'] = $resultCollect->sum('record_qty');
        $result['sum_payed_cost'] = $resultCollect->sum('payed_cost');

        return $this->responseSuccess($result);
//        $merchandise_quotation = Quotation::query()
//        ->select([
//            DB::raw('COUNT(*) as record_qty'),
//            DB::raw('SUM(payed_cost) as payed_cost')
//        ])
//        ->where('status', Quotation::DANG_TAO)
//        ->where('created_by', auth()->user()->id)
//        ->where('type', Quotation::THUONG)
//        ->first();
//
//        $service_quotation = ServiceQuotation::query()
//        ->select([
//            DB::raw('COUNT(*) as record_qty'),
//            DB::raw('SUM(payed_cost) as payed_cost')
//        ])
//        ->where('created_by', auth()->user()->id)
//        ->where('status', 3)
//        ->first();
//        $project_quotation = ProjectQuotation::query()
//        ->select([
//            DB::raw('COUNT(*) as record_qty'),
//            DB::raw('SUM(payed_cost) as payed_cost')
//        ])
//        ->where('created_by', auth()->user()->id)
//        ->where('status', ProjectQuotation::DANG_TAO)
//        ->first();
//
//        $result = compact(['merchandise_quotation', 'service_quotation', 'project_quotation']);
//        $result['sum_record_qty'] = ($merchandise_quotation->record_qty + $service_quotation->record_qty - $project_quotation->record_qty) ?? 0;
//        $result['sum_payed_cost'] = ($merchandise_quotation->payed_cost + $service_quotation->payed_cost - $project_quotation->payed_cost) ?? 0;
    }

}
