<?php

namespace App\Services\Sale;

use App\Employee;
use Carbon\Carbon;

class PrintLiquidationRecordService
{
    protected $record;

    public function __construct($record)
    {
        $this->record = $record;
    }

    public function getPrintTemplate()
    {
        $record = $this->record;

        $template = fillReport($record->print_template, $this->getPrintData($record));

        return clearNull($template);
    }

    public function getPrintData($record)
    {
        $result = [];
        $parent_contract = $record->contractable;

        $result['SO_HOP_DONG'] = $record->contract_code;
        $result['SO_THANH_LY_HD'] = $record->code;
        $result['TEN_CONG_TY'] = $record->employee_create->info->company->name;
        $result['KHACH_HANG'] = $record->customer_name;
        $result['DIA_CHI_KHACH_HANG'] = $record->customer_address;
        $result['STK_KHACH_HANG'] = $parent_contract->account_number;
        $result['NGAN_HANG_KH'] = mb_strtolower($parent_contract['bank_name']) . ($parent_contract['bank_branch'] ? '- Chi nhánh ' .  mb_strtolower($parent_contract['bank_branch']) : '' );
        $result['MST_KHACH_HANG_OPTION'] = $parent_contract['customer_type'] == 1 ? '' : 'Mã số thuế : ' . $parent_contract['identity_card_number'];
        $result['NGUOI_DAI_DIEN'] = $parent_contract['deputy_name'];
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $parent_contract['deputy_role'];
        $result['SO_CCCD_OPTION'] = $parent_contract['customer_type'] == 2 ? '' : 'Số CMND/CCCD : ' . $parent_contract['identity_card_number'] . ($parent_contract['identity_card_date'] ? (', ngày cấp: ' . createHolder(Carbon::parse($parent_contract['identity_card_date'])->format('d/m/Y'), 40)) : '') . ($parent_contract['identity_card_place_province'] ? (', nơi cấp: ' . $parent_contract->identity_card_place_province->name) : '');

        $result['TEN_CONG_TY'] = $parent_contract['company_name'];
        $result['DIA_CHI_CONG_TY'] = $parent_contract['company_address'];
        $result['SDT_CONG_TY'] = $parent_contract['company_phone'];
        $result['STK_CONG_TY'] = $parent_contract['company_account_number'] . ' tại ' . mb_strtolower($parent_contract['company_bank_name']) . ' - Chi nhánh ' . mb_strtolower($parent_contract['company_bank_name']);
        $result['MST_CONG_TY'] = $parent_contract['company_tax_code'];
        $result['NGUOI_DAI_DIEN_CONG_TY'] = Employee::query()->find($parent_contract['approver_id'])->fullname;
        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $parent_contract['approver_role'];

        $result['TONG_GIA_TRI_HD'] = number_format($record['payed_cost']);
        $result['TONG_GIA_TRI_DA_THANH_TOAN'] = number_format($record['total_amount_paid']);
        $result['TONG_GIA_TRI_HD_BANG_CHU'] = ucfirst(convertNumberToWords($record['payed_cost'])) .' đồng';
        $result['TONG_GIA_TRI_DA_THANH_TOAN_BANG_CHU'] = ucfirst(convertNumberToWords($record['total_amount_paid'])). ' đồng';

        if($record['amount_purchaser_fine'] > 0 && $record['amount_seller_fine'] > 0) {
            $order1 = 4;
            $order2 = 5;
        } elseif($record['amount_purchaser_fine'] == 0 && $record['amount_seller_fine'] > 0) {
            $order2 = 4;
        } else {
            $order1 = 4;
            $order2 = 5;
        }

        $result['TONG_GIA_TRI_PHAT_BEN_A'] = $record['amount_purchaser_fine'] > 0 ? $order1.'. Tổng giá trị bên mua vi phạm hợp đồng là:
        ' .number_format($record['amount_purchaser_fine']). ' VNĐ' .'<br> ' . '(Bằng chữ: '. ucfirst(convertNumberToWords($record['amount_purchaser_fine'])) .' đồng) '  : '';
        $result['TONG_GIA_TRI_PHAT_BEN_B'] = $record['amount_seller_fine'] > 0 ? $order2.'. Tổng giá trị bên bán vi phạm hợp đồng là:
        ' .number_format($record['amount_seller_fine']). ' VNĐ' .'<br> ' . '(Bằng chữ: '. ucfirst(convertNumberToWords($record['amount_seller_fine'])) .' đồng)'  : '';

        if($record['amount_purchaser_fine'] > 0 && $record['amount_seller_fine'] > 0) {
            $result['STT_1'] = 6;
            $result['STT_2'] = 7;
        } elseif(($record['amount_purchaser_fine'] > 0 &&  $record['amount_seller_fine'] == 0) || ( $record['amount_purchaser_fine'] == 0 && $record['amount_seller_fine'] > 0) ) {
            $result['STT_1'] = 5;
            $result['STT_2'] = 6;
        } elseif ($record['amount_purchaser_fine'] == 0 && $record['amount_seller_fine'] == 0) {
            $result['STT_1'] = 4;
            $result['STT_2'] = 5;
        }
        $result['TONG_GIA_TRI_HD_PHAI_THANH_TOAN'] = number_format($record['amount_left_to_pay']);
        $result['TONG_GIA_TRI_HD_PHAI_THANH_TOAN_BANG_CHU'] = ucfirst(convertNumberToWords($record['amount_left_to_pay'])) . ' đồng';
        $result['NGAY'] = Carbon::parse($parent_contract['valid_date'])->format('d');
        $result['THANG'] = Carbon::parse($parent_contract['valid_date'])->format('m');
        $result['NAM'] = Carbon::parse($parent_contract['valid_date'])->format('Y');

        return $result;
    }
}
