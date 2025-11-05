<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerDemand;
use App\Quotation;
use Carbon\Carbon;
use App\Model\Sale\Firm\Quotation\FirmQuotationComboGroupOptionProduct;

class WarrantyRepairRequestPrint {

    public function getDataPrint($object) {
        $result['SO_PHIEU'] = $object->code;
        $result['KHACH_HANG'] = $object->customer_name;
        $result['NGUOI_LIEN_HE'] = $object->customer_contact_name . ' - SĐT: '.  $object->customer_contact_phones;
        $result['DIA_CHI_SUA_CHUA'] = $object->delivery_place ;
        $result['GHI_CHU'] = $object->note ;
        $result['NGUOI_YEU_CAU'] = $object->employee_create->info->fullname . ' - SĐT: '.  $object->employee_create->info->telephone;
        $result['PHONG_YEU_CAU'] = $object->employee_create->info->department->name ;
        $result['NGAY_NHAN_YEU_CAU'] = Carbon::parse($object->created_at)->format('d/m/Y H:i') ;
        $result['CHI_TIET'] = $this->getTable($object);

        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        return $result;
    }

    public function getTable($object) {

        $table = '';

        foreach ($object->products as $index => $product) {
            $table .= '<tr>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($index + 1).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($product->product_name).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($product->brand_name).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($product->model_name).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($product->serial).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($product->handover_acceptance_record_code).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($product->request_description).'</td>';
            $table .= '</tr>';
        }

        $result = '<tr>
                <td style="text-align: center; border: 1px solid black"><b>I. DANH SÁCH THIẾT BỊ CẦN KIỂM TRA SỬA CHỮA - BẢO HÀNH </b></td>
            </tr>';

        $result .= '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Tên thiết bị</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Thương hiệu</b></td>
                <td style="text-align: center; border: 1px solid black; width: 250px"><b>Model</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Serial</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Số BBBGNT hoặc BBXNCV</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Nội dung yêu cầu</b></td>
            </tr>
            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    public function getTableListWrInfomationRequest($objects) {

        $table = '';

        foreach ($objects as $index => $object) {
            $warranty_repair_request = $object->warranty_repair_request;

            $status = array_find_el(WrServiceQuotation::STATUSES, function($el) use ($object) {
                return $el['id'] == $object->status;
            })['name'];

            $table .= '<tr>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($index + 1).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($object->code).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($object->warranty_repair_handle_request->code ?? '').'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($object->customer_name).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($warranty_repair_request ? $warranty_repair_request->employee_create->info->fullname : null ).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($warranty_repair_request ? Carbon::parse($warranty_repair_request->created_at)->format('d/m/Y') : null ).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.($object->employee_create->info->fullname).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.(Carbon::parse($object->created_at)->format('d/m/Y')).'</td>';
            $table .= '<td style="text-align: left; border: 1px solid black">'.$status.'</td>';
            $table .= '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Số phiếu</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Phiếu xử lý</b></td>
                <td style="text-align: center; border: 1px solid black; width: 250px"><b>Khách hàng</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người yêu cầu</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ngày nhận yêu cầu</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người lập</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ngày lập</b></td>
                <td style="text-align: center; border: 1px solid black; width: 180px"><b>Trạng thái</b></td>
            </tr>
            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }
}
