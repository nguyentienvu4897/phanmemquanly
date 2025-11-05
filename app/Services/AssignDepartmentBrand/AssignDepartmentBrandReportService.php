<?php

namespace App\Services\AssignDepartmentBrand;

use App\Model\Accounting\Cost;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentManufacture;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentBallot;

use Illuminate\Support\Facades\DB;
use function JmesPath\search;

class AssignDepartmentBrandReportService
{
    public function getData($request)
    {
        if($request->group_type == 'brand') {
            $assignBrandBallotBrands = AssignDepartmentBallot::query()->fromSub(function ($query) use ($request) {
                $query->from('assign_department_ballots as adb')
                    ->join('assign_department_brands as adbr', 'adb.id', '=', 'adbr.assign_department_ballot_id')
                    ->joinSub(function ($q) {
                        $q->from('assign_department_manufactures as adm')
                            ->whereRaw('id IN (select MAX(id) FROM assign_department_manufactures GROUP BY brand_id, manufactures_id)')
                            ->select('adm.*');
                    }, 'adm', function ($join){
                        $join->on('adm.assign_department_brand_id', '=', 'adbr.id');
                    })
                    ->where('adb.status', AssignDepartmentBallot::DA_DUYET)
                    ->select([DB::raw('COUNT(*) as qty_manufacture'), 'adbr.brand_id', 'adbr.brand_name']);
                self::searchFilter($query, $request);

                if(@$request->type == 'all') {
                } else {
                    if(auth()->user()->can('Xem báo cáo danh sách thương hiệu hãng sản xuất theo tổng công ty')) {
                    } elseif (auth()->user()->can('Xem báo cáo danh sách thương hiệu hãng sản xuất theo công ty')) {
                        $query->where('adb.company_id', auth()->user()->info->company_id);
                    } elseif (auth()->user()->can('Xem báo cáo danh sách thương hiệu hãng sản xuất theo phòng ban')) {
                        $department_ids = EmployeeManageDepartment::where('employee_id',
                            auth()->id())->pluck('department_id')->toArray();

                        $query->where(function ($d) use ($department_ids) {
                            $d->whereIn('adm.brand_department_id', $department_ids)
                                ->orWhereIn('adm.buy_department_id', $department_ids);
                        });
//                    $query->whereIn('adb.department_id', $department_ids);
                    } else {
                        $query->where('adb.created_by', auth()->id());
                    }
                }


                $query->groupBy('adbr.brand_id');
            }, 'adb')
                ->select('adb.*')->get();

            $assignBrandBallotManufactures = AssignDepartmentBallot::query()->fromSub(function ($query) use ($request) {
                $query->from('assign_department_ballots as adb')
                    ->join('assign_department_brands as adbr', 'adb.id', '=', 'adbr.assign_department_ballot_id')
                    ->joinSub(function ($q) {
                        $q->from('assign_department_manufactures as adm')
                            ->whereRaw('id IN (select MAX(id) FROM assign_department_manufactures GROUP BY brand_id, manufactures_id)')
                            ->select('adm.*');
                    }, 'adm', function ($join){
                        $join->on('adm.assign_department_brand_id', '=', 'adbr.id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->from('assign_employee_ballots')
                            ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                            ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                            ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                            ->whereNotNull('aem.brand_employee_id')
                            //->whereRaw('aem.id IN (select MAX(id) FROM assign_employee_manufactures GROUP BY brand_id, manufactures_id)')
                            ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.brand_employee_id', 'aem.brand_employee_name');
                    }, 'aeb1', function ($join) {
                        $join->on('adm.brand_id', '=', 'aeb1.brand_id')
                            ->on('adm.manufactures_id', '=', 'aeb1.manufactures_id')
                            ->on('adm.brand_department_id', '=', 'aeb1.department_in_charge_id')
                        ;
                    })
                    ->leftJoinSub(function ($q) {
                        $q->from('assign_employee_ballots')
                            ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                            ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                            ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                            ->whereNotNull('aem.buy_employee_id')
                            //->whereRaw('aem.id IN (select MAX(id) FROM assign_employee_manufactures GROUP BY brand_id, manufactures_id)')
                            ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.buy_employee_id', 'aem.buy_employee_name');
                    }, 'aeb2', function ($join) {
                        $join->on('adm.brand_id', '=', 'aeb2.brand_id')
                            ->on('adm.manufactures_id', '=', 'aeb2.manufactures_id')
                            ->on('adm.buy_department_id', '=', 'aeb2.department_in_charge_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->from('employees as e1')
                            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                            ->select('e1.id', 'ei.fullname', 'ei.telephone');
                    }, 'e1', function ($join) {
                        $join->on('aeb1.brand_employee_id', '=', 'e1.id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->from('employees as e2')
                            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e2.employee_info_id')
                            ->select('e2.id', 'ei.fullname', 'ei.telephone');
                    }, 'e2', function ($join) {
                        $join->on('aeb2.buy_employee_id', '=', 'e2.id');
                    })
                    ->where('adb.status', AssignDepartmentBallot::DA_DUYET)
                    ->select(['adm.brand_id', 'adm.manufactures_id',  'adm.manufactures_name', 'adm.brand_department_id', 'adm.id as adm_id',
                        'adm.brand_department_name', 'adm.buy_department_id', 'adm.buy_department_name',
                        'e1.fullname as brand_employee_name',
                        'e1.telephone as brand_employee_telephone',
                        'e2.fullname as buy_employee_name',
                        'e2.telephone as buy_employee_telephone',
                    ])
                ;
                self::searchFilterChild($query, $request);
            }, 'adb')
                ->select('adb.*')->get()->groupBy('brand_id');

            $assignBrandBallotManufactures = $assignBrandBallotManufactures->map(function ($item) {
                $groupBrand = $item->groupBy('manufactures_id')->map(function ($obj) {
                    return $obj->last();
                })->values();
                return $groupBrand;
            });

            $assignBrandBallotBrands = $assignBrandBallotBrands->map(function ($item) use ($assignBrandBallotManufactures) {
                $item->manufactures = @$assignBrandBallotManufactures[$item->brand_id] ?? [];
                return $item;
            });

            return $assignBrandBallotBrands = $assignBrandBallotBrands->filter(function ($item) {
                return count($item->manufactures);
            })->map(function ($item) {
                $item->qty_manufacture = count($item->manufactures);
                return $item;
            });

        } else {
            $assignBrandBallotManufactures = AssignDepartmentBallot::query()->fromSub(function ($query) use ($request) {
                $query->from('assign_department_ballots as adb')
                    ->join('assign_department_brands as adbr', 'adb.id', '=', 'adbr.assign_department_ballot_id')
                    ->joinSub(function ($q) {
                        $q->from('assign_department_manufactures as adm')
                            ->whereRaw('id IN (select MAX(id) FROM assign_department_manufactures GROUP BY brand_id, manufactures_id)')
                            ->select('adm.*');
                    }, 'adm', function ($join){
                        $join->on('adm.assign_department_brand_id', '=', 'adbr.id');
                    })
                    ->where('adb.status', AssignDepartmentBallot::DA_DUYET)
                    ->select([DB::raw('COUNT(*) as qty_brand'), 'adm.manufactures_id', 'adm.manufactures_name']);

                self::searchFilter($query, $request);

                if(@$request->type == 'all') {
                } else {
                    if(auth()->user()->can('Xem báo cáo danh sách thương hiệu hãng sản xuất theo tổng công ty')) {
                    } elseif (auth()->user()->can('Xem báo cáo danh sách thương hiệu hãng sản xuất theo công ty')) {
                        $query->where('adb.company_id', auth()->user()->info->company_id);
                    } elseif (auth()->user()->can('Xem báo cáo danh sách thương hiệu hãng sản xuất theo phòng ban')) {
                        $department_ids = EmployeeManageDepartment::where('employee_id',
                            auth()->id())->pluck('department_id')->toArray();

                        $query->where(function ($d) use ($department_ids) {
                            $d->whereIn('adm.brand_department_id', $department_ids)
                                ->orWhereIn('adm.buy_department_id', $department_ids);
                        });

//                    $query->whereIn('adb.department_id', $department_ids);
                    } else {
                        $query->where('adb.created_by', auth()->id());
                    }
                }


                $query->groupBy('adm.manufactures_id');
            }, 'adb')
                ->select('adb.*')->get();

            $assignBrandBallotBrands = AssignDepartmentBallot::query()->fromSub(function ($query) use ($request) {
                $query->from('assign_department_ballots as adb')
                    ->join('assign_department_brands as adbr', 'adb.id', '=', 'adbr.assign_department_ballot_id')
                    ->joinSub(function ($q) {
                        $q->from('assign_department_manufactures as adm')
                            ->whereRaw('id IN (select MAX(id) FROM assign_department_manufactures GROUP BY brand_id, manufactures_id)')
                            ->select('adm.*');
                    }, 'adm', function ($join){
                        $join->on('adm.assign_department_brand_id', '=', 'adbr.id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->from('assign_employee_ballots')
                            ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                            ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
//                            ->whereRaw('aem.id IN (select MAX(id) FROM assign_employee_manufactures GROUP BY brand_id, manufactures_id)')
                            ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                            ->whereNotNull('aem.brand_employee_id')
                            ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.brand_employee_id', 'aem.brand_employee_name')

                        ;
                    }, 'aeb1', function ($join) {
                        $join->on('adm.brand_id', '=', 'aeb1.brand_id')
                            ->on('adm.manufactures_id', '=', 'aeb1.manufactures_id')
                            ->on('adm.brand_department_id', '=', 'aeb1.department_in_charge_id')
                        ;
                    })
                    ->leftJoinSub(function ($q) {
                        $q->from('assign_employee_ballots')
                            ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                            ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
//                            ->whereRaw('aem.id IN (select MAX(id) FROM assign_employee_manufactures GROUP BY brand_id, manufactures_id)')
                            ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                            ->whereNotNull('aem.buy_employee_id')
                            ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.buy_employee_id', 'aem.buy_employee_name');
                    }, 'aeb2', function ($join) {
                        $join->on('adm.brand_id', '=', 'aeb2.brand_id')
                            ->on('adm.manufactures_id', '=', 'aeb2.manufactures_id')
                            ->on('adm.buy_department_id', '=', 'aeb2.department_in_charge_id')
                        ;
                    })

                    ->leftJoinSub(function ($q) {
                        $q->from('employees as e1')
                            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                            ->select('e1.id', 'ei.fullname', 'ei.telephone');
                    }, 'e1', function ($join) {
                        $join->on('aeb1.brand_employee_id', '=', 'e1.id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->from('employees as e2')
                            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e2.employee_info_id')
                            ->select('e2.id', 'ei.fullname', 'ei.telephone');
                    }, 'e2', function ($join) {
                        $join->on('aeb2.buy_employee_id', '=', 'e2.id');
                    })
                    ->where('adb.status', AssignDepartmentBallot::DA_DUYET)
                    ->select(['adm.brand_id', 'adbr.brand_name', 'adm.manufactures_id', 'adm.brand_department_id', 'adm.brand_department_name', 'adm.buy_department_id', 'adm.buy_department_name',
                        'e1.fullname as brand_employee_name',
                        'e1.telephone as brand_employee_telephone',
                        'e2.fullname as buy_employee_name',
                        'e2.telephone as buy_employee_telephone'
                    ])
                ;
                self::searchFilterChild($query, $request);
            }, 'adb')
                ->select('adb.*')->distinct()->get()->groupBy('manufactures_id');


            $assignBrandBallotBrands = $assignBrandBallotBrands->map(function ($item) {
                $groupBrand = $item->groupBy('brand_id')->map(function ($obj) {
                    return $obj->last();
                })->values();
                return $groupBrand;
            });


            $assignBrandBallotManufactures = $assignBrandBallotManufactures->map(function ($item) use ($assignBrandBallotBrands) {
                $item->brands = @$assignBrandBallotBrands[$item->manufactures_id] ?? [];
                return $item;
            });

            return $assignBrandBallotManufactures = $assignBrandBallotManufactures->filter(function ($item) {
                return count($item->brands);
            })->map(function ($item) {
                $item->qty_brand = count($item->brands);
                return $item;
            });

        }

    }

    public static function searchFilter($q, $request) {
        if($request->company_id) {
            $q->where('adb.company_id', $request->company_id);
        }

        if($request->department_id) {
            $department_id = $request->department_id;
//            $q->where('adb.department_id', $request->department_id);
            $q->where(function ($d) use ($department_id) {
                $d->where('adm.brand_department_id', $department_id)
                    ->orWhere('adm.buy_department_id',$department_id);
            });
        }

        if($request->brand_ids) {
            $q->whereIn('adbr.brand_id', $request->brand_ids);
        }

        if($request->manufacture_ids) {
            $q->whereIn('adm.manufactures_id', $request->manufacture_ids);
        }

        if($request->brand_department_id) {
            $q->where('adm.brand_department_id', $request->brand_department_id);
        }

        if($request->buy_department_id) {
            $q->where('adm.buy_department_id', $request->buy_department_id);
        }

        if($request->brand_employee_id || $request->buy_employee_id) {
            $q->leftJoinSub(function ($q) {
                $q->from('assign_employee_ballots')
                    ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                    ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                    ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.brand_employee_id', 'aem.buy_employee_id');
            }, 'aeb1', function ($join) use ($request) {
                $join->on('adm.brand_id', '=', 'aeb1.brand_id')
                    ->on('adm.manufactures_id', '=', 'aeb1.manufactures_id')
                    ->on(function ($join) {
                        $join->on('adm.brand_department_id', '=', 'aeb1.department_in_charge_id')
                            ->orOn('adm.buy_department_id', '=', 'aeb1.department_in_charge_id');
                    })
                ;
            });

            if($request->brand_employee_id) {
                $q->where('aeb1.brand_employee_id', $request->brand_employee_id);
            }

            if($request->buy_employee_id) {
                $q->orWhere('aeb1.buy_employee_id', $request->buy_employee_id);
            }

        }

    }

    public static function searchFilterChild($q, $request) {
        if($request->manufacture_ids) {
            $q->whereIn('adm.manufactures_id', $request->manufacture_ids);
        }

        if($request->brand_department_id) {
            $q->where('adm.brand_department_id', $request->brand_department_id);
        }

        if($request->buy_department_id) {
            $q->where('adm.buy_department_id', $request->buy_department_id);
        }

        if($request->brand_employee_id) {
            $q->where('aeb1.brand_employee_id', $request->brand_employee_id);
        }

        if($request->buy_employee_id) {
            $q->where('aeb2.buy_employee_id', $request->buy_employee_id);
        }
    }

    public function getHistoryAssignBrandManufacture($request) {
        $query = AssignHistory::query()->where(['brand_id' => $request->brand_id, 'manufactures_id' => $request->manufacture_id])
            ->with(['brandDepartment', 'buyDepartment', 'brandEmployee.info', 'buyEmployee.info'])
            ->select('*')
            ->orderBy('id');

        return $query;
    }

    public function getTablePrint($data, $type)
    {
        $rows = '';
        $title = '';
        if ($type == 'brand') {
            foreach ($data->data as $index => $item) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="5"><b>'. str_replace('&', ' &amp; ', $item->brand_name ) .' ('.count($item->manufactures).' hãng)</b></td>';
                $rows .= '</tr>';
                foreach ($item->manufactures as $mIndex => $manufacture) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'.($mIndex + 1) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $manufacture->manufactures_name ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $manufacture->brand_department_name ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $manufacture->brand_employee_name ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $manufacture->buy_department_name ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $manufacture->buy_employee_name ) .'</td>';
                    $rows .= '</tr>';
                }
            }
            $title = 'Thương hiệu/Hãng sản xuất';
        } else {
            foreach ($data->data as $index => $item) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="5"><b>'. str_replace('&', ' &amp; ', $item->manufactures_name ) .' ('.count($item->brands).' hãng)</b></td>';
                $rows .= '</tr>';
                foreach ($item->brands as $bIndex => $brand) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'.($bIndex + 1) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $brand->brand_name ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $brand->brand_department_name ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. (isset($brand->brand_employee_name) ? str_replace('&', ' &amp; ', $brand->brand_employee_name ) .'-'.str_replace('&', ' &amp; ', $brand->brand_employee_telephone ) : '') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $brand->buy_department_name ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. (isset($brand->buy_employee_name) ? str_replace('&', ' &amp; ', $brand->buy_employee_name ) .'-'.str_replace('&', ' &amp; ', $brand->buy_employee_telephone ) : '') .'</td>';
                    $rows .= '</tr>';
                }
            }
            $title = 'Hãng/Thương hiệu';
        }


        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 190px"><b>'.$title.'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 190px"><b>Phòng đại diện hãng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Đại diện hãng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 190px"><b>Phòng mua</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Người mua</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
