<?php

namespace App\ExcelExports;

use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellProduct;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class DetailInvoiceSheet implements FromView, WithTitle
{
    use Exportable;

    public function forData($invoiceable)
    {
        $this->invoiceable = $invoiceable;

        return $this;
    }


    public function title(): string
    {

        return $this->invoiceable['name'];
    }

    public function view(): View
    {
//        $products = $this->getProductImportExport($this->invoiceable['invoiceable_type'], $this->invoiceable['invoiceable_id']);
//        dd($products);
        $data = $this->getTableProduct();
        return view('reports.exports.product_compare_customer_debt', compact('data'));

    }

    private function getProductImportExport($type, $id)
    {
        if ($type == ProductImport::class) {
            $product_import = ProductImport::query()->where('id', $id)->with('contract.products')->first();
            $contract_products = $product_import->contract->products;
            $products = ProductImportDetail::query()
                ->with('lot')
                ->where('parent_id', $id)
                ->get();
            foreach ($products as $product) {
                foreach ($contract_products as $contract_product) {
                    if ($contract_product->product_id == $product->product_id) {
                        $product->price = $contract_product->price;
                        $product->allocated_price = $contract_product->allocated_price;
                    }
                }
            }
        } elseif ($type === BorrowSell::class) {
            $products = BorrowSellProduct::query()
                ->with('details')
                ->where('parent_id', $id)
                ->get();
        } else {
            $products = ProductExportDetail::query()
                ->with('lot')
                ->where('parent_id', $id)
                ->get();
        }

        return $products;
    }

    private function getTableProduct()
    {
        $products = $this->getProductImportExport($this->invoiceable['invoiceable_type'], $this->invoiceable['invoiceable_id']);

        if($this->invoiceable['invoiceable_type'] == ProductExport::class) {
            $title = 'Phiếu xuất hàng - '. $this->invoiceable['name'];
            return ['TITLE' => $title, 'CHI_TIET' => $this->getProductExport($products)];
        }

        if($this->invoiceable['invoiceable_type'] == ProductImport::class) {
            $title = 'Phiếu nhập hàng - '. $this->invoiceable['name'];
            return ['TITLE' => $title, 'CHI_TIET' => $this->getProductImport($products)];
        }

        if($this->invoiceable['invoiceable_type'] == BorrowSell::class) {
            $title = 'Phiếu xuất bán hàng mượn - '. $this->invoiceable['name'];
            return ['TITLE' => $title, 'CHI_TIET' => $this->getBorrowSell($products)];
        }
    }

    private function getProductExport($products) {
        $rows = '';
        foreach ($products as $index => $product) {
            $rows .= '<tr >';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.($index + 1).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->lot->product_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->lot->model_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->lot->code.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->lot->unit_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->lot->request_qty).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->lot->qty).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->price).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->price - $product->allocated_price).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->allocated_price).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->lot->qty * $product->allocated_price).'</td>';
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 8px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 26px" ><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 35px" ><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Mã hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Đơn vị tính</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>SL đề nghị</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>SL thực xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Giá niêm yết</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Giảm giá bán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Đơn giá bán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Thành tiền bán</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    private function getProductImport($products) {
        $rows = '';
        foreach ($products as $index => $product) {
            $rows .= '<tr >';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.($index + 1).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->lot->product_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->lot->model_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->lot->code.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->lot->brand_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->lot->unit_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->lot->qty).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->price).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->price - $product->allocated_price).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->allocated_price).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->lot->qty * $product->allocated_price).'</td>';
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 8px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 26px" ><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 35px" ><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Mã hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Thương hiệu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Đơn vị tính</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Số lượng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Giá niêm yết</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Giảm giá bán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Đơn giá bán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Thành tiền bán</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    private function getBorrowSell($products) {
        $rows = '';
        foreach ($products as $index => $product) {
            $rows .= '<tr >';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.($index + 1).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->product_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->model_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->code.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.$product->unit_name.'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->qty).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->price).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->price - $product->allocated_price).'</td>';
            $rows .= '<td  style="text-align: center; border: 1px solid black;">'.number_format($product->allocated_price).'</td>';
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 8px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 26px" ><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 35px" ><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Mã hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Đơn vị tính</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Số lượng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Giá niêm yết</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Giảm giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 25px" ><b>Đơn giá bán</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
