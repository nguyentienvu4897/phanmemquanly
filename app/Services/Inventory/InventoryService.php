<?php

namespace App\Services\Inventory;

use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function getTable4Excel($object) {
        $data = '';
        $countProducts = 0;
        $data = '';

        $products = $object->products;
        foreach ($products as $index => $product) {
            $rowspan = 0;
            foreach ($product->positions as $position) {
                $rowspan += count($position->details);
            }

            foreach ($product->positions as $index_position => $position) {
                $rowspan_position = count($position->details);
                foreach ($position->details as $index_detail => $detail) {
                    $data = $data.'<tr style="page-break-inside: avoid">';
                    if($index_position == 0 && $index_detail == 0) {
                        $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center;border:1px solid black">'.($index + 1).'</td>';
                        $data = $data.'<td style="border:1px solid black" rowspan="'.$rowspan.'"><div>'.$product->product_name.'</div><div><b>Model: </b>'.$product->model_name.'</div></td>';
                        $data = $data.'<td style="border:1px solid black" rowspan="'.$rowspan.'">'.$product->code.'</td>';
                        $data = $data.'<td style="border:1px solid black" rowspan="'.$rowspan.'">'.$product->unit_name.'</td>';
                    }

                    if($index_detail == 0) {
                        $data = $data.'<td style="border:1px solid black" rowspan="'.$rowspan_position.'">'.$position->warehouse->code.'</td>';
                        $data = $data.'<td style="border:1px solid black" rowspan="'.$rowspan_position.'">'.$position->position_code.'</td>';
                    }
                    $data = $data.'<td style="border:1px solid black">'.$detail->lot_number.'</td>';
                    $data = $data.'<td style="text-align: center;border:1px solid black">'.formatCurrency($detail->qty).'</td>';
                    $data = $data.'<td style="border:1px solid black"></td>';
                    $data = $data.'<td style="border:1px solid black"></td>';
                    $data = $data.'</tr>';
                }
            }
        }
        $result = '<table style="width: 100%;">
            <tbody>
                <tr>
                    <td style="text-align: center; font-weight: bold; width: 90px; border: 1px solid black"><b>STT</b></td>
                    <td style="text-align: center; font-weight: bold; width: 400px; border: 1px solid black"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; font-weight: bold; width: 400px; border: 1px solid black"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center; font-weight: bold; width: 120px; border: 1px solid black"><b>ĐVT</b></td>
                    <td style="text-align: center; font-weight: bold; width: 200px; border: 1px solid black"><b>Kho</b></td>
                    <td style="text-align: center; font-weight: bold; width: 200px; border: 1px solid black"><b>Vị trí</b></td>
                    <td style="text-align: center; font-weight: bold; width: 200px; border: 1px solid black"><b>Lô</b></td>
                    <td style="text-align: center; font-weight: bold; width: 200px; border: 1px solid black"><b>Số lượng</b></td>
                    <td style="text-align: center; font-weight: bold; width: 200px; border: 1px solid black"><b>SL thực tế</b></td>
                    <td style="text-align: center; font-weight: bold; width: 200px; border: 1px solid black"><b>Ghi chú</b></td>
                </tr>'
            .$data.
            '
            </tbody>
        </table>';

        return [$result, $countProducts];
    }
}
