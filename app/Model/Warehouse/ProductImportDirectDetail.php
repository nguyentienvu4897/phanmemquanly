<?php

namespace App\Model\Warehouse;

use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Product;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use stdClass;
use DB;
use Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductImportDirectDetail extends Model
{
    public function employee () {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }

    public function checkHasProductExportDirect()
    {
        $config_overdue_date_export_direct = auth()->user()->info->company->overdue_date_export_direct;
        $product_import_direct_details = ProductImportDirectDetail::query()
        ->where('company_id', auth()->user()->info->company_id)
        ->where('employee_id', auth()->user()->id)
        ->where('qty', '>', 0)
        ->orderBy('created_at', 'ASC')
        ->get();
        $has_product_overdue_date = false;
        foreach ($product_import_direct_details as $detail) {
            $createdAt = Carbon::parse($detail->created_at);

            $newDate = $createdAt->addDays($config_overdue_date_export_direct);

            if ($newDate->isPast()) {
                $has_product_overdue_date = true;
                break;
            } else {
                $has_product_overdue_date = false;
            }
        }
            // dd($has_product_overdue_date);
        return $has_product_overdue_date;
    }

    public function getData($request, $permissions = [])
    {
        $constDay = auth()->user()->info->company->overdue_date_export_direct ?? 0;

        $product_import_direct_detail = ProductImportDirectDetail::query()->from('product_import_direct_details as pid')
            ->select([
                'pid.product_id', 'pid.employee_id', 'em_info.fullname as employee_name', 'pid.created_at', 'pid.company_id', 'em_info.department_id', 'dept.name as department_name', 'pid.part_id',
                'p.code as product_code', 'p.name as product_name', 'b.name as brand', 'pm.name as model',
                'em_info.fullname', 'u.name as unit_name',
                DB::raw('SUM(pid.qty) as qty'),
                DB::raw('(pid.created_at + INTERVAL '.$constDay.' DAY) as expire_date'),
            ])
            ->leftJoin('employees as e', 'e.id', '=', 'pid.employee_id')
            ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
            ->leftJoin('departments as dept', 'dept.id', '=', 'em_info.department_id')
            ->leftJoin('products as p', 'p.id', '=', 'pid.product_id')
            ->leftJoin('product_units as pu', function ($join) {
                $join->on('pu.product_id', '=', 'p.id')->where('pu.is_base', 1);
            })
            ->leftJoin('units as u', 'u.id', '=', 'pu.unit_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->leftJoin('manufactures as m', 'm.id', '=', 'p.manufacture_id')
            ->groupBy(['pid.product_id', 'pid.employee_id', 'pid.company_id', 'em_info.department_id', 'pid.part_id'])
            ->having('qty', '>', 0)
            ->orderBy('em_info.department_id', 'asc');

        if ($permissions['is_all_company']) {
        } else if ($permissions['is_company']) {
            $product_import_direct_detail->where('pid.company_id', '=', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $product_import_direct_detail->where('em_info.department_id', '=', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
            $product_import_direct_detail->where('pid.part_id', '=', auth()->user()->info->part_id);
        } else {
            $product_import_direct_detail->where('pid.employee_id', '=', auth()->user()->id);
        }

        if (!empty($request->company_id)) {
            $product_import_direct_detail = $product_import_direct_detail->where('pid.company_id', '=', $request->company_id);
        }

        if (!empty($request->department_id)) {
            $product_import_direct_detail = $product_import_direct_detail->where('em_info.department_id', '=', $request->department_id);
        }

        if (!empty($request->part_id)) {
            $product_import_direct_detail = $product_import_direct_detail->where('pid.part_id', '=', $request->part_id);
        }

        if (!empty($request->employee_id)) {
            $product_import_direct_detail = $product_import_direct_detail->where('pid.employee_id', $request->employee_id);
        }

        if (!empty($request->product_id)) {
            $product_import_direct_detail = $product_import_direct_detail->where('p.id', $request->product_id);
        }

        if (!empty($request->name)) {
            $product_import_direct_detail = $product_import_direct_detail->where('p.name', 'LIKE', '%'.$request->name.'%');
        }

        if (!empty($request->code)) {
            $product_import_direct_detail = $product_import_direct_detail->where('p.code', 'LIKE', '%'.$request->code.'%');
        }

        if (!empty($request->model)) {
            $product_import_direct_detail = $product_import_direct_detail->where('p.model_id', $request->model);
        }

        if (!empty($request->brand)) {
            $product_import_direct_detail = $product_import_direct_detail->where('p.brand_id', $request->brand);
        }

        if (!empty($request->manufacture)) {
            $product_import_direct_detail = $product_import_direct_detail->where('p.manufacture_id', $request->manufacture);
        }

        return $product_import_direct_detail->get();

    }

    public function render($data)
    {
        $departments = [];
        foreach ($data as $item) {
            $department_id = $item->department_id;

            if ($department_id) {
                if (isset($departments[$department_id])) {
                    $departments[$department_id]['qty'] += $item->qty;
                } else {
                    $departments[$department_id] = [
                        'department_id' => $item->department_id,
                        'department_name' => $item->department_name,
                        'qty' => $item->qty,
                        'employees' => []
                    ];
                }
                if (isset($departments[$department_id]['employees'][$item->employee_id])) {
                    $departments[$department_id]['employees'][$item->employee_id]['qty'] += $item->qty;

                } else {
                    $departments[$department_id]['employees'][$item->employee_id] = [
                        'employee_id' => $item->employee_id,
                        'employee_code' => $item->employee_code,
                        'employee_name' => $item->employee_name,
                        'qty' => $item->qty,
                        'products' => []
                    ];
                }

                $contract = [
                    'product_name' => $item->product_name,
                    'model' => $item->model,
                    'product_code' => $item->product_code,
                    'brand' => $item->brand,
                    'unit_name' => $item->unit_name,
                    'qty' => $item->qty,
                ];

                array_push($departments[$department_id]['employees'][$item->employee_id]['products'], $contract);
            }
        }
        foreach ($departments as $key => $item) {
            $departments[$key]['employees'] = array_values($departments[$key]['employees']);
        }
        return collect(array_values($departments));
    }

    public static function printDataTable($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $department) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="5"><b>'. str_replace('&', ' &amp; ', $department['department_name']). '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'.  formatCurrency($department['qty']).'</b></td>';
            $rows .= '</tr>';
            foreach ($department['employees'] as $employeeIndex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'.'. ($employeeIndex + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="5"><b>'. str_replace('&', ' &amp; ', $employee['employee_name']). '</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;"><b>'. formatCurrency($employee['qty']) .'</b></td>';
                $rows .= '</tr>';
                foreach ($employee['products'] as $productIndex => $product) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1) .'.'. ($employeeIndex + 1) .'.'. ($productIndex + 1) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_name']). '</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['model']). '</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_code']). '</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['brand']). '</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['unit_name']). '</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. formatCurrency($product['qty']).'</td>';
                    $rows .= '</tr>';
                }
            }
        }


        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 420px"><b>Tên hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Model</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Mã hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px"><b>Thương hiệu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>ĐVT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL tồn</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td style="border: 1px solid black; text-align: center" colspan="5"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['qty']).'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
