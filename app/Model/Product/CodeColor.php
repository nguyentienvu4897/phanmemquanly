<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Carbon\Carbon;

class CodeColor extends BaseModel
{

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
        });
    }

    public static function searchByFilter($request)
    {
        $result = self::select([
            'id',
            'code',
            'name',
            'status',
            'updated_at',
            'created_at',
            'created_by',
            'updated_by'
        ])->with(['employee_create', 'employee_update']);


        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'desc');
        }
        return $result;
    }

    public static function getTableList($data)
    {
        $company = \Auth::user()->info->company;

        $rows = '';

        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->code) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->name) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' .(($item->status == 1) ? 'Hoạt động' : 'Khóa') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . $item->employee_create->info->fullname . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . $item->employee_update->info->fullname . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->updated_at)->format('d/m/Y') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Mã màu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Tên màu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Trạng thái</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 150px"><b>Người lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 150px"><b>Người sửa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Ngày sửa</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'code'])
            ->orderBy('code', 'ASC')
            ->get();
    }

    public static function getForDataSelect() {
        return self::where('status', 1)
            ->orderBy('code', 'ASC')
            ->pluck('name', 'id')
            ->toArray();
    }
}
