<?php

namespace App\Services\Sale;

use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;

class PrintSupportAccountingService
{
    protected $accounting;
    protected $print_short;

    public function __construct($accounting, $print_short = false)
    {
        $this->accounting = $accounting;
        $this->print_short = $print_short;
    }

    public function getPrintTemplate()
    {
        $template = ReportTemplate::where('id', ReportTemplate::HACH_TOAN_2)->firstOrFail();

        $template = fillReport($template->template, $this->getPrintData($template));

        return clearNull($template);
    }

    public function getPrintData($template)
    {
        $result = [];
        $arrays = ['BANG_THUC_HIEN_HOP_DONG', 'BANG_PHONG_THUC_HIEN', 'BANG_PHONG_HO_TRO', 'DU_KIEN_KET_QUA_KINH_DOANH'];

        $indexTable = [];

        $i = 0;
        foreach ($arrays as $index => $val) {
            if (str_contains($template->template, $val)) {
                $i += 1;
                $indexTable[$val] = $i;
            } else {
                $indexTable[$val] = null;
            }
        }

        $result['BANG_THUC_HIEN_HOP_DONG'] = $this->basicTable($indexTable['BANG_THUC_HIEN_HOP_DONG'] , $this->print_short);
        $result['BANG_PHONG_THUC_HIEN'] = $this->getDepartmentMainTable($indexTable['BANG_PHONG_THUC_HIEN'], $this->print_short);
        $result['BANG_PHONG_HO_TRO'] = $this->getDepartmentSupportTable($indexTable['BANG_PHONG_HO_TRO'], $this->print_short);

        if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban giám đốc')) {
            if (str_contains($template->template, 'BANG_PHONG_HO_TRO')) {
                $departments = $this->accounting->departments->filter(function ($item) {
                    return !$item->is_main;
                });

                $index = $indexTable['DU_KIEN_KET_QUA_KINH_DOANH'] + (count($departments) -1);
            } else {
                $index = $indexTable['DU_KIEN_KET_QUA_KINH_DOANH'];
            }
            $result['DU_KIEN_KET_QUA_KINH_DOANH'] = $this->getBusinessResult($index, $this->print_short);

        }

        $contract =  $this->accounting->contractable;

        $result['SO_HOP_DONG'] = $contract->code;
        $result['NHAN_VIEN'] = $contract->status == 6 ? $contract->employee_create->info->fullname.'<br>' : $contract->employee_create->info->fullname;
        $result['BO_PHAN'] = $contract->department_name;
        $result['KHACH_HANG'] = $contract->customer_name;
        $result['DAI_DIEN_GIAO_DICH'] = $contract->customer_type == Customer::CA_NHAN ? $contract->customer_name : $contract->customer_contact_name;
        $result['NGUOI_DUYET'] = $contract->status == 6 ?  ($contract->approver->fullname ??  '') . '<br>Đã duyệt'  : ($contract->approver->fullname ??  '');
        $result['GHI_CHU_DUYET_HIEU_LUC'] = $contract->valid_comment ? "Ghi chú duyệt hiệu lực: ".$contract->valid_comment  : "";

        return $result;
    }

    public function basicTable($index, $print_short)
    {
        $accounting = $this->accounting;


        $table = '<table style="width:100%">
                    <tbody>
                            ' . view('sale.support_accounting.print.basic-info', compact('accounting',
                'index', 'print_short'))->render() . '
                    </tbody>
                  </table>';

        return $table;
    }

    public function getDepartmentMainTable($index, $print_short)
    {
        $accounting = $this->accounting;

        $table = '<table style="width:100%">
                    <tbody>
                            ' . view('sale.support_accounting.print.department-main', compact('accounting',
                'index', 'print_short'))->render() . '
                    </tbody>
                  </table>';

        return $table;
    }

    public function getDepartmentSupportTable($index, $print_short)
    {
        $index = $index - 1;
        $accounting = $this->accounting;

        $departments = $accounting->departments->filter(function ($item) {
            return !$item->is_main;
        });
        $table = '';

        foreach ($departments as $department) {
            $index += 1;

            $table .= '<table style="width:100%">
                    <tbody>
                            ' . view('sale.support_accounting.print.department-support', compact('accounting', 'department',
                    'index', 'print_short'))->render() . '
                    </tbody>
                  </table>';
        }

        return $table;
    }

    public function getBusinessResult($index, $print_short)
    {
        $accounting = $this->accounting;

        $table = '<table style="width:100%">
                    <tbody>
                            ' . view('sale.support_accounting.print.business-result', compact('accounting',
                'index', 'print_short'))->render() . '
                    </tbody>
                  </table>';


        return $table;
    }
}
