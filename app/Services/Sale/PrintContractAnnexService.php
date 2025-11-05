<?php

namespace App\Services\Sale;

use App\Employee;
use App\Model\Common\ReportTemplate;
use Carbon\Carbon;

class PrintContractAnnexService
{
    public function handlePrint($contract)
    {
//        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_GIAM_HOP_DONG_BAN_TO_CHUC)->firstOrFail();
        $template = fillReport($contract->template, $this->getPrintData($contract));
        $template = clearNull($template);

        return $template;
    }

    public function getPrintData($contract)
    {
        $result = array();
        $parent_contract = $contract->contract;
        $result['CHI_TIET'] = $this->getTableData($contract);
        $result['SO_PHU_LUC'] = $contract['code'];
        $result['SO_HOP_DONG'] = $parent_contract['code'];
        $result['NGAY'] = Carbon::parse($parent_contract->approved_date)->format('d');
        $result['THANG'] = Carbon::parse($parent_contract->approved_date)->format('m');
        $result['NAM'] = Carbon::parse($parent_contract->approved_date)->format('Y');
        $result['KHACH_HANG'] = $parent_contract->customer_type == 1 ? $parent_contract->getGaraName() : $parent_contract->customer_name;
        $result['DIA_CHI_KHACH_HANG'] = $parent_contract['invoice_export_address'] ?: $parent_contract->customer_address;
        $result['DIEN_THOAI_KHACH_HANG'] = $parent_contract['customer_mobile'];
        $result['FAX_KHACH_HANG'] = createHolder($parent_contract['customer_fax'], 40, " ");
        $result['STK_KHACH_HANG'] = $parent_contract->account_number . ($parent_contract->bank_name ? ' tại ' . mb_strtolower($parent_contract->bank_name) . ($parent_contract->bank_branch ? ' - Chi nhánh ' . mb_strtolower($parent_contract->bank_branch) : '') : '');
        $result['NGAN_HANG_KHACH_HANG'] = mb_strtolower($parent_contract['bank_name']) . ($parent_contract['bank_branch'] ? '- Chi nhánh ' .  mb_strtolower($parent_contract['bank_branch']) : '' );
        $result['MST_KHACH_HANG'] = $parent_contract['customer_type'] == 1 ? '' : 'Mã số thuế : ' . $parent_contract['identity_card_number'];
        $result['NGAY_KY_HOP_DONG'] = Carbon::parse($parent_contract->approved_date)->format('d/m/Y');
        $result['NGUOI_DAI_DIEN'] = $parent_contract['deputy_name'];
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $parent_contract['deputy_role'];
        $result['NGUOI_THEO_DOI_BEN_A'] = $parent_contract['customer_contact_name'];
        $result['CHUC_VU_NGUOI_THEO_DOI_BEN_A'] = '';


        $result['TEN_CONG_TY'] = $parent_contract['company_name'];
        $result['DIA_CHI_CONG_TY'] = $parent_contract['company_address'];
        $result['FAX_CONG_TY'] = $parent_contract->employee_create->info->company->fax;
        $result['SDT_CONG_TY'] = $parent_contract['company_phone'];
        $result['STK_CONG_TY'] = $parent_contract['company_account_number'] . ' tại ' . mb_strtolower($parent_contract['company_bank_name']) . ' - Chi nhánh ' . mb_strtolower($parent_contract['company_bank_name']);
        $result['MST_CONG_TY'] = $parent_contract['company_tax_code'];
        $result['NGUOI_DAI_DIEN_CONG_TY'] = Employee::query()->find($contract['approver_id'])->fullname;
        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $contract['approver_role'];

        return $result;
    }

    public function getTableData($contract) {
        $data = '';
        $data .= $this->getProductTable($contract);
        $data .= $this->getPaymentTable($contract);

        return $data;
    }

    public function getProductTable($contract)
    {
        $data = '';
        $rows = '';
        $total_price = 0;

        foreach ($contract->products as $key => $product) {
            $rows = $rows . '<tr>';
            $rows = $rows . '<td style="text-align: center">' . ($key + 1) . '</td>';
            $rows = $rows . '<td style="vertical-align: top">' . ($product->product_name) . '</td>';
            $rows = $rows . '<td style="vertical-align: top">' . ($product->contract_product->unit_name) . '</td>';
            $rows = $rows . '<td style="vertical-align: top">' . formatCurrency($product->qty) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency(($product->price)) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency(($product->price  * $product->qty)) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: center">' . ($product->contract_product->guarantee_data) . '</td>';
            $rows = $rows . '</tr>';

            $total_price += (($product->price)) * $product->qty;
        }

        $data .= '<div style="font-weight: bold; font-size: 20px">' . convertToRoman(1) . '. THIẾT BỊ - HÀNG HÓA PHÁT SINH GIẢM</div><br/>';

        $data .= '<table style="width: 100%">
            <thead>
                <tr>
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
            . $rows .
            '</tbody>
        </table> <br>';

        return $data;
    }

    public function getPaymentTable($contract)
    {
        $data = '';

        $data .= '<div style="font-weight: bold; font-size: 20px">' . convertToRoman(2) . '. THANH TOÁN</div><br/>';

        $data .= '<table style="width: 100%">

            <tr style="font-weight: bold">
                <td>Tổng giá trị trước điều chỉnh phát sinh giảm</td>
                <td style="text-align: right">'.formatCurrency($contract->contract_value_before_annex).'</td>
            </tr>
            <tr style="font-weight: bold">
                <td>Giá trị phát sinh giảm</td>
                <td style="text-align: right">'.formatCurrency($contract->total_decrease).'</td>
            </tr style="font-weight: bold">
            <tr style="font-weight: bold">
                <td>Thuế VAT giá trị phát sinh giảm</td>
                <td style="text-align: right">'.formatCurrency($contract->vat_cost).'</td>
            </tr style="font-weight: bold">
            <tr style="font-weight: bold">
                <td>Tổng giá trị phát sinh giảm sau VAT</td>
                <td style="text-align: right">'.formatCurrency($contract->total_decrease_after_vat).'</td>
            </tr>
            <tr style="font-weight: bold">
                <td>Tổng giá trị thanh toán sau điều chỉnh giảm</td>
                <td style="text-align: right">'.formatCurrency($contract->contract_value_after_annex).'</td>
            </tr>
        </table> <br>';

        return $data;
    }

}
