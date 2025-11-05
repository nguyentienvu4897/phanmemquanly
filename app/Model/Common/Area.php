<?php

namespace App\Model\Common;

use App\BaseModel;
use App\Model\Accounting\Bank;
use App\Model\Accounting\BankBranch;
use App\Model\Common\CompanyAccount;
use App\Model\Common\EmployeeInfo;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\Warehouse;
use App\Employee;
use Carbon\Carbon;
use DB;

class Area extends BaseModel
{
    protected $table = 'areas';

    protected $fillable = ['name', 'nation_id', 'nation_name'];

    const HOAT_DONG = 1;
    const KHOA = 0;

    public const STATUSES = [
        [
            'id' => self::HOAT_DONG,
            'name' => 'Hoạt động',
            'type' => 'success'
        ],
        [
            'id' => self::KHOA,
            'name' => 'Khóa',
            'type' => 'danger'
        ],
    ];

    public function provinces()
    {
        return $this->hasMany('App\Model\Common\Province', 'area_id');
    }

    public static function getListData() {
        return self::with([
            'provinces'  => function($q) {
                $q->select(['*', 'id as province_id']);
            },
        ])
        ->get();
    }

    public static function searchByFilter($request)
    {
        $query = self::query();

        if (isset($request->nation_id)) {
            $query->where('nation_id', $request->nation_id);
        }

        if (isset($request->status)) {
            $query->where('status', $request->status);
        }

        if (isset($request->name)) {
            $query->where('name', 'like', '%'.$request->name.'%');
        }

        if (empty($request->order)) {
            $query = $query->orderBy('created_at', 'desc');
        }
        return $query;
    }

    public static function getForSelect() {
        return self::with([
            'provinces'  => function($q) {
                $q->select(['*', 'id as province_id']);
            },
        ])->where('status', 1)->orderBy('name', 'ASC')->get();
    }

    public static function getTableList($data)
    {
        $rows = '';

        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->name)  . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->nation_name) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . $item->employee_create->info->fullname . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' .($item->status ? 'Hoạt động' : 'Khóa') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 280px"><b>Tên khu vực</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 280px"><b>Quốc gia</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }
}
