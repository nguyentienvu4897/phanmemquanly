<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\ExcelExports\CustomerCareReportServiceExcel;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Customers\CustomerCareBill;
use App\Model\Customers\CustomerCareQuestion;
use App\Services\CustomerCare\CustomerCareReportService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class CustomerCareReportController extends Controller
{
    use ResponseTrait;
    protected $view = 'customercare.reports';

    public function reportCustomerCare() {
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->distinct()
            ->get();
        $departments = Department::where('status', 1)->select(['id', 'name', 'company_id'])->get();
        $companies = Company::where('status', 1)->select(['id', 'name'])->get();

        return view($this->view. '.customer_care_report', compact('employees', 'departments', 'companies'));
    }

    public function getCustomerCareData(Request $request) {
        $data = CustomerCareBill::query()->with(['customer', 'employee_create.info'])->select([
            'customer_id',
            DB::raw('count(*) as total_bill'),
        ]);

        if($company_id = $request->company_id) {
            $data = $data->whereHas('employee_create.info', function ($q) use ($company_id) {
                    $q->where('company_id', $company_id);
            });
        }

        if($department_id = $request->department_id) {
            $data = $data->whereHas('employee_create.info', function ($q) use ($department_id) {
                $q->where('department_id', $department_id);
            });
        }

        if($request->employee_id) {
            $data = $data->where('created_by', $request->employee_id);
        }

        if($request->customer_id) {
            $data = $data->where('customer_id', $request->customer_id);
        }

        $data = $data->groupBy('customer_id')
            ->paginate($request->per_page, '', 'page', $request->current_page);

        $dataCollect = $data->getCollection()->map(function ($item) {
                $item->feedback_type_1 = $this->getStatisticFeedBack($item->customer_id, 1);
                $item->feedback_type_2 = $this->getStatisticFeedBack($item->customer_id, 2);
                $item->feedback_type_3 = $this->getStatisticFeedBack($item->customer_id, 3);
                $item->feedback_type_4 = $this->getStatisticFeedBack($item->customer_id, 4);
                $item->feedback_type_1_percent = round(($item->feedback_type_1/$item->total_bill)*100, 2);
                return $item;
        });

        $data->setCollection($dataCollect);

        $result =  [
            'data' => $data,
            'total' => $data->total()
        ];

        return $this->responseSuccess($result);
    }

    public function getCustomerCareBillDetail(Request $request)
    {

        $customerCareBills = CustomerCareBill::query()->where('customer_id', $request->customer_id);
        return Datatables::of($customerCareBills)
            ->editColumn('customer_care_type', function ($object) {
                return CustomerCareQuestion::TYPES[$object->customer_care_type]['name'];
            })
            ->editColumn('customer_feedback', function ($object) {
                return CustomerCareBill::FEEDBACKS[$object->customer_feedback]['name'];
            })
            ->editColumn('customer_rate', function ($object) {
                return number_format($object->customer_rate) .'*';
            })

            ->editColumn('created_at', function ($object) {
                return $object->created_at->format('d/m/Y H:i');
            })
            ->addIndexColumn()
            ->make(true);
    }

    private function getStatisticFeedBack($customerId, $feedback) {
        $customerCareBill = CustomerCareBill::query()->where('customer_id', $customerId)->get();
        return $customerCareBill->filter(function ($item) use ($feedback) {
            return $item->customer_feedback == $feedback;
        })->count();
    }

    // 24/7/23
    public function getContractsDataCustomerCare(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getContractsForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        return $this->responseSuccess([
            'data' => $data,
            'sum_total_money' => formatCurrency($sum_total_money),
        ]);
    }

    public function getContractsDataCustomerCarePrint(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getContractsForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        $json = [
            'data' => $data,
            'sum_total_money' => $sum_total_money,
        ];
        $customer = Customer::findOrFail($request->customer);
        $result['CHI_TIET'] = (new CustomerCareReportService())->getTableContracts($json);
        $result['KHACH_HANG'] = $customer->fullname;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BANG_HOP_DONG_HANG_HOA_CUA_KHACH_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function getContractsDataCustomerCareExport(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getContractsForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        $json = [
            'data' => $data,
            'sum_total_money' => $sum_total_money,
        ];
        $customer = Customer::findOrFail($request->customer);
        $result['CHI_TIET'] = (new CustomerCareReportService())->getTableContracts($json);
        $result['KHACH_HANG'] = $customer->fullname;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'BẢNG HỢP ĐỒNG HÀNG HÓA CỦA KHÁCH HÀNG';
        $result['COLSPAN'] = 7;

        return (new CustomerCareReportServiceExcel())
            ->forData($result)
            ->download('bang_hop_dong_hang_hoa.xlsx');
    }

    public function getWrContractsDataCustomerCare(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getWrContractsForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        return $this->responseSuccess([
            'data' => $data,
            'sum_total_money' => formatCurrency($sum_total_money),
        ]);
    }

    public function getWrContractsDataCustomerCarePrint(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getWrContractsForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        $json = [
            'data' => $data,
            'sum_total_money' => $sum_total_money,
        ];
        $customer = Customer::findOrFail($request->customer);
        $result['CHI_TIET'] = (new CustomerCareReportService())->getTableContracts($json);
        $result['KHACH_HANG'] = $customer->fullname;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BANG_HOP_DONG_DICH_VU_CUA_KHACH_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function getWrContractsDataCustomerCareExport(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getWrContractsForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        $json = [
            'data' => $data,
            'sum_total_money' => $sum_total_money,
        ];
        $customer = Customer::findOrFail($request->customer);
        $result['CHI_TIET'] = (new CustomerCareReportService())->getTableContracts($json);
        $result['KHACH_HANG'] = $customer->fullname;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'BẢNG HỢP ĐỒNG DỊCH VỤ CỦA KHÁCH HÀNG';
        $result['COLSPAN'] = 7;

        return (new CustomerCareReportServiceExcel())
            ->forData($result)
            ->download('bang_hop_dong_dich_vu.xlsx');
    }

    public function getQuotationDataCustomerCare(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getQuotationForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        return $this->responseSuccess([
            'data' => $data,
            'sum_total_money' => formatCurrency($sum_total_money),
        ]);
    }

    public function getQuotationDataCustomerCarePrint(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getQuotationForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        $json = [
            'data' => $data,
            'sum_total_money' => $sum_total_money,
        ];

        $customer = Customer::findOrFail($request->customer);
        $result['CHI_TIET'] = (new CustomerCareReportService())->getTableQuotations($json);
        $result['KHACH_HANG'] = $customer->fullname;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BANG_BAO_GIA_HANG_HOA_CUA_KHACH_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function getQuotationDataCustomerCareExport(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getQuotationForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        $json = [
            'data' => $data,
            'sum_total_money' => $sum_total_money,
        ];

        $customer = Customer::findOrFail($request->customer);
        $result['CHI_TIET'] = (new CustomerCareReportService())->getTableQuotations($json);
        $result['KHACH_HANG'] = $customer->fullname;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'BẢNG BÁO GIÁ HÀNG HÓA CỦA KHÁCH HÀNG';
        $result['COLSPAN'] = 6;

        return (new CustomerCareReportServiceExcel())
            ->forData($result)
            ->download('bang_bao_gia_hang_hoa.xlsx');
    }

    public function getWrQuotationDataCustomerCare(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getWrQuotationForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        return $this->responseSuccess([
            'data' => $data,
            'sum_total_money' => formatCurrency($sum_total_money),
        ]);
    }

    public function getWrQuotationDataCustomerCarePrint(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getWrQuotationForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        $json = [
            'data' => $data,
            'sum_total_money' => $sum_total_money,
        ];

        $customer = Customer::findOrFail($request->customer);
        $result['CHI_TIET'] = (new CustomerCareReportService())->getTableQuotations($json);
        $result['KHACH_HANG'] = $customer->fullname;
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BANG_BAO_GIA_DICH_VU_CUA_KHACH_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function getWrQuotationDataCustomerCareExport(Request $request) {
        $service = new CustomerCareReportService();

        $data = $service->getWrQuotationForReport($request);

        $sum_total_money = $data->get()->sum('total_after_vat');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        $json = [
            'data' => $data,
            'sum_total_money' => $sum_total_money,
        ];
        $customer = Customer::findOrFail($request->customer);
        $result['CHI_TIET'] = (new CustomerCareReportService())->getTableQuotations($json);
        $result['KHACH_HANG'] = $customer->fullname;
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'BẢNG BÁO GIÁ DỊCH VỤ CỦA KHÁCH HÀNG';
        $result['COLSPAN'] = 6;

        return (new CustomerCareReportServiceExcel())
            ->forData($result)
            ->download('bang_bao_gia_dich_vu.xlsx');
    }

    public function getProductDataCustomerCare(Request $request) {
        try{
            $service = new CustomerCareReportService();

            $data = $service->getProductForReport($request);

            $data = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

            return $this->responseSuccess([
                'data' => $data,
            ]);
        }catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function getProductDataCustomerCarePrint(Request $request) {
        try{
            $service = new CustomerCareReportService();

            $data = $service->getProductForReport($request);

            $data = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

            $customer = Customer::findOrFail($request->customer);
            $result['CHI_TIET'] = (new CustomerCareReportService())->getTableGroupProducts($data);
            $result['KHACH_HANG'] = $customer->fullname;
            $result['HEADER'] = Auth::user()->info->company->header;
            $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_THIET_BI_CUA_KHACH_HANG)->firstOrFail();
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        }catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function getProductDataCustomerCareExport(Request $request) {
        try{
            $service = new CustomerCareReportService();

            $data = $service->getProductForReport($request);

            $data = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

            $customer = Customer::findOrFail($request->customer);
            $result['CHI_TIET'] = (new CustomerCareReportService())->getTableGroupProducts($data);
            $result['KHACH_HANG'] = $customer->fullname;
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'DANH SÁCH THIẾT BỊ CỦA KHÁCH HÀNG';
            $result['COLSPAN'] = 10;

            return (new CustomerCareReportServiceExcel())
                ->forData($result)
                ->download('danh_sach_thiet_bi_cua_khach_hang.xlsx');
        }catch (\Exception $exception) {
            dd($exception);
        }

    }


}
