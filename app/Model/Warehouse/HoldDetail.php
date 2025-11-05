<?php

namespace App\Model\Warehouse;

use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HoldDetail extends Model
{
    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $employeeCreate = auth()->user();
            if(!$model->company_id) {
                $model->company_id = $employeeCreate->info->company_id;
                $model->save();
            }
        });
    }

    public function employee () {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function customer () {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id','id');
    }

    public static function holdDetailSearchData ($request) {
        $logs_query = DB::table('hold_detail_logs as hlog')
        ->select([
            'hlog.hold_detail_id',
            DB::raw(str_replace([":date_from"], [$request->date_from], "SUM(CASE WHEN date(hlog.created_at) <= ':date_from' THEN hlog.change ELSE 0 END) as begin_remain_qty")),
            DB::raw(str_replace([":date_from", ":date_to"], [$request->date_from, $request->date_to], "SUM(CASE WHEN date(hlog.created_at) >= ':date_from' AND date(hlog.created_at) <= ':date_to' AND hlog.change > 0 THEN hlog.change ELSE 0 END) as hold_qty")),
            DB::raw(str_replace([":date_from", ":date_to"], [$request->date_from, $request->date_to], "SUM(CASE WHEN date(hlog.created_at) >= ':date_from' AND date(hlog.created_at) <= ':date_to' AND hlog.change < 0 THEN -hlog.change ELSE 0 END) as export_qty")),
            DB::raw('SUM(hlog.change) as remain_qty'),
        ])
        ->groupBy(['hlog.hold_detail_id']);

        $query = HoldDetail::query()->from('hold_details as hd')
        ->select([
            'hd.id as hold_detail_id',
            'hd.product_id',
            'hd.employee_id',
            'hd.customer_id',
            'c.code as customer_code',
            'c.fullname as customer_name',
            'p.code as product_code',
            'p.name as product_name',
            'em_info.fullname as employee_name',
            'em_info.code as employee_code',
            'dept.name as department_name',
            'dept.id as department_id',
            'u.name as unit_name',
            'u.id as unit_id',
            DB::raw('SUM(logs.begin_remain_qty) as begin_remain_qty'),
            DB::raw('SUM(logs.hold_qty) as hold_qty'),
            DB::raw('SUM(logs.export_qty) as export_qty'),
            DB::raw('SUM(logs.remain_qty) as remain_qty'),
        ])
        ->leftJoinSub($logs_query, 'logs', function ($q) {
            $q->on('hd.id', '=', 'logs.hold_detail_id');
        })
        ->leftJoin('products as p', 'p.id', '=', 'hd.product_id')
        ->leftJoin('product_units as pu', 'pu.product_id', '=', 'p.id')
        ->where('pu.is_base', 1)
        ->leftJoin('units as u', 'u.id', '=', 'pu.unit_id')
        ->leftJoin('employees as e', 'e.id', '=', 'hd.employee_id')
        ->leftJoin('employee_infos as em_info', 'e.employee_info_id', '=', 'em_info.id')
        ->leftJoin('departments as dept', 'em_info.department_id', '=', 'dept.id')
        ->leftJoin('customers as c', 'c.id', '=', 'hd.customer_id')
        ->whereRaw('remain_qty > 0')
        ->groupBy(['hd.product_id', 'hd.employee_id', 'hd.customer_id'])
        ->orderBy('dept.id', 'asc');

        if (auth()->user()->can('Xem báo cáo hàng gửi theo tổng công ty')) {

        } else if (auth()->user()->can('Xem báo cáo hàng gửi theo công ty')) {
            $query = $query->where('hd.company_id', auth()->user()->info->company_id);
        } else if (auth()->user()->can('Xem báo cáo hàng gửi theo phòng ban')) {
            $query = $query->where('dept.id', auth()->user()->info->department_id);
        } else {
            $query = $query->where('hd.employee_id', auth()->user()->id);
        }

        // if ($request->date_from) {
        //     $query = $query->where('hd.created_at', '>=', $request->date_from);
        // }

        // if ($request->date_to) {
        //     $query = $query->where('hd.created_at', '<=', $request->date_to);
        // }

        if ($request->company_id) {
            $query = $query->where('hd.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query = $query->where('dept.id', $request->department_id);
        }

        if ($request->customer_id) {
            $query = $query->where('hd.customer_id', $request->customer_id);
        }

        if ($request->employee_id) {
            $query = $query->where('hd.employee_id', $request->employee_id);
        }

        if ($request->product_id) {
            $query = $query->where('hd.product_id', $request->product_id);
        }

        if ($request->warehouse_id) {
            $query = $query->where('hd.warehouse_id', $request->warehouse_id);
        }

        return $query->get();
    }

    public static function render ($data) {
        $departments = [];
        foreach ($data as $item) {
            if (!isset($departments[$item->department_id])) {
                $departments[$item->department_id] = [
                    'department_id' => $item->department_id,
                    'department_name' => $item->department_name,
                    'employees' => []
                ];
            }

            if (!isset($departments[$item->department_id]['employees'][$item->employee_id])) {
                $departments[$item->department_id]['employees'][$item->employee_id] = [
                    'employee_id' => $item->employee_id,
                    'employee_code' => $item->employee_code,
                    'employee_name' => $item->employee_name,
                    'customers' => []
                ];
            }

            if (!isset($departments[$item->department_id]['employees'][$item->employee_id]['customers'][$item->customer_id])) {
                $departments[$item->department_id]['employees'][$item->employee_id]['customers'][$item->customer_id] = [
                    'customer_id' => $item->customer_id,
                    'customer_code' => $item->customer_code,
                    'customer_name' => $item->customer_name,
                    'products' => []
                ];
            }
            $product = Product::query()->find($item->product_id);
            $item['units'] = $product->units_info;
            $item['begin_remain_unit_qty'] = $item->begin_remain_qty;
            $item['hold_unit_qty'] = $item->hold_qty;
            $item['export_unit_qty'] = $item->export_qty;
            $item['unit_coefficient'] = 1;
            array_push($departments[$item->department_id]['employees'][$item->employee_id]['customers'][$item->customer_id]['products'], $item);
        }

        foreach ($departments as $key => $department) {
            foreach ($department['employees'] as $key2 => $employee) {
                $departments[$key]['employees'][$key2]['customers'] = array_values($employee['customers']);
            }
            $departments[$key]['employees'] = array_values($departments[$key]['employees']);
        }
        return collect(array_values($departments));
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index => $department) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td colspan="6" style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['department_name']) .'</b></td>';
            $rows .= '</tr>';
            foreach ($department['employees'] as $employeeIndex => $employee) {
                $rows .= '<tr style="color: #1abc9c;">';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1) .'</td>';
                $rows .= '<td colspan="6" style="border: 1px solid black; color: #1abc9c; text-align: left;">'. str_replace('&', ' &amp; ', $employee['employee_name'] ).'</td>';
                $rows .= '</tr>';
                foreach ($employee['customers'] as $customerIndex => $customer) {
                    $rows .= '<tr style="color: #3498db;">';
                    $rows .= '<td style="border: 1px solid black; color: #3498db; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1).'.'. ($customerIndex + 1) .'</td>';
                    $rows .= '<td colspan="6" style="border: 1px solid black; color: #3498db; text-align: left;">'. str_replace('&', ' &amp; ', $customer['customer_code']) .' - '. str_replace('&', ' &amp; ', $customer['customer_name']) .'</td>';
                    $rows .= '</tr>';
                    foreach ($customer['products'] as $productIndex => $product) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($employeeIndex + 1).'.'. ($customerIndex + 1).'.'. ($productIndex + 1).'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_name']) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_code']) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['unit_name']) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. formatCurrency($product['hold_qty']) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. formatCurrency($product['export_qty']) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. formatCurrency($product['hold_qty'] - $product['export_qty']) .'</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        }
        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 450px"><b>Tên hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 400px"><b>Mã hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>ĐVT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL gửi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL xuất</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL còn</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function printListDataDetailLog($data, $total, $request)
    {
        $begin_remain_unit_qty = $request->begin_remain_unit_qty;
        $hold_unit_qty = $total['hold_qty'] / $request->unit_coefficient;
        $export_unit_qty = $total['export_qty'] / $request->unit_coefficient;
        $rows = '';
        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['request_code']) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['bill_code']) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. Carbon::parse($item['date_accounting'])->format('d/m/Y') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item['w_code']) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"></td>';
            $rows .= '<td style="border: 1px solid black; text-align: center;">'. formatCurrency($item['hold_qty'] / $request->unit_coefficient) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center;">'. formatCurrency($item['export_qty'] / $request->unit_coefficient) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: center;">'. formatCurrency($item['qty_after'] / $request->unit_coefficient) .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 450px"><b>Phiếu yêu cầu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 400px"><b>Phiếu hạch toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Ngày hạch toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Kho vật lý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL còn đầu kì</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL gửi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL xuất</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL còn</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center;" colspan="5"><b>Tổng cộng</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>'. $begin_remain_unit_qty .'</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>'. $total['hold_qty'] .'</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>'. $total['export_qty'] .'</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b>'. formatCurrency($begin_remain_unit_qty + $hold_unit_qty - $export_unit_qty) .'</b></td>
                </tr>
            </thead>
            <tbody>
                '. $rows .'
            </tbody>
        </table>';

        return $result;
    }
}
