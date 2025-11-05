<?php
namespace App\Services\Reports;

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Common\CompanyIntervalCustomerCare;
use App\Model\Common\Province;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Plan\Market\MarketEmployeePlan;
use App\Model\Plan\Market\MarketEmployeePlanCustomer;
use App\Model\Plan\SalesCompanyPlan;
use App\Model\Plan\SalesEmployeePlan;
use App\Model\Plan\SalesEmployeePlanCustomer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Calculation\Statistical\Distributions\F;

class CustomerCareIntervalReportService {
    public $configIntervalCustomerCare;

    public function __construct()
    {
        $configIntervalCustomerCare = CompanyIntervalCustomerCare::query()->where('company_id', auth()->user()->info->company_id)->get();

        $this->configIntervalCustomerCare = $configIntervalCustomerCare;
    }

    public function getData($request) {
        if($request->target == 'quotation') {
            $data = $this->getQuotationData($request);
        } else if($request->target == 'contract') {
            $data = $this->getContractData($request);
        }

        $result = $this->processIntervalTime($data, $request);

        return $result;
    }

    public function getQuotationData($request) {
        $select = [
            'p.id as province_id',
            'p.name as province_name',
            DB::raw("CONCAT(c.code, ' - ' , c.fullname) AS customer_name"),
            'fq.customer_id',
            'fq.created_by',
            DB::raw('MAX(fq.created_at) as max_created_at'),
            DB::raw('CONCAT(d.code, " - ", ep.fullname) as employee_name'),
        ];

        // cấu hình khoảng thời gian theo dõi khách hàng
        foreach ($this->configIntervalCustomerCare as $configInterval) {
            $start_at = Carbon::now()->subMonths($configInterval['month'])->format('Y-m-d');
            $end_at = Carbon::now()->format('Y-m-d');
            array_push($select, DB::raw('(CASE WHEN MAX(fq.created_at) >= "'.$start_at.'" AND MAX(fq.created_at) <= "'.$end_at.'" THEN MAX(fq.created_at) END) as customer_id_month_'.$configInterval['month'].''));
        }

        // báo giá thường
        $quotations = FirmQuotation::query()->from('firm_quotations as fq')
            ->select($select)
            ->join('customers as c', 'fq.customer_id', '=', 'c.id')
            ->join('provinces as p', 'c.province_id', 'p.id')
            ->join('employees as e', 'fq.created_by', 'e.id')
            ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
            ->join('departments as d', 'ep.department_id', 'd.id');

        self::filter($quotations, $request);
        $quotations = $quotations->groupBy('customer_id', 'province_id', 'created_by');

        // báo giá dịch vụ
        $wr_quotations = WrServiceQuotation::query()->from('wr_service_quotations as fq')
            ->select($select)
            ->join('customers as c', 'fq.customer_id', '=', 'c.id')
            ->join('provinces as p', 'c.province_id', 'p.id')
            ->join('employees as e', 'fq.created_by', 'e.id')
            ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
            ->join('departments as d', 'ep.department_id', 'd.id');

        self::filter($wr_quotations, $request);
        $wr_quotations = $wr_quotations->groupBy('customer_id', 'province_id', 'created_by');

        // union báo giá hãng với báo giá dịch vụ
        $quotationGroups = $quotations->unionAll($wr_quotations)->get();

        return $quotationGroups;
    }

    public function getContractData($request) {
        $select = [
            'p.id as province_id',
            'p.name as province_name',
            DB::raw("CONCAT(c.code, ' - ' , c.fullname) AS customer_name"),
            'fq.customer_id',
            'fq.created_by',
            DB::raw('MAX(fq.created_at) as max_created_at'),
            DB::raw('CONCAT(d.code, " - ", ep.fullname) as employee_name'),
        ];

        // cấu hình khoảng thời gian theo dõi khách hàng
        foreach ($this->configIntervalCustomerCare as $configInterval) {
            $start_at = Carbon::now()->subMonths($configInterval['month'])->format('Y-m-d');
            $end_at = Carbon::now()->format('Y-m-d');
            array_push($select, DB::raw('(CASE WHEN MAX(fq.created_at) >= "'.$start_at.'" AND MAX(fq.created_at) <= "'.$end_at.'" THEN MAX(fq.created_at) END) as customer_id_month_'.$configInterval['month'].''));
        }

        // hđ thường
        $contracts = FirmContract::query()->from('firm_contracts as fq')
            ->select($select)
            ->join('customers as c', 'fq.customer_id', '=', 'c.id')
            ->join('provinces as p', 'c.province_id', 'p.id')
            ->join('employees as e', 'fq.created_by', 'e.id')
            ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
            ->join('departments as d', 'ep.department_id', 'd.id');

        self::filter($contracts, $request);
        $contracts = $contracts->groupBy('customer_id', 'province_id', 'created_by');

        // hđ dịch vụ
        $wr_contracts = WrServiceContract::query()->from('wr_service_contracts as fq')
            ->select($select)
            ->join('customers as c', 'fq.customer_id', '=', 'c.id')
            ->join('provinces as p', 'c.province_id', 'p.id')
            ->join('employees as e', 'fq.created_by', 'e.id')
            ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
            ->join('departments as d', 'ep.department_id', 'd.id');

        self::filter($wr_contracts, $request);
        $wr_contracts = $wr_contracts->groupBy('customer_id', 'province_id', 'created_by');

        // union báo giá hãng với báo giá dịch vụ
        $contractsGroup = $contracts->unionAll($wr_contracts)->get();

        return $contractsGroup;
    }

    public function processIntervalTime($collections, $request) {
        /// group theo customer_id và lấy ngày gần nhất
        $quotationGroups = $collections->groupBy('customer_id')->map(function ($q) {
            return $q->sortByDesc('max_created_at')->first();
        });

        $configIntervalCustomerCare = $this->configIntervalCustomerCare;

        if($request->company_id) {
            $configIntervalCustomerCare = CompanyIntervalCustomerCare::query()->where('company_id', $request->company_id)->get();
        }

        // map về 1 mảng month = []
        $quotationGroups = $quotationGroups->map(function ($q) use ($configIntervalCustomerCare) {
            $months = [];
            foreach ($configIntervalCustomerCare as $configInterval) {
                if(count(array_filter($months, function ($item) {
                    return $item['value'] && $item['value'];
                }))) {
                    $months[] = [
                        'month' => $configInterval['month'],
                        'value' => null,
                        'employee_name' => $q['employee_name']
                    ];
                } else {
                    $months[] = [
                        'month' => $configInterval['month'],
                        'value' => $q['customer_id_month_'.$configInterval['month']],
                        'employee_name' => $q['employee_name']
                    ];
                }
            }

            $q->months = $months;

            $q->type = 2;
            foreach ($q->months as $month) {
                if($month['value']) $q->type = 1;
            }

            return $q;
        })->sortBy('type');

        // có phát sinh
        if($request->condition_customer == 2) {
            $quotationGroups = $quotationGroups->filter(function ($q) {
                return count(array_filter($q->months, function ($item)  {
                    return  !is_null($item['value']);
                }));
            });
        }

        if($request->condition_customer == 3) {
            $quotationGroups = $quotationGroups->filter(function ($q) {
                return ! count(array_filter($q->months, function ($item)  {
                    return !is_null($item['value']);
                }));
            });
        }

        // nhóm theo province_id
        $quotationGroupProvince = $quotationGroups->groupBy('province_id')->map(function ($p) use ($configIntervalCustomerCare) {
            $months = [];

            foreach ($configIntervalCustomerCare as $configInterval) {
                $months[] = $p->sum(function ($item) use ($configInterval) {
                      $filterItem = array_filter($item->months, function ($item) use ($configInterval) {
                          return $item['month'] == $configInterval['month'] && !is_null($item['value']);
                      });

                      if(count($filterItem)) {
                          return count($filterItem);
                      }
                 });
            }

            $total = [];
            // tổng khách ko có phát sinh
            $total_customer_none = 0;

            foreach ($p as $item) {
                $filterItem = array_filter($item->months, function ($item)  {
                    return !is_null($item['value']);
                });

                if(! count($filterItem)) {
                    $total_customer_none += 1;
                }
            }

            $total['total_customer'] = $p->count();
            $total['total_customer_none'] = $total_customer_none;

            $province_arr = [
                'province_id' => $p[0]->province_id,
                'province_name' => $p[0]->province_name,
                'customers' => $p,
                'months' => $months,
                'total' => $total,
            ];

            return $province_arr;
        })->values();

        return $quotationGroupProvince;
    }

    public static function filter($query, $request) {
        if (auth()->user()->can('Xem báo cáo khách hàng theo thời gian chăm sóc theo tổng công ty')) {
        } else if (auth()->user()->can('Xem báo cáo khách hàng theo thời gian chăm sóc theo công ty')) {
            $query->where('ep.company_id', auth()->user()->info->company_id);
        } else if (auth()->user()->can('Xem báo cáo khách hàng theo thời gian chăm sóc theo phòng ban')) {
            $query->where('ep.department_id', auth()->user()->info->department_id);
        } else if (auth()->user()->can('Xem báo cáo khách hàng theo thời gian chăm sóc theo bộ phận')) {
            $query->where('ep.part_id', auth()->user()->info->part_id);
        } else $query->where('e.id', auth()->user()->id);


        if($request->customer) {
            $query->where('c.id', $request->customer);
        }

        if($request->province_ids) {
            $query->whereIn('c.province_id', $request->province_ids);
        }

        if($request->area_ids) {
            $province_ids = Province::query()->whereIn('area_id', $request->area_ids)->pluck('id')->toArray();

            $query->whereIn('c.province_id', $province_ids);
        }

        if($request->company_id) {
            $query->where('ep.company_id', $request->company_id);
        }

        if($request->department_id) {
            $query->where('ep.department_id', $request->department_id);
        }

        if($request->part_id) {
            $query->where('ep.part_id', $request->part_id);
        }
    }

    public function getTable($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $province) {
            $rows .= '<tr style="font-size:18px;">';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $province['province_name']). ' ('.formatCurrency($province['total']['total_customer']).' khách - '.formatCurrency($province['total']['total_customer_none']).' khách chưa phát sinh)</b></td>';
            foreach ($province['months'] as $month) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center"><b>'. formatCurrency($month) .' khách</b></td>';
            }
            $rows .= '</tr>';

            foreach ($province['customers'] as $customerIndex => $customer) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($customerIndex + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $customer['customer_name'] ).'</td>';
                foreach ($customer['months'] as $month) {
                    if (isset($month['value'])) {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;">'. Carbon::parse($month['value'])->format("d/m/Y") .' - '. str_replace('&', ' &amp; ', $month['employee_name']) .'</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"></td>';
                    }
                }
                $rows .= '</tr>';
            }
        }

        $title_more = '';
        foreach ($data['config'] as $config) {
            $title_more .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 280px"><b>'.$config->month.' tháng</b></td>';
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 420px"><b>Khách hàng</b></td>
                    '.$title_more.'
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
