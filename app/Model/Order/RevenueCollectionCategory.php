<?php

namespace App\Model\Order;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Carbon\Carbon;

class RevenueCollectionCategory extends BaseModel
{
    protected $fillable = ['parent_id', 'type_name', 'account_number', 'subsection_code'];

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

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    public function child()
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    public static function searchByFilter($request)
    {
        $query = self::query()->with('child')->where('parent_id', null)->where('company_id', auth()->user()->info->company_id);

        $query = $query->get();
        $objects = collect();
        $parent_index = 1;
        foreach ($query as $key => $item) {
            if ($item->parent == null) {
                $item->index = $parent_index;
                $objects->push($item);
            }
            $child_index = 1;
            foreach ($item->child as $key => $c) {
                if ($item->id == $c->parent_id) {
                    $c->index = $parent_index.'.'.$child_index;
                    $objects->push($c);
                }
                $child_index++;
            }
            $parent_index++;
        }

        if (isset($request->type_name)) {
            $filteredObjects = collect();
            foreach ($objects as $item) {
                if (str_contains($item->type_name, $request->type_name)) {
                    $filteredObjects->push($item);
                }
            }
            $objects = $filteredObjects;
        }

        return $objects;
    }

    public static function getForSelect($types = null)
    {
        $result = self::query()->where('parent_id', null);

        return $result->select(['id', 'type_name', 'account_number', 'subsection_code'])
            ->orderBy('type_name', 'ASC')
            ->get();
    }

    public static function getTableList($data)
    {
        $rows = '';

        foreach ($data as $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . $item->index . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->type_name) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->account_number . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->subsection_code . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 450px"><b>Loại hình nộp</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Tài khoản</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Mã tiểu mục</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }
}
