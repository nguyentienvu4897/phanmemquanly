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

class CustomerCareIntervalByEmployeeReportService {
    public $configIntervalCustomerCare;

    public function __construct()
    {
        $configIntervalCustomerCare = CompanyIntervalCustomerCare::query()->where('company_id', auth()->user()->info->company_id)->get();

        $this->configIntervalCustomerCare = $configIntervalCustomerCare;
    }

    public function getData($request) {
        if($request->target == 'quotation') {
            // lấy data báo giá
            $data = $this->getQuotationData($request);

            // xử lý data báo giá
            $result = $this->processIntervalTime($data, $request);

            // group theo phòng ban, ngày tạo
            $quotationsDepartment = FirmQuotation::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'd.id as department_id',
                    'd.name as department_name',
                ];
                $query->from('firm_quotations as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);

                $query->select($select);
            }, 'sub')
                ->select(['sub.*'])
                ->groupBy('sub.department_id');

            $wrQuotationsDepartment = WrServiceQuotation::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'd.id as department_id',
                    'd.name as department_name',
                ];
                $query->from('wr_service_quotations as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);

                $query->select($select);
            }, 'sub')
                ->select(['sub.*'])
                ->groupBy('sub.department_id');
            $quotationsDepartmentUnion = $quotationsDepartment->union($wrQuotationsDepartment)->get();

            // group theo nhân viên, phòng ban, ngày tạo
            $quotationsEmployee = FirmQuotation::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'd.id as department_id',
                    'd.name as department_name',
                    'fq.created_by',
                    'ep.fullname as employee_name',
                ];
                $query->from('firm_quotations as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);
                $query->select($select);
            }, 'sub')
                ->select(['sub.*'])
                ->groupBy('sub.department_id', 'sub.created_by');

            $wrQuotationsEmployee = WrServiceQuotation::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'd.id as department_id',
                    'd.name as department_name',
                    'fq.created_by',
                    'ep.fullname as employee_name',
                ];
                $query->from('wr_service_quotations as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);
                $query->select($select);
            }, 'sub')
                ->select(['sub.*'])
                ->groupBy('sub.department_id', 'sub.created_by');

            $quotationsDepartmentEmployeeUnion = $quotationsEmployee->union($wrQuotationsEmployee)->get();
            //

            $quotationsEmployeeProvince = FirmQuotation::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'p.id as province_id',
                    'p.name as province_name',
                    'fq.created_by',
                ];
                $query->from('firm_quotations as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);

                $query->select($select);
            }, 'sub')
                ->select('sub.*')
                ->groupBy('sub.created_by', 'sub.province_id');

            $wrQuotationsEmployeeProvince = WrServiceQuotation::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'p.id as province_id',
                    'p.name as province_name',
                    'fq.created_by',
                ];
                $query->from('wr_service_quotations as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);

                $query->select($select);
            }, 'sub')
                ->select('sub.*')
                ->groupBy('sub.created_by', 'sub.province_id');;

            $quotationsEmployeeProvinceUnion = $quotationsEmployeeProvince->union($wrQuotationsEmployeeProvince)->get();

            // Lấy danh sách employee_ids cho tất cả các department
            $employeeIdsByDepartment = $quotationsDepartmentEmployeeUnion->groupBy('department_id')->map->pluck('created_by');
            $provinceIdsByEmployee = $quotationsEmployeeProvinceUnion->groupBy('created_by')->map->pluck('province_id');

//            $quotationsByProvince = $result->groupBy(['created_by', 'province_id']);
            $quotationsByProvince = $result->groupBy(function ($item, $key) {
                return $item->created_by . '-' . $item->province_id;
            });

            $quotationsDepartment = $quotationsDepartmentUnion->map(function($q) use ($quotationsDepartmentEmployeeUnion, $quotationsEmployeeProvinceUnion, $result,
                $employeeIdsByDepartment, $provinceIdsByEmployee, $quotationsByProvince) {
                $employeeIds = $employeeIdsByDepartment[$q->department_id] ?? collect();
                $q->employees = $quotationsDepartmentEmployeeUnion->whereIn('created_by', $employeeIds)->values();

                $q->employees->map(function ($emp) use ($quotationsEmployeeProvinceUnion, $provinceIdsByEmployee, $quotationsByProvince, $result) {
                    $emp->provinces = $quotationsEmployeeProvinceUnion->where('created_by', $emp->created_by)->values();

                    $emp->provinces->map(function ($p) use ($quotationsByProvince, $result) {
                        $key = $p->created_by. '-' . $p->province_id;

//                        $p->customers = $result->where('created_by', $p->created_by)->where('province_id', $p->province_id)->values();
                        $p->customers = @$quotationsByProvince[$key]->values() ?? [];

                        return $p;
                    });

                    return $emp;
                });

                return $q;
            });



        } else if($request->target == 'contract') {
            $data = $this->getContractData($request);

            $result = $this->processIntervalTime($data, $request);

            // group theo phòng ban, ngày tạo
            $contractsDepartment = FirmContract::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'd.id as department_id',
                    'd.name as department_name',
                ];
                $query->from('firm_contracts as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);

                $query->select($select);
            }, 'sub')
                ->select(['sub.*'])
                ->groupBy('sub.department_id');

            $wrContractsDepartment = WrServiceContract::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'd.id as department_id',
                    'd.name as department_name',
                ];
                $query->from('wr_service_contracts as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);

                $query->select($select);
            }, 'sub')
                ->select(['sub.*'])
                ->groupBy('sub.department_id');

            $contractsDepartmentUnion = $contractsDepartment->union($wrContractsDepartment)->get();

            // group theo nhân viên, phòng ban, ngày tạo
            $contractsEmployee = FirmContract::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'd.id as department_id',
                    'd.name as department_name',
                    'fq.created_by',
                    'ep.fullname as employee_name',
                ];
                $query->from('firm_contracts as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);
                $query->select($select);
            }, 'sub')
                ->select(['sub.*'])
                ->groupBy('sub.department_id', 'sub.created_by');

            $wrContractsEmployee = WrServiceContract::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'd.id as department_id',
                    'd.name as department_name',
                    'fq.created_by',
                    'ep.fullname as employee_name',
                ];
                $query->from('wr_service_contracts as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);
                $query->select($select);
            }, 'sub')
                ->select(['sub.*'])
                ->groupBy('sub.department_id', 'sub.created_by');

            $contractsDepartmentEmployeeUnion = $contractsEmployee->union($wrContractsEmployee)->get();
            //

            $contractsEmployeeProvince = FirmContract::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'p.id as province_id',
                    'p.name as province_name',
                    'fq.created_by',
                ];
                $query->from('firm_contracts as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);

                $query->select($select);
            }, 'sub')
                ->select('sub.*')
                ->groupBy('sub.created_by', 'sub.province_id');

            $wrContractsEmployeeProvince = WrServiceContract::query()->fromSub(function ($query) use ($request) {
                $select = [
                    'p.id as province_id',
                    'p.name as province_name',
                    'fq.created_by',
                ];
                $query->from('wr_service_contracts as fq')
                    ->join('customers as c', 'fq.customer_id', '=', 'c.id')
                    ->join('provinces as p', 'c.province_id', 'p.id')
                    ->join('employees as e', 'fq.created_by', 'e.id')
                    ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
                    ->join('departments as d', 'ep.department_id', 'd.id');

                self::filter($query, $request);

                $query->select($select);
            }, 'sub')
                ->select('sub.*')
                ->groupBy('sub.created_by', 'sub.province_id');

            $contractsEmployeeProvinceUnion = $contractsEmployeeProvince->union($wrContractsEmployeeProvince)->get();

            $quotationsByProvince = $result->groupBy(function ($item, $key) {
                return $item->created_by . '-' . $item->province_id;
            });

            $quotationsDepartment = $contractsDepartmentUnion->map(function($q) use ($contractsDepartmentEmployeeUnion, $contractsEmployeeProvinceUnion, $result, $quotationsByProvince) {
                $employees = $contractsDepartmentEmployeeUnion->where('department_id', $q->department_id);
                $q->employees = $employees->values();

                $q->employees->map(function ($emp) use ($contractsDepartmentEmployeeUnion, $contractsEmployeeProvinceUnion, $result, $quotationsByProvince)  {
                    $emp->provinces = $contractsEmployeeProvinceUnion->where('created_by', $emp->created_by);

                    $emp->provinces = $emp->provinces->map(function ($p) use ($result, $quotationsByProvince) {
                        $key = $p->created_by. '-' . $p->province_id;

//                        $p->customers = $result->where('created_by', $p->created_by)->where('province_id', $p->province_id)->values();
                        $p->customers = @$quotationsByProvince[$key]->values() ?? [];

                        return $p;
                    })->values();

                    return $emp;
                })->values();

                return $q;
            });
        }

        return $quotationsDepartment;
    }

    public function getQuotationData($request) {
        $select = [
            'p.id as province_id',
            'p.name as province_name',
            DB::raw("CONCAT(c.code, ' - ' , c.fullname) AS customer_name"),
            'fq.customer_id',
            'fq.created_by',
            'd.id as department_id',
            'd.name as department_name',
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
        $quotations = $quotations->groupBy('customer_id', 'province_id', 'created_by', 'department_id');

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
            'd.id as department_id',
            'd.name as department_name',
            DB::raw('MAX(fq.created_at) as max_created_at'),
            DB::raw('CONCAT(d.code, " - ", ep.fullname) as employee_name'),
        ];

        // cấu hình khoảng thời gian theo dõi khách hàng
        foreach ($this->configIntervalCustomerCare as $configInterval) {
            $start_at = Carbon::now()->subMonths($configInterval['month'])->format('Y-m-d');
            $end_at = Carbon::now()->format('Y-m-d');
            array_push($select, DB::raw('(CASE WHEN MAX(fq.created_at) >= "'.$start_at.'" AND MAX(fq.created_at) <= "'.$end_at.'" THEN MAX(fq.created_at) END) as customer_id_month_'.$configInterval['month'].''));
        }

        // hd thường
        $firmContracts = FirmContract::query()->from('firm_contracts as fq')
            ->select($select)
            ->join('customers as c', 'fq.customer_id', '=', 'c.id')
            ->join('provinces as p', 'c.province_id', 'p.id')
            ->join('employees as e', 'fq.created_by', 'e.id')
            ->join('employee_infos as ep', 'e.employee_info_id', 'ep.id')
            ->join('departments as d', 'ep.department_id', 'd.id');

        self::filter($firmContracts, $request);
        $firmContracts = $firmContracts->groupBy('customer_id', 'province_id', 'created_by', 'department_id');

        // hd dịch vụ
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
        $contractUnion = $firmContracts->unionAll($wr_contracts)->get();


        return $contractUnion;
    }

    // process time cho báo giá
    public function processIntervalTime($collections, $request) {
        $grouped = $collections->groupBy('created_by')->transform(function($item, $k) {
            return $item->groupBy('customer_id');
        });

        $quotationGroups = $grouped->map(function ($q) {
            $q = $q->map(function ($item) {
                return $item->sortByDesc('max_created_at')->first();
            });
            return $q;
        })->flatten();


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

        return $quotationGroups;
    }

    public static function filter($query, $request) {
        if (auth()->user()->can('Xem báo cáo khách hàng theo nhân viên kinh doanh theo tổng công ty')) {
        } else if (auth()->user()->can('Xem báo cáo khách hàng theo nhân viên kinh doanh theo công ty')) {
            $query->where('ep.company_id', auth()->user()->info->company_id);
        } else if (auth()->user()->can('Xem báo cáo khách hàng theo nhân viên kinh doanh theo phòng ban')) {
            $query->where('ep.department_id', auth()->user()->info->department_id);
        } else if (auth()->user()->can('Xem báo cáo khách hàng theo nhân viên kinh doanh theo bộ phận')) {
            $query->where('ep.part_id', auth()->user()->info->part_id);
        } else $query->where('e.id', auth()->user()->id);


        if($request->employee_id) {
            $query->where('e.id', $request->employee_id);
        }

        if($request->customer) {
            $query->where('c.id', $request->customer);
        }

        if($request->area_ids) {
            $province_ids = Province::query()->whereIn('area_id', $request->area_ids)->pluck('id')->toArray();

            $query->whereIn('c.province_id', $province_ids);
        }

        if($request->province_ids) {
            $query->whereIn('c.province_id', $request->province_ids);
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

        $title_more = '';
        $total_months = [];
        foreach ($data['config'] as $config) {
            $title_more .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>'.$config->month.' tháng</b></td>';
            $total_months[$config->month] = $data['data']->reduce(function ($acc, $cur) use ($config) {
                return $cur->employees->reduce(function ($acc1, $cur1) use ($config) {
                    return $cur1->provinces->reduce(function ($acc2, $cur2) use ($config) {
                        return $cur2->customers->reduce(function ($acc3, $cur3) use ($config) {
                            return collect($cur3['months'])->reduce(function ($acc4, $cur4) use ($config) {
                                if (!empty($cur4['value']) && $config->month == $cur4['month']) {
                                    return $acc4 += 1;
                                }
                                return $acc4;
                            }, $acc3);
                        }, $acc2);
                    }, $acc1);
                }, $acc);
            }, 0);
        }

        foreach ($data['data'] as $index => $department) {
            $department_total_months = [];
            foreach ($data['config'] as $config) {
                $department_total_months[$config->month] = $department->employees->reduce(function ($acc1, $cur1) use ($config) {
                    return $cur1->provinces->reduce(function ($acc2, $cur2) use ($config) {
                        return $cur2->customers->reduce(function ($acc3, $cur3) use ($config) {
                            return collect($cur3['months'])->reduce(function ($acc4, $cur4) use ($config) {
                                if (!empty($cur4['value']) && $config->month == $cur4['month']) {
                                    return $acc4 += 1;
                                }
                                return $acc4;
                            }, $acc3);
                        }, $acc2);
                    }, $acc1);
                }, 0);
            }
            $rows .= '<tr style="font-size:17px;">';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['department_name']). ' ('. array_sum($department_total_months) .' khách)</b></td>';
            foreach ($department_total_months as $total) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center"><b>'. formatCurrency($total) .' khách</b></td>';
            }
            $rows .= '</tr>';

            foreach ($department['employees'] as $employeeIndex => $employee) {
                $employee_total_months = [];
                foreach ($data['config'] as $config) {
                    $employee_total_months[$config->month] = $employee->provinces->reduce(function ($acc2, $cur2) use ($config) {
                        return $cur2->customers->reduce(function ($acc3, $cur3) use ($config) {
                            return collect($cur3['months'])->reduce(function ($acc4, $cur4) use ($config) {
                                if (!empty($cur4['value']) && $config->month == $cur4['month']) {
                                    return $acc4 += 1;
                                }
                                return $acc4;
                            }, $acc3);
                        }, $acc2);
                    }, 0);
                }
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'.'.($employeeIndex +1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $employee['employee_name']). ' ('. array_sum($employee_total_months) .' khách)</b></td>';
                foreach ($employee_total_months as $total) {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center"><b>'. formatCurrency($total) .' khách</b></td>';
                }
                $rows .= '</tr>';

                foreach ($employee['provinces'] as $provinceIndex => $province) {
                    $province_total_months = [];
                    foreach ($data['config'] as $config) {
                        $province_total_months[$config->month] = $province->customers->reduce(function ($acc3, $cur3) use ($config) {
                            return collect($cur3['months'])->reduce(function ($acc4, $cur4) use ($config) {
                                if (!empty($cur4['value']) && $config->month == $cur4['month']) {
                                    return $acc4 += 1;
                                }
                                return $acc4;
                            }, $acc3);
                        }, 0);
                    }
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'.'.($employeeIndex +1) .'.'.($provinceIndex+1) .'</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $province['province_name']). ' ('. array_sum($province_total_months) .' khách)</b></td>';
                    foreach ($province_total_months as $total) {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center"><b>'. formatCurrency($total) .' khách</b></td>';
                    }
                    $rows .= '</tr>';

                    foreach ($province['customers'] as $customerIndex => $customer) {
                        $rows .= '<tr>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1) .'.'.($employeeIndex +1) .'.'.($provinceIndex+1).'.'.($customerIndex+1) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $customer['customer_name']). '</td>';
                        foreach ($customer['months'] as $month) {
                            if (isset($month['value'])) {
                                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. Carbon::parse($month['value'])->format("d/m/Y") .'</td>';
                            } else {
                                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;"></td>';
                            }
                        }
                        $rows .= '</tr>';
                    }
                }
            }
        }

        $title_total = '';
        foreach ($total_months as $key => $total) {
            $title_total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>'.formatCurrency($total).' khách</b></td>';
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 620px"><b>Khách hàng</b></td>
                    '.$title_more.'
                </tr>
                <tr style="font-size:18px;">
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b></b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left; width: 620px"><b>Tổng cộng ('. array_sum($total_months) .' khách)</b></td>
                    '.$title_total.'
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
