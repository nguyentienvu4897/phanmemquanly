<?php

namespace App\Services\Warehouse;

use App\Model\Common\Company;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Warehouse\PrepickDetail;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrepickIndexReportService
{
    public function getTable4Print($request)
    {
        $data = $this->getData($request);
        $table = '';

        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black" colspan="7">' .  str_replace('&', ' &amp; ', $item->department_name ) .' - '. number_format($item->count_employees).' nhân viên - '.number_format($item->count_products). ' mục hàng</td>';
            $table = $table . '</tr>';

            if(@$item->employees && count($item->employees) > 0) {
                foreach ($item->employees as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black; font-weight: bold;">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black; font-weight: bold;" colspan="7">' . str_replace('&', ' &amp; ', $employee->fullname ) .' - '.number_format($employee->count_products). ' mục hàng</td>';
                    $table = $table . '</tr>';

                    if(@$employee->products && count($employee->products) > 0) {
                        foreach ($employee->products as $idx => $product) {
                            $table = $table . '<tr>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .($index + 1).'.'.($i + 1).'.'.($idx+1). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black; white-space: pre-wrap">' .str_replace('&', ' &amp; ',($product->product_name)).'</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ',($product->product_code)). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .$product->units[0]->name. '</td>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">'.formatCurrency($product->qty).'</td>';
                            $table = $table . '<td style="text-align: center;border: 1px solid black">'.Carbon::parse($product->expire_date)->format('d/m/Y').'</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">'.str_replace('&', ' &amp; ', ($product->customer_code .'-'. $product->customer_name)).'</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">'.$this->getStatus($product->status).'</td>';
                            $table = $table . '</tr>';

                        }
                    }
                }
            }

        }

        $r = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black;"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: pre-wrap"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>ĐVT</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>SL giữ</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Hết hạn</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $table .
            '</tbody>
        </table>';

        return $r;
    }

    public function getTable($request)
    {
        $data = $this->getData($request);

        $table = '';
        $count_data = $data->count();
        $count_employees = $data->sum(function ($item) {
            return $item->count_employees;
        });
        $count_products = $data->sum(function ($item) {
            return  $item->count_products;
        });;

        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; font-weight: bold; border: 1px solid black" colspan="7">' .  str_replace('&', ' &amp; ', $item->department_name ) .' - '. number_format($item->count_employees).' nhân viên - '.number_format($item->count_products). ' mục hàng</td>';
            $table = $table . '</tr>';

            if(@$item->employees && count($item->employees) > 0) {
                foreach ($item->employees as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black; font-weight: bold;">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black; font-weight: bold;" colspan="7">' . str_replace('&', ' &amp; ', $employee->fullname ) .' - '.number_format($employee->count_products). ' mục hàng</td>';
                    $table = $table . '</tr>';

                    if(@$employee->products && count($employee->products) > 0) {
                        foreach ($employee->products as $idx => $product) {
                            $table = $table . '<tr>';
                            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .($index + 1).'.'.($i + 1).'.'.($idx+1). '</td>';
                            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black; white-space: pre-wrap">' .str_replace('&', ' &amp; ',($product->product_name)).'</td>';
                            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ',($product->product_code)). '</td>';
                            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .$product->units[0]->name. '</td>';
                            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.($product->qty).'</td>';
                            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: center;border: 1px solid black">'.Carbon::parse($product->expire_date)->format('d/m/Y').'</td>';
                            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">'.str_replace('&', ' &amp; ', ($product->customer_code .'-'. $product->customer_name)).'</td>';
                            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">'.$this->getStatus($product->status).'</td>';
                            $table = $table . '</tr>';

                        }
                    }
                }
            }

        }

        $r = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 320px"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px"><b>ĐVT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px"><b>SL giữ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Hạn giữ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 320px"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $table .
            '</tbody>
        </table>';

        $count = $count_employees + $count_data + $count_products;
        return [$r, $count];
    }

    public function getData($request) {
        $config = Config::getConfig();
        $now = Carbon::now()->format('Y-m-d');

        $prepick = PrepickDetail::query()->from('prepick_details as pds')
            ->select(['pds.product_id', 'pds.employee_id', 'pds.expire_date', DB::raw('SUM(pds.qty) as prepick_qty'), 'cm.code as customer_code', 'cm.fullname as customer_name',
            DB::raw('CASE
                WHEN pds.expire_date > NOW() THEN 1
                WHEN pds.expire_date < NOW() THEN 2
                WHEN pds.expire_date = NOW() THEN 3
                ELSE NULL
            END AS status')])
            ->leftJoin('customers as cm', 'cm.id', '=', 'pds.customer_id')
            ->where('company_id', Auth::user()->info->company_id)
            ->groupBy('pds.product_id', 'pds.employee_id', 'cm.code', 'pds.expire_date')
            ->having('prepick_qty', '>', 0);

        if (!empty($request->company)) {
            $prepick = $prepick->whereIn('employee_id', Company::getMembers($request->company));
        }

        if (!empty($request->department)) {
            $prepick = $prepick->whereIn('employee_id', Department::getMembers($request->department));
        }

        if (!empty($request->employee)) {
            $prepick = $prepick->where('employee_id', $request->employee);
        }

        if (!empty($request->customer_id)) {
            $prepick = $prepick->where('customer_id', $request->customer_id);
        }

        if (!empty($request->status)) {
            if($request->status == 1) {
                $prepick = $prepick->where('expire_date', '>', $now);
            } elseif ($request->status == 2) {
                $prepick = $prepick->where('expire_date', '<', $now);
            } elseif ($request->status == 3) {
                $prepick = $prepick->where('expire_date', '=', $now);
            }
        }

        $products = Product::query()->from('products as p')
        ->select(['p.id', 'p.code as product_code', 'p.name as product_name','b.name as brand', 'pm.name as model', 'prepick.prepick_qty as qty', 'prepick.employee_id as employee_id', 'prepick.expire_date as expire_date', 'prepick.customer_code as customer_code', 'prepick.customer_name as customer_name', 'prepick.status as status'])
        ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->with([
            'units' => withUnits(),
        ])
        ->JoinSub($prepick, 'prepick', function ($join) {
            $join->on('prepick.product_id', '=', 'p.id');
        })
        ->groupBy(['p.id', 'p.code', 'prepick.employee_id']);

        if ($request->type == 'expiring') {
            $products = $products->where('prepick.expire_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day))
                ->where('prepick.prepick_qty', '>', 0)
                ->where('employee_id', Auth::user()->id);
        } else if ($request->type == 'accounting_expiring') {
            $products = $products->where('prepick.expire_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day))
                ->where('prepick.prepick_qty', '>', 0);
        }

		if (!empty($request->product_id)) {
            $products = $products->where('p.id', $request->product_id);
        }

        if (!empty($request->name)) {
            $products = $products->where('p.name', 'LIKE', '%'.$request->name.'%');
        }

        if (!empty($request->code)) {
            $products = $products->where('p.code', 'LIKE', '%'.$request->code.'%');
        }

        if (!empty($request->model)) {
            $products = $products->where('p.model_id', $request->model);
        }

        if (!empty($request->brand)) {
            $products = $products->where('p.brand_id', $request->brand);
        }
        $products = $products->orderBy('p.name', 'ASC');

        $employees = DB::table('employees as e')
            ->select(['e.id as id', 'e.employee_info_id as employee_info_id', 'employee_infos.fullname as fullname', 'employee_infos.department_id as department_id'])
            ->join('employee_infos', 'e.employee_info_id', '=', 'employee_infos.id')
            ->JoinSub($products, 'product', function ($join) {
                $join->on('product.employee_id', '=', 'e.id');
            })
            ->groupBy(['e.id', 'e.employee_info_id', 'employee_infos.fullname', 'employee_infos.department_id']);

        $departments = DB::table('departments as d')
            ->select(['d.id as id', 'd.name as department_name'])
            ->JoinSub($employees, 'employee', function ($join) {
                $join->on('employee.department_id', '=', 'd.id');
            })
            ->JoinSub($products, 'product', function ($join) {
                $join->on('product.employee_id', '=', 'employee.id');
            })
            ->groupBy(['d.id', 'd.name'])
            ->get();

        $employees = $employees->get();
        $products = $products->get();
        foreach ($employees as $employee) {
            $employee->products = $products->where('employee_id', $employee->id)->values();
            $employee->count_products = $employee->products->count();
        }
        foreach ($departments as $department) {
            $department->employees = $employees->where('department_id', $department->id)->values();
            $department->count_products = $department->employees->reduce(function ($acc, $cur) {
                return $acc + $cur->count_products;
            }, 0);
            $department->count_employees = $department->employees->count();
        }

        return $departments;
    }

    public function checkData($request) {
        $now = Carbon::now()->format('Y-m-d');
        $config = Config::getConfig();
        $products = Product::from('products as p')
            ->join('stocks as s', 'p.id', '=', 's.product_id')
            ->leftJoin('warehouses as w', 'w.id', '=', 's.warehouse_id')
            ->leftJoin('prepick_stock_details as psd', 's.id', '=', 'psd.stock_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->with([
                'units' => withUnits(),
            ])
            ->select(['p.id as id', 'w.name as warehouse_name', 'w.code as warehouse_code', 'p.name as product_name',
                's.accounting_qty as total_qty', 'w.id as warehouse_id', 's.id as stock_id',
                'p.code as product_code', 'b.name as brand', 'pm.name as model', DB::raw('SUM(psd.qty) as qty')])
            ->where('s.prepick_qty', '>', 0)
            ->where('psd.qty', '>', 0);

        if ($request->type == 'expiring') {
            $products = $products->where('psd.expire_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day))
                ->where('psd.qty', '>', 0)
                ->where('employee_id', Auth::user()->id);
        } else if ($request->type == 'accounting_expiring') {
            $products = $products->where('psd.expire_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day))
                ->where('psd.qty', '>', 0);
        }

        if (!empty($request->product_id)) {
            $products = $products->where('p.id', $request->product_id);
        }

        if (!empty($request->name)) {
            $products = $products->where('p.name', 'LIKE', '%'.$request->name.'%');
        }

        if (!empty($request->code)) {
            $products = $products->where('p.code', 'LIKE', '%'.$request->code.'%');
        }

        if (!empty($request->model)) {
            $products = $products->where('p.model_id', $request->model);
        }

        if (!empty($request->brand)) {
            $products = $products->where('p.brand_id', $request->brand);
        }

        if (!empty($request->warehouse)) {
            $products = $products->where('s.warehouse_id', $request->warehouse);
        }

        if (!empty($request->company)) {
            $products = $products->whereIn('psd.employee_id', Company::getMembers($request->company));
        }

        if (!empty($request->department)) {
            $products = $products->whereIn('psd.employee_id', Department::getMembers($request->department));
        }

        if (!empty($request->employee)) {
            $products = $products->where('psd.employee_id', $request->employee);
        }

        if (!empty($request->status)) {
            if($request->status == 1) {
                $products = $products->where('psd.expire_date', '>', $now);
            } elseif ($request->status == 2) {
                $products = $products->where('psd.expire_date', '<', $now);
            } elseif ($request->status == 3) {
                $products = $products->where('psd.expire_date', '=', $now);
            }
        }

       return $products->groupBy([
            'p.id', 'w.name', 'w.code', 'p.name', 's.total_qty', 'w.id', 's.id', 'p.code', 'b.name', 'pm.name', 's.accounting_qty'
        ])
            ->orderBy('p.name', 'ASC');

    }

    private function getStatus($status) {
        $statuses = [
            '1' => "Trong hạn",
            '2' => "Hết hạn",
            '3' => "Đến hạn",
        ];

        return $statuses[$status];
    }
}
