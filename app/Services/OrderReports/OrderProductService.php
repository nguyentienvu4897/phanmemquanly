<?php

namespace App\Services\OrderReports;

use App\Model\Order\OrderRequestProduct;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderProductService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {
        $query = DB::table('root_order_request_product_details as rorpd')
        ->select('rorpd.*',
        'rorp.product_id as product_id', 'rorp.product_name as product_name', 'p.code as product_code',
        'b.name as brand_name', 'rorp.manufacture_name as manufacture_name', 'rorp.model_name as model_name',
        'ror.id as order_request_id', 'ror.code as order_request_code', 'em_info.fullname as employee_name', 'dept.name as department_name',
        'em_info_1.fullname as follower_name',
        'ror.received_time as received_time', 'ror.approved_time as approved_time')
        ->leftJoin('root_order_request_products as rorp', 'rorpd.parent_id', '=', 'rorp.id')
        ->leftJoin('root_order_requests as ror', 'rorpd.root_order_request_id', '=', 'ror.id')
        ->leftJoin('order_request2 as or2', 'or2.root_order_request_id', '=', 'ror.id')
        ->leftJoin('employees as em_1', 'rorpd.follower_id', '=', 'em_1.id')
        ->leftJoin('employee_infos as em_info_1', 'em_1.employee_info_id', '=', 'em_info_1.id')
        ->leftJoin('products as p', 'rorp.product_id', '=', 'p.id')
        ->leftJoin('employees as em', 'ror.created_by', '=', 'em.id')
        ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
        ->leftJoin('departments as dept', 'em_info.department_id', '=', 'dept.id')
        ->leftJoin('brands as b', 'ror.brand_id', '=', 'b.id')
        ->whereNotNull('or2.id');

        if ($this->permissions['is_all_company']) {

        } else if ($this->permissions['is_company']) {
            $query->where('ror.company_id', auth()->user()->info->company_id);
        } else if ($this->permissions['is_department']) {
            $query->where('ror.department_id', auth()->user()->info->department_id);
        } else if ($this->permissions['is_part']){
            $query->where('ror.is_part', auth()->user()->info->is_part);
        } else {
            $query->where('ror.created_by', auth()->user()->id);
        }

        if ($request->order_request_code) {
            $query->where('ror.code', 'like', "%$request->order_request_code%");
        }

        if ($request->product_search) {
            $query->where(function ($q) use ($request) {
                $q->where('rorp.product_name', 'like', "%$request->product_search%")
                ->where('rorp.product_code', 'like', "%$request->product_search%");
            });
        }

        if ($request->model_name) {
            $query->where('rorp.model_name', 'like', "%$request->model_name%");
        }

        if ($request->brand_id) {
            $query->where('ror.brand_id', $request->brand_id);
        }

        if ($request->follower_name) {
            $query->where('rorpd.follower_id', $request->follower_name);
        }

        if ($request->manufacture_id) {
            $query->where('rorp.manufacture_id', $request->manufacture_id);
        }

        if ($request->company_id) {
            $query->where('ror.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('ror.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('ror.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('ror.employee_id', $request->employee_id);
        }

        $key_search = '';
        if ($request->type_filter_date == 1) {
            $key_search = 'ror.received_time';
        } else if ($request->type_filter_date == 2) {
            $key_search = 'ror.approved_time';
        } else if ($request->type_filter_date == 3) {
            $key_search = 'rorpd.summary_date';
        } else if ($request->type_filter_date == 4) {
            $key_search = 'rorpd.send_contract_date';
        } else if ($request->type_filter_date == 5) {
            $key_search = 'rorpd.delivery_expected_time';
        } else if ($request->type_filter_date == 6) {
            $key_search = 'rorpd.delivery_expected_time_real';
        } else if ($request->type_filter_date == 7) {
            $key_search = 'rorpd.expected_port';
        } else if ($request->type_filter_date == 8) {
            $key_search = 'rorpd.expected_port_real';
        } else if ($request->type_filter_date == 9) {
            $key_search = 'rorpd.expected_time';
        } else if ($request->type_filter_date == 10) {
            $key_search = 'rorpd.expected_time_real';
        }

        if ($request->date_from && $key_search) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->where($key_search, '>=', $date_from);
        }

        if ($request->date_to && $key_search) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->where($key_search, '<=', $date_to);
        }
        return $query->paginate($request->per_page, ['*'], 'page', $request->current_page);
    }

    public function render($data) {
        $products = [];
        foreach ($data as $item) {
            $key_product = $item->product_id.'-'.$item->order_request_id;
            if (!isset($products[$key_product])) {
                $products[$key_product] = [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'product_code' => $item->product_code,
                    'brand_name' => $item->brand_name,
                    'manufacture_name' => $item->manufacture_name,
                    'model_name' => $item->model_name,
                    'order_request_code' => $item->order_request_code,
                    'employee_name' => $item->employee_name,
                    'department_name' => $item->department_name,
                    'order_request_id' => $item->order_request_id,
                    'customers' => []
                ];
            }
            array_push($products[$key_product]['customers'], $item);

        }
        return collect(array_values($products));
    }


}
