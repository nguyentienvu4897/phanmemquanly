<?php

namespace App\Services\Warehouse;

use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowIndexReportService
{
    public function getTable($request)
    {
        $data = $this->getData($request);
        $table = '';
        $count_data = $data->count();
        $count_employees = $data->sum(function ($item) {
            return count($item['employees']);
        });

        $count_products = 0;

        $total_products = $data->sum('count_products');

        $table = $table . '<tr>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black"></td>';
        $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">Tổng cộng</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">'.($total_products).'</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '</tr>';

        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item['department_name'] ) . '</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">'.($item->count_products).'</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '</tr>';


            if(@$item['employees'] && count($item['employees']) > 0) {
                foreach ($item['employees'] as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black; font-weight: bold;">' . str_replace('&', ' &amp; ', $employee->name ) . '</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">'.($employee->count_products).'</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '</tr>';

                    if(@$employee->allproducts && count($employee->allproducts) > 0) {
                        foreach ($employee->allproducts as $idx => $product) {
                            $table = $table . '<tr>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i + 1).'.'.($idx+1). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ', $product['product_name']). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ', $product['model_name']). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ', $product['code']). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .$product['base_unit_name']. '</td>';
                            $table = $table . '<td style="text-align: center;  border: 1px solid black">'.($product['remain_qty']).'</td>';
                            $table = $table . '<td style="text-align: center;  border: 1px solid black">'.Carbon::parse($product['borrow_date'])->format('d/m/Y').'</td>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">'.Carbon::parse($product['return_date'])->format('d/m/Y').'</td>';
                            $table = $table . '<td style="text-align: center;  border: 1px solid black">'.$product['warehouse_code'].'</td>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">'.$product['product_export_request_code'].'</td>';
                            $table = $table . '<td style="text-align: center;  border: 1px solid black">'.$this->getStatus($product['status']).'</td>';
                            $table = $table . '</tr>';
                            $count_products += 1;
                        }
                    }
                }
            }

        }

        $r = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px;"><b>Hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>ĐVT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Số lượng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Ngày mượn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Ngày hẹn trả</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Kho</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Phiếu YCXH</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $table .
            '</tbody>
        </table>';

        $count = $count_employees + $count_data + $count_products;
        return [$r, $count];
    }

    public function getTable4Print($request)
    {
        $data = $this->getData($request);
        $table = '';

        $total_products = $data->sum('count_products');

        $table = $table . '<tr>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black"></td>';
        $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">Tổng cộng</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">'.number_format($total_products).'</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
        $table = $table . '</tr>';

        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item['department_name'] ) . '</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">'.number_format($item->count_products).'</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '</tr>';


            if(@$item['employees'] && count($item['employees']) > 0) {
                foreach ($item['employees'] as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black; font-weight: bold;">' . str_replace('&', ' &amp; ', $employee->name ) . '</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">'.number_format($employee->count_products).'</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
                    $table = $table . '</tr>';

                    if(@$employee->allproducts && count($employee->allproducts) > 0) {
                        foreach ($employee->allproducts as $idx => $product) {
                            $table = $table . '<tr>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i + 1).'.'.($idx+1). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black; white-space: pre-wrap">' .str_replace('&', ' &amp; ',($product['product_name'])). '<br>'
                                .'<span style="font-weight: bold">Mã hàng: </span>'.str_replace('&', ' &amp; ',($product['code'])).
                                '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .$product['base_unit_name']. '</td>';
                            $table = $table . '<td style="text-align: center;  border: 1px solid black">'.number_format($product['remain_qty']).'</td>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">'.Carbon::parse($product['borrow_date'])->format('d/m/Y').'</td>';
                            $table = $table . '<td style="text-align: center;  border: 1px solid black">'.Carbon::parse($product['return_date'])->format('d/m/Y').'</td>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">'.$product['warehouse_code'].'</td>';
                            $table = $table . '<td style="text-align: center;  border: 1px solid black">'.$product['product_export_request_code'].'</td>';
                            $table = $table . '<td style="text-align: center;  border: 1px solid black">'.$this->getStatus($product['status']).'</td>';
                            $table = $table . '</tr>';

                        }
                    }
                }
            }

        }

        $r = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; "><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>ĐVT</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Số lượng</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Ngày mượn</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Ngày hẹn trả</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Kho</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Phiếu YCXH</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $table .
            '</tbody>
        </table>';

        return $r;
    }

    public function getData($request) {
        $now = Carbon::now()->format('Y-m-d');
        $config = Config::getConfig();

        $result = ProductExportRequest::from('product_export_requests as per')
            ->join('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->join('warehouses as w', 'wer.warehouse_id', '=', 'w.id')
            ->where('per.type', ProductExportRequest::XUAT_MUON)
            ->where('per.borrow_status', ProductExportRequest::DA_MUON)
            ->select([
                'per.id', 'per.code', 'w.code as warehouse_code', 'w.name as warehouse_name',
                'per.return_date', 'per.borrow_date', 'per.created_by',
                DB::raw('(CASE
                WHEN date(per.return_date) > "'.$now.'" THEN 1
                WHEN date(per.return_date) < "'.$now.'" THEN 2
                ELSE 3 END)
                as status'),
            ])
            ->with([
                'products' => function($q) {
                    $q->whereRaw('base_exported_qty > borrow_returned_qty')->select(['*', DB::raw('base_exported_qty - borrow_returned_qty as remain_qty')]);
                },
                'employee_create' => withInfo(true)
            ]);

        if ($request->type == 'expiring') {
            $result = $result->where('per.return_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day))
                ->where('per.created_by', auth()->user()->id);
        } else if ($request->type == 'accounting_expiring') {
            $result = $result->where('per.return_date', '<=', addDays(Carbon::now()->startOfDay(), $config->warning_day));
        } else if ($request->type == 'accounting_expired') {
            $result = $result->where('per.return_date', '<', Carbon::now()->startOfDay());
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('wer.warehouse_id', $request->warehouse);
        }

        if (!empty($request->department)) {
            $result = $result->whereIn('per.created_by', Department::getMembers($request->department));
        }

        if (!empty($request->employee)) {
            $result = $result->where('per.created_by', $request->employee);
        }

        if (!empty($request->product_name)) {
            $ids = ProductExportRequestDetail::where('product_name', 'like', '%'.$request->product_name.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('per.id', $ids);
        }

        if (!empty($request->product_code)) {
            $ids = ProductExportRequestDetail::where('code', 'like', '%'.$request->product_code.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('per.id', $ids);
        }

        if (!empty($request->model)) {
            $ids = ProductExportRequestDetail::where('model_name', 'like', '%'.$request->model.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('per.id', $ids);
        }

        if (!empty($request->brand)) {
            $ids = ProductExportRequestDetail::where('brand_id', $request->brand)->pluck('parent_id')->toArray();
            $result = $result->whereIn('per.id', $ids);
        }

        if (!empty($request->status)) {
            if($request->status == 1) {
                $result = $result->where('per.return_date', '>', $now);
            } elseif ($request->status == 2) {
                $result = $result->where('per.return_date', '<', $now);
            } elseif ($request->status == 3) {
                $result = $result->where('per.return_date', '=', $now);
            }
        }

        $result = $result->orderBy('per.created_at', 'ASC');

        $data = $result->get();
//        $departments = [];
        $departments = collect();
        foreach ($data as $item) {
//            $department = [
//                'department_id' => $item->employee_create->info->department->id,
//                'department_name' => $item->employee_create->info->department->name,
//                'employees' => collect()
//            ];

            $department = collect((object)[
                'department_id' => $item->employee_create->info->department->id,
                'department_name' => $item->employee_create->info->department->name,
                'borrow_date' => $item->borrow_date,
                'return_date' => $item->return_date,
                'product_export_request_code' => $item->code,
                'warehouse_code' => $item->warehouse_code,
                // 'status' => $item->status,
                'employees' => collect()
            ]);

            if (!isset($departments[$item->employee_create->info->department->id])) {
                $departments[$item->employee_create->info->department->id] = $department;
            }

            $products = $item->products->map(function($product) use ($item){
                $product->product_export_request_code = $item->code;
                $product->borrow_date = $item->borrow_date;
                $product->return_date = $item->return_date;
                $product->warehouse_code = $item->warehouse_code;
                $product->status = $item->status;
                return $product;
            });

//            $productsAll = [];
//            $productsAll = array_merge($productsAll, $products->toArray());

            $employee = collect([
                'id' => $item->employee_create->id,
                'name' => $item->employee_create->info->fullname,
                'products' => $products,
            ]) ;

            if (!isset($departments[$item->employee_create->info->department->id])) {
                $departments[$item->employee_create->info->department->id] = $department;
            }

//            $departments[$item->employee_create->info->department->id]['employees'][$item->employee_create->id] = [];
//            array_push($departments[$item->employee_create->info->department->id]['employees'][$item->employee_create->id], $employee);
//            array_push($departments[$item->employee_create->info->department->id]['employees'], $employee);
            $departments[$item->employee_create->info->department->id]['employees']->push($employee);
//            foreach ($departments[$item->employee_create->info->department->id]['employees'] as $empl) {
////                dd($empl['id']);
//                if(($empl['id'] != $item->employee_create->id) ) {
//                    array_push($departments[$item->employee_create->info->department->id]['employees'], $employee);
//                }
//            }
        }


        $departments = $departments->map(function ($department) {

            $department['employees'] = $department['employees']->groupBy('id')->map(function ($em) {

                $allproducts = collect();

                $em->map(function ($e) use ($allproducts){
                    $allproducts->push($e['products']);
                    return $e;
                });

                $em->allproducts = $allproducts->flatten();
                $em->id = $em[0]['id'];
                $em->name = $em[0]['name'];
                $em->count_products = $em->allproducts->sum('remain_qty');
                return $em;
            })->values();

            $department->count_products = $department['employees']->sum('count_products');
            return $department;

        });


        return $departments->values();

//        $dataCollect = $result->getCollection()->map(function ($item) {
//            if (Carbon::parse($item->return_date)->isFuture()) {
//                $item->status = 1;
//            } elseif (Carbon::parse($item->return_date)->isPast()) {
//                $item->status = 2;
//            } elseif (Carbon::now()->format('Y-m-d') == $item->return_date) {
//                $item->status = 3;
//            }
//            return $item;
//
//        });
//        $result->setCollection($dataCollect);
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
