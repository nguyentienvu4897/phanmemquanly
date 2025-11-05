<?php

namespace App\Services\PositionInventory;

use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PositionInventoryService
{
    public function getTable4Excel($object) {
        $data = '';

        $items = $object->items;
        $countProducts = 0;
        foreach ($items as $index => $item) {
            $rowspan = 0;
            foreach ($item->products as $product) {
                $rowspan += count($product->details);
            }

            $countProducts += count($item->products);

            foreach ($item->products as $index_product => $product) {
                $rowspan_product = count($product->details);
                foreach ($product->details as $index_detail => $detail) {
                    $data = $data.'<tr style="page-break-inside: avoid">';
                    if ($index_product == 0 && $index_detail == 0) {
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;border: 1px solid black;">'.($index + 1).'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="border: 1px solid black;">'.$item->warehouse->code.'</td>';
                        $data = $data.'<td rowspan="'.$rowspan.'" style="border: 1px solid black;">'.$item->position_code.'</td>';
                    }

                    if ($index_detail == 0) {
                        $data = $data.'<td rowspan="'.$rowspan_product.'" style="border: 1px solid black;">'.$product->product_name.'</td>';
                        $data = $data.'<td rowspan="'.$rowspan_product.'" style="border: 1px solid black;">'.$product->code.'</td>';
                        $data = $data.'<td rowspan="'.$rowspan_product.'" style="border: 1px solid black;">'.$product->unit_name.'</td>';
                    }
                    $data = $data.'<td style="border: 1px solid black;">'.$detail->lot_number.'</td>';
                    $data = $data.'<td style="border: 1px solid black; text-align: center">'.formatCurrency($detail->qty).'</td>';
                    $data = $data.'<td style="border: 1px solid black;"></td>';
                    $data = $data.'<td style="border: 1px solid black;"></td>';
                    $data = $data.'</tr>';
                }
            }
        }
        $result = '<table style="width: 100%;">
            <tbody>
                <tr>
                    <td style="text-align: center;font-weight: bold; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 120px"><b>Kho</b></td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 120px"><b>Vị trí</b></td>
                    <td style="text-align: center; word-break: break-all; border: 1px solid black; width: 400px"><b>Tên hàng</b></td>
                    <td style="text-align: center; font-weight: bold; border: 1px solid black; width: 200px"><b>Mã hàng</b></td>
                    <td style="text-align: center;font-weight: bold; border: 1px solid black; width: 120px" ><b>ĐVT</b></td>
                    <td style="text-align: center;font-weight: bold; border: 1px solid black; width: 120px"><b>Lô</b></td>
                    <td style="text-align: center;font-weight: bold; border: 1px solid black; width: 120px"><b>Số lượng</b></td>
                    <td style="text-align: center;font-weight: bold; border: 1px solid black; width: 120px"><b>SL thực kiểm</b></td>
                    <td style="text-align: center;font-weight: bold; border: 1px solid black; width: 120px"><b>Ghi chú</b></td>
                </tr>'
            .$data.
            '</tbody>
        </table>';

        return [$result, $countProducts];
    }
}
