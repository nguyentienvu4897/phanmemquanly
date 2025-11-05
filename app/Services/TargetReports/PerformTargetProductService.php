<?php

namespace App\Services\TargetReports;

use App\Model\Order\OrderRequestProduct;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Target\Product\TargetDevelopProductDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PerformTargetProductService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {
        $query = TargetDevelopProductDetail::query()->from('target_develop_product_details as tdpd')
        ->select([
            'tdpd.quarter_1',
            'tdpd.quarter_2',
            'tdpd.quarter_3',
            'tdpd.quarter_4',
            'tdpd.product_id',
            'tdpd.department_id',
            'tdpd.start_date',
            'tdpd.end_date',
            'd.name as department_name',
            'manu.id as manufacture_id',
            'manu.name as manufacture_name',
            'tdp.year',
            'tdp.company_id'
        ])
        ->leftJoin('departments as d', 'd.id', '=', 'tdpd.department_id')
        ->leftJoin('target_develop_products as tdp', 'tdp.id', '=', 'tdpd.parent_id')
        ->leftJoin('manufactures as manu', 'manu.id', '=', 'tdp.manufacture_id')
        ->where('tdp.status', 2)
        ->groupBy('tdpd.department_id','tdpd.product_id')
        ->orderBy('tdpd.department_id')
        ->orderBy('tdp.manufacture_id')
        ->orderBy('tdpd.quarter_1', 'desc')
        ->orderBy('tdpd.quarter_2', 'desc')
        ->orderBy('tdpd.quarter_3', 'desc')
        ->orderBy('tdpd.quarter_4', 'desc');

        $query = $this->filter($query, $request);
        $query->leftJoin('firm_contract_tab_products as fctp', function ($join) {
            $join->on('fctp.department_id');
        });

        $query->leftJoinSub(function ($q) use ($request) {
            $q->from('firm_contract_tab_products as fctp')
            ->select([
                'fctp.product_id',
                'firm.department_id',
                DB::raw('SUM(fctp.exported_qty) as total_qty'),
                DB::raw('SUM(fctp.exported_qty * fctp.standard_price) as total_standard_amount'),
            ])
            ->leftJoin('firm_contracts as firm', 'firm.id', '=', 'fctp.firm_contract_id')
            ->where('firm.status', 10)
            ->leftJoin('settlement_contracts as sc', function ($join) {
                $join->on('sc.contractable_id', '=', 'firm.id')->on('sc.contractable_type', FirmContract::class);
            })
            ->whereYear('sc.approved_time')
            ->groupBy('fctp.product_id', 'firm.department_id');
        }, 'firm_tab_products', function ($join) {
            $join->on('firm_tab_products.product_id', '=', 'target_product.product_id');
        });

        return $query->get();
    }

    public function filter ($query, $request) {
        if ($this->permissions['is_all_company']) {

        } else if ($this->permissions['is_company']) {
            $query->where('tdp.company_id', auth()->user()->info->company_id);
        } else if ($this->permissions['is_department']) {
            $query->where('tdp.department_id', auth()->user()->info->department_id);
        } else {
            $query->where('tdp.created_by', auth()->user()->id);
        }

        if ($request->product_search) {
            $ids = array_column($request->product_search, 'id');
            $query->whereIn('tdpd.product_id', $ids);
        }

        if ($request->manufacture_id) {
            $query->where('tdp.manufacture_id', $request->manufacture_id);
        }

        if ($request->company_id) {
            $query->where('tdp.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('tdp.department_id', $request->department_id);
        }

        if ($request->department_id) {
            $query->where('tdp.department_id', $request->department_id);
        }

        if ($request->year) {
            $query->where('tdp.year', $request->year);
        }
        return $query;
    }

    public function render($data) {
        $departments = [];
        foreach ($data as $item) {
            $department_id = $item->department_id;
            if (!isset($departments[$department_id])) {
                $departments[$department_id] = [
                    'department_id' => $item->department_id,
                    'department_name' => $item->department_name,
                    'manufactures' => []
                ];
            }

            $key = $item->manufacture_id.'-'.$item->year.'-'.$item->quarter_1.'-'.$item->quarter_2.'-'.$item->quarter_3.'-'.$item->quarter_4;
            if (!isset($departments[$department_id]['manufactures'][$key])) {
                $manufacture = [
                    'manufacture_id' => $item->manufacture_id,
                    'manufacture_name' => $item->manufacture_name,
                    'year' => $item->year,
                    'quarter_1' => $item->quarter_1,
                    'quarter_2' => $item->quarter_2,
                    'quarter_3' => $item->quarter_3,
                    'quarter_4' => $item->quarter_4,
                    'products' => []
                ];
                $departments[$department_id]['manufactures'][$key] = $manufacture;
            }


            array_push($departments[$department_id]['manufactures'][$key]['products'], $item);

        }
        foreach ($departments as $key => $department) {
            $departments[$key]['manufactures'] = array_values($department['manufactures']);
        }
        return collect(array_values($departments));
    }


}
