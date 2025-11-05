<?php

namespace App\Model\Order;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Carbon\Carbon;

class ImportExportType extends BaseModel
{
    protected $fillable = ['code', 'type_name', 'combined_declaration', 'instruct_using', 'status', 'note'];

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

    public static function searchByFilter($request)
    {
        $query = self::query()->where('company_id', auth()->user()->info->company_id);

        if (isset($request->combined_declaration)) {
            $query->where('combined_declaration', $request->combined_declaration);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->type_name)) {
            $query->where('type_name', 'like', '%'.$request->type_name.'%');
        }

        if (empty($request->order)) {
            $query = $query->orderBy('created_at', 'desc');
        }
        return $query;
    }

    public static function getTableList($data)
    {
        $rows = '';

        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->code) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->type_name) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center"><input class="border-checkbox" type="checkbox" '.($item->combined_declaration ? 'checked' : '').' disabled></td>';
            $rows .= '<td style="border:1px solid black" >' . $item->instruct_using . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->note)  . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->employee_create->info->fullname . '</td>';
            $rows .= '<td style="border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="border:1px solid black" >' .($item->status ? 'Hoạt động' : 'Khóa') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px"><b>Mã loại hình</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px"><b>Tên loại hình</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Khai kết hợp</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Hướng dẫn sử dụng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Ghi chú</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Người lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Ngày lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function getForSelect()
    {
        return ImportExportType::query()->where('status', 1)->select('id', 'type_name', 'code')->get();
    }


}
