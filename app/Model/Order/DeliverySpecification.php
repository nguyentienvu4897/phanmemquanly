<?php

namespace App\Model\Order;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Carbon\Carbon;

class DeliverySpecification extends BaseModel
{
    protected $fillable = ['name', 'unit_name', 'unit_id'];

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

    public static function getForSelect() {
		return self::where('status', self::HOAT_DONG)
			->select(['id', 'name', 'unit_name', 'unit_id'])
			->orderBy('name', 'ASC')
			->get();
	}

    public static function searchByFilter($request)
    {
        $query = self::query()->where('company_id', auth()->user()->info->company_id);

        if (isset($request->name)) {
            $query = $query->where('name', 'like', '%'.$request->name.'%');
        }

        return $query;
    }

    public static function getTableList($data)
    {
        $rows = '';

        foreach ($data as $index=>$item) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->name) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->unit_name) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->employee_create->info->fullname . '</td>';
            $rows .= '<td style="border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="border:1px solid black" >' .($item->status ? 'Hoạt động' : 'Khóa') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 450px"><b>Loại hình nộp</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>ĐVT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Người lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Ngày lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }
}

