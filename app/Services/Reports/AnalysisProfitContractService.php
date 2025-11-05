<?php
namespace App\Services\Reports;

use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Warehouse\ProductImportDetail;
use App\Services\Sale\Firm\Contract\FirmContractCostService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalysisProfitContractService {

    protected $permissions = [];

    public function __construct($permissions)
    {
        $this->permissions = $permissions;
    }

    public function getData($request)
    {
        $product_import_details = DB::table('product_import_details')->select('product_id', DB::raw('(import_price) as import_price'))
            ->whereRaw('id IN (select MAX(id) FROM product_import_details GROUP BY product_id)')
            ->orderBy('id', 'desc')
//            ->groupBy('product_id', 'import_price')
        ;
        

        // hang hoa
        $queryTabProduct = FirmContractTabProduct::query()->from('firm_contract_tab_products as fctp')
        ->select(['fctp.product_id as product_id', 'fctp.code as code', 'fctp.product_name as name', 'fctp.unit_name as unit_name', 'fctp.quantity as qty',
        'fctp.price as price', 'fctp.price_extra as value_extra' , 'fctp.allocated_price as allocated_price', 'fctp.sale_max_percent as sale_max_percent',
        'fc.code as contract_code', 'fc.id as contract_id', 'em_info.fullname as employee_name', 'e.id as employee_id', 'em_info.code as employee_code',
        'pu.cost_price as cost_price',
        'pu.cost_price as u_cost_price',
        'c.fullname as customer_name', 'c.code as customer_code',
        'dept.name as department_name', 'dept.id as department_id',
        DB::raw('(prd.import_price * pu.unit_coefficient) as import_price'),

        DB::raw('"product" as object_type')
        ])
        ->leftJoin('products as p', 'fctp.product_id', '=', 'p.id')
        ->leftJoin('product_units as pu', function ($join) {
            $join->on('pu.product_id', '=', 'fctp.product_id')
                ->on('pu.unit_id', '=', 'fctp.unit_id');
        })
        ->leftJoinSub($product_import_details, 'prd', function ($join) {
            $join->on('fctp.product_id', '=', 'prd.product_id');
        })
        ->leftJoin('firm_contracts as fc', 'fctp.firm_contract_id', '=', 'fc.id')
        ->leftJoin('employees as e', 'fc.created_by', '=', 'e.id')
        ->leftJoin('employee_infos as em_info', 'e.employee_info_id', '=', 'em_info.id')
        ->leftJoin('departments as dept', 'em_info.department_id', '=', 'dept.id')

        ->leftJoin('customers as c', 'fc.customer_id', '=', 'c.id')
        ->where('fc.status', '!=', FirmContract::DANG_TAO);
        $queryTabProduct = $this->filter($request, $queryTabProduct);


        // chi phi dich vu
        $queryCost = FirmContractCost::query()->from('firm_contract_costs as fcc')
        ->select(['fcc.cost_id as product_id',  'fcc.name as code', 'fcc.name as name', DB::raw('"" as unit_name'), DB::raw('1 as qty'),
        'fcc.price as price', 'fcc.value_extra as value_extra', 'fcc.value_discount as value_discount', 'cc.discount as sale_max_percent',
        'fc.code as contract_code', 'fc.id as contract_id', 'em_info.fullname as employee_name', 'e.id as employee_id', 'em_info.code as employee_code',
        'cost.rate_value_capital as rate_value_capital',
        DB::raw('0 as cost_price'),
        DB::raw('0 as u_cost_price'),
        'c.fullname as customer_name', 'c.code as customer_code',
        'dept.name as department_name', 'dept.id as department_id',
        DB::raw('"cost" as object_type')
        ])
        ->leftJoin('firm_contracts as fc', 'fcc.firm_contract_id', '=', 'fc.id')
        ->leftJoin('employees as e', 'fc.created_by', '=', 'e.id')
        ->leftJoin('employee_infos as em_info', 'e.employee_info_id', '=', 'em_info.id')
        ->leftJoin('departments as dept', 'em_info.department_id', '=', 'dept.id')
        ->leftJoin('customers as c', 'fc.customer_id', '=', 'c.id')
        ->leftJoin('costs as cost', 'fcc.cost_id', '=', 'cost.id')
        ->leftJoin('company_costs as cc', function ($join) {
            $join->on('fcc.cost_id', '=', 'cc.cost_id')->on('em_info.company_id', '=', 'cc.company_id');
        })
        ->where('fc.status', '!=', FirmContract::DANG_TAO)
        ->where('fcc.revenue_calculation', 1);
        $queryCost = $this->filter($request, $queryCost);

        $query = $queryTabProduct->union($queryCost);

        return $query->get();
    }

    public function filter($request, $query)
    {
        if ($this->permissions['is_all_company']) {
        } else if ($this->permissions['is_company']) {
            $query->where('em_info.company_id', auth()->user()->info->company_id);
        }

        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->whereDate('fc.created_at', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->whereDate('fc.created_at', '<=', $date_to);
        }

        if ($request->company_id) {
            $query->where('em_info.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('em_info.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('em_info.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('fc.created_by', $request->employee_id);
        }

        if ($request->customer_id) {
            $query->where('fc.customer_id', $request->customer_id);
        }

        if ($request->contract_code) {
            $query->where('fc.code', 'like', "%$request->contract_code%");
        }

        return $query;
    }


    public function render($collections, $orders)
    {
        $departments = [];
        foreach ($collections as $collection) {
            $price_after_extra = $collection->price + $collection->value_extra;
            $discount_of_price = 0;
            if ($price_after_extra > 0) {
                if ($collection->object_type == 'product') {
                    $discount_value = $price_after_extra - $collection->allocated_price;
                } else {
                    $discount_value = $collection->discount_value;
                }
                $discount_of_price = ($collection->price / $price_after_extra) * ($discount_value);
            }
            $sell_price = $collection->price - $discount_of_price;

            if ($collection->object_type == 'product') {
                $net_price = $collection->price - ($collection->price * ($collection->sale_max_percent ?? 0) / 100);
                $import_price = $collection->import_price ?? 0;
                if ($import_price == 0) $import_price = $collection->cost_price ?? 0;
            } else {
                $net_price = $collection->price - ($collection->price * ($collection->sale_max_percent ?? 0) / 100);
                $import_price = $collection->price * ($collection->rate_value_capital ?? 0) / 100;
            }

            $amount_price_contract = $price_after_extra * $collection->qty;
            $amount_sell_price = $sell_price * $collection->qty;
            $amount_net_price = $net_price * $collection->qty;
            $amount_import_price = $import_price * $collection->qty;
            $diff = ($sell_price - $net_price) * $collection->qty;
            $profit_loss = ($sell_price - $import_price) * $collection->qty;



            if (!isset($departments[$collection->department_id])) {
                $order = $orders[$collection->department_id];
                $departments[$collection->department_id] = [
                    'index' => $order['index'] ?? 0,
                    'department_id' => $collection->department_id,
                    'department_name' => $collection->department_name,
                    'employees' => []
                ];
            }

            $department = $departments[$collection->department_id];
            $department = $this->setDefaultAmount($department);
            $department['amount_price_contract'] += $amount_price_contract;
            $department['amount_sell_price'] += $amount_sell_price;
            $department['amount_net_price'] += $amount_net_price;
            $department['amount_import_price'] += $amount_import_price;
            $department['diff'] += $diff;
            $department['profit_loss'] += $profit_loss;

            if (!isset($department['employees'][$collection->employee_id])) {
                $order = $orders[$collection->department_id]['employees'][$collection->employee_id];
                $department['employees'][$collection->employee_id] = [
                    'index' => $order['index'] ?? 0,
                    'employee_id' => $collection->employee_id,
                    'employee_name' => $collection->employee_name,
                    'employee_code' => $collection->employee_code,
                    'contracts' => []
                ];
            }
            $departments[$collection->department_id] = $department;

            $employee = $department['employees'][$collection->employee_id];
            $employee = $this->setDefaultAmount($employee);
            $employee['amount_price_contract'] += $amount_price_contract;
            $employee['amount_sell_price'] += $amount_sell_price;
            $employee['amount_net_price'] += $amount_net_price;
            $employee['amount_import_price'] += $amount_import_price;
            $employee['diff'] += $diff;
            $employee['profit_loss'] += $profit_loss;

            if (!isset($employee['contracts'][$collection->contract_id])) {
                $order = $orders[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id];
                $employee['contracts'][$collection->contract_id] = [
                    'index' => $order['index'] ?? 0,
                    'extend' => false,
                    'contract_id' => $collection->contract_id,
                    'contract_code' => $collection->contract_code,
                    'customer_name' => $collection->customer_name,
                    'customer_code' => $collection->customer_code,
                    'products' => []
                ];
            }

            $departments[$collection->department_id]['employees'][$collection->employee_id] = $employee;

            $contract = $employee['contracts'][$collection->contract_id];
            $contract = $this->setDefaultAmount($contract);
            $contract['amount_price_contract'] += $amount_price_contract;
            $contract['amount_sell_price'] += $amount_sell_price;
            $contract['amount_net_price'] += $amount_net_price;
            $contract['amount_import_price'] += $amount_import_price;
            $contract['diff'] += $diff;
            $contract['profit_loss'] += $profit_loss;

            $departments[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id] = $contract;
            $order = $orders[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id]['products'][$collection->product_id];
            $product = [
                'index' => $order['index'] ?? 0,
                'name' => $collection->name,
                'code' => $collection->code,
                'unit_name' => $collection->unit_name,
                'qty' => $collection->qty,
                'price_contract' => $price_after_extra,
                'sell_price' => $sell_price,
                'net_price' => $net_price,
                'import_price' => $import_price,
                'amount_price_contract' => $amount_price_contract,
                'amount_sell_price' => $amount_sell_price,
                'amount_net_price' => $amount_net_price,
                'amount_import_price' => $amount_import_price,
                'diff' => $diff,
                'profit_loss' => $profit_loss,
            ];
            $departments[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id]['products'][] = $product;
        }

        foreach ($departments as $key => $department) {
            foreach ($department['employees'] as $key1 => $employee) {
                $departments[$key]['employees'][$key1]['contracts'] = array_values($employee['contracts']);
            }
            $departments[$key]['employees'] = array_values($departments[$key]['employees']);
        }

        return collect(array_values($departments));
    }

    public function getTotal($request, $collections)
    {
        $summary = $this->setDefaultAmount([]);
        $orders = [];
        foreach ($collections as $key => $collection) {
            if (!isset($orders[$collection->department_id])) {
                $orders[$collection->department_id] = ['index' => count($orders) + 1, 'employees' => []];
            };
            $employees = $orders[$collection->department_id]['employees'];
            if (!isset($employees[$collection->employee_id])) {
                $employees[$collection->employee_id] = ['index' => count($employees) + 1, 'contracts' => []];
            }
            $orders[$collection->department_id]['employees'] = $employees;
            $contracts = $employees[$collection->employee_id]['contracts'];
            if (!isset($contracts[$collection->contract_id])) {
                $contracts[$collection->contract_id] = ['index' => count($contracts) + 1, 'products' => []];
            }
            $orders[$collection->department_id]['employees'][$collection->employee_id]['contracts'] = $contracts;
            $products = $contracts[$collection->contract_id]['products'];
            if (!isset($products[$collection->product_id])) {
                $products[$collection->product_id] = ['index' => count($products) + 1];
            }
            $orders[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id]['products'] = $products;

            $discount_of_price = 0;
            $price_after_extra = $collection->price + $collection->value_extra;
            if ($price_after_extra > 0) {
                if ($collection->object_type == 'product') {
                    $discount_value = $price_after_extra - $collection->allocated_price;
                } else {
                    $discount_value = $collection->discount_value;
                }
                $discount_of_price = ($collection->price / $price_after_extra) * ($discount_value);
            }

            $sell_price = $collection->price - $discount_of_price;
            if ($collection->object_type == 'product') {
                $net_price = $collection->price - ($collection->price * ($collection->sale_max_percent ?? 0) / 100);
                $import_price = $collection->import_price ?? 0;
                if (!$import_price || $import_price == 0) {
                    $import_price = $collection->cost_price ?? 0;
                    $collection->import_price = $collection->u_cost_price;
                } 
            } else {
                $net_price = $collection->price - ($collection->price * ($collection->sale_max_percent ?? 0) / 100);
                $import_price = $collection->price * ($collection->rate_value_capital ?? 0) / 100;
            }

            $amount_price_contract = $price_after_extra * $collection->qty;
            $amount_sell_price = $sell_price * $collection->qty;
            $amount_net_price = $net_price * $collection->qty;
            $amount_import_price = $import_price * $collection->qty;
            $diff = ($sell_price - $net_price) * $collection->qty;
            $profit_loss = ($sell_price - $import_price) * $collection->qty;

            if ($request->target == 1) {
                if ($profit_loss < 0) {
                    $collections->forget($key);
                    continue;
                }
            }

            if ($request->target == 2) {
                if ($profit_loss > 0) {
                    $collections->forget($key);
                    continue;
                }
            }

            $summary['amount_price_contract'] += $amount_price_contract;
            $summary['amount_sell_price'] += $amount_sell_price;
            $summary['amount_net_price'] += $amount_net_price;
            $summary['amount_import_price'] += $amount_import_price;
            $summary['diff'] += $diff;
            $summary['profit_loss'] += $profit_loss;
        }
        return [$summary, $orders, $collections];
    }

    public function setDefaultAmount($object)
    {
        $arr = [
            'amount_price_contract',
            'amount_sell_price',
            'amount_net_price',
            'amount_import_price',
            'diff',
            'profit_loss'
        ];
        foreach ($arr as $key) {
            if (!isset($object[$key])) {
                $object[$key] = 0;
            }
        }
        return $object;
    }
}
