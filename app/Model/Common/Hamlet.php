<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;

class Hamlet extends Model
{
    public function ward()
    {
        return $this->belongsTo('App\Model\Common\Ward','ward_id','id');
    }

    public function setNameAttribute($value)
    {
        // Chuẩn hóa tên sang NFC (ký tự ghép sẵn) != NFD (ký tự cơ bản kết hợp với các dấu)
        $normalized = \Normalizer::normalize($value, \Normalizer::FORM_C);
        $this->attributes['name'] = $normalized;
    }

    public static function searchByFilter($request)
    {
        $hamlets = Hamlet::query();

        if (!empty($request->get('nationality'))) {
            $hamlets = $hamlets->whereHas('ward.district.province.nation', function ($query) use ($request) {
                $query->where('id', $request->get('nationality'));
            });
        }

        if (!empty($request->get('province'))) {
            $hamlets = $hamlets->whereHas('ward.district.province', function ($query) use ($request) {
                $query->where('id', $request->get('province'));
            });
        }

        if (!empty($request->get('district'))) {
            $hamlets = $hamlets->whereHas('ward.district', function ($query) use ($request) {
                $query->where('id', $request->get('district'));
            });
        }

        if (!empty($request->get('ward'))) {
            $hamlets = $hamlets->whereHas('ward', function ($query) use ($request) {
                $query->where('id', $request->get('ward'));
            });
        }

        if (!empty($request->get('name'))) {
            $hamlets = $hamlets->where('name', 'like', '%' . $request->get('name') . '%');
        }

        if ($request->status === 0 || $request->status === '0' || !empty($request->status)) {
            $hamlets = $hamlets->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $hamlets = $hamlets->orderBy('created_at', 'DESC');
        }

        return $hamlets;
    }

    public static function getTableList($data)
    {
        $rows = '';

        foreach ($data as $index => $item) {
            $nation = $item->ward->district->province->nation->name;
            $province = $item->ward->district->province->name;
            $district = $item->ward->district->name;
            $ward = $item->ward->name;
            $status = $item->status == 1 ? 'Hoạt động' : 'Khóa';
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->name) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $ward) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $district) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $province) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $nation) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $status) . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr style="background-color: #0000000d;">
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Tên</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Xã/Phường</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Quận/Huyện/Thị xã</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Tỉnh/Thành phố</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 140px"><b>Quốc gia</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }
}
