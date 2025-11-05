<?php

namespace App\Services\Division;

use App\Model\Common\Province;
use App\Model\Division\Department\DivisionMarketDepartmentProvince;
use App\Model\Division\Employee\DivisionMarketDepartmentEmployee;
use FontLib\TrueType\Collection;
use Illuminate\Support\Facades\DB;
use function JmesPath\search;

class DivisionMarketReportService
{
    public function getData($request)
    {
        $provinces = DivisionMarketDepartmentProvince::from('division_market_department_provinces as dmdp')
            ->joinSub(function($q1) {
                $q1->select(['division_market_departments.*', 'departments.name as department_name'])
                    ->from('division_market_departments')
                    ->join('departments', 'departments.id', '=', 'division_market_departments.division_department_id');
            }, 'dmd',  'dmd.id', '=', 'dmdp.parent_id')
            ->leftJoin('division_market_department_employees as dmde', function($join1) {
                $join1->on('dmde.division_department_id', '=', 'dmd.division_department_id');
            })
            ->leftJoinSub(function($q2) {
                $q2->select(['division_market_employees.employee_id','division_market_employees.parent_id', 'division_market_employees.id', 'division_market_employees.fullname', 'employees.telephone as telephone'])
                    ->from('division_market_employees')
                    ->joinSub(function($q3) {
                        $q3->select(['employees.id', 'employee_infos.telephone'])
                            ->from('employees')
                            ->join('employee_infos', 'employee_infos.id', '=', 'employees.employee_info_id');
                    }, 'employees', 'employees.id', '=', 'division_market_employees.employee_id');
            }, 'dme',  'dme.parent_id', '=', 'dmde.id')
            ->join('division_market_employee_provinces as dmep', function($join) {
                $join->on('dmep.parent_id', '=', 'dme.id')
                    ->on('dmep.province_id', '=', 'dmdp.province_id');
            })
            ->leftJoinSub(function($q1) {
                $q1->select(['division_market_employee_province_vehicles.*', 'vehicle_manufacts.name as vehicle_name'])
                    ->from('division_market_employee_province_vehicles')
                    ->join('vehicle_manufacts', 'vehicle_manufacts.id', '=', 'division_market_employee_province_vehicles.vehicle_manufact_id');
            }, 'dmepv',  'dmepv.parent_id', '=', 'dmep.id')
            ->select(
                [
                    'dmdp.province_id',
                    'dmdp.province_name',
                    'dmd.division_department_id',
                    'dmd.department_name',
                    'dme.employee_id as employee_id',
                    'dme.fullname as employee_name',
                    'dme.telephone as employee_phone',
                    'dmep.in_charge',
                    DB::raw('GROUP_CONCAT(dmepv.vehicle_name) as vehicle_name')
                ]
            )
            ->groupBy(
                'dmdp.province_id',
                'dmdp.province_name',
                'dmd.division_department_id',
                'dmd.department_name',
                'dme.employee_id',
                'dme.fullname',
                'dme.telephone',
                'dmep.in_charge',
            )
            ->where('dmd.status', 2)
            ->where('dmde.status', 2)
            ->orderBy('dmdp.province_id')
            ->orderBy('dmd.division_department_id');
        if ($request->nation_id && $request->nation_id != 1) {
            $provinceIds = Province::where('nation_id', $request->nation_id)->pluck('id')->toArray();
            $provinces = $provinces->whereIn('dmdp.province_id', $provinceIds);
        }

        if ($request->area_id) {
            $provinceIds = Province::where('area_id', $request->area_id)->pluck('id')->toArray();
            $provinces = $provinces->whereIn('dmdp.province_id', $provinceIds);
        }
       
        if ($request->province_ids) {
            $provinces = $provinces->whereIn('dmdp.province_id', $request->province_ids);
        }

        if ($request->vehicle_manufact_id) {
            $provinces = $provinces->whereIn('dmepv.vehicle_manufact_id', $request->vehicle_manufact_id);
        }
       
        if ($request->employee_id) {
            $provinces = $provinces->whereIn('dme.employee_id', $request->employee_id);
        }

        if ($request->department_id) {
            $provinces = $provinces->whereIn('dmd.division_department_id', $request->department_id);
        }

        if ($request->in_charge && $request->in_charge == 1) {
            $provinces = $provinces->where('dmep.in_charge', 1);
        }

        if ($request->in_charge && $request->in_charge == 2) {
            $provinces = $provinces->where('dmep.in_charge', 0);
        }

        $provinces = $provinces->get();
        

        $formatted = $provinces->groupBy('province_id')->map(function ($items) {
            return [
                'province_id' => $items->first()->province_id,
                'province_name' => $items->first()->province_name,
                'departments' => $items->groupBy('division_department_id')->map(function ($departmentItems) {
                    return [
                        'division_department_id' => $departmentItems->first()->division_department_id,
                        'department_name' => $departmentItems->first()->department_name,
                        'employees' => $departmentItems->filter(function ($item) {
                            return $item->employee_id !== null;
                        })->map(function ($employee) {
                            return [
                                'employee_id' => $employee->employee_id,
                                'employee_name' => $employee->employee_name,
                                'employee_phone' => $employee->employee_phone,
                                'in_charge' => $employee->in_charge,
                                'vehicle_name' => $employee->vehicle_name
                            ];
                        })->values()
                    ];
                })->values()
            ];
        })->values();
        return $formatted;
    }


    public function getTablePrint($datas)
    {
        $data = '';
        foreach ($datas as $index => $province) {
            $n = 0;
            foreach ($province['departments'] as $d) {
                $n += count($d['employees']);
            }
            $rowspan = (count($province['departments'])) + $n + 1;
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center;text-align: center" rowspan="' . $rowspan . '" >'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word;"   rowspan="' . $rowspan . '">'.(str_replace('&', ' &amp; ', $province['province_name'])).'</td>';
            $data = $data.'<td colspan="5" style="border: none; padding: 0 !important;"></td>'; 
            $data = $data.'</tr>';
            foreach ($province['departments'] as $d) {
                $rowspan1 = count($d['employees']) + 1;
                $data = $data.'<tr>';
                $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word;"   rowspan="' . $rowspan1 . '">'.(str_replace('&', ' &amp; ', $d['department_name'])).'</td>';
                $data = $data.'<td colspan="4" style="border: none; padding: 0 !important;"></td>'; 
                $data = $data.'</tr>';

                foreach ($d['employees'] as $e) {
                    $in_charge = $e['in_charge'] ? 'X' : '';
                    $data = $data.'<tr>';
                    $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word;">'.(str_replace('&', ' &amp; ', $e['employee_name'])).'</td>';
                    $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word;">'.(str_replace('&', ' &amp; ', $e['employee_phone'])).'</td>';
                    $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word;">'.$in_charge.'</td>';
                    $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word;">'.(str_replace('&', ' &amp; ', $e['vehicle_name'])).'</td>';
                    $data = $data.'</tr>';
                }
            }
            // if (count($e->provinces) > 0) {
            //     $data = $data.'<td colspan="3" style="border: none; padding: 0 !important;"></td>'; 
            // } else {
            //     $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word"></td>';
            //     $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: center;"></td>';
            //     $data = $data.'<td></td>';
            // }          
            // $data = $data.'</tr>';
            // if (count($e->provinces) > 0) {
            //     foreach ($e->provinces as $p) {
            //         $data = $data.'<tr>';
            //         $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($p->province_name).'</td>';
            //         $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: center;"><input type="checkbox" disabled="disabled"' . ($p->in_charge == 1 ? 'checked' : '') . '></td>';
            //         $data = $data.'<td>'.$p->vehicle_manufact_name.'</td>';
            //         $data = $data.'</tr>';
            //     }
            // }
            
        }


        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 200px"><b>Tỉnh/TP</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 250px"><b>Phòng phụ trách</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 250px"><b>Nhân viên phụ trách</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Số điện thoại</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Phụ trách tất cả các hãng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;"><b>Hãng xe phụ trách</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';

        return $result;
    }
}
