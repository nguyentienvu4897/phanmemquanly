<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use Auth;
use \Carbon\Carbon;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\ContractPromotion;
use App\Contract;
use App\Product;
use App\Model\Sale\QuotationProduct;
use App\Model\Sale\ContractHasQuotation;
use App\Model\Sale\ContractProduct;
use App\Model\Product\Unit;
use DB;
use App\Employee;
use App\Model\Common\EmployeeHasRole;
use App\CustomClasses\Report;
use Spatie\Permission\Models\Role;
use App\Model\Sale\Customer;
use App\Model\Common\Config;
use League\Flysystem\File;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ContractAccounting extends Model
{
    protected $table = "contract_accountings";

    public static function getRules()
    {
        return [
            'market_development_percent' => 'required|numeric|min:0|max:100',
            'market_development_cost' => 'required|numeric|min:0|max:999999999',
            'revenue_calculate_percent' => 'required|numeric|min:0|max:100',
            'commission_get_percent' => 'required|numeric|min:0|max:100',
            'tndn_tax' => 'required|numeric|min:0|max:100',
            'cptt_tax' => 'required|numeric|min:0|max:100',
            'valid_comment' => 'required'
        ];
    }

    public function contract()
    {
        return $this->belongsTo('App\Contract', 'contract_id', 'id');
    }

    public function getParentAttribute()
    {
        if ($this->contract) return $this->contract;
    }

    public function calculate($request, $save = true)
    {
        $parent = $this->parent;
        $department = $parent->employee_create->info->department;
        $part = $parent->employee_create->info->part;

        // bổ sung phần thông tin dịch vụ sửa chữa, chi phí
        $total_cost = 0;
        foreach ($parent->products as $product) {
            $total_cost += ($product->price + $product->extra_price) * $product->quantity;
        }

        $costs = $parent->costs;
        $sum_revenue_cost_before_discount = 0;
        $sum_revenue_cost_discount = 0;
        $sum_revenue_cost_discount_rate = 0;
        $revenue_cost_net_price = 0;
        $sum_cost_before_discount = 0;
        $sum_cost_discount = 0;
        $sum_cost_discount_rate = 0;
        $cost_net_price = 0;
        foreach ($costs as $cost) {
            if ($cost->revenue_calculation) {
                $sum_revenue_cost_before_discount += ($cost->price + $cost->value_extra);
                $sum_revenue_cost_discount += $cost->value_discount;
                $sum_revenue_cost_discount_rate += $cost->price * $cost->company_discount_percent / 100;
                $revenue_cost_net_price += $cost->price * (100 - $cost->company_discount_percent) / 100;
            } else {
                $sum_cost_before_discount += ($cost->price + $cost->value_extra);
                $sum_cost_discount += $cost->value_discount;
                $sum_cost_discount_rate += $cost->price * $cost->company_discount_percent / 100;
                $cost_net_price += $cost->price * (100 - $cost->company_discount_percent) / 100;
            }
        }

        $this->cptt_tax = $request->cptt_tax;
        $this->tndn_tax = $request->tndn_tax;
        $this->market_development_percent = $request->market_development_percent;
        $this->market_development_cost = $request->market_development_cost;
        $this->revenue_calculate_percent = $request->revenue_calculate_percent;
        $this->commission_get_percent = $request->commission_get_percent;

        $this->vat_cost_percent = $parent->vat_percent;
        $this->vat_cost = $parent->vat_cost;
        $this->payed_cost = $parent->payed_cost;
        $this->sale_fund_remain = $parent->sale_fund_remain;
        $this->company_cost_price = $parent->company_cost_price;

        // giá công ty công bố
        $this->total_price = $total_cost + $sum_revenue_cost_before_discount + $sum_cost_before_discount + $parent->delivery_cost_before_discount;
        $this->total_cost = $total_cost;
        $this->sum_revenue_cost_before_discount = $sum_revenue_cost_before_discount;
        $this->sum_cost_before_discount = $sum_cost_before_discount;
        $this->delivery_cost_before_discount = $parent->delivery_cost_before_discount;

        // Giảm giá
        $this->total_discount = $parent->sale_invoice + $sum_revenue_cost_discount + $sum_cost_discount + $parent->delivery_cost_discount;
        $this->sale_invoice = $parent->sale_invoice;
        $this->sum_revenue_cost_discount = $sum_revenue_cost_discount;
        $this->sum_cost_discount = $sum_cost_discount;
        $this->delivery_cost_discount = $parent->delivery_cost_discount;

        // Sau giảm giá
        $sum_revenue_cost_after_discount = $sum_revenue_cost_before_discount - $sum_revenue_cost_discount;
        $sum_cost_after_discount = $sum_cost_before_discount - $sum_cost_discount;
        $this->total_after_discount = $parent->total_after_discount;
        $this->cost_after_sale = $parent->cost_after_sale + $sum_revenue_cost_after_discount + $sum_cost_after_discount + $parent->delivery_cost ?: 0;
        $this->sum_revenue_cost_after_discount = $sum_revenue_cost_after_discount;
        $this->sum_cost_after_discount = $sum_cost_after_discount;
        $this->delivery_cost = $parent->delivery_cost ?: 0;

        // Giá trị hợp đồng trước thuế
        $this->cost_before_vat = $parent->cost_before_vat;

        // Định mức đàm phán giá ()
        $product_sale_quota = $total_cost - $parent->product_net_price;
        $this->sale_quota = $product_sale_quota + $sum_revenue_cost_discount_rate + $sum_cost_discount_rate + $parent->delivery_cost ?: 0;
        $this->product_sale_quota = $product_sale_quota;
        $this->sum_revenue_cost_discount_rate = $sum_revenue_cost_discount_rate;
        $this->sum_cost_discount_rate = $sum_cost_discount_rate;
        $this->cost_sale_quota = $parent->cost_sale_quota;

        // Giá net thu về
        $this->net_price = $parent->product_net_price + $revenue_cost_net_price + $cost_net_price;
        $this->product_net_price = $parent->product_net_price;
        $this->revenue_cost_net_price = $revenue_cost_net_price;
        $this->cost_net_price = $parent->cost_net_price;

        // Hoa hồng khách hàng
        $this->commission_cost_percent = $parent->commission_cost_percent;
        $this->commission_cost = $parent->commission_cost;

        // Doanh số vượt trội
        $this->total_extra_cost = $parent->total_extra_cost;

        // Các khoản thu phần Doanh số vượt trội
        $this->take_from_extra = $parent->take_from_extra;
        $this->vat_extra_cost_percent = $parent->vat_extra_cost_percent;
        $this->vat_extra_cost = $parent->vat_extra_cost;
        $this->commission_cost_reduce = $parent->commission_cost_reduce;

        // Trả Doanh số vượt trội
        $this->customer_extra_cost = $parent->customer_extra_cost;

        // Tổng KD phải trả khách hàng
        $this->customer_cost = $parent->customer_cost;

        $this->market_development_tax = round($this->market_development_cost * $this->cptt_tax / 100);
        $this->employee_get_before_tndn = $this->sale_fund_remain - $this->market_development_cost;
        $this->tndn = $this->employee_get_before_tndn < 0 ? 0 : round($this->employee_get_before_tndn * $this->tndn_tax / 100);
        $this->employee_get = $this->employee_get_before_tndn - $this->tndn;
        $this->gain_from_contract = $this->cost_before_vat - $this->market_development_cost - $this->customer_cost - ($this->employee_get >= 0 ? $this->employee_get : 0);
        $this->sale_commission = $this->net_price + ($this->employee_get >= 0 ? 0 : $this->employee_get);
        $this->revenue_calculate = round($this->sale_commission * $this->revenue_calculate_percent / 100);
        $this->commission_get = round($this->sale_commission * $this->commission_get_percent / 100);

        $this->risk_fund = $department->risk_fund;
        $this->risk_fund_amount = round($this->risk_fund * $this->sale_commission / 100);

        $diff = $this->employee_get > 0 ? $this->employee_get : 0;
        $this->diff_department_lead_percent = $department->diff_department_lead_percent;
        $this->diff_part_lead_percent = $part ? $part->diff_part_lead_percent : 0;
        $this->diff_employee_percent = 100 - $this->diff_department_lead_percent - $this->diff_part_lead_percent;

        $this->diff_department_lead_amount = round($this->diff_department_lead_percent * $diff / 100);
        $this->diff_part_lead_amount = round($this->diff_part_lead_percent * $diff / 100);
        $this->diff_employee_amount = round($this->diff_employee_percent * $diff / 100);

        $this->commission_department_lead_percent = $department->commission_department_lead_percent;
        $this->commission_part_lead_percent = $part ? $part->commission_part_lead_percent : 0;
        $this->commission_employee_percent = 100 - $this->commission_department_lead_percent - $this->commission_part_lead_percent;

        $this->commission_department_lead_amount = round($this->commission_department_lead_percent * $this->commission_get / 100);
        $this->commission_part_lead_amount = round($this->commission_part_lead_percent * $this->commission_get / 100);
        $this->commission_employee_amount = round($this->commission_employee_percent * $this->commission_get / 100);

        if ($save) $this->save();
    }

    public function getPrintTemplateAttribute()
    {
        $template = ReportTemplate::where('id', ReportTemplate::HACH_TOAN)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    public function getShortPrintTemplateAttribute()
    {
        $template = ReportTemplate::where('id', ReportTemplate::HACH_TOAN_RUT_GON)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    public static function searchByFilter($request)
    {
        $query = ContractAccounting::query()->with(['contract', 'contract.employee_create', 'contract.employee_create.info']);

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '>', $request->endDate);
        }

        if ($request->created_by) {
            $query->whereHas('contract', function ($sql) use ($request) {
                $sql->where('created_by', $request->created_by);
            });
        }

        if ($request->approver_valid_id) {
            $query->whereHas('contract', function ($sql) use ($request) {
                $sql->where('valid_approver_id', $request->approver_valid_id);
            });
        }

        if ($request->contract_code) {
            $query->whereHas('contract', function ($sql) use ($request) {
                $sql->where('code', 'like', "%$request->contract_code%");
            });
        }
        if ($request->company) {
            $query->whereHas('contract.employee_create.info', function ($sql) use ($request) {
                $sql->where('company_id', $request->company);
            });
        }

        if ($request->department) {
            $query->whereHas('contract.employee_create.info', function ($sql) use ($request) {
                $sql->where('department_id', $request->department);
            });
        }

        if ($request->price_from) {
            $price_from = str_replace(',', '', $request->price_from);
            $query->where('total_price', '>=', $price_from);
        }

        if ($request->price_to) {
            $price_to = str_replace(',', ' ', $request->price_to);
            $query->where('total_price', '<=', $price_to);
        }


        return $query;
    }

    public function getPrintDataAttribute($value)
    {
        $contract = $this->contract;
        $result = [];
        $result['NGAY'] = Carbon::now()->day;
        $result['THANG'] = Carbon::now()->month;
        $result['NAM'] = Carbon::now()->year;
        $result['SO_HOP_DONG'] = $contract->code;
        $result['KHACH_HANG'] = $contract->customer_name;
        $result['DAI_DIEN_GIAO_DICH'] = $contract->customer_type == Customer::CA_NHAN ? $contract->customer_name : $contract->customer_contact_name;
        $result['NGUOI_DAI_DIEN'] = $contract->deputy_name;
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $contract->deputy_role;
        $result['NVKD'] = $contract->employee_create->fullname;
        $result['PHONG_BAN'] = $contract->department_name;
        $result['DIEN_THOAI_NVKD'] = $contract->employee_create->info->telephone;
        $result['GIA_CONG_TY_CONG_BO'] = formatCurrency($this->total_price);
        $result['GIA_CONG_TY_CONG_BO_HANG_HOA'] = formatCurrency($this->total_cost);
        $result['GIA_CONG_TY_CONG_BO_DICH_VU'] = formatCurrency($this->sum_cost_before_discount);
        $result['GIA_CONG_TY_CONG_BO_VAN_CHUYEN'] = formatCurrency($this->delivery_cost_before_discount);
        $result['GIAM_GIA'] = formatCurrency($this->total_discount);
        $result['GIAM_GIA_HANG_HOA'] = formatCurrency($this->sale_invoice);
        $result['GIAM_GIA_DICH_VU'] = formatCurrency($this->sum_cost_discount);
        $result['GIAM_GIA_VAN_CHUYEN'] = formatCurrency($this->delivery_cost_discount);
        $result['GIA_TRI_SAU_GIAM_GIA'] = formatCurrency($this->total_after_discount);
        $result['GIA_TRI_SAU_GIAM_GIA_%'] = truncate_number($this->total_after_discount / $this->total_price * 100, 2);
        $result['GIA_TRI_SAU_GIAM_GIA_HANG_HOA'] = formatCurrency($this->cost_after_sale);
        $result['GIA_TRI_SAU_GIAM_GIA_DICH_VU'] = formatCurrency($this->sum_cost_after_discount);
        $result['GIA_TRI_SAU_GIAM_GIA_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['GIA_TRI_TRUOC_THUE'] = formatCurrency($this->cost_before_vat);
        $result['DINH_MUC_GIAM_GIA'] = formatCurrency($this->sale_quota);
        $result['DINH_MUC_GIAM_GIA_%'] = truncate_number($this->sale_quota / $this->total_price * 100, 2);
        $result['DINH_MUC_GIAM_GIA_HANG_HOA'] = formatCurrency($this->product_sale_quota);
        $result['DINH_MUC_GIAM_GIA_DICH_VU'] = formatCurrency($this->cost_sale_quota);
        $result['GIA_NET'] = formatCurrency($this->net_price);
        $result['GIA_NET_%'] = truncate_number($this->net_price / $this->total_price * 100, 2);
        $result['GIA_NET_HANG_HOA'] = formatCurrency($this->product_net_price);
        $result['GIA_NET_DICH_VU'] = formatCurrency($this->cost_net_price);
        $result['HOA_HONG_%'] = truncate_number($this->commission_cost_percent);
        $result['HOA_HONG'] = formatCurrency($this->commission_cost);
        $result['KHACH_GUI'] = formatCurrency($this->total_extra_cost);
        $result['KHACH_GUI_%'] = truncate_number($this->total_extra_cost / $this->total_price * 100, 2);
        $result['THUE_KHACH_GUI'] = formatCurrency($this->vat_extra_cost);
        $result['THUE_KHACH_GUI_%'] = truncate_number($this->vat_extra_cost_percent);
        $result['HOA_HONG_KHAU_TRU_PHAN_GUI'] = formatCurrency($this->commission_cost_reduce);
        $result['HOA_HONG_KHAU_TRU_PHAN_GUI_%'] = intval($this->total_extra_cost) ? truncate_number($this->commission_cost_reduce / $this->total_extra_cost * 100, 2) : 0;
        $result['CAC_KHOAN_PHAI_THU_PHAN_KHACH_GUI'] = formatCurrency($this->take_from_extra);
        $result['TRA_KHACH_GUI'] = formatCurrency($this->customer_extra_cost);
        $result['KD_TRA_KH'] = formatCurrency($this->customer_cost);
        $result['KD_TRA_KH_%'] = truncate_number($this->customer_cost / $this->cost_before_vat * 100);
        $result['CP_THI_TRUONG_%'] = truncate_number($this->market_development_percent);
        $result['CP_THI_TRUONG'] = formatCurrency($this->market_development_cost);
        $result['THUE_CP_THI_TRUONG_%'] = truncate_number($this->cptt_tax);
        $result['THUE_CP_THI_TRUONG'] = formatCurrency($this->market_development_tax);
        $result['KD_HUONG'] = formatCurrency($this->employee_get_before_tndn);
        $result['TNDN_%'] = truncate_number($this->tndn_tax);
        $result['TNDN'] = formatCurrency($this->tndn);
        $result['CHENH_LECH_KD_HUONG'] = formatCurrency($this->employee_get);
        $result['HOP_DONG_THU_VE'] = formatCurrency($this->gain_from_contract);
        $result['HOP_DONG_THU_VE_%'] = truncate_number($this->gain_from_contract / $this->total_price * 100, 2);
        $result['DOANH_SO_TINH_HOA_HONG'] = formatCurrency($this->sale_commission);
        $result['DOANH_SO_TINH_HOA_HONG_%'] = truncate_number($this->sale_commission / $this->net_price * 100, 2);
        $result['TI_LE_TINH_DOANH_THU'] = formatCurrency($this->revenue_calculate);
        $result['TI_LE_TINH_DOANH_THU_%'] = truncate_number($this->revenue_calculate_percent);
        $result['HOA_HONG_DUOC_HUONG'] = formatCurrency($this->commission_get);
        $result['HOA_HONG_DUOC_HUONG_%'] = truncate_number($this->commission_get_percent);
        $result['CHENH_LECH'] = formatCurrency($this->employee_get > 0 ? $this->employee_get : 0);
        $result['CHENH_LECH_KD_%'] = truncate_number($this->diff_employee_percent);
        $result['CHENH_LECH_KD'] = formatCurrency($this->diff_employee_amount);
        $result['CHENH_LECH_TP_%'] = truncate_number($this->diff_department_lead_percent);
        $result['CHENH_LECH_TP'] = formatCurrency($this->diff_department_lead_amount);
        $result['CHENH_LECH_TBP_%'] = truncate_number($this->diff_part_lead_percent);
        $result['CHENH_LECH_TBP'] = formatCurrency($this->diff_part_lead_amount);
//		$result['HOA_HONG'] = formatCurrency($this->commission_get);
        $result['HOA_HONG_KD_%'] = truncate_number($this->commission_employee_percent);
        $result['HOA_HONG_KD'] = formatCurrency($this->commission_employee_amount);
        $result['HOA_HONG_TP_%'] = truncate_number($this->commission_department_lead_percent);
        $result['HOA_HONG_TP'] = formatCurrency($this->commission_department_lead_amount);
        $result['QUY_THUONG_CUOI_NAM_%'] = truncate_number($this->rick_fund);
        $result['QUY_THUONG_CUOI_NAM'] = formatCurrency($this->rick_fund_amount);
        $result['HOA_HONG_TBP_%'] = truncate_number($this->commission_part_lead_percent);
        $result['HOA_HONG_TBP'] = formatCurrency($this->commission_part_lead_amount);
        $result['QUY_RUI_RO_%'] = truncate_number($this->risk_fund);
        $result['QUY_RUI_RO'] = formatCurrency($this->risk_fund_amount);
        $result['TEN_CONG_TY'] = $contract->company_name;
        $result['GHI_CHU_DUYET'] = $contract->valid_comment;
        $approver = Employee::where('id', $contract->valid_approver_id)
            ->with([
                'roles' => function ($q) {
                    $q->where('employee_has_roles.company_id', auth()->user()->info->company_id)
                        ->orderBy('employee_has_roles.position');
                },
                'info'
            ])
            ->first();
        $result['NGUOI_DUYET'] = $approver->info->fullname;
        $result['CHUC_VU_NGUOI_DUYET'] = $approver->roles[0]->display_name;
        $result['DIEN_THOAI_NGUOI_DUYET'] = $approver->info->telephone;
        return $result;
    }

    public static function exportExcel($data)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Số hợp đồng');
        $sheet->setCellValue('B1', 'Khách hàng');
        $sheet->setCellValue('C1', 'Ngày hiệu lực');
        $sheet->setCellValue('D1', 'Người lập');
        $sheet->setCellValue('E1', 'Người duyệt hiệu lực');
        $sheet->setCellValue('F1', 'Giá trị hợp đồng trước thuế');
        $sheet->setCellValue('G1', 'Giá nét');
        $sheet->setCellValue('H1', 'Tổng KD phải trả KH');
        $sheet->setCellValue('I1', 'Thưởng NVKD');
        $sheet->setCellValue('J1', 'Tổng HĐ thu về');
        $sheet->setCellValue('K1', 'Doanh số tính hoa hồng');
        $sheet->setCellValue('L1', 'Chênh lệch');
        $sheet->setCellValue('M1', 'Hoa hồng được thưởng');
        $sheet->setCellValue('N1', 'Quỹ thưởng cuối năm');

        $cellRange = 'A1:N15000';
        $sheet->getStyle($cellRange)->getFont()->setName('Times New Roman');
        $sheet->getStyle($cellRange)->getAlignment()->setWrapText(true);
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->getColumnDimension('G')->setWidth(30);
        $sheet->getColumnDimension('H')->setWidth(30);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(30);
        $sheet->getColumnDimension('K')->setWidth(30);
        $sheet->getColumnDimension('L')->setWidth(30);
        $sheet->getColumnDimension('M')->setWidth(30);
        $sheet->getColumnDimension('N')->setWidth(30);

        foreach ($data as $i => $record) {
            $index = $i + 1;
            $sheet->setCellValue('A' . $index, $record->contract->code);
            $sheet->setCellValue('B' . $index, $record->contract->customer->code . ' - ' . $record->contract->customer_name);
            $sheet->setCellValue('C' . $index, \Carbon\Carbon::parse($record->created_at)->format("d/m/Y") ?? '');
            $sheet->setCellValue('D' . $index, $record->contract->employee_create ? ($record->contract->employee_create->info->code . ' - ' . $record->contract->employee_create->info->fullname) : null);
            $sheet->setCellValue('E' . $index, $record->contract->valid_approver->info->fullname ?? null);
            $sheet->setCellValue('F' . $index, formatCurrency($record->cost_before_vat));
            $sheet->setCellValue('G' . $index, formatCurrency($record->net_price));
            $sheet->setCellValue('H' . $index, formatCurrency($record->customer_cost));
            $sheet->setCellValue('I' . $index, formatCurrency($record->market_development_tax));
            $sheet->setCellValue('J' . $index, formatCurrency($record->gain_from_contract));
            $sheet->setCellValue('K' . $index, formatCurrency($record->sale_commission));
            $sheet->setCellValue('L' . $index, formatCurrency($record->employee_get));
            $sheet->setCellValue('M' . $index, formatCurrency($record->commission_get));
            $sheet->setCellValue('N' . $index, formatCurrency($record->risk_fund_amount));
        }

        $writer = new Xlsx($spreadsheet);
        $file = 'Hach_toan_' . time() . '_' . randomString(5) . '.xlsx';
        $des = storage_path() . '/exports/' . $file;
        $writer->save($file);
        File::move($file, $des);
        return $des;
    }

    /**
     * @param $contract
     * @param $sum_amount_after_extra
     * @return float[]|int[]
     */
    public static function getDataForAccountingCost($contract, $sum_amount_after_extra)
    {
        $contract_accounting = ContractAccounting::query()->where('contract_id', $contract->id)->first();
        $diff_employee_amount_receive = 0;
        $commission_employee_amount = 0;
        $total = 0;
        $customer_cost = 0;
        if ($contract_accounting) {
            $rate = floatval($contract->cost_after_sale) ? $sum_amount_after_extra / $contract->cost_after_sale : 0;
            $diff_employee_amount_receive = $rate ? $rate * $contract_accounting->diff_employee_amount : 0;
            $commission_employee_amount = $rate ? $rate * $contract_accounting->commission_employee_amount : 0;
            $total = $diff_employee_amount_receive + $commission_employee_amount;
            $customer_cost = $rate ? $rate * $contract_accounting->customer_cost : 0;
        }
        return [
            $diff_employee_amount_receive,
            $commission_employee_amount,
            $total,
            $customer_cost
        ];
    }
}
