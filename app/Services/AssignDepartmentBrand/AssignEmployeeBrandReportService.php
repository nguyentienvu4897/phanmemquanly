<?php

namespace App\Services\AssignDepartmentBrand;

use App\Model\Accounting\Cost;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentBallot;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentManufacture;
use FontLib\TrueType\Collection;
use Illuminate\Support\Facades\DB;
use function JmesPath\search;

class AssignEmployeeBrandReportService
{
    public function getData($request)
    {
       $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thương hiệu hãng sản xuất theo nhân viên, phòng ban phụ trách theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thương hiệu hãng sản xuất theo nhân viên, phòng ban phụ trách theo công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thương hiệu hãng sản xuất theo nhân viên, phòng ban phụ trách theo phòng ban'),
        ];
        // Lấy danh sách phòng phụ trách mới nhất
        $department = collect();
        if ($request->type == 1) {
            // Lấy dữ liêụ theo phòng
            $departmentId = self::getListDataDepartment($department, $request, $permissions);
            $employee = self::getListDataEmployee($request, $permissions, $departmentId);
            $department = $department->map(function ($de) use ($employee, $request) {
                if (!$employee) {
                    $employee = collect([]);
                }
                $el_employee = $employee->where('department_in_charge_id', $de['department_id'] ?? '')
                            ->values();
                $uniqueEmployees = $el_employee->map(function ($item) {
                    return collect([
                        'employee_id' => $item->get('brand_employee_id'),
                        'fullname' => $item->get('br_fullname'),
                        'code' => $item->get('br_code'),
                    ]);
                })->merge($el_employee->map(function ($item) {
                    return collect([
                        'employee_id' => $item->get('buy_employee_id'),
                        'fullname' => $item->get('b_fullname'),
                        'code' => $item->get('b_code'),
                    ]);
                }))->unique('employee_id')->filter(function ($item) {
                    return $item->get('employee_id') !== null;
                })->values();
                if ($request->brand_employee_id) {
                    $uniqueEmployees = $uniqueEmployees->whereIn('employee_id', $request->brand_employee_id)->values();
                }

                if ($request->buy_employee_id) {
                    $uniqueEmployees = $uniqueEmployees->whereIn('employee_id', $request->buy_employee_id)->values();
                }
                $count_brand = $el_employee->pluck('brand_id')->unique()->values();
                $count_manufacture = $el_employee->pluck('manufactures_id')->unique()->values();
                $de['count_brand'] = $count_brand->count();
                $de['count_manufacture'] = $count_manufacture->count();
                $de['employee'] = $uniqueEmployees;
                $de['employee']->map(function ($brand) use ($de, $employee) {
                    $el_brand = $employee->where('department_in_charge_id', $de['department_id'])
                                ->filter(function ($item) use ($brand) {
                                    $employeeId = $brand['employee_id'];
                                    return $item->get('brand_employee_id') == $employeeId || $item->get('buy_employee_id') == $employeeId;
                                })
                                ->unique('brand_id')
                                ->map(function ($item) {
                                    return collect([
                                        'brand_id' => $item->get('brand_id'),
                                        'brand_name' => $item->get('brand_name'),
                                    ]);
                                })
                                ->values();
                    $el_manufactures = $employee->where('department_in_charge_id', $de['department_id'])
                    ->filter(function ($item) use ($brand) {
                        $employeeId = $brand['employee_id'];
                        return $item->get('brand_employee_id') == $employeeId || $item->get('buy_employee_id') == $employeeId;
                    })
                    ->unique('manufactures_id')
                    ->count();
                    $count_brand = $el_brand->count();
                    $count_manufacture = $el_manufactures;
                    $brand['count_brand'] = $count_brand;
                    $brand['count_manufacture'] = $count_manufacture;
                    $brand['brands'] = $el_brand;
                    $brand['brands']->map(function ($m) use ($de, $employee, $brand) {
                        $el_manu = $employee->where('department_in_charge_id', $de['department_id'])
                                        ->where('brand_id', $m['brand_id'])
                                        ->filter(function ($item) use ($brand) {
                                            $employeeId = $brand['employee_id'];
                                            return $item->get('brand_employee_id') == $employeeId || $item->get('buy_employee_id') == $employeeId;
                                        })
                                        ->values();
                        $manu_obj = collect();
                        foreach ($el_manu as $ml) {
                            $buy_employee_id  = '';
                            $brand_employee_id = '';
                            if ($ml['buy_employee_id'] == $brand['employee_id']) {
                                $buy_employee_id = $ml['buy_employee_id'];
                            }
                            if ($ml['brand_employee_id'] == $brand['employee_id']) {
                                $brand_employee_id = $ml['brand_employee_id'];
                            }
                            $manu_obj->push([
                                'manufactures_id' => $ml['manufactures_id'],
                                'manufactures_name' => $ml['manufactures_name'],
                                'buy_employee_id' => $buy_employee_id,
                                'brand_employee_id' => $brand_employee_id
                            ]);
                        }
                        $m['manufactures'] = $manu_obj;
                        return $m;
                    });
                    return $brand;
                });
                return $de;
            });
        } else {
            // Lấy dữ liêụ theo phòng
            $departmentId = self::getListDataDepartment($department, $request, $permissions);
            $employee = self::getListDataEmployee($request, $permissions, $departmentId);
            $department = $department->map(function ($de) use ($employee, $request) {
                if (!$employee) {
                    $employee = collect([]);
                }
                $el_employee = $employee->where('department_in_charge_id', $de['department_id'])
                            ->values();
                $uniqueEmployees = $el_employee->map(function ($item) {
                    return collect([
                        'employee_id' => $item->get('brand_employee_id'),
                        'fullname' => $item->get('br_fullname'),
                        'code' => $item->get('br_code'),
                    ]);
                })->merge($el_employee->map(function ($item) {
                    return collect([
                        'employee_id' => $item->get('buy_employee_id'),
                        'fullname' => $item->get('b_fullname'),
                        'code' => $item->get('b_code'),
                    ]);
                }))->unique('employee_id')->filter(function ($item) {
                    return $item->get('employee_id') !== null;
                })->values();
                if ($request->brand_employee_id) {
                    $uniqueEmployees = $uniqueEmployees->whereIn('employee_id', $request->brand_employee_id)->values();
                }

                if ($request->buy_employee_id) {
                    $uniqueEmployees = $uniqueEmployees->whereIn('employee_id', $request->buy_employee_id)->values();
                }
                $count_brand = $el_employee->pluck('brand_id')->unique()->values();
                $count_manufacture = $el_employee->pluck('manufactures_id')->unique()->values();
                $de['count_brand'] = $count_brand->count();
                $de['count_manufacture'] = $count_brand->count();
                $de['employee'] = $uniqueEmployees;
                $de['employee']->map(function ($brand) use ($de, $employee) {
                    $el_brand = $employee->where('department_in_charge_id', $de['department_id'])
                                ->filter(function ($item) use ($brand) {
                                    $employeeId = $brand['employee_id'];
                                    return $item->get('brand_employee_id') == $employeeId || $item->get('buy_employee_id') == $employeeId;
                                })
                                ->values();
                    $el_manufactures = $employee->where('department_in_charge_id', $de['department_id'])
                                        ->filter(function ($item) use ($brand) {
                                            $employeeId = $brand['employee_id'];
                                            return $item->get('brand_employee_id') == $employeeId || $item->get('buy_employee_id') == $employeeId;
                                        })
                                        ->unique('manufactures_id')
                                        ->count();
                    $count_brand = $el_brand->unique('brand_id')->count();
                    $count_manufacture = $el_manufactures;
                    $brand['count_brand'] = $count_brand;
                    $brand['count_manufacture'] = $count_manufacture;
                    $manu_obj = collect();
                    foreach ($el_brand as $ml) {
                        $buy_employee_id  = '';
                        $brand_employee_id = '';
                        if ($ml['buy_employee_id'] == $brand['employee_id']) {
                            $buy_employee_id = $ml['buy_employee_id'];
                        }
                        if ($ml['brand_employee_id'] == $brand['employee_id']) {
                            $brand_employee_id = $ml['brand_employee_id'];
                        }
                        $manu_obj->push([
                            'brand_id' => $ml['brand_id'],
                            'brand_name' => $ml['brand_name'],
                            'manufactures_id' => $ml['manufactures_id'],
                            'manufactures_name' => $ml['manufactures_name'],
                            'buy_employee_id' => $buy_employee_id,
                            'brand_employee_id' => $brand_employee_id
                        ]);
                    }
                    $brand['manufactures'] = $manu_obj;
                });
                return $de;
            });
        }
        $department = $department->reject(function ($item) {
            return $item['employee']->isEmpty();
        })->values();
        return $department;
    }

    public static function filterSearchDepartment($request, $permissions, $query) {
        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('a.company_id', '=', auth()->user()->info->company_id);
        }

        if ($request->company_id) {
            $query->where('a.company_id', '=', $request->company_id);
        }

        if ($request->department_id) {
            $query->where(function ($q) use ($request) {
                $q->where('m.buy_department_id', $request->department_id)
                    ->orWhere('m.brand_department_id', $request->department_id);
            });
        }

        if ($request->manufacture_id) {
            $query->whereIn('m.manufactures_id', $request->manufacture_id);
        }

        if ($request->brand_id) {
            $query->whereIn('m.brand_id', $request->brand_id);
        }

        return $query;
    }

    public static function filterSearchEmployee($request, $permissions, $query) {
        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('a.company_id', '=', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $department_ids = EmployeeManageDepartment::where('employee_id',
                auth()->id())->pluck('department_id')->toArray();
            $query->whereIn('a.department_in_charge_id', $department_ids);
        } else {
            $query->where('a.created_by', auth()->id());
        }

        if ($request->company_id) {
            $query->where('a.company_id', '=', $request->company_id);
        }

        if ($request->department_id) {
            $query->where(function ($q) use ($request) {
                $q->where('m.buy_department_id', $request->department_id)
                    ->orWhere('m.brand_department_id', $request->department_id);
            });
        }

        if ($request->manufacture_id) {
            $query->whereIn('m.manufactures_id', $request->manufacture_id);
        }

        if ($request->brand_id) {
            $query->whereIn('m.brand_id', $request->brand_id);
        }

        if ($request->brand_employee_id) {
            $query->whereIn('m.brand_employee_id', $request->brand_employee_id);
        }

        if ($request->buy_employee_id) {
            $query->whereIn('m.buy_employee_id', $request->buy_employee_id);
        }

        return $query;
    }

    public static function getListDataDepartment(&$department, $request, $permissions) {
        $data = [];
        $objects = AssignDepartmentBallot::select(
            'a.status',
            'a.approved_time',
            'm.brand_id',
            'm.manufactures_id',
            'm.buy_department_id',
            'm.brand_department_id',
            'm.brand_department_name',
            'm.buy_department_name',
            'm.assign_department_ballot_id'
        )
        ->from('assign_department_ballots as a')
        ->join('assign_department_brands as b', 'b.assign_department_ballot_id', '=', 'a.id')
        ->join('assign_department_manufactures as m', 'm.assign_department_brand_id', '=', 'b.id')
        ->whereNotExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('assign_department_ballots as a1')
                ->join('assign_department_brands as b1', 'b1.assign_department_ballot_id', '=', 'a1.id')
                ->join('assign_department_manufactures as m1', 'm1.assign_department_brand_id', '=', 'm1.id')
                ->whereColumn('m.brand_id', '=', 'm1.brand_id')
                ->whereColumn('m.manufactures_id', '=', 'm1.manufactures_id')
                ->whereColumn('a.approved_time', '<', 'a1.approved_time');
        })
        ->where('a.status', AssignDepartmentBallot::DA_DUYET);
        $objects = self::filterSearchDepartment($request, $permissions, $objects);
        $objects = $objects->get();
        $data = [];
        if ($objects->count() < 1) {
            return $data;
        }

        foreach ($objects as $item) {
            $buyDepartmentId = $item->buy_department_id;
            $brandDepartmentId = $item->brand_department_id;
            $data[] = [
                'department_id' => $buyDepartmentId,
                'department_name' => $item->buy_department_name,
            ];
            $data[] = [
                'department_id' => $brandDepartmentId,
                'department_name' => $item->brand_department_name,
            ];
        }

        $data = array_map("unserialize", array_unique(array_map("serialize", $data)));
        // Chuyển kết quả về dạng indexed array
        $data = array_values($data);
        foreach ($data as $d) {
            $department->push(collect($d));
        }
        $departmentId = array_unique(array_column($data, 'department_id'));

        return $departmentId;
    }

    public static function getListDataEmployee($request, $permissions, $departmentId) {
        $employee = collect();
        $objects = AssignEmployeeBallot::select(
            'a.status',
            'a.approved_time',
            'm.brand_id',
            'b.brand_name',
            'm.manufactures_id',
            'm.manufactures_name',
            'm.buy_department_id',
            'm.brand_department_id',
            'm.brand_employee_id',
            'm.buy_employee_id',
            'ef.fullname as br_fullname',
            'ef.code as br_code',
            'ef1.fullname as b_fullname',
            'ef1.code as b_code',
            'a.department_in_charge_id'
        )
        ->from('assign_employee_ballots as a')
        ->join('assign_employee_brands as b', 'b.assign_employee_ballot_id', '=', 'a.id')
        ->join('assign_employee_manufactures as m', 'm.assign_employee_brand_id', '=', 'b.id')
        ->leftJoin('employees as e', 'e.id', '=', 'm.brand_employee_id')
        ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
        ->leftJoin('employees as e1', 'e1.id', '=', 'm.buy_employee_id')
        ->leftJoin('employee_infos as ef1', 'e1.employee_info_id', '=', 'ef1.id')
        // ->whereNotExists(function ($query) {
        //     $query->select(DB::raw(1))
        //         ->from('assign_employee_ballots as a1')
        //         ->join('assign_employee_brands as b1', 'b1.assign_employee_ballot_id', '=', 'a1.id')
        //         ->join('assign_employee_manufactures as m1', 'm1.assign_employee_brand_id', '=', 'm1.id')
        //         ->whereColumn('m.brand_id', '=', 'm1.brand_id')
        //         ->whereColumn('m.manufactures_id', '=', 'm1.manufactures_id')
        //         ->whereColumn('a.approved_time', '<', 'a1.approved_time');
        // })
        ->where('a.status', AssignEmployeeBallot::DA_DUYET)
        ->whereIn('a.department_in_charge_id', $departmentId);
        $objects = self::filterSearchEmployee($request, $permissions, $objects);
        $objects = $objects->get()->toArray();
        $data = [];
        if (!$objects) {
            return $data;
        }
        $filteredData = [];
        foreach ($objects as $item) {
            $key = $item['department_in_charge_id'];
            if (!isset($filteredData[$key])) {
                $filteredData[$key] = [];
            }
            $found = false;
            foreach ($filteredData[$key] as $index => $existingItem) {
                if ($existingItem['brand_id'] == $item['brand_id'] && $existingItem['manufactures_id'] == $item['manufactures_id']) {
                    // Nếu đã tồn tại thì so sánh theo approved_time
                    if (strtotime($item['approved_time']) > strtotime($existingItem['approved_time'])) {
                        $filteredData[$key][$index] = $item;
                    }
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                // Nếu chưa tồn tại thì thêm mới vào
                $filteredData[$key][] = $item;
            }
        }

        $resultArray = [];
        foreach ($filteredData as $items) {
            foreach ($items as $item) {
                // $key = $item['brand_id'] . '-' . $item['manufactures_id'];

                // if (!isset($resultArray[$key]) || strtotime($item['approved_time']) > strtotime($resultArray[$key]['approved_time'])) {
                //     $resultArray[$key] = $item;
                // }
                $resultArray[] = $item;
            }
        }
        // Chuyển mảng kết quả thành mảng tuần tự (nếu cần)
        $resultArray = array_values($resultArray);

        foreach ($resultArray as $o) {
            $employee->push(collect($o));
        }

        return $employee;
    }


    public function getHistoryAssignBrandManufacture($request) {
        $query = AssignHistory::query()->where(['brand_id' => $request->brand_id, 'manufactures_id' => $request->manufacture_id])
            ->with(['brandDepartment', 'buyDepartment'])
            ->select('*')
            ->orderBy('id');

        return $query;
    }

    public function getTablePrint($data, $type)
    {
        $rows = '';
        $title = '';
        if ($type == 1) {
            foreach ($data->data as $index => $item) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="4"><b>'. str_replace('&', ' &amp; ', $item['department_name'] ) .' ('.$item['count_brand'].' Thương hiệu - '.$item['count_manufacture'].' Hãng sản xuất)</b></td>';
                $rows .= '</tr>';
                foreach ($item['employee'] as $eIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1).'.'.($eIndex + 1) .'</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="4"><b>'. str_replace('&', ' &amp; ', $employee['code'] ).' - '.str_replace('&', ' &amp; ', $employee['fullname'] ) .' ('.$employee['count_brand'].' Thương hiệu - '.$employee['count_manufacture'].' Hãng sản xuất)</b></td>';
                    $rows .= '</tr>';
                    foreach ($employee['brands'] as $bIndex => $brand) {
                        $rowspan = count($brand['manufactures']);
                        $shift_manufactures = $brand['manufactures']->shift();
                        $rows .= '<tr>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. ($index + 1).'.'.($eIndex + 1).'.'.($bIndex+1) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. str_replace('&', ' &amp; ', $brand['brand_name'] ) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $shift_manufactures['manufactures_name'] ) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. (isset($shift_manufactures['brand_employee_id']) ? 'X' : '' ) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. (isset($shift_manufactures['buy_employee_id']) ? 'X' : '' ) .'</td>';
                        $rows .= '</tr>';
                        foreach ($brand['manufactures'] as $manufacture) {
                            $rows .= '<tr>';
                            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $manufacture['manufactures_name'] ) .'</td>';
                            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. (isset($manufacture['brand_employee_id']) ? 'X' : '' ) .'</td>';
                            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. (isset($manufacture['buy_employee_id']) ? 'X' : '' ) .'</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 300px"><b>Thương hiệu</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 300px"><b>Hãng sản xuất</b></td>';
        } else {
            foreach ($data->data as $index => $item) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="4"><b>'. str_replace('&', ' &amp; ', $item['department_name'] ) .' ('.$item['count_manufacture'].' Hãng sản xuất - '.$item['count_brand'].' Thương hiệu)</b></td>';
                $rows .= '</tr>';
                foreach ($item['employee'] as $eIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1).'.'.($eIndex + 1) .'</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="4"><b>'. str_replace('&', ' &amp; ', $employee['code'] ).' - '.str_replace('&', ' &amp; ', $employee['fullname'] ) .' ('.$employee['count_manufacture'].' Hãng sản xuất - '.$employee['count_brand'].' Thương hiệu)</b></td>';
                    $rows .= '</tr>';
                    foreach ($employee['manufactures'] as $mIndex => $manufacture) {
                        $rows .= '<tr>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'.($eIndex + 1).'.'.($mIndex+1) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $manufacture['manufactures_name'] ) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $manufacture['brand_name'] ) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. (isset($manufacture['brand_employee_id']) ? 'X' : '' ) .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;">'. (isset($manufacture['buy_employee_id']) ? 'X' : '' ) .'</td>';
                        $rows .= '</tr>';
                    }
                }
            }
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 300px"><b>Hãng sản xuất</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 300px"><b>Thương hiệu</b></td>';
        }


        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    '.$title.'
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Đại diện hãng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Người mua hàng</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
