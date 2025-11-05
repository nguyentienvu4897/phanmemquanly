<?php

namespace App\Services\TargetReports;

use App\Model\Order\OrderRequestProduct;
use App\Model\Target\Product\TargetDevelopProductDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TargetProductService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request, $type = 'index') {

        $query = TargetDevelopProductDetail::query()->from('target_develop_product_details as tdpd')
        ->select([
            'tdpd.*',

            'd.name as department_name',
            'manu.id as manufacture_id',
            'manu.name as manufacture_name',
            'tdp.year',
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
            $query->where('tdpd.department_id', $request->department_id);
        }

        if ($request->year) {
            $query->where('tdp.year', $request->year);
        }

        if ($type == 'export') {
            return $query->get();
        }
        return $query->paginate($request->per_page, ['*'], 'page', $request->current_page);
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
