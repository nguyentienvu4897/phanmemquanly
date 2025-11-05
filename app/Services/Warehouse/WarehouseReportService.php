<?php

namespace App\Services\Warehouse;

use App\Model\Order\InlandOrderRequest;
use App\Model\Order\InlandOrderRequest2;
use App\Model\Order\InlandOrderRequestProductDetail;
use App\Model\Order\InlandOrderRequestProductDetail2;
use App\Model\Order\InlandOrderSummary2;
use App\Model\Order\InlandOrderSummaryProduct2;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\OrderSummary2;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Product\ProductSupplier;
use App\Model\Warehouse\BeginningAccountingStock;
use App\Model\Warehouse\BeginningStock;
use App\Model\Warehouse\InventoryExportDetailAccWarehouse;
use App\Model\Warehouse\InventoryImportDetailAccWarehouse;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\ProductExportDetailAccounting;
use App\Model\Warehouse\ProductImportDetailAccounting;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseImportLot;
use App\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\ParameterBag;

class WarehouseReportService
{
    public static function getAccountingStockCardTable($data, $request)
    {
        $parent = $data['product'];

        $row_details = '';

        $import_value = 0;
        $export_value = 0;

        $unit_request_id = $request->product_unit_id;

        if($unit_request_id) {
            $unit = $parent->units->first(function ($val, $k) use ($unit_request_id){
                return $val->unit_id == $unit_request_id;
            });

            $unit_coefficient = $unit->unit_coefficient ?? 1;

        } else {
            $unit = $parent->units[0];
            $unit_coefficient = $unit->unit_coefficient ?? 1;
        }


        foreach ($data['details'] as $index => $item) {

            $license = $item->license_code;
            if($item->objectable_type == BeginningAccountingStock::class) {
                $license = "NHAP_TON_DAU_" . $item->objectable_id;
            }


            $target_name = ($item->target_code && $item->target_fullname) ? ($item->target_code . ' - ' . $item->target_fullname) : '';
            $is_import = false;
            $is_export = false;
            if(in_array($item->objectable_type, [ProductImportDetailAccounting::class, BeginningAccountingStock::class, InventoryImportDetailAccWarehouse::class])) {
                $is_import = true;
            }

            if(in_array($item->objectable_type, [ProductExportDetailAccounting::class, InventoryExportDetailAccWarehouse::class])) {
                $is_export = true;
            }

            $display_import_qty = '';
            $display_export_qty = '';
            $display_import_value = 0;
            $display_export_value = 0;
            if($is_import) {
                $display_import_qty = abs($item->change) / $unit_coefficient;
                $display_import_value = abs($item->change) * $item->price;

            }
            $import_value += $display_import_value;
            if($is_export) {
                $display_export_qty = abs($item->change) / $unit_coefficient;
                $display_export_value = abs($item->change) * $item->price;
            }
            $export_value += $display_export_value;

            if($item->objectable_type == BeginningAccountingStock::class) {
                $requester = '';
            } else {
                $requester = $item->requester_name . ' - ' . $item->department_code;
            }


            $row_details .= '<tr>';
            $row_details .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . ($index + 1) . '</td>';
            $row_details .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . (Carbon::parse($item->created_at)->format('d/m/Y')) . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . ($license ?? '') . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . str_replace('&',
                    ' &amp; ', $target_name) . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . str_replace('&',
                    ' &amp; ', $item->license_note)  . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . (number_format($item->price * $unit_coefficient)) . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . ($display_import_qty ? number_format($display_import_qty) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . ($display_import_value ? number_format($display_import_value) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . ($display_export_qty ? number_format(abs($display_export_qty)) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . ($display_export_value ? number_format($display_export_value) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . (number_format($item->qty_after / $unit_coefficient)) . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . (number_format($item->value_after)) . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . $requester . '</td>';

            $row_details .= '</tr>';
        }

        $sum = '';
        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Đơn vị tính</td>';
        $sum .= '<td style="border:1px solid black" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '</tr>';
        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Tồn đầu kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold">' . (number_format($parent['qty_before'] / $unit_coefficient)) . '</td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold">' . (number_format($parent['value_before'])) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';


        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Nhập trong kỳ</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['import_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . number_format($import_value) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Xuất trong kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['export_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . number_format($export_value) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Tồn cuối kỳ</td>';
        $sum .= '<td style="border:1px solid black; font-weight: bold" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['qty_after'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format($parent['value_after'])) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Đơn giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Nhập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Tồn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>NVKD</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Số lượng</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Thành tiền</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Số lượng</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Thành tiền</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Số lượng</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Thành tiền</td>
                </tr>
            </thead>
            <tbody>'
            . $row_details . $sum.
            '</tbody>
        </table>';

        return $result;
    }

    public static function getAccountingStockCardTableForExcel($data, $request)
    {
        $parent = $data['product'];

        $row_details = '';

        $import_value = 0;
        $export_value = 0;

        $unit_request_id = $request->product_unit_id;

        if($unit_request_id) {
            $unit = $parent->units->first(function ($val, $k) use ($unit_request_id){
                return $val->unit_id == $unit_request_id;
            });

            $unit_coefficient = $unit->unit_coefficient ?? 1;

        } else {
            $unit = $parent->units[0];
            $unit_coefficient = $unit->unit_coefficient ?? 1;
        }


        foreach ($data['details'] as $index => $item) {

            $license = $item->license_code;
            if($item->objectable_type == BeginningAccountingStock::class) {
                $license = "NHAP_TON_DAU_" . $item->objectable_id;
            }


            $target_name = ($item->target_code && $item->target_fullname) ? ($item->target_code . ' - ' . $item->target_fullname) : '';
            $is_import = false;
            $is_export = false;
            if(in_array($item->objectable_type, [ProductImportDetailAccounting::class, BeginningAccountingStock::class, InventoryImportDetailAccWarehouse::class])) {
                $is_import = true;
            }

            if(in_array($item->objectable_type, [ProductExportDetailAccounting::class, InventoryExportDetailAccWarehouse::class])) {
                $is_export = true;
            }

            $display_import_qty = '';
            $display_export_qty = '';
            $display_import_value = 0;
            $display_export_value = 0;
            if($is_import) {
                $display_import_qty = abs($item->change) / $unit_coefficient;
                $display_import_value = abs($item->change) * $item->price;

            }
            $import_value += $display_import_value;
            if($is_export) {
                $display_export_qty = abs($item->change) / $unit_coefficient;
                $display_export_value = abs($item->change) * $item->price;
            }
            $export_value += $display_export_value;

            if($item->objectable_type == BeginningAccountingStock::class) {
                $requester = '';
            } else {
                $requester = $item->requester_name . ' - ' . $item->department_code;
            }


            $row_details .= '<tr>';
            $row_details .= '<td style="border:1px solid black; font-weight: bold; text-align: center" >' . ($index + 1) . '</td>';
            $row_details .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . (Carbon::parse($item->created_at)->format('d/m/Y')) . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . ($license ?? '') . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . str_replace('&',
                    ' &amp; ', $target_name) . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . str_replace('&',
                    ' &amp; ', $item->license_note)  . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . round(($item->price * $unit_coefficient)) . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . round($display_import_qty ? ($display_import_qty) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . round($display_import_value ? ($display_import_value) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . round($display_export_qty ? (abs($display_export_qty)) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . round($display_export_value ? ($display_export_value) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . round(($item->qty_after / $unit_coefficient)) . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . round(($item->value_after)) . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . $requester . '</td>';

            $row_details .= '</tr>';
        }

        $unit = $parent->units->first(function ($val, $k) use ($unit_request_id){
            return $val->unit_id == $unit_request_id;
        });

        $unitName = $unit->name;
        $sum = '';
        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Đơn vị tính</td>';
        $sum .= '<td style="border:1px solid black; text-align: right" colspan="1">'.$unitName.'</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '</tr>';
        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Tồn đầu kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold">' . round(($parent['qty_before'] / $unit_coefficient)) . '</td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold">' . round(($parent['value_before'])) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';


        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Nhập trong kỳ</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . round((abs($parent['import_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . round($import_value) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Xuất trong kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . round((abs($parent['export_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . round($export_value) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Tồn cuối kỳ</td>';
        $sum .= '<td style="border:1px solid black; font-weight: bold" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . round((abs($parent['qty_after'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . round(($parent['value_after'])) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 35px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Đơn giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Nhập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Tồn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>NVKD</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Số lượng</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Thành tiền</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Số lượng</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Thành tiền</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Số lượng</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Thành tiền</td>
                </tr>
            </thead>
            <tbody>'
             . $sum.  $row_details .
            '</tbody>
        </table>';

        return $result;
    }

    public static function printWarehouseReport($data, $filter)
    {
        $result['CHI_TIET'] = self::getTableWarehouseReport($data);
        $result['TINH_DEN_NGAY'] = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $result['TEN_HANG'] = $filter['product_name'];
        $result['MA_HANG'] = $filter['product_code'];
        $result['MODEL'] = $filter['model'];
        $result['KHO'] = implode(', ', $filter['warehouses']);
        $result['THUONG_HIEU'] = implode(', ', $filter['brands']);
        $result['NHOM_HANG'] = $filter['group'];
        $result['NHA_CC'] = $filter['supplier'];
        $result['LOAI_HANG'] = $filter['product_type'];
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        return $result;
    }

    private static function getTableWarehouseReport($data)
    {
        $rows = '';
        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($product->product_name) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($product->product_code) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($product->model) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($product->brand) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($product->units[0]->name) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center">' . formatCurrency($product->total_qty) . '</td>';
            $rows .= '</tr>';
        }
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Thương hiệu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Đơn vị</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Tồn cuối</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function printInventoryByLocationReport($data, $filter)
    {
        $result['CHI_TIET'] = self::getTableInventoryByLocationReport($data);
        $result['TEN_HANG'] = $filter['product_name'];
        $result['MA_HANG'] = $filter['product_code'];
        $result['MODEL'] = $filter['model'];
        $result['KHO'] = implode(', ', $filter['warehouses']);
        $result['THUONG_HIEU'] = implode(', ', $filter['brands']);
        $result['HANG_SX'] = implode(', ', $filter['manufactures']);
        $result['NHOM_HANG'] = implode(', ', $filter['groups']);
        $result['NHA_CC'] = implode(', ', $filter['suppliers']);
        $result['LOAI_HANG'] = implode(', ', $filter['product_types']);
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        return $result;
    }

    private static function getTableInventoryByLocationReport($data)
    {
        $rows = '';
        $dataGroupBy = $data->groupBy('product_id');

        $dataMap = $dataGroupBy->map(function ($items) {
            $rowSpan = 0;

            foreach ($items as $item) {
                $rowSpan += count($item->details);
            }

            return [
                'id' => $items->pluck('id')->toArray(),
                'product_name' => $items->first()->product->name,
                'product_model' => $items->first()->product->model_name,
                'product_code' => $items->first()->product->code,
                'product_unit' => $items->first()->product->unit_name,
                'rowspan' => $rowSpan,
                'positions' => $items->map(function ($item) {
                    $item->position->rowspan = count($item->details);
                    return [
                        $item->position->toArray()
                    ];
                })->flatten(1)->all(),
                'details' => $items->map(function ($item) {
                    return [
                        $item->position->id => $item->details
                    ];
                })->flatten()->all()
            ];
        })->values()->all();

        foreach($dataMap as $index => $record) {
            if(count($record['positions']) == 1) {
                if(count($record['details'] ) == 1) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
                    $rows .= '<td style="border:1px solid black" >' . $record['product_name'] . '</td>';
                    $rows .= '<td style="border:1px solid black" >' . $record['product_model'] . '</td>';
                    $rows .= '<td style="border:1px solid black" >' . $record['product_code'] . '</td>';
                    $rows .= '<td style="border:1px solid black" >' . $record['product_unit'] . '</td>';

                    foreach($record['positions'] as $position) {
                        $rows .= '<td style="border:1px solid black" >' . $position['warehouse']['code'] . '</td>';
                        $rows .= '<td style="border:1px solid black" >' . $position['code'] . '</td>';
                        foreach($record['details'] as $detail) {
                            if($detail['position_id'] == $position['id']) {
                                $rows .= '<td style="border:1px solid black" >' . $detail['lot']['lot_number'] . '</td>';
                                $rows .= '<td style="border:1px solid black; text-align: center" >' . number_format($detail['qty']) . '</td>';
                            }
                        }
                    }
                    $rows .= '</tr>';
                }else {
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black;  text-align: center" rowspan="'.$record['rowspan'].'">' . ($index + 1) . '</td>';
                    $rows .= '<td style="border:1px solid black;  text-align: center" rowspan="'.$record['rowspan'].'">' .$record['product_name']. '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: center" rowspan="'.$record['rowspan'].'">' .$record['product_model']. '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: center" rowspan="'.$record['rowspan'].'">' .$record['product_code']. '</td>';
                    $rows .= '<td style="border:1px solid black;  text-align: center" rowspan="'.$record['rowspan'].'">' .$record['product_unit']. '</td>';
                    foreach($record['positions'] as $position) {
                        $rows .= '<td style="border:1px solid black" rowspan="'.$record['rowspan'].'">' . $position['warehouse']['code'] . '</td>';
                        $rows .= '<td style="border:1px solid black" rowspan="'.$record['rowspan'].'">' . $position['code'] . '</td>';
                        $detailShift = array_shift($record['details']);
                        $rows .= '<td style="border:1px solid black" >' . $detailShift['lot']['lot_number'] . '</td>';
                        $rows .= '<td style="border:1px solid black; text-align: center" >' . number_format($detailShift['qty']) . '</td>';
                        $rows .= '</tr>';
                        foreach($record['details'] as $detail) {
                            if($detail['position_id'] == $position['id']) {
                                $rows .= '<tr>';
                                $rows .= '<td style="border:1px solid black" >' . $detail['lot']['lot_number'] . '</td>';
                                $rows .= '<td style="border:1px solid black; text-align: center" >' . number_format($detail['qty']) . '</td>';
                                $rows .= '</tr>';
                            }
                        }
                    }

                }
            } else {
                $rows .= '<tr>';
                $rows .= '<td style="border:1px solid black; text-align: center" rowspan="'.$record['rowspan'].'">' . ($index + 1) . '</td>';
                $rows .= '<td style="border:1px solid black;  text-align: center" rowspan="'.$record['rowspan'].'">' .$record['product_name']. '</td>';
                $rows .= '<td style="border:1px solid black;  text-align: center" rowspan="'.$record['rowspan'].'">' .$record['product_model']. '</td>';
                $rows .= '<td style="border:1px solid black;text-align: center" rowspan="'.$record['rowspan'].'">' .$record['product_code']. '</td>';
                $rows .= '<td style="border:1px solid black;  text-align: center" rowspan="'.$record['rowspan'].'">' .$record['product_unit']. '</td>';

                $positionShift = array_shift($record['positions']);
                $rows .= '<td style="border:1px solid black;text-align: center" rowspan="'.$positionShift['rowspan'].'">' .$positionShift['warehouse']['code']. '</td>';
                $rows .= '<td style="border:1px solid black; text-align: center" rowspan="'.$positionShift['rowspan'].'">' .$positionShift['code']. '</td>';

                $detailShift = array_shift($record['details']);
                $rows .= '<td style="border:1px solid black;  text-align: center">' .$detailShift['lot']['lot_number']. '</td>';
                $rows .= '<td style="border:1px solid black; text-align: center">' .number_format($detailShift['qty']). '</td>';
                $rows .= '</tr>';

                foreach($record['details'] as $detail) {
                    if($detail['position_id'] == $positionShift['id']) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border:1px solid black;  text-align: center">' .$detail['lot']['lot_number']. '</td>';
                        $rows .= '<td style="border:1px solid black; text-align: center">' .number_format($detail['qty']). '</td>';
                        $rows .= '</tr>';
                    }
                }

                foreach($record['positions'] as $position) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black;  text-align: center" rowspan="'.$position['rowspan'].'">' .$position['warehouse']['code']. '</td>';
                    $rows .= '<td style="border:1px solid black;  text-align: center" rowspan="'.$position['rowspan'].'">' .$position['code']. '</td>';
                    $array = [];

                    foreach ($record['details'] as $detail) {
                        if ($detail['position_id'] == $position['id']) {
                            $array[] = $detail;
                        }
                    }

                    $detailShift = array_shift($array);
                    $rows .= '<td style="border:1px solid black;  text-align: center">' .$detailShift['lot']['lot_number']. '</td>';
                    $rows .= '<td style="border:1px solid black;  text-align: center">' .number_format($detailShift['qty']). '</td>';

                    $rows .= '</tr>';

                    foreach($array as $detail) {
                        if($detail['position_id'] == $position['id']) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border:1px solid black;  text-align: center">' .$detail['lot']['lot_number']. '</td>';
                            $rows .= '<td style="border:1px solid black;  text-align: center">' .number_format($detail['qty']). '</td>';
                            $rows .= '</tr>';
                        }
                    }
                }

            }
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; "><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Đơn vị tính</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Kho</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Vị trí</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Lô</b></td>
                    <td style="text-align: center; border: 1px solid black; "><b>Số lượng tồn trên số</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function printMultiWarehouseReport($data, $filter) {
        $result['CHI_TIET'] = self::getTableMultiWarehouseReport($data,$filter);

        $result['TINH_DEN_NGAY'] = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $result['TEN_HANG'] = $filter['product_name'];
        $result['MA_HANG'] = $filter['product_code'];
        $result['MODEL'] = $filter['model'];
        $result['KHO'] = implode(', ', $filter['warehouse_names']);
        $result['NHOM_HANG'] = implode(', ', $filter['groups']);
        $result['LOAI_HANG'] = implode(', ', $filter['product_types']);
        $result['THUONG_HIEU'] = implode(', ', $filter['brands']);

        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        return $result;
    }

    public static function printStockCardDetailReport($data, $filter) {
        $warehouses = Warehouse::find($filter['warehouse_id']);
        $result['CHI_TIET'] = self::getStockCardDetailReport($data, $filter);
        $result['TO_DATE'] = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $result['WARESHOUSE'] = $warehouses->code . ' - '. $warehouses->name;
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        return $result;
    }

    public static function getStockCardDetailReport($data, $filter)
    {
        $columns = [
            'product_name' => 'Tên Hàng',
            'product_code' => 'Mã Hàng',
            'model' => 'Model',
            'brand' => 'Thương hiệu',
            'unit' => 'ĐVT',
            'total_stock_qty' => 'SL Tồn',
        ];
        $rows = '';

        foreach ($data as $index => $product) {
            $rowspan = count($product->companies) + 1;
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
            foreach ($filter['columns'] as $name) {
                if ($name == 'unit') {
                    $units = $product->units[0]->name;
                    if ($product->units[0]->unit_coefficient != 1) {
                        $units .= ' (x' . $product->units[0]->unit_coefficient . ')';
                    }
                    $rows .= '<td style="border:1px solid black" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp; ', $units) . '</td>';
                } else {
                    $rows .= '<td style="border:1px solid black" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp; ', $product[$name]) . '</td>';
                }
            }
            if ($filter['template_id'] == 1) {
                $rows .= '<td colspan="5" style="border: none; padding: 0 !important;"></td>';
            }
            $rows .= '</tr>';
            if ($filter['template_id'] == 1) {
                foreach ($product->companies as $c) {
                    $rows .= '<tr>';
                    if ($c['code']) {
                        $rows .= '<td style="border:1px solid black" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['code']) . '</td>';
                    }
                    if ($c['position_code']) {
                        $rows .= '<td style="border:1px solid black" rowspan="' . $c['rowpans_position'] . '">' . str_replace('&', ' &amp; ', $c['position_code']) . '</td>';
                    }

                    $rows .= '<td style="border:1px solid black" rowspan="1">' . str_replace('&', ' &amp; ', $c['lot_code']) . '</td>';
                    $rows .= '<td style="border:1px solid black" rowspan="1">' . str_replace('&', ' &amp; ', $c['qty_after']) . '</td>';
                    if ($c['code']) {
                        $rows .= '<td style="border:1px solid black" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['qty_companies']) . '</td>';
                    }
                    $rows .= '</tr>';
                }
            }
        }
        $column_table = '';
        $detail = '';
        $detail_tr = '';
        if ($filter['template_id'] == 1) {
            $detail = '<td style="text-align: center; border: 1px solid black;" colspan="5"><b>Chi tiết</b></td>';
            $detail_tr = '<tr>
                <th style="text-align: center; border: 1px solid black;">Công ty</th>
                <th style="text-align: center; border: 1px solid black;">Lô</th>
                <th style="text-align: center; border: 1px solid black;">Vị trí</th>
                <th style="text-align: center; border: 1px solid black;">SL</th>
                <th style="text-align: center; border: 1px solid black;">Cộng</th>
            </tr>';
        }
        foreach ($filter['columns'] as $name) {
            $column_table .=  '<td rowspan="2" style="text-align: center; border: 1px solid black;"><b>' .  $columns[$name] . '</b></td>';
        }
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 120px"><b>STT</b></td>
                    ' . $column_table . $detail . '
                </tr>' . $detail_tr . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function getTableMultiWarehouseReport($data, $filter)
    {
        $warehouses = [];
        $titleWarehouse = '';
        foreach ($filter['warehouses'] as $w) {
            $warehouses[$w->id] = $w->code . " - " . $w->name;
            $titleWarehouse .= '<td style="text-align: center; border: 1px solid black; width: 120px"><b>'.$w->code . " - " . $w->name.'</b></td>';
        }

        $rows = '';

        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['product_code']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' .str_replace('&', ' &amp; ', $product['model']). '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['brand']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['units'][0]['name']) . '</td>';

            foreach ($warehouses as $id => $name) {
                $rows .= '<td style="text-align: center; border: 1px solid black; width: 120px"><b>'.($product['warehouse_'.$id] != 0 ? formatCurrency($product['warehouse_'.$id]) : '-').'</b></td>';
            }

            $rows .= '<td style="border:1px solid black; text-align: center">' . formatCurrency($product['total_qty']) . '</td>';

            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Thương hiệu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Đơn vị</b></td>
                    '.$titleWarehouse.'
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Tổng cộng</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function printAccountingWarehouseReport($data, $filter) {
        $result['CHI_TIET'] = self::getTableAccountingWarehouseReport($data,$filter);

        $result['TINH_DEN_NGAY'] = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $result['TEN_HANG'] = $filter['product_name'];
        $result['MA_HANG'] = $filter['product_code'];
        $result['MODEL'] = $filter['model'];
        $result['KHO'] = implode(', ', $filter['warehouses']);
        $result['THUONG_HIEU'] = implode(', ', $filter['brands']);
        $result['HANG_SX'] = implode(', ', $filter['manufactures']);
        $result['NHOM_HANG'] = implode(', ', $filter['groups']);
        $result['NHA_CC'] = implode(', ', $filter['suppliers']);
        $result['LOAI_HANG'] = implode(', ', $filter['product_types']);
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        return $result;
    }

    private static function getTableAccountingWarehouseReport($data)
    {
        $rows = '';
        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['product_name'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['product_code'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['model'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['brand'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['units'][0]['name'] . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . formatCurrency($product->total_qty) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . formatCurrency($product->value_after) . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Thương hiệu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Đơn vị</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Tồn cuối</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Dư cuối</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function printAccountingMultiWarehouseReport($data, $filter) {
        $result['CHI_TIET'] = self::getTableAccountingMultiWarehouseReport($data,$filter);

        $result['TINH_DEN_NGAY'] = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $result['TEN_HANG'] = $filter['product_name'];
        $result['MA_HANG'] = $filter['product_code'];
        $result['MODEL'] = $filter['model'];
        $result['KHO'] = implode(', ', $filter['warehouse_names']);
        $result['THUONG_HIEU'] = implode(', ', $filter['brands']);
        $result['HANG_SX'] = implode(', ', $filter['manufactures']);
        $result['NHOM_HANG'] = implode(', ', $filter['groups']);
        $result['NHA_CC'] = implode(', ', $filter['suppliers']);
        $result['LOAI_HANG'] = implode(', ', $filter['product_types']);
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        return $result;
    }

    private static function getTableAccountingMultiWarehouseReport($data, $filter)
    {
        $warehouses = [];
        $titleWarehouse = '';
        $titleWarehouse_2 = '';
        foreach ($filter['warehouses'] as $w) {
            $warehouses[$w->id] = $w->code . " - " . $w->name;
            $titleWarehouse .= '<td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>'.$w->code . " - " . $w->name.'</b></td>';
            $titleWarehouse_2 .= '<td style="vertical-align: center;text-align: center;">
                    <b>Số lượng</b>
                </td>
                <td style="vertical-align: center;text-align: center;">
                    <b>Giá trị</b>
                </td>';
        }

        for ($i = 0; $i < count($data); $i++) {
            $sum_qty = 0;
            $sum_value = 0;
            foreach($filter['warehouses'] as $w) {
                $sum_qty += $data[$i]['warehouse_'.$w->id];
                $sum_value += $data[$i]['warehouse_value_'.$w->id];
            }
            $data[$i]['total_qty'] = $sum_qty;
            $data[$i]['total_value'] = $sum_value;
        }


        $rows = '';
        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['product_name'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['product_code'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' .$product['model'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['brand'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['units'][0]['name'] . '</td>';

            foreach ($warehouses as $id => $name) {
                $rows .= '<td style="text-align: center; border: 1px solid black; width: 120px"><b>'.($product['warehouse_'.$id] != 0 ? formatCurrency($product['warehouse_'.$id]) : '-').'</b></td>';
                $rows .= '<td style="text-align: center; border: 1px solid black; width: 120px"><b>'.($product['warehouse_value_'.$id] != 0 ? formatCurrency($product['warehouse_value_'.$id]) : '-').'</b></td>';
            }

            $rows .= '<td style="border:1px solid black; text-align: center">' . formatCurrency($product['total_qty']) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center">' . formatCurrency($product['total_value']) . '</td>';

            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Thương hiệu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Đơn vị</b></td>
                    '.$titleWarehouse.'
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Tổng cộng</b></td>
                </tr>
                <tr>
                    '.$titleWarehouse_2.'
                    <td style="vertical-align: center;text-align: center;">
                    <b>Số lượng</b>
                </td>
                <td style="vertical-align: center;text-align: center;">
                    <b>Giá trị</b>
                </td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public function getDataArrivingReport($request, $data, $user) {
        if(get_class($request) != "Illuminate\Http\Request") {
            $request = new Request(json_decode(json_encode($request), true));
            $param = array_merge($request->all(), [
                'products' => $data->pluck('id')->toArray(),
                'products_collect' => $data,
                'warehouses' => $request->filter['warehouses'] ?? [],
            ]);
            $symfonyRequest = \Symfony\Component\HttpFoundation\Request::createFromGlobals();
            $symfonyRequest->query = new ParameterBag($param);
            $request = Request::createFromBase($symfonyRequest);
        } else {
            $request->request->add([
                'products' => $data->pluck('id')->toArray(),
                'products_collect' => $data,
                'warehouses' => $request->filter['warehouses'] ?? [],
            ]);
        }

        $otherEmployeeOrders = Product::getOtherEmployeeOrder($request)->keyBy('product_id');
        $inlandStockOrders = Product::getInlandStockOrder($request)->keyBy('product_id');
        $inlandEmployeeOrders = Product::getInlandEmployeeOrder($request)->keyBy('product_id');
        $stockOrders = Product::getStockOrder($request)->keyBy('product_id');
        $employeeOrders = Product::getEmployeeOrder($request)->keyBy('product_id');
        $stockProducts = collect(Product::stockOfProducts($request, $user))->keyBy('product_id');

        $data = $data->map(function ($item) use ($otherEmployeeOrders, $inlandStockOrders,
            $inlandEmployeeOrders, $stockOrders, $employeeOrders, $stockProducts) {
            $unit_coefficient = $item->units[0]->unit_coefficient ?? 1;

            if(in_array($item->id, $otherEmployeeOrders->pluck('product_id')->toArray())) {
                $item->display_other_employee_order = number_format($otherEmployeeOrders[$item->id]['other_employee_order'] / $unit_coefficient);
            }

            if(in_array($item->id, $inlandStockOrders->pluck('product_id')->toArray())) {
                $item->display_inland_stock_order = number_format($inlandStockOrders[$item->id]['inland_stock_order'] / $unit_coefficient);
            }

            if(in_array($item->id, $inlandEmployeeOrders->pluck('product_id')->toArray())) {
                $item->display_inland_employee_order = number_format($inlandEmployeeOrders[$item->id]['inland_employee_order'] / $unit_coefficient);
            }

            if(in_array($item->id, $stockOrders->pluck('product_id')->toArray())) {
                $item->display_stock_order = number_format($stockOrders[$item->id]['stock_order'] / $unit_coefficient);
            }

            if(in_array($item->id, $employeeOrders->pluck('product_id')->toArray())) {
                $item->display_employee_order = number_format($employeeOrders[$item->id]['employee_order'] / $unit_coefficient);
            }

            if(in_array($item->id, $stockProducts->pluck('product_id')->toArray())) {
                $item->display_in_stock = number_format($stockProducts[$item->id]['in_stock'] / $unit_coefficient);
                $item->display_prepick_qty = number_format(($stockProducts[$item->id]['in_warehouse'] - $stockProducts[$item->id]['in_stock']) / $unit_coefficient);
            }
            return $item;
        });

        return $data;
    }

    public static function printAccountingChangeSummaryReport($data, $summary)
    {
        $result['CHI_TIET'] = self::getTableAccountingChangeSummary($data, $summary);

        return $result;
    }

    public static function getTableAccountingChangeSummary($data, $summary)
    {
        $summaryQtyAfter = $summary->qty_before + $summary->import_qty + $summary->export_qty;
        $summaryValueAfter = $summary->value_before + $summary->import_value - $summary->export_value;

        $rows = '';
        $rows .= '<tr>';
        $rows .= '<td style="text-align: center; font-weight: bold" colspan="6" >Tổng cộng</td>';
        $rows .= '<td style="border:1px solid black; text-align: center; font-weight: bold" >' . number_format($summary->qty_before). '</td>';
        $rows .= '<td style="border:1px solid black; text-align: center; font-weight: bold" >' . formatCurrency($summary->value_before). '</td>';
        $rows .= '<td style="border:1px solid black; text-align: center; font-weight: bold" >' . number_format($summary->import_qty). '</td>';
        $rows .= '<td style="border:1px solid black; text-align: center; font-weight: bold" >' . formatCurrency($summary->import_value). '</td>';
        $rows .= '<td style="border:1px solid black; text-align: center; font-weight: bold" >' . abs(number_format($summary->export_qty)). '</td>';
        $rows .= '<td style="border:1px solid black; text-align: center; font-weight: bold" >' . (formatCurrency($summary->export_value)). '</td>';
        $rows .= '<td style="border:1px solid black; text-align: center; font-weight: bold" >' . (number_format($summaryQtyAfter)). '</td>';
        $rows .= '<td style="border:1px solid black; text-align: center; font-weight: bold" >' . (formatCurrency($summaryValueAfter)). '</td>';
        $rows .= '</tr>';

        foreach ($data as $index => $product) {
            $unit = $product->units[0];
            $coefficient = $unit ? $unit->unit_coefficient : 1;

            $display_qty_before = round($product->qty_before / $coefficient, 2);
            $display_import_qty = round($product->import_qty / $coefficient, 2);
            $display_export_qty = abs(round($product->export_qty / $coefficient, 2));
            $qty_after = $product->qty_before + $product->import_qty + $product->export_qty;
            $display_qty_after = (round($qty_after / $coefficient, 2));
            $value_after = $product->value_before + $product->import_value + $product->export_value;
            //

            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['product_name'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['product_code'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['model'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['brand'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['units'][0]['name'] . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . $display_qty_before. '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . formatCurrency($product->value_before) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . $display_import_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . formatCurrency($product->import_value) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . $display_export_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . formatCurrency($product->export_value) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . $display_qty_after . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . formatCurrency($value_after) . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black;"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Thương hiệu</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Đơn vị</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Tồn đầu</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Dư đầu</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Nhập trong kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Tiền nhập</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Xuất trong kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Tiền xuất</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Tồn cuối</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Dư cuối</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function getTableAccountingChangeSummary4Excel($data, $summary)
    {

        $summary = collect([(object)$summary])->first();

        $summaryQtyAfter = $summary->qty_before + $summary->import_qty + $summary->export_qty;
        $summaryValueAfter = $summary->value_before + $summary->import_value - $summary->export_value;

        $rows = '';
        $tr_total = '';
        $tr_total .= '<tr>';
        $tr_total .= '<td style="text-align: center; font-weight: bold" colspan="6" >Tổng cộng</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . ($summary->qty_before). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . ($summary->value_before). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . ($summary->import_qty). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . ($summary->import_value). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . abs(($summary->export_qty)). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . (($summary->export_value)). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . (($summaryQtyAfter)). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . (($summaryValueAfter)). '</td>';
        $tr_total .= '</tr>';

        foreach ($data as $index => $product) {
            $unit = $product->units[0];
            $coefficient = $unit ? $unit->unit_coefficient : 1;

            $display_qty_before = round($product->qty_before / $coefficient, 2);
            $display_import_qty = round($product->import_qty / $coefficient, 2);
            $display_export_qty = abs(round($product->export_qty / $coefficient, 2));
            $qty_after = $product->qty_before + $product->import_qty + $product->export_qty;
            $display_qty_after = (round($qty_after / $coefficient, 2));
            $value_after = $product->value_before + $product->import_value + $product->export_value;
            //

            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['model']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ',  $product['product_code']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['brand']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['units'][0]['name'] . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . $display_qty_before. '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . ($product->value_before) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . $display_import_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . ($product->import_value) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . $display_export_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . ($product->export_value) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . $display_qty_after . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . ($value_after) . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 350px"><b>Tên hàng hóa</b></td>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 350px"><b>Model</b></td>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 350px"><b>Mã hàng</b></td>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 350px"><b>Thương hiệu</b></td>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Đơn vị</b></td>
                    <td colspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Tồn đầu kỳ</b></td>
                    <td colspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Nhập trong kỳ</b></td>
                    <td colspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Xuất trong kỳ</b></td>
                    <td colspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Tồn cuối kỳ</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black;"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>Giá trị</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>Giá trị</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>Giá trị</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>Giá trị</b></td>
                </tr>' . $tr_total . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function getTableAccountingChangeSummary4BasicExcel($data, $summary)
    {

        $summary = collect([(object)$summary])->first();

        $summaryQtyAfter = $summary->qty_before + $summary->import_qty + $summary->export_qty;
        $summaryValueAfter = $summary->value_before + $summary->import_value - $summary->export_value;

        $rows = '';
        $tr_total = '';
        $tr_total .= '<tr>';
        $tr_total .= '<td style="text-align: center; font-weight: bold" colspan="4" >Tổng cộng</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . ($summary->qty_before). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . ($summary->value_before). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . ($summary->import_qty). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . ($summary->import_value). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . abs(($summary->export_qty)). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . (($summary->export_value)). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . (($summaryQtyAfter)). '</td>';
        $tr_total .= '<td style="border:1px solid black; text-align: right;vertical-align:center; font-weight: bold" >' . (($summaryValueAfter)). '</td>';
        $tr_total .= '</tr>';

        foreach ($data as $index => $product) {
            $unit = $product->units[0];
            $coefficient = $unit ? $unit->unit_coefficient : 1;

            $display_qty_before = round($product->qty_before / $coefficient, 2);
            $display_import_qty = round($product->import_qty / $coefficient, 2);
            $display_export_qty = abs(round($product->export_qty / $coefficient, 2));
            $qty_after = $product->qty_before + $product->import_qty + $product->export_qty;
            $display_qty_after = (round($qty_after / $coefficient, 2));
            $value_after = $product->value_before + $product->import_value + $product->export_value;
            //

            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ',  $product['product_code']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['units'][0]['name'] . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . $display_qty_before. '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . ($product->value_before) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . $display_import_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . ($product->import_value) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . $display_export_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . ($product->export_value) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . $display_qty_after . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right;vertical-align:center;" >' . ($value_after) . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 350px"><b>Tên hàng hóa</b></td>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 350px"><b>Mã hàng</b></td>
                    <td rowspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Đơn vị</b></td>
                    <td colspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Tồn đầu kỳ</b></td>
                    <td colspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Nhập trong kỳ</b></td>
                    <td colspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Xuất trong kỳ</b></td>
                    <td colspan="2" style="text-align: center; border: 1px solid black; width: 100px"><b>Tồn cuối kỳ</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black;"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>Giá trị</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>Giá trị</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>Giá trị</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>SL</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>Giá trị</b></td>
                </tr>' . $tr_total . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }



    public static function printChangeSummaryReport($data)
    {
        $result['CHI_TIET'] = self::getTableChangeSummary($data);

        return $result;
    }

    public static function getTableChangeSummary($data)
    {
        $rows = '';
        foreach ($data as $index => $product) {
            $unit = $product->units[0];
            $coefficient = $unit ? $unit->unit_coefficient : 1;

            $display_qty_before = round($product->qty_before / $coefficient, 2);
            $display_import_qty = round($product->import_qty / $coefficient, 2);
            $display_export_qty = abs(round($product->export_qty / $coefficient, 2));
            $qty_after = $product->qty_before + $product->import_qty + $product->export_qty;
            $display_qty_after = (round($qty_after / $coefficient, 2));

            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['product_name'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['product_code'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['model'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['brand'] . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['units'][0]['name'] . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . $display_qty_before. '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . $display_import_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . $display_export_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . $display_qty_after . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black;"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Thương hiệu</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Đơn vị</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Tồn đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Nhập trong kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Xuất trong kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black;"><b>Tồn cuối kỳ</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function getTableChangeSummary4Excel($data)
    {
        $rows = '';

        foreach ($data as $index => $product) {
            $unit = $product->units[0];
            $coefficient = $unit ? $unit->unit_coefficient : 1;

            $display_qty_before = round($product->qty_before / $coefficient, 2);
            $display_import_qty = round($product->import_qty / $coefficient, 2);
            $display_export_qty = abs(round($product->export_qty / $coefficient, 2));
            $qty_after = $product->qty_before + $product->import_qty + $product->export_qty;
            $display_qty_after = (round($qty_after / $coefficient, 2));
            //

            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['model']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ',  $product['product_code']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['brand']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['units'][0]['name'] . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . $display_qty_before. '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . $display_import_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . $display_export_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . $display_qty_after . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Thương hiệu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đơn vị</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Tồn đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Nhập trong kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Xuất trong kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Tồn cuối kỳ</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function getTableChangeSummary4BasicExcel($data)
    {
        $rows = '';

        foreach ($data as $index => $product) {
            $unit = $product->units[0];
            $coefficient = $unit ? $unit->unit_coefficient : 1;

            $display_qty_before = round($product->qty_before / $coefficient, 2);
            $display_import_qty = round($product->import_qty / $coefficient, 2);
            $display_export_qty = abs(round($product->export_qty / $coefficient, 2));
            $qty_after = $product->qty_before + $product->import_qty + $product->export_qty;
            $display_qty_after = (round($qty_after / $coefficient, 2));
            //

            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ',  $product['product_code']) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $product['units'][0]['name'] . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . $display_qty_before. '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . $display_import_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . $display_export_qty . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . $display_qty_after . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đơn vị</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Tồn đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Nhập trong kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Xuất trong kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Tồn cuối kỳ</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }


    public static function getStockCardTable1($data, $request)
    {
        $parent = $data['data'];
        $unit_request_id = $request->product_unit_id;

        $data = self::formatStockCardData($data);

        if(! $parent) return '';

        if($unit_request_id) {
            $unit = $parent->units->first(function ($val, $k) use ($unit_request_id){
                return $val->unit_id == $unit_request_id;
            });

            $unit_coefficient = $unit->unit_coefficient ?? 1;

        } else {
            $unit = $parent->units[0];
            $unit_coefficient = $unit->unit_coefficient ?? 1;
        }


        $row_details = '';
        foreach ($data['details'] as $item) {
            if ($item->warehouse_import_lot_detail_id) {
                $license = $item->import_lot_detail->lot->parent;
            } elseif ($item->warehouse_export_lot_detail_id) {
                $license = $item->export_lot_detail->lot->parent;
            } elseif ($item->position_transfer_detail_id) {
                $license = $item->position_transfer_detail->parent;
            } elseif ($item->warehouse_reimport_lot_detail_id) {
                $license = $item->warehouse_reimport_lot_detail->lot->parent;
            } elseif ($item->warehouse_reexport_lot_detail_id) {
                $license = $item->warehouse_reexport_lot_detail->lot->parent;
            } elseif ($item->inventory_export_detail_id) {
                $license = $item->inventory_export_detail->parent;
            } elseif ($item->inventory_import_detail_id) {
                $license = $item->inventory_import_detail->parent;
            } elseif ($item->beginning_stock_id){
                $license = new \stdClass();
                $license->code = "NHAP_TON_DAU_" . $item->beginning_stock_id;
                $license->note = "Nhập tồn đầu";
            }

            $target_name = '';
            if ($item->warehouse_import_lot_detail_id && $item->import_lot_detail->lot->parent
                && $item->import_lot_detail->lot->parent->supplier
            ) {
                $supplier = $item->import_lot_detail->lot->parent->supplier;
                $target_name = $supplier->code . " - " . $supplier->fullname;
            } elseif ($item->warehouse_export_lot_detail_id) {
                $target_name = $item->export_lot_detail->lot->parent->customer_name;
            } elseif($item->position_transfer_detail_id) {
                $target_name = '';
            }

            $import_position = '';
            $export_position = '';
            if($item->change > 0 ){
                $import_position = $item->position_code;
            }

            if($item->change < 0 ){
                $export_position = $item->position_code;
            }

            $is_import = false;
            $is_export = false;
            if($item->warehouse_import_lot_detail_id || $item->beginning_stock_id
                || $item->warehouse_reimport_lot_detail_id || $item->inventory_import_detail_id) {
                $is_import = true;
            }

            if($item->warehouse_export_lot_detail_id || $item->inventory_export_detail_id
                || $item->warehouse_reexport_lot_detail_id) {
                $is_export = true;
            }

            if(! $is_import) {
                $display_import_qty = null;
            } else {
                $display_import_qty = abs($item->change) / $unit_coefficient;
            }

            if(! $is_export) {
                $display_export_qty = null;
            } else {
                $display_export_qty = abs($item->change) / $unit_coefficient;
            }

            if(! $item->position_transfer_detail_id || $item->change < 0) {
                $display_transfer_import_qty = null;
            } else {
                $display_transfer_import_qty = abs($item->change) / $unit_coefficient;
            }

            if(! $item->position_transfer_detail_id || $item->change > 0) {
                $display_transfer_export_qty = null;
            } else {
                $display_transfer_export_qty = abs($item->change) / $unit_coefficient;
            }

            $qty = $parent->qty_before;

            foreach ($data['details'] as $detail) {
                $qty += $detail->change;
                if($detail->id == $item->id) break;
            }


            if ($item->warehouse_import_lot_detail_id) {
                $requester = $item->import_lot_detail->lot->parent->
                warehouse_import_request->product_import_request->employee_create;
            } elseif ($item->warehouse_export_lot_detail_id) {
                $requester = $item->export_lot_detail->lot->parent->
                warehouse_export_request->product_export_request->employee_create;
            } else {
                $requester = null;
            }

            $row_details .= '<tr>';
            $row_details .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . (Carbon::parse($item->created_at)->format('d/m/Y')) . '</td>';
            $row_details .= '<td style="border:1px solid black" >' .($license ? str_replace('&',
                    ' &amp; ', $license->code ) : '') . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . str_replace('&',
                    ' &amp; ', $target_name) . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . ($license->note ?? '') . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . $import_position . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . $export_position . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . ($display_import_qty ? number_format($display_import_qty) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . ($display_export_qty ? number_format($display_export_qty) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . ($display_transfer_import_qty ? number_format($display_transfer_import_qty) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . ($display_transfer_export_qty ? number_format($display_transfer_export_qty) : "") . '</td>';
            $row_details .= '<td style="border:1px solid black; text-align: right" >' . number_format(abs($qty)/ $unit_coefficient) . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . ($requester ? str_replace('&',
                    ' &amp; ',$requester->info->fullname . ' - ' . $requester->info->department->code) : '') . '</td>';

            $row_details .= '</tr>';
        }



        $sum = '';
        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Đơn vị tính</td>';
        $sum .= '<td style="border:1px solid black" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >'.( $unit->name ?? '').'</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Tồn đầu kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold">' . (number_format($parent['qty_before'] / $unit_coefficient)) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Nhập trong kỳ</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['import_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['transfer_import_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black" colspan="3"></td>';
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Xuất trong kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['export_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['transfer_export_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="4"></td>';
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="6">Tồn cuối kỳ</td>';
        $sum .= '<td style="border:1px solid black; font-weight: bold" colspan="4"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['qty_after'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" ></td>';
        $sum .= '</tr>';

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Vị trí nhập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Vị trí xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>SL nhập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>SL xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" colspan="2"><b>Điều chuyển</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>SL tồn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>NVKD</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Đến</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Đi</td>

                </tr>
            </thead>
            <tbody>'
           .$sum . $row_details.
            '</tbody>
        </table>';

        return $result;
    }

    public static function getStockCardTable($data, $request)
    {
        $parent = $data['data'];
        $unit_request_id = $request->product_unit_id;

        $data = self::formatStockCardData($data);

        if(! $parent) return '';

        if($unit_request_id) {
            $unit = $parent->units->first(function ($val, $k) use ($unit_request_id){
                return $val->unit_id == $unit_request_id;
            });

            $unit_coefficient = $unit->unit_coefficient ?? 1;

        } else {
            $unit = $parent->units[0];
            $unit_coefficient = $unit->unit_coefficient ?? 1;
        }


        $row_details = '';
        foreach ($data['details'] as $index => $detail) {;
            $qty = $data['data']['qty_before'];
            foreach ($data['details'] as $item) {
                $qty += $item->change;
                if($item->id == $detail->id) break;
            }

            $requester = $detail['requester_name'] . ' - ' . $detail['department_code'];
            $license_code = $detail['license_code'];
            $license_note = $detail['license_note'];
            if($detail['objectable_type'] == BeginningStock::class) {
                $license_code =  "NHAP_TON_DAU_" . $detail['objectable_id'];
                $license_note =  "Nhập tồn đầu";
                $requester = '';
            }

            if(@$detail['total_import']) {
                $total_import = $detail['total_import'] / $unit_coefficient;
            } else {
                $total_import = null;
            }

            if(@$detail['total_export']) {
                $total_export = $detail['total_export'] / $unit_coefficient;
            }else {
                $total_export = null;
            }

            $rowspan = $detail['detailLots']->count();

            $shiftDetail = $detail['detailLots']->shift();


            $row_details .= '<tr>';
            $row_details .= '<td style="border:1px solid black; font-weight: bold; text-align: left" rowspan="'.$rowspan.'">' . ($index + 1) . '</td>';
            $row_details .= '<td style="border:1px solid black; font-weight: bold; text-align: left" rowspan="'.$rowspan.'">' . (Carbon::parse($detail->created_at)->format('d/m/Y')) . '</td>';
            $row_details .= '<td style="border:1px solid black"  rowspan="'.$rowspan.'">' .(str_replace('&',
                    ' &amp; ', $license_code ) ) . '</td>';
            $row_details .= '<td style="border:1px solid black"  rowspan="'.$rowspan.'">' . ($license_note ?? '') . '</td>';

            if($detail['objectable_type'] != PositionTransferDetail::class) {
                $row_details .= '<td style="border:1px solid black;  text-align: right" rowspan="'.$rowspan.'">' . ($total_import ? number_format($total_import) : '') . '</td>';
                $row_details .= '<td style="border:1px solid black; text-align: right" rowspan="'.$rowspan.'">' . ($total_export ? number_format($total_export) : '') . '</td>';
            } else {
                $row_details .= '<td style="border:1px solid black" ></td>';
                $row_details .= '<td style="border:1px solid black;  text-align: right" >' . ( number_format($shiftDetail['change'] / $unit_coefficient)) . '</td>';
            }


            $row_details .= '<td style="border:1px solid black" >' . $shiftDetail['lot_number'] . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . $shiftDetail['position_code'] . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . number_format($shiftDetail['change'] / $unit_coefficient) . '</td>';

            $row_details .= '<td style="border:1px solid black; text-align: right" rowspan="'.$rowspan.'">' . number_format(abs($qty)/ $unit_coefficient) . '</td>';
            if($request->print_type == 1) {
                $row_details .= '<td style="border:1px solid black" rowspan="'.$rowspan.'">' . str_replace('&',
                        ' &amp; ',$requester) . '</td>';
            }


            $row_details .= '</tr>';


            if($detail['objectable_type'] != PositionTransferDetail::class) {
                if($detail['detailLots']->count()) {
                    foreach ($detail['detailLots'] as $detailLot) {
                        $row_details .= '<tr>';
                        $row_details .= '<td style="border:1px solid black" >' . $detailLot['lot_number'] . '</td>';
                        $row_details .= '<td style="border:1px solid black" >' . $detailLot['position_code'] . '</td>';
                        $row_details .= '<td style="border:1px solid black; text-align: right" >' . number_format($detailLot['change'] / $unit_coefficient) . '</td>';
                        $row_details .= '</tr>';
                    }
                }
            } else {
                if($detail['detailLots']->count()) {
                    foreach ($detail['detailLots'] as $indexLot => $detailLot) {
                        $row_details .= '<tr>';

                        $row_details .= '<td style="border:1px solid black; text-align: right" >' . (($indexLot + 1) %2 != 0 ? number_format($detailLot['change'] / $unit_coefficient) : '') . '</td>';
                        $row_details .= '<td style="border:1px solid black; text-align: right" >' . (($indexLot + 1) %2 == 0 ? number_format($detailLot['change'] / $unit_coefficient) : '') . '</td>';

                        $row_details .= '<td style="border:1px solid black" >' . $detailLot['lot_number'] . '</td>';
                        $row_details .= '<td style="border:1px solid black" >' . $detailLot['position_code'] . '</td>';
                        $row_details .= '<td style="border:1px solid black; text-align: right">' . number_format($detailLot['change'] / $unit_coefficient) . '</td>';
                        $row_details .= '</tr>';
                    }

                }
            }

        }

//
        $sum = '';
        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Đơn vị tính</td>';
        $sum .= '<td style="border:1px solid black" colspan="5"></td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >'.( $unit->name ?? '').'</td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black"></td>';
        }
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Tồn đầu kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="5"></td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold">' . (number_format($parent['qty_before'] / $unit_coefficient)) . '</td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        }
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Nhập trong kỳ</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['import_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black" colspan="3"></td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        } else {
            $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        }
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Xuất trong kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['export_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="3"></td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        } else {
            $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        }
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Tồn cuối kỳ</td>';
        $sum .= '<td style="border:1px solid black; font-weight: bold" colspan="5"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . (number_format(abs($parent['qty_after'] / $unit_coefficient))) . '</td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" ></td>';
        }
        $sum .= '</tr>';

        if($request->print_type == 1) {
            $stringTr = ' <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Số lượng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="3"><b>Chi tiết</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>SL tồn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>NVKD</b></td>
                </tr>';
        } else {
            $stringTr = ' <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Số lượng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="3"><b>Chi tiết</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>SL tồn</b></td>
                </tr>';
        }
        $result = '<table style="width: 100%">
            <thead>

                    '.$stringTr.'

                <tr>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Nhập</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Xuất</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Lô</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Vị trí</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">SL theo vị trí</td>

                </tr>
            </thead>
            <tbody>'
            . $sum . $row_details.
            '</tbody>
        </table>';

        return $result;
    }

    public static function getStockCardTableForExcel($data, $request)
    {
        $parent = $data['data'];
        $unit_request_id = $request->product_unit_id;

        $data = self::formatStockCardData($data);

        if(! $parent) return '';

        if($unit_request_id) {
            $unit = $parent->units->first(function ($val, $k) use ($unit_request_id){
                return $val->unit_id == $unit_request_id;
            });

            $unit_coefficient = $unit->unit_coefficient ?? 1;

        } else {
            $unit = $parent->units[0];
            $unit_coefficient = $unit->unit_coefficient ?? 1;
        }


        $row_details = '';
        foreach ($data['details'] as $index => $detail) {;
            $qty = $data['data']['qty_before'];
            foreach ($data['details'] as $item) {
                foreach ($item['detailLots'] as $detailLot) {
                    $qty += $detailLot['change'];
                }
                if($item->id == $detail->id) break;
            }

            $requester = $detail['requester_name'] . ' - ' . $detail['department_code'];
            $license_code = $detail['license_code'];
            $license_note = $detail['license_note'];
            if($detail['objectable_type'] == BeginningStock::class) {
                $license_code =  "NHAP_TON_DAU_" . $detail['objectable_id'];
                $license_note =  "Nhập tồn đầu";
                $requester = '';
            }

            if(@$detail['total_import']) {
                $total_import = $detail['total_import'] / $unit_coefficient;
            } else {
                $total_import = null;
            }

            if(@$detail['total_export']) {
                $total_export = $detail['total_export'] / $unit_coefficient;
            }else {
                $total_export = null;
            }

            $rowspan = $detail['detailLots']->count();

            $shiftDetail = $detail['detailLots']->shift();


            $row_details .= '<tr>';
            $row_details .= '<td style="border:1px solid black; font-weight: bold; text-align: center; width: 35px" rowspan="'.$rowspan.'">' . ($index + 1) . '</td>';
            $row_details .= '<td style="border:1px solid black; font-weight: bold; text-align: left" rowspan="'.$rowspan.'">' . (Carbon::parse($detail->created_at)->format('d/m/Y')) . '</td>';
            $row_details .= '<td style="border:1px solid black"  rowspan="'.$rowspan.'">' .(str_replace('&',
                    ' &amp; ', $license_code ) ) . '</td>';
            $row_details .= '<td style="border:1px solid black"  rowspan="'.$rowspan.'">' . ($license_note ?? '') . '</td>';

            if($detail['objectable_type'] != PositionTransferDetail::class) {
                $row_details .= '<td style="border:1px solid black;  text-align: right" rowspan="'.$rowspan.'">' . ($total_import ? ($total_import) : '') . '</td>';
                $row_details .= '<td style="border:1px solid black; text-align: right" rowspan="'.$rowspan.'">' . ($total_export ? ($total_export) : '') . '</td>';
            } else {
                $row_details .= '<td style="border:1px solid black" ></td>';
                $row_details .= '<td style="border:1px solid black;  text-align: right" >' . ( ($shiftDetail['change'] / $unit_coefficient)) . '</td>';
            }


            $row_details .= '<td style="border:1px solid black" >' . $shiftDetail['lot_number'] . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . $shiftDetail['position_code'] . '</td>';
            $row_details .= '<td style="border:1px solid black" >' . ($shiftDetail['change'] / $unit_coefficient) . '</td>';

            $row_details .= '<td style="border:1px solid black; text-align: right; width: 100px" rowspan="'.$rowspan.'">' . (abs($qty)/ $unit_coefficient) . '</td>';
            if($request->print_type == 1) {
                $row_details .= '<td style="border:1px solid black" rowspan="'.$rowspan.'">' . str_replace('&',
                        ' &amp; ',$requester) . '</td>';
            }


            $row_details .= '</tr>';


            if($detail['objectable_type'] != PositionTransferDetail::class) {
                if($detail['detailLots']->count()) {
                    foreach ($detail['detailLots'] as $detailLot) {
                        $row_details .= '<tr>';
                        $row_details .= '<td style="border:1px solid black" >' . $detailLot['lot_number'] . '</td>';
                        $row_details .= '<td style="border:1px solid black" >' . $detailLot['position_code'] . '</td>';
                        $row_details .= '<td style="border:1px solid black; text-align: right" >' . ($detailLot['change'] / $unit_coefficient) . '</td>';
                        $row_details .= '</tr>';
                    }
                }
            } else {
                if($detail['detailLots']->count()) {
                    foreach ($detail['detailLots'] as $indexLot => $detailLot) {
                        $row_details .= '<tr>';

                        $row_details .= '<td style="border:1px solid black; text-align: right" >' . (($indexLot + 1) %2 != 0 ? ($detailLot['change'] / $unit_coefficient) : '') . '</td>';
                        $row_details .= '<td style="border:1px solid black; text-align: right" >' . (($indexLot + 1) %2 == 0 ? ($detailLot['change'] / $unit_coefficient) : '') . '</td>';

                        $row_details .= '<td style="border:1px solid black" >' . $detailLot['lot_number'] . '</td>';
                        $row_details .= '<td style="border:1px solid black" >' . $detailLot['position_code'] . '</td>';
                        $row_details .= '<td style="border:1px solid black; text-align: right">' . ($detailLot['change'] / $unit_coefficient) . '</td>';
                        $row_details .= '</tr>';
                    }

                }
            }

        }

//
        $sum = '';
        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Đơn vị tính</td>';
        $sum .= '<td style="border:1px solid black" colspan="5"></td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >'.( $unit->name ?? '').'</td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black"></td>';
        }
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Tồn đầu kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="5"></td>';
        $sum .= '<td style="border:1px solid black; text-align: right; font-weight: bold">' . (($parent['qty_before'] / $unit_coefficient)) . '</td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        }
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Nhập trong kỳ</td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . ((abs($parent['import_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black" colspan="3"></td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        } else {
            $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        }
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Xuất trong kỳ</td>';
        $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . ((abs($parent['export_qty'] / $unit_coefficient))) . '</td>';
        $sum .= '<td style="border:1px solid black" colspan="3"></td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black" colspan="2"></td>';
        } else {
            $sum .= '<td style="border:1px solid black" colspan="1"></td>';
        }
        $sum .= '</tr>';

        $sum .= '<tr>';
        $sum .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="4">Tồn cuối kỳ</td>';
        $sum .= '<td style="border:1px solid black; font-weight: bold" colspan="5"></td>';
        $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . ((abs($parent['qty_after'] / $unit_coefficient))) . '</td>';
        if($request->print_type == 1) {
            $sum .= '<td style="border:1px solid black;text-align: right; font-weight: bold" ></td>';
        }
        $sum .= '</tr>';

        $footer = '<tr>';
        $footer .= '<td style="border:1px solid black;"></td>';
        $footer .= '<td style="border:1px solid black;"></td>';
        $footer .= '<td style="border:1px solid black;"></td>';
        $footer .= '<td style="text-align: right; border:1px solid black; font-weight: bold">Tổng cộng</td>';
        $footer .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . ((abs($parent['import_qty'] / $unit_coefficient))) . '</td>';
        $footer .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . ((abs($parent['export_qty'] / $unit_coefficient))) . '</td>';
        $footer .= '<td style="border:1px solid black;"></td>';
        $footer .= '<td style="border:1px solid black;"></td>';
        $footer .= '<td style="border:1px solid black;"></td>';
        $footer .= '<td style="border:1px solid black;text-align: right; font-weight: bold" >' . ((abs($parent['qty_after'] / $unit_coefficient))) . '</td>';
        if($request->print_type == 1) {
            $footer .= '<td style="border:1px solid black;"></td>';
        }
        $footer .= '</tr>';
        if($request->print_type == 1) {
            $stringTr = ' <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Số lượng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="3"><b>Chi tiết</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>SL tồn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>NVKD</b></td>
                </tr>';
        } else {
            $stringTr = ' <tr>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="2"><b>Số lượng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" colspan="3"><b>Chi tiết</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 160px" rowspan="2"><b>SL tồn</b></td>
                </tr>';
        }
        $result = '<table style="width: 100%">
            <thead>

                    '.$stringTr.'

                <tr>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Nhập</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">Xuất</td>
                    <td style="text-align: center; border: 1px solid black;  width: 210px">Lô</td>
                    <td style="text-align: center; border: 1px solid black;  width: 180px">Vị trí</td>
                    <td style="text-align: center; border: 1px solid black;  width: 80px">SL theo vị trí</td>

                </tr>
            </thead>
            <tbody>'
             . $row_details. $footer.
            '</tbody>
        </table>';

        return $result;
    }

    public static function formatStockCardData($data) {
        $groupMap = $data['details'];

        foreach ($data['details']->groupBy('license_id') as $key => $item) {
            foreach ($groupMap as $group) {
                if(@$key && $group->license_id == $key) {
                    $arr = collect();
                    $change = 0;
                    $isExport = true;
                    foreach ($item as $i) {
                        $change += abs($i->change);
                        $lot_number = $i->lot_number;
                        if($i->import_lot_id) {
                            $lot_number = WarehouseImportLot::query()->find($i->import_lot_id)->lot_number;
                        }

                        if($i->change < 0) {
                            $isExport = false;
                        }

                        $arr[] = [
                            'change' => abs($i->change),
                            'position_code' => $i->position_code,
                            'lot_number' => $lot_number
                        ];
                    }

                    if(! $isExport) {
                        $group['total_export'] = $change;
                    } else {
                        $group['total_import'] = $change;
                    }

                    $group['detailLots'] = $arr;
                } elseif(! $group->license_id) {
                    $isExport = true;
                    if($group->change < 0) {
                        $isExport = false;
                    }
                    $arr = collect();
                    $arr[] = [
                        'change' => abs($group->change),
                        'position_code' => $group->position_code,
                        'lot_number' => $group->lot_number,
                    ];

                    if(! $isExport) {
                        $group['total_export'] = abs($group->change);
                    } else {
                        $group['total_import'] = abs($group->change);
                    }

                    $group['detailLots'] = $arr;
                }
            }
        }

        $group = $groupMap->groupBy('license_id');
        $group = $group->flatten()->unique('license_id');

        $details = $group->map(function ($g) {
            if(@$g['detailLots']) {
                $g->rowspan = $g['detailLots']->count() + 2;
                $g->total_qty = abs($g->detailLots->sum('change'));
                $g->total_change = abs($g->detailLots->sum('change'));
            }
            return $g;
        })->values();
        $data['details'] = $details;

        return $data;
    }
}
