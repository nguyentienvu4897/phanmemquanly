<?php

namespace App\Http\Controllers;

use App\Constant;
use App\Contract;
use App\Employee;
use App\ExcelExports\BonusBusinessContractReportServiceExport;
use App\ExcelExports\BySalesStaffServiceDetailExcel;
use App\ExcelExports\BySalesStaffServiceExcel;
use App\ExcelExports\CommissionMonthEmployeeExcel;
use App\ExcelExports\CommissionSettlementQuaterDetailExcel;
use App\ExcelExports\CommissionSettlementQuaterExcel;
use App\ExcelExports\ContractAccountingReport;
use App\ExcelExports\CustomerCareIntervalReportServiceExcel;
use App\ExcelExports\DetailEffectiveByDriverExcel;
use App\ExcelExports\DetailEffectiveTransportByDriverExcel;
use App\ExcelExports\DetailTransportByDriverExcel;
use App\ExcelExports\DetailTransportByStaffExcel;
use App\ExcelExports\DetailTripReportExportExcel;
use App\ExcelExports\HandleDebtBadReportExcel;
use App\ExcelExports\HandleDebtOverDueExcel;
use App\ExcelExports\MarketCommodityGroupReportExport;
use App\ExcelExports\MarketPlanDepartmentReportExcel;
use App\ExcelExports\PositionInventoryReportList;
use App\ExcelExports\QuotationCountReport;
use App\ExcelExports\QuotationSuccessRateExcel;
use App\ExcelExports\RevenueCommissionExcel;
use App\ExcelExports\RevenueContractExcel;
use App\ExcelExports\RevenueContractValidExcel;
use App\ExcelExports\RevenueStandardServiceReportExcel;
use App\ExcelExports\SaleProductReportServiceExcel;
use App\ExcelExports\SummarySaleReportServiceExcel;
use App\ExcelExports\TargetBussinessDepartmentServiceExcel;
use App\ExcelExports\TransportByDriverExcel;
use App\ExcelExports\WarningDebtDueDateExcel;
use App\ExcelExports\WarrantyRepairReportServiceExcel;
use App\Http\Traits\ResponseTrait;
use App\Jobs\BySalesStaffServiceMailJob;
use App\Jobs\ContractAccountingJob;
use App\Jobs\CustomerCareIntervalReportServiceJob;
use App\Jobs\DetailEffectiveByDriverMailJob;
use App\Jobs\DetailEffectiveTransportByDriverMailJob;
use App\Jobs\DetailTransportByDriverMailJob;
use App\Jobs\DetailTransportByStaffMailJob;
use App\Jobs\DetailTripReportExportMailJob;
use App\Jobs\MarketPlanDepartmentByCustomerMailJob;
use App\Jobs\RevenueContractReportMailJob;
use App\Jobs\SalesDepartmentGroupCustomerMailJob;
use App\Jobs\SalesPlanByGroupCustomerMailJob;
use App\Jobs\SalesPlanDepartmentByCustomerMailJob;
use App\Jobs\SalesPlanDepartmentByEmployeeMailJob;
use App\Jobs\SalesPlanImplementSaleAreaTimeMailJob;
use App\Jobs\SummarySaleReportServiceJob;
use App\Jobs\SummarySaleReportServiceMailJob;
use App\Jobs\TransportByDriverMailJob;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementQuarterEmployee;
use App\Model\Common\Area;
use App\Model\Common\Company;
use App\Model\Common\CompanyIntervalCustomerCare;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Common\LicensePlate;
use App\Model\Common\Part;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Road;
use App\Model\Common\VehicleCategory;
use App\Model\Common\VehiclePayload;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Product\PriceType;
use App\Model\Product\ProductUnit;
use App\Model\Sale\ContractAccounting;
use App\Model\Sale\ContractHasQuotation;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractDepartment;
use App\Model\Sale\SettlementContractDetail;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Sale\SupportAccounting;
use App\Model\Sale\SupportAccountingDepartment;
use App\Model\Sale\SupportAccountingEmployee;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\WarehouseExport;
use App\Services\PrintTemplate\CommissionMonthEmployeeDetailPrint;
use App\Services\PrintTemplate\CommissionMonthEmployeePrint;
use App\Services\PrintTemplate\CommissionSettlementQuarterPrint;
use App\Services\PrintTemplate\CommissionSettlementQuaterDetailPrint;
use App\Services\PrintTemplate\RevenueCommissionPrint;
use App\Services\PrintTemplate\RevenueContractPrint;
use App\Services\PrintTemplate\RevenueContractValidPrint;
use App\Services\Reports\BonusBusinessEmployeeReportService;
use App\Services\Reports\CommissionMonthReportService;
use App\Services\Reports\CommissionQuarterReportService;
use App\Services\Reports\CompareContractByProvinceReportService;
use App\Services\Reports\CompareContractByTimeReportService;
use App\Services\Reports\CustomerCareIntervalByEmployeeReportService;
use App\Services\Reports\CustomerCareIntervalReportService;
use App\Services\Reports\GetDataForPlanImplementSaleService;
use App\Services\Reports\PlanCompareByProvinceReportService;
use App\Services\Reports\PlanDepartmentCustomerReportService;
use App\Services\Reports\PlanImplementSaleByEmployee;
use App\Services\Reports\PlanImplementSaleByProvince;
use App\Services\Reports\PlanImplementSaleReportByGroupCustomer;
use App\Services\Reports\PlanImplementSaleReportService;
use App\Services\Reports\ReportService;
use App\Services\Reports\RevenueCommissionService;
use App\Services\Reports\RevenueContractService;
use Auth;
use Aws\Api\Service;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Rap2hpoutre\FastExcel\FastExcel;
use Response;
use SebastianBergmann\CodeCoverage\Report\Xml\Project;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;
use App\Services\Contracts\SearchContractService;
use App\Services\Reports\AnalysisProfitContractService;
use App\Services\Reports\BonusBusinessContractReportService;
use App\Services\Reports\BySalesStaffService;
use App\Services\Reports\MarketCommodityGroupReportService;
use App\Services\Reports\MarketCommodityMarketReportService;
use App\Services\Reports\MarketCommodityReportService;
use App\Services\Reports\CommissionSettlementQuarterReportService;
use App\Services\Reports\HandleDebtBadReportService;
use App\Services\Reports\HandleDebtOverDueService;
use App\Services\Reports\MarketPlanProvinceTimeQuarterlyService;
use App\Services\Reports\MonitorContractImplementService;
use App\Services\Reports\PlanDepartmentGroupCustomerReportService;
use App\Services\Reports\PlanDepartmentProvinceReportService;
use App\Services\Reports\PlanDepartmentReportService;
use App\Services\Reports\PlanDetailDepartmentGroupCustomerReportService;
use App\Services\Reports\PlanGroupCustomerReportService;
use App\Services\Reports\PlanImplementSaleAreaTimeReportService;
use App\Services\Reports\PlanImplementSaleCustomerGroupReportService;
use App\Services\Reports\PlanProvinceMonthReportService;
use App\Services\Reports\RevenueStandardContractService;
use App\Services\Reports\RevenueStandardEmployeeService;
use App\Services\Reports\SaleProductReportService;
use App\Services\Reports\SalesPlanDepartmentByCustomerGroupService;
use App\Services\Reports\SummarySaleReportService;
use App\Services\Reports\TargetBussinessDepartmentService;
use App\Services\Reports\TargetBussinessEmployeeService;
use App\Services\Reports\WarningDebtDueDateService;
use App\Services\Reports\WarrantyRepairService;
use DateTime;
use Exception;

class ReportController extends Controller
{
    use ResponseTrait;

    protected $view = 'reports';

    public function contractDelivery(Request $request)
    {
        return view($this->view . '.contract_delivery', compact([]));
    }

    public function printContractDelivery($id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        $template = ReportTemplate::where('id', ReportTemplate::BC_VAN_CHUYEN_THEO_HOP_DONG)->firstOrFail();
        $template = fillReport($template->template, $contract->print_contract_delivery);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function employeeDelivery(Request $request)
    {
        return view($this->view . '.employee_delivery', compact([]));
    }

    public function printEmployeeDelivery(Request $request)
    {
        $template = ReportTemplate::where('id', ReportTemplate::BC_VAN_CHUYEN_THEO_NV)->firstOrFail();
        $template = fillReport($template->template, ProductExport::printEmployeeDelivery($request));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function employeeDeliverySearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $data = ProductExport::employeeDeliverySearchData($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);

        $json->data = $data;
        $json->summary = ProductExport::employeeDeliverySummary($request);
        return Response::json($json);
    }

    public function supplierDelivery(Request $request)
    {
        return view($this->view . '.supplier_delivery', compact([]));
    }

    public function printSupplierDelivery(Request $request)
    {
        $template = ReportTemplate::where('id', ReportTemplate::BC_VAN_CHUYEN_THEO_NCC)->firstOrFail();
        $template = fillReport($template->template, ProductExport::printSupplierDelivery($request));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function supplierDeliverySearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $data = ProductExport::supplierDeliverySearchData($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);

        $json->data = $data;
        $json->summary = ProductExport::supplierDeliverySummary($request);
        return Response::json($json);
    }

    public function transportByDriver(Request $request)
    {
        // if (!(auth()->user()->can('Xem báo cáo vận chuyển theo công ty') || auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
        //     return view('not_found');
        // }

        $companies = [];
        if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
            $employee = Employee::getEmployeeData();
        } else {
            $employee = Employee::getEmployeeData(auth()->user()->info->company_id);
        }

        return view($this->view . '.transport_by_driver', compact('companies', 'employee'));
    }

    public function transportByDriverSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $datas = AccountDetail::transportByDriverSearchData($request);
        $summary =  $datas->get()->toArray();
        $summary_total_clx =  $summary ? collect($summary)->sum('work_CLX') : 0;
        $summary_total_xxe =  $summary ? collect($summary)->sum('work_XXE') : 0;
        $summary_total_cpk =  $summary ? collect($summary)->sum('work_CPK') : 0;
        $summary_total_vcd =  $summary ? collect($summary)->sum('work_VCD') : 0;
        $summary_total_ctp =  $summary ? collect($summary)->sum('work_CTP') : 0;
        $summary_phi_total =  $summary_total_clx + $summary_total_xxe + $summary_total_cpk + $summary_total_vcd;
        $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
        $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
        $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
        $summary_total_diff_per_km =  $summary ? collect($summary)->sum('diff_per_km') : 0;
        $data = $datas->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $data;
        $json->summary_total_clx = $summary_total_clx;
        $json->summary_total_xxe = $summary_total_xxe;
        $json->summary_total_cpk = $summary_total_cpk;
        $json->summary_total_vcd = $summary_total_vcd;
        $json->summary_total_ctp = $summary_total_ctp;
        $json->summary_phi_total = $summary_phi_total;
        $json->summary_total_km = $summary_total_km;
        $json->summary_total_distance = $summary_total_distance;
        $json->summary_total_diff_km = $summary_total_diff_km;
        $json->summary_total_diff_per_km = $summary_total_diff_per_km;
        return Response::json($json);
    }

    public function transportByDriverExport(Request $request)
    {
        $filter = $request->all();

        $datas = AccountDetail::transportByDriverSearchData($request);
        $count = $datas->count();
        $user = auth()->user();
        if ($count < 1000) {
            $data = $datas->get();
            $summary =  $data->toArray();
            $summary_total_clx =  $summary ? collect($summary)->sum('work_CLX') : 0;
            $summary_total_xxe =  $summary ? collect($summary)->sum('work_XXE') : 0;
            $summary_total_cpk =  $summary ? collect($summary)->sum('work_CPK') : 0;
            $summary_total_vcd =  $summary ? collect($summary)->sum('work_VCD') : 0;
            $summary_total_ctp =  $summary ? collect($summary)->sum('work_CTP') : 0;
            $summary_phi_total =  $summary_total_clx + $summary_total_xxe + $summary_total_cpk + $summary_total_vcd;
            $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
            $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
            $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
            $summary_total_diff_per_km =  $summary ? ($summary_total_diff_km / $summary_total_km) * 100 : 0;
            $total = [
                'summary_total_clx' => $summary_total_clx,
                'summary_total_xxe' => $summary_total_xxe,
                'summary_total_cpk' => $summary_total_cpk,
                'summary_total_vcd' => $summary_total_vcd,
                'summary_phi_total' => $summary_phi_total,
                'summary_total_km' => $summary_total_km,
                'summary_total_distance' => $summary_total_distance,
                'summary_total_diff_km' => $summary_total_diff_km,
                'summary_total_diff_per_km' => $summary_total_diff_per_km,
                'summary_total_ctp' => $summary_total_ctp
            ];
            return (new TransportByDriverExcel)
                ->forData($data, $total, $filter, $user)
                ->download('bao_cao_tong_hop_chi_phi_van_chuyen_theo_lai_xe.xlsx');
        }
        $userIsBoss = $user->isRole('Tổng giám đốc');
        TransportByDriverMailJob::dispatch($user, $request, $userIsBoss);
        $message = array(
            "message" => "Báo cáo tổng hợp chi phí vận chuyển theo lái xe sẽ gửi về mail của bạn trong ít phút!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function detailTransportByDriver(Request $request)
    {
        // if (!(auth()->user()->can('Xem báo cáo vận chuyển theo công ty') || auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
        //     return view('not_found');
        // }

        $companies = [];
        if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
            $employee = Employee::getEmployeeData();
        } else {
            $employee = Employee::getEmployeeData(auth()->user()->info->company_id);
        }

        $roads = Road::getForSelect();
        // Tải trọng
        $all_payloads = VehiclePayload::getForSelect();
        // Dòng xe
        $all_vehicle_categories = VehicleCategory::getForSelect();
        $from_date = '';
        $to_date = '';
        $employee_id = '';
        $company_id = '';
        if ($request->from_date) {
            $from_date = $request->from_date;
        }
        if ($request->to_date) {
            $to_date = $request->to_date;
        }
        if ($request->employee_id) {
            $employee_id = $request->employee_id;
            $employeeCompanies = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
                ->where('employees.id', $employee_id)
                ->first();
            $company_id = $employeeCompanies->company_id ?? '';
        }
        // Biển số xe
        $license_plates = LicensePlate::getForSelect();
        return view($this->view . '.detail_transport_by_driver', compact('companies', 'employee', 'roads', 'all_payloads', 'all_vehicle_categories', 'license_plates', 'from_date', 'to_date', 'employee_id', 'company_id'));
    }

    public function detailTransportByDriverSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $datas = AccountDetail::detailTransportByDriverSearchData($request);
        $summary =  $datas->get()->toArray();
        $summary_total_clx =  $summary ? collect($summary)->sum('work_CLX') : 0;
        $summary_total_xxe =  $summary ? collect($summary)->sum('work_XXE') : 0;
        $summary_total_cpk =  $summary ? collect($summary)->sum('work_CPK') : 0;
        $summary_total_ctp =  $summary ? collect($summary)->sum('work_CTP') : 0;
        $summary_total_vcd =  $summary ? collect($summary)->sum('work_VCD') : 0;
        $summary_phi_total =  $summary_total_clx + $summary_total_xxe + $summary_total_cpk + $summary_total_vcd;
        $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
        $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
        $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
        $summary_total_diff_per_km =  $summary ? ($summary_total_diff_km / $summary_total_km) * 100 : 0;
        $data = $datas->paginate($request->per_page, '', 'page', $request->current_page);
        // detail driver
        $drivers = AccountDetail::accountDetailDeliveryTripAccounting($request);
        $otherDrivers = AccountDetail::otherAccountDetailDeliveryTripAccounting($request);
        foreach ($data as $item) {
            $sub = [];
            $detailEpl = collect($drivers)->where('employee_id', $item->employee_id)->toArray();
            $otherDetailEpl = collect($otherDrivers)->where('employee_id', $item->employee_id)->toArray();
            $sub = array_merge($detailEpl, $otherDetailEpl);
            $item->sub = $sub;
        }
        $json->data = $data;
        $json->summary_total_clx = $summary_total_clx;
        $json->summary_total_xxe = $summary_total_xxe;
        $json->summary_total_cpk = $summary_total_cpk;
        $json->summary_total_ctp = $summary_total_ctp;
        $json->summary_total_vcd = $summary_total_vcd;
        $json->summary_phi_total = $summary_phi_total;
        $json->summary_total_km = $summary_total_km;
        $json->summary_total_distance = $summary_total_distance;
        $json->summary_total_diff_km = $summary_total_diff_km;
        $json->summary_total_diff_per_km = $summary_total_diff_per_km;
        return Response::json($json);
    }

    public function detailTransportByDriverExport(Request $request)
    {
        $filter = $request->all();

        $datas = AccountDetail::detailTransportByDriverSearchData($request);
        $count = $datas->count();
        $user = auth()->user();
        if ($count < 200) {
            $data = $datas->get();
            // detail driver
            $drivers = AccountDetail::accountDetailDeliveryTripAccounting($request);
            $otherDrivers = AccountDetail::otherAccountDetailDeliveryTripAccounting($request);
            $summary =  $data->toArray();
            foreach ($data as $item) {
                $sub = [];
                $detailEpl = collect($drivers)->where('employee_id', $item->employee_id)->toArray();
                $otherDetailEpl = collect($otherDrivers)->where('employee_id', $item->employee_id)->toArray();
                $sub = array_merge($detailEpl, $otherDetailEpl);
                $item->sub = $sub;
            }
            $summary_total_clx =  $summary ? collect($summary)->sum('work_CLX') : 0;
            $summary_total_xxe =  $summary ? collect($summary)->sum('work_XXE') : 0;
            $summary_total_cpk =  $summary ? collect($summary)->sum('work_CPK') : 0;
            $summary_total_vcd =  $summary ? collect($summary)->sum('work_VCD') : 0;
            $summary_phi_total =  $summary_total_clx + $summary_total_xxe + $summary_total_cpk + $summary_total_vcd;
            $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
            $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
            $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
            $summary_total_diff_per_km =   $summary ? ($summary_total_diff_km / $summary_total_km) * 100 : 0;
            $total = [
                'summary_total_clx' => $summary_total_clx,
                'summary_total_xxe' => $summary_total_xxe,
                'summary_total_cpk' => $summary_total_cpk,
                'summary_total_vcd' => $summary_total_vcd,
                'summary_phi_total' => $summary_phi_total,
                'summary_total_km' => $summary_total_km,
                'summary_total_distance' => $summary_total_distance,
                'summary_total_diff_km' => $summary_total_diff_km,
                'summary_total_diff_per_km' => $summary_total_diff_per_km
            ];
            return (new DetailTransportByDriverExcel)
                ->forData($data, $total, $filter, $user)
                ->download('bao_cao_chi_tiet_chi_phi_van_chuyen_theo_lai_xe.xlsx');
        }
        $userIsBoss = $user->isRole('Tổng giám đốc');
        DetailTransportByDriverMailJob::dispatch($user, $request, $userIsBoss);
        $message = array(
            "message" => "Báo cáo chi tiết chi phí vận chuyển theo lái xe sẽ gửi về mail của bạn trong ít phút!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function detailEffectiveByDriver(Request $request)
    {
        // if (!(auth()->user()->can('Xem báo cáo vận chuyển theo công ty') || auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
        //     return view('not_found');
        // }

        $companies = [];
        if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
            $employee = Employee::getEmployeeData();
        } else {
            $employee = Employee::getEmployeeData(auth()->user()->info->company_id);
        }

        $roads = Road::getForSelect();
        // Tải trọng
        $all_payloads = VehiclePayload::getForSelect();
        // Dòng xe
        $all_vehicle_categories = VehicleCategory::getForSelect();
        // Biển số xe
        $license_plates = LicensePlate::getForSelect();
        return view($this->view . '.detail_effective_by_driver', compact('companies', 'employee', 'roads', 'all_payloads', 'all_vehicle_categories', 'license_plates'));
    }

    public function detailEffectiveByDriverSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $datas = AccountDetail::detailEffectiveByDriverSearchData($request);
        $summary =  $datas->get()->toArray();
        $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
        $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
        $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
        $summary_total_diff_per_km =  $summary ? ($summary_total_diff_km / $summary_total_km) * 100 : 0;
        $summary_total_cost_need_allocation =  $summary ? collect($summary)->sum('cost_need_allocation') : 0;
        $summary_total_transport =  $summary ? collect($summary)->sum('total_transport') : 0;
        $data = $datas->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $data;
        $json->summary_total_km = $summary_total_km;
        $json->summary_total_distance = $summary_total_distance;
        $json->summary_total_diff_km = $summary_total_diff_km;
        $json->summary_total_diff_per_km = $summary_total_diff_per_km;
        $json->summary_total_cost_need_allocation = $summary_total_cost_need_allocation;
        $json->summary_total_transport = $summary_total_transport;
        return Response::json($json);
    }

    public function detailEffectiveByDriverExport(Request $request)
    {
        $filter = $request->all();

        $datas = AccountDetail::detailEffectiveByDriverSearchData($request);
        $count = $datas->count();
        $user = auth()->user();
        if ($count < 200) {
            $data = $datas->get();
            $summary =  $data->toArray();
            $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
            $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
            $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
            $summary_total_diff_per_km =  $summary ? ($summary_total_diff_km / $summary_total_km) * 100 : 0;
            $summary_total_cost_need_allocation =  $summary ? collect($summary)->sum('cost_need_allocation') : 0;
            $summary_total_transport =  $summary ? collect($summary)->sum('total_transport') : 0;
            $total = [
                'summary_total_km' => $summary_total_km,
                'summary_total_distance' => $summary_total_distance,
                'summary_total_diff_km' => $summary_total_diff_km,
                'summary_total_diff_per_km' => $summary_total_diff_per_km,
                'summary_total_cost_need_allocation' => $summary_total_cost_need_allocation,
                'summary_total_transport' => $summary_total_transport
            ];
            return (new DetailEffectiveByDriverExcel)
                ->forData($data, $total, $filter, $user)
                ->download('bao_cao_chi_tiet_hieu_qua_gop_theo_chuyen_xe.xlsx');
        }
        $userIsBoss = $user->isRole('Tổng giám đốc');
        DetailEffectiveByDriverMailJob::dispatch($user, $request, $userIsBoss);
        $message = array(
            "message" => "Báo cáo chi tiết hiệu quả gộp theo chuyến xe sẽ gửi về mail của bạn trong ít phút!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function detailTripReport(Request $request)
    {
        // if (!(auth()->user()->can('Xem báo cáo vận chuyển theo công ty') || auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
        //     return view('not_found');
        // }
        $permissions = [
            'is_all_company' => (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty') || auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo tổng công ty')),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo công ty') || auth()->user()->can('Xem báo cáo vận chuyển theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => false
        ];

        $roads = Road::getForSelect();
        // Tải trọng
        $all_payloads = VehiclePayload::getForSelect();
        // Dòng xe
        $all_vehicle_categories = VehicleCategory::getForSelect();
        // Biển số xe
        $license_plates = LicensePlate::getForSelect();
        return view($this->view . '.detail_trip', compact('roads', 'all_payloads', 'all_vehicle_categories', 'license_plates', 'permissions'));
    }

    public function detailTripReportSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $datas = AccountDetail::detailTripReportSearchData($request);
        $data = $datas->paginate($request->per_page, '', 'page', $request->current_page);
        if ($data->count() > 0) {
            $data_col = collect($data->toArray()['data']);
            $exis = $data_col->where('type', 1)->pluck('dta_id')->values()->toArray();
            $eimp = $data_col->where('type', 2)->pluck('dta_id')->values()->toArray();
            // Lấy danh sách nhân viên khách hàng
            $employees = AccountDetail::detailTripEmployeeReportSearchData($exis, $request);
            $employeesOther = AccountDetail::detailOtherTripEmployeeReportSearchData($eimp, $request);
            foreach ($data as $item) {
                $detailEmployee = collect($employees)->where('id', $item->dta_id)->where('type', $item->type)->toArray() ?? [];
                $detailEmployeeExport = collect($employeesOther)->where('id', $item->dta_id)->where('type', $item->type)->toArray() ?? [];
                $mergEmp = array_merge($detailEmployeeExport, $detailEmployee);
                $item->sub = array_values($mergEmp);
            }
        };
        $json->data = $data;
        return Response::json($json);
    }

    public function detailTripReportExport(Request $request)
    {
        $filter = $request->all();

        $datas = AccountDetail::detailTripReportSearchData($request);

        $count = $datas->count();
        $user = auth()->user();
        if ($count < 300) {
            $data = $datas->get();
            $exis = $data->where('type', 1)->pluck('dta_id')->values()->toArray();
            $eimp = $data->where('type', 2)->pluck('dta_id')->values()->toArray();
            // Lấy danh sách nhân viên khách hàng
            $employees = AccountDetail::detailTripEmployeeReportSearchData($exis, $request);
            $employeesOther = AccountDetail::detailOtherTripEmployeeReportSearchData($eimp, $request);
            foreach ($data as $item) {
                $detailEmployee = collect($employees)->where('id', $item->dta_id)->where('type', $item->type)->toArray() ?? [];
                $detailEmployeeExport = collect($employeesOther)->where('id', $item->dta_id)->where('type', $item->type)->toArray() ?? [];
                $mergEmp = array_merge($detailEmployeeExport, $detailEmployee);
                $item->sub = array_values($mergEmp);
            }
            return (new DetailTripReportExportExcel)
                ->forData($data, $filter, $user)
                ->download('bao_cao_chi_tiet_chuyen_xe.xlsx');
        }
        $userIsBoss = $user->isRole('Tổng giám đốc');
        DetailTripReportExportMailJob::dispatch($user, $request, $userIsBoss);
        $message = array(
            "message" => "Báo cáo chi tiết chuyến xe sẽ gửi về mail của bạn trong ít phút!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function detailEffectiveTransportByDriver(Request $request)
    {
        // if (!(auth()->user()->can('Xem báo cáo vận chuyển theo công ty') || auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty') ||  auth()->user()->can('Xem báo cáo tồn kho theo kho'))) {
        //     return view('not_found');
        // }

        $companies = [];
        if (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty')) {
            $companies = Company::getForSelectUsers();
            $employee = AccountDetail::getAccountEmployee();
        } else {
            $employee = AccountDetail::getAccountEmployee(auth()->user()->info->company_id);
        }

        $roads = Road::getForSelect();
        // Tải trọng
        $all_payloads = VehiclePayload::getForSelect();
        // Dòng xe
        $all_vehicle_categories = VehicleCategory::getForSelect();
        // Biển số xe
        $license_plates = LicensePlate::getForSelect();
        return view($this->view . '.detail_effective_transport_by_driver', compact('companies', 'employee', 'roads', 'all_payloads', 'all_vehicle_categories', 'license_plates'));
    }

    public function detailEffectiveTransportByDriverSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $datas = AccountDetail::detailEffectiveTransportByDriverSearchData($request);
        $summary =  $datas->get()->toArray();
        $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
        $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
        $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
        $summary_total_diff_per_km =  $summary ? ($summary_total_diff_km / $summary_total_km) * 100 : 0;
        $summary_total_cost_need_allocation =  $summary ? collect($summary)->sum('cost_need_allocation') : 0;
        $summary_total_transport =  $summary ? collect($summary)->sum('total_transport') : 0;
        $data = $datas->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $data;
        $json->summary_total_km = $summary_total_km;
        $json->summary_total_distance = $summary_total_distance;
        $json->summary_total_diff_km = $summary_total_diff_km;
        $json->summary_total_diff_per_km = $summary_total_diff_per_km;
        $json->summary_total_cost_need_allocation = $summary_total_cost_need_allocation;
        $json->summary_total_transport = $summary_total_transport;
        return Response::json($json);
    }

    public function detailEffectiveTransportByDriverExport(Request $request)
    {
        $filter = $request->all();

        $datas = AccountDetail::detailEffectiveTransportByDriverSearchData($request);
        $count = $datas->count();
        $user = auth()->user();
        if ($count < 200) {
            $data = $datas->get();
            $summary =  $data->toArray();
            $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
            $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
            $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
            $summary_total_diff_per_km =  $summary ? ($summary_total_diff_km / $summary_total_km) * 100 : 0;
            $summary_total_cost_need_allocation =  $summary ? collect($summary)->sum('cost_need_allocation') : 0;
            $summary_total_transport =  $summary ? collect($summary)->sum('total_transport') : 0;
            $total = [
                'summary_total_km' => $summary_total_km,
                'summary_total_distance' => $summary_total_distance,
                'summary_total_diff_km' => $summary_total_diff_km,
                'summary_total_diff_per_km' => $summary_total_diff_per_km,
                'summary_total_cost_need_allocation' => $summary_total_cost_need_allocation,
                'summary_total_transport' => $summary_total_transport
            ];
            return (new DetailEffectiveTransportByDriverExcel)
                ->forData($data, $total, $filter, $user)
                ->download('bao_cao_hieu_qua_gop_xe_van_tai.xlsx');
        }
        $userIsBoss = $user->isRole('Tổng giám đốc');
        DetailEffectiveTransportByDriverMailJob::dispatch($user, $request, $userIsBoss);
        $message = array(
            "message" => "Báo cáo hiệu quả gộp xe vận tải sẽ gửi về mail của bạn trong ít phút!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function transportByStaff(Request $request)
    {
        $companies = Company::getForSelectUsers();
        $departments = Department::getForSelect();
        $employee = Employee::getEmployeeData();
        $permissions = [
            'is_all_company' => (auth()->user()->can('Xem báo cáo vận chuyển theo công ty theo tổng công ty') || auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo tổng công ty')),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo công ty') || auth()->user()->can('Xem báo cáo vận chuyển theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban'),
        ];
        return view($this->view . '.detail_transport_by_staff', compact('companies', 'employee', 'departments', 'permissions'));
    }

    public function transportByStaffSearchData(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $datas = AccountDetail::transportByStaffDepartmentSearchData($request);
        $summary =  $datas->get()->toArray();
        $summary_total_freight =  $summary ? collect($summary)->sum('total_freight') : 0;
        $data = $datas->paginate($request->per_page, '', 'page', $request->current_page);
        // detail staff
        $employees = AccountDetail::transportByStaffEmployeeSearchData($request);
        $dla = AccountDetail::transportByStaffDeliveryTripAccounting($request);
        $warehouseExport = WarehouseExport::select('we.id', 'per.id as code_id', 'per.code', DB::raw("COALESCE(wsc.code) as wr_contract_code"), DB::raw("COALESCE(wsc.id) as wr_contract_id"), DB::raw("COALESCE(fc.code) as firm_contract_code"), DB::raw("COALESCE(fc.id) as firm_contract_id"))
            ->from('warehouse_exports as we')
            ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
            ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id')
            ->leftjoin('wr_service_contracts as wsc', 'wsc.id', '=', 'per.wr_service_contract_id')
            ->leftjoin('firm_contracts as fc', 'fc.id', '=', 'per.firm_contract_id')
            ->get()
            ->toArray();
        foreach ($data as $item) {
            $detailEmployee = collect($employees->get())->where('department_id', $item->department_id)->toArray();
            foreach ($detailEmployee as $key => $e) {
                $delevertTripAccounting = collect($dla)->where('employee_id', $e['employee_id'])
                    ->where('department_id',  $item->department_id)
                    ->toArray();
                foreach ($delevertTripAccounting as $k => $ac) {
                    $wh = explode(',', $ac['warehouse_export_ids']);
                    $whe = collect($warehouseExport)->whereIn('id', $wh)->toArray();
                    $code = [];
                    $contract_code = [];
                    foreach ($whe as $we) {
                        $code[] = '<a href="' . route('productExportRequest.show', $we['code_id']) . '" target="_blank">'. $we['code'] .'</a>';
                        if ($we['wr_contract_code'] ?? '') {
                            $contract_code[] = '<a href="' . route('WarrantyRepairContracts.show', $we['wr_contract_id']) . '" target="_blank">' . $we['wr_contract_code'] .'</a>';
                        }
                        if ($we['firm_contract_code'] ?? '') {
                            $contract_code[] = '<a href="' . route('firmContract.show', $we['firm_contract_id']) . '" target="_blank">' . $we['firm_contract_code'] .'</a>';
                        }
                    }
                    $delevertTripAccounting[$k]['warehouse_export_code'] = implode(',<br> ', $code);
                    $delevertTripAccounting[$k]['contract_code'] = implode(',<br> ', $contract_code);
                }
                $detailEmployee[$key]['detail'] = array_values($delevertTripAccounting);
            }
            $item->sub = array_values($detailEmployee);
        }
        $json->data = $data;
        $json->summary_total_freight = $summary_total_freight;
        return Response::json($json);
    }

    public function transportByStaffExport(Request $request)
    {
        $filter = $request->all();
        $datas = AccountDetail::transportByStaffDepartmentSearchData($request);
        $count = $datas->count();
        $user = auth()->user();
        if ($count < 50) {
            $data = $datas->get();
            // detail staff
            $employees = AccountDetail::transportByStaffEmployeeSearchData($request);
            $dla = AccountDetail::transportByStaffDeliveryTripAccounting($request);
            $warehouseExport = WarehouseExport::select('we.id', 'per.code', DB::raw("COALESCE(wsc.code,fc.code) as contract_code"))
                ->from('warehouse_exports as we')
                ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
                ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id')
                ->leftjoin('wr_service_contracts as wsc', 'wsc.id', '=', 'per.wr_service_contract_id')
                ->leftjoin('firm_contracts as fc', 'fc.id', '=', 'per.firm_contract_id')
                ->get()
                ->toArray();
            foreach ($data as $item) {
                $detailEmployee = collect($employees->get())->where('department_id', $item->department_id)->toArray();
                foreach ($detailEmployee as $key => $e) {
                    $delevertTripAccounting = collect($dla)->where('employee_id', $e['employee_id'])->toArray();
                    foreach ($delevertTripAccounting as $k => $ac) {
                        $wh = explode(',', $ac['warehouse_export_ids']);
                        $whe = collect($warehouseExport)->whereIn('id', $wh)->toArray();
                        $code = [];
                        $contract_code = [];
                        foreach ($whe as $we) {
                            $code[] = $we['code'];
                            if ($we['contract_code'] ?? '') {
                                $contract_code[] = $we['contract_code'];
                            }
                        }
                        $delevertTripAccounting[$k]['warehouse_export_code'] = implode(', ', $code);
                        $delevertTripAccounting[$k]['contract_code'] = implode(', ', $contract_code);
                    }
                    $detailEmployee[$key]['detail'] = $delevertTripAccounting;
                }
                $item->sub = $detailEmployee;
            }
            $summary_total_freight =  $data ? collect($data)->sum('total_freight') : 0;
            $total = [
                'summary_total_freight' => $summary_total_freight,
            ];
            return (new DetailTransportByStaffExcel)
                ->forData($data, $total, $filter, $user)
                ->download('bao_cao_chi_phi_van_chuyen_theo_nhan_vien_kinh_doanh.xlsx');
        }
        $userIsBoss = $user->isRole('Tổng giám đốc');
        DetailTransportByStaffMailJob::dispatch($user, $request, $userIsBoss);
        $message = array(
            "message" => "Báo cáo chi phí vận chuyển theo nhân viên kinh doanh sẽ gửi về mail của bạn trong ít phút!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function quotationSuccessRate(Request $request)
    {
        $user = Auth::user();
        $show_select_company = $user->can('Xem báo cáo tỉ lệ thành công báo giá theo tổng công ty');
        $show_select_department = $user->hasAnyPermission([
            'Xem báo cáo tỉ lệ thành công báo giá theo tổng công ty',
            'Xem báo cáo tỉ lệ thành công báo giá theo công ty'
        ]);
        $show_select_part = $user->hasAnyPermission([
            'Xem báo cáo tỉ lệ thành công báo giá theo tổng công ty',
            'Xem báo cáo tỉ lệ thành công báo giá theo công ty',
            'Xem báo cáo tỉ lệ thành công báo giá theo phòng ban'
        ]);
        $show_select_employee = $user->hasAnyPermission([
            'Xem báo cáo tỉ lệ thành công báo giá theo tổng công ty',
            'Xem báo cáo tỉ lệ thành công báo giá theo công ty',
            'Xem báo cáo tỉ lệ thành công báo giá theo phòng ban',
            'Xem báo cáo tỉ lệ thành công báo giá theo bộ phận'
        ]);
        return view($this->view . '.quotationSuccessRate', compact([
            'show_select_company',
            'show_select_department',
            'show_select_part',
            'show_select_employee'
        ]));
    }

    /**
     * @param Request $request
     * xuất excel báo cáo tỉ lệ báo giá theo từng nhân viên
     */
    public function quotationSuccessRateExport(Request $request)
    {
        $summary = Employee::quotationSuccessRateByEmployeeTpm($request);

        return (new QuotationSuccessRateExcel())
            ->forData($summary->get())
            ->download('bao_cao_ti_le_thanh_cong_bao_gia.xlsx');
    }

    public function quotationSuccessRateSearchData(Request $request)
    {
        list($summary, $collections) = $this->getQuotationSuccessRate($request);

        return $this->responseSuccess([
            'data' => $collections,
            'summary' => $summary
        ]);
    }

    function getQuotationSuccessRate(Request $request)
    {
        $collections = collect([]);
        $summary = Employee::quotationSuccessRateSummary($request);
        $companies = Employee::quotationSuccessRateByCompany($request)->get();

        $index = 1;

        foreach ($companies as $company) {
            $company->text_bold = true;
            $company->number_order = intToNumberRoman($index);
            $company->department_ids = $request->departments;
            $company->part_ids = $request->get('parts', '');
            $company->employee_ids = $request->employees;
            $collections = $collections->add($company);

            $departments = Employee::quotationSuccessRateByDepartment($request, $company->company_id)->get();

            foreach ($departments as $key => $department) {
                $department->part_ids = $request->get('parts', '');
                $department->employee_ids = $request->employees;
                if (!empty($request->departments)) {
                    $number_order = "$index." . ($key + 1);
                    $department->text_bold_small = true;
                    $department->number_order = $number_order;
                    $department->company_id = $company->company_id;
                    $department->department_ids = [$department->department_id];
                    $collections = $collections->add($department);
                } else {
                    $number_order = ($key + 1);
                    $department->company_id = $company->company_id;
                    $department->department_ids = [$department->department_id];
                    $department->number_order = $key + 1;
                    $collections = $collections->add($department);
                }

                if ((!empty($request->companies) && !empty($request->departments)) || (!empty($request->parts))) {
                    $parts = Employee::quotationSuccessRateByPart($request, $department->department_id)->get();
                    if (!empty($request->parts)) {
                        $department->text_bold_small = true;
                        foreach ($parts as $k => $part) {
                            $department->part_ids = [$part->part_id];

                            $part->company_id = $company->company_id;
                            $part->department_ids = [$department->department_id];
                            $part->part_ids = [$part->part_id];
                            $part->employee_ids = $request->employees;
                            $part->number_order = "$number_order." . ($k + 1);
                            $collections = $collections->add($part);
                            $employees = Employee::quotationSuccessRateByEmployee($request, $department->department_id, $part->part_id)->get();
                            foreach ($employees as $i => $employee) {
                                $part->text_italic = true;
                                $employee->company_id = $company->company_id;
                                $employee->department_ids = [$department->department_id];
                                $employee->part_ids = [$part->part_id];
                                $employee->employee_ids = [$employee->employee_id];
                                $employee->number_order = $i + 1;
                            }
                            $collections = $collections->concat($employees);
                        }
                    } else {
                        if ($parts->count() == 1 && !$parts[0]->id) {
                            $employees = Employee::quotationSuccessRateByEmployee($request, $department->department_id)->get();
                            foreach ($employees as $i => $employee) {
                                $department->text_bold_small = true;
                                $employee->company_id = $company->company_id;
                                $employee->department_ids = [$department->department_id];
                                $employee->part_ids = null;
                                $employee->employee_ids = [$employee->employee_id];
                                $employee->number_order = $i + 1;
                            }
                            $collections = $collections->concat($employees);
                        } else {
                            foreach ($parts as $i => $part) {
                                $part->company_id = $company->company_id;
                                $part->department_ids = [$department->department_id];
                                $part->part_ids = $part->part_id ? [$part->part_id] : null;
                                $part->employee_ids = $request->employees;
                                $part->number_order = $i + 1;
                            }
                            $collections = $collections->concat($parts);
                        }
                    }
                }
            }
            $index++;
        }

        return array($summary, $collections);
    }


    public function quotationCount(Request $request)
    {
        $user = Auth::user();
        $show_select_company = $user->can('Xem báo cáo tổng hợp báo giá theo tổng công ty');
        $show_select_department = $user->hasAnyPermission([
            'Xem báo cáo tổng hợp báo giá theo tổng công ty',
            'Xem báo cáo tổng hợp báo giá theo công ty'
        ]);
        $show_select_part = $user->hasAnyPermission([
            'Xem báo cáo tổng hợp báo giá theo tổng công ty',
            'Xem báo cáo tổng hợp báo giá theo công ty',
            'Xem báo cáo tổng hợp báo giá theo phòng ban'
        ]);
        $show_select_employee = $user->hasAnyPermission([
            'Xem báo cáo tổng hợp báo giá theo tổng công ty',
            'Xem báo cáo tổng hợp báo giá theo công ty',
            'Xem báo cáo tổng hợp báo giá theo phòng ban',
            'Xem báo cáo tổng hợp báo giá theo bộ phận'
        ]);

        return view($this->view . '.quotationCount', compact([
            'show_select_company',
            'show_select_department',
            'show_select_part',
            'show_select_employee'
        ]));
    }

    public function quotationCountSearchData(Request $request)
    {
        list($summary, $collections) = $this->getQuotationCountOfCompany($request);

        return $this->responseSuccess([
            'data' => $collections,
            'summary' => $summary
        ]);
    }

    public function exportQuotationCount(Request $request)
    {
        list($summary, $collections) = $this->getQuotationCountOfCompany($request);

        return (new QuotationCountReport())
            ->forData($collections, $summary)
            ->download('tong_hop_bao_gia.xlsx');
    }

    public function printQuotationCount(Request $request)
    {
        $createdBy = Employee::query()->findOrFail(auth()->id());
        $data = [];
        $data['LOGO'] = isset($createdBy) ? $createdBy->info->company->logo : '';
        $data['NGUOI_LAP'] = isset($createdBy) ? $createdBy->full_name : '';
        $data['CHI_TIET'] = $this->getDataQuotationCountTable($request);
        $template = ReportTemplate::query()->findOrFail(ReportTemplate::IN_TONG_HOP_BAO_GIA);
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    private function getDataQuotationCountTable($request)
    {
        list($summary, $collections) = $this->getQuotationCountOfCompany($request);
        $data = '';
        foreach ($collections as $record) {
            if (isset($record['company']) && !isset($record['employee_name'])) {
                $title = $record['company'];
                $fontWeight = 'bold';
            } elseif (isset($record['department']) && !isset($record['employee_name'])) {
                $title = $record['department'];
                if (!empty($record['part_ids'])) {
                    $fontWeight = 'bold';
                } else {
                    $fontWeight = 'normal';
                }
            } elseif (isset($record['part']) && !isset($record['employee_name'])) {
                $title = $record['part'];
                $fontWeight = 'normal';
            } elseif (isset($record['employee_name'])) {
                $title = $record['employee_name'];
                $fontWeight = 'normal';
            } else {
                $title = '';
                $fontWeight = 'normal';
            }

            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center; font-weight: ' . $fontWeight . '">' . $record['number_order'] . '</td>';
            $data = $data . '<td style="font-weight: ' . $fontWeight . '">' . $title . '</td>';
            $data = $data . '<td style="text-align: right">' . number_format($record['quotation_qty']) . '</td>';
            $data = $data . '<td style="text-align: right">' . number_format($record['quotation_value']) . '</td>';
            $data = $data . '</tr>';

            $footer = ' <tr>
                <td colspan="2" style="text-align: center"><strong>Tổng cộng</strong></td>
                <td style="text-align: right">' . number_format($summary['quotation_qty']) . '</td>
                <td style="text-align: right">' . number_format($summary['quotation_value']) . '</td>
                    </tr>';

            $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 2px"><b>STT</b></td>
                <td style="text-align: center; width: 60px"><b>Tiêu đề</b></td>
                <td style="text-align: center; width: 15px"><b>SL báo giá</b></td>
                <td style="text-align: center;  width: 18px"" ><b>Giá trị báo giá</b></td>

            </tr>'
                . $data . $footer .
                '</tbody>
        </table>';
        }

        return $result;
    }

    private function getQuotationCountOfCompany($request)
    {
        $collections = collect([]);
        $summary = Employee::quotationCountSummary($request);
        $companies = Employee::quotationCountOfCompany($request)->get();
        $index = 1;

        foreach ($companies as $company) {
            $company->text_bold = true;
            $company->company_id = $company->id;
            $company->number_order = intToNumberRoman($index);
            $company->department_ids = $request->departments;
            $company->part_ids = $request->get('parts', '');
            $company->employee_ids = $request->employees;

            $collections = $collections->add($company);

            $departments = Employee::quotationCountOfDepartment($request, $company->id)->get();
            foreach ($departments as $key => $department) {
                $department->part_ids = $request->get('parts', '');
                $department->employee_ids = $request->employees;
                if (!empty($request->departments)) {
                    $number_order = "$index." . ($key + 1);
                    $department->text_bold_small = true;
                    $department->number_order = $number_order;
                    $department->company_id = $company->id;
                    $department->department_ids = [$department->id];
                    $collections = $collections->add($department);
                } else {
                    $number_order = ($key + 1);
                    $department->company_id = $company->id;
                    $department->department_ids = [$department->id];
                    $department->number_order = $key + 1;
                    $collections = $collections->add($department);
                }

                if ((!empty($request->companies) && !empty($request->departments)) || (!empty($request->parts))) {
                    $parts = Employee::quotationCountOfPart($request, $department->id)->get();
                    if (!empty($request->parts)) {
                        $department->text_bold_small = true;
                        foreach ($parts as $k => $part) {
                            $department->part_ids = [$part->id];

                            $part->company_id = $company->id;
                            $part->department_ids = [$department->id];
                            $part->part_ids = [$part->id];
                            $part->employee_ids = $request->employees;
                            $part->number_order = "$number_order." . ($k + 1);
                            $collections = $collections->add($part);
                            $employees = Employee::quotationCountOfEmployee($request, $department->id, $part->id)->get();
                            foreach ($employees as $i => $employee) {
                                $part->text_italic = true;
                                $employee->company_id = $company->id;
                                $employee->department_ids = [$department->id];
                                $employee->part_ids = [$part->id];
                                $employee->employee_ids = [$employee->employee_id];
                                $employee->number_order = $i + 1;
                            }
                            $collections = $collections->concat($employees);
                        }
                    } else {
                        if ($parts->count() == 1 && !$parts[0]->id) {
                            $employees = Employee::quotationCountOfEmployee($request, $department->id)->get();
                            foreach ($employees as $i => $employee) {
                                $department->text_bold_small = true;
                                $employee->company_id = $company->id;
                                $employee->department_ids = [$department->id];
                                $employee->part_ids = null;
                                $employee->employee_ids = [$employee->employee_id];
                                $employee->number_order = $i + 1;
                            }
                            $collections = $collections->concat($employees);
                        } else {
                            foreach ($parts as $i => $part) {
                                $part->company_id = $company->id;
                                $part->department_ids = [$department->id];
                                $part->part_ids = $part->id ? [$part->id] : null;
                                $part->employee_ids = $request->employees;
                                $part->number_order = $i + 1;
                            }
                            $collections = $collections->concat($parts);
                        }
                    }
                }
            }
            $index++;
        }

        return array($summary, $collections);
    }

    public function customerCareFrequency(Request $request)
    {
        return view($this->view . '.customer_care_frequency', compact([]));
    }

    public function customerCareFrequencySearchData(Request $request)
    {

        /** @var Config $config */
        $config = Config::query()->first();

        $month_following = $config->customer_is_following ?: 0;
        $month_taken_care = $config->customer_taken_care ?: 0;

        $month_following_begin = Carbon::now()->subMonth($month_following);
        $month_taken_care_begin = Carbon::now()->subMonth($month_taken_care);

        $data = Employee::customerCareFrequencySearchData($request, $month_following_begin, $month_taken_care_begin)
            ->paginate($request->per_page, '', 'page', $request->current_page);

        $total = Employee::summaryCustomerCareFrequency($request, $month_following_begin, $month_taken_care_begin);

        return successResponse("", $data, [
            'summary' => $total,
            'draw' => $request->draw
        ]);
    }

    public function marketAnalysisLocation(Request $request)
    {
        return view($this->view . '.marketAnalysisLocation', compact([]));
    }

    public function marketAnalysisLocationSearchData(Request $request)
    {
        $data = ProductExportDetail::marketAnalysisLocationSearchData($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);

        return successResponse("", $data, [
            'summary' => ProductExportDetail::marketAnalysisLocationSummary($request)->first(),
            'draw' => $request->draw
        ]);
    }

    public function marketAnalysisLocationDetail(Request $request)
    {
        $data = ProductExportDetail::marketAnalysisLocationDetail($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);

        return successResponse("", $data, [
            'draw' => $request->draw
        ]);
    }

    public function marketAnalysisProductGroup(Request $request)
    {
        return view($this->view . '.marketAnalysisProductGroup', compact([]));
    }

    public function marketAnalysisProductGroupSearchData(Request $request)
    {
        $data = ProductExportDetail::marketAnalysisProductGroupSearchData($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);

        return successResponse("", $data, [
            'summary' => ProductExportDetail::marketAnalysisProductGroupSummary($request)->first(),
            'draw' => $request->draw
        ]);
    }

    public function marketAnalysisProductGroupDetail(Request $request)
    {
        $data = ProductExportDetail::marketAnalysisProductGroupDetail($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);

        return successResponse("", $data, [
            'draw' => $request->draw
        ]);
    }

    public function contractAccounting()
    {
        return view($this->view . '.contract_accounting', compact([]));
    }

    // Hàm phân trang, search cho datatable
    public function contractAccountingSearchData(Request $request)
    {
        $contractAccountings = ContractAccounting::searchByFilter($request);
        return Datatables::of($contractAccountings)
            ->editColumn('contract_id', function ($record) {
                return $record->parent->code ?? null;
            })
            ->editColumn('customer', function ($record) {
                return $record->parent ? ($record->parent->customer->code . ' - ' . $record->parent->customer_name) : null;
            })
            ->editColumn('created_by_contract', function ($record) {
                return $record->parent->employee_create->info->fullname ?? null;
            })
            ->editColumn('approver_valid', function ($record) {
                return $record->parent->valid_approver->info->fullname ?? null;
            })
            ->editColumn('created_at', function ($record) {
                return Carbon::parse($record->created_at)->format("d/m/Y");
            })
            ->editColumn('cost_before_vat', function ($record) {
                return formatCurrency($record->cost_before_vat);
            })
            ->editColumn('net_price', function ($record) {
                return formatCurrency($record->net_price);
            })
            ->editColumn('total_price', function ($record) {
                return formatCurrency($record->total_price);
            })
            ->editColumn('customer_cost', function ($record) {
                return formatCurrency($record->customer_cost);
            })
            ->editColumn('market_development_tax', function ($record) {
                return formatCurrency($record->market_development_tax);
            })
            ->editColumn('gain_from_contract', function ($record) {
                return formatCurrency($record->gain_from_contract);
            })
            ->editColumn('sale_commission', function ($record) {
                return formatCurrency($record->sale_commission);
            })
            ->editColumn('employee_get', function ($record) {
                return formatCurrency($record->employee_get);
            })
            ->editColumn('commission_get', function ($record) {
                return formatCurrency($record->commission_get);
            })
            ->editColumn('risk_fund_amount', function ($record) {
                return formatCurrency($record->risk_fund_amount);
            })
            ->rawColumns([])
            ->make(true);
    }

    public function contractAccountingExport(Request $request)
    {
        $contractAccounting = ContractAccounting::searchByFilter($request)->get();
        if (count($contractAccounting) < 500) {
            return (new ContractAccountingReport)
                ->forData($contractAccounting)
                ->download('hach_toan.xlsx');
        } else {
            ContractAccountingJob::dispatch(Auth::user()->email, $contractAccounting);
            $message = array(
                "message" => "Danh sách hạch toán sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function summarySale(Request $request)
    {
        $type = $request->get('type');
        if ($type == 'all') {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của công ty'),
            ];
            if (!($permissions['is_all_company'] || $permissions['is_company'])) {
                return view('not_found');
            }
        } else {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của bộ phận')
            ];
        }
        $buyType = [
            [
                'id' => 1,
                'name' => 'Xuất bán hàng'
            ],
            [
                'id' => 2,
                'name' => 'Xuất khuyến mại'
            ],
        ];

        return view($this->view . '.summarySale', compact('type', 'permissions', 'buyType'));
    }

    public function summarySaleSearchData(Request $request)
    {
        $data = new Collection();

        // $product_units = ProductUnit::query()->with(['unit'])->select(['id', 'product_id', 'unit_id'])
        //     ->where('is_base', 1)->get()->pluck('unit.name', 'product_id');
        $type = $request->get('type');
        if ($type == 'all') {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của công ty'),
            ];
        } else {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của bộ phận')
            ];
        }

        $service = new SummarySaleReportService($permissions);
        $data = $service->getData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        // $collections = $service->render($paginate->getCollection(), $request);
        // $paginate->setCollection($collections);

        $result['data'] = $paginate;
        $result['total'] = [
            'real_qty' => $data->sum('real_qty'),
            'exported_qty' => $data->sum('exported_qty'),
            'returned_qty' => $data->sum('returned_qty'),
            'allocated_price_amount' => $data->sum('allocated_price_amount'),
            'net_price_amount' => $data->sum('net_price_amount'),
            'export_price_amount' => $data->sum('export_price_amount'),
            'diff' => $data->sum('diff'),
            'profit_loss' => $data->sum('profit_loss'),
        ];
        return $this->responseSuccess($result);

    }

    public function summarySalePrint(Request $request)
    {
        $data = new Collection();

        $product_units = ProductUnit::query()->with(['unit'])->select(['id', 'product_id', 'unit_id'])
            ->where('is_base', 1)->get()->pluck('unit.name', 'product_id');
        $type = $request->get('type');
        if ($type == 'all') {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của công ty'),
            ];
        } else {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của bộ phận')
            ];
        }

        $service = new SummarySaleReportService($permissions);
        $data = $service->getData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        $json['data'] = $paginate;
        $json['total'] = [
            'real_qty' => $data->sum('real_qty'),
            'exported_qty' => $data->sum('exported_qty'),
            'returned_qty' => $data->sum('returned_qty'),
            'allocated_price_amount' => $data->sum('allocated_price_amount'),
            'net_price_amount' => $data->sum('net_price_amount'),
            'export_price_amount' => $data->sum('export_price_amount'),
            'diff' => $data->sum('diff'),
            'profit_loss' => $data->sum('profit_loss'),
        ];

        $result['CHI_TIET'] = (new SummarySaleReportService())->getTablePrint($json, $type);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_BAN_HANG_THEO_MAT_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));

    }

    public function summarySaleExport(Request $request)
    {
        $data = new Collection();

        $product_units = ProductUnit::query()->with(['unit'])->select(['id', 'product_id', 'unit_id'])
            ->where('is_base', 1)->get()->pluck('unit.name', 'product_id');
        $type = $request->get('type');
        if ($type == 'all') {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của công ty'),
            ];
        } else {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của bộ phận')
            ];
        }

        $service = new SummarySaleReportService($permissions);
        $data = $service->getData($request);
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        $json['data'] = $paginate;
        $json['total'] = [
            'real_qty' => $data->sum('real_qty'),
            'exported_qty' => $data->sum('exported_qty'),
            'returned_qty' => $data->sum('returned_qty'),
            'allocated_price_amount' => $data->sum('allocated_price_amount'),
            'net_price_amount' => $data->sum('net_price_amount'),
            'export_price_amount' => $data->sum('export_price_amount'),
            'diff' => $data->sum('diff'),
            'profit_loss' => $data->sum('profit_loss'),
        ];
        $count = count($json['data']);

        if ($count < 2000) {
            $result['CHI_TIET'] = (new SummarySaleReportService())->getTable4Excel($json, $type);
            $result['HEADER'] = Auth::user()->info->company->header;
            if ($type == 'all') {
                $result['TITLE'] = 'Báo cáo tổng hợp bán hàng';
                $result['COLSPAN'] = 15;
                $result['WIDTH'] = 1890;
                return (new SummarySaleReportServiceExcel())
                ->forData($result, $count)
                ->download('bao_cao_tong_hop_ban_hang.xlsx');
            } else {
                $result['TITLE'] = 'Báo cáo bán hàng theo mặt hàng';
                $result['COLSPAN'] = 12;
                $result['WIDTH'] = 1530;
                return (new SummarySaleReportServiceExcel())
                    ->forData($result, $count)
                    ->download('bao_cao_ban_hang_theo_mat_hang.xlsx');
            }
        } else {
            $user = auth()->user();
            SummarySaleReportServiceJob::dispatch($user, $json, $type);
            if ($type == 'all') {
                $message = array(
                    "message" => "Báo cáo tổng hợp bán hàng sẽ được gửi về mail sau ít phút!",
                    "alert-type" => "success"
                );
            } else {
                $message = array(
                    "message" => "Báo cáo bán hàng theo mặt hàng sẽ được gửi về mail sau ít phút!",
                    "alert-type" => "success"
                );
            }

            return redirect()->back()->with($message);
        }


    }



    public function getReportSaleDetail(Request $request)
    {
        $data = new Collection();
        $type = $request->get('type');
        if ($type == 'all') {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo tổng hợp bán hàng của công ty'),
                'is_department' => false,
                'is_part' => false
            ];
        } else {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo bán hàng theo mặt hàng của bộ phận')
            ];
        }

        $service = new SummarySaleReportService($permissions);
        $data = $service->getData($request, 'detail');

        // $product_export_request_details = ProductExportRequestDetail::getProductExportRequestDetails($request, $permissions);
        // $this->renderDetails($data, $product_export_request_details);

        // $borrow_sell_request_products = BorrowSellRequestProduct::getBorrowSellRequestProducts($request, $permissions);
        // $this->renderDetails($data, $borrow_sell_request_products);

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $result['data'] = $paginate;

        return $this->responseSuccess($result);
    }

    public function renderDetails(&$data, $exportdetails)
    {
        foreach ($exportdetails as $export) {
            if (get_class($export) == ProductExportRequestDetail::class) {
                if ($export->parent->type == ProductExportRequest::XUAT_BAN_HD_HANG) {
                    $contract_code = $export->parent->service_contract->link ?? '';
                } else if ($export->parent->type == ProductExportRequest::XUAT_BAN_DU_AN) {
                    $contract_code = $export->parent->project_contract->link ?? '';
                } else {
                    $contract_code = $export->parent->contract->link ?? '';
                }
            } else {
                $contract_code = $export->parent->contractable->link ?? '';
            }
            $exported_qty = ProductExportRequestDetail::class == get_class($export) ? $export->exported_qty : $export->approved_qty;
            $real_qty = $exported_qty - $export->returned_qty;
            $export_price = ProductExportRequestDetail::class == get_class($export) ? ($exported_qty * $export->unit_coefficient) : $exported_qty;
            $customer_name = ProductExportRequestDetail::class == get_class($export) ? ($export->parent->customer->fullname ?? '') : ($export->parent->contractable->customer_name ?? '');
            $item = [
                'contract_code' => $contract_code,
                'customer_code' => $customer_name,
                'unit_name' => $export->unit_name,
                'exported_qty' => intval($exported_qty ?? 0),
                'returned_qty' => intval($export->returned_qty ?? 0),
                'real_qty' => intval($real_qty ?? 0),
                'allocated_price' => $export->allocated_price ?? 0,
                'allocated_price_amount' => ($export->allocated_price * $real_qty) ?? 0,
                'net_price' => $export->net_price,
                'net_price_amount' => ($export->net_price * $real_qty) ?? 0,
                'export_price' => $export_price,
                'export_price_amount' => ($export_price * $real_qty) ?? 0,
                'diff' => (($export->allocated_price * $real_qty) - ($export->net_price * $real_qty)) ?? 0,
                'profit_loss' => (($export->allocated_price * $real_qty) - ($export_price * $real_qty)) ?? 0,
            ];
            $data->push(collect($item));
        }
    }

    public function revenueContract()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của bộ phận'),
        ];

        return view($this->view . '.revenue_contract', compact('permissions'));
    }

    public function revenueContractSearchData(Request $request)
    {
        $reload = $request->get('reload', 'true');
        $minute_cache = 2;
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của bộ phận'),
        ];

        $revenue_contracts = AccountDetail::getRevenueContract($request, $permissions, 'contractable');
        $revenue_invoices = AccountDetail::getRevenueContract($request, $permissions, 'invoiceable');
        $revenue_bills = AccountDetail::getRevenueContract($request, $permissions, 'billable');

        if ($permissions['is_all_company'] || $permissions['is_company']) {
            $commission_contracts = AccountDetail::getCommissionContract($request, $permissions);
            $commission_invoices = AccountDetail::getCommissionContract($request, $permissions, 'invoiceable');
            $commission_bills = AccountDetail::getCommissionContract($request, $permissions, 'billable');
        } else {
            $commission_contract_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'contract_employee');
            $commission_invoice_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'invoice_employee');
            $commission_bill_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'bill_employee');
        }


        $support_accountings = SupportAccounting::getSupportAccounting();

        $settlement_contracts = SettlementContract::getDataForRender($request);

        if ($permissions['is_all_company'] || $permissions['is_company']) {
            $params = compact([
                'commission_contracts', 'commission_invoices', 'commission_bills'
            ]);
        } else {
            $params = compact([
                'commission_contract_employees', 'commission_invoice_employees', 'commission_bill_employees'
            ]);
        }
        $params1 = compact([
            'revenue_contracts',
            'revenue_invoices',
            'revenue_bills',
            'support_accountings',
            'settlement_contracts',
            'permissions',
            'request'
        ]);
        $params = array_merge($params, $params1);

        $summaries = Cache::get('summaries');
        if ($reload == 'true' || !$summaries) {
            $contracts = AccountDetail::getRevenueAdContract($request, $permissions);
            $invoices = AccountDetail::getRevenueAdRuleContract($request, $permissions, 'invoiceable');
            $bills = AccountDetail::getRevenueAdRuleContract($request, $permissions, 'billable');
            $summaries = $contracts->union($invoices)->union($bills)->get()->unique('key_group');
            Cache::put('summaries', $summaries, now()->addMinutes($minute_cache));
        }

        $service = new RevenueContractService($params);
        $total = Cache::get('revenue_contract_total');
        if ($reload == 'true' || !$total) {
            $total = $service->summary($request, $summaries);
            Cache::put('revenue_contract_total', $total, now()->addMinutes($minute_cache));
        }

        $dataPaginate = new LengthAwarePaginator($summaries->forPage($request->current_page, $request->per_page)->values(), $summaries->count(), $request->per_page, $request->current_page);;
        $data = $service->render($dataPaginate);
        $dataPaginate->setCollection($data);
        $result= [
            'data' => $dataPaginate ?? [],
            'total' => $total ?? []
        ];
        return $this->responseSuccess($result);
    }

    public function revenueContractValid()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của bộ phận'),
        ];

        return view($this->view . '.revenue_contract_valid', compact('permissions'));
    }

    public function revenueContractValidSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh thu hợp đồng hiệu lực của bộ phận'),
        ];
        $all_contract_valids = (new SearchContractService())->searchAllContractValid($request, $permissions);

        //tính tổng
        $summary_departments = [];
        $summary = [
            'qty' => 0,
            'total' => 0
        ];
        foreach ($all_contract_valids as $contract) {
            if (!isset($summary_departments[$contract->department_id])) {
                $summary_departments[$contract->department_id] = [
                    'index' => count($summary_departments) + 1,
                    'qty' => 1,
                    'total' => $contract->cost_before_vat,
                    'employees' => []
                ];
            } else {
                $summary_departments[$contract->department_id]['qty'] += 1;
                $summary_departments[$contract->department_id]['total'] += $contract->cost_before_vat;
            }

            $summary_employees = $summary_departments[$contract->department_id]['employees'];
            if (!isset($summary_employees[$contract->employee_id])) {
                $summary_employees[$contract->employee_id] = [
                    'index' => count($summary_employees) + 1,
                    'qty' => 1,
                    'total' => $contract->cost_before_vat,
                    'contracts' => []
                ];
            } else {
                $summary_employees[$contract->employee_id]['qty'] += 1;
                $summary_employees[$contract->employee_id]['total'] += $contract->cost_before_vat;
            }
            $summary_departments[$contract->department_id]['employees'] = $summary_employees;

            $summary_contracts = $summary_employees[$contract->employee_id]['contracts'];
            $key_contract = $contract->id.'-'.$contract->contractable_type;

            if (!isset($summary_contracts[$key_contract])) {
                $summary_contracts[$key_contract] = [
                    'index' => count($summary_contracts) + 1,
                    'key_contract' => $key_contract
                ];
            }
            $summary_departments[$contract->department_id]['employees'][$contract->employee_id]['contracts'] = $summary_contracts;

            $summary['qty'] += 1;
            $summary['total'] += $contract->cost_before_vat;
        }

        $paginate = new LengthAwarePaginator($all_contract_valids->forPage($request->current_page, $request->per_page)->values()->all(), $all_contract_valids->count(), $request->per_page, $request->current_page);
        $collection = $this->renderRevenueContractValid($paginate->getCollection(), $summary_departments);
        $paginate->setCollection($collection);
        $result = [
            'data' => $paginate,
            'total' => $summary
        ];
        return $this->responseSuccess($result);
    }

    public function renderRevenueContractValid($data, $summary_departments)
    {
        $departments = [];
        foreach ($data as $contract) {
            if (!isset($departments[$contract->department_id])) {
                $departments[$contract->department_id] = [
                    'index' => $summary_departments[$contract->department_id]['index'] ?? 0,
                    'department_id' => $contract->department_id,
                    'department_name' => $contract->department_name,
                    'qty' => $summary_departments[$contract->department_id]['qty'] ?? 0,
                    'total' => $summary_departments[$contract->department_id]['total'] ?? 0,
                    'employees' => []
                ];
            }

            $summary_employees = $summary_departments[$contract->department_id]['employees'];

            $employee = [
                'index' => $summary_employees[$contract->employee_id]['index'] ?? 0,
                'employee_id' => $contract->employee_id,
                'employee_code' => $contract->employee_code,
                'employee_name' => $contract->employee_name,
                'qty' => $summary_employees[$contract->employee_id]['qty'] ?? 0,
                'total' => $summary_employees[$contract->employee_id]['total'] ?? 0,
                'contracts' => []
            ];

            if (!isset($departments[$contract->department_id]['employees'][$contract->employee_id])) {
                $departments[$contract->department_id]['employees'][$contract->employee_id] = $employee;
            }

            if ($contract->contractable_type == 'contract') {
                $obj = Contract::query()->find($contract->id);
            } else if ($contract->contractable_type == 'service_contract') {
                $obj = ServiceContract::query()->find($contract->id);
            } else {
                $obj = FirmContract::query()->find($contract->id);
            }

            $summary_contracts = $summary_employees[$contract->employee_id]['contracts'];
            $key_contract = $contract->id.'-'.$contract->contractable_type;
            $item_contract = [
                'index' => $summary_contracts[$key_contract]['index'] ?? 0,
                'contract_id' => $contract->id,
                'contract_link' => $obj->link ?? null,
                'contract_code' => $contract->code,
                'cost_before_vat' => $contract->cost_before_vat,
                'customer_id' => $contract->customer_id,
                'customer_name' => $contract->customer_name,
                'customer_code' => $contract->customer_code,
            ];

            array_push($departments[$contract->department_id]['employees'][$contract->employee_id]['contracts'], $item_contract);


        }
        foreach ($departments as $key => $department) {
            $departments[$key]['employees'] = array_values($department['employees']);
        }
        return collect(array_values($departments));
    }

    public function bonusBusinessContract(Request $request)
    {
        $request_type = $request->request_type;
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo hợp đồng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo hợp đồng của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo hợp đồng của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo hợp đồng của bộ phận'),
        ];

        return view($this->view . '.bonus_business_contract', compact(['permissions', 'request_type']));
    }

    public function bonusBusinessContractSearchData(Request $request)
    {
        $request_type = $request->get('request_type') ?? 'not_rule_contract';
        $string_511 = AccountDetail::getAccountChild(511);
        $string_521 = AccountDetail::getAccountChild(521);

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo hợp đồng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo hợp đồng của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo hợp đồng của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo hợp đồng của bộ phận'),
        ];
        $param_arr = compact([
            'string_511', 'string_521'
        ]);

        /** @var ReportService $service */
        $service = app(ReportService::class);
        $total_revenue_contract = 0;
        $total_revenue = [
            'revenue_real_export' => 0,
            'revenue_real_income' => 0
        ];
        $dataAdBonusByContract = AccountDetail::getDataAdBonusByContract($request, $permissions, 'collection');
        if ($request_type != 'rule_contract') {
            $request->request_type = $request_type;
            $dataRevenueByContract = AccountDetail::getRevenueContract($request, $permissions);

            // data paginate
            $collections = AccountDetail::getDataAdBonusByContractEmployee($request, $permissions, 'collection');

            // tính tổng
            foreach ($collections as $data_ad_contract) {
                $contract = $data_ad_contract->contractable;
                $key_contract = $data_ad_contract->key_group;
                $total_revenue_contract += $data_ad_contract->contractable->cost_before_vat;
                $data_revenue_contract = $dataRevenueByContract[$key_contract] ?? null;
                $total_revenue['revenue_real_export'] += $data_revenue_contract['revenue_contract'] ?? 0;
                $is_settlement = false;
                if (get_class($contract) == Contract::class && $contract->status == Contract::DA_QUYET_TOAN) {
                    $is_settlement = true;
                } else if (get_class($contract) == ServiceContract::class && $contract->status == ServiceContract::DA_QUYET_TOAN) {
                    $is_settlement = true;
                } else if (get_class($contract) == FirmContract::class && $contract->status == FirmContract::DA_QUYET_TOAN) {
                    $is_settlement = true;
                }
                if ($is_settlement) {
                    $total_revenue['revenue_real_income'] += $data_revenue_contract['actual_sale'] ?? 0;
                }
            }

            $paginateData = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

            $data_ads = $paginateData->getCollection();
            $params = compact(['dataAdBonusByContract', 'dataRevenueByContract']);
            $collection = $service->renderDataBonusBusiness($data_ads, $params);
        } else {
            $request->request_type = $request_type;
            $dataAdBonusByBillEmployee = AccountDetail::getDataAdBonusByBillEmployee($request, $permissions, 'collection');
            $dataAdBonusByInvoiceEmployee = AccountDetail::getDataAdBonusByInvoiceEmployee($request, $permissions, 'collection');
            $dataAdBonusByInvoice = AccountDetail::getDataAdBonusByInvoice($request, $permissions, 'collection');
            $dataAdBonusByBill = AccountDetail::getDataAdBonusByBill($request, $permissions, 'collection');
            $dataAdRevenueByInvoice = AccountDetail::getRevenueContract($request, $permissions, 'invoice_employee_revenue');
            $dataAdRevenueByBill = AccountDetail::getRevenueContract($request, $permissions, 'bill_employee_revenue');
            if ($request->reload == 'true') {
                $dataAdBonusByInvoiceEmployeeAll = AccountDetail::getDataAdBonusByInvoiceEmployeeAll($request, $permissions, 'collection');
                $distinctData = $dataAdBonusByInvoiceEmployeeAll->unique('key_group');
                Cache::put('distinctData', $distinctData, 3600);
            } else {
                $distinctData = Cache::get('distinctData');
            }

            $invoices = [];
            foreach ($dataAdBonusByInvoiceEmployee as $data_ad_invoice) {
                $invoices[] = $data_ad_invoice->key_group;
                $total_revenue_contract += $data_ad_invoice->invoiceable->sum_amount_after_extra;
                $data_revenue_invoice = $dataAdRevenueByInvoice[$data_ad_invoice->key_group] ?? null;
                $data_revenue_bill = $dataAdRevenueByBill[$data_ad_invoice->key_group] ?? null;
                $total_revenue['revenue_real_export'] += ($data_revenue_invoice['revenue_contract'] ?? 0) + ($data_revenue_bill['revenue_contract'] ?? 0);
                if ($data_ad_invoice->invoiceable->status == 13) {
                    $total_revenue['revenue_real_income'] += ($data_revenue_invoice['actual_sale'] ?? 0) + ($data_revenue_bill['actual_sale'] ?? 0);
                }
            }
            foreach ($dataAdBonusByBillEmployee as $data_ad_bill) {
                if (in_array($data_ad_bill->key_group, $invoices)) {
                    continue;
                }
                $total_revenue_contract += $data_ad_bill->billable->sum_amount_after_extra;
                $data_revenue_invoice = $dataAdRevenueByInvoice[$data_ad_bill->key_group] ?? null;
                $data_revenue_bill = $dataAdRevenueByBill[$data_ad_bill->key_group] ?? null;
                $total_revenue['revenue_real_export'] += ($data_revenue_invoice['revenue_contract'] ?? 0) + ($data_revenue_bill['revenue_contract'] ?? 0);
                if ($data_ad_bill->billable->status == 13) {
                    $total_revenue['revenue_real_income'] += ($data_revenue_invoice['actual_sale'] ?? 0) + ($data_revenue_bill['actual_sale'] ?? 0);
                }
            }

            $paginateData = new LengthAwarePaginator($distinctData->forPage($request->current_page, $request->per_page)->values()->all(), $distinctData->count(), $request->per_page, $request->current_page);
            $data_ads = $paginateData->getCollection();
            $params = compact([
                'dataAdBonusByContract',
                'dataAdBonusByInvoice',
                'dataAdBonusByBill',
                'dataAdBonusByBillEmployee',
                'dataAdBonusByInvoiceEmployee',
                'dataAdRevenueByInvoice',
                'dataAdRevenueByBill'
            ]);
            $collection = $service->renderDataBonusBusinessRuleContract($data_ads, $params);

        }
        $paginateData->setCollection($collection);
        $data = [
            'data' => $paginateData,
            'total' => AccountDetail::getSummaryBonusBusinessReport($request, $permissions),
            'total_revenue' => $total_revenue,
            'total_revenue_contract' => $total_revenue_contract
        ];
        return $this->responseSuccess($data);
    }

    public function bonusBusinessDepartment()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của bộ phận'),
        ];

        return view($this->view . '.bonus_business_department', compact('permissions'));
    }

    // 5/7
    public function bonusBusinessEmployee()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi phí bán hàng theo nhân viên của bộ phận'),
        ];

        return view($this->view . '.bonus_business_employee', compact('permissions'));
    }

    public function bonusBusinessEmployeeSearchData(Request $request)
    {
        $data = BonusBusinessEmployeeReportService::bonusBusinessEmployeeSearchData($request);
        return $this->responseSuccess($data);
    }

    public function bonusBusinessEmployeePrint(Request $request)
    {
        $data = BonusBusinessEmployeeReportService::bonusBusinessEmployeeSearchData($request);
        $result['CHI_TIET'] = BonusBusinessEmployeeReportService::printListData($data);
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $result['TU_NGAY'] = $request->date_from;
        $result['DEN_NGAY'] = $request->date_to;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUONG_THEO_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function bonusBusinessEmployeeExport(Request $request)
    {
        $data = BonusBusinessEmployeeReportService::bonusBusinessEmployeeSearchData($request);
        $result['CHI_TIET'] = BonusBusinessEmployeeReportService::printListData($data);
        $result['TITLE'] = 'Báo cáo thưởng theo nhân viên';
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TU_NGAY'] = $request->date_from;
        $result['DEN_NGAY'] = $request->date_to;
        $result['COLSPAN'] = 6;

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('bao_cao_thuong_theo_nhan_vien.xlsx');
    }

    public function bonusContractReport()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thưởng theo hợp đồng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thưởng theo hợp đồng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thưởng theo hợp đồng theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thưởng theo hợp đồng theo bộ phận'),
        ];

        return view($this->view . '.bonus_contract_report', compact('permissions'));
    }

    public function bonusContractReportSearchData(Request $request)
    {
        $data = BonusBusinessContractReportService::bonusContractReportSearchData($request);
        return $this->responseSuccess($data);
    }

    public function bonusContractReportPrint(Request $request)
    {
        $data = BonusBusinessContractReportService::bonusContractReportSearchData($request);
        $result['CHI_TIET'] = BonusBusinessContractReportService::printListData($data, 'print');
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUONG_THEO_HOP_DONG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function bonusContractReportExport(Request $request)
    {
        $data = BonusBusinessContractReportService::bonusContractReportSearchData($request);

        $result['CHI_TIET'] = BonusBusinessContractReportService::printListData($data, 'export');
        $result['TITLE'] = 'Báo cáo thưởng theo hợp đồng';
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['COLSPAN'] = 10;
        $result['COUNT_ROW'] = $data['data']->reduce(function($acc, $cur){
            return $acc + count($cur['employee_dt']);
        }, 0) + count($data['data']);

        return (new BonusBusinessContractReportServiceExport())
            ->forData($result)
            ->download('bao_cao_thuong_theo_hop_dong.xlsx');
    }

    public function saleProduct()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - bộ phận'),
        ];
        $provinces = Province::query()->where('status', 1)->get();
        $reportTypes = Constant::REPORT_PRODUCT_TYPES;
        $reportTypeDetails = Constant::REPORT_PRODUCT_TYPE_DETAIL;
        return view($this->view . '.summary_compare_sale.sale_product_report', compact('permissions', 'provinces', 'reportTypes', 'reportTypeDetails'));
    }

    public function saleProductSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - bộ phận'),
        ];

        $service = new SaleProductReportService();
        // Get group
        $datas = $service->getDataReport($request, $permissions);
        $total = [
            'qty' => $datas->sum('qty') ?? 0,
            'amount' => $datas->sum('amount') ?? 0,
            'export_qty' => $datas->sum('export_qty') ?? 0,
            'export_amount' => $datas->sum('export_amount') ?? 0,
            'import_qty' => $datas->sum('import_qty') ?? 0,
            'import_amount' => $datas->sum('import_amount') ?? 0,
        ];
        $paginate = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), $request);
        $paginate->setCollection($collection);
        $result = [
            'draw' => $request->draw,
            'total' => $total,
            'type_details' => $request->report_type_detail
        ];
        $result['data'] = $paginate;

        return $this->responseSuccess($result);
    }

    public function saleProductPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - bộ phận'),
        ];

        $service = new SaleProductReportService();
        // Get group
        $datas = $service->getDataReport($request, $permissions);
        $total = [
            'qty' => $datas->sum('qty') ?? 0,
            'amount' => $datas->sum('amount') ?? 0,
            'export_qty' => $datas->sum('export_qty') ?? 0,
            'export_amount' => $datas->sum('export_amount') ?? 0,
            'import_qty' => $datas->sum('import_qty') ?? 0,
            'import_amount' => $datas->sum('import_amount') ?? 0,
        ];
        $paginate = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), $request);
        $paginate->setCollection($collection);
        $data = [
            'draw' => $request->draw,
            'total' => $total,
            'type_details' => $request->report_type_detail
        ];
        $data['data'] = $paginate;

        $result['CHI_TIET'] = (new SaleProductReportService())->getTable($data, $request->report_type_detail);
        $result['TU_NGAY'] = Carbon::parse($request->from_date)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->to_date)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_BAN_HANG_THEO_HANG_HOA)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }
    public function saleProductExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo bán hàng theo hàng hóa - bộ phận'),
        ];

        $service = new SaleProductReportService();
        // Get group
        $datas = $service->getDataReport($request, $permissions);
        $total = [
            'qty' => $datas->sum('qty') ?? 0,
            'amount' => $datas->sum('amount') ?? 0,
            'export_qty' => $datas->sum('export_qty') ?? 0,
            'export_amount' => $datas->sum('export_amount') ?? 0,
            'import_qty' => $datas->sum('import_qty') ?? 0,
            'import_amount' => $datas->sum('import_amount') ?? 0,
        ];
        $paginate = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), $request);
        $paginate->setCollection($collection);
        $data = [
            'draw' => $request->draw,
            'total' => $total,
            'type_details' => $request->report_type_detail
        ];
        $data['data'] = $paginate;

        $result['CHI_TIET'] = (new SaleProductReportService())->getTable($data, $request->report_type_detail);
        $result['TU_NGAY'] = Carbon::parse($request->from_date)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->to_date)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;

        return (new SaleProductReportServiceExcel())
            ->forData($result)
            ->download('bao_cao_ban_hang_theo_hang_hoa.xlsx');
    }

    public function marketCommodity()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo bộ phận'),
        ];
        $provinces = Province::query()->where('status', 1)->get();
        $reportTypes = Constant::REPORT_TYPES;
        $reportTypeDetails = Constant::REPORT_TYPE_DETAIL;
        return view($this->view . '.commodity.commodity_report', compact('permissions', 'provinces', 'reportTypes', 'reportTypeDetails'));
    }

    public function marketCommoditySearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo bộ phận'),
        ];

        $type_details = $request->report_type_detail;
        switch ($type_details) {
            case 1:
                $service = new MarketCommodityReportService();
                // Get group
                $datas = $service->getDataReport($request, $permissions);
                $total = [
                    'customer_number' => $datas->sum('customer_number') ?? 0,
                    'quotation_price' => $datas->sum('quotation_price') ?? 0,
                    'quotation_quantity' => $datas->sum('quotation_quantity') ?? 0,
                ];
                $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
                break;
            case 2:
                $service = new MarketCommodityMarketReportService();
                // Get group
                $datas = $service->getDataReport($request, $permissions);
                $total = [
                    'customer_number' => $datas->sum('customer_number') ?? 0,
                    'quotation_price' => $datas->sum('quotation_price') ?? 0,
                    'quotation_quantity' => $datas->sum('quotation_quantity') ?? 0,
                ];
                $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
                break;
            case 3:
                $service = new MarketCommodityGroupReportService();
                // Get group
                $datas = $service->getDataReport($request, $permissions);
                $total = [
                    'customer_number' => $datas->sum('customer_number') ?? 0,
                    'quotation_price' => $datas->sum('quotation_price') ?? 0,
                    'quotation_quantity' => $datas->sum('quotation_quantity') ?? 0,
                ];
                $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
                break;
        }

        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'type_details' => $type_details
        ];
        return $this->responseSuccess($json);
    }

    public function marketPlanDepartment()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $now_year = Carbon::now()->format('Y');
        $months = Company::getMonths();
        return view($this->view . '.market_plan.plan_department', compact('permissions', 'years', 'months', 'now_year'));
    }

    public function marketPlanDepartmentSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
            $datas = PlanDepartmentReportService::getPlanDepartmentReportSearchData($request);
        } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
            $datas = PlanDepartmentReportService::getPlanDepartmentPermissionReportSearchData($request);
        } else {
            $datas = PlanDepartmentReportService::getPlanEmployeePermissionReportSearchData($request);
        }
        $total = [
            'total_number_employee' => (int) $datas->sum('total_number_employee') ?? 0,
            'number_employee_new' => (int) $datas->sum('number_employee_new') ?? 0,
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'number_province' => (int) $datas->sum('number_province') ?? 0,
            'number_customer_common' => (int) $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => (int) $datas->sum('number_customer_new') ?? 0,
            'number_customer_following' => (int) $datas->sum('number_customer_following') ?? 0,
            'total_number_customer' => (int) $datas->sum('total_number_customer') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_number_employee' =>  (int) $datas->sum('e_total_number_employee') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
            'e_number_employee_new' => (int) $datas->sum('e_number_employee_new') ?? 0,
            'e_number_customer_following' => (int) $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_new' => (int) $datas->sum('e_number_customer_new') ?? 0,
            'e_number_customer_common' => (int) $datas->sum('e_number_customer_common') ?? 0,
            'e_total_number_customer' => (int) $datas->sum('e_total_number_customer') ?? 0,
            'e_number_province' => (int) $datas->sum('e_number_province') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        $per_number_employee_new = ($total['number_employee_new']) ? ($total['e_number_employee_new'] / $total['number_employee_new']) * 100 : 0;
        $total['per_number_employee_new'] = $per_number_employee_new == (int) $per_number_employee_new ? sprintf('%d', $per_number_employee_new) : sprintf('%.2f', $per_number_employee_new);
        $per_total_number_employee = ($total['total_number_employee']) ? ($total['e_total_number_employee'] / $total['total_number_employee']) * 100 : 0;
        $total['per_total_number_employee'] = $per_total_number_employee == (int) $per_total_number_employee ? sprintf('%d', $per_total_number_employee) : sprintf('%.2f', $per_total_number_employee);
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
        $per_number_province = ($total['number_province']) ? ($total['e_number_province'] / $total['number_province']) * 100 : 0;
        $total['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        return $this->responseSuccess($json);
    }

    public function marketPlanDepartmentPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
            $datas = PlanDepartmentReportService::getPlanDepartmentReportSearchData($request);
        } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
            $datas = PlanDepartmentReportService::getPlanDepartmentPermissionReportSearchData($request);
        } else {
            $datas = PlanDepartmentReportService::getPlanEmployeePermissionReportSearchData($request);
        }
        $total = [
            'total_number_employee' => $datas->sum('total_number_employee') ?? 0,
            'number_employee_new' => $datas->sum('number_employee_new') ?? 0,
            'product_order_quantity' => $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => $datas->sum('total_order_quantity_value') ?? 0,
            'number_province' => $datas->sum('number_province') ?? 0,
            'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => $datas->sum('number_customer_new') ?? 0,
            'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
            'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
            'e_product_order_quantity_value' => $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_number_employee' => $datas->sum('e_total_number_employee') ?? 0,
            'e_total_order_quantity' => $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => $datas->sum('e_total_order_quantity_value') ?? 0,
            'e_number_employee_new' => $datas->sum('e_number_employee_new') ?? 0,
            'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,
            'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
            'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
            'e_number_province' => $datas->sum('e_number_province') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        $per_number_employee_new = ($total['number_employee_new']) ? ($total['e_number_employee_new'] / $total['number_employee_new']) * 100 : 0;
        $total['per_number_employee_new'] = $per_number_employee_new == (int) $per_number_employee_new ? sprintf('%d', $per_number_employee_new) : sprintf('%.2f', $per_number_employee_new);
        $per_total_number_employee = ($total['total_number_employee']) ? ($total['e_total_number_employee'] / $total['total_number_employee']) * 100 : 0;
        $total['per_total_number_employee'] = $per_total_number_employee == (int) $per_total_number_employee ? sprintf('%d', $per_total_number_employee) : sprintf('%.2f', $per_total_number_employee);
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
        $per_number_province = ($total['number_province']) ? ($total['e_number_province'] / $total['number_province']) * 100 : 0;
        $total['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];

        $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanDepartment($json, $permissions, $request);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_PHAT_TRIEN_THI_TRUONG_THEO_NHAN_VIEN_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketPlanDepartmentExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
            $datas = PlanDepartmentReportService::getPlanDepartmentReportSearchData($request);
        } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
            $datas = PlanDepartmentReportService::getPlanDepartmentPermissionReportSearchData($request);
        } else {
            $datas = PlanDepartmentReportService::getPlanEmployeePermissionReportSearchData($request);
        }
        $total = [
            'total_number_employee' => $datas->sum('total_number_employee') ?? 0,
            'number_employee_new' => $datas->sum('number_employee_new') ?? 0,
            'product_order_quantity' => $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => $datas->sum('total_order_quantity_value') ?? 0,
            'number_province' => $datas->sum('number_province') ?? 0,
            'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => $datas->sum('number_customer_new') ?? 0,
            'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
            'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
            'e_product_order_quantity_value' => $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_number_employee' => $datas->sum('e_total_number_employee') ?? 0,
            'e_total_order_quantity' => $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => $datas->sum('e_total_order_quantity_value') ?? 0,
            'e_number_employee_new' => $datas->sum('e_number_employee_new') ?? 0,
            'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,
            'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
            'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
            'e_number_province' => $datas->sum('e_number_province') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        $per_number_employee_new = ($total['number_employee_new']) ? ($total['e_number_employee_new'] / $total['number_employee_new']) * 100 : 0;
        $total['per_number_employee_new'] = $per_number_employee_new == (int) $per_number_employee_new ? sprintf('%d', $per_number_employee_new) : sprintf('%.2f', $per_number_employee_new);
        $per_total_number_employee = ($total['total_number_employee']) ? ($total['e_total_number_employee'] / $total['total_number_employee']) * 100 : 0;
        $total['per_total_number_employee'] = $per_total_number_employee == (int) $per_total_number_employee ? sprintf('%d', $per_total_number_employee) : sprintf('%.2f', $per_total_number_employee);
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
        $per_number_province = ($total['number_province']) ? ($total['e_number_province'] / $total['number_province']) * 100 : 0;
        $total['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];

        $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanDepartment($json, $permissions, $request);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên, phòng ban';
        $result['COLSPAN'] = 16;

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_thuc_hien_ke_hoach_phat_trien_thi_truong_theo_nhan_vien_phong_ban.xlsx');
    }

    public function setRequestSession(Request $request) {
        $requestData = $request->all();
        $session = session()->get('request', []);
        session()->put('request', $requestData);
        return $this->responseSuccess(['data'=>$session]);
    }

    public function marketPlanDepartmentPrintDetail()
    {
        $collection = session()->get('request');
        $request = new Request($collection);
        if ($request->type_print == 'quotation') {
            $json = $this->searchQuantityQuotations($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanQuotationDetail($json);
            $result['TEMPLATE_NAME'] = 'DANH SÁCH BÁO GIÁ';
        }
        if ($request->type_print == 'province') {
            $json = $this->searchQuantityProvinces($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanProvinceDetail($json);
            $result['TEMPLATE_NAME'] = 'CHI TIẾT THỊ TRƯỜNG';
        }
        if ($request->type_print == 'customer') {
            $json = $this->searchQuantityCustomers($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanCustomerDetail($json);
            $result['TEMPLATE_NAME'] = 'CHI TIẾT KHÁCH HÀNG';
        }
        if ($request->type_print == 'employee') {
            $json = $this->searchQuantityEmployees($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanEmployeeDetail($json);
            $result['TEMPLATE_NAME'] = 'CHI TIẾT NHÂN VIÊN';
        }
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::IN_CHI_TIET_POPUP_BAO_CAO_THI_TRUONG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function marketPlanDepartmentExportDetail(Request $request)
    {
        $collection = session()->get('request');
        $request = new Request($collection);
        $result['HEADER'] = Auth::user()->info->company->header;
        if ($request->type_print == 'quotation') {
            $json = $this->searchQuantityQuotations($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanQuotationDetail($json);
            $result['TITLE'] = 'DANH SÁCH BÁO GIÁ';
            $result['COLSPAN'] = 6;
            $result['WIDTH'] = 960;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('danh_sach_bao_gia.xlsx');
        }
        if ($request->type_print == 'province') {
            $json = $this->searchQuantityProvinces($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanProvinceDetail($json);
            $result['TITLE'] = 'CHI TIẾT THI TRƯỜNG';
            $result['COLSPAN'] = 2;
            $result['WIDTH'] = 520;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('chi_tiet_thi_truong.xlsx');
        }
        if ($request->type_print == 'customer') {
            $json = $this->searchQuantityCustomers($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanCustomerDetail($json);
            $result['TITLE'] = 'CHI TIẾT KHÁCH HÀNG';
            $result['COLSPAN'] = 4;
            $result['WIDTH'] = 720;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('chi_tiet_khach_hang.xlsx');
        }
        if ($request->type_print == 'employee') {
            $json = $this->searchQuantityEmployees($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanEmployeeDetail($json);
            $result['TITLE'] = 'CHI TIẾT NHÂN VIÊN';
            $result['COLSPAN'] = 2;
            $result['WIDTH'] = 520;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('chi_tiet_nhan_vien.xlsx');
        }
    }

    public function marketPlanAreaDepartment()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $now_year = Carbon::now()->format('Y');
        $provinces = Province::query()->where('status', 1)->get();
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        return view($this->view . '.market_area_plan.plan_department', compact('permissions', 'years', 'months', 'provinces', 'now_year'));
    }

    public function marketPlanAreaDepartmentSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
            $dataAry = PlanDepartmentProvinceReportService::getPlanDepartmentReportSearchData($request);
        } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
            $dataAry = PlanDepartmentProvinceReportService::getPlanDepartmentPermissionReportSearchData($request);
        } else {
            $dataAry = PlanDepartmentProvinceReportService::getPlanEmployeePermissionReportSearchData($request);
        }
        $datas = collect($dataAry);
        $total = [
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'number_customer_common' => (int) $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => (int) $datas->sum('number_customer_new') ?? 0,
            'number_customer_following' => (int) $datas->sum('number_customer_following') ?? 0,
            'total_number_customer' => (int) $datas->sum('total_number_customer') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
            'e_number_customer_following' => (int) $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_new' => (int) $datas->sum('e_number_customer_new') ?? 0,
            'e_number_customer_common' => (int) $datas->sum('e_number_customer_common') ?? 0,
            'e_total_number_customer' => (int) $datas->sum('e_total_number_customer') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        return $this->responseSuccess($json);
    }

    public function marketPlanAreaDepartmentPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
            $dataAry = PlanDepartmentProvinceReportService::getPlanDepartmentReportSearchData($request);
        } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
            $dataAry = PlanDepartmentProvinceReportService::getPlanDepartmentPermissionReportSearchData($request);
        } else {
            $dataAry = PlanDepartmentProvinceReportService::getPlanEmployeePermissionReportSearchData($request);
        }
        $datas = collect($dataAry);
        $total = [
            'product_order_quantity' => $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => $datas->sum('total_order_quantity_value') ?? 0,
            'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => $datas->sum('number_customer_new') ?? 0,
            'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
            'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
            'e_product_order_quantity_value' => $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => $datas->sum('e_total_order_quantity_value') ?? 0,
            'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,
            'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
            'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = PlanDepartmentProvinceReportService::printMarketPlanDepartment($json, $request);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_PHAT_TRIEN_THI_TRUONG_TUNG_KHU_VUC_THEO_NHAN_VIEN_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketPlanAreaDepartmentExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
            $dataAry = PlanDepartmentProvinceReportService::getPlanDepartmentReportSearchData($request);
        } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
            $dataAry = PlanDepartmentProvinceReportService::getPlanDepartmentPermissionReportSearchData($request);
        } else {
            $dataAry = PlanDepartmentProvinceReportService::getPlanEmployeePermissionReportSearchData($request);
        }
        $datas = collect($dataAry);
        $total = [
            'product_order_quantity' => $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => $datas->sum('total_order_quantity_value') ?? 0,
            'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => $datas->sum('number_customer_new') ?? 0,
            'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
            'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
            'e_product_order_quantity_value' => $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => $datas->sum('e_total_order_quantity_value') ?? 0,
            'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,
            'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
            'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = PlanDepartmentProvinceReportService::printMarketPlanDepartment($json, $request);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo thực hiện kế hoạch PTTT từng khu vực chi tiết theo nhân viên, phòng ban';
        $result['COLSPAN'] = 13;

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_thuc_hien_ke_hoach_phat_trien_thi_truong_tung_khu_vuc_theo_nhan_vien_phong_ban.xlsx');
    }

    // Báo cáo thực hiện kế hoạch thị trường từng khu vực chi tiết theo thời gian
    public function marketPlanAreaMonth()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $now_year = Carbon::now()->format('Y');
        $provinces = Province::query()->where('status', 1)->get();
        return view($this->view . '.market_area_month_plan.plan_month', compact('permissions', 'years', 'months', 'provinces', 'now_year'));
    }

    public function marketPlanAreaMonthSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
            $dataAry = PlanProvinceMonthReportService::getPlanProvinceMonthReportSearchData($request);
        } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
            $dataAry = PlanProvinceMonthReportService::getPlanProvincePermissionMonthReportSearchData($request);
        } else {
            $dataAry = PlanProvinceMonthReportService::getPlanEmployeeProvincePermissionReportSearchData($request);
        }
        $datas = collect($dataAry);
        $total = [
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'number_customer_common' => (int) $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => (int) $datas->sum('number_customer_new') ?? 0,
            'number_customer_following' => (int) $datas->sum('number_customer_following') ?? 0,
            'total_number_customer' => (int) $datas->sum('total_number_customer') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
            'e_number_customer_following' => (int) $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_new' => (int) $datas->sum('e_number_customer_new') ?? 0,
            'e_number_customer_common' => (int) $datas->sum('e_number_customer_common') ?? 0,
            'e_total_number_customer' => (int) $datas->sum('e_total_number_customer') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];

        return $this->responseSuccess($json);
    }

    public function marketPlanAreaMonthPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
            $dataAry = PlanProvinceMonthReportService::getPlanProvinceMonthReportSearchData($request);
        } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
            $dataAry = PlanProvinceMonthReportService::getPlanProvincePermissionMonthReportSearchData($request);
        } else {
            $dataAry = PlanProvinceMonthReportService::getPlanEmployeeProvincePermissionReportSearchData($request);
        }
        $datas = collect($dataAry);
        $total = [
            'product_order_quantity' => $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => $datas->sum('total_order_quantity_value') ?? 0,
            'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => $datas->sum('number_customer_new') ?? 0,
            'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
            'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
            'e_product_order_quantity_value' => $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => $datas->sum('e_total_order_quantity_value') ?? 0,
            'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,
            'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
            'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];

        $result['CHI_TIET'] = PlanProvinceMonthReportService::printMarketPlanDepartment($json, $request);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_PHAT_TRIEN_THI_TRUONG_TUNG_KHU_VUC_THEO_THOI_GIAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketPlanAreaMonthExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
            $dataAry = PlanProvinceMonthReportService::getPlanProvinceMonthReportSearchData($request);
        } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
            $dataAry = PlanProvinceMonthReportService::getPlanProvincePermissionMonthReportSearchData($request);
        } else {
            $dataAry = PlanProvinceMonthReportService::getPlanEmployeeProvincePermissionReportSearchData($request);
        }
        $datas = collect($dataAry);
        $total = [
            'product_order_quantity' => $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => $datas->sum('total_order_quantity_value') ?? 0,
            'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => $datas->sum('number_customer_new') ?? 0,
            'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
            'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
            'e_product_order_quantity_value' => $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => $datas->sum('e_total_order_quantity_value') ?? 0,
            'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,
            'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
            'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = PlanProvinceMonthReportService::printMarketPlanDepartment($json, $request);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo thực hiện kế hoạch phát triển thị trường từng khu vực chi tiết theo thời gian';
        $result['COLSPAN'] = 13;

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_thuc_hien_ke_hoach_phat_trien_thi_truong_tung_khu_vuc_theo_thoi_gian.xlsx');
    }

    public function marketPlanGroupCustomers()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $provinces = Province::query()->where('status', 1)->get();
        $now_year = Carbon::now()->format('Y');
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        return view($this->view . '.market_plan_group_customer.plan_department', compact('permissions', 'years', 'months', 'provinces', 'customer_groups', 'now_year'));
    }

    public function marketPlanGroupCustomersSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban')) {
            $datas = PlanGroupCustomerReportService::getPlanDepartmentReportSearchData($request);
        } else {
            $datas = PlanGroupCustomerReportService::getPlanEmployeeReportSearchData($request);
        }
        $total = [
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);

        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        return $this->responseSuccess($json);
    }

    public function marketPlanGroupCustomersPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban')) {
            $datas = PlanGroupCustomerReportService::getPlanDepartmentReportSearchData($request);
        } else {
            $datas = PlanGroupCustomerReportService::getPlanEmployeeReportSearchData($request);
        }
        $total = [
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);

        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = PlanGroupCustomerReportService::printMarketPlanDepartment($json, $request, $permissions);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_PTTT_THEO_NHOM_KHACH_HANG_CHI_TIET_THEO_KHACH)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketPlanGroupCustomersExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban')) {
            $datas = PlanGroupCustomerReportService::getPlanDepartmentReportSearchData($request);
        } else {
            $datas = PlanGroupCustomerReportService::getPlanEmployeeReportSearchData($request);
        }
        $total = [
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);

        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = PlanGroupCustomerReportService::printMarketPlanDepartment($json, $request, $permissions);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo thực hiện kế hoạch PTTT theo nhóm khách hàng chi tiết theo khách';
        $result['COLSPAN'] = 9;

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_thuc_hien_ke_hoach_PTTT_theo_nhom_khach_hang_chi_tiet_theo_khach.xlsx');
    }

    public function marketPlanDepartmentGroupCustomers()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $provinces = Province::query()->where('status', 1)->get();
        $now_year = Carbon::now()->format('Y');
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        return view($this->view . '.market_plan_department_group_customer.plan_department', compact('permissions', 'years', 'months', 'provinces', 'customer_groups', 'now_year'));
    }

    public function marketPlanDepartmentGroupCustomersSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
            $datas = PlanDepartmentGroupCustomerReportService::getPlanDepartmentReportSearchData($request);
        } else {
            $datas = PlanDepartmentGroupCustomerReportService::getPlanDepartmentEmployeeReportSearchData($request);
        }
        $total = [
            'number_customer' => (int) $datas->sum('number_customer') ?? 0,
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' =>  (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
            $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
            $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
            $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
            $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
            $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
            $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
            $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
            $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
            $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
            $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
            $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        return $this->responseSuccess($json);
    }

    public function marketPlanDepartmentGroupCustomersPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
            $datas = PlanDepartmentGroupCustomerReportService::getPlanDepartmentReportSearchData($request);
        } else {
            $datas = PlanDepartmentGroupCustomerReportService::getPlanDepartmentEmployeeReportSearchData($request);
        }
        $total = [
            'number_customer' => (int) $datas->sum('number_customer') ?? 0,
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' =>  (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
            $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
            $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
            $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
            $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
            $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
            $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
            $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
            $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
            $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
            $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
            $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];

        $result['CHI_TIET'] = PlanDepartmentGroupCustomerReportService::printMarketPlanDepartment($json, $request, $permissions);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_PTTT_THEO_NHOM_KHACH_HANG_CHI_TIET_THEO_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketPlanDepartmentGroupCustomersExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
            $datas = PlanDepartmentGroupCustomerReportService::getPlanDepartmentReportSearchData($request);
        } else {
            $datas = PlanDepartmentGroupCustomerReportService::getPlanDepartmentEmployeeReportSearchData($request);
        }
        $total = [
            'number_customer' => (int) $datas->sum('number_customer') ?? 0,
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' =>  (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
            $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
            $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
            $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
            $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
            $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
            $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
            $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
            $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
            $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
            $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
            $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];

        $result['CHI_TIET'] = PlanDepartmentGroupCustomerReportService::printMarketPlanDepartment($json, $request, $permissions);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo thực hiện kế hoạch PTTT theo nhóm khách hàng chi tiết theo phòng ban';
        $result['COLSPAN'] = 9;

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_thuc_hien_ke_hoach_PTTT_theo_nhom_khach_hang_chi_tiet_theo_phong_ban.xlsx');
    }

    public function marketPlanDetailDepartmentGroupCustomers()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $now_year = Carbon::now()->format('Y');
        $provinces = Province::query()->where('status', 1)->get();
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        return view($this->view . '.market_plan_detail_department_group_customer.plan_department', compact('permissions', 'years', 'months', 'provinces', 'customer_groups', 'now_year'));
    }

    public function marketPlanDetailDepartmentGroupCustomersSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
            $datas = PlanDetailDepartmentGroupCustomerReportService::getPlanDepartmentCustomerGroupReportSearchData($request);
        } else {
            $datas = PlanDetailDepartmentGroupCustomerReportService::getPlanDepartmentEmployeeCustomerGroupReportSearchData($request);
        }
        $total = [
            'total_number_customers' => (int) $datas->sum('number_customer') ?? 0,
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' =>  (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        unset($datas['total_number_customers']);

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);


        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        return $this->responseSuccess($json);
    }

    public function marketPlanDetailDepartmentGroupCustomersPrint(Request $request)
    {
        // dd($request->all());
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
            $datas = PlanDetailDepartmentGroupCustomerReportService::getPlanDepartmentCustomerGroupReportSearchData($request);
        } else {
            $datas = PlanDetailDepartmentGroupCustomerReportService::getPlanDepartmentEmployeeCustomerGroupReportSearchData($request);
        }
        $total = [
            'total_number_customers' => (int) $datas['total_number_customers'] ?? 0,
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' =>  (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        unset($datas['total_number_customers']);

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);


        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];

        $result['CHI_TIET'] = PlanDetailDepartmentGroupCustomerReportService::printMarketPlanDepartment($json, $request, $permissions);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_PTTT_CUA_PHONG_BAN_THEO_NHOM_KHACH)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketPlanDetailDepartmentGroupCustomersExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
            $datas = PlanDetailDepartmentGroupCustomerReportService::getPlanDepartmentCustomerGroupReportSearchData($request);
        } else {
            $datas = PlanDetailDepartmentGroupCustomerReportService::getPlanDepartmentEmployeeCustomerGroupReportSearchData($request);
        }
        $total = [
            'total_number_customers' => (int) $datas['total_number_customers'] ?? 0,
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' =>  (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        unset($datas['total_number_customers']);

        $per_product_order_quantity_value = ($total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ($total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ($total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ($total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ($total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ($total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);


        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];

        $result['CHI_TIET'] = PlanDetailDepartmentGroupCustomerReportService::printMarketPlanDepartment($json, $request, $permissions);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo thực hiện kế hoạch PTTT của phòng ban theo nhóm khách';
        $result['COLSPAN'] = 9;

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_thuc_hien_ke_hoach_PTTT_cua_phong_ban_theo_nhom_khach.xlsx');
    }

    public function marketPlanProvinceTimes()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $quarterly = Company::getQuarterly();
        $now_year = Carbon::now()->format('Y');
        $compare = [
            [
                'id' => 1,
                'name' => 'So sánh theo năm'
            ],
            [
                'id' => 2,
                'name' => 'So sánh theo quý'
            ],
            [
                'id' => 3,
                'name' => 'So sánh theo tháng'
            ],
        ];
        $targets = [
            [
                'id' => 1,
                'name' => 'Tổng hợp'
            ],
            [
                'id' => 2,
                'name' => 'Hàng hóa'
            ],
            [
                'id' => 3,
                'name' => 'Dịch vụ'
            ]
        ];
        $provinces = Province::query()->where('status', 1)->get();
        return view($this->view . '.market_plan_province_times.province_time', compact('permissions', 'years', 'months', 'provinces', 'quarterly', 'compare', 'targets', 'now_year'));
    }

    public function marketPlanProvinceTimesSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $service = new MarketPlanProvinceTimeQuarterlyService();
        // Get group
        $datas = $service->getDataReport($request, $permissions);
        $total = [
            'number_customer' => (int) $datas->sum('number_customer') ?? 0,
            'c_number_customer' => $datas->sum('c_number_customer') ?? 0,
            'number_quotation' => (int) $datas->sum('number_quotation') ?? 0,
            'total_after_vat' => (int) $datas->sum('total_after_vat') ?? 0,
            'c_number_quotation' => (int) $datas->sum('c_number_quotation') ?? 0,
            'c_total_after_vat' => (int) $datas->sum('c_total_after_vat') ?? 0,
        ];

        $total['number_customer_diff'] = $total['c_number_customer'] - $total['number_customer'];
        $total['number_quotation_diff'] = $total['c_number_quotation'] - $total['number_quotation'];
        $total['total_after_vat_diff'] = $total['c_total_after_vat'] - $total['total_after_vat'];

        $per_number_customer = ($total['number_customer']) ? ($total['number_customer_diff'] / $total['number_customer']) * 100 : 0;
        $total['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

        $per_number_quotation = ($total['number_quotation']) ? ($total['number_quotation_diff'] / $total['number_quotation']) * 100 : 0;
        $total['per_number_quotation'] = $per_number_quotation == (int) $per_number_quotation ? sprintf('%d', $per_number_quotation) : sprintf('%.2f', $per_number_quotation);

        $per_total_after_vat = ($total['total_after_vat']) ? ($total['total_after_vat_diff'] / $total['total_after_vat']) * 100 : 0;
        $total['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);

        $table_title = [];
        if ($request->compare == 1) {
            $table_title = [
                'title_p' => 'Năm ' . $request->year_p,
                'title_c' => 'Năm ' . $request->year_c
            ];
        } else if ($request->compare == 2) {
            $table_title = [
                'title_p' => 'Quý ' . $request->quarterly_p . ' Năm ' . $request->year_p,
                'title_c' => 'Quý ' . $request->quarterly_c . ' Năm ' . $request->year_c
            ];
        } else {
            $table_title = [
                'title_p' => 'Tháng ' . $request->from_month_p . ' Năm ' . $request->year_p,
                'title_c' => 'Tháng ' . $request->from_month_c . ' Năm ' . $request->year_c
            ];
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => $table_title
        ];
        return $this->responseSuccess($json);
    }

    public function marketPlanProvinceTimesPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $service = new MarketPlanProvinceTimeQuarterlyService();
        // Get group
        $datas = $service->getDataReport($request, $permissions);
        $total = [
            'number_customer' => $datas->sum('number_customer') ?? 0,
            'c_number_customer' => $datas->sum('c_number_customer') ?? 0,
            'number_quotation' => $datas->sum('number_quotation') ?? 0,
            'total_after_vat' => $datas->sum('total_after_vat') ?? 0,
            'c_number_quotation' => $datas->sum('c_number_quotation') ?? 0,
            'c_total_after_vat' => $datas->sum('c_total_after_vat') ?? 0,
        ];

        $total['number_customer_diff'] = $total['c_number_customer'] - $total['number_customer'];
        $total['number_quotation_diff'] = $total['c_number_quotation'] - $total['number_quotation'];
        $total['total_after_vat_diff'] = $total['c_total_after_vat'] - $total['total_after_vat'];

        $per_number_customer = ($total['number_customer']) ? ($total['number_customer_diff'] / $total['number_customer']) * 100 : 0;
        $total['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

        $per_number_quotation = ($total['number_quotation']) ? ($total['number_quotation_diff'] / $total['number_quotation']) * 100 : 0;
        $total['per_number_quotation'] = $per_number_quotation == (int) $per_number_quotation ? sprintf('%d', $per_number_quotation) : sprintf('%.2f', $per_number_quotation);

        $per_total_after_vat = ($total['total_after_vat']) ? ($total['total_after_vat_diff'] / $total['total_after_vat']) * 100 : 0;
        $total['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
        $table_title = [];
        if ($request->compare == 1) {
            $table_title = [
                'title_p' => 'Năm ' . $request->year_p,
                'title_c' => 'Năm ' . $request->year_c
            ];
        } else if ($request->compare == 2) {
            $table_title = [
                'title_p' => 'Quý ' . $request->quarterly_p . ' Năm ' . $request->year_p,
                'title_c' => 'Quý ' . $request->quarterly_c . ' Năm ' . $request->year_c
            ];
        } else {
            $table_title = [
                'title_p' => 'Tháng ' . $request->from_month_p . ' Năm ' . $request->year_p,
                'title_c' => 'Tháng ' . $request->from_month_c . ' Năm ' . $request->year_c
            ];
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => $table_title
        ];
        $result['CHI_TIET'] = MarketPlanProvinceTimeQuarterlyService::printMarketPlanProvince($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_SO_SANH_THUC_HIEN_KE_HOACH_PTTT_THEO_TINH_TP_CHI_TIET_THEO_THOI_GIAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketPlanProvinceTimesExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $service = new MarketPlanProvinceTimeQuarterlyService();
        // Get group
        $datas = $service->getDataReport($request, $permissions);
        $total = [
            'number_customer' => $datas->sum('number_customer') ?? 0,
            'c_number_customer' => $datas->sum('c_number_customer') ?? 0,
            'number_quotation' => $datas->sum('number_quotation') ?? 0,
            'total_after_vat' => $datas->sum('total_after_vat') ?? 0,
            'c_number_quotation' => $datas->sum('c_number_quotation') ?? 0,
            'c_total_after_vat' => $datas->sum('c_total_after_vat') ?? 0,
        ];

        $total['number_customer_diff'] = $total['c_number_customer'] - $total['number_customer'];
        $total['number_quotation_diff'] = $total['c_number_quotation'] - $total['number_quotation'];
        $total['total_after_vat_diff'] = $total['c_total_after_vat'] - $total['total_after_vat'];

        $per_number_customer = ($total['number_customer']) ? ($total['number_customer_diff'] / $total['number_customer']) * 100 : 0;
        $total['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

        $per_number_quotation = ($total['number_quotation']) ? ($total['number_quotation_diff'] / $total['number_quotation']) * 100 : 0;
        $total['per_number_quotation'] = $per_number_quotation == (int) $per_number_quotation ? sprintf('%d', $per_number_quotation) : sprintf('%.2f', $per_number_quotation);

        $per_total_after_vat = ($total['total_after_vat']) ? ($total['total_after_vat_diff'] / $total['total_after_vat']) * 100 : 0;
        $total['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
        $table_title = [];
        if ($request->compare == 1) {
            $table_title = [
                'title_p' => 'Năm ' . $request->year_p,
                'title_c' => 'Năm ' . $request->year_c
            ];
        } else if ($request->compare == 2) {
            $table_title = [
                'title_p' => 'Quý ' . $request->quarterly_p . ' Năm ' . $request->year_p,
                'title_c' => 'Quý ' . $request->quarterly_c . ' Năm ' . $request->year_c
            ];
        } else {
            $table_title = [
                'title_p' => 'Tháng ' . $request->from_month_p . ' Năm ' . $request->year_p,
                'title_c' => 'Tháng ' . $request->from_month_c . ' Năm ' . $request->year_c
            ];
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => $table_title
        ];
        $result['CHI_TIET'] = MarketPlanProvinceTimeQuarterlyService::printMarketPlanProvince($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo so sánh thực hiện kế hoạch PTTT theo Tỉnh/TP chi tiết theo thời gian';
        $result['COLSPAN'] = 14;

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_so_sanh_thuc_hien_ke_hoach_PTTT_theo_Tinh_TP_chi_tiet_theo_thoi_gian.xlsx');
    }

    public function marketCommodityPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo bộ phận'),
        ];

        $type_details = $request->report_type_detail;
        switch ($type_details) {
            case 1:
                $service = new MarketCommodityReportService();
                // Get group
                $datas = $service->getDataReport($request, $permissions);
                $total = [
                    'customer_number' => $datas->sum('customer_number') ?? 0,
                    'quotation_price' => $datas->sum('quotation_price') ?? 0,
                    'quotation_quantity' => $datas->sum('quotation_quantity') ?? 0,
                ];
                break;
            case 2:
                $service = new MarketCommodityMarketReportService();
                // Get group
                $datas = $service->getDataReport($request, $permissions);
                $total = [
                    'customer_number' => $datas->sum('customer_number') ?? 0,
                    'quotation_price' => $datas->sum('quotation_price') ?? 0,
                    'quotation_quantity' => $datas->sum('quotation_quantity') ?? 0,
                ];
                break;
            case 3:
                $service = new MarketCommodityGroupReportService();
                // Get group
                $datas = $service->getDataReport($request, $permissions);
                $total = [
                    'customer_number' => $datas->sum('customer_number') ?? 0,
                    'quotation_price' => $datas->sum('quotation_price') ?? 0,
                    'quotation_quantity' => $datas->sum('quotation_quantity') ?? 0,
                ];
                break;
        }

        $json = [
            'draw' => $request->draw,
            'data' => $datas,
            'total' => $total,
            'type_details' => $type_details
        ];
        $result['CHI_TIET'] = MarketCommodityGroupReportService::printListData($json);
        $result['TU_NGAY'] = Carbon::parse($request->from_date)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->to_date)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_PHAT_TRIEN_THI_TRUONG_THEO_HANG_HOA)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketCommodityExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thị trường theo hàng hóa theo bộ phận'),
        ];

        $type_details = $request->report_type_detail;
        switch ($type_details) {
            case 1:
                $service = new MarketCommodityReportService();
                // Get group
                $datas = $service->getDataReport($request, $permissions);
                $total = [
                    'customer_number' => $datas->sum('customer_number') ?? 0,
                    'quotation_price' => $datas->sum('quotation_price') ?? 0,
                    'quotation_quantity' => $datas->sum('quotation_quantity') ?? 0,
                ];
                break;
            case 2:
                $service = new MarketCommodityMarketReportService();
                // Get group
                $datas = $service->getDataReport($request, $permissions);
                $total = [
                    'customer_number' => $datas->sum('customer_number') ?? 0,
                    'quotation_price' => $datas->sum('quotation_price') ?? 0,
                    'quotation_quantity' => $datas->sum('quotation_quantity') ?? 0,
                ];
                break;
            case 3:
                $service = new MarketCommodityGroupReportService();
                // Get group
                $datas = $service->getDataReport($request, $permissions);
                $total = [
                    'customer_number' => $datas->sum('customer_number') ?? 0,
                    'quotation_price' => $datas->sum('quotation_price') ?? 0,
                    'quotation_quantity' => $datas->sum('quotation_quantity') ?? 0,
                ];
                break;
        }

        $json = [
            'draw' => $request->draw,
            'data' => $datas,
            'total' => $total,
            'type_details' => $type_details
        ];
        $result['CHI_TIET'] = MarketCommodityGroupReportService::printListData($json);
        $result['TITLE'] = 'Báo cáo phát triển thị trường theo hàng hóa';
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TU_NGAY'] = Carbon::parse($request->from_date)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->to_date)->format('d/m/Y');
        $result['COLSPAN'] = 5;

        return (new MarketCommodityGroupReportExport())
            ->forData($result)
            ->download('bao_cao_phat_trien_thi_truong_theo_hang_hoa.xlsx');
    }

    public function searchQuotations(Request $request)
    {
        $firm = $request->firm;
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        $datas = new Collection();

        if ($firm) {
            $firm = FirmQuotation::select('id', 'code', 'customer_id', 'customer_name', 'customer_address', 'customer_mobile', 'total_after_vat', 'created_by')
                ->with([
                    'employee_create' => withInfo(true),
                    'customer'
                ])
                ->whereIn('id', $firm)
                ->where('status', FirmQuotation::DA_DUYET);

            if($request->employee_id) {
                $firm = $firm->where('created_by', $request->employee_id);
            }

            if($request->customer_id) {
                $firm = $firm->where('customer_id', $request->customer_id);
            }

            if($request->quotation_code) {
                $firm = $firm->where('code', 'LIKE', '%'.$request->quotation_code.'%');
            }

            $firm = $firm
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->get()
                ->toArray();

            foreach ($firm as $f) {
                $f['employee_name'] = $f['employee_create'] ? $f['employee_create']['info']['fullname'] : '';
                $f['code'] = '<a href="'.route('firmQuotation.show', $f['id']).'" target="_blank">'. $f['code'].'</a>';
                $f['customer_name'] = $f['customer']['code'] . ' - ' . $f['customer']['fullname'];
                $datas->push(collect($f));
            }
        }

        $wrs = $request->wrs;
        if ($wrs) {
            $wrs = WrServiceQuotation::select('id', 'code',  'customer_id', 'customer_name', 'customer_address', 'customer_mobile', 'total_after_vat')
                ->with([
                    'employee_create' => withInfo(true),
                    'customer'
                ])
                ->whereIn('id', $wrs)
                ->where('status', WrServiceQuotation::STATUS_HAS_QUOTATION);

            if($request->employee_id) {
                $wrs = $wrs->where('created_by', $request->employee_id);
            }

            if($request->customer_id) {
                $wrs = $wrs->where('customer_id', $request->customer_id);
            }

            if($request->quotation_code) {
                $wrs = $wrs->where('code', 'LIKE', '%'.$request->quotation_code.'%');
            }

            $wrs = $wrs
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->get()
                ->toArray();

            foreach ($wrs as $w) {
                $w['employee_name'] = $w['employee_create'] ? $w['employee_create']['info']['fullname'] : '';
                $w['code'] = '<a href="'.route('WarrantyRepairServiceQuotations.show', $w['id']).'" target="_blank">'. $w['code'].'</a>';
                $w['customer_name'] = $w['customer']['code'] . ' - ' . $w['customer']['fullname'];

                $datas->push(collect($w));
            }
        }

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];
        return $this->responseSuccess($json);
    }

    public function getDetailByEmployee(Request $request) {
        $data = (new BonusBusinessEmployeeReportService())->getDetailByEmployee($request);

        $total = [];
        foreach ($data as $item) {
            $total['commission_month'] = ($total['commission_month'] ?? 0)  + $item['commission_month'];
            $total['commission_quarter'] = ($total['commission_quarter'] ?? 0)  + $item['commission_quarter'];
            $total['diff_employee'] = ($total['diff_employee'] ?? 0)  + $item['diff_employee'];
        }

        return $this->responseSuccess(['data' => $data, 'total' => $total]);
    }

    // 5/7
    // 8/7
    public function commissionMonth()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của bộ phận'),
        ];

        return view($this->view . '.commission_month', compact('permissions'));
    }

    public function commissionMonthSearchData(Request $request)
    {
        try {
            $service = new CommissionMonthReportService();

            $data = $service->commissionMonthSearchData($request);
            return $this->responseSuccess($data);
        }catch (\ErrorException $e) {
            dd($e);
            throw new Exception($e->getMessage());
        }

    }

    public function commissionMonthPrint(Request $request)
    {
        $service = new CommissionMonthReportService();

        $data = $service->commissionMonthSearchData($request);
        $result['CHI_TIET'] = CommissionMonthReportService::printListData($data, $request);
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $result['TU_NGAY'] = $request->date_from;
        $result['DEN_NGAY'] = $request->date_to;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUONG_NANG_SUAT_THANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function commissionMonthExport(Request $request)
    {
        $service = new CommissionMonthReportService();

        $data = $service->commissionMonthSearchData($request);
        $result['CHI_TIET'] = CommissionMonthReportService::printListData($data, $request);
        $result['TITLE'] = 'Báo cáo thưởng năng suất tháng';
        $result['TU_NGAY'] = $request->date_from;
        $result['DEN_NGAY'] = $request->date_to;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['COLSPAN'] = 5;

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('bao_cao_thuong_nang_suat_thang.xlsx');
    }

    public function commissionMonthSearchDetailData(Request $request) {
        $service = new CommissionMonthReportService();

        $cost_employees = $service->getDetailByEmployee($request);

        $paginate = new LengthAwarePaginator($cost_employees->forPage($request->current_page, $request->per_page)->values()->all(), $cost_employees->count(), $request->per_page, $request->current_page);

        $data = [
            'data' => $paginate,
        ];

        return $this->responseSuccess($data);
    }
    // 8/7

    // 20/7 bc thưởng theo quý
    public function commissionQuarter()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của bộ phận'),
        ];

        return view($this->view . '.commission_quarter', compact('permissions'));
    }

    public function commissionQuarterSearchData(Request $request)
    {
        try {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của bộ phận'),
            ];

            $service = new CommissionQuarterReportService();
            // dữ liệu hợp đồng
            $collections = $service->getData($request, $permissions);
            $summary = [
                'commission_sale' => $collections->sum('commission_sale'),
                'commission_quarter_estimate' => $collections->sum('commission_quarter_estimate'),
                'commission_quater_real' => $collections->sum('commission_quater_real'),
                'total' => $collections->sum('total'),
                'overdue' => $collections->sum('overdue'),
                'diff_employee_amount' => $collections->sum('diff_employee_amount'),
            ];

            $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
            $collection = $paginate->getCollection();
            if (!$request->detail) {
                $collection = $service->render($collection);
            }
            $paginate->setCollection($collection);

            $result = [
                'data' => $paginate,
                'summary' => $summary
            ];

            return $this->responseSuccess($result);
        }catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }

    }

    public function commissionQuarterPrint(Request $request)
    {
        try {
            $data = new Collection();
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của bộ phận'),
            ];

            $service = new CommissionQuarterReportService();

            // dữ liệu hợp đồng
            $collections = $service->getData($request, $permissions);
            $total = [
                'commission_sale' => $collections->sum('commission_sale'),
                'commission_quarter_estimate' => $collections->sum('commission_quarter_estimate'),
                'commission_quater_real' => $collections->sum('commission_quater_real'),
                'total' => $collections->sum('total'),
                'overdue' => $collections->sum('overdue'),
                'diff_employee_amount' => $collections->sum('diff_employee_amount'),
            ];

            $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
            $collection = $paginate->getCollection();
            if (!$request->detail) {
                $collection = $service->render($collection);
            }
            $paginate->setCollection($collection);
            $data = [
                'data' => $paginate,
                'total' => $total
            ];
            $result['CHI_TIET'] = CommissionQuarterReportService::printListData($data);
            $result['TU_NGAY'] = $request->date_from;
            $result['DEN_NGAY'] = $request->date_to;
            $result['HEADER'] = Auth::user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUONG_THEO_QUY)->firstOrFail();
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        }catch (\Exception $e) {
            dd($e);
            throw new Exception($e->getMessage());
        }

    }

    public function commissionQuarterExport(Request $request)
    {
        try {
            $data = new Collection();
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thưởng năng suất tháng của bộ phận'),
            ];

            $service = new CommissionQuarterReportService();

            // dữ liệu hợp đồng
            $collections = $service->getData($request, $permissions);
            $total = [
                'commission_sale' => $collections->sum('commission_sale'),
                'commission_quarter_estimate' => $collections->sum('commission_quarter_estimate'),
                'commission_quater_real' => $collections->sum('commission_quater_real'),
                'total' => $collections->sum('total'),
                'overdue' => $collections->sum('overdue'),
                'diff_employee_amount' => $collections->sum('diff_employee_amount'),
            ];

            $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
            $collection = $paginate->getCollection();
            if (!$request->detail) {
                $collection = $service->render($collection);
            }
            $paginate->setCollection($collection);
            $data = [
                'data' => $paginate,
                'total' => $total
            ];
            $result['CHI_TIET'] = CommissionQuarterReportService::printListData($data);
            $result['TU_NGAY'] = $request->date_from;
            $result['DEN_NGAY'] = $request->date_to;
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'Báo cáo thưởng theo quý';
            $result['COLSPAN'] = 9;

            return (new PositionInventoryReportList())
                ->forData($result)
                ->download('bao_cao_thuong_theo_quy.xlsx');
        }catch (\Exception $e) {
            dd($e);
            throw new Exception($e->getMessage());
        }

    }
    // 20/7

    public function commissionSettlementQuarter()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - bộ phận'),
        ];

        return view($this->view . '.commission_settlement_quarter', compact('permissions'));
    }

    public function commissionSettlementQuarterSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - bộ phận'),
        ];

        $service = new CommissionSettlementQuarterReportService();
        // tinh tong
        $data = $service->getData($request, $permissions);
        $result['total'] = [
            'amount_interest' => $data->sum('amount_interest'),
            'commission_bonus_quarter' => $data->sum('commission_bonus_quarter'),
            'commission_month' => $data->sum('commission_month'),
            'commission_quarter' => $data->sum('commission_quarter'),
            'delivery_money' => $data->sum('delivery_money'),
            'diff_employee_amount' => $data->sum('diff_employee_amount'),
            'minus_overdue' => $data->sum('minus_overdue'),
            'standard_month' => $data->sum('standard_month'),
            'standard_quarter' => $data->sum('standard_quarter'),
        ];

        $indexData = [];
        if ($request->reload) {
            foreach ($data as $item) {
                $department_id = $item->department_id;
                if ($department_id) {
                    if (!isset($indexData[$department_id])) {
                        $indexData[$department_id] = ['index' => count($indexData) + 1, 'employees' => []];
                    };
                    $employees = $indexData[$department_id]['employees'];
                    if (!isset($employees[$item->employee_id])) {
                        $employees[$item->employee_id] = ['index' => count($employees) + 1];
                    }
                    $indexData[$department_id]['employees'] = $employees;
                }
            }
        }


        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection());
        $paginate->setCollection($collection);
        $result['data'] = $paginate;
        $result['indexData'] = $indexData;
        return $this->responseSuccess($result);
    }



    public function commissionSettlementQuarterGetDetail(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - bộ phận'),
        ];

        $service = new CommissionSettlementQuarterReportService();

        $data = $service->getData($request, $permissions, 'detail');
        $result['total'] = [
            'amount_interest' => $data->sum('amount_interest'),
            'commission_bonus_quarter' => $data->sum('commission_bonus_quarter'),
            'commission_month' => $data->sum('commission_month'),
            'commission_quarter' => $data->sum('commission_quarter'),
            'delivery_money' => $data->sum('delivery_money'),
            'diff_employee_amount' => $data->sum('diff_employee_amount'),
            'minus_overdue' => $data->sum('minus_overdue'),
            'standard_month' => $data->sum('standard_month'),
            'standard_quarter' => $data->sum('standard_quarter'),
        ];
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $result['data'] = $paginate;
        return $this->responseSuccess($result);
    }

    public function commissionSettlementQuarterPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');

        $service = new CommissionSettlementQuarterReportService();

        $data = $service->getData($request, $permissions);
        $json['total'] = [
            'amount_interest' => $data->sum('amount_interest'),
            'commission_bonus_quarter' => $data->sum('commission_bonus_quarter'),
            'commission_month' => $data->sum('commission_month'),
            'commission_quarter' => $data->sum('commission_quarter'),
            'delivery_money' => $data->sum('delivery_money'),
            'diff_employee_amount' => $data->sum('diff_employee_amount'),
            'minus_overdue' => $data->sum('minus_overdue'),
            'standard_month' => $data->sum('standard_month'),
            'standard_quarter' => $data->sum('standard_quarter'),
        ];

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection());
        $paginate->setCollection($collection);
        $json['data'] = $paginate;

        $result['CHI_TIET'] = (new CommissionSettlementQuarterPrint())->getTable($json);
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BANG_TONG_HOP_THU_NHAP_TU_BAN_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }


    public function commissionSettlementQuarterExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $service = new CommissionSettlementQuarterReportService();

        $data = $service->getData($request, $permissions);
        $json['total'] = [
            'amount_interest' => $data->sum('amount_interest'),
            'commission_bonus_quarter' => $data->sum('commission_bonus_quarter'),
            'commission_month' => $data->sum('commission_month'),
            'commission_quarter' => $data->sum('commission_quarter'),
            'delivery_money' => $data->sum('delivery_money'),
            'diff_employee_amount' => $data->sum('diff_employee_amount'),
            'minus_overdue' => $data->sum('minus_overdue'),
            'standard_month' => $data->sum('standard_month'),
            'standard_quarter' => $data->sum('standard_quarter'),
        ];

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection());
        $paginate->setCollection($collection);
        $json['data'] = $paginate;

        $result['CHI_TIET'] = (new CommissionSettlementQuarterPrint())->getTable4Excel($json);
        $result['TITLE'] = 'Bảng tổng hợp thu nhập từ bán hàng';
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['COLSPAN'] = 14;
        $count = count($json['data']) + $json['data']->reduce(function ($acc, $cur) {
            return $acc + count($cur['employees']);
        }, 0);

        return (new CommissionSettlementQuaterExcel())
            ->forData($result, $request, $count)
            ->download('Bang_tong_hop_thu_nhap_tu_ban_hang.xlsx');
    }

    // in báo cáo chi tiết quyết toán hoa hồng quý nhân viên
    public function commissionSettlementQuarterPrintDetail(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');

        $service = new CommissionSettlementQuarterReportService();

        $data = $service->getData($request, $permissions, 'detail');
        $json['total'] = [
            'amount_interest' => $data->sum('amount_interest'),
            'commission_bonus_quarter' => $data->sum('commission_bonus_quarter'),
            'commission_month' => $data->sum('commission_month'),
            'commission_quarter' => $data->sum('commission_quarter'),
            'delivery_money' => $data->sum('delivery_money'),
            'diff_employee_amount' => $data->sum('diff_employee_amount'),
            'minus_overdue' => $data->sum('minus_overdue'),
            'standard_month' => $data->sum('standard_month'),
            'standard_quarter' => $data->sum('standard_quarter'),
        ];
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $json['data'] = $paginate;

        $result['NHAN_VIEN'] = mb_strtoupper(Employee::query()->find($request->employee_id)->info->code, 'UTF-8').'-'. mb_strtoupper(Employee::query()->find($request->employee_id)->info->fullname, 'UTF-8');
        $result['CHI_TIET'] = (new CommissionSettlementQuaterDetailPrint())->getTable($json);
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::BANG_TONG_HOP_THU_NHAP_TU_BAN_HANG_CHI_TIET_NHAN_VIEN);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    // xuất báo cáo chi tiết quyết toán hoa hồng quý nhân viên
    public function exportCommissionSettlementQuarterDetail(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tổng thu nhập từ bán hàng - bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');

        $service = new CommissionSettlementQuarterReportService();

        $data = $service->getData($request, $permissions, 'detail');
        $json['total'] = [
            'amount_interest' => $data->sum('amount_interest'),
            'commission_bonus_quarter' => $data->sum('commission_bonus_quarter'),
            'commission_month' => $data->sum('commission_month'),
            'commission_quarter' => $data->sum('commission_quarter'),
            'delivery_money' => $data->sum('delivery_money'),
            'diff_employee_amount' => $data->sum('diff_employee_amount'),
            'minus_overdue' => $data->sum('minus_overdue'),
            'standard_month' => $data->sum('standard_month'),
            'standard_quarter' => $data->sum('standard_quarter'),
        ];
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $json['data'] = $paginate;

        $result['NHAN_VIEN'] = mb_strtoupper(Employee::query()->find($request->employee_id)->info->code, 'UTF-8').'-'. mb_strtoupper(Employee::query()->find($request->employee_id)->info->fullname, 'UTF-8');
        $result['CHI_TIET'] = (new CommissionSettlementQuaterDetailPrint())->getTable4Excel($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['COLSPAN'] = 15;
        $count = count($json['data']);

        return (new CommissionSettlementQuaterDetailExcel())
            ->forData($result, $request, $count)
            ->download('Bang_tong_hop_thu_nhap_tu_ban_hang_chi_tiet_nhan_vien.xlsx');
    }

    public function commissionMonthEmployee(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của bộ phận'),
        ];

        return view($this->view . '.commission_month_employee', compact('permissions'));
    }

    public function commissionMonthEmployeeSearchData(Request $request)
    {
        $reload = $request->reload;
        $minute_cache = 5;

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của bộ phận'),
        ];

        $data_contracts = AccountDetail::getCommissionEmployee($request, $permissions, 'contract_employee');
        $data_invoices = AccountDetail::getCommissionEmployee($request, $permissions, 'invoice_employee');
        $data_bills = AccountDetail::getCommissionEmployee($request, $permissions, 'bill_employee');

        $revenue_contracts = Cache::get('revenue_contracts');
        if ($reload == 'true' || !$revenue_contracts) {
            $revenue_contracts = AccountDetail::getRevenueContract($request, $permissions);
            Cache::put('revenue_contracts', $revenue_contracts, now()->addMinutes($minute_cache));
        }

        $revenue_invoices = AccountDetail::getRevenueContract($request, $permissions, 'invoice_employee_revenue');
        $revenue_bills = AccountDetail::getRevenueContract($request, $permissions, 'bill_employee_revenue');

        $contracts = AccountDetail::getEmployeeCommissionContracts($request, $permissions, 'query');
        $rule_contracts = AccountDetail::getEmployeeCommissionRuleContracts($request, $permissions, 'query');
        $collections = $contracts->union($rule_contracts)->get()->unique('key_group');

        $params = compact([
            'data_contracts',
            'data_invoices',
            'data_bills',
            'revenue_contracts',
            'revenue_invoices',
            'revenue_bills'
        ]);

        $departments = [];
        $summary_departments = Cache::get('summary_departments');
        $result['total'] = Cache::get('total');
        if ($reload == 'true' || !$result['total'] || !$summary_departments || !$departments) {
            $summary_departments = [];
            $total_revenue_contract = 0;
            $total_commission_month = 0;
            foreach ($collections as $key => $item) {
                if ($item->contract_type == 3) {
                    $data_invoice = $data_invoices[$item->key_group] ?? null;
                    $data_bill = $data_bills[$item->key_group] ?? null;
                    $commission_month = ($data_invoice['has_335_month'] ?? 0) + ($data_bill['has_335_month'] ?? 0);
                    if ($commission_month <= 0) {
                        $collections->forget($key);
                        continue;
                    }
                    $revenue_invoice = $revenue_invoices[$item->key_group] ?? null;
                    $revenue_bill = $revenue_bills[$item->key_group] ?? null;
                    $revenue_contract = ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0);
                    $total_revenue_contract += $revenue_contract;
                    $total_commission_month += $commission_month;
                } else {
                    $data_contract = $data_contracts[$item->key_group] ?? null;
                    $commission_month = $data_contract['has_335_month'] ?? 0;
                    if ($commission_month <= 0) {
                        $collections->forget($key);
                        continue;
                    }
                    $data_revenue_contract = $revenue_contracts[$item->key_group] ?? null;
                    $revenue_contract = $data_revenue_contract['revenue_contract'] ?? 0;
                    $total_revenue_contract += $revenue_contract;
                    $total_commission_month += $commission_month;
                }

                // tinh index
                if (!isset($summary_departments[$item->department_id])) {
                    $summary_departments[$item->department_id] = [
                        'index' => count($summary_departments) + 1,
                        'employees' => []
                    ];
                }
                $summary_employees = $summary_departments[$item->department_id]['employees'];
                if (!isset($summary_employees[$item->employee_id])) {
                    $summary_employees[$item->employee_id] = [
                        'index' => count($summary_employees) + 1,
                    ];
                }
                $summary_departments[$item->department_id]['employees'] = $summary_employees;

                // render data
                if (!isset($departments[$item->department_id])) {
                    $departments[$item->department_id] = [
                        'index' => $summary_departments[$item->department_id]['index'] ?? 0,
                        'department_id' =>  $item->department_id,
                        'department_name' => $item->department_name,
                        'commission_month' => $commission_month ?? 0,
                        'revenue_contract' => $revenue_contract ?? 0,
                        'employees' => []
                    ];
                } else {
                    $departments[$item->department_id]['commission_month'] += $commission_month;
                    $departments[$item->department_id]['revenue_contract'] += $revenue_contract;
                }

                if (!isset($departments[$item->department_id]['employees'][$item->employee_id])) {
                    $departments[$item->department_id]['employees'][$item->employee_id] = [
                        'index' => $summary_departments[$item->department_id]['employees'][$item->employee_id]['index'] ?? 0,
                        'employee_id' =>  $item->employee_id,
                        'employee_name' => $item->employee_name,
                        'employee_code' => $item->employee_code,
                        'employee_ssn' => $item->employee_ssn,
                        'employee_email' => $item->employee_email,
                        'commission_month' => $commission_month ?? 0,
                        'revenue_contract' => $revenue_contract ?? 0
                    ];
                } else {
                    $departments[$item->department_id]['employees'][$item->employee_id]['commission_month'] += $commission_month;
                    $departments[$item->department_id]['employees'][$item->employee_id]['revenue_contract'] += $revenue_contract;
                }

            }

            foreach ($departments as $key => $department) {
                $departments[$key]['employees'] = array_values($department['employees']);
            }

            $departments = collect(array_values($departments));

            $result['total'] = [
                'revenue_contract' => $total_revenue_contract,
                'commission_month' => $total_commission_month
            ];
            Cache::put('total', $result['total'], now()->addMinutes($minute_cache));
            Cache::put('summary_departments', $summary_departments, now()->addMinutes($minute_cache));
            Cache::put('departments', $departments, now()->addMinutes($minute_cache));
        }
        $paginate = new LengthAwarePaginator($departments->forPage($request->current_page, $request->per_page)->values()->all(), $departments->count(), $request->per_page, $request->current_page);
        $result['data'] = $paginate;
        return $this->responseSuccess($result);

    }

    public function commissionMonthEmployeeDetail(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của bộ phận'),
        ];

        $minute_cache = 5;
        $reload = $request->reload;

        $data_contracts = AccountDetail::getCommissionEmployee($request, $permissions, 'contract_employee');
        $data_invoices = AccountDetail::getCommissionEmployee($request, $permissions, 'invoice_employee');
        $data_bills = AccountDetail::getCommissionEmployee($request, $permissions, 'bill_employee');

        $revenue_contracts = AccountDetail::getRevenueContract($request, $permissions);
        $revenue_invoices = AccountDetail::getRevenueContract($request, $permissions, 'invoice_employee_revenue');
        $revenue_bills = AccountDetail::getRevenueContract($request, $permissions, 'bill_employee_revenue');

        $contracts = AccountDetail::getEmployeeCommissionContracts($request, $permissions, 'query');
        $rule_contracts = AccountDetail::getEmployeeCommissionRuleContracts($request, $permissions, 'query');
        $collections = $contracts->union($rule_contracts)->get()->unique('key_group');

        $data['total'] = Cache::get('total_detail');
        if ($reload == 'true' || !$data['total']) {
            $revenue_contract = 0;
            $commission_month = 0;
            foreach ($collections as $key => $item) {
                if ($item->contract_type == 3) {
                    $data_invoice = $data_invoices[$item->key_group] ?? null;
                    $data_bill = $data_bills[$item->key_group] ?? null;
                    $item_commission_month = ($data_invoice['has_335_month'] ?? 0) + ($data_bill['has_335_month'] ?? 0);
                    if ($item_commission_month <= 0) {
                        $collections->forget($key);
                        continue;
                    }
                    $revenue_invoice = $revenue_invoices[$item->key_group] ?? null;
                    $revenue_bill = $revenue_bills[$item->key_group] ?? null;
                    $revenue_contract += ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0);
                    $commission_month += $item_commission_month;
                } else {
                    $data_contract = $data_contracts[$item->key_group] ?? null;
                    $item_commission_month = $data_contract['has_335_month'] ?? 0;
                    if ($item_commission_month <= 0) {
                        $collections->forget($key);
                        continue;
                    }
                    $data_revenue_contract = $revenue_contracts[$item->key_group] ?? null;
                    $revenue_contract += $data_revenue_contract['revenue_contract'] ?? 0;
                    $commission_month += $item_commission_month;
                }
            }

            $data['total'] = [
                'revenue_contract' => $revenue_contract,
                'commission_month' => $commission_month,
            ];
            Cache::put('total_detail', $data['total'], now()->addMinutes($minute_cache));
        }

        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $paginate_collections = $paginate->getCollection();
        foreach ($paginate_collections as $item) {
            if ($item->contract_type == 3) {
                $data_invoice = $data_invoices[$item->key_group] ?? null;
                $data_bill = $data_bills[$item->key_group] ?? null;
                $revenue_invoice = $revenue_invoices[$item->key_group] ?? null;
                $revenue_bill = $revenue_bills[$item->key_group] ?? null;
                $export_id = $item->billable_id ?? $item->invoiceable_id ?? null;
                $export_type = $item->billable_type ?? $item->invoiceable_type ?? null;

                if ($export_type == ProductExport::class) {
                    $export = ProductExport::query()->with(['parent'])->find($export_id);
                    $item->date_accounting = $export->approved_time;
                } else {
                    $export = BorrowSell::query()->with(['parent'])->find($export_id);
                    $item->date_accounting = $export->created_at;
                }
                $item->export_link = $export ? $export->link : null;
                $item->export_requestable_link = $export->parent->link;

                $revenue_contract = ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0);
                $commission_month = ($data_invoice['has_335_month'] ?? 0) + ($data_bill['has_335_month'] ?? 0);
            } else {
                $data_contract = $data_contracts[$item->key_group] ?? null;
                $data_revenue_contract = $revenue_contracts[$item->key_group] ?? null;
                $revenue_contract = $data_revenue_contract['revenue_contract'] ?? 0;
                $commission_month = $data_contract['has_335_month'] ?? 0;
            }
            if ($item->contractable_type == Contract::class) {
                $contract = Contract::query()->with(['customer'])->find($item->contractable_id);
            } else if ($item->contractable_type == ServiceContract::class) {
                $contract = ServiceContract::query()->with(['customer'])->find($item->contractable_id);
            } else {
                $contract = ProjectContract::query()->with(['customer'])->find($item->contractable_id);
            }
            $item->contract_link = $contract->link;
            $item->customer_name = $contract->customer_name;
            $item->customer_code = $contract->customer->code;
            $item->revenue_contract = $revenue_contract;
            $item->commission_month = $commission_month;
        }
        $paginate->setCollection($paginate_collections->values());


        $data['data'] = $paginate;
        return $this->responseSuccess($data);
    }

    // báo cáo xử lý nợ xấu
    public function handleDebtBad()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của bộ phận'),
        ];

        return view($this->view . '.handle_debt_bad', compact('permissions'));
    }

    public function handleDebtBadSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của bộ phận'),
        ];

        $service = new HandleDebtBadReportService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        $summary = $service->getIndex($data, $request);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        if ($request->type == 1) {
            $collection = $service->render1($paginate->getCollection(), $summary);
        }
        if ($request->type == 2) {
            $collection = $service->render2($paginate->getCollection(), $summary);
        }

        $paginate->setCollection($collection);

        $result['data'] = $paginate;
        $result['total'] = $service->getData($request, $permissions, 'total');
        return $this->responseSuccess($result);
    }

    public function handleDebtBadPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $service = new HandleDebtBadReportService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        $summary = $service->getIndex($data, $request);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        if ($request->type == 1) {
            $collection = $service->render1($paginate->getCollection(), $summary);
        }
        if ($request->type == 2) {
            $collection = $service->render2($paginate->getCollection(), $summary);
        }

        $paginate->setCollection($collection);

        $result['data'] = $paginate;
        $result['total'] = collect($service->getData($request, $permissions, 'total'));

        $result['CHI_TIET'] = (new HandleDebtBadReportService())->getTable($result, $request->type);
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_XU_LY_NO_XAU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function handleDebtBadExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo xử lý nợ xấu của bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $service = new HandleDebtBadReportService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        $summary = $service->getIndex($data, $request);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        if ($request->type == 1) {
            $collection = $service->render1($paginate->getCollection(), $summary);
        }
        if ($request->type == 2) {
            $collection = $service->render2($paginate->getCollection(), $summary);
        }

        $paginate->setCollection($collection);

        $result['data'] = $paginate;
        $result['total'] = collect($service->getData($request, $permissions, 'total'));

        $result['CHI_TIET'] = (new HandleDebtBadReportService())->getTable($result, $request->type);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        if ($request->type == 2) {
            $result['COLSPAN'] = 8;
        } else {
            $result['COLSPAN'] = 7;
        }

        return (new HandleDebtBadReportExcel())
            ->forData($result)
            ->download('bao_cao_xu_ly_no_xau.xlsx');
    }

    // báo cáo xử lý công nợ quá hạn
    public function handleDebtOverDue()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của bộ phận'),
        ];

        return view($this->view . '.handle_debt_over_due', compact('permissions'));
    }

    public function handleDebtOverDueSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của bộ phận'),
        ];
        $service = new HandleDebtOverDueService();
        // tinh tong
        $data = $service->getData($request, $permissions);
        $summary = $service->getIndex($data, $request);
        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        if ($request->type == 1) {
            $collection = $service->render1($paginate->getCollection(), $summary);
        }
        if ($request->type == 2) {
            $collection = $service->render2($paginate->getCollection(), $summary);
        }
        $paginate->setCollection($collection);
        $result['data'] = $paginate;
        $result['total'] = $service->getData($request, $permissions, 'total');
        return $this->responseSuccess($result);
    }

    public function handleDebtOverDuePrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');

        $service = new HandleDebtOverDueService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        $summary = $service->getIndex($data, $request);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        if ($request->type == 1) {
            $collection = $service->render1($paginate->getCollection(), $summary);
        }
        if ($request->type == 2) {
            $collection = $service->render2($paginate->getCollection(), $summary);
        }

        $paginate->setCollection($collection);

        $result['data'] = $paginate;
        $result['total'] = collect($service->getData($request, $permissions, 'total'));

        $result['CHI_TIET'] = (new HandleDebtOverDueService())->getTable($result);
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_CONG_NO_QUA_HAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function handleDebtOverDueExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo xử lý nợ quá hạn của bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');

        $service = new HandleDebtOverDueService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        $summary = $service->getIndex($data, $request);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        if ($request->type == 1) {
            $collection = $service->render1($paginate->getCollection(), $summary);
        }
        if ($request->type == 2) {
            $collection = $service->render2($paginate->getCollection(), $summary);
        }

        $paginate->setCollection($collection);

        $result['data'] = $paginate;
        $result['total'] = collect($service->getData($request, $permissions, 'total'));

        $result['CHI_TIET'] = (new HandleDebtOverDueService())->getTable($result);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['COLSPAN'] = 8;

        return (new HandleDebtOverDueExcel())
            ->forData($result)
            ->download('bao_cao_cong_no_qua_han.xlsx');
    }

    // báo cáo xử lý công nợ quá hạn
    public function warningDebtDueDate()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo công ty'),
            'is_department' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo phòng ban'),
            'is_part' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo bộ phận'),
        ];

        return view($this->view . '.warning_debt_due_date', compact('permissions'));
    }

    public function warningDebtDueDateSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo công ty'),
            'is_department' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo phòng ban'),
            'is_part' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo bộ phận'),
        ];

        $service = new WarningDebtDueDateService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        $summary = $service->getIndex($data, $request);
        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        $collection = $service->render($paginate->getCollection(), $summary);

        $paginate->setCollection($collection);

        $result['data'] = $paginate;
        $result['total'] = $service->getData($request, $permissions, 'total');
        return $this->responseSuccess($result);
    }

    public function warningDebtDueDatePrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo công ty'),
            'is_department' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo phòng ban'),
            'is_part' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo bộ phận'),
        ];
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $service = new WarningDebtDueDateService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        $summary = $service->getIndex($data, $request);
        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        $collection = $service->render($paginate->getCollection(), $summary);

        $paginate->setCollection($collection);

        $result['data'] = $paginate;
        $result['total'] = collect($service->getData($request, $permissions, 'total'));

        $result['CHI_TIET'] = (new WarningDebtDueDateService())->getTable($result);
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::CANH_BAO_CONG_NO_DEN_HAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function warningDebtDueDateExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo công ty'),
            'is_department' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo phòng ban'),
            'is_part' => auth()->user()->can('Xem cảnh báo thu nợ đến hạn theo bộ phận'),
        ];
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $service = new WarningDebtDueDateService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        $summary = $service->getIndex($data, $request);
        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        $collection = $service->render($paginate->getCollection(), $summary);

        $paginate->setCollection($collection);

        $result['data'] = $paginate;
        $result['total'] = collect($service->getData($request, $permissions, 'total'));

        $result['CHI_TIET'] = (new WarningDebtDueDateService())->getTable($result);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['COLSPAN'] = 4;

        return (new WarningDebtDueDateExcel())
            ->forData($result)
            ->download('canh_bao_cong_no_den_han.xlsx');
    }

    public function revenueCommission(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo doanh thu tính hoa hồng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh thu tính hoa hồng của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh thu tính hoa hồng của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh thu tính hoa hồng của bộ phận'),
        ];

        return view($this->view . '.revenue_commission', compact('permissions'));
    }

    public function revenueCommissionSearchData(Request $request)
    {
        $reload = $request->reload;
        $minute_cache = 2;
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo doanh thu tính hoa hồng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh thu tính hoa hồng của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh thu tính hoa hồng của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh thu tính hoa hồng của bộ phận'),
        ];
        $revenue_contracts = Cache::get('revenue_contracts');
        if ($reload == 'true' || !$revenue_contracts) {
            $revenue_contracts = AccountDetail::getRevenueContract($request, $permissions);
            Cache::put('revenue_contracts', $revenue_contracts, now()->addMinutes($minute_cache));
        }
        $revenue_invoices = AccountDetail::getRevenueContract($request, $permissions, 'invoice_employee_revenue');
        $revenue_bills = AccountDetail::getRevenueContract($request, $permissions, 'bill_employee_revenue');

        $commission_contract_employees = Cache::get('commission_contract_employees');
        if ($reload == 'true' || !$commission_contract_employees) {
            $commission_contract_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'contract_employee');
            Cache::put('commission_contract_employees', $commission_contract_employees, now()->addMinutes($minute_cache));
        }
        $commission_invoice_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'invoice_employee');
        $commission_bill_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'bill_employee');
        $support_accounting_employees = SupportAccountingEmployee::getForRevenueCommission();

        $collections = Cache::get('collections');
        if ($reload == 'true' || !$commission_contract_employees) {
            $contracts = AccountDetail::getEmployeeCommissionContracts($request, $permissions, 'query');
            $rule_contracts = AccountDetail::getEmployeeCommissionRuleContracts($request, $permissions, 'query');
            $collections = $contracts->union($rule_contracts)->get()->unique('key_group');
            Cache::put('collections', $collections, now()->addMinutes($minute_cache));
        }

        $params = compact([
            'revenue_contracts', 'revenue_invoices', 'revenue_bills',
            'commission_contract_employees', 'commission_invoice_employees', 'commission_bill_employees',
            'support_accounting_employees'
        ]);

        $service = new RevenueCommissionService($params);

        // tinh tong
        $summary = Cache::get('summary');
        $summary_department = Cache::get('summary_department');
        $summary_employee = Cache::get('summary_employee');
        $new_collections = Cache::get('new_collections');
        if ($reload == 'true' || !$summary || !$summary_department || !$summary_employee) {
            $summary = [];
            $summary_department = [];
            $summary_employee = [];
            list($summary, $summary_department, $summary_employee, $new_collections) = $service->summary($collections);
            Cache::put('summary', $summary, now()->addMinutes($minute_cache));
            Cache::put('summary_department', $summary_department, now()->addMinutes($minute_cache));
            Cache::put('summary_employee', $summary_employee, now()->addMinutes($minute_cache));
            Cache::put('new_collections', $new_collections, now()->addMinutes($minute_cache));
        }

        $paginate = new LengthAwarePaginator($new_collections->forPage($request->current_page, $request->per_page)->values()->all(), $new_collections->count(), $request->per_page, $request->current_page);
        $data = $service->renderRevenueCommission($paginate->getCollection(), $summary_department, $summary_employee);
        $paginate->setCollection($data);
        $result['data'] = $paginate;
        $result['total'] = $summary;
        return $this->responseSuccess($result);

    }

    // in báo cáo hoa hồng tháng nhân viên
    public function printCommissionMonthEmployee(Request $request)
    {
        $result = (new CommissionMonthEmployeePrint())->getTable($request);

        $data['CHI_TIET'] = $result;
        $data['CONG_TY'] = Company::query()->find($request->company_id)->name ?? '';
        $data['PHONG_BAN'] = Department::query()->find($request->department_id)->name ?? '';
        $data['BO_PHAN'] = Part::query()->find($request->part_id)->name ?? '';
        $data['NAM'] = $request->year;
        $data['THANG'] = $request->month;
        $data['TU_NGAY'] = $request->date_from;
        $data['DEN_NGAY'] = $request->date_to;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::HOA_HONG_THANG_THEO_NHAN_VIEN);
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    // in báo cáo chi tiết hoa hồng tháng nhân viên
    public function printCommissionMonthEmployeeDetail(Request $request)
    {
        $result = (new CommissionMonthEmployeeDetailPrint())->getTable($request);

        $data['CHI_TIET'] = $result;
        $data['CONG_TY'] = Company::query()->find($request->company_id)->name ?? '';
        $data['PHONG_BAN'] = Department::query()->find($request->department_id)->name ?? '';
        $data['BO_PHAN'] = Part::query()->find($request->part_id)->name ?? '';
        $data['NAM'] = $request->year;
        $data['THANG'] = $request->month;
        $data['TU_NGAY'] = $request->date_from;
        $data['DEN_NGAY'] = $request->date_to;
        $data['NHAN_VIEN'] = Employee::query()->find($request->employee_id)->info->fullname;
        $data['KHACH_HANG'] = Customer::query()->find($request->customer_id)->name ?? '' ;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::HOA_HONG_THANG_THEO_NHAN_VIEN_CHI_TIET);
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    // xuất báo cáo hoa hồng tháng nhân viên
    public function exportCommissionMonthEmployee(Request $request)
    {
        list($result, $count) = (new CommissionMonthEmployeePrint())->getTable4Excel($request);
        $data['CHI_TIET'] = $result;

        return (new CommissionMonthEmployeeExcel())
            ->forData($data, $request, $count)
            ->download('hoa_hong_thang_nhan_vien.xlsx');
    }

//    // xuất chi tiết báo cáo hoa hồng tháng nhân viên
//    public function exportCommissionMonthEmployeeDetail(Request $request)
//    {
//        list($result, $count) = (new CommissionMonthEmployeePrint())->getTable4Excel($request);
//        $data['CHI_TIET'] = $result;
//
//        return (new CommissionMonthEmployeeExcel())
//            ->forData($data, $request, $count)
//            ->download('hoa_hong_thang_nhan_vien.xlsx');
//    }

    // in báo cáo doanh thu tính hoa hồng
    public function printRevenueCommission(Request $request)
    {
        $result = (new RevenueCommissionPrint())->getTable($request);

        $data['CHI_TIET'] = $result;
        $data['CONG_TY'] = Company::query()->find($request->company_id)->name ?? '';
        $data['PHONG_BAN'] = Department::query()->find($request->department_id)->name ?? '';
        $data['BO_PHAN'] = Part::query()->find($request->part_id)->name ?? '';
        $data['NHAN_VIEN'] = Employee::query()->find($request->employee_id) ? Employee::query()->find($request->employee_id)->info->fullname : '';

        $data['TU_NGAY'] = $request->date_from;
        $data['DEN_NGAY'] = $request->date_to;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::BAO_CAO_DOANH_THU_TINH_HOA_HONG);
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    // xuất báo cáo doanh thu tính hoa hồng
    public function exportRevenueCommission(Request $request)
    {
        list($result, $count) = (new RevenueCommissionPrint())->getTable4Excel($request);
        $data['CHI_TIET'] = $result;

        return (new RevenueCommissionExcel())
            ->forData($data, $request, $count)
            ->download('bao_cao_doanh_thu_tinh_hoa_hong.xlsx');
    }

    // in báo cáo doanh thu hợp đồng hiệu lực
    public function printRevenueContractValid(Request $request)
    {
        $result = (new RevenueContractValidPrint())->getTable($request);

        $data['CHI_TIET'] = $result;
        $data['CONG_TY'] = Company::query()->find($request->company_id)->name ?? '';
        $data['PHONG_BAN'] = Department::query()->find($request->department_id)->name ?? '';
        $data['BO_PHAN'] = Part::query()->find($request->part_id)->name ?? '';
        $data['NHAN_VIEN'] = Employee::query()->find($request->employee_id) ? Employee::query()->find($request->employee_id)->info->fullname : '';

        $data['TU_NGAY'] = $request->date_from;
        $data['DEN_NGAY'] = $request->date_to;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::BAO_CAO_DOANH_THU_HOP_DONG_HIEU_LUC);
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    // xuất báo cáo doanh thu hợp đồng hiệu lực
    public function exportRevenueContractValid(Request $request)
    {
        list($result, $count) = (new RevenueContractValidPrint())->getTable4Excel($request);
        $data['CHI_TIET'] = $result;

        return (new RevenueContractValidExcel())
            ->forData($data, $request, $count)
            ->download('bao_cao_doanh_thu_hop_dong_hieu_luc.xlsx');
    }

    // in báo cáo theo dõi chỉ tiêu KD theo thời gian
    public function printRevenueContract(Request $request)
    {
        list($result, $count) = (new RevenueContractPrint())->getTable($request);

        $data['CHI_TIET'] = $result;
        $data['CONG_TY'] = Company::query()->find($request->company_id)->name ?? '';
        $data['PHONG_BAN'] = Department::query()->find($request->department_id)->name ?? '';
        $data['BO_PHAN'] = Part::query()->find($request->part_id)->name ?? '';
        $data['NHAN_VIEN'] = Employee::query()->find($request->employee_id) ? Employee::query()->find($request->employee_id)->info->fullname : '';

        $data['TU_NGAY'] = $request->date_from;
        $data['DEN_NGAY'] = $request->date_to;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::BAO_CAO_THEO_DOI_CHI_TIEU_KINH_DOANH);
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    // xuất báo cáo theo dõi chỉ tiêu KD theo thời gian
    public function exportRevenueContract(Request $request)
    {
        list($result, $count) = (new RevenueContractPrint())->getTable4Excel($request);

        $data['CHI_TIET'] = $result;
        $data['HEADER'] = Auth::user()->info->company->header;

        return (new RevenueContractExcel())
            ->forData($data, $request, $count)
            ->download('bao_cao_theo_doi_chi_tieu_KD.xlsx');

//        if ($count < 500) {
//            $data['CHI_TIET'] = $result;
//
//            return (new RevenueContractExcel())
//                ->forData($data, $request, $count)
//                ->download('bao_cao_theo_doi_chi_tieu_KD.xlsx');
//        } else {
//            RevenueContractReportMailJob::dispatch(auth()->user(), $request);
//            $message = array(
//                "message" => "Báo cáo theo dõi chỉ tiêu sẽ gửi về mail sau ít phút!",
//                "alert-type" => "success"
//            );
//
//            return redirect()->back()->with($message);
//        }

    }

    // bao cao pt lai/lo theo hop dong
    public function analysisProfitContract() {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của công ty'),
            'is_department' => false,
            'is_part' => false,
        ];

        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }

        return view($this->view . '.analysis_profit_contract', compact('permissions'));
    }

    public function analysisProfitContractSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của công ty'),
            'is_department' => false,
            'is_part' => false,
        ];

        $service = new AnalysisProfitContractService($permissions);

        // tính tổng
        $collections = $service->getData($request, false);
        list($summary, $orders, $collections) = $service->getTotal($request, $collections);

        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);

        $collection = $paginate->getCollection();
        $new_collection = $service->render($collection, $orders);
        $paginate->setCollection($new_collection);

        $result = [
            'data' => $paginate,
            'summary' => $summary
        ];

        return $this->responseSuccess($result);
    }
    // bao cao thực hiện hợp đồng
    public function monitorContractImplement() {
        $price_types = PriceType::query()->get();
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - bộ phận'),
        ];
        return view($this->view . '.monitor_contract_implement', compact('permissions'));
    }

    public function monitorContractImplementSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - bộ phận'),
        ];

        $service = new MonitorContractImplementService($permissions);
        // dữ liệu hợp đồng
        $collections = $service->getData($request);
        $summary = [
            'total_after_vat' => $collections->sum('total_after_vat'),
            'revenue_contract' => $collections->sum('revenue_contract'),
            'standard_amount' => $collections->sum('standard_amount'),
            'standard_amount_export' => $collections->sum('standard_amount_export'),
            'standard_amount_exported' => $collections->sum('standard_amount_exported'),
            'income_money' => $collections->sum('income_money'),
            'income_remain' => $collections->sum('income_remain'),
            'income' => $collections->sum('income'),
            'incomed' => $collections->sum('incomed')
        ];

        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $collection = $paginate->getCollection();
        $new_collection = $service->render($collection);
        $paginate->setCollection($new_collection);

        $result = [
            'data' => $paginate,
            'summary' => $summary
        ];

        return $this->responseSuccess($result);
    }

    public function monitorContractImplementPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - theo bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $service = new MonitorContractImplementService($permissions);
        // dữ liệu hợp đồng
        $collections = $service->getData($request);
        $summary = [
            'total_after_vat' => $collections->sum('total_after_vat'),
            'revenue_contract' => $collections->sum('revenue_contract'),
            'standard_amount' => $collections->sum('standard_amount'),
            'standard_amount_export' => $collections->sum('standard_amount_export'),
            'standard_amount_exported' => $collections->sum('standard_amount_exported'),
            'income_money' => $collections->sum('income_money'),
            'income_remain' => $collections->sum('income_remain'),
            'income' => $collections->sum('income'),
            'incomed' => $collections->sum('incomed')
        ];

        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $collection = $paginate->getCollection();
        $new_collection = $service->render($collection);
        $paginate->setCollection($new_collection);

        $json = [
            'data' => $paginate,
            'summary' => $summary
        ];

        $result['CHI_TIET'] = MonitorContractImplementService::getTable($json);
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THEO_DOI_THUC_HIEN_HOP_DONG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function monitorContractImplementExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo theo dõi thực hiện hợp đồng - theo bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $service = new MonitorContractImplementService($permissions);
        // dữ liệu hợp đồng
        $collections = $service->getData($request);
        $summary = [
            'total_after_vat' => $collections->sum('total_after_vat'),
            'revenue_contract' => $collections->sum('revenue_contract'),
            'standard_amount' => $collections->sum('standard_amount'),
            'standard_amount_export' => $collections->sum('standard_amount_export'),
            'standard_amount_exported' => $collections->sum('standard_amount_exported'),
            'income_money' => $collections->sum('income_money'),
            'income_remain' => $collections->sum('income_remain'),
            'income' => $collections->sum('income'),
            'incomed' => $collections->sum('incomed')
        ];

        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $collection = $paginate->getCollection();
        $new_collection = $service->render($collection);
        $paginate->setCollection($new_collection);

        $json = [
            'data' => $paginate,
            'summary' => $summary
        ];

        $count = $new_collection->count() + $new_collection->reduce(function($acc, $cur) {
            return $acc + count($cur['employees']) + collect($cur['employees'])->reduce(function($acc1, $cur1) {
                return $acc1 + count($cur1['contracts']);
            }, 0);
        },0);

        $result['CHI_TIET'] = MonitorContractImplementService::getTable($json, 'export');
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo theo dõi thực hiện hợp đồng';
        $result['COLSPAN'] = 12;
        $result['count_data'] = $count;

        return (new RevenueStandardServiceReportExcel())
            ->forData($result)
            ->download('bao_cao_theo_doi_thuc_hien_hop_dong.xlsx');
    }

    // bao cao doanh số tiêu chuẩn theo nhân viên
    public function revenueStandardEmployee() {
        $price_types = PriceType::query()->get();
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - bộ phận'),
        ];

        return view($this->view . '.revenue_standard_employee', compact('permissions', 'price_types'));
    }

    public function revenueStandardEmployeeSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - bộ phận'),
        ];
        $price_types = PriceType::query()->get();
        $service = new RevenueStandardEmployeeService($permissions, $price_types);
        // dữ liệu hợp đồng
        if ($permissions['is_company'] || $permissions['is_all_company']) {
            $level_show = 1;
        } else if ($permissions['is_department'] || $permissions['is_part']) {
            $level_show = 2;
        } else {
            $level_show = 3;
        }
        $level_show = $request->level_show ?? $level_show;
        $collections = $service->getData($request, $level_show);
        $summary = [
            'total_before_vat' => $collections->sum('total_before_vat'),
            'net_amount' => $collections->sum('net_amount'),
            'standard_amount' => $collections->sum('standard_amount'),
            'standard_amount_annex' => $collections->sum('standard_amount_annex'),
            'standard_amount_return' => $collections->sum('standard_amount_return'),
            'standard_remain' => $collections->sum('standard_remain')
        ];
        foreach ($price_types as $price_type) {
            $key = 'standard_'.$price_type->id;
            $summary[$key] = $collections->sum($key);
        }

        $indexData = [];
        if ($request->reload) {
            foreach ($collections as $item) {
                $department_id = $item->department_id;
                if ($department_id) {
                    if (!isset($indexData[$department_id])) {
                        $indexData[$department_id] = ['index' => count($indexData) + 1, 'employees' => []];
                    };
                    $employees = $indexData[$department_id]['employees'];
                    if (!isset($employees[$item->employee_id])) {
                        $employees[$item->employee_id] = ['index' => count($employees) + 1, 'contracts' => []];
                    }
                    $contracts = $employees[$item->employee_id]['contracts'];
                    if (!isset($contracts[$item->contract_id])) {
                        $contracts[$item->contract_id] = ['index' => count($contracts) + 1];
                    }
                    $employees[$item->employee_id]['contracts'] = $contracts;
                    $indexData[$department_id]['employees'] = $employees;
                }
            }
        }


        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $collection = $paginate->getCollection();
        $new_collection = $service->render($collection, $price_types, $level_show);
        $paginate->setCollection($new_collection);

        $result = [
            'data' => $paginate,
            'summary' => $summary,
            'indexData' => $indexData
        ];

        return $this->responseSuccess($result);
    }

    public function revenueStandardEmployeePrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - theo bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $price_types = PriceType::query()->get();
        $service = new RevenueStandardEmployeeService($permissions, $price_types);
        // dữ liệu hợp đồng
        $collections = $service->getData($request);
        $summary = [
            'total_before_vat' => $collections->sum('total_before_vat'),
            'net_amount' => $collections->sum('net_amount'),
            'standard_amount' => $collections->sum('standard_amount'),
            'standard_amount_annex' => $collections->sum('standard_amount_annex'),
            'standard_amount_return' => $collections->sum('standard_amount_return'),
            'standard_remain' => $collections->sum('standard_remain')
        ];
        foreach ($price_types as $price_type) {
            $key = 'standard_'.$price_type->id;
            $summary[$key] = $collections->sum($key);
        }
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $collection = $paginate->getCollection();
        $new_collection = $service->render($collection, $price_types);
        $paginate->setCollection($new_collection);

        $json = [
            'data' => $paginate,
            'summary' => $summary
        ];

        $result['CHI_TIET'] = RevenueStandardEmployeeService::getTable($json, $price_types, $request);
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_DOANH_SO_TIEU_CHUAN_THEO_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function revenueStandardEmployeeExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số tiêu chuẩn theo nhân viên - theo bộ phận'),
        ];
        $request['date_from'] = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request['date_to'] = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $price_types = PriceType::query()->get();
        $service = new RevenueStandardEmployeeService($permissions, $price_types);
        // dữ liệu hợp đồng
        $collections = $service->getData($request);
        $summary = [
            'total_before_vat' => $collections->sum('total_before_vat'),
            'net_amount' => $collections->sum('net_amount'),
            'standard_amount' => $collections->sum('standard_amount'),
            'standard_amount_annex' => $collections->sum('standard_amount_annex'),
            'standard_amount_return' => $collections->sum('standard_amount_return'),
            'standard_remain' => $collections->sum('standard_remain')
        ];
        foreach ($price_types as $price_type) {
            $key = 'standard_'.$price_type->id;
            $summary[$key] = $collections->sum($key);
        }
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $collection = $paginate->getCollection();
        $new_collection = $service->render($collection, $price_types);
        $paginate->setCollection($new_collection);

        $json = [
            'data' => $paginate,
            'summary' => $summary
        ];

        $result['CHI_TIET'] = RevenueStandardEmployeeService::getTable($json, $price_types, $request);
        $result['TU_NGAY'] = Carbon::parse($request->date_from)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo doanh số tiêu chuẩn theo nhân viên';
        $result['COLSPAN'] = 14;
        $result['WIDTH'] = 1410 + (120 * count($price_types));

        return (new RevenueStandardServiceReportExcel())
            ->forData($result)
            ->download('bao_cao_doanh_so_tieu_chuan_theo_nhan_vien.xlsx');
    }

    // bao cao chi tiet doanh so tieeu chuan theo 1 hop dong
    public function revenueStandardContract() {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo bộ phận'),
        ];
        return view($this->view . '.revenue_standard_contract', compact('permissions'));
    }

    public function revenueStandardContractSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo bộ phận'),
        ];
        $service = new RevenueStandardContractService($permissions);
        // dữ liệu hợp đồng
        $contract = $service->getDataContract($request);
        // dữ liệu phụ lục bổ sung
        $addition_annexs = $service->getDataAdditionAnnex($request);
        // dữ liệu phụ lục giảm
        $annexs = $service->getDataAnnex($request);
        // dữ liệu nhập trả lại
        $returns = $service->getDataContractReturn($request);
        $result = [
            'contract' => $contract,
            'addition_annexs' => $addition_annexs,
            'annexs' => $annexs,
            'returns' => $returns,
        ];

        return $this->responseSuccess($result);
    }

    public function revenueStandardContractPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo bộ phận'),
        ];
        $service = new RevenueStandardContractService($permissions);
        // dữ liệu hợp đồng
        $contract = $service->getDataContract($request);
        // dữ liệu phụ lục bổ sung
        $addition_annexs = $service->getDataAdditionAnnex($request);
        // dữ liệu phụ lục giảm
        $annexs = $service->getDataAnnex($request);
        // dữ liệu nhập trả lại
        $returns = $service->getDataContractReturn($request);
        $json = [
            'contract' => $contract,
            'addition_annexs' => $addition_annexs,
            'annexs' => $annexs,
            'returns' => $returns,
        ];

        $result['CHI_TIET'] = RevenueStandardContractService::getTable($json);
        $result['HOP_DONG'] = $request->contract_code;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_CHI_TIET_DOANH_SO_TIEU_CHUAN_THEO_HOP_DONG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function revenueStandardContractExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo bộ phận'),
        ];
        $service = new RevenueStandardContractService($permissions);
        // dữ liệu hợp đồng
        $contract = $service->getDataContract($request);
        // dữ liệu phụ lục bổ sung
        $addition_annexs = $service->getDataAdditionAnnex($request);
        // dữ liệu phụ lục giảm
        $annexs = $service->getDataAnnex($request);
        // dữ liệu nhập trả lại
        $returns = $service->getDataContractReturn($request);
        $json = [
            'contract' => $contract,
            'addition_annexs' => $addition_annexs,
            'annexs' => $annexs,
            'returns' => $returns,
        ];

        $result['CHI_TIET'] = RevenueStandardContractService::getTable($json);
        $result['HOP_DONG'] = $request->contract_code;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo chi tiết doanh số tiêu chuẩn theo hợp đồng';
        $result['COLSPAN'] = 14;

        return (new RevenueStandardServiceReportExcel())
            ->forData($result)
            ->download('bao_cao_chi_tiet_doanh_so_tieu_chuan_theo_hop_dong.xlsx');
    }

    // báo cáo doanh thu theo nhân viên
    public function bySalesStaff() {
        $price_types = PriceType::query()->get();
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận'),
        ];
        return view($this->view . '.by_sales_staff', compact('permissions'));
    }

    public function bySalesStaffSearchData(Request $request)
    {
        ini_set('max_execution_time', -1);
        try {
                $permissions = [
                    'is_all_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty'),
                    'is_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty'),
                    'is_department' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban'),
                    'is_part' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận'),
                ];
                $service = new BySalesStaffService($permissions);
                if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
                    // dữ liệu hợp đồng
                    $datas = $service->getData($request);
                } else {
                    // dữ liệu hợp đồng
                    $datas = $service->getDataEmployee($request);
                }
                $collections = collect($datas);
                $summary = [
                    'total_product_before_vat' =>(int)  $collections->sum('total_product_before_vat') ?? 0,
                    'total_actual_revenue' => (int) $collections->sum('total_actual_revenue') ?? 0,
                    'commission_sale' => (int) $collections->sum('commission_sale') ?? 0,
                    'settlement_commission_sale' => (int)  $collections->sum('settlement_commission_sale') ?? 0,
                ];

                $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
                $result = [
                    'data' => $paginate,
                    'summary' => $summary
                ];

                return $this->responseSuccess($result);
        } catch (Exception $e) {
            dd($e);
        }
    }

    public function bySalesStaffPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận'),
        ];
        $request->date_from = DateTime::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request->date_to = DateTime::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $service = new BySalesStaffService($permissions);
        if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
            // dữ liệu hợp đồng
            $datas = $service->getData($request);
        } else {
            // dữ liệu hợp đồng
            $datas = $service->getDataEmployee($request);
        }
        $collections = collect($datas);
        $summary = [
            'total_product_before_vat' =>(int)  $collections->sum('total_product_before_vat') ?? 0,
            'total_actual_revenue' => (int) $collections->sum('total_actual_revenue') ?? 0,
            'commission_sale' => (int) $collections->sum('commission_sale') ?? 0,
            'settlement_commission_sale' => (int)  $collections->sum('settlement_commission_sale') ?? 0,
        ];

        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $paginate,
            'summary' => $summary
        ];

        $result['CHI_TIET'] = (new BySalesStaffService($permissions))->getTable($json, $request->type);
        $result['TU_NGAY'] = DateTime::createFromFormat('Y-m-d', $request->date_from)->format('d/m/Y');;
        $result['DEN_NGAY'] = DateTime::createFromFormat('Y-m-d', $request->date_to)->format('d/m/Y');
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_DOANH_SO_THEO_NHAN_VIEN_KINH_DOANH)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function bySalesStaffExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận'),
        ];
        $request->date_from = DateTime::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
        $request->date_to = DateTime::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
        $service = new BySalesStaffService($permissions);
        if ($permissions['is_all_company'] || $permissions['is_company'] || $permissions['is_department'] || $permissions['is_part']) {
            // dữ liệu hợp đồng
            $datas = $service->getData($request);
        } else {
            // dữ liệu hợp đồng
            $datas = $service->getDataEmployee($request);
        }
        $collections = collect($datas);
        $summary = [
            'total_product_before_vat' =>(int)  $collections->sum('total_product_before_vat') ?? 0,
            'total_actual_revenue' => (int) $collections->sum('total_actual_revenue') ?? 0,
            'commission_sale' => (int) $collections->sum('commission_sale') ?? 0,
            'settlement_commission_sale' => (int)  $collections->sum('settlement_commission_sale') ?? 0,
        ];

        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $paginate,
            'summary' => $summary
        ];
        $count = count($json['data']) + $json['data']->reduce(function($acc, $cur) {
            return $acc + count($cur['employee']);
        }, 0);

        if ($count < 1000) {
            $result['CHI_TIET'] = (new BySalesStaffService($permissions))->getTable4Export($json, $request->type);
            $result['TU_NGAY'] = DateTime::createFromFormat('Y-m-d', $request->date_from)->format('d/m/Y');;
            $result['DEN_NGAY'] = DateTime::createFromFormat('Y-m-d', $request->date_to)->format('d/m/Y');
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'Báo cáo doanh số theo nhân viên kinh doanh';
            $result['COLSPAN'] = 6;

            return (new BySalesStaffServiceExcel())
                ->forData($result, $count)
                ->download('bao_cao_doanh_so_theo_nhan_vien_kinh_doanh.xlsx');
        } else {
            $user = auth()->user();
            BySalesStaffServiceMailJob::dispatch($user, $json, $request, $count);
            $message = array(
                "message" => "Báo cáo doanh số theo nhân viên kinh doanh sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }

    }

    public function bySalesStaffSearch(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận'),
        ];
        $service = new BySalesStaffService($permissions);
        if ($request->type == 1) {
            $firm_ids = $request->firm_ids ?? [];
            $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getContractData($request, $firm_ids, $wr_ids);
            $summary = [
                'total_product_before_vat' =>(int)  $collections->sum('total_product_before_vat') ?? 0,
            ];
        } elseif ($request->type == 2) {
            $firm_ids = $request->firm_ids ?? [];
            $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getActualRevenue($request, $firm_ids, $wr_ids);
            $summary = [
                'total_actual_revenue' => (int) $collections->sum('total_actual_revenue') ?? 0,
            ];
        } elseif ($request->type == 3) {
            $firm_ids = $request->firm_ids ?? [];
            $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getSupportAccounting($request, $firm_ids, $wr_ids);
            $summary = [
                'commission_sale' => (int) $collections->sum('commission_sale') ?? 0,
            ];
        } elseif ($request->type == 4) {
            // $firm_ids = $request->firm_ids ?? [];
            // $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getSettlementContract($request);
            $summary = [
                'settlement_commission_sale' => (int)  $collections->sum('settlement_commission_sale') ?? 0,
            ];
        }
        $paginate = new LengthAwarePaginator($collections->forPage($request->current_page, $request->per_page)->values()->all(), $collections->count(), $request->per_page, $request->current_page);
        $result = [
            'data' => $paginate,
            'summary' => $summary
        ];

        return $this->responseSuccess($result);
    }

    public function bySalesStaffPrintDetail(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận'),
        ];
        $service = new BySalesStaffService($permissions);
        if ($request->type == 1) {
            $firm_ids = $request->firm_ids ?? [];
            $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getContractData($request, $firm_ids, $wr_ids);
            $summary = [
                'total_product_before_vat' =>(int)  $collections->sum('total_product_before_vat') ?? 0,
            ];

            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG TRƯỚC THUẾ';

        } elseif ($request->type == 2) {
            $firm_ids = $request->firm_ids ?? [];
            $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getActualRevenue($request, $firm_ids, $wr_ids);
            $summary = [
                'total_actual_revenue' => (int) $collections->sum('total_actual_revenue') ?? 0,
            ];

            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG DOANH SỐ XUẤT HÀNG';

        } elseif ($request->type == 3) {
            $firm_ids = $request->firm_ids ?? [];
            $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getSupportAccounting($request, $firm_ids, $wr_ids);
            $summary = [
                'commission_sale' => (int) $collections->sum('commission_sale') ?? 0,
            ];

            $result['TITLE'] = 'DSTC HĐ CÓ HIỆU LỰC';

        } elseif ($request->type == 4) {
            // $firm_ids = $request->firm_ids ?? [];
            // $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getSettlementContract($request);
            $summary = [
                'settlement_commission_sale' => (int)  $collections->sum('settlement_commission_sale') ?? 0,
            ];

            $result['TITLE'] = 'DSTC HĐ QUYẾT TOÁN';

        }

        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = (new BySalesStaffService($permissions))->getTableDetail($collections, $summary, $request->type);

        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_DOANH_SO_THEO_NHAN_VIEN_KINH_DOANH_IN_CHI_TIET)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));

    }

    public function bySalesStaffExportDetail(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận'),
        ];
        $service = new BySalesStaffService($permissions);
        if ($request->type == 1) {
            $firm_ids = $request->firm_ids ?? [];
            $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getContractData($request, $firm_ids, $wr_ids);
            $summary = [
                'total_product_before_vat' =>(int)  $collections->sum('total_product_before_vat') ?? 0,
            ];

            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG TRƯỚC THUẾ';
            $result['COLSPAN'] = 5;

        } elseif ($request->type == 2) {
            $firm_ids = $request->firm_ids ?? [];
            $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getActualRevenue($request, $firm_ids, $wr_ids);
            $summary = [
                'total_actual_revenue' => (int) $collections->sum('total_actual_revenue') ?? 0,
            ];

            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG DOANH SỐ XUẤT HÀNG';
            $result['COLSPAN'] = 5;

        } elseif ($request->type == 3) {
            $firm_ids = $request->firm_ids ?? [];
            $wr_ids = $request->wr_ids ?? [];
            $collections = $service->getSupportAccounting($request, $firm_ids, $wr_ids);
            $summary = [
                'commission_sale' => (int) $collections->sum('commission_sale') ?? 0,
            ];

            $result['TITLE'] = 'DSTC HĐ CÓ HIỆU LỰC';
            $result['COLSPAN'] = 5;

        } elseif ($request->type == 4) {
            $collections = $service->getSettlementContract($request);
            $summary = [
                'settlement_commission_sale' => (int)  $collections->sum('settlement_commission_sale') ?? 0,
            ];

            $result['TITLE'] = 'DSTC HĐ QUYẾT TOÁN';
            $result['COLSPAN'] = 6;

        }

        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = (new BySalesStaffService($permissions))->getTableDetail4Excel($collections, $summary, $request->type);
        $count = $collections->count();
        return (new BySalesStaffServiceDetailExcel())
                ->forData($result, $count)
                ->download('chi_tiet_bao_cao_doanh_so_theo_nhan_vien_kinh_doanh.xlsx');

    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function marketPlanDepartmentByCustomer(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $now_year = Carbon::now()->format('Y');
        return view($this->view . '.market_plan_department_by_customer.plan_department_customer', compact('permissions', 'years', 'months', 'now_year'));
    }

    public function marketPlanDepartmentByCustomerSearchData(Request $request)
    {
        try {
            if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty')) {
                $datas = PlanDepartmentCustomerReportService::getPlanDepartmentReportSearchData($request);
            } else if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban') || auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận')) {
                $datas = PlanDepartmentCustomerReportService::getPlanDepartmentPermissionReportSearchData($request);
            } else {
                $datas = PlanDepartmentCustomerReportService::getPlanEmployeePermissionReportSearchData($request);
            }
            $total = [
                'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
                'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
                'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
                'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
                'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
                'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
                'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
                'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
                'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
                'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
                'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
                'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
            ];

            $per_product_order_quantity_value = ((int) $total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
            $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
            $per_product_order_quantity = ((int) $total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
            $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
            $per_service_order_quantity = ((int) $total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
            $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
            $per_service_order_quantity_value = ((int) $total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
            $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
            $per_total_order_quantity = ((int) $total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
            $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
            $per_total_order_quantity_value = ((int) $total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
            $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];
            return $this->responseSuccess($json);
        }catch (\Exception $e) {
            dd($e);
            throw new Exception($e->getMessage());
        }

    }

    // public function marketPlanDepartmentByCustomerSearchDetailData(Request $request)
    // {
    //     try{
    //         $permissions = [
    //             'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng tổng công ty'),
    //             'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng công ty'),
    //             'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng phòng ban'),
    //             'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng bộ phận'),
    //         ];

    //         $marketPlan = MarketCompanyPlan::fromSub(function($query) use ($request, $permissions) {
    //             $query->select([
    //                 'cu.customer_id',
    //                 'e.created_by',
    //                 'e.department_id',
    //             ])
    //                 ->from('market_company_plans as c')
    //                 ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
    //                 ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
    //                 ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
    //                 ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
    //                 ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
    //                 ->join('companies', 'companies.id', '=', 'c.company_id')
    //                 ->where('c.status', MarketCompanyPlan::DA_DUYET);
    //             $query = PlanDepartmentCustomerReportService::filterSearch($request, $permissions, $query);
    //             $query->groupBy('c.company_id');
    //         }, 'sub')
    //             ->select(['*'])
    //             ->get();

    //         $customer_ids = $marketPlan->pluck('customer_id')->unique()->toArray();
    //         $employee_ids = $marketPlan->pluck('created_by')->unique()->toArray();
    //         $department_ids = $marketPlan->pluck('department_id')->unique()->toArray();

    //         $quotation_ids = $request->quotation_ids;
    //         $wr_ids = $request->wr_ids;

    //         $firm_quotations = FirmQuotation::query()->from('firm_quotations as f')->select(
    //             [   'f.company_id',
    //                 'f.total_after_vat',
    //                 'f.code',
    //                 'f.customer_id',
    //                 'f.approved_time',
    //                 DB::raw("CONCAT(c.code, ' - ' , c.fullname) AS customer_name"),
    //                 DB::raw("CONCAT(d.code, ' - ' , em_info.fullname) AS employee_name")
    //             ]
    //         )
    //             ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
    //             ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
    //             ->leftJoin('employee_infos as em_info', 'e.employee_info_id', '=', 'em_info.id')
    //             ->leftJoin('departments as d', 'em_info.department_id', '=', 'd.id')
    //             ->where(function($q) {
    //                 $q->where('f.status', FirmQuotation::DA_DUYET)
    //                     ->orWhere('f.status', FirmQuotation::DA_LAP_HD);
    //             });

    //         if($quotation_ids) {
    //             $firm_quotations->whereIn('f.id', $quotation_ids);
    //         }

    //         $firm_quotations = PlanDepartmentCustomerReportService::elementFilterSearchDetail($request, $firm_quotations);

    //         $wr_quotations = WrServiceQuotation::query()->from('wr_service_quotations as f')->select(
    //             [   'f.company_id',
    //                 'f.total_after_vat',
    //                 'f.code',
    //                 'f.customer_id',
    //                 'f.approved_time',
    //                 DB::raw("CONCAT(c.code, ' - ' , c.fullname) AS customer_name"),
    //                 DB::raw("CONCAT(d.code, ' - ' , em_info.fullname) AS employee_name")
    //             ]
    //         )
    //             ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
    //             ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
    //             ->leftJoin('employee_infos as em_info', 'e.employee_info_id', '=', 'em_info.id')
    //             ->leftJoin('departments as d', 'em_info.department_id', '=', 'd.id')

    //             ->where(function($q) {
    //                 $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
    //                     ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT);
    //             });

    //         if($wr_ids) {
    //             $wr_quotations->whereIn('f.id', $wr_ids);
    //         }

    //         $wr_quotations = PlanDepartmentCustomerReportService::elementFilterSearchDetail($request, $wr_quotations);

    //         $json = [];


    //         if($request->type == 'firm_quotation') {
    //             if(! $quotation_ids) {
    //                 $firm_quotations = collect([]);
    //             } else {
    //                 $firm_quotations = $firm_quotations->get();
    //             }

    //             $data = new LengthAwarePaginator($firm_quotations->forPage($request->current_page, $request->per_page)->values()->all(), $firm_quotations->count(), $request->per_page, $request->current_page);
    //             $json = [
    //                 'draw' => $request->draw,
    //                 'data' => $data,
    //             ];
    //         }

    //         if($request->type == 'wr_quotation') {
    //             if(! $wr_ids) {
    //                 $wr_quotations = collect([]);
    //             } else {
    //                 $wr_quotations = $wr_quotations->get();
    //             }


    //             $data = new LengthAwarePaginator($wr_quotations->forPage($request->current_page, $request->per_page)->values()->all(), $wr_quotations->count(), $request->per_page, $request->current_page);
    //             $json = [
    //                 'draw' => $request->draw,
    //                 'data' => $data,
    //             ];
    //         }

    //         if($request->type == 'all_quotation') {

    //             if($wr_ids && $quotation_ids) {
    //                 $quotations = $wr_quotations->unionAll($firm_quotations)->get();
    //             } elseif ($wr_ids && !$quotation_ids) {
    //                 $quotations = $wr_quotations->get();
    //             } elseif ($quotation_ids && !$wr_ids) {
    //                 $quotations = $firm_quotations->get();
    //             }

    //             $data = new LengthAwarePaginator($quotations->forPage($request->current_page, $request->per_page)->values()->all(), $quotations->count(), $request->per_page, $request->current_page);
    //             $json = [
    //                 'draw' => $request->draw,
    //                 'data' => $data,
    //             ];
    //         }

    //         return $this->responseSuccess($json);
    //     } catch (\Exception $e) {
    //         dd($e);
    //         throw new Exception($e->getMessage());
    //     }

    // }


    public function marketPlanDepartmentByCustomerPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        if ($permissions['is_all_company'] || $permissions['is_company']) {
            $datas = PlanDepartmentCustomerReportService::getPlanDepartmentReportSearchData($request);
        } else if ($permissions['is_department'] || $permissions['is_part']) {
            $datas = PlanDepartmentCustomerReportService::getPlanDepartmentPermissionReportSearchData($request);
        } else {
            $datas = PlanDepartmentCustomerReportService::getPlanEmployeePermissionReportSearchData($request);
        }
        // $datas = PlanDepartmentCustomerReportService::getPlanDepartmentReportSearchData($request);
        $total = [
            'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
            'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
            'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
            'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
            'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
            'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
            'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
            'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
            'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
            'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
            'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        ];

        $per_product_order_quantity_value = ((int) $total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        $per_product_order_quantity = ((int) $total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        $per_service_order_quantity = ((int) $total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        $per_service_order_quantity_value = ((int) $total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        $per_total_order_quantity = ((int) $total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        $per_total_order_quantity_value = ((int) $total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = PlanDepartmentCustomerReportService::printMarketPlanDepartment($json, $request, $permissions);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_PTTT_CUA_PHONG_BAN_THEO_KHACH_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketPlanDepartmentByCustomerExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        // if (auth()->user()->can($permissions['is_all_company']) || auth()->user()->can($permissions['is_company'])) {
        //     $datas = PlanDepartmentCustomerReportService::getPlanDepartmentReportSearchData($request);
        // } else if (auth()->user()->can($permissions['is_department']) || auth()->user()->can($permissions['is_part'])) {
        //     $datas = PlanDepartmentCustomerReportService::getPlanDepartmentPermissionReportSearchData($request);
        // } else {
        //     $datas = PlanDepartmentCustomerReportService::getPlanEmployeePermissionReportSearchData($request);
        // }
        // // $datas = PlanDepartmentCustomerReportService::getPlanDepartmentReportSearchData($request);
        // $total = [
        //     'product_order_quantity' => (int) $datas->sum('product_order_quantity') ?? 0,
        //     'product_order_quantity_value' => (int) $datas->sum('product_order_quantity_value') ?? 0,
        //     'service_order_quantity' => (int) $datas->sum('service_order_quantity') ?? 0,
        //     'service_order_quantity_value' => (int) $datas->sum('service_order_quantity_value') ?? 0,
        //     'total_order_quantity' => (int) $datas->sum('total_order_quantity') ?? 0,
        //     'total_order_quantity_value' => (int) $datas->sum('total_order_quantity_value') ?? 0,
        //     'e_product_order_quantity_value' => (int) $datas->sum('e_product_order_quantity_value') ?? 0,
        //     'e_product_order_quantity' => (int) $datas->sum('e_product_order_quantity') ?? 0,
        //     'e_service_order_quantity_value' => (int) $datas->sum('e_service_order_quantity_value') ?? 0,
        //     'e_service_order_quantity' => (int) $datas->sum('e_service_order_quantity') ?? 0,
        //     'e_total_order_quantity' => (int) $datas->sum('e_total_order_quantity') ?? 0,
        //     'e_total_order_quantity_value' => (int) $datas->sum('e_total_order_quantity_value') ?? 0,
        // ];

        // $per_product_order_quantity_value = ((int) $total['product_order_quantity_value']) ? ($total['e_product_order_quantity_value'] / $total['product_order_quantity_value']) * 100 : 0;
        // $total['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
        // $per_product_order_quantity = ((int) $total['product_order_quantity']) ? ($total['e_product_order_quantity'] / $total['product_order_quantity']) * 100 : 0;
        // $total['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
        // $per_service_order_quantity = ((int) $total['service_order_quantity']) ? ($total['e_service_order_quantity'] / $total['service_order_quantity']) * 100 : 0;
        // $total['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
        // $per_service_order_quantity_value = ((int) $total['service_order_quantity_value']) ? ($total['e_service_order_quantity_value'] / $total['service_order_quantity_value']) * 100 : 0;
        // $total['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
        // $per_total_order_quantity = ((int) $total['total_order_quantity']) ? ($total['e_total_order_quantity'] / $total['total_order_quantity']) * 100 : 0;
        // $total['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
        // $per_total_order_quantity_value = ((int) $total['total_order_quantity_value']) ? ($total['e_total_order_quantity_value'] / $total['total_order_quantity_value']) * 100 : 0;
        // $total['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);

        // $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        // $json = [
        //     'draw' => $request->draw,
        //     'data' => $data,
        //     'total' => $total
        // ];
        // $result['CHI_TIET'] = PlanDepartmentCustomerReportService::printMarketPlanDepartment($json, $request, $permissions);
        // $result['TU_THANG'] = $request->from_month;
        // $result['DEN_THANG'] = $request->to_month;
        // $result['NAM'] = $request->year;
        // $result['HEADER'] = Auth::user()->info->company->header;
        // $result['TITLE'] = 'Báo cáo thực hiện kế hoạch PTTT của phòng ban theo khách hàng';
        // $result['COLSPAN'] = 9;

        // return (new MarketPlanDepartmentReportExcel())
        //     ->forData($result)
        //     ->download('bao_cao_thuc_hien_ke_hoach_PTTT_cua_phong_ban_theo_khach_hang.xlsx');

        $user = auth()->user();
        MarketPlanDepartmentByCustomerMailJob::dispatch($user, $request, $permissions);
        $message = array(
            "message" => "Báo cáo thực hiện kế hoạch phát triển thị trường của phòng ban theo khách hàng sẽ được gửi về mail sau ít phút!",
            "alert-type" => "success"
        );

        return redirect()->back()->with($message);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function marketPlanCompareByProvince(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $now_year = Carbon::now()->format('Y');
        $provinces = Province::query()->where('status', 1)->get();

        return view($this->view . '.market_plan_compare_by_province.plan_compare_by_province', compact('provinces', 'permissions', 'years', 'months', 'now_year'));
    }

    public function marketPlanCompareByProvinceSearchData(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
            ];
            $datas = PlanCompareByProvinceReportService::getPlanDepartmentReportSearchData($request);
            $total = [
                'total_number_customer' => (int) $datas->sum('number_customer') ?? 0,
                'total_order_quantity' => (int) $datas->sum('number_quotation') ?? 0,
                'total_order_quantity_value' => (int) $datas->sum('total_after_vat') ?? 0,
                'total_number_customer_' => (int) $datas->sum('number_customer_') ?? 0,
                'total_order_quantity_' => (int) $datas->sum('number_quotation_') ?? 0,
                'total_order_quantity_value_' => (int) $datas->sum('total_after_vat_') ?? 0,
                'diff_total_number_customer' => (int) ($datas->sum('number_customer_') ?? 0) - (int) ($datas->sum('number_customer') ?? 0),
                'diff_total_order_quantity' => (int) ($datas->sum('number_quotation_') ?? 0) - (int) ($datas->sum('number_quotation') ?? 0),
                'diff_total_order_quantity_value' => (int) ($datas->sum('total_after_vat_') ?? 0) - (int) ($datas->sum('total_after_vat') ?? 0),

                'diff_total_number_customer_percent' => $datas->sum('number_customer') ? (($datas->sum('number_customer_') ?? 0) / ($datas->sum('number_customer') ?? 0) * 100) : 0,
                'diff_total_order_quantity_percent' => $datas->sum('number_quotation') ? (($datas->sum('number_quotation_') ?? 0) / ($datas->sum('number_quotation') ?? 0) * 100) : 0,
                'diff_total_order_quantity_value_percent' => $datas->sum('total_after_vat') ? (($datas->sum('total_after_vat_') ?? 0) / ($datas->sum('total_after_vat') ?? 0) * 100) : 0,
            ];

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];
            return $this->responseSuccess($json);
        }catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }

    }

    public function marketPlanCompareByProvincePrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $datas = PlanCompareByProvinceReportService::getPlanDepartmentReportSearchData($request);
        $total = [
            'total_number_customer' => (int) $datas->sum('number_customer') ?? 0,
            'total_order_quantity' => (int) $datas->sum('number_quotation') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_after_vat') ?? 0,
            'total_number_customer_' => (int) $datas->sum('number_customer_') ?? 0,
            'total_order_quantity_' => (int) $datas->sum('number_quotation_') ?? 0,
            'total_order_quantity_value_' => (int) $datas->sum('total_after_vat_') ?? 0,
            'diff_total_number_customer' => (int) ($datas->sum('number_customer_') ?? 0) - (int) ($datas->sum('number_customer') ?? 0),
            'diff_total_order_quantity' => (int) ($datas->sum('number_quotation_') ?? 0) - (int) ($datas->sum('number_quotation') ?? 0),
            'diff_total_order_quantity_value' => (int) ($datas->sum('total_after_vat_') ?? 0) - (int) ($datas->sum('total_after_vat') ?? 0),

            'diff_total_number_customer_percent' => $datas->sum('number_customer') ? (($datas->sum('number_customer_') ?? 0) / ($datas->sum('number_customer') ?? 0) * 100) : 0,
            'diff_total_order_quantity_percent' => $datas->sum('number_quotation') ? (($datas->sum('number_quotation_') ?? 0) / ($datas->sum('number_quotation') ?? 0) * 100) : 0,
            'diff_total_order_quantity_value_percent' => $datas->sum('total_after_vat') ? (($datas->sum('total_after_vat_') ?? 0) / ($datas->sum('total_after_vat') ?? 0) * 100) : 0,
        ];

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        foreach ($request->province_id_1 as $item) {
            $province = Province::where('id', $item)->select('name')->first();
            if ($province) {
                $province_1[] = $province->name;
            }
        }
        foreach ($request->province_id_2 as $item) {
            $province = Province::where('id', $item)->select('name')->first();
            if ($province) {
                $province_2[] = $province->name;
            }
        }
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => [
                'province_1' => implode(', ', $province_1),
                'province_2' => implode(', ', $province_2),
            ]
        ];
        $result['CHI_TIET'] = PlanCompareByProvinceReportService::printMarketPlanProvince($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_SO_SANH_THUC_HIEN_KE_HOACH_PTTT_THEO_THOI_GIAN_CHI_TIET_THEO_TINH_TP)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function marketPlanCompareByProvinceExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $datas = PlanCompareByProvinceReportService::getPlanDepartmentReportSearchData($request);
        $total = [
            'total_number_customer' => (int) $datas->sum('number_customer') ?? 0,
            'total_order_quantity' => (int) $datas->sum('number_quotation') ?? 0,
            'total_order_quantity_value' => (int) $datas->sum('total_after_vat') ?? 0,
            'total_number_customer_' => (int) $datas->sum('number_customer_') ?? 0,
            'total_order_quantity_' => (int) $datas->sum('number_quotation_') ?? 0,
            'total_order_quantity_value_' => (int) $datas->sum('total_after_vat_') ?? 0,
            'diff_total_number_customer' => (int) ($datas->sum('number_customer_') ?? 0) - (int) ($datas->sum('number_customer') ?? 0),
            'diff_total_order_quantity' => (int) ($datas->sum('number_quotation_') ?? 0) - (int) ($datas->sum('number_quotation') ?? 0),
            'diff_total_order_quantity_value' => (int) ($datas->sum('total_after_vat_') ?? 0) - (int) ($datas->sum('total_after_vat') ?? 0),

            'diff_total_number_customer_percent' => $datas->sum('number_customer') ? (($datas->sum('number_customer_') ?? 0) / ($datas->sum('number_customer') ?? 0) * 100) : 0,
            'diff_total_order_quantity_percent' => $datas->sum('number_quotation') ? (($datas->sum('number_quotation_') ?? 0) / ($datas->sum('number_quotation') ?? 0) * 100) : 0,
            'diff_total_order_quantity_value_percent' => $datas->sum('total_after_vat') ? (($datas->sum('total_after_vat_') ?? 0) / ($datas->sum('total_after_vat') ?? 0) * 100) : 0,
        ];

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        foreach ($request->province_id_1 as $item) {
            $province = Province::where('id', $item)->select('name')->first();
            if ($province) {
                $province_1[] = $province->name;
            }
        }
        foreach ($request->province_id_2 as $item) {
            $province = Province::where('id', $item)->select('name')->first();
            if ($province) {
                $province_2[] = $province->name;
            }
        }
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => [
                'province_1' => implode(', ', $province_1),
                'province_2' => implode(', ', $province_2),
            ]
        ];

        $result['CHI_TIET'] = PlanCompareByProvinceReportService::printMarketPlanProvince($json, 'export');
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo so sánh thực hiện kế hoạch PTTT theo theo thời gian chi tiết theo Tỉnh/TP';
        $result['COLSPAN'] = 14;
        $result['WIDTH'] = 1300;
        $result['count_data'] = count($datas);

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_so_sanh_thuc_hien_ke_hoach_PTTT_theo_thoi_gian_chi_tiet_theo_Tinh_TP.xlsx');

    }

    // Báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng
    public function warrantyRepairService(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa -bảo dưỡng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa -bảo dưỡng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên bộ phận'),
        ];

        return view($this->view . '.warranty_repair_service.warranty_repair_service', compact('permissions'));
    }

    public function warrantyRepairServiceSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên bộ phận'),
        ];

        $service = new WarrantyRepairService();

        // tinh tong
        $data = $service->getData($request, $permissions);
        // dd($data);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), '');

        $paginate->setCollection($collection);

        $result['data'] = $paginate;
        $result['total'] = $service->render($data, 'total');
        return $this->responseSuccess($result);
    }

    public function warrantyRepairServicePrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên bộ phận'),
        ];

        $service = new WarrantyRepairService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), '');

        $paginate->setCollection($collection);

        $json['data'] = $paginate;
        $json['total'] = $service->render($data, 'total');

        $result['CHI_TIET'] = (new WarrantyRepairService())->getTable($json, $request->type);
        $result['TU_NGAY'] = $request->date_from;
        $result['DEN_NGAY'] = $request->date_to;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_DICH_VU_BAO_HANH_SUA_CHUA_BAO_DUONG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function warrantyRepairServiceExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên bộ phận'),
        ];

        $service = new WarrantyRepairService();

        // tinh tong
        $data = $service->getData($request, $permissions);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), '');

        $paginate->setCollection($collection);

        $json['data'] = $paginate;
        $json['total'] = $service->render($data, 'total');

        $result['CHI_TIET'] = (new WarrantyRepairService())->getTable($json, $request->type);
        $result['TU_NGAY'] = $request->date_from;
        $result['DEN_NGAY'] = $request->date_to;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng';
        $result['COLSPAN'] = 10;

        return (new WarrantyRepairReportServiceExcel())
            ->forData($result)
            ->download('bao_cao_dich_vu_sua_chua_bao_hanh.xlsx');
    }

    // Báo cáo số lượt sửa chữa - bảo dưỡng theo 1 khách hàng
    public function warrantyRepairServiceByCustomer(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên bộ phận'),
        ];

        return view($this->view . '.warranty_repair_service.warranty_repair_service_by_customer', compact('permissions'));
    }

    public function warrantyRepairServiceByCustomerSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên bộ phận'),
        ];

        $service = new WarrantyRepairService();

        // tinh tong
        $data = $service->getDataByCustomer($request, $permissions);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), 'by_customer');

        $paginate->setCollection($collection);

        $result['data'] = $paginate;

        return $this->responseSuccess($result);
    }

    public function warrantyRepairServiceByCustomerPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên bộ phận'),
        ];

        $service = new WarrantyRepairService();

        // tinh tong
        $data = $service->getDataByCustomer($request, $permissions);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), 'by_customer');

        $paginate->setCollection($collection);

        $json['data'] = $paginate;

        $result['CHI_TIET'] = (new WarrantyRepairService())->getTableByCustomer($json);
        $result['TU_NGAY'] = $request->date_from;
        $result['DEN_NGAY'] = $request->date_to;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_SO_LUOT_SUA_CHUA_BAO_DUONG_CHO_KHACH_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function warrantyRepairServiceByCustomerExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên bộ phận'),
        ];

        $service = new WarrantyRepairService();

        // tinh tong
        $data = $service->getDataByCustomer($request, $permissions);

        // lay du lieu phan trang
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $collection = $service->render($paginate->getCollection(), 'by_customer');

        $paginate->setCollection($collection);

        $json['data'] = $paginate;

        $result['CHI_TIET'] = (new WarrantyRepairService())->getTableByCustomer($json);
        $result['TU_NGAY'] = $request->date_from;
        $result['DEN_NGAY'] = $request->date_to;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo số lượt sửa chữa - bảo dưỡng cho khách hàng ';
        $result['COLSPAN'] = 8;

        return (new WarrantyRepairReportServiceExcel())
            ->forData($result)
            ->download('bao_cao_so_luot_sua_chua_bao_duong_cho_khach_hang.xlsx');
    }

    public function compareContractByTimes()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $quarterly = Company::getQuarterly();
        $compare = [
            [
                'id' => 1,
                'name' => 'So sánh theo năm'
            ],
            [
                'id' => 2,
                'name' => 'So sánh theo quý'
            ],
            [
                'id' => 3,
                'name' => 'So sánh theo tháng'
            ],
        ];
        $targets = [
            [
                'id' => 1,
                'name' => 'Tổng hợp'
            ],
            [
                'id' => 2,
                'name' => 'Hàng hóa'
            ],
            [
                'id' => 3,
                'name' => 'Dịch vụ'
            ]
        ];
        $provinces = Province::query()->where('status', 1)->get();
        return view($this->view . '.compare_contract_by_time.index', compact('permissions', 'years', 'months', 'provinces', 'quarterly', 'compare', 'targets'));
    }

    public function compareContractByTimesSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $service = new CompareContractByTimeReportService();
        // Get group
        $datas = $service->getDataReport($request, $permissions);
        $total = [
            'number_customer' => $datas->sum('number_customer') ?? 0,
            'c_number_customer' => $datas->sum('c_number_customer') ?? 0,
            'number_contract' => $datas->sum('number_contract') ?? 0,
            'total_after_vat' => $datas->sum('total_after_vat') ?? 0,
            'c_number_contract' => $datas->sum('c_number_contract') ?? 0,
            'c_total_after_vat' => $datas->sum('c_total_after_vat') ?? 0,
        ];

        $total['number_customer_diff'] = $total['c_number_customer'] - $total['number_customer'];
        $total['number_contract_diff'] = $total['c_number_contract'] - $total['number_contract'];
        $total['total_after_vat_diff'] = $total['c_total_after_vat'] - $total['total_after_vat'];

        $per_number_customer = ($total['number_customer']) ? ($total['number_customer_diff'] / $total['number_customer']) * 100 : 0;
        $total['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

        $per_number_contract = ($total['number_contract']) ? ($total['number_contract_diff'] / $total['number_contract']) * 100 : 0;
        $total['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

        $per_total_after_vat = ($total['total_after_vat']) ? ($total['total_after_vat_diff'] / $total['total_after_vat']) * 100 : 0;
        $total['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
        $table_title = [];
        if ($request->compare == 1) {
            $table_title = [
                'title_p' => 'Năm ' . $request->year_p,
                'title_c' => 'Năm ' . $request->year_c
            ];
        } else if ($request->compare == 2) {
            $table_title = [
                'title_p' => 'Quý ' . $request->quarterly_p . ' Năm ' . $request->year_p,
                'title_c' => 'Quý ' . $request->quarterly_c . ' Năm ' . $request->year_c
            ];
        } else {
            $table_title = [
                'title_p' => 'Tháng ' . $request->from_month_p . ' Năm ' . $request->year_p,
                'title_c' => 'Tháng ' . $request->from_month_c . ' Năm ' . $request->year_c
            ];
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => $table_title
        ];
        return $this->responseSuccess($json);
    }

    public function salePlanAreaByTime(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $now_year = Carbon::now()->format('Y');
        $provinces = Province::query()->where('status', 1)->get();
        return view($this->view . '.sale_plan_area_by_time.index', compact('permissions', 'years', 'months','provinces', 'now_year'));
    }

    public function salePlanAreaByTimeSearchData(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];

           if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleAreaTimeReportService::getPlanProvincePermissionMonthReportSearchData($request);
           } else {
               $dataAry = PlanImplementSaleAreaTimeReportService::getPlanEmployeeProvincePermissionReportSearchData($request);
           }
           $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,

                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
                'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,
                'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
                'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
            // Phần trăm khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];
            return $this->responseSuccess($json);
        } catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function salePlanAreaByTimePrint(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];

            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleAreaTimeReportService::getPlanProvincePermissionMonthReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleAreaTimeReportService::getPlanEmployeeProvincePermissionReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,

                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
                'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,
                'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
                'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
            // Phần trăm khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = PlanImplementSaleAreaTimeReportService::printDataTable($json, $request);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_BAN_HANG_TUNG_KHU_VUC_THEO_THOI_GIAN)->firstOrFail();
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        } catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function salePlanAreaByTimeExport(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];
            // if ($permissions['is_all_company'] || $permissions['is_company']) {
            //     $datas = PlanImplementSaleAreaTimeReportService::getPlanProvincePermissionMonthReportSearchData($request);
            // } else {
            //     $datas = PlanImplementSaleAreaTimeReportService::getPlanEmployeeProvincePermissionReportSearchData($request);
            // }
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleAreaTimeReportService::getPlanProvincePermissionMonthReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleAreaTimeReportService::getPlanEmployeeProvincePermissionReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,

                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
                'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,
                'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
                'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
            // Phần trăm khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = PlanImplementSaleAreaTimeReportService::exportDataTable($json, $request, $permissions);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo thời gian';
            $result['COLSPAN'] = 17;
            $count = 0;
            if($permissions['is_all_company'] || $permissions['is_company']) {
                foreach ($data as $m) {
                    $monthCount = (count($m['month']) * 3);
                    $count += $monthCount;
                    foreach ($m['month'] as $d) {
                        $dCount = (count($d['department']) * 3);
                        $count += $dCount;
                        foreach (($d['department'] ?? []) as $department) {
                            $employeeCount = (count($department['employee']) * 3);
                            $count += $employeeCount;
                        }
                    }
                }
            } else {
                foreach ($data as $m) {
                    $monthCount = (count($m['month']) * 3);
                    $count += $monthCount;
                    foreach ($m['month'] as $d) {
                        $dCount = (count($d['employee']) * 3);
                        $count += $dCount;
                    }
                }

            }
            $result['count_data'] = $count;
            if ($count < 1000) {
                return (new MarketPlanDepartmentReportExcel())
                ->forData($result)
                ->download('bao_cao_thuc_hien_ke_hoach_ban_hang_tung_khu_vuc_theo_thoi_gian.xlsx');
            } else {
                $user = auth()->user();
                SalesPlanImplementSaleAreaTimeMailJob::dispatch($user, $result);
                $message = array(
                    "message" => "Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo thời gian sẽ được gửi về mail sau ít phút!",
                    "alert-type" => "success"
                );
                return redirect()->back()->with($message);
            }
        } catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function salePlanAreaByTimePrintDetail(Request $request)
    {
        $collection = session()->get('request');
        $request = new Request($collection);
        if ($request->type_print == 'quotation') {
            $json = $this->searchQuantityQuotations($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanQuotationDetail($json);
            $result['TEMPLATE_NAME'] = 'DANH SÁCH BÁO GIÁ';
        }
        if ($request->type_print == 'contract') {
            $json = $this->searchQuantityContractSales($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanContractDetail($json);
            $result['TEMPLATE_NAME'] = 'DANH SÁCH HỢP ĐỒNG';
        }
        if ($request->type_print == 'settlement') {
            $json = $this->searchSettlementSales($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanSettlementDetail($json);
            $result['TEMPLATE_NAME'] = 'DANH SÁCH HỢP ĐỒNG QUYẾT TOÁN';
        }
        if ($request->type_print == 'province') {
            $json = $this->searchQuantityProvinces($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanProvinceDetail($json);
            $result['TEMPLATE_NAME'] = 'CHI TIẾT THỊ TRƯỜNG';
        }
        if ($request->type_print == 'customer') {
            $json = $this->searchQuantityCustomers($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanCustomerDetail($json);
            $result['TEMPLATE_NAME'] = 'CHI TIẾT KHÁCH HÀNG';
        }
        if ($request->type_print == 'employee') {
            $json = $this->searchQuantityEmployees($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanEmployeeDetail($json);
            $result['TEMPLATE_NAME'] = 'CHI TIẾT NHÂN VIÊN';
        }
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::IN_CHI_TIET_POPUP_BAO_CAO_THI_TRUONG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function salePlanAreaByTimeExportDetail(Request $request)
    {
        $collection = session()->get('request');
        $request = new Request($collection);
        $result['HEADER'] = Auth::user()->info->company->header;
        if ($request->type_print == 'quotation') {
            $json = $this->searchQuantityQuotations($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanQuotationDetail($json);
            $result['TITLE'] = 'DANH SÁCH BÁO GIÁ';
            $result['COLSPAN'] = 6;
            $result['WIDTH'] = 960;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('danh_sach_bao_gia.xlsx');
        }
        if ($request->type_print == 'contract') {
            $json = $this->searchQuantityContractSales($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanContractDetail($json);
            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG';
            $result['COLSPAN'] = 6;
            $result['WIDTH'] = 960;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('danh_sach_hop_dong.xlsx');
        }
        if ($request->type_print == 'settlement') {
            $json = $this->searchSettlementSales($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanSettlementDetail($json);
            $result['TITLE'] = 'DANH SÁCH HỢP ĐỒNG QUYẾT TOÁN';
            $result['COLSPAN'] = 5;
            $result['WIDTH'] = 960;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('danh_sach_hop_dong_quyet_toan.xlsx');
        }
        if ($request->type_print == 'province') {
            $json = $this->searchQuantityProvinces($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanProvinceDetail($json);
            $result['TITLE'] = 'CHI TIẾT THI TRƯỜNG';
            $result['COLSPAN'] = 2;
            $result['WIDTH'] = 520;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('chi_tiet_thi_truong.xlsx');
        }
        if ($request->type_print == 'customer') {
            $json = $this->searchQuantityCustomers($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanCustomerDetail($json);
            $result['TITLE'] = 'CHI TIẾT KHÁCH HÀNG';
            $result['COLSPAN'] = 4;
            $result['WIDTH'] = 720;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('chi_tiet_khach_hang.xlsx');
        }
        if ($request->type_print == 'employee') {
            $json = $this->searchQuantityEmployees($request);
            $result['CHI_TIET'] = PlanDepartmentReportService::printMarketPlanEmployeeDetail($json);
            $result['TITLE'] = 'CHI TIẾT NHÂN VIÊN';
            $result['COLSPAN'] = 2;
            $result['WIDTH'] = 520;
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('chi_tiet_nhan_vien.xlsx');
        }
    }


    public function compareContractByTimesPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $service = new CompareContractByTimeReportService();
        // Get group
        $datas = $service->getDataReport($request, $permissions);
        $total = [
            'number_customer' => $datas->sum('number_customer') ?? 0,
            'c_number_customer' => $datas->sum('c_number_customer') ?? 0,
            'number_contract' => $datas->sum('number_contract') ?? 0,
            'total_after_vat' => $datas->sum('total_after_vat') ?? 0,
            'c_number_contract' => $datas->sum('c_number_contract') ?? 0,
            'c_total_after_vat' => $datas->sum('c_total_after_vat') ?? 0,
        ];

        $total['number_customer_diff'] = $total['c_number_customer'] - $total['number_customer'];
        $total['number_contract_diff'] = $total['c_number_contract'] - $total['number_contract'];
        $total['total_after_vat_diff'] = $total['c_total_after_vat'] - $total['total_after_vat'];

        $per_number_customer = ($total['number_customer']) ? ($total['number_customer_diff'] / $total['number_customer']) * 100 : 0;
        $total['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

        $per_number_contract = ($total['number_contract']) ? ($total['number_contract_diff'] / $total['number_contract']) * 100 : 0;
        $total['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

        $per_total_after_vat = ($total['total_after_vat']) ? ($total['total_after_vat_diff'] / $total['total_after_vat']) * 100 : 0;
        $total['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
        $table_title = [];
        if ($request->compare == 1) {
            $table_title = [
                'title_p' => 'Năm ' . $request->year_p,
                'title_c' => 'Năm ' . $request->year_c
            ];
        } else if ($request->compare == 2) {
            $table_title = [
                'title_p' => 'Quý ' . $request->quarterly_p . ' Năm ' . $request->year_p,
                'title_c' => 'Quý ' . $request->quarterly_c . ' Năm ' . $request->year_c
            ];
        } else {
            $table_title = [
                'title_p' => 'Tháng ' . $request->from_month_p . ' Năm ' . $request->year_p,
                'title_c' => 'Tháng ' . $request->from_month_c . ' Năm ' . $request->year_c
            ];
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => $table_title
        ];
        $result['CHI_TIET'] = CompareContractByTimeReportService::printCompareContractByTime($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_SO_SANH_SO_LIEU_BAN_HANG_TUNG_KHU_VUC_THEO_THOI_GIAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function compareContractByTimesExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $service = new CompareContractByTimeReportService();
        // Get group
        $datas = $service->getDataReport($request, $permissions);
        $total = [
            'number_customer' => $datas->sum('number_customer') ?? 0,
            'c_number_customer' => $datas->sum('c_number_customer') ?? 0,
            'number_contract' => $datas->sum('number_contract') ?? 0,
            'total_after_vat' => $datas->sum('total_after_vat') ?? 0,
            'c_number_contract' => $datas->sum('c_number_contract') ?? 0,
            'c_total_after_vat' => $datas->sum('c_total_after_vat') ?? 0,
        ];

        $total['number_customer_diff'] = $total['c_number_customer'] - $total['number_customer'];
        $total['number_contract_diff'] = $total['c_number_contract'] - $total['number_contract'];
        $total['total_after_vat_diff'] = $total['c_total_after_vat'] - $total['total_after_vat'];

        $per_number_customer = ($total['number_customer']) ? ($total['number_customer_diff'] / $total['number_customer']) * 100 : 0;
        $total['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

        $per_number_contract = ($total['number_contract']) ? ($total['number_contract_diff'] / $total['number_contract']) * 100 : 0;
        $total['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

        $per_total_after_vat = ($total['total_after_vat']) ? ($total['total_after_vat_diff'] / $total['total_after_vat']) * 100 : 0;
        $total['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
        $table_title = [];
        if ($request->compare == 1) {
            $table_title = [
                'title_p' => 'Năm ' . $request->year_p,
                'title_c' => 'Năm ' . $request->year_c
            ];
        } else if ($request->compare == 2) {
            $table_title = [
                'title_p' => 'Quý ' . $request->quarterly_p . ' Năm ' . $request->year_p,
                'title_c' => 'Quý ' . $request->quarterly_c . ' Năm ' . $request->year_c
            ];
        } else {
            $table_title = [
                'title_p' => 'Tháng ' . $request->from_month_p . ' Năm ' . $request->year_p,
                'title_c' => 'Tháng ' . $request->from_month_c . ' Năm ' . $request->year_c
            ];
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => $table_title
        ];
        $result['CHI_TIET'] = CompareContractByTimeReportService::printCompareContractByTime($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo so sánh số liệu bán hàng từng khu vực chi tiết theo thời gian';
        $result['COLSPAN'] = 14;

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_so_sanh_so_lieu_ban_hang_tung_khu_vuc_theo_thoi_gian.xlsx');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function compareContractByProvince(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $provinces = Province::query()->where('status', 1)->get();

        return view($this->view . '.compare_contract_by_province.index', compact('provinces', 'permissions', 'years', 'months'));
    }

    public function compareContractByProvinceSearchData(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
            ];
            $datas = CompareContractByProvinceReportService::getPlanDepartmentReportSearchData($request);
            $total = [
                'total_number_customer' => $datas->sum('number_customer') ?? 0,
                'total_order_quantity' => $datas->sum('number_quotation') ?? 0,
                'total_order_quantity_value' => $datas->sum('total_after_vat') ?? 0,
                'total_number_customer_' => $datas->sum('number_customer_') ?? 0,
                'total_order_quantity_' => $datas->sum('number_quotation_') ?? 0,
                'total_order_quantity_value_' => $datas->sum('total_after_vat_') ?? 0,
                'diff_total_number_customer' => ($datas->sum('number_customer') ?? 0) - ($datas->sum('number_customer_') ?? 0),
                'diff_total_order_quantity' => ($datas->sum('number_quotation') ?? 0) - ($datas->sum('number_quotation_') ?? 0),
                'diff_total_order_quantity_value' => ($datas->sum('total_after_vat') ?? 0) - ($datas->sum('total_after_vat_') ?? 0),

                'diff_total_number_customer_percent' => $datas->sum('number_customer') ? (($datas->sum('number_customer_') ?? 0) / ($datas->sum('number_customer') ?? 0) * 100) : 0,
                'diff_total_order_quantity_percent' => $datas->sum('number_quotation') ? (($datas->sum('number_quotation_') ?? 0) / ($datas->sum('number_quotation') ?? 0) * 100) : 0,
                'diff_total_order_quantity_value_percent' => $datas->sum('total_after_vat') ?  (($datas->sum('total_after_vat_') ?? 0) / ($datas->sum('total_after_vat') ?? 0) * 100) : 0,
            ];

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];
            return $this->responseSuccess($json);
        }catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }

    }
    public function compareContractByProvincePrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $datas = CompareContractByProvinceReportService::getPlanDepartmentReportSearchData($request);
        $total = [
            'total_number_customer' => $datas->sum('number_customer') ?? 0,
            'total_order_quantity' => $datas->sum('number_quotation') ?? 0,
            'total_order_quantity_value' => $datas->sum('total_after_vat') ?? 0,
            'total_number_customer_' => $datas->sum('number_customer_') ?? 0,
            'total_order_quantity_' => $datas->sum('number_quotation_') ?? 0,
            'total_order_quantity_value_' => $datas->sum('total_after_vat_') ?? 0,
            'diff_total_number_customer' => ($datas->sum('number_customer') ?? 0) - ($datas->sum('number_customer_') ?? 0),
            'diff_total_order_quantity' => ($datas->sum('number_quotation') ?? 0) - ($datas->sum('number_quotation_') ?? 0),
            'diff_total_order_quantity_value' => ($datas->sum('total_after_vat') ?? 0) - ($datas->sum('total_after_vat_') ?? 0),

            'diff_total_number_customer_percent' => $datas->sum('number_customer') ? (($datas->sum('number_customer_') ?? 0) / ($datas->sum('number_customer') ?? 0) * 100) : 0,
            'diff_total_order_quantity_percent' => $datas->sum('number_quotation') ? (($datas->sum('number_quotation_') ?? 0) / ($datas->sum('number_quotation') ?? 0) * 100) : 0,
            'diff_total_order_quantity_value_percent' => $datas->sum('total_after_vat') ?  (($datas->sum('total_after_vat_') ?? 0) / ($datas->sum('total_after_vat') ?? 0) * 100) : 0,
        ];

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        foreach ($request->province_id_1 as $item) {
            $province = Province::where('id', $item)->select('name')->first();
            if ($province) {
                $province_1[] = $province->name;
            }
        }
        foreach ($request->province_id_2 as $item) {
            $province = Province::where('id', $item)->select('name')->first();
            if ($province) {
                $province_2[] = $province->name;
            }
        }
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => [
                'province_1' => implode(', ', $province_1),
                'province_2' => implode(', ', $province_2),
            ]
        ];
        $result['CHI_TIET'] = CompareContractByProvinceReportService::printCompareContractByProvince($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_SO_SANH_SO_LIEU_BAN_HANG_TUNG_THOI_GIAN_THEO_KHU_VUC)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function compareContractByProvinceExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $datas = CompareContractByProvinceReportService::getPlanDepartmentReportSearchData($request);
        $total = [
            'total_number_customer' => $datas->sum('number_customer') ?? 0,
            'total_order_quantity' => $datas->sum('number_quotation') ?? 0,
            'total_order_quantity_value' => $datas->sum('total_after_vat') ?? 0,
            'total_number_customer_' => $datas->sum('number_customer_') ?? 0,
            'total_order_quantity_' => $datas->sum('number_quotation_') ?? 0,
            'total_order_quantity_value_' => $datas->sum('total_after_vat_') ?? 0,
            'diff_total_number_customer' => ($datas->sum('number_customer') ?? 0) - ($datas->sum('number_customer_') ?? 0),
            'diff_total_order_quantity' => ($datas->sum('number_quotation') ?? 0) - ($datas->sum('number_quotation_') ?? 0),
            'diff_total_order_quantity_value' => ($datas->sum('total_after_vat') ?? 0) - ($datas->sum('total_after_vat_') ?? 0),

            'diff_total_number_customer_percent' => $datas->sum('number_customer') ? (($datas->sum('number_customer_') ?? 0) / ($datas->sum('number_customer') ?? 0) * 100) : 0,
            'diff_total_order_quantity_percent' => $datas->sum('number_quotation') ? (($datas->sum('number_quotation_') ?? 0) / ($datas->sum('number_quotation') ?? 0) * 100) : 0,
            'diff_total_order_quantity_value_percent' => $datas->sum('total_after_vat') ?  (($datas->sum('total_after_vat_') ?? 0) / ($datas->sum('total_after_vat') ?? 0) * 100) : 0,
        ];

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        foreach ($request->province_id_1 as $item) {
            $province = Province::where('id', $item)->select('name')->first();
            if ($province) {
                $province_1[] = $province->name;
            }
        }
        foreach ($request->province_id_2 as $item) {
            $province = Province::where('id', $item)->select('name')->first();
            if ($province) {
                $province_2[] = $province->name;
            }
        }
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total,
            'table_title' => [
                'province_1' => implode(', ', $province_1),
                'province_2' => implode(', ', $province_2),
            ]
        ];
        $result['CHI_TIET'] = CompareContractByProvinceReportService::printCompareContractByProvince($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo so sánh số liệu bán hàng từng thời gian chi tiết theo khu vực';
        $result['COLSPAN'] = 14;

        return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_so_sanh_so_lieu_ban_hang_tung_thoi_gian_theo_khu_vuc.xlsx');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function planDepartmentByCustomer(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $yearNow = Carbon::now()->format('Y');

        return view($this->view . '.plan_department_customer.index', compact('permissions', 'years', 'months', 'yearNow'));
    }

    public function planDepartmentByCustomerSearchData(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300);
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng bộ phận'),
            ];

            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleReportService::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleReportService::getPlanPerDepartmentReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleReportService::getPlanEmployeeReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];
            return $this->responseSuccess($json);
        }catch (\Exception $e) {
            dd($e);
            throw new Exception($e->getMessage());
        }

    }

    public function planDepartmentByCustomerPrint(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng bộ phận'),
            ];
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleReportService::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleReportService::getPlanPerDepartmentReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleReportService::getPlanEmployeeReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page ?? 1, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page ?? 1);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = PlanImplementSaleReportService::printDataTable($json, $permissions, $request);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KHBH_CUA_PHONG_BAN_THEO_KHACH_HANG)->firstOrFail();
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        }catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }

    }

    public function planDepartmentByCustomerExport(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng bộ phận'),
            ];
            $user = auth()->user();
            SalesPlanDepartmentByCustomerMailJob::dispatch($user, $request, $permissions);
            $message = array(
                "message" => "Báo cáo thực hiện kế hoạch phát triển thị trường của phòng ban theo khách hàng sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        }catch (\Exception $e) {
            dd($e);
            throw new Exception($e->getMessage());
        }

    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    // 5/9/23
    public function planDepartmentByGroupCustomer(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $yearNow = Carbon::now()->format('Y');

        return view($this->view . '.sale_plan_by_group_customer.index', compact('permissions', 'years', 'months', 'yearNow'));
    }

    public function planDepartmentByGroupCustomerSearchData(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo bộ phận'),
            ];
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleReportByGroupCustomer::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleReportByGroupCustomer::getPlanDepartmentEmployeeReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleReportByGroupCustomer::getPlanEmployeeReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,

                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

                'e_total_number_customer' => (int) $datas->sum('e_total_number_customer') ?? 0,
                'e_number_customer_following' => (int) $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_common' => (int) $datas->sum('e_number_customer_common') ?? 0,
                'e_number_customer_new' => (int) $datas->sum('e_number_customer_new') ?? 0,

                'e_commission_sale_settlement' => (int) $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => (int) $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => (int) $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => (int) $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => (int) $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => (int) $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => (int) $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => (int) $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => (int) $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => (int) $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // % khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);


            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);


            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];
            return $this->responseSuccess($json);
        } catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function planDepartmentByGroupCustomerPrint(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo bộ phận'),
            ];
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleReportByGroupCustomer::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleReportByGroupCustomer::getPlanDepartmentEmployeeReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleReportByGroupCustomer::getPlanEmployeeReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,

                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

                'e_total_number_customer' => (int) $datas->sum('e_total_number_customer') ?? 0,
                'e_number_customer_following' => (int) $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_common' => (int) $datas->sum('e_number_customer_common') ?? 0,
                'e_number_customer_new' => (int) $datas->sum('e_number_customer_new') ?? 0,

                'e_commission_sale_settlement' => (int) $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => (int) $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => (int) $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => (int) $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => (int) $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => (int) $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => (int) $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => (int) $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => (int) $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => (int) $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // % khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);


            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);


            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = PlanImplementSaleReportByGroupCustomer::printDataTable($json, $permissions, $request);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KHBH_THEO_NHOM_KHACH_HANG_CHI_TIET_THEO_PHONG_BAN)->firstOrFail();
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        } catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function planDepartmentByGroupCustomerExport(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo bộ phận'),
            ];
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleReportByGroupCustomer::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleReportByGroupCustomer::getPlanDepartmentEmployeeReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleReportByGroupCustomer::getPlanEmployeeReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,

                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

                'e_total_number_customer' => (int) $datas->sum('e_total_number_customer') ?? 0,
                'e_number_customer_following' => (int) $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_common' => (int) $datas->sum('e_number_customer_common') ?? 0,
                'e_number_customer_new' => (int) $datas->sum('e_number_customer_new') ?? 0,

                'e_commission_sale_settlement' => (int) $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => (int) $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => (int) $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => (int) $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => (int) $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => (int) $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => (int) $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => (int) $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => (int) $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => (int) $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // % khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);


            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);


            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = PlanImplementSaleReportByGroupCustomer::exportDataTable($json, $permissions, $request);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban';
            $result['COLSPAN'] = 13;

            $count = 0;
            if($permissions['is_all_company'] || $permissions['is_company']) {
                foreach ($data as $d) {
                    $departmentCount = (count($d['department']) * 3);
                    $count += $departmentCount;
                    foreach (($d['department'] ?? []) as $department) {
                        $employeeCount = (count($department['employee']) * 3);
                        $count += $employeeCount;
                        foreach ($department['employee'] as $c) {
                            $customerCount = (count($c['customer']) * 3);
                            $count += $customerCount;
                        }
                    }
                }
            } elseif ($permissions['is_department'] || $permissions['is_part']) {
                foreach ($data as $d) {
                    $employeeCount = (count($d['employee']) * 3);
                    $count += $employeeCount;
                }
            } else {
                $count += 1;
            }

            $result['count_data'] = $count;

            if ($count < 1000) {
                return (new MarketPlanDepartmentReportExcel())
                ->forData($result)
                ->download('bao_cao_thuc_hien_ke_hoach_ban_hang_theo_nhom_khach_hang_chi_tiet_theo_phong_ban.xlsx');
            } else {
                $user = auth()->user();
                SalesPlanByGroupCustomerMailJob::dispatch($user, $result);
                $message = array(
                    "message" => "Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban sẽ được gửi về mail sau ít phút!",
                    "alert-type" => "success"
                );
                return redirect()->back()->with($message);
            }


        } catch (\Exception $exception) {
            dd($exception);
        }

    }

    // 6/9/23 Báo cáo thực hiện kế hoạch bán hàng theo nhân viên, phòng ban
    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function planDepartmentByEmployee(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
        ];

        $years = Company::getYears();
        $months = Company::getMonths();
        $provinces = Province::query()->where('status', 1)->get();
        $now_year = Carbon::now()->format('Y');

        return view($this->view . '.sale_plan_by_employee.index', compact('permissions', 'years', 'months', 'provinces', 'now_year'));
    }

    public function planDepartmentByEmployeeSearchData(Request $request)
    {
        try{
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];

            if($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleByEmployee::getPlanDepartmentReportSearchData($request);
            } elseif ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleByEmployee::getPlanDepartmentReportSearchDataByDepartment($request);
            } else {
                $dataAry = PlanImplementSaleByEmployee::getPlanDepartmentReportSearchDataByEmployee($request);
            }
            $datas = collect($dataAry);

            $total = [
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,

                'number_province' => $datas->sum('number_province') ?? 0,
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

                'e_total_number_customer' => (int) $datas->sum('e_total_number_customer') ?? 0,
                'e_number_customer_following' => (int) $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_common' => (int) $datas->sum('e_number_customer_common') ?? 0,
                'e_number_customer_new' => (int) $datas->sum('e_number_customer_new') ?? 0,

                'e_number_province' => (int) $datas->sum('e_number_province') ?? 0,
                'e_commission_sale_settlement' => (int) $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => (int) $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => (int) $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => (int) $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => (int) $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => (int) $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => (int) $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => (int) $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => (int) $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => (int) $datas->sum('e_total_commission_sale_value') ?? 0,
            ];
            $per_number_province = ((int)$total['number_province']) ? ($total['e_number_province'] / $total['number_province']) * 100 : 0;
            $total['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // % khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);


            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);


            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            return $this->responseSuccess($json);
        } catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function planDepartmentByEmployeePrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
        ];

        if($permissions['is_all_company'] || $permissions['is_company']) {
            $dataAry = PlanImplementSaleByEmployee::getPlanDepartmentReportSearchData($request);
        } elseif ($permissions['is_department'] || $permissions['is_part']) {
            $dataAry = PlanImplementSaleByEmployee::getPlanDepartmentReportSearchDataByDepartment($request);
        } else {
            $dataAry = PlanImplementSaleByEmployee::getPlanDepartmentReportSearchDataByEmployee($request);
        }
        $datas = collect($dataAry);

        $total = [
            'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
            'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
            'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => $datas->sum('number_customer_new') ?? 0,

            'number_province' => $datas->sum('number_province') ?? 0,
            'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
            'order_quantity' => $datas->sum('order_quantity') ?? 0,
            'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
            'standard_sale' => $datas->sum('standard_sale') ?? 0,
            'service_quantity' => $datas->sum('service_quantity') ?? 0,
            'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
            'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
            'total_quantity' => $datas->sum('total_quantity') ?? 0,
            'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
            'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

            'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
            'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
            'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,

            'e_number_province' => $datas->sum('e_number_province') ?? 0,
            'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
            'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
            'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
            'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
            'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
            'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
            'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
            'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
            'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
            'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
        ];
        $per_number_province = ((int)$total['number_province']) ? ($total['e_number_province'] / $total['number_province']) * 100 : 0;
        $total['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);

        $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
        $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

        $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
        $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

        $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
        $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

        // % hd dich vu
        $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
        $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

        $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
        $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

        $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
        $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

        // % khách hàng
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);


        // tổng cộng
        $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
        $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

        $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
        $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

        $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
        $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

        $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
        $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);


        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];

        $result['TIEU_DE'] = $request->from_month;
        $result['CHI_TIET'] = PlanImplementSaleByEmployee::printDataTable($json, $request, $permissions);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_BAN_HANG_THEO_NHAN_VIEN_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));

    }

    public function planDepartmentByEmployeeExport(Request $request)
    {

        try {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];

            if($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleByEmployee::getPlanDepartmentReportSearchData($request);
            } elseif ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleByEmployee::getPlanDepartmentReportSearchDataByDepartment($request);
            } else {
                $dataAry = PlanImplementSaleByEmployee::getPlanDepartmentReportSearchDataByEmployee($request);
            }
            $datas = collect($dataAry);

        $total = [
            'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
            'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
            'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
            'number_customer_new' => $datas->sum('number_customer_new') ?? 0,

            'number_province' => $datas->sum('number_province') ?? 0,
            'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
            'order_quantity' => $datas->sum('order_quantity') ?? 0,
            'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
            'standard_sale' => $datas->sum('standard_sale') ?? 0,
            'service_quantity' => $datas->sum('service_quantity') ?? 0,
            'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
            'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
            'total_quantity' => $datas->sum('total_quantity') ?? 0,
            'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
            'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

            'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
            'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
            'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
            'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,

            'e_number_province' => $datas->sum('e_number_province') ?? 0,
            'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
            'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
            'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
            'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
            'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
            'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
            'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
            'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
            'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
            'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
        ];
        $per_number_province = ((int)$total['number_province']) ? ($total['e_number_province'] / $total['number_province']) * 100 : 0;
        $total['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);

        $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
        $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

        $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
        $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

        $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
        $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

        // % hd dich vu
        $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
        $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

        $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
        $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

        $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
        $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

        // % khách hàng
        $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
        $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

        $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
        $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

        $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
        $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

        $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
        $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);


        // tổng cộng
        $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
        $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

        $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
        $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

        $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
        $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

        $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
        $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);


        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = PlanImplementSaleByEmployee::exportDataTable($json, $request, $permissions);
        $result['TU_THANG'] = $request->from_month;
        $result['DEN_THANG'] = $request->to_month;
        $result['NAM'] = $request->year;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo thực hiện kế hoạch bán hàng theo nhân viên, phòng ban';
        $result['COLSPAN'] = 17;

        $count = 0;
        if($permissions['is_all_company'] || $permissions['is_company']) {
            foreach ($data as $d) {
                $departmentCount = (count($d['department']) * 3);
                $count += $departmentCount;
                foreach (($d['department'] ?? []) as $department) {
                    $employeeCount = (count($department['employee']) * 3);
                    $count += $employeeCount;
                }
            }
        } elseif ($permissions['is_department'] || $permissions['is_part']) {
            foreach ($data as $d) {
                $employeeCount = (count($d['employee']) * 3);
                $count += $employeeCount;
            }
        } else {
            foreach ($data as $d) {
                $count += 1;
            }
        }

        $result['count_data'] = $count;

        if ($count < 1000) {
            return (new MarketPlanDepartmentReportExcel())
            ->forData($result)
            ->download('bao_cao_thuc_hien_ke_hoach_ban_hang_theo_nhan_vien_phong_ban.xlsx');
        } else {
            $user = auth()->user();
            SalesPlanDepartmentByEmployeeMailJob::dispatch($user, $result);
            $message = array(
                "message" => "Báo cáo thực hiện kế hoạch bán hàng theo nhân viên, phòng ban sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
        } catch (\Exception $e) {
            dd($e);
            throw new Exception($e->getMessage());
        }
    }

    // 5/9/23

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function planDepartmentByProvince(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $provinces = Province::query()->where('status', 1)->get();

        $yearNow = Carbon::now()->format('Y');

        return view($this->view . '.sale_plan_by_province.index', compact('permissions', 'years', 'months', 'provinces', 'yearNow'));
    }

    public function planDepartmentByProvinceSearchData(Request $request)
    {
        try {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleByProvince::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleByProvince::getPlanDepartmentPermissionReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleByProvince::getPlanEmployeePermissionReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,

                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

                'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
                'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
                'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,

                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // % khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);


            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);


            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];
            return $this->responseSuccess($json);
        }catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function planDepartmentByProvincePrint(Request $request)
    {
        try {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleByProvince::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleByProvince::getPlanDepartmentPermissionReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleByProvince::getPlanEmployeePermissionReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,

                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

                'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
                'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
                'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,

                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // % khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);


            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);


            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = PlanImplementSaleByProvince::printDataTable($json, $permissions, $request);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KE_HOACH_BAN_HANG_TUNG_KHU_VUC_THEO_NHAN_VIEN_PHONG_BAN)->firstOrFail();
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        }catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function planDepartmentByProvinceExport(Request $request)
    {
        try {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = PlanImplementSaleByProvince::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = PlanImplementSaleByProvince::getPlanDepartmentPermissionReportSearchData($request);
            } else {
                $dataAry = PlanImplementSaleByProvince::getPlanEmployeePermissionReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'number_customer_following' => $datas->sum('number_customer_following') ?? 0,
                'number_customer_common' => $datas->sum('number_customer_common') ?? 0,
                'number_customer_new' => $datas->sum('number_customer_new') ?? 0,

                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,

                'e_total_number_customer' => $datas->sum('e_total_number_customer') ?? 0,
                'e_number_customer_following' => $datas->sum('e_number_customer_following') ?? 0,
                'e_number_customer_common' => $datas->sum('e_number_customer_common') ?? 0,
                'e_number_customer_new' => $datas->sum('e_number_customer_new') ?? 0,

                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // % khách hàng
            $per_number_customer_following = ($total['number_customer_following']) ? ($total['e_number_customer_following'] / $total['number_customer_following']) * 100 : 0;
            $total['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

            $per_number_customer_common = ($total['number_customer_common']) ? ($total['e_number_customer_common'] / $total['number_customer_common']) * 100 : 0;
            $total['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

            $per_number_customer_new = ($total['number_customer_new']) ? ($total['e_number_customer_new'] / $total['number_customer_new']) * 100 : 0;
            $total['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

            $per_total_number_customer = ($total['total_number_customer']) ? ($total['e_total_number_customer'] / $total['total_number_customer']) * 100 : 0;
            $total['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);


            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);


            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = PlanImplementSaleByProvince::exportDataTable($json, $permissions, $request);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên, phòng ban';
            $result['COLSPAN'] = 17;

            $count = 0;
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                foreach ($data as $c) {
                    $companyCount = (count($c['company']) * 3);
                    $count += $companyCount;
                    foreach (($c['company'] ?? []) as $d) {
                        $departmentCount = (count($d['department']) * 3);
                        $count += $departmentCount;
                        foreach (($d['department'] ?? []) as $department) {
                            $employeeCount = (count($department['employee']) * 3);
                            $count += $employeeCount;
                        }
                    }
                }
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                foreach ($data as $d) {
                    $departmentCount = (count($d['department']) * 3);
                    $count += $departmentCount;
                    foreach (($d['department'] ?? []) as $department) {
                        $employeeCount = (count($department['employee']) * 3);
                        $count += $employeeCount;
                    }
                }
            } else {
                foreach ($data as $d) {
                    $employeeCount = (count($d['employee']) * 3);
                    $count += $employeeCount;
                }
            }

            $result['count_data'] = $count;

            return (new MarketPlanDepartmentReportExcel())
                ->forData($result)
                ->download('bao_cao_thuc_hien_ke_hoach_ban_hang_tung_khu_vuc_theo_nhan_vien_phong_ban.xlsx');
        }catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function salesDepartmentGroupCustomer(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $now_year = Carbon::now()->format('Y');
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        return view($this->view . '.sales_plan_department_by_customer.index', compact('permissions', 'years', 'months','customer_groups', 'now_year'));
    }

    public function salesDepartmentGroupCustomerSearchData(Request $request)
    {
        try {
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = SalesPlanDepartmentByCustomerGroupService::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = SalesPlanDepartmentByCustomerGroupService::getPlanPerDepartmentReportSearchData($request);
            } else {
                $dataAry = SalesPlanDepartmentByCustomerGroupService::getPlanEmployeeReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];
            return $this->responseSuccess($json);
        } catch (\Exception $e) {
            dd($e);
            throw new Exception($e->getMessage());
        }

    }

    public function salesDepartmentGroupCustomerPrint(Request $request)
    {
        try {
            // $datas = SalesPlanDepartmentByCustomerGroupService::getPlanDepartmentReportSearchData($request);
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];
            if ($permissions['is_all_company'] || $permissions['is_company']) {
                $dataAry = SalesPlanDepartmentByCustomerGroupService::getPlanDepartmentReportSearchData($request);
            } else if ($permissions['is_department'] || $permissions['is_part']) {
                $dataAry = SalesPlanDepartmentByCustomerGroupService::getPlanPerDepartmentReportSearchData($request);
            } else {
                $dataAry = SalesPlanDepartmentByCustomerGroupService::getPlanEmployeeReportSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = SalesPlanDepartmentByCustomerGroupService::printDataTable($json, $permissions, $request);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KHBH_CUA_PHONG_BAN_THEO_NHOM_KHACH)->firstOrFail();
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        } catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }

    }

    public function salesDepartmentGroupCustomerExport(Request $request)
    {
        // try {
            // $datas = SalesPlanDepartmentByCustomerGroupService::getPlanDepartmentReportSearchData($request);
            $permissions = [
                'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
                'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
                'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
                'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
            ];
            // if ($permissions['is_all_company'] || $permissions['is_company']) {
            //     $datas = SalesPlanDepartmentByCustomerGroupService::getPlanDepartmentReportSearchData($request);
            // } else if ($permissions['is_department'] || $permissions['is_part']) {
            //     $datas = SalesPlanDepartmentByCustomerGroupService::getPlanPerDepartmentReportSearchData($request);
            // } else {
            //     $datas = SalesPlanDepartmentByCustomerGroupService::getPlanEmployeeReportSearchData($request);
            // }
            // $total = [
            //     'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
            //     'order_quantity' => $datas->sum('order_quantity') ?? 0,
            //     'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
            //     'standard_sale' => $datas->sum('standard_sale') ?? 0,
            //     'service_quantity' => $datas->sum('service_quantity') ?? 0,
            //     'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
            //     'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
            //     'total_quantity' => $datas->sum('total_quantity') ?? 0,
            //     'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
            //     'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,
            //     'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
            //     'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
            //     'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
            //     'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
            //     'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
            //     'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
            //     'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
            //     'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
            //     'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
            //     'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
            //     'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            // ];

            // $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            // $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            // $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            // $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            // $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            // $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // // % hd dich vu
            // $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            // $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            // $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            // $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            // $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            // $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // // tổng cộng
            // $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            // $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            // $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            // $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            // $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            // $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            // $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            // $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

            // $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            // $json = [
            //     'draw' => $request->draw,
            //     'data' => $data,
            //     'total' => $total
            // ];

            // $result['CHI_TIET'] = SalesPlanDepartmentByCustomerGroupService::printDataTable($json, $permissions, $request);
            // $result['TU_THANG'] = $request->from_month;
            // $result['DEN_THANG'] = $request->to_month;
            // $result['NAM'] = $request->year;
            // $result['HEADER'] = Auth::user()->info->company->header;
            // $result['TITLE'] = 'Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo nhóm khách hàng';
            // $result['COLSPAN'] = 13;

            // return (new SalesDepartmentGroupCustomerExportExcel())
            //     ->forData($result)
            //     ->download('bao_cao_thuc_hien_ke_hoach_ban_hang_cua_phong_ban_theo_nhom_khach_hang.xlsx');
            $user = auth()->user();
            SalesDepartmentGroupCustomerMailJob::dispatch($user, $request, $permissions);
            $message = array(
                "message" => "Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo nhóm khách sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        // } catch (\Exception $e) {
        //     throw new Exception($e->getMessage());
        // }

    }

    public function planSalesCustomerGroup(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
        ];
        $years = Company::getYears();
        $months = Company::getMonths();
        $now_year = Carbon::now()->format('Y');
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        return view($this->view . '.plan_sales_customer_group.index', compact('permissions', 'years', 'months','customer_groups', 'now_year'));
    }

    public function planSalesCustomerGroupSearchData(Request $request)
    {
        ini_set('max_execution_time', 3600);
        try {
            if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty')) {
                $dataAry = PlanImplementSaleCustomerGroupReportService::getPlanSalesCustomerGroupSearchData($request);
            } else {
                $dataAry = PlanImplementSaleCustomerGroupReportService::getPlanSalesDepartmentCustomerGroupSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];
            return $this->responseSuccess($json);
        } catch (\Exception $exception) {
            dd($exception);
            throw new Exception($exception->getMessage());
        }

    }

    public function planSalesCustomerGroupPrint(Request $request)
    {
        try {
            if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty')) {
                $dataAry = PlanImplementSaleCustomerGroupReportService::getPlanSalesCustomerGroupSearchData($request);
            } else {
                $dataAry = PlanImplementSaleCustomerGroupReportService::getPlanSalesDepartmentCustomerGroupSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = PlanImplementSaleCustomerGroupReportService::printDataTable($json);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_THUC_HIEN_KHBH_THEO_NHOM_KHACH_HANG_CHI_TIET_THEO_KHACH)->firstOrFail();
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        } catch (\Exception $exception) {
            throw new Exception($exception->getMessage());
        }

    }

    public function planSalesCustomerGroupExport(Request $request)
    {
        try {
            if (auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty')) {
                $dataAry = PlanImplementSaleCustomerGroupReportService::getPlanSalesCustomerGroupSearchData($request);
            } else {
                $dataAry = PlanImplementSaleCustomerGroupReportService::getPlanSalesDepartmentCustomerGroupSearchData($request);
            }
            $datas = collect($dataAry);
            $total = [
                'settlement_standard_value' => $datas->sum('settlement_standard_value') ?? 0,
                'order_quantity' => $datas->sum('order_quantity') ?? 0,
                'order_quantity_value' => $datas->sum('order_quantity_value') ?? 0,
                'standard_sale' => $datas->sum('standard_sale') ?? 0,
                'service_quantity' => $datas->sum('service_quantity') ?? 0,
                'service_quantity_value' => $datas->sum('service_quantity_value') ?? 0,
                'service_standard_sale' => $datas->sum('service_standard_sale') ?? 0,
                'total_quantity' => $datas->sum('total_quantity') ?? 0,
                'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
                'total_standard_sale' => $datas->sum('total_standard_sale') ?? 0,
                'total_number_customer' => $datas->sum('total_number_customer') ?? 0,
                'e_commission_sale_settlement' => $datas->sum('e_commission_sale_settlement') ?? 0,
                'e_number_contract' => $datas->sum('e_number_contract') ?? 0,
                'e_revenue_contract' => $datas->sum('e_revenue_contract') ?? 0,
                'e_commission_sale' => $datas->sum('e_commission_sale') ?? 0,
                'e_number_wr_contract' => $datas->sum('e_number_wr_contract') ?? 0,
                'e_wr_revenue_contract' => $datas->sum('e_wr_revenue_contract') ?? 0,
                'e_wr_commission_sale' => $datas->sum('e_wr_commission_sale') ?? 0,
                'e_total_contract_quantity' => $datas->sum('e_total_contract_quantity') ?? 0,
                'e_total_revenue_contract' => $datas->sum('e_total_revenue_contract') ?? 0,
                'e_total_commission_sale_value' => $datas->sum('e_total_commission_sale_value') ?? 0,
            ];

            $per_order_quantity = $total['order_quantity'] ? ($total['e_number_contract'] / $total['order_quantity']) * 100 : 0;
            $total['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ($total['order_quantity_value']) ? ($total['e_revenue_contract'] / $total['order_quantity_value']) * 100 : 0;
            $total['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ($total['standard_sale']) ? ($total['e_commission_sale'] / $total['standard_sale']) * 100 : 0;
            $total['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ($total['service_quantity']) ? ($total['e_number_wr_contract'] / $total['service_quantity']) * 100 : 0;
            $total['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ($total['service_quantity_value']) ? ($total['e_wr_revenue_contract'] / $total['service_quantity_value']) * 100 : 0;
            $total['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ($total['service_standard_sale']) ? ($total['e_wr_commission_sale'] / $total['service_standard_sale']) * 100 : 0;
            $total['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // tổng cộng
            $per_total_quantity = ($total['total_quantity']) ? ($total['e_total_contract_quantity'] / $total['total_quantity']) * 100 : 0;
            $total['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ($total['total_quantity_value']) ? ($total['e_total_revenue_contract'] / $total['total_quantity_value']) * 100 : 0;
            $total['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ($total['total_standard_sale']) ? ($total['e_total_commission_sale_value'] / $total['total_standard_sale']) * 100 : 0;
            $total['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value= ($total['settlement_standard_value']) ? ($total['e_commission_sale_settlement'] / $total['settlement_standard_value']) * 100 : 0;
            $total['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

            $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
            $json = [
                'draw' => $request->draw,
                'data' => $data,
                'total' => $total
            ];

            $result['CHI_TIET'] = PlanImplementSaleCustomerGroupReportService::printDataTable($json);
            $result['TU_THANG'] = $request->from_month;
            $result['DEN_THANG'] = $request->to_month;
            $result['NAM'] = $request->year;
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo khách';
            $result['COLSPAN'] = 13;

            return (new MarketPlanDepartmentReportExcel())
                ->forData($result)
                ->download('bao_cao_thuc_hien_ke_hoach_ban_hang_theo_nhom_khach_hang_chi_tiet_theo_khach.xlsx');
        } catch (\Exception $exception) {
            throw new Exception($exception->getMessage());
        }

    }

    public function searchQuantityQuotations(Request $request){
        $firm = $request->firm;
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        $datas = new Collection();
        if ($firm) {
            $firm = FirmQuotation::select('id', 'code', 'customer_id', 'customer_name', 'total_after_vat', 'created_by', 'approved_time')
                ->with([
                    'employee_create' => withInfo(true),
                    'customer'
                ])
                ->whereIn('id', $firm)
                ->where(function($q) {
                    $q->where('status', FirmQuotation::DA_DUYET)
                        ->orWhere('status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('status', FirmQuotation::KHONG_HIEU_LUC);
                });

            if($request->employee_id) {
                $firm = $firm->where('created_by', $request->employee_id);
            }

            if($request->customer_name) {
                $firm = $firm->where('customer_name', 'LIKE', '%'.$request->customer_name.'%');
            }

            if($request->code) {
                $firm = $firm->where('code', 'LIKE', '%'.$request->code.'%');
            }

            $firm = $firm
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->get()
                ->toArray();

            foreach ($firm as $f) {
                $f['employee_name'] = $f['employee_create'] ? $f['employee_create']['info']['department']['code']. ' - ' . $f['employee_create']['info']['fullname'] : '';
                $f['link'] = '<a href="'.route('firmQuotation.show', $f['id']).'" target="_blank">'. $f['code'].'</a>';
                $f['customer_name'] = $f['customer']['code'] . ' - ' . $f['customer']['fullname'];
                $approvedTime = new DateTime($f['approved_time']);
                $f['approved_time'] = $approvedTime->format('d/m/Y');
                $datas->push(collect($f));
            }
        }

        $wrs = $request->wrs;
        if ($wrs) {
            $wrs = WrServiceQuotation::select('id', 'code', 'customer_id', 'customer_name', 'total_after_vat', 'created_by', 'approved_time')
                ->with([
                    'employee_create' => withInfo(true),
                    'customer'
                ])
                ->whereIn('id', $wrs)
                ->where(function($q) {
                    $q->where('status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });

                if($request->employee_id) {
                    $wrs = $wrs->where('created_by', $request->employee_id);
                }

                if($request->customer_name) {
                    $wrs = $wrs->where('customer_name', 'LIKE', '%'.$request->customer_name.'%');
                }

                if($request->code) {
                    $wrs = $wrs->where('code', 'LIKE', '%'.$request->code.'%');
                }

            $wrs = $wrs
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->get()
                ->toArray();

            foreach ($wrs as $w) {
                $w['employee_name'] = $w['employee_create'] ? $w['employee_create']['info']['department']['code']. ' - ' . $w['employee_create']['info']['fullname'] : '';
                $w['link'] = '<a href="'.route('WarrantyRepairServiceQuotations.show', $w['id']).'" target="_blank">'. $w['code'].'</a>';
                $w['customer_name'] = $w['customer']['code'] . ' - ' . $w['customer']['fullname'];
                $approvedTime = new DateTime($w['approved_time']);
                $w['approved_time'] = $approvedTime->format('d/m/Y');
                $datas->push(collect($w));
            }
        }

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];

        if (isset($request->type_print)) {
            return $json;
        }

        return $this->responseSuccess($json);
    }

    public function searchQuantityProvinces (Request $request){
        $plan = $request->plan;
        $plan = json_decode($plan);
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        $datas = new Collection();
        if ($plan) {
            $plan = Province::select('name')->whereIn('id', $plan)
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->get();

            foreach ($plan as $p) {
                $datas->push($p);
            }
        }

        $service = $request->service;
        if ($service) {
            $service = Province::select('name')->whereIn('id', $service)
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->get();

            foreach ($service as $s) {
                $datas->push($s);
            }
        }

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];

        if (isset($request->type_print)) {
            return $json;
        }

        return $this->responseSuccess($json);
    }

    public function searchQuantityCustomers (Request $request){
        $serviceFollowing = $request->serviceFollowing ?? [];
        $serviceCommon = $request->serviceCommon ?? [];
        $serviceNew = $request->serviceNew ?? [];
        $planFollowing = $request->planFollowing ?? [];
        $planCommon = $request->planCommon ?? [];
        $planNew = $request->planNew ?? [];
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        $datas = new Collection();
        if ($request->type == 'following') {
            if(!empty($serviceFollowing)){
                $serviceFollowing = Customer::select('id','code', 'fullname')
                ->whereIn('id', $serviceFollowing)
                ->get();
                foreach ($serviceFollowing as $sv) {
                $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng theo dõi';
                $datas->push(collect($sv));
                }
            }else if(!empty($planFollowing)){
                $planFollowing = Customer::select('id','code', 'fullname')
                ->whereIn('id', $planFollowing)
                ->get();
                foreach ($planFollowing as $sv) {
                    $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                    $sv['fullname'] = $sv['fullname'] ?? '';
                    $sv['customer_type'] =  'Khách hàng theo dõi';
                    $datas->push(collect($sv));
                }
            }
        }else if($request->type == 'common'){
            if(!empty($serviceCommon)){
                $serviceCommon = Customer::select('id','code', 'fullname')
                ->whereIn('id', $serviceCommon)
                ->get();
                foreach ($serviceCommon as $sv) {
                $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng chung';
                $datas->push(collect($sv));
                }
            }else if(!empty($planCommon)){
                $planCommon = Customer::select('id','code', 'fullname')
                ->whereIn('id', $planCommon)
                ->get();
                foreach ($planCommon as $sv) {
                    $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                    $sv['fullname'] = $sv['fullname'] ?? '';
                    $sv['customer_type'] =  'Khách hàng chung';
                    $datas->push(collect($sv));
                }
            }
        }else if($request->type == 'new'){
            if(!empty($serviceNew)){
                $serviceNew = Customer::select('id','code', 'fullname')
                ->whereIn('id', $serviceNew)
                ->get();
                foreach ($serviceNew as $sv) {
                $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng mới';
                $datas->push(collect($sv));
                }
            }else if(!empty($planNew)){
                $planNewTemp = [];
                foreach ($planNew as $sv) {
                    $planNewTemp['code'] = '';
                    $planNewTemp['link'] = '';
                    $planNewTemp['fullname'] = $sv;
                    $planNewTemp['customer_type'] =  'Khách hàng mới';
                    $datas->push(collect($planNewTemp));
               }
            }
        }else if($request->type == 'serviceTotal'){
            $serviceFollowing = Customer::select('id','code', 'fullname')
            ->whereIn('id', $serviceFollowing)
            ->get()->toArray();

            foreach ($serviceFollowing as $sv) {
                $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng theo dõi';
                $datas->push(collect($sv));
            }

            $serviceCommon = Customer::select('id','code', 'fullname')
                                ->whereIn('id', $serviceCommon)
                                ->get()->toArray();

            foreach ($serviceCommon as $sv) {
                $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng chung';
                $datas->push(collect($sv));
            }

            $serviceNew = Customer::select('id','code', 'fullname')
                                ->whereIn('id', $serviceNew)
                                ->get()->toArray();

            foreach ($serviceNew as $sv) {
                $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng mới';
                $datas->push(collect($sv));
           }
        }else if($request->type == 'planTotal'){
            $planFollowing = Customer::select('id','code', 'fullname')
            ->whereIn('id', $planFollowing)
            ->get()->toArray();

            foreach ($planFollowing as $sv) {
                $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng theo dõi';
                $datas->push(collect($sv));
            }

            $planCommon = Customer::select('id','code', 'fullname')
                                ->whereIn('id', $planCommon)
                                ->get()->toArray();

            foreach ($planCommon as $sv) {
                $sv['link'] = '<a href="'.route('firmQuotation.show', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng chung';
                $datas->push(collect($sv));
            }

            $planNewTemp = [];
            foreach ($planNew as $sv) {
                $planNewTemp['code'] = '';
                $planNewTemp['link'] = '';
                $planNewTemp['fullname'] = $sv;
                $planNewTemp['customer_type'] =  'Khách hàng mới';
                $datas->push(collect($planNewTemp));
           }
        }

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];

        if (isset($request->type_print)) {
            return $json;
        }

        return $this->responseSuccess($json);
    }

    public function searchQuantityEmployees (Request $request){
        $planEmployeeOld = $request->planEmployeeOld ?? [];
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        $datas = new Collection();
        if ($planEmployeeOld) {
            $planEmployeeOld = Employee::select('id','employee_info_id')->with('info')->whereIn('id', $planEmployeeOld)
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->get()->toArray();
            foreach ($planEmployeeOld as $p) {
                $p['fullname'] = '<a href="'.route('employeeInfoShow', $p['id']).'" target="_blank">'. $p['info']['code'] . ' - ' . $p['info']['fullname'].'</a>' ;
                $datas->push(collect($p));
            }
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];

        if (isset($request->type_print)) {
            return $json;
        }

        return $this->responseSuccess($json);
    }

    public function searchQuantityContractSales(Request $request){
        $firm = $request->firm;
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        $datas = new Collection();
        if ($firm) {
            // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
            list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($firm);

            $firm = FirmContract::select([
                DB::raw('(fs.commission_sale) as commission_sale'),
                'fc.id',
                'fc.code',
                'fc.customer_name',
                'c.code as customer_code',
                'fc.created_by',
                'fc.created_at',
                DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
            ])
                ->from('firm_contracts as fc')
                ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                ->joinSub(function ($q) {
                    $q->select(['fctp.firm_contract_id', DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract')])
                        ->from('firm_contract_tab_products as fctp')
                        ->groupBy('fctp.firm_contract_id');
                }, 'fctp', function ($join) {
                    $join->on('fc.id', '=', 'fctp.firm_contract_id');
                })
                ->leftJoinSub(function ($q) {
                    $q->select(['fcc.firm_contract_id', DB::raw('SUM(fcc.price) as revenue_contract')])
                        ->from('firm_contract_costs as fcc')
                        ->where('fcc.revenue_calculation', 1)
                        ->groupBy('fcc.firm_contract_id');
                }, 'fcc', function ($join) {
                    $join->on('fc.id', '=', 'fcc.firm_contract_id');
                })
                ->leftJoinSub(function ($q) {
                    $q->select(['fscd.contractable_id', 'fscd.commission_sale'])
                        ->from('firm_settlement_contract_detail as fscd')
                        ->where('fscd.type', 2);
                }, 'fscd', function ($join) {
                    $join->on('fc.id', '=', 'fscd.contractable_id');
                })
                ->leftJoinSub($annex, 'annex', function ($join) {
                    $join->on('fc.id', '=', 'annex.parent_contract_id');
                })
                ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                    $join->on('fc.id', '=', 'addition_annex.parent_contract_id');
                })
                ->with(['employee_create' => withInfo(true)])
                ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                ->where('fs.status', 2)
                ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN])
                ->whereIn('fc.id', $request->firm);


            if($request->employee_id) {
                $firm = $firm->where('fc.created_by', $request->employee_id);
            }

            if($request->customer_name) {
                $firm = $firm->where('customer_name', 'LIKE', '%'.$request->customer_name.'%');
            }

            if($request->code) {
                $firm = $firm->where('fc.code', 'LIKE', '%'.$request->code.'%');
            }

            $firm = $firm
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->distinct()
                ->get()
                ->toArray();

            foreach ($firm as $f) {
                $f['code_link'] = '<a href="'.route('firmContract.show', $f['id']).'" target="_blank">'. $f['code'].'</a>';
                $f['customer_name'] = $f['customer_code'] . ' - ' . $f['customer_name'];
                $f['revenue_contract'] = $f['revenue_contract'] ?? '';
                $f['commission_sale'] = $f['commission_sale'] ?? '';
                $f['employee_name'] = $f['employee_create'] ?  $f['employee_create']['info']['fullname'] : '';
                $datas->push(collect($f));
            }
         }
        $wrs = $request->wrs;
        if ($wrs) {
            $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($request->wrs);
            list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);

            $wrs = WrServiceContract::select(
                [
                    'fc.id', 'fs.commission_sale', 'c.created_at', 'fc.code', 'fc.customer_name', 'fc.customer_code', 'fc.created_by',
                    DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                ])
                ->from('wr_service_contracts as fc')
                ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')

                ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                    $join->on('fc.id', '=', 'd.wr_contract_id');
                })
                ->leftJoinSub($annex, 'annex', function ($join) {
                    $join->on('fc.id', '=', 'annex.parent_id');
                })
                ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                    $join->on('fc.id', '=', 'addition_annex.parent_id');
                })
                ->with(['employee_create' => withInfo(true)])
                ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                ->whereIn('fc.id',$request->wrs)
                ->where('fs.status', 2)
                ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                if($request->employee_id) {
                    $wrs = $wrs->where('fc.created_by', $request->employee_id);
                }

                if($request->customer_name) {
                    $wrs = $wrs->where('customer_name', 'LIKE', '%'.$request->customer_name.'%');
                }

                if($request->code) {
                    $wrs = $wrs->where('fc.code', 'LIKE', '%'.$request->code.'%');
                }
            $wrs = $wrs
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->distinct()
                ->get()
                ->toArray();

                foreach ($wrs as $w) {
                    $w['code_link'] = '<a href="'.route('WarrantyRepairContracts.show', $w['id']).'" target="_blank">'. $w['code'].'</a>';
                    $w['customer_name'] = $w['customer_code'] . ' - ' . $w['customer_name'];
                    $w['revenue_contract'] = $w['revenue_contract'] ?? '';
                    $w['commission_sale'] = $w['commission_sale'] ?? '';
                    $w['employee_name'] = $w['employee_create'] ?  $w['employee_create']['info']['fullname'] : '';
                    $datas->push(collect($w));
                }
            }

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];
        if (isset($request->type_print)) {
            return $json;
        }
        return $this->responseSuccess($json);
    }

    public function searchQuantityCustomerSales (Request $request){
        $serviceFollowing = $request->serviceFollowing ?? [];
        $serviceCommon = $request->serviceCommon ?? [];
        $serviceNew = $request->serviceNew ?? [];
        $planFollowing = $request->planFollowing ?? [];
        $planCommon = $request->planCommon ?? [];
        $planNew = $request->planNew ?? [];
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        $datas = new Collection();
        if ($request->type == 'following') {
            if(!empty($serviceFollowing)){
                $serviceFollowing = Customer::select('id','code', 'fullname')
                ->whereIn('id', $serviceFollowing)
                ->get();
                foreach ($serviceFollowing as $sv) {
                $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng theo dõi';
                $datas->push(collect($sv));
                }
            }else if(!empty($planFollowing)){
                $planFollowing = Customer::select('id','code', 'fullname')
                ->whereIn('id', $planFollowing)
                ->get();
                foreach ($planFollowing as $sv) {
                    $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                    $sv['fullname'] = $sv['fullname'] ?? '';
                    $sv['customer_type'] =  'Khách hàng theo dõi';
                    $datas->push(collect($sv));
                }
            }
        }else if($request->type == 'common'){
            if(!empty($serviceCommon)){
                $serviceCommon = Customer::select('id','code', 'fullname')
                ->whereIn('id', $serviceCommon)
                ->get();
                foreach ($serviceCommon as $sv) {
                $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng chung';
                $datas->push(collect($sv));
                }
            }else if(!empty($planCommon)){
                $planCommon = Customer::select('id','code', 'fullname')
                ->whereIn('id', $planCommon)
                ->get();
                foreach ($planCommon as $sv) {
                    $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                    $sv['fullname'] = $sv['fullname'] ?? '';
                    $sv['customer_type'] =  'Khách hàng chung';
                    $datas->push(collect($sv));
                }
            }
        }else if($request->type == 'new'){
            if(!empty($serviceNew)){
                $serviceNew = Customer::select('id','code', 'fullname')
                ->whereIn('id', $serviceNew)
                ->get();
                foreach ($serviceNew as $sv) {
                $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng mới';
                $datas->push(collect($sv));
                }
            }else if(!empty($planNew)){
                $planNewTemp = [];
                foreach ($planNew as $sv) {
                    $planNewTemp['code'] = '';
                    $planNewTemp['fullname'] = $sv;
                    $planNewTemp['customer_type'] =  'Khách hàng mới';
                    $datas->push(collect($planNewTemp));
               }
            }
        }else if($request->type == 'serviceTotal'){
            $serviceFollowing = Customer::select('id','code', 'fullname')
            ->whereIn('id', $serviceFollowing)
            ->get()->toArray();

            foreach ($serviceFollowing as $sv) {
                $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng theo dõi';
                $datas->push(collect($sv));
            }

            $serviceCommon = Customer::select('id','code', 'fullname')
                                ->whereIn('id', $serviceCommon)
                                ->get()->toArray();

            foreach ($serviceCommon as $sv) {
                $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng chung';
                $datas->push(collect($sv));
            }

            $serviceNew = Customer::select('id','code', 'fullname')
                                ->whereIn('id', $serviceNew)
                                ->get()->toArray();

            foreach ($serviceNew as $sv) {
                $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng mới';
                $datas->push(collect($sv));
           }
        }else if($request->type == 'planTotal'){
            $planFollowing = Customer::select('id','code', 'fullname')
            ->whereIn('id', $planFollowing)
            ->get()->toArray();

            foreach ($planFollowing as $sv) {
                $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng theo dõi';
                $datas->push(collect($sv));
            }

            $planCommon = Customer::select('id','code', 'fullname')
                                ->whereIn('id', $planCommon)
                                ->get()->toArray();

            foreach ($planCommon as $sv) {
                $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
                $sv['fullname'] = $sv['fullname'] ?? '';
                $sv['customer_type'] =  'Khách hàng chung';
                $datas->push(collect($sv));
            }

            $planNewTemp = [];
            foreach ($planNew as $sv) {
                $planNewTemp['code'] = '';
                $planNewTemp['fullname'] = $sv;
                $planNewTemp['customer_type'] =  'Khách hàng mới';
                $datas->push(collect($planNewTemp));
           }
        }

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];

        return $this->responseSuccess($json);
    }

    public function targerSearchCustomer(Request $request) {
        $ids = $request->ids ? $request->ids : [];
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        $newCus = [];
        foreach ($ids as $k => $id) {
            if (!is_numeric($id)) {
                $newCus[] = $id;
                unset($ids[$k]);
            }
        }
        $datas = new Collection();
        $targetCustomers = Customer::select('id','code', 'fullname')
                ->whereIn('id', $ids)
                ->get();
        foreach ($targetCustomers as $sv) {
            $sv['code'] = '<a href="'.route('customerShow', $sv['id']).'" target="_blank">'. $sv['code'].'</a>';
            $sv['fullname'] = $sv['fullname'] ?? '';
            $datas->push(collect($sv));
        }
        foreach ($newCus as $name) {
            $sv = array();
            $sv['code'] = '';
            $sv['fullname'] = $name;
            $datas->push(collect($sv));
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];

        if (isset($request->type_print)) {
            return $json;
        }

        return $this->responseSuccess($json);
    }

    public function searchSettlementSales(Request $request){
        $firm = $request->settlement[0] ?? [];
        $wr = $request->settlement[1] ?? [];
        $datas = new Collection();
        if($firm){
            $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['fscd.settlement_contract_id',
               'f.customer_id','sc.code as sc_code','sc.contract_code','sc.contractable_id', 'c.fullname as customer_name','c.code as customer_code',
                DB::raw('(fscd.commission_sale) as commission_sale'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'sc.customer_id', '=', 'c.id')
            ->whereIn('fscd.settlement_contract_id',$firm)
            ->where('fscd.commission_sale', '>', 0)
            ->get()
            ->toArray();
            foreach($settlementContractDetails as $se){
                $se['sc_code_link'] = '<a href="'.route('settlementContract.show', $se['settlement_contract_id']).'" target="_blank">'. $se['sc_code'].'</a>';
                $se['sc_contract_link'] = '<a href="'.route('firmContract.show', $se['contractable_id']).'" target="_blank">'. $se['contract_code'].'</a>';
                $se['contract_code'] = $se['contract_code'] ?? '';
                $se['customer_name'] = $se['customer_code'] . ' - ' . $se['customer_name'];
                $se['commission_sale'] = $se['commission_sale'] ?? 0 ;
                $datas->push(collect($se));
            }
        }

        if($firm){
            $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['fscd.settlement_contract_id',
                'f.customer_id','sc.code as sc_code','sc.contract_code','sc.contractable_id','c.fullname as customer_name','c.code as customer_code',
                DB::raw('(fscd.commission_sale) as commission_sale'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'sc.customer_id', '=', 'c.id')
            ->whereIn('fscd.settlement_contract_id', $firm)
            ->where('fscd.commission_sale', '>', 0)
            ->get();

            foreach($settlementWrContractDetails as $se){
                $se['sc_code_link'] = '<a href="'.route('settlementContract.show', $se['settlement_contract_id']).'" target="_blank">'. $se['sc_code'].'</a>';
                $se['sc_contract_link'] = '<a href="'.route('WarrantyRepairContracts.show', $se['contractable_id']).'" target="_blank">'. $se['contract_code'].'</a>';
                $se['contract_code'] = $se['contract_code'] ?? '';
                $se['customer_name'] = $se['customer_code'] . ' - ' . $se['customer_name'];
                $se['commission_sale'] = $se['commission_sale'] ?? 0 ;
                $datas->push(collect($se));
            }
        }

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];
        if (isset($request->type_print)) {
            return $json;
        }
        return $this->responseSuccess($json);
    }


    public function searchProvincesSales(Request $request){
        $plan = $request->plan;
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        $datas = new Collection();
        if ($plan) {
            $plan = Province::select('name')->whereIn('id', $plan)
                ->orderBy($sortColumn, $order)
                ->orderBy('id', 'desc')
                ->get();

            foreach ($plan as $p) {
                $datas->push($p);
            }
        }

        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'data' => $data,
        ];

        return $this->responseSuccess($json);
    }

    // báo cáo chăm sóc khách hàng 23/11/23
    public function customerCareInterval() {
        $configIntervalCustomerCareObj = CompanyIntervalCustomerCare::query()->where('company_id', auth()->user()->info->company_id)->get();
        $configIntervalCustomerCare = $configIntervalCustomerCareObj->toArray();
        $count = count($configIntervalCustomerCare);
        for ($i = 0; $i < $count; $i++) {
            if ($i == 0) {
                $configIntervalCustomerCare[$i]['name'] = '<' . $configIntervalCustomerCare[$i]['month'] . ' tháng';
            } elseif ($i == $count - 1) {
                $configIntervalCustomerCare[$i]['name'] = '>' . $configIntervalCustomerCare[$i]['month'] . ' tháng';
            } else {
                $configIntervalCustomerCare[$i]['name'] = 'Từ ' . $configIntervalCustomerCare[$i - 1]['month'] . ' đến < ' . $configIntervalCustomerCare[$i]['month'] . ' tháng';
            }
        }
        $provinces = Province::query()->where('status', 1)->get();
        $areas = Area::getListData();
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo khách hàng theo thời gian chăm sóc theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo khách hàng theo thời gian chăm sóc theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo khách hàng theo thời gian chăm sóc theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo khách hàng theo thời gian chăm sóc theo bộ phận'),
        ];

        return view($this->view . '.customer_care_interval.index', compact('configIntervalCustomerCare', 'provinces', 'areas', 'permissions'));
    }

    public function customerCareIntervalSearchData(Request $request) {
        try{
            $rpService = new CustomerCareIntervalReportService();

            $data = $rpService->getData($request);

            $paginateData = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

            return $this->responseSuccess($paginateData);
        }catch (Exception $exception) {
            dd($exception);
        }

    }

    public function customerCareIntervalPrint(Request $request)
    {
        $rpService = new CustomerCareIntervalReportService();

        $data = $rpService->getData($request);

        $paginateData = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $configIntervalCustomerCare = CompanyIntervalCustomerCare::query()->where('company_id', $request->company_id)->get();
        $json['data'] = $paginateData;
        $json['config'] = $configIntervalCustomerCare;

        $result['CHI_TIET'] = (new CustomerCareIntervalReportService())->getTable($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_KHACH_HANG_THEO_THOI_GIAN_CHAM_SOC)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function customerCareIntervalExport(Request $request)
    {
        $rpService = new CustomerCareIntervalReportService();

        $data = $rpService->getData($request);

        $paginateData = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $configIntervalCustomerCare = CompanyIntervalCustomerCare::query()->where('company_id', $request->company_id)->get();
        $json['data'] = $paginateData;
        $json['config'] = $configIntervalCustomerCare;
        $count_rows = count($json['data']) +  $json['data']->reduce(function ($acc, $cur) {
            return $acc + count($cur['customers']);
        }, 0);
        if ($count_rows < 2000) {
            $result['CHI_TIET'] = (new CustomerCareIntervalReportService())->getTable($json);
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'Báo cáo khách hàng theo thời gian chăm sóc';
            $result['COLSPAN'] = count($json['config']) + 2;
            $result['WIDTH'] = 470 + (count($json['config']) * 280);

            return (new CustomerCareIntervalReportServiceExcel())
                ->forData($result)
                ->download('bao_cao_khach_hang_theo_thoi_gian_cham_soc.xlsx');
        } else {
            $user = auth()->user();
            CustomerCareIntervalReportServiceJob::dispatch($user, $json);
            $message = array(
                "message" => "Báo cáo khách hàng theo thời gian chăm sóc sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }

    }

    public function customerCareIntervalByEmployee() {
        $configIntervalCustomerCareObj = CompanyIntervalCustomerCare::query()->where('company_id', auth()->user()->info->company_id)->get();
        $configIntervalCustomerCare = $configIntervalCustomerCareObj->toArray();
        $count = count($configIntervalCustomerCare);
        for ($i = 0; $i < $count; $i++) {
            if ($i == 0) {
                $configIntervalCustomerCare[$i]['name'] = '<' . $configIntervalCustomerCare[$i]['month'] . ' tháng';
            } elseif ($i == $count - 1) {
                $configIntervalCustomerCare[$i]['name'] = '>' . $configIntervalCustomerCare[$i]['month'] . ' tháng';
            } else {
                $configIntervalCustomerCare[$i]['name'] = 'Từ ' . $configIntervalCustomerCare[$i - 1]['month'] . ' đến < ' . $configIntervalCustomerCare[$i]['month'] . ' tháng';
            }
        }
        $provinces = Province::query()->where('status', 1)->get();
        $areas = Area::getListData();
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo khách hàng theo nhân viên kinh doanh theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo khách hàng theo nhân viên kinh doanh theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo khách hàng theo nhân viên kinh doanh theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo khách hàng theo nhân viên kinh doanh theo bộ phận'),
        ];

        return view($this->view . '.customer_care_interval_by_employee.index', compact('configIntervalCustomerCare', 'provinces', 'areas', 'permissions'));
    }

    public function customerCareIntervalByEmployeeSearchData(Request $request) {
        try{
            $rpService = new CustomerCareIntervalByEmployeeReportService();

            $data = $rpService->getData($request);

            $paginateData = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

            return $this->responseSuccess($paginateData);
        }catch (Exception $exception) {
            dd($exception);
        }
    }

    public function customerCareIntervalByEmployeePrint(Request $request)
    {
        $rpService = new CustomerCareIntervalByEmployeeReportService();

        $data = $rpService->getData($request);

        $paginateData = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $configIntervalCustomerCare = CompanyIntervalCustomerCare::query()->where('company_id', $request->company_id)->get();
        $json['data'] = $paginateData;
        $json['config'] = $configIntervalCustomerCare;

        $result['CHI_TIET'] = (new CustomerCareIntervalByEmployeeReportService())->getTable($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_KHACH_HANG_THEO_NHAN_VIEN_KINH_DOANH)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function customerCareIntervalByEmployeeExport(Request $request)
    {
        $rpService = new CustomerCareIntervalByEmployeeReportService();

        $data = $rpService->getData($request);

        $paginateData = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        $configIntervalCustomerCare = CompanyIntervalCustomerCare::query()->where('company_id', $request->company_id)->get();
        $json['data'] = $paginateData;
        $json['config'] = $configIntervalCustomerCare;

        $result['CHI_TIET'] = (new CustomerCareIntervalByEmployeeReportService())->getTable($json);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Báo cáo khách hàng theo thời nhân viên kinh doanh';
        $result['COLSPAN'] = count($json['config']) + 2;
        $result['WIDTH'] = 690 + (count($json['config']) * 120);

        return (new CustomerCareIntervalReportServiceExcel())
            ->forData($result)
            ->download('bao_cao_khach_hang_theo_nhan_vien_kinh_doanh.xlsx');
    }

    public function targetBussinessEmployee()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];
        $years = Company::getYears();
        $now_year = Carbon::now()->format('Y');
        $provinces = Province::query()->where('status', 1)->get();
        $isRequire = true;
        $department_id = auth()->user()->info->department_id;
        $company_id = auth()->user()->info->department_id;
        $disable_part = true;
        return view($this->view . '.target.bussiness_employee', compact('permissions', 'years', 'provinces', 'now_year', 'isRequire', 'department_id', 'company_id', 'disable_part'));
    }

    public function targetBussinessEmployeeSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];

        if (auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty') || auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty')) {
            $datas = TargetBussinessEmployeeService::getTargetEmployeeReportSearchData($request);
        } else if (auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban')) {
            $datas = TargetBussinessEmployeeService::getTargetDepartmentPermissionReportSearchData($request);
        } else {
            $datas = TargetBussinessEmployeeService::getTargetEmployeePermissionReportSearchData($request);
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
        ];
        return $this->responseSuccess($json);
    }

    public function targetBussinessEmployeePrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];

        if (auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty') || auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty')) {
            $datas = TargetBussinessEmployeeService::getTargetEmployeeReportSearchData($request);
        } else if (auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban')) {
            $datas = TargetBussinessEmployeeService::getTargetDepartmentPermissionReportSearchData($request);
        } else {
            $datas = TargetBussinessEmployeeService::getTargetEmployeePermissionReportSearchData($request);
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
        ];
        $result['CHI_TIET'] = TargetBussinessEmployeeService::printTargetBussinessEmployee($json, $request);
        $result['NAM'] = $request->year;
        $result['HEADER'] = Company::findOrFail($request->company_id)->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_GIAO_CHI_TIEU_KINH_DOANH_THEO_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function targetBussinessEmployeeExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];

        if (auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty') || auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty')) {
            $datas = TargetBussinessEmployeeService::getTargetEmployeeReportSearchData($request);
        } else if (auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban')) {
            $datas = TargetBussinessEmployeeService::getTargetDepartmentPermissionReportSearchData($request);
        } else {
            $datas = TargetBussinessEmployeeService::getTargetEmployeePermissionReportSearchData($request);
        }
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
        ];
        $result['CHI_TIET'] = TargetBussinessEmployeeService::printTargetBussinessEmployee($json, $request);
        $result['NAM'] = $request->year;
        $result['HEADER'] = Company::findOrFail($request->company_id)->header;
        $result['TITLE'] = 'Báo cáo giao chỉ tiêu kinh doanh theo nhân viên';
        $result['COLSPAN'] = 16;
        $result['WIDTH'] = 1840;

        return (new TargetBussinessDepartmentServiceExcel())
            ->forData($result)
            ->download('bao_cao_giao_chi_tieu_kinh_doanh_theo_nhan_vien.xlsx');
    }

    public function targetBussinessDepartment()
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];
        $years = Company::getYears();
        $now_year = Carbon::now()->format('Y');
        $provinces = Province::query()->where('status', 1)->get();
        $isRequire = true;
        $department_id = auth()->user()->info->department_id;
        $company_id = auth()->user()->info->department_id;
        $disable_part = true;
        return view($this->view . '.target.department.bussiness_department', compact('permissions', 'years', 'provinces', 'now_year', 'isRequire', 'department_id', 'company_id', 'disable_part'));
    }

    public function targetBussinessDepartmentSearchData(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];

        if (auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty') || auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty')) {
            $datas = TargetBussinessDepartmentService::getTargetEmployeeReportSearchData($request);
        } else {
            $datas = TargetBussinessDepartmentService::getTargetEmployeePermissionReportSearchData($request);
        }

        $total = [
            'corporate_product_customer_number' => $datas->sum('corporate_product_customer_number') ?? 0,
            'corporate_product_quantity_value' => $datas->sum('corporate_product_quantity_value') ?? 0,
            'corporate_service_customer_number' => $datas->sum('corporate_service_customer_number') ?? 0,
            'corporate_service_quantity_value' => $datas->sum('corporate_service_quantity_value') ?? 0,
            'external_product_customer_number' => $datas->sum('external_product_customer_number') ?? 0,
            'external_product_quantity_value' => $datas->sum('external_product_quantity_value') ?? 0,
            'external_service_customer_number' => $datas->sum('external_service_customer_number') ?? 0,
            'external_service_quantity_value' => $datas->sum('external_service_quantity_value') ?? 0,
            'total_product_customer_number' => $datas->sum('total_product_customer_number') ?? 0,
            'total_product_quantity_value' => $datas->sum('total_product_quantity_value') ?? 0,
            'total_service_customer_number' => $datas->sum('total_service_customer_number') ?? 0,
            'total_service_quantity_value' => $datas->sum('total_service_quantity_value') ?? 0,
            'total_customer_number' => $datas->sum('total_customer_number') ?? 0,
            'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
        ];
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        return $this->responseSuccess($json);
    }

    public function targetBussinessDepartmentPrint(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];

        if (auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty') || auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty')) {
            $datas = TargetBussinessDepartmentService::getTargetEmployeeReportSearchData($request);
        } else {
            $datas = TargetBussinessDepartmentService::getTargetEmployeePermissionReportSearchData($request);
        }

        $total = [
            'corporate_product_customer_number' => $datas->sum('corporate_product_customer_number') ?? 0,
            'corporate_product_quantity_value' => $datas->sum('corporate_product_quantity_value') ?? 0,
            'corporate_service_customer_number' => $datas->sum('corporate_service_customer_number') ?? 0,
            'corporate_service_quantity_value' => $datas->sum('corporate_service_quantity_value') ?? 0,
            'external_product_customer_number' => $datas->sum('external_product_customer_number') ?? 0,
            'external_product_quantity_value' => $datas->sum('external_product_quantity_value') ?? 0,
            'external_service_customer_number' => $datas->sum('external_service_customer_number') ?? 0,
            'external_service_quantity_value' => $datas->sum('external_service_quantity_value') ?? 0,
            'total_product_customer_number' => $datas->sum('total_product_customer_number') ?? 0,
            'total_product_quantity_value' => $datas->sum('total_product_quantity_value') ?? 0,
            'total_service_customer_number' => $datas->sum('total_service_customer_number') ?? 0,
            'total_service_quantity_value' => $datas->sum('total_service_quantity_value') ?? 0,
            'total_customer_number' => $datas->sum('total_customer_number') ?? 0,
            'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
        ];
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = TargetBussinessDepartmentService::printTargetBussinessDepartment($json, $request);
        $result['NAM'] = $request->year;
        $result['HEADER'] = Company::findOrFail($request->company_id)->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_GIAO_CHI_TIEU_KINH_DOANH_THEO_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function targetBussinessDepartmentExport(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];

        if (auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty') || auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty')) {
            $datas = TargetBussinessDepartmentService::getTargetEmployeeReportSearchData($request);
        } else {
            $datas = TargetBussinessDepartmentService::getTargetEmployeePermissionReportSearchData($request);
        }

        $total = [
            'corporate_product_customer_number' => $datas->sum('corporate_product_customer_number') ?? 0,
            'corporate_product_quantity_value' => $datas->sum('corporate_product_quantity_value') ?? 0,
            'corporate_service_customer_number' => $datas->sum('corporate_service_customer_number') ?? 0,
            'corporate_service_quantity_value' => $datas->sum('corporate_service_quantity_value') ?? 0,
            'external_product_customer_number' => $datas->sum('external_product_customer_number') ?? 0,
            'external_product_quantity_value' => $datas->sum('external_product_quantity_value') ?? 0,
            'external_service_customer_number' => $datas->sum('external_service_customer_number') ?? 0,
            'external_service_quantity_value' => $datas->sum('external_service_quantity_value') ?? 0,
            'total_product_customer_number' => $datas->sum('total_product_customer_number') ?? 0,
            'total_product_quantity_value' => $datas->sum('total_product_quantity_value') ?? 0,
            'total_service_customer_number' => $datas->sum('total_service_customer_number') ?? 0,
            'total_service_quantity_value' => $datas->sum('total_service_quantity_value') ?? 0,
            'total_customer_number' => $datas->sum('total_customer_number') ?? 0,
            'total_quantity_value' => $datas->sum('total_quantity_value') ?? 0,
        ];
        $data = new LengthAwarePaginator($datas->forPage($request->current_page, $request->per_page)->values()->all(), $datas->count(), $request->per_page, $request->current_page);
        $json = [
            'draw' => $request->draw,
            'data' => $data,
            'total' => $total
        ];
        $result['CHI_TIET'] = TargetBussinessDepartmentService::printTargetBussinessDepartment($json, $request);
        $result['NAM'] = $request->year;
        $result['HEADER'] = Company::findOrFail($request->company_id)->header;
        $result['TITLE'] = 'Báo cáo giao chỉ tiêu kinh doanh theo phòng ban';
        $result['COLSPAN'] = 16;
        $result['WIDTH'] = 1840;

        return (new TargetBussinessDepartmentServiceExcel())
            ->forData($result)
            ->download('bao_cao_giao_chi_tieu_kinh_doanh_theo_phong_ban.xlsx');
    }

    public function targetBussinessPrintDetail(Request $request)
    {
        $collection = session()->get('request');
        $request = new Request($collection);
        if ($request->type_print == 'customer') {
            $json = $this->targerSearchCustomer($request);
            $result['CHI_TIET'] = TargetBussinessDepartmentService::printTargetBussinessCustomerDetail($json);
            $result['TEMPLATE_NAME'] = 'CHI TIẾT KHÁCH HÀNG';
        }
        $result['HEADER'] = Company::findOrFail($request->company_id)->header;
        $template = ReportTemplate::where('id', ReportTemplate::IN_CHI_TIET_POPUP_BAO_CAO_THI_TRUONG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function targetBussinessExportDetail(Request $request)
    {
        $collection = session()->get('request');
        $request = new Request($collection);
        if ($request->type_print == 'customer') {
            $json = $this->targerSearchCustomer($request);
            $result['CHI_TIET'] = TargetBussinessDepartmentService::printTargetBussinessCustomerDetail($json);
            $result['TITLE'] = 'Báo cáo giao chỉ tiêu kinh doanh chi tiết khách hàng';
        }
        $result['HEADER'] = Company::findOrFail($request->company_id)->header;
        $result['COLSPAN'] = 3;
        $result['WIDTH'] = 660;

        return (new TargetBussinessDepartmentServiceExcel())
            ->forData($result)
            ->download('bao_cao_giao_chi_tieu_kinh_doanh_chi_tiet_khach_hang.xlsx');
    }
}
