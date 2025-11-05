<?php
namespace App\Services\Reports;

use App\Model\Common\Province;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CompareContractByTimeReportService {

    public static function getDataReport($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        $datas = new Collection();
        $fixed = new Collection();
        $compare = new Collection();
        // target 1 tổng hợp
        if ($request->target == 1) {
            self::getMarketPlanProvinceTimeFixed($fixed, $request, $permissions);
            self::getMarketPlanProvinceTimeCompare($compare, $request, $permissions);

            foreach ($fixed as $f) {
                $pr = $compare->where('province_id', $f['province_id'])
                    ->first();
                $result = $f->toArray();
                if ($pr) {
                    $result['c_number_customer_ary'] = $pr['c_number_customer_ary'];
                    $result['c_number_customer'] = $pr['c_number_customer'];
                    $result['c_number_contract'] = $pr['c_number_contract'];
                    $result['c_total_after_vat'] = $pr['c_total_after_vat'];
                    $result['c_year'] = $pr['c_year'];
                    $result['c_f_quarter'] = $pr['c_f_quarter'] ?? 0;
                    $result['c_f_month'] = $pr['c_f_month'] ?? 0;
                    $result['number_customer_diff'] = $result['c_number_customer'] - $result['number_customer'];
                    $result['number_contract_diff'] = $result['c_number_contract'] - $result['number_contract'];
                    $result['total_after_vat_diff'] = $result['c_total_after_vat'] - $result['total_after_vat'];

                    $per_number_customer = ($result['number_customer']) ? ($result['number_customer_diff'] / $result['number_customer']) * 100 : 0;
                    $result['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

                    $per_number_contract = ($result['number_contract']) ? ($result['number_contract_diff'] / $result['number_contract']) * 100 : 0;
                    $result['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

                    $per_total_after_vat = ($result['total_after_vat']) ? ($result['total_after_vat_diff'] / $result['total_after_vat']) * 100 : 0;
                    $result['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
                } else {
                    $result['c_number_customer_ary'] = [];
                    $result['c_number_customer'] = 0;
                    $result['c_number_contract'] = 0;
                    $result['c_total_after_vat'] = 0;
                    $result['c_year'] = $request->year_c ?? 0;
                    $result['c_f_quarter'] = $request->quarterly_c ?? 0;
                    $result['c_f_month'] = $request->from_month_c ?? 0;
                    $result['number_customer_diff'] = $result['c_number_customer'] - $result['number_customer'];
                    $result['number_contract_diff'] = $result['c_number_contract'] - $result['number_contract'];
                    $result['total_after_vat_diff'] = $result['c_total_after_vat'] - $result['total_after_vat'];

                    $per_number_customer = ($result['number_customer']) ? ($result['number_customer_diff'] / $result['number_customer']) * 100 : 0;
                    $result['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

                    $per_number_contract = ($result['number_contract']) ? ($result['number_contract_diff'] / $result['number_contract']) * 100 : 0;
                    $result['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

                    $per_total_after_vat = ($result['total_after_vat']) ? ($result['total_after_vat_diff'] / $result['total_after_vat']) * 100 : 0;
                    $result['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
                }
                $datas->push($result);
            }

            foreach ($compare as $comp) {
                $pr = $fixed->where('province_id', $comp['province_id'])
                    ->first();
                $result = $comp->toArray();

                if ($pr) {
                } else {
                    $result['number_customer_ary'] = [];
                    $result['number_customer'] = 0;
                    $result['number_contract'] = 0;
                    $result['total_after_vat'] = 0;
                    $result['year'] = $request->year_c ?? 0;
                    $result['f_quarter'] = $request->quarterly_c ?? 0;
                    $result['f_month'] = $request->from_month_c ?? 0;
                    $result['number_customer_diff'] = $result['c_number_customer'] - $result['number_customer'];
                    $result['number_contract_diff'] = $result['c_number_contract'] - $result['number_contract'];
                    $result['total_after_vat_diff'] = $result['c_total_after_vat'] - $result['total_after_vat'];

                    $per_number_customer = ($result['number_customer']) ? ($result['number_customer_diff'] / $result['number_customer']) * 100 : 0;
                    $result['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

                    $per_number_contract = ($result['number_contract']) ? ($result['number_contract_diff'] / $result['number_contract']) * 100 : 0;
                    $result['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

                    $per_total_after_vat = ($result['total_after_vat']) ? ($result['total_after_vat_diff'] / $result['total_after_vat']) * 100 : 0;
                    $result['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);

                    $datas->push($result);
                }
            }

        // target 2 hợp đồng bán hàng
        } else if ($request->target == 2) {
            self::getMarketPlanProvinceTimeProductFixed($fixed, $request, $permissions);
            self::getMarketPlanProvinceTimeProductCompare($compare, $request, $permissions);
            foreach ($fixed as $f) {
                $pr = $compare->where('province_id', $f['province_id'])
                    ->first();
                $result = $f->toArray();
                if ($pr) {
                    $result['c_number_customer_ary'] = $pr['c_number_customer_ary'];
                    $result['c_number_customer'] = $pr['c_number_customer'];
                    $result['c_number_contract'] = $pr['c_number_contract'];
                    $result['c_total_after_vat'] = $pr['c_total_after_vat'];
                    $result['c_year'] = $pr['c_year'];
                    $result['c_f_quarter'] = $pr['c_f_quarter'] ?? 0;
                    $result['c_f_month'] = $pr['c_f_month'] ?? 0;
                    $result['number_customer_diff'] = $result['c_number_customer'] - $result['number_customer'];
                    $result['number_contract_diff'] = $result['c_number_contract'] - $result['number_contract'];
                    $result['total_after_vat_diff'] = $result['c_total_after_vat'] - $result['total_after_vat'];

                    $per_number_customer = ($result['number_customer']) ? ($result['number_customer_diff'] / $result['number_customer']) * 100 : 0;
                    $result['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

                    $per_number_contract = ($result['number_contract']) ? ($result['number_contract_diff'] / $result['number_contract']) * 100 : 0;
                    $result['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

                    $per_total_after_vat = ($result['total_after_vat']) ? ($result['total_after_vat_diff'] / $result['total_after_vat']) * 100 : 0;
                    $result['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
                } else {
                    $result['c_number_customer_ary'] = [];
                    $result['c_number_customer'] = 0;
                    $result['c_number_contract'] = 0;
                    $result['c_total_after_vat'] = 0;
                    $result['c_year'] = $request->year_c ?? 0;
                    $result['c_f_quarter'] = $request->quarterly_c ?? 0;
                    $result['c_f_month'] = $request->from_month_c ?? 0;
                    $result['number_customer_diff'] = $result['c_number_customer'] - $result['number_customer'];
                    $result['number_contract_diff'] = $result['c_number_contract'] - $result['number_contract'];
                    $result['total_after_vat_diff'] = $result['c_total_after_vat'] - $result['total_after_vat'];

                    $per_number_customer = ($result['number_customer']) ? ($result['number_customer_diff'] / $result['number_customer']) * 100 : 0;
                    $result['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

                    $per_number_contract = ($result['number_contract']) ? ($result['number_contract_diff'] / $result['number_contract']) * 100 : 0;
                    $result['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

                    $per_total_after_vat = ($result['total_after_vat']) ? ($result['total_after_vat_diff'] / $result['total_after_vat']) * 100 : 0;
                    $result['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
                }
                $datas->push($result);
            }

            foreach ($compare as $comp) {
                $pr = $fixed->where('province_id', $comp['province_id'])
                    ->first();
                $result = $comp->toArray();

                if ($pr) {
                } else {
                    $result['number_customer_ary'] = [];
                    $result['number_customer'] = 0;
                    $result['number_contract'] = 0;
                    $result['total_after_vat'] = 0;
                    $result['year'] = $request->year_c ?? 0;
                    $result['f_quarter'] = $request->quarterly_c ?? 0;
                    $result['f_month'] = $request->from_month_c ?? 0;
                    $result['number_customer_diff'] = $result['c_number_customer'] - $result['number_customer'];
                    $result['number_contract_diff'] = $result['c_number_contract'] - $result['number_contract'];
                    $result['total_after_vat_diff'] = $result['c_total_after_vat'] - $result['total_after_vat'];

                    $per_number_customer = ($result['number_customer']) ? ($result['number_customer_diff'] / $result['number_customer']) * 100 : 0;
                    $result['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

                    $per_number_contract = ($result['number_contract']) ? ($result['number_contract_diff'] / $result['number_contract']) * 100 : 0;
                    $result['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

                    $per_total_after_vat = ($result['total_after_vat']) ? ($result['total_after_vat_diff'] / $result['total_after_vat']) * 100 : 0;
                    $result['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);

                    $datas->push($result);
                }
            }

            // target 3 hợp đồng dịch vụ
        } else {
            self::getMarketPlanProvinceTimeServiceFixed($fixed, $request, $permissions);
            self::getMarketPlanProvinceTimeServiceCompare($compare, $request, $permissions);
            foreach ($fixed as $f) {
                $pr = $compare->where('province_id', $f['province_id'])
                    ->first();
                $result = $f->toArray();
                if ($pr) {
                    $result['c_number_customer_ary'] = $pr['c_number_customer_ary'];
                    $result['c_number_customer'] = $pr['c_number_customer'];
                    $result['c_number_contract'] = $pr['c_number_contract'];
                    $result['c_total_after_vat'] = $pr['c_total_after_vat'];
                    $result['c_year'] = $pr['c_year'];
                    $result['c_f_quarter'] = $pr['c_f_quarter'] ?? 0;
                    $result['c_f_month'] = $pr['c_f_month'] ?? 0;
                    $result['number_customer_diff'] = $result['c_number_customer'] - $result['number_customer'];
                    $result['number_contract_diff'] = $result['c_number_contract'] - $result['number_contract'];
                    $result['total_after_vat_diff'] = $result['c_total_after_vat'] - $result['total_after_vat'];

                    $per_number_customer = ($result['number_customer']) ? ($result['number_customer_diff'] / $result['number_customer']) * 100 : 0;
                    $result['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

                    $per_number_contract = ($result['number_contract']) ? ($result['number_contract_diff'] / $result['number_contract']) * 100 : 0;
                    $result['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

                    $per_total_after_vat = ($result['total_after_vat']) ? ($result['total_after_vat_diff'] / $result['total_after_vat']) * 100 : 0;
                    $result['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
                } else {
                    $result['c_number_customer_ary'] = [];
                    $result['c_number_customer'] = 0;
                    $result['c_number_contract'] = 0;
                    $result['c_total_after_vat'] = 0;
                    $result['c_year'] = $request->year_c ?? 0;
                    $result['c_f_quarter'] = $request->quarterly_c ?? 0;
                    $result['c_f_month'] = $request->from_month_c ?? 0;
                    $result['number_customer_diff'] = $result['c_number_customer'] - $result['number_customer'];
                    $result['number_contract_diff'] = $result['c_number_contract'] - $result['number_contract'];
                    $result['total_after_vat_diff'] = $result['c_total_after_vat'] - $result['total_after_vat'];

                    $per_number_customer = ($result['number_customer']) ? ($result['number_customer_diff'] / $result['number_customer']) * 100 : 0;
                    $result['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

                    $per_number_contract = ($result['number_contract']) ? ($result['number_contract_diff'] / $result['number_contract']) * 100 : 0;
                    $result['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

                    $per_total_after_vat = ($result['total_after_vat']) ? ($result['total_after_vat_diff'] / $result['total_after_vat']) * 100 : 0;
                    $result['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);
                }
                $datas->push($result);
            }

            foreach ($compare as $comp) {
                $pr = $fixed->where('province_id', $comp['province_id'])
                    ->first();
                $result = $comp->toArray();

                if ($pr) {
                } else {
                    $result['number_customer_ary'] = [];
                    $result['number_customer'] = 0;
                    $result['number_contract'] = 0;
                    $result['total_after_vat'] = 0;
                    $result['year'] = $request->year_c ?? 0;
                    $result['f_quarter'] = $request->quarterly_c ?? 0;
                    $result['f_month'] = $request->from_month_c ?? 0;
                    $result['number_customer_diff'] = $result['c_number_customer'] - $result['number_customer'];
                    $result['number_contract_diff'] = $result['c_number_contract'] - $result['number_contract'];
                    $result['total_after_vat_diff'] = $result['c_total_after_vat'] - $result['total_after_vat'];

                    $per_number_customer = ($result['number_customer']) ? ($result['number_customer_diff'] / $result['number_customer']) * 100 : 0;
                    $result['per_number_customer'] = $per_number_customer == (int) $per_number_customer ? sprintf('%d', $per_number_customer) : sprintf('%.2f', $per_number_customer);

                    $per_number_contract = ($result['number_contract']) ? ($result['number_contract_diff'] / $result['number_contract']) * 100 : 0;
                    $result['per_number_contract'] = $per_number_contract == (int) $per_number_contract ? sprintf('%d', $per_number_contract) : sprintf('%.2f', $per_number_contract);

                    $per_total_after_vat = ($result['total_after_vat']) ? ($result['total_after_vat_diff'] / $result['total_after_vat']) * 100 : 0;
                    $result['per_total_after_vat'] = $per_total_after_vat == (int) $per_total_after_vat ? sprintf('%d', $per_total_after_vat) : sprintf('%.2f', $per_total_after_vat);

                    $datas->push($result);
                }
            }

        }
        return $datas;
    }

    public static function getMarketPlanProvinceTimeFixed(&$fixed, $request, $permissions)
    {
        $firm_contracts = FirmContract::fromSub(function ($query) use ($request, $permissions) {
            $select = ['p.name', 'c.province_id', DB::raw('JSON_ARRAYAGG(f.customer_id) AS number_customer_ary'),
                DB::raw('COUNT(DISTINCT f.customer_id) AS number_customer'),
                DB::raw('COUNT(f.id) AS number_contract'), DB::raw('SUM(f.total_after_vat) as total_after_vat')];
            $query->from('firm_contracts as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', function($q) {
                    $q->on('p.id', '=', 'c.province_id')
                        ->where('p.status', 1);
                })
                ->where('f.status', FirmQuotation::DA_DUYET);
            if ($request->compare == 1) {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)')
                ]);
            } else if ($request->compare == 2) {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                array_push($select, DB::raw('QUARTER(f.created_at) as f_quarter'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('QUARTER(f.created_at)')
                ]);
            } else {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                array_push($select, DB::raw('MONTH(f.created_at) as f_month'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('MONTH(f.created_at)')
                ]);
            }
            $query = self::elementFilterSearchFixed($request, $permissions, $query);
            $query = $query->select($select);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_contracts as $item) {
            $number_customer_ary = json_decode($item['number_customer_ary'], true) ?? [];
            $number_customer_ary = array_unique(array_filter($number_customer_ary, function ($customerId) {
                return !is_null($customerId);
            }));
            $item['number_customer_ary'] = $number_customer_ary;
            $fixed->push(collect($item));
        }

        $wr_contracts = WrServiceContract::fromSub(function ($query) use ($request, $permissions) {
            $select = ['p.name', 'c.province_id', DB::raw('JSON_ARRAYAGG(f.customer_id) AS number_customer_ary'),
                DB::raw('COUNT(DISTINCT f.customer_id) AS number_customer'),
                DB::raw('COUNT(f.id) AS number_contract'),
                DB::raw('SUM(f.total_after_vat) as total_after_vat')];
            $query->from('wr_service_contracts as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', function($q) {
                    $q->on('p.id', '=', 'c.province_id')
                        ->where('p.status', 1);
                })
                ->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED);
            $query = self::elementFilterSearchFixed($request, $permissions, $query);
            if ($request->compare == 1) {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)')
                ]);
            } else if ($request->compare == 2) {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                array_push($select, DB::raw('QUARTER(f.created_at) as f_quarter'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('QUARTER(f.created_at)')
                ]);
            } else {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                array_push($select, DB::raw('MONTH(f.created_at) as f_month'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('MONTH(f.created_at)')
                ]);
            }
            $query = $query->select($select);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_contracts as $item) {
            $number_customer_ary = json_decode($item['number_customer_ary'], true) ?? [];
            $number_customer_ary = array_unique(array_filter($number_customer_ary, function ($customerId) {
                return !is_null($customerId);
            }));
            $item['number_customer_ary'] = $number_customer_ary;
            // check type
            self::pushDatasProvinceTimeFixed($fixed, $item);
        }
        return;
    }

    public static function getMarketPlanProvinceTimeCompare(&$compare, $request, $permissions)
    {
        $firm_contracts = FirmContract::fromSub(function ($query) use ($request, $permissions) {
            $select = ['p.name', 'c.province_id', DB::raw('JSON_ARRAYAGG(f.customer_id) AS c_number_customer_ary'), DB::raw('COUNT(DISTINCT f.customer_id) AS c_number_customer'),
                DB::raw('COUNT(f.id) AS c_number_contract'), DB::raw('SUM(f.total_after_vat) as c_total_after_vat')];
            $query->from('firm_contracts as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', function($q) {
                    $q->on('p.id', '=', 'c.province_id')
                        ->where('p.status', 1);
                })
                ->where('f.status', FirmQuotation::DA_DUYET);
            if ($request->compare == 1) {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)')
                ]);
            } else if ($request->compare == 2) {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                array_push($select, DB::raw('QUARTER(f.created_at) as c_f_quarter'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('QUARTER(f.created_at)')
                ]);
            } else {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                array_push($select, DB::raw('MONTH(f.created_at) as c_f_month'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('MONTH(f.created_at)')
                ]);
            }
            $query = self::elementFilterSearchCompare($request, $permissions, $query);
            $query = $query->select($select);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_contracts as $item) {
            $number_customer_ary = json_decode($item['c_number_customer_ary'], true) ?? [];
            $number_customer_ary = array_unique(array_filter($number_customer_ary, function ($customerId) {
                return !is_null($customerId);
            }));
            $item['c_number_customer_ary'] = $number_customer_ary;
            $compare->push(collect($item));
        }

        $wr_contracts = WrServiceContract::fromSub(function ($query) use ($request, $permissions) {
            $select = ['p.name', 'c.province_id', DB::raw('JSON_ARRAYAGG(f.customer_id) AS c_number_customer_ary'),
                DB::raw('COUNT(DISTINCT f.customer_id) AS c_number_customer'),
                DB::raw('COUNT(f.id) AS c_number_contract'), DB::raw('SUM(f.total_after_vat) as c_total_after_vat')];
            $query->from('wr_service_contracts as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', function($q) {
                    $q->on('p.id', '=', 'c.province_id')
                        ->where('p.status', 1);
                })
                ->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED);
            $query = self::elementFilterSearchCompare($request, $permissions, $query);
            if ($request->compare == 1) {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)')
                ]);
            } else if ($request->compare == 2) {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                array_push($select, DB::raw('QUARTER(f.created_at) as c_f_quarter'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('QUARTER(f.created_at)')
                ]);
            } else {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                array_push($select, DB::raw('MONTH(f.created_at) as c_f_month'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('MONTH(f.created_at)')
                ]);
            }
            $query = $query->select($select);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($wr_contracts as $item) {
            $number_customer_ary = json_decode($item['c_number_customer_ary'], true) ?? [];
            $number_customer_ary = array_unique(array_filter($number_customer_ary, function ($customerId) {
                return !is_null($customerId);
            }));
            $item['c_number_customer_ary'] = $number_customer_ary;
            // check type
            self::pushDatasProvinceTimeCompare($compare, $item);
        }
        return;
    }

    public static function elementFilterSearchFixed($request, $permissions, $query)
    {
        if ($request->from_month_p) {
            $query->whereMonth('f.created_at', '=', $request->from_month_p);
        }

        if (isset($request->year_p)) {
            $query->whereYear('f.created_at', $request->year_p);
        }

        if (isset($request->quarterly_p)) {
            $query->whereRaw('QUARTER(f.created_at) = ' . $request->quarterly_p);
        }


        if ($permissions['is_all_company']) {
        } else if ($permissions['is_company']) {
            $query->where('f.company_id', '=', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $query->where('f.department_id', '=', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
            $query->where('f.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('f.created_by', '=', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('f.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('f.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('f.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('f.created_by', $request->employee_id);
        }

        if ($request->province_id) {
            $query->whereIn('c.province_id', $request->province_id);
        }
        return $query;
    }

    public static function getMarketPlanProvinceTimeProductFixed(&$fixed, $request, $permissions)
    {
        $firm_contracts = FirmContract::fromSub(function ($query) use ($request, $permissions) {
            $select = ['p.name', 'c.province_id',
                DB::raw('JSON_ARRAYAGG(f.customer_id) AS number_customer_ary'),
                DB::raw('COUNT(DISTINCT f.customer_id) AS number_customer'),
                DB::raw('COUNT(f.id) AS number_contract'),
                DB::raw('SUM(f.total_after_vat) as total_after_vat')];
            $query->from('firm_contracts as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', function($q) {
                    $q->on('p.id', '=', 'c.province_id')
                        ->where('p.status', 1);
                })
                ->where('f.status', FirmQuotation::DA_DUYET);
            if ($request->compare == 1) {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)')
                ]);
            } else if ($request->compare == 2) {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                array_push($select, DB::raw('QUARTER(f.created_at) as f_quarter'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('QUARTER(f.created_at)')
                ]);
            } else {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                array_push($select, DB::raw('MONTH(f.created_at) as f_month'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('MONTH(f.created_at)')
                ]);
            }
            $query = self::elementFilterSearchFixed($request, $permissions, $query);
            $query = $query->select($select);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_contracts as $item) {
            $number_customer_ary = json_decode($item['number_customer_ary'], true) ?? [];
            $number_customer_ary = array_unique(array_filter($number_customer_ary, function ($customerId) {
                return !is_null($customerId);
            }));
            $item['number_customer_ary'] = $number_customer_ary;
            $fixed->push(collect($item));
        }
    }

    public static function getMarketPlanProvinceTimeProductCompare(&$compare, $request, $permissions)
    {
        $firm_contracts = FirmContract::fromSub(function ($query) use ($request, $permissions) {
            $select = ['p.name', 'c.province_id', DB::raw('JSON_ARRAYAGG(f.customer_id) AS c_number_customer_ary'), DB::raw('COUNT(DISTINCT f.customer_id) AS c_number_customer'), DB::raw('COUNT(f.id) AS c_number_contract'), DB::raw('SUM(f.total_after_vat) as c_total_after_vat')];
            $query->from('firm_contracts as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', function($q) {
                    $q->on('p.id', '=', 'c.province_id')
                        ->where('p.status', 1);
                })
                ->where('f.status', FirmQuotation::DA_DUYET);
            if ($request->compare == 1) {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)')
                ]);
            } else if ($request->compare == 2) {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                array_push($select, DB::raw('QUARTER(f.created_at) as c_f_quarter'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('QUARTER(f.created_at)')
                ]);
            } else {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                array_push($select, DB::raw('MONTH(f.created_at) as c_f_month'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('MONTH(f.created_at)')
                ]);
            }
            $query = self::elementFilterSearchCompare($request, $permissions, $query);
            $query = $query->select($select);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_contracts as $item) {
            $number_customer_ary = json_decode($item['c_number_customer_ary'], true) ?? [];
            $number_customer_ary = array_unique(array_filter($number_customer_ary, function ($customerId) {
                return !is_null($customerId);
            }));
            $item['c_number_customer_ary'] = $number_customer_ary;
            $compare->push(collect($item));
        }
    }

    public static function getMarketPlanProvinceTimeServiceFixed(&$fixed, $request, $permissions)
    {
        $wr_contracts = WrServiceContract::fromSub(function ($query) use ($request, $permissions) {
            $select = ['p.name', 'c.province_id', DB::raw('JSON_ARRAYAGG(f.customer_id) AS number_customer_ary'), DB::raw('COUNT(DISTINCT f.customer_id) AS number_customer'), DB::raw('COUNT(f.id) AS number_contract'), DB::raw('SUM(f.total_after_vat) as total_after_vat')];
            $query->from('wr_service_contracts as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', function($q) {
                    $q->on('p.id', '=', 'c.province_id')
                        ->where('p.status', 1);
                })
                ->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED);
            $query = self::elementFilterSearchFixed($request, $permissions, $query);
            if ($request->compare == 1) {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)')
                ]);
            } else if ($request->compare == 2) {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                array_push($select, DB::raw('QUARTER(f.created_at) as f_quarter'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('QUARTER(f.created_at)')
                ]);
            } else {
                array_push($select, DB::raw('YEAR(f.created_at) as year'));
                array_push($select, DB::raw('MONTH(f.created_at) as f_month'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('MONTH(f.created_at)')
                ]);
            }
            $query = $query->select($select);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_contracts as $item) {
            $number_customer_ary = json_decode($item['number_customer_ary'], true) ?? [];
            $number_customer_ary = array_unique(array_filter($number_customer_ary, function ($customerId) {
                return !is_null($customerId);
            }));
            $item['number_customer_ary'] = $number_customer_ary;
            // check type
            $fixed->push(collect($item));
        }
        return;
    }

    public static function getMarketPlanProvinceTimeServiceCompare(&$compare, $request, $permissions)
    {
        $wr_contracts = WrServiceContract::fromSub(function ($query) use ($request, $permissions) {
            $select = ['p.name', 'c.province_id', DB::raw('JSON_ARRAYAGG(f.customer_id) AS c_number_customer_ary'), DB::raw('COUNT(DISTINCT f.customer_id) AS c_number_customer'), DB::raw('COUNT(f.id) AS c_number_contract'), DB::raw('SUM(f.total_after_vat) as c_total_after_vat')];
            $query->from('wr_service_contracts as f')
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', function($q) {
                    $q->on('p.id', '=', 'c.province_id')
                        ->where('p.status', 1);
                })
                ->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED);
            $query = self::elementFilterSearchCompare($request, $permissions, $query);
            if ($request->compare == 1) {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)')
                ]);
            } else if ($request->compare == 2) {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                array_push($select, DB::raw('QUARTER(f.created_at) as c_f_quarter'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('QUARTER(f.created_at)')
                ]);
            } else {
                array_push($select, DB::raw('YEAR(f.created_at) as c_year'));
                array_push($select, DB::raw('MONTH(f.created_at) as c_f_month'));
                $query = $query->groupBy([
                    'c.province_id',
                    DB::raw('YEAR(f.created_at)'),
                    DB::raw('MONTH(f.created_at)')
                ]);
            }
            $query = $query->select($select);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_contracts as $item) {
            $number_customer_ary = json_decode($item['c_number_customer_ary'], true) ?? [];
            $number_customer_ary = array_unique(array_filter($number_customer_ary, function ($customerId) {
                return !is_null($customerId);
            }));
            $item['c_number_customer_ary'] = $number_customer_ary;
            // check type
            $compare->push(collect($item));
        }
        return;
    }

    public static function elementFilterSearchCompare($request, $permissions, $query)
    {
        if ($request->from_month_c) {
            $query->whereMonth('f.created_at', '=', $request->from_month_c);
        }

        if (isset($request->year_c)) {
            $query->whereYear('f.created_at', $request->year_c);
        }

        if (isset($request->quarterly_c)) {
            $query->whereRaw('QUARTER(f.created_at) = ' . $request->quarterly_c);
        }

        if ($permissions['is_all_company']) {
        } else if ($permissions['is_company']) {
            $query->where('f.company_id', '=', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $query->where('f.department_id', '=', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
            $query->where('f.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('f.created_by', '=', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('f.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('f.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('f.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('f.created_by', $request->employee_id);
        }

        if ($request->province_id) {
            $query->whereIn('c.province_id', $request->province_id);
        }
        return $query;
    }

    public static function pushDatasProvinceTimeFixed(&$fixed, $item)
    {
        $co = $fixed->where('province_id', $item['province_id'])
            ->first();
        if ($co) {
            $merged_number_customer_ary = array_unique(array_merge($co['number_customer_ary'] ?? [], $item['number_customer_ary']));
            $co['number_customer_ary'] = $merged_number_customer_ary;
            $co['number_customer'] = count($merged_number_customer_ary);
            $co['total_after_vat'] = $co['total_after_vat'] + $item['total_after_vat'];
            $co['number_contract'] = $co['number_contract'] + $item['number_contract'];
        } else {
            $fixed->push(collect($item));
        }
    }

    public static function pushDatasProvinceTimeCompare(&$compare, $item)
    {
        $co = $compare->where('province_id', $item['province_id'])
            ->first();
        if ($co) {
            $merged_number_customer_ary = array_unique(array_merge($co['c_number_customer_ary'] ?? [], $item['c_number_customer_ary']));
            $co['c_number_customer_ary'] = $merged_number_customer_ary;
            $co['c_number_customer'] = count($merged_number_customer_ary);
            $co['c_total_after_vat'] = $co['c_total_after_vat'] + $item['c_total_after_vat'];
            $co['c_number_contract'] = $co['c_number_contract'] + $item['c_number_contract'];
        } else {
            $compare->push(collect($item));
        }
    }

    public static function printCompareContractByTime($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $item = collect($item);
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. $item['name'] . '</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. formatCurrency($item['number_customer']) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. formatCurrency($item['number_contract']) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. (preg_match('/^-?\d+(\.\d+)?$/', ($item['total_after_vat'])) ? formatCurrency($item['total_after_vat'], 2) : formatCurrency($item['total_after_vat'])) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. formatCurrency($item['c_number_customer']) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. formatCurrency($item['c_number_contract']) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. (preg_match('/^-?\d+(\.\d+)?$/', ($item['c_total_after_vat'])) ? formatCurrency($item['c_total_after_vat'], 2) : formatCurrency($item['c_total_after_vat'])) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. formatCurrency($item['number_customer_diff']) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. formatCurrency($item['number_contract_diff']) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. (preg_match('/^-?\d+(\.\d+)?$/', ($item['total_after_vat_diff'])) ? formatCurrency($item['total_after_vat_diff'], 2) : formatCurrency($item['total_after_vat_diff'])) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. (preg_match('/^-?\d+(\.\d+)?$/', ($item['per_number_customer'])) ? formatCurrency($item['per_number_customer'], 2) : formatCurrency($item['per_number_customer'])) .'%</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. (preg_match('/^-?\d+(\.\d+)?$/', ($item['per_number_contract'])) ? formatCurrency($item['per_number_contract'], 2) : formatCurrency($item['per_number_contract'])) .'%</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. (preg_match('/^-?\d+(\.\d+)?$/', ($item['per_total_after_vat'])) ? formatCurrency($item['per_total_after_vat'], 2) : formatCurrency($item['per_total_after_vat'])) .'%</td>';
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Tỉnh/TP</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 260px" colspan="3"><b>'.str_replace('&', ' &amp; ', $data['table_title']['title_p'] ).'</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 260px" colspan="3"><b>'.str_replace('&', ' &amp; ', $data['table_title']['title_c'] ).'</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 260px" colspan="3"><b>Chênh lệch giá trị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 260px" colspan="3"><b>Tỷ lệ chênh lệch</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị báo giá</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="2"><b>Khu vực báo cáo</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['number_customer']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['number_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (preg_match('/^-?\d+(\.\d+)?$/', $data['total']['total_after_vat']) ? formatCurrency($data['total']['total_after_vat'], 2) : formatCurrency($data['total']['total_after_vat'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['c_number_customer']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['c_number_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (preg_match('/^-?\d+(\.\d+)?$/', $data['total']['c_total_after_vat']) ? formatCurrency($data['total']['c_total_after_vat'], 2) : formatCurrency($data['total']['c_total_after_vat'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['number_customer_diff']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['number_contract_diff']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (preg_match('/^-?\d+(\.\d+)?$/', $data['total']['total_after_vat_diff']) ? formatCurrency($data['total']['total_after_vat_diff'], 2) : formatCurrency($data['total']['total_after_vat_diff'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (preg_match('/^-?\d+(\.\d+)?$/', $data['total']['per_number_customer']) ? formatCurrency($data['total']['per_number_customer'], 2) : formatCurrency($data['total']['per_number_customer'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (preg_match('/^-?\d+(\.\d+)?$/', $data['total']['per_number_contract']) ? formatCurrency($data['total']['per_number_contract'], 2): formatCurrency($data['total']['per_number_contract'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (preg_match('/^-?\d+(\.\d+)?$/', $data['total']['per_total_after_vat']) ? formatCurrency($data['total']['per_total_after_vat'], 2) : formatCurrency($data['total']['per_total_after_vat'])) .'%</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
