<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;

class WarehouseWarning extends BaseModel
{
    /**
     * @return BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public static function searchByFilter($request)
    {
        $query = self::query();

        if (!empty($request->product_name)) {
            $query->where('product_name', 'like', '%' . $request->product_name . '%');
        }

        if (!empty($request->product_code)) {
            $query->where('product_code', 'like', '%' . $request->product_code . '%');
        }

        if (!empty($request->brands)) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->whereIn('brand_id', $request->brands);
            });
        }

        if (!empty($request->manufactures)) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->whereIn('manufacture_id', $request->manufactures);
            });
        }

        $query->orderBy('id', 'desc');
        return $query;
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. $item->product_name .'</td>';
            $rows .= '<td style="border: 1px solid black;r">'. ($item->model_name ?? '') .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($item->product_code ?? '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px;"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Tên hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Model</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Mã hàng</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
    
}
