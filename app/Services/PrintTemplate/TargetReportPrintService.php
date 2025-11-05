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
use App\Services\TargetReports\PerformTargetProductService;
use App\Services\TargetReports\TargetProductService;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class TargetReportPrintService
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
        $datas = $this->getData($request, $user);
        $table = '';
        $table = $datas->map(function ($item, $index) {
            return '<tr>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"><b>' . ($index + 1) . '</b></td>' .
                '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black" colspan="6"><b>' . str_replace('&', ' &amp; ', $item['department_name'] ) . '</b></td>' .
                '</tr>'

            .$this->processManufactures($item['manufactures'], $index);
        })->implode('');

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 70px; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 320px; border: 1px solid black"><b>Tên hàng hoá</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 140px; border: 1px solid black"><b>Mã hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>ĐVT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>SL</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>DSTC tối thiểu</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 100px; border: 1px solid black"><b>Hệ số thưởng</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';
        $count = count($datas);
        return [$result, $count];
    }

    function processManufactures($manufactures, $i) {
        return collect($manufactures)->map(function ($item, $index) use ($i) {
            $quarter = $this->getQuarter($item);
            $strDt = str_replace('&', ' &amp; ', $item['manufacture_name']) . ' - Năm ' . $item['year'] .  ' - ' . $quarter;
            $str = '';
            $str = $str . '<tr>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' .($i + 1).'.'.($index+1). '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black" colspan="6"><b>' . $strDt . '</b></td>';
            $str = $str . '</tr>';
           $str = $str  . $this->processProducts($item['products'], $i, $index) ;
            return $str;
        })->implode('');
    }

    function getQuarter($manufacture) {
        $str = '';
    
        if (!empty($manufacture['quarter_1'])) {
            $str .= ' Quý 1,';
        }
        if (!empty($manufacture['quarter_2'])) {
            $str .= ' Quý 2,';
        }
        if (!empty($manufacture['quarter_3'])) {
            $str .= ' Quý 3,';
        }
        if (!empty($manufacture['quarter_4'])) {
            $str .= ' Quý 4';
        }
    
        // Loại bỏ dấu phẩy cuối cùng nếu có
        $str = rtrim($str, ',');
    
        return $str;
    }

    function processProducts($products, $i, $ii) {
        return collect($products)->map(function ($product, $index) use ($i, $ii) {
            $str = '';

            $str = $str . '<tr>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' .($i + 1).'.'.($ii + 1).'.'.($index+1). '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $product['product_name'] ) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $product['product_code'] ) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $product['unit_name'] ) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . $product['qty'] . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . formatCurrency($product['min_revenue']) . '</td>';
            $str = $str . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . $product['coefficient'] . '</td>';

            $str = $str . '</tr>';

            return $str;
        })->implode('');
    }

    public function getData($request, $user = null) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo giao chỉ tiêu phát triển sản phẩm - tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo giao chỉ tiêu phát triển sản phẩm - công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo giao chỉ tiêu phát triển sản phẩm - phòng ban'),
        ];
        $service = new TargetProductService($permissions);
        $result = $service->getData($request, 'export');
        $collections = $service->render($result);
        return $collections;
    }

}
