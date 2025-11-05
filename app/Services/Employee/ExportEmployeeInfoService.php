<?php

namespace App\Services\Employee;

use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Department;
use App\Model\Common\EmployeeInfo;

class ExportEmployeeInfoService
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function getDataForPrint()
    {
        $request = $this->request;
        $columns = $request->columns;
        $employees = EmployeeInfo::with(['department']);
        if(!empty($request->department_id) && $request->department_id != 'all') {
            $employees = $employees->where('department_id', $request->department_id);
        }

        if(!empty($request->company_id) && $request->company_id != 'all') {
            $employees = $employees->where('company_id', $request->company_id);
        }

        if(!empty($request->status) && $request->status != 'all') {
            $employees = $employees->where('status', $request->status);
        }

        $employees = $employees->select($columns)->get();


        $result = $this->getPrintData($employees, $columns);

        return $result;
    }

    private function getPrintData($employees, $columns)
    {
        $data_table = '';
        foreach ($employees as $index => $item) {

            $data_table .= '<tr>';
            $data_table .= '<td style="border: 1px solid black;  ">' . ($index + 1) . '</td>';
            if(in_array('fullname', $columns)) {
                $data_table .= '<td style="border: 1px solid black; ">' . str_replace('&', ' &amp;', $item->fullname) . '</td>';
            }
            if(in_array('email', $columns)) {
                $data_table .= '<td style="border: 1px solid black;">' . str_replace('&', ' &amp;', $item->email) . '</td>';
            }
            if(in_array('department_id', $columns)) {
                $data_table .= '<td style="border: 1px solid black;">' . str_replace('&', ' &amp;', $item->department->name ?? '') . '</td>';
            }
            if(in_array('telephone', $columns)) {
                $data_table .= '<td style="border: 1px solid black;">' . str_replace('&', ' &amp;', $item->telephone) . '</td>';
            }
            if(in_array('address', $columns)) {
                $data_table .= '<td style="border: 1px solid black;">' . str_replace('&', ' &amp;', $item->address) . '</td>';
            }
            if(in_array('status', $columns)) {
                $data_table .= '<td style="border: 1px solid black;">' . ($item->status == 1 ? 'Hoạt đông' : 'Khóa') . '</td>';
            }
            $data_table .= '</tr>';
        }

        $table = '<table style="width: 100%;"> <thead><tr>';
        $table .= '<td style="text-align: center; border: 1px solid black;"><b>STT</b></td>';
        if(in_array('fullname', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Tên</b></td>';
        }

        if(in_array('email', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Email</b></td>';
        }

        if(in_array('department_id', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Phòng ban</b></td>';
        }

        if(in_array('telephone', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Số điện thoại</b></td>';
        }

        if(in_array('address', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Địa chỉ</b></td>';
        }

        if(in_array('status', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Trạng thái</b></td>';
        }

        $table .= '</tr></thead><tbody>'.$data_table.'</tbody></table>';

        return $table;
    }
}
