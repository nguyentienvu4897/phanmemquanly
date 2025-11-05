<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Quotation;
use Carbon\Carbon;

class RulerContractPrint
{
    // hàm lấy data xem trước mẫu in màn tạo hợp đồng nguyên tắc
    public function getDataForPreview($data)
    {
        $result = $this->handleDataPrint($data);

        return $result;
    }

    // xử lý data để cho vào in (màn tạo hợp đồng nguyên tắc)
    private function handleDataPrint($data)
    {
        $customer = Customer::query()->findOrFail($data['customer_id']);
        $quotation = Quotation::findOrFail($data['quotation_id']);
        $company_account = CompanyAccount::find($data['company_account_id']);
        $company = auth()->user()->info->company;

        $customer_name = '';

        if ($data['customer_type'] == 1) {
            if ($customer->gara_name) {
                $customer_name = $customer->gara_name;
            } else {
                $customer_name = $customer->fullname;
            }
        }

        $result = [];
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        $result['SO_HOP_DONG'] = '';
        $result['SO_PHU_LUC'] = '';
        $result['KHACH_HANG'] = $data['customer_type'] == 1 ? $customer_name : $data['customer_name'];
        $result['DIA_CHI_KHACH_HANG'] = $data['invoice_export_address'] ?: $data['customer_address'];
        $result['DIEN_THOAI_KHACH_HANG'] = createHolder($quotation->customer_mobile, 40);
        $result['FAX_KHACH_HANG'] = createHolder($quotation->customer_fax, 40, " ");
        $result['STK_KHACH_HANG'] = $data['account_number'] . ($data['bank_name'] ? ' tại ' . mb_strtolower($data['bank_name']) . ($data['bank_branch'] ? ' - Chi nhánh ' . mb_strtolower($data['bank_branch']) : '') : '');
        $result['TK_KH'] = $data['account_number'];
        $result['TEN_TK_KH'] = $data['account_name'];
        $result['NGAN_HANG_KH'] = $data['bank_name'];
        $result['MST_KHACH_HANG'] = $data['identity_card_number'];
        $result['MST_KHACH_HANG_OPTION'] = $data['customer_type'] == 1 ? '' : 'Mã số thuế : ' . $data['identity_card_number'];
        $result['CMND_KHACH_HANG'] = $data['identity_card_number'];

        $province = Province::query()->find($data['identity_card_place']);
        $result['SO_CCCD_OPTION'] = $data['customer_type'] == 2 ? '' : 'Số CMND/CCCD : ' . $data['identity_card_number'] . (@$data['identity_card_date'] ?
                (', ngày cấp: ' . createHolder(Carbon::parse($data['identity_card_date'])->format('d/m/Y'), 40)) : '') .
            ($province ? (', nơi cấp: ' . $province->name) : '');
        $result['NGAY_CAP_CMND'] = @$data['identity_card_date'] ? createHolder(Carbon::parse($data['identity_card_date'])->format('d/m/Y'), 40) : '';
        $result['NOI_CAP_CMND'] = $province ? $province->name : '';
        $result['NGUOI_DAI_DIEN'] = @$data['deputy_name'] ?? '';
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = @$data['deputy_role'] ?? '';
        $result['NGUOI_THEO_DOI_BEN_A'] = @$data['customer_contact_name'] ?? '';
        $result['CHUC_VU_NGUOI_LIEN_HE'] = $result['CHUC_VU_NGUOI_THEO_DOI_BEN_A'] = $quotation ? ($quotation->contact ? $quotation->contact->role : '') : '';
        $result['NVKD'] = auth()->user()->fullname;
        $result['CHI_TIET_HOP_DONG'] = $this->getProductTable($data['products']);
        $result['VAT'] = $data['vat_percent'] ?? '';
        $result['THUE_VAT'] = @$data['vat_cost'] ? formatCurrency($data['vat_cost']) : '';
        $result['TONG_CONG'] = @$data['payed_cost'] ? formatCurrency($data['payed_cost']) : '';
        $result['THANH_TIEN'] = @$data['payed_cost'] ? formatCurrency(($data['payed_cost'])) : '';
        $result['BANG_CHU'] =  @$data['payed_cost'] ? ucfirst(convertNumberToWords(($data['payed_cost']))) : '';
        $result['CHI_PHI_VAN_CHUYEN'] = @$data['delivery_cost'] ? formatCurrency($data['delivery_cost']) : '';

        $result['STK_CONG_TY'] = @$company_account ? ($company_account->account_number . ' tại ngân hàng' . str_replace(['NGÂN HÀNG', 'NH'], '', $company_account->bank_name) . ' - Chi nhánh ' . ($company_account->bank_branch)) : '';
        $result['TK_CONG_TY'] = @$company_account ? $company_account->account_number : '';
        $result['TEN_TK_CONG_TY'] = $company_account->account_name ?? '';
        $result['NGAN_HANG_CONG_TY'] = $company_account->bank_name ?? '';
        $result['TEN_CONG_TY'] = $company->name;
        $result['SDT_CONG_TY'] = $company->phone;
        $result['FAX_CONG_TY'] = auth()->user()->info->company->fax;
        $result['DIA_CHI_CONG_TY'] = $company->address;
        $result['MST_CONG_TY'] = $company->tax_code;
        $result['LOGO'] = auth()->user()->info->company->logo;

        return $result;
    }

    // lấy danh sách sản phẩm (màn tạo hợp đồng nguyên tắc)
    private function getProductTable($products)
    {
        $data = '<div class="page-break"></div><b style="margin-bottom: 10px; display: block">I. HÀNG HÓA - DỊCH VỤ</b>';
        $total_cost = 0;
        foreach ($products as $index => $product) {
            $total_cost += ($product['total_amount'] + $product['extra_cost']);
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td>' .
                '<p>' . $product['product_name'] . '</p>' .
                '<p>Model: ' . $product['model_name'] . '</p>' .
                '<p>Thương hiệu: ' . $product['brand_name'] . '</p>' .
                '<p>Xuất xứ: ' . $product['origin_name'] . '</p>' .
                '</td>';
            $data = $data . '<td>' . formatCurrency($product['quantity']) . " " . $product['unit_name'] . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product['adjusted_price'] + $product['extra_cost'] / $product['quantity']) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product['total_amount'] + $product['extra_cost']) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . ($product['guarantee_data'] ?? '') . '</td>';
            $data = $data . '</tr>';
        }

        $footer = '';
        $footer = $footer . '<tr>
            <td></td>
			<td colspan="3" style="text-align: left"><b>Tổng tiền hàng</b></td>
			<td colspan="1" style="text-align: right"><b>' . formatCurrency($total_cost) . '</b></td>
			<td></td>


            </tr>';

        $table = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 40px"><b>STT</b></td>
                <td style="text-align: center"><b>Tên sản phẩm</b></td>
                <td style="text-align: center"><b>SL</b></td>
                <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                <td style="text-align: center"><b>Bảo hành</b></td>


            </tr>'
            . $data . $footer .
            '</tbody>
        </table>';

        return $table;
    }

    // hàm lấy mẫu in cho mà sửa, chi tiết hợp đồng nguyên tắc
    public function getPrintTemplateTmpAttribute($ruleContract, $templateTmp = null)
    {
        if ($this->isOrder($ruleContract)) {
            if (!$templateTmp) {
                $template = ReportTemplate::where('id', ReportTemplate::DON_HANG)->firstOrFail()->template;
            } else {
                $template = $templateTmp;
            }

            $template = fillReport($template, $ruleContract->print_data);
            $template = clearNull($template);
        } else {
            if (!$templateTmp) {
                $template = $ruleContract->template;
            } else {
                $template = $templateTmp;
            }

            $template = fillReport($template, $ruleContract->print_data);
            $template = clearNull($template);
        }

        return $template;
    }

    private function isOrder($ruleContract)
    {
        return $ruleContract->type == Contract::DON_HANG || $ruleContract->type == Contract::DON_HANG_THANH_LY;
    }

}
