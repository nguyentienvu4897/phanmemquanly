<?php

namespace App\Services\Department;

use App\Model\Accounting\AccountDetail;
use App\Model\Common\Department;

class ExportDepartmentService
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function getDataForPrint()
    {
        $request = $this->request;
        $columns = explode(',', $request->columns);
        if($request->company_id == 'all') {
            $departments = Department::query()->select($columns)->get();
        } else {
            $departments = Department::query()->where('company_id', $request->company_id)->select($columns)->get();
        }

        $result = $this->getPrintData($departments, $columns);

        return $result;
    }

    private function getPrintData($departments, $columns)
    {
        $data_table = '';
        foreach ($departments as $index => $item) {
            $data_table .= '<tr>';
            $data_table .= '<td style="border: 1px solid black;  ">' . ($index + 1) . '</td>';
            if(in_array('code', $columns)) {
                $data_table .= '<td style="border: 1px solid black; ">' . $item->code . '</td>';
            }
            if(in_array('name', $columns)) {
                $data_table .= '<td style="border: 1px solid black;">' . $item->name . '</td>';
            }
            if(in_array('telephone', $columns)) {
                $data_table .= '<td style="border: 1px solid black;">' . $item->telephone . '</td>';
            }
            if(in_array('email', $columns)) {
                $data_table .= '<td style="border: 1px solid black;">' . $item->email . '</td>';
            }
            if(in_array('status', $columns)) {
                $data_table .= '<td style="border: 1px solid black;">' . ($item->status == 1 ? 'Hoạt đông' : 'Khóa') . '</td>';
            }
            $data_table .= '</tr>';
        }

        $table = '<table style="width: 100%;"> <thead><tr>';
        $table .= '<td style="text-align: center; border: 1px solid black;"><b>STT</b></td>';
        if(in_array('code', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Mã phòng ban</b></td>';
        }

        if(in_array('name', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Tên phòng ban</b></td>';
        }

        if(in_array('telephone', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Số điện thoại</b></td>';
        }

        if(in_array('email', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Group email</b></td>';
        }

        if(in_array('status', $columns)) {
            $table .= '<td style="text-align: center; border: 1px solid black;"><b>Trạng thái</b></td>';
        }

        $table .= '</tr></thead><tbody>'.$data_table.'</tbody></table>';

        return $table;
    }
}
