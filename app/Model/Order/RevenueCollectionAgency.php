<?php

namespace App\Model\Order;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class RevenueCollectionAgency extends BaseModel
{
    protected $fillable = ['revenue_unit_id', 'revenue_unit_code', 'revenue_unit_name', 'treasury_id', 'treasury_code', 'treasury_name', 'status', 'revenue_unit_short_name'];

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

        if (isset($request->revenue_unit_id)) {
            $query->where('revenue_unit_id', $request->revenue_unit_id);
        }

        if (isset($request->treasury_id)) {
            $query->where('treasury_id', $request->treasury_id);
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
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->revenue_unit_code) .' - '. str_replace('&', ' &amp; ', $item->revenue_unit_name) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->treasury_code) .' - '. str_replace('&', ' &amp; ', $item->treasury_name) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->employee_create->info->fullname . '</td>';
            $rows .= '<td style="border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="border:1px solid black" >' .($item->status ? 'Hoạt động' : 'Khóa') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 450px"><b>Đơn vị thu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 450px"><b>Kho bạc</b></td>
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

    public static function getForSelect()
    {
        return RevenueCollectionAgency::query()->select(['id', 'revenue_unit_code', 'revenue_unit_name'])->where('status', 1)->get();
    }

}
