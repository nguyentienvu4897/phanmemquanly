<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Product;
use App\Quotation;
use App\Services\OrderReports\ProductByManufactureReportService;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ProductByManufacturePrintService
{
    public $total = [];

    public function getTable($request)
    {
        $data = $this->getData($request);
        $total = $this->total;

        $table = '';

        $table = $table . '<tr>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="4">Tổng cộng</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['revenue_contract'] != 0 ? formatCurrency($total['revenue_contract']) : '-') . '</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['commission_month'] != 0 ? formatCurrency($total['commission_month']) : '-') . '</td>';


        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item['department_name'] ) . '</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['revenue_contract'] != 0 ? formatCurrency($item['revenue_contract']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['commission_month'] != 0 ? formatCurrency($item['commission_month']) : '-') . '</td>';
            $table = $table . '</tr>';

            if(@$item['employees'] && count($item['employees']) > 0) {
                foreach ($item['employees'] as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_code']. ' - '. $employee['employee_name'] ) . '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_email'] ) . '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">' . ($employee['employee_ssn']) . '</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['revenue_contract'] != 0 ? formatCurrency($employee['revenue_contract']) : '-') . '</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['commission_month'] != 0 ? formatCurrency($employee['commission_month']) : '-') . '</td>';
                    $table = $table . '</tr>';

                }
            }

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Nhân viên</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Email</b></td>
                <td style="text-align: center; width: 80px; border: 1px solid black"><b>SSN</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>DS xuất hàng</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Hoa hồng tháng</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    public function getTable4Excel($request, $user = null)
    {
        $data = $this->getData($request, $user);

        $count = count($data) + $data->reduce(function ($acc, $cur) {
            return $acc + count($cur->products);
        }, 0);

        $table = '';
        $table = $data->map(function ($item, $index) {
            return '<tr>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>' . ($index + 1) . '</b></td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black" colspan="13"><b>' . str_replace('&', ' &amp; ', $item['name'] ) . '</b></td>' .
                '</tr>'

            .$this->processProducts($item['products'], $index) ;
        })->implode('');

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 320px; border: 1px solid black"><b>Tên hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 140px; border: 1px solid black"><b>Model</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 140px; border: 1px solid black"><b>Mã hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Thương hiệu</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Xuất xứ</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 220px; border: 1px solid black"><b>Tính chất hàng hóa</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 220px; border: 1px solid black"><b>Loại hàng hóa</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 220px; border: 1px solid black"><b>Nhóm hàng hóa</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Giá niêm yết</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>ĐM đàm phán giá</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Nhập mua</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Xuất bán</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Tồn</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return [$result, $count];
    }

    function processProducts($products, $i) {
        return collect($products)->map(function ($product, $index) use ($i) {
            $nhapmua = '-';
            if( $product['sum_import_qty_order_1'] || $product['sum_export_qty_order_1'] ) {
                if( ($product['sum_import_qty_order_1'] - $product['sum_export_qty_order_1']) < 0 ) {
                } else {
                    $nhapmua = $product['sum_import_qty_order_1'] - $product['sum_export_qty_order_1'];
                }
            }

            $xuatban = '-';

            if( $product['sum_import_qty_order_2'] || $product['sum_export_qty_order_2'] ) {
                if( ($product['sum_export_qty_order_2'] - $product['sum_import_qty_order_2']) < 0 ) {
                } else {
                    $xuatban = $product['sum_export_qty_order_2'] - $product['sum_import_qty_order_2'];
                }
            }

            $display_qty_after = $product['qty_before'] +  $product['import_qty'] + $product['export_qty'];
            if($display_qty_after != 0) {
                $display_qty_after = round($display_qty_after/ $product['units'][0]['unit_coefficient'], 2);
            }

            $str = '';

            $str = $str . '<tr>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' .($i + 1).'.'.($index+1). '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $product['product_name'] ) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $product['model'] ) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $product['product_code'] ) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $product['brand'] ) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $product['origin'] ) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . @Product::PRODUCT_TYPES[$product['product_type']] ?? '-' . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . @Product::PRODUCT_CATES[$product['product_cate']] ?? '-' . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . $product['group'] . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . formatCurrency($product['base_price']) . '/'. $product['unit_name'] . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . ($product['sale_max_percent'] != 0 ? $product['sale_max_percent'] : '_') . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . ($nhapmua) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . ($xuatban) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . ($display_qty_after) . '</td>';

            ;
            $str = $str . '</tr>';

            return $str;
        })->implode('');
    }

    public function getData($request, $user = null) {
        $result = (new ProductByManufactureReportService())->getData($request, $user);

        return $result;
    }

}
