<?php

namespace App\Services\Sale;

use App\Contract;
use App\Employee;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User;

class PrintContractAdditionAnnexService
{
    public $index = 1;

    public function handlePrint($contract)
    {
//        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_BO_SUNG_HOP_DONG_BAN_TO_CHUC)->firstOrFail();
        $template = fillReport($contract['template'], $this->getPrintData($contract));
        $template = clearNull($template);

        return $template;
    }


    public function getPrintData($contract)
    {
        $parent_contract = Contract::query()->findOrFail($contract['parent_contract']['id']);

        $customer = Customer::query()->findOrFail($contract['customer_id']);
        $result = array();
        $result['CHI_TIET'] = $this->getTableData($contract);
        $result['SO_PHU_LUC'] = $contract['code'];
        $result['SO_HOP_DONG'] = $contract['parent_contract']['code'];
        $result['NGAY'] = Carbon::parse($parent_contract->approved_date)->format('d');
        $result['THANG'] = Carbon::parse($parent_contract->approved_date)->format('m');
        $result['NAM'] = Carbon::parse($parent_contract->approved_date)->format('Y');
        $result['KHACH_HANG'] = $parent_contract->customer_type == 1 ? $parent_contract->getGaraName() : $parent_contract->customer_name;
        $result['DIEN_THOAI_KHACH_HANG'] = $parent_contract['customer_mobile'];
        $result['FAX_KHACH_HANG'] = createHolder($parent_contract['customer_fax'], 40, " ");
        $result['DIA_CHI_KHACH_HANG'] = $parent_contract['invoice_export_address'] ?: $parent_contract->customer_address;
        $result['STK_KHACH_HANG'] = $parent_contract->account_number . ($parent_contract->bank_name ? ' tại ' . mb_strtolower($parent_contract->bank_name) . ($parent_contract->bank_branch ? ' - Chi nhánh ' . mb_strtolower($parent_contract->bank_branch) : '') : '');
        $result['NGAN_HANG_KHACH_HANG'] = mb_strtolower($contract['bank_name']) . ($contract['bank_branch'] ? '- Chi nhánh ' . mb_strtolower($contract['bank_branch']) : '');
        $result['MST_KHACH_HANG'] = $parent_contract['customer_type'] == 1 ? '' : 'Mã số thuế : ' . $parent_contract['identity_card_number'];
        $result['NGAY_KY_HOP_DONG'] = Carbon::parse($parent_contract->approved_date)->format('d/m/Y');
        $result['NGUOI_DAI_DIEN'] = $contract['deputy_name'];
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $contract['deputy_role'];
        $result['NGUOI_THEO_DOI_BEN_A'] = $contract['customer_contact_name'];
        $result['CHUC_VU_NGUOI_THEO_DOI_BEN_A'] = '';

        $result['TEN_CONG_TY'] = $contract['company_name'];
        $result['DIA_CHI_CONG_TY'] = $contract['company_address'];
        $result['FAX_CONG_TY'] = '';
        $result['SDT_CONG_TY'] = $contract['company_phone'];
        $result['STK_CONG_TY'] = $contract['company_account_number'] . ' tại ' . mb_strtolower($contract['company_bank_name']) . ' - Chi nhánh ' . mb_strtolower($contract['company_bank_name']);
        $result['MST_CONG_TY'] = $contract['company_tax_code'];
        $result['NGUOI_DAI_DIEN_CONG_TY'] = Employee::query()->find($contract['approver_id'])->fullname;
        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $contract['approver_role'];
        return $result;
    }

    public function setIndex($val)
    {
        $this->index = $val;
    }

    public function getTableData($contract)
    {
        $data = '';
        $index = 1;
        $data .= $this->getProductTable($contract);
        $data .= $this->getRevenueCostTable($contract, $index);
        $data .= $this->getCostTable($contract, $index);
        $data .= $this->getCostDelivery($contract, $index);
        $data .= $this->getPaymentTable($contract);

        return $data;
    }

    public function getProductTable($contract)
    {
        $data = '';
        $rows = '';
        $total_price = 0;
        $total_qty = 0;
        foreach ($contract['products'] as $key => $product) {
            $rows = $rows . '<tr style="font-size: 20px">';
            $rows = $rows . '<td style="text-align: center">' . ($key + 1) . '</td>';
            $rows = $rows . '<td style="vertical-align: top">' . ($product['product_name']) . '</td>';
            $rows = $rows . '<td style="vertical-align: top">' . ($product['unit_name']) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency($product['quantity']) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency(($product['price'])) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency((($product['price'])) * $product['quantity']) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: center"></td>';
            $rows = $rows . '</tr>';

            $total_price += (($product['total_amount'] + $product['extra_cost']));
            $total_qty += $product['quantity'];
        }

        $footer = '<tr style="font-size: 20px">
                        <td></td>
                        <td style="font-weight: bold">Tổng tiền hàng</td>
                        <td style="font-weight: bold"></td>
                        <td style="font-weight: bold; text-align: right">' . formatCurrency($total_qty) . '</td>
                        <td style="font-weight: bold"></td>
                        <td style="font-weight: bold; text-align: right">' . formatCurrency($total_price) . '</td>
                        <td style="font-weight: bold"></td>
                   </tr>';

        $data .= '<div style="font-weight: bold; font-size: 20px">' . convertToRoman(1) . '. THIẾT BỊ - HÀNG HÓA PHÁT SINH TĂNG</div><br/>';

        $data .= '<table style="width: 100%">
            <thead>
                <tr style="font-size: 20px">
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows . $footer .
            '</tbody>
        </table> <br>';

        return $data;
    }

    public function getRevenueCostTable($contract)
    {
        if (count($contract['revenue_costs'])) {
            $this->setIndex($this->index += 1);
            $data = '';
            $rows = '';
            $total_cost = 0;


            foreach ($contract['revenue_costs'] as $key => $cost) {
                $rows = $rows . '<tr style="font-size: 20px">';
                $rows = $rows . '<td style="text-align: center">' . ($key + 1) . '</td>';
                $rows = $rows . '<td style="vertical-align: top">' . ($cost['name']) . '</td>';
                $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost['total_price']) . '</td>';
                $rows = $rows . '<td style="vertical-align: top; text-align: center">' . ($cost['note']) . '</td>';;
                $rows = $rows . '</tr>';

                $total_cost += $cost['total_price'];
            }

            $footer = '<tr style="font-size: 20px">
                        <td></td>
                        <td style="font-weight: bold">Tổng dịch vụ đi kèm</td>
                        <td style="font-weight: bold; text-align: right">' . formatCurrency($total_cost) . '</td>
                        <td></td>
                   </tr>';

            $data .= '<div style="font-weight: bold; font-size: 20px">' . convertToRoman($this->index) . '. DỊCH VỤ ĐI KÈM PHÁT SINH TĂNG</div><br/>';

            $data .= '<table style="width: 100%">
            <thead>
                <tr style="font-size: 20px">
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên dịch vụ</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
                . $rows . $footer .
                '</tbody>
        </table> <br>';

            return $data;
        }
    }

    public function getCostTable($contract)
    {
        if (count($contract['costs'])) {
            $this->setIndex($this->index += 1);

            $data = '';
            $rows = '';
            $total_cost = 0;

            foreach ($contract['costs'] as $key => $cost) {
                $rows = $rows . '<tr style="font-size: 20px">';
                $rows = $rows . '<td style="text-align: center">' . ($key + 1) . '</td>';
                $rows = $rows . '<td style="vertical-align: top">' . ($cost['name']) . '</td>';
                $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost['total_price']) . '</td>';
                $rows = $rows . '<td style="vertical-align: top; text-align: center">' . ($cost['note']) . '</td>';;
                $rows = $rows . '</tr>';

                $total_cost += $cost['total_price'];
            }

            $footer = '<tr style="font-size: 20px">
                        <td></td>
                        <td style="font-weight: bold">Tổng chi phí khác</td>
                        <td style="font-weight: bold; text-align: right">' . formatCurrency($total_cost) . '</td>
                        <td></td>
                   </tr>';

            $data .= '<div style="font-weight: bold; font-size: 20px">' . convertToRoman($this->index) . '. CHI PHÍ KHÁC PHÁT SINH TĂNG</div><br/>';

            $data .= '<table style="width: 100%">
            <thead>
                <tr style="font-size: 20px">
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên chi phí</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
                . $rows . $footer .
                '</tbody>
        </table> <br>';

            return $data;
        }
    }

    public function getCostDelivery($contract)
    {
        if ($contract['delivery_cost'] > 0) {
            $this->setIndex($this->index += 1);

            $data = '';
            $data .= '<div style="font-weight: bold; font-size: 20px">' . convertToRoman($this->index) . '. VẬN CHUYỂN PHÁT SINH TĂNG</div><br/>';

            $data .= '<table style="width: 100%">
            <tbody>
                <tr style="font-size: 20px">
                <td></td>
                <td>Chi phí vận chuyển</td>
                <td style="text-align: right">' . formatCurrency($contract['delivery_cost']) . '</td>
                 </tr>
            </tbody>
        </table> <br>';

            return $data;
        }

    }

    public function getPaymentTable($contract)
    {
        $data = '';
        $data .= '<div style="font-weight: bold; font-size: 20px">' . convertToRoman($this->index += 1) . '. THANH TOÁN</div><br/>';

        $data .= '<table style="width: 100%; font-size: 20px">

            <tr style="font-weight: bold">
                <td>Tổng giá trị trước điều chỉnh phát sinh tăng</td>
                <td style="text-align: right">' . formatCurrency($contract['contract_value_before_annex']) . '</td>
            </tr>
            <tr style="font-weight: bold">
                <td>Giá trị phát sinh tăng</td>
                <td style="text-align: right">' . formatCurrency($contract['cost_before_vat']) . '</td>
            </tr style="font-weight: bold">
            <tr style="font-weight: bold">
                <td>Thuế VAT giá trị phát sinh tăng</td>
                <td style="text-align: right">' . ($contract['vat_cost'] > 0 ? formatCurrency($contract['vat_cost']) : '' ). '</td>
            </tr style="font-weight: bold">
            <tr style="font-weight: bold">
                <td>Tổng giá trị phát sinh tăng sau VAT</td>
                <td style="text-align: right">' . ( $contract['vat_cost'] > 0 ? formatCurrency($contract['payed_cost'])  : '' ). '</td>
            </tr>
            <tr style="font-weight: bold">
                <td>Tổng giá trị thanh toán sau điều chỉnh tăng</td>
                <td style="text-align: right">' . formatCurrency($contract['contract_value_after_annex']) . '</td>
            </tr>
        </table> <br>';

        $data .= "<p style='text-align: center; font-size: 20px; font-weight: bold'><i>(Bằng chữ: ".ucwords(convertNumberToWords($contract['contract_value_after_annex']))." đồng)</i></p>";
        return $data;
    }
}
