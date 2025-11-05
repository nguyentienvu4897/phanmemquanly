<?php

namespace App\Model\Target\Product;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Department;
use App\Model\Product\Manufacture;
use App\Model\Product\Unit;
use App\Model\Target\BusinessTargetCompany;
use App\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use stdClass;

class TargetDevelopProduct extends BaseModel
{
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->department_id = auth()->user()->info->department_id;
                $model->save();
            }
        });
    }

    protected $casts = [
        'config' => 'json'
    ];

	public const DANG_TAO = 1;
	public const CO_HIEU_LUC = 2;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Có hiệu lực',
            'type' => 'success'
        ]
    ];


    public function manufacture () {
        return $this->belongsTo(Manufacture::class, 'manufacture_id', 'id');
    }

    public function company() {
        return $this->belongsTo('App\Model\Common\Company', 'company_id', 'id');
    }

    public function details () {
        return $this->hasMany(TargetDevelopProductDetail::class, 'parent_id', 'id');
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_CTPTSP_" . $this->year;
        $this->save();
    }

    public function canEdit() {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
    }

    public function canCancel () {
        return $this->status == 2 && $this->created_by == auth()->user()->id;
    }

    public static function searchByFilter($request) {
        $result = TargetDevelopProduct::query()
            ->with([
                'employee_create' => withInfo(true),
                'details'
            ]);

        if (auth()->user()->can('Xem chỉ tiêu phát triển sản phẩm - theo tổng công ty')) {
        } else if (auth()->user()->can('Xem chỉ tiêu phát triển sản phẩm - theo công ty')) {
            $result->where('company_id', auth()->user()->info->company_id);
        } else $result = $result->where('created_by', Auth::user()->id);


        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->year)) {
            $result = $result->where('year', $request->year);
        }

        if ($request->status) {
            $result = $result->where('status', $request->status);
        }

        if ($request->manufacture_id) {
            $result = $result->where('manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $ids = TargetDevelopProductDetail::query()->where('department_id', $request->department)->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        return $result->orderBy('created_at', 'desc');
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Xem chỉ tiêu phát triển sản phẩm - theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        if (Auth::user()->can('Xem chỉ tiêu phát triển sản phẩm - theo tổng công ty')) return true;
        return false;
    }


    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'manufacture',
                'details.product'
            ])
            ->first();
        foreach ($object->details as $detail) {
            $detail->units = $detail->product->units_info;
        }
        return $object;
    }

    public function syncDetails($details) {
        TargetDevelopProductDetail::where('parent_id', $this->id)->delete();
        foreach ($details as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $object = new TargetDevelopProductDetail();
            $object->parent_id = $this->id;
            $object->product_id = $p['product_id'];
            $object->product_name = $product->name;
            $object->product_code = $product->code;
            $object->unit_id = $unit->id;
            $object->unit_name = $unit->name;
            $object->qty = $p['qty'];
            $object->min_revenue = $p['min_revenue'];
            $object->coefficient = $p['coefficient'];
            $object->department_id = $p['department_id'];
            $object->quarter_1 = $p['quarter_1'] ?? 0;
            $object->quarter_2 = $p['quarter_2'] ?? 0;
            $object->quarter_3 = $p['quarter_3'] ?? 0;
            $object->quarter_4 = $p['quarter_4'] ?? 0;
            $quarter_1 = null;
            $quarter_2 = null;
            $quarter_3 = null;
            $quarter_4 = null;
            if ($object->quarter_1) {
                $quarter_1 = current(array_filter($this->config, function ($val) {
                    return $val['period'] == 1;
                }));
            }
            if ($object->quarter_2) {
                $quarter_2 = current(array_filter($this->config, function ($val) {
                    return $val['period'] == 2;
                }));
            }
            if ($object->quarter_3) {
                $quarter_3 = current(array_filter($this->config, function ($val) {
                    return $val['period'] == 3;
                }));
            }
            if ($object->quarter_4) {
                $quarter_4 = current(array_filter($this->config, function ($val) {
                    return $val['period'] == 4;
                }));
            }
            $start_date = $quarter_1['date_from'] ?? $quarter_2['date_from'] ?? $quarter_3['date_from'] ?? $quarter_4['date_from'];
            $end_date = $quarter_4['date_to'] ?? $quarter_3['date_to'] ?? $quarter_2['date_to'] ?? $quarter_1['date_to'];
            $object->start_date = Carbon::createFromFormat('d/m/Y', $start_date)->format('Y-m-d');
            $object->end_date = Carbon::createFromFormat('d/m/Y', $end_date)->format('Y-m-d');

            $object->save();
        }
    }


    public static function getListTableAttribute($objects) {
        $data = '';
        foreach ($objects as $index => $object) {
            if (isset($object->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($object) {
                    return $el['id'] == $object->status;
                });
            }
            $data = $data.'<tr>';
            $data = $data.'<td style="border: 1px solid black; text-align: center;">'.($index + 1).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: left;">'.($object->code).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->manufacture ? $object->manufacture->name : '').'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: center">'.($object->year).'</td>';
            $data = $data.'<td style="border: 1px solid black">'.($object->employee_create->fullname).'</td>';
            $data = $data.'<td style="border: 1px solid black; text-align: right">'.(Carbon::parse($object->created_at)->format('d/m/Y')).'</td>';
            $data = $data.'<td style="border: 1px solid black;">'.($status ? $status['name'] : '').'</td>';
            $data = $data.'</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Mã</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Hãng sản xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Năm</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Người lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Ngày lập</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';
        return $result;
    }

    public static function getPrintDataAttribute($object)
    {
        $result = [];
        $result['SO_PHIEU'] = $object->code;
        $result['NAM'] = $object->year;
        $result['HANG_SAN_XUAT'] = $object->manufacture ? $object->manufacture->name : '';
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');
        $result['CHI_TIET'] = (new TargetDevelopProduct())->getProductTableAttribute($object);

        return $result;
    }

    public function getProductTableAttribute($object) {
        $data = '';
        foreach ($object->details as $index => $detail) {
            $data = $data.'<tr>';
            $data = $data.'<td class="v-align-middle" style="border: 1px solid black; text-align: center;" >'.($index + 1).'</td>';
            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$detail->product_name.'</td>';
            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$detail->product_code.'</td>';
            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;">'.$detail->unit_name.'</td>';
            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($detail->qty).'</td>';
            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($detail->min_revenue).'</td>';
            $data = $data.'<td class="v-align-middle" style="text-align: right; border: 1px solid black;">'.formatCurrency($detail->coefficient).'</td>';
            $data = $data.'<td class="v-align-middle" style="border: 1px solid black;" >'.$detail->department->name.'</td>';
            $data = $data.'<td class="v-align-middle" style="text-align: center; border: 1px solid black;">'.($detail->quarter_1 ? '<span>Quý 1</span><br>' : '').($detail->quarter_2 ? '<span>Quý 2</span><br>' : '').($detail->quarter_3 ? '<span>Quý 3</span><br>' : '').($detail->quarter_4 ? '<span>Quý 4</span><br>' : '').'</td>';
            $data = $data.'</tr>';
        }

        $result = '<table style="width: 100%; font-size: 14px;">
            <thead>
            <tr>
                <th style="text-align: center; border: 1px solid black;" rowspan="2">STT</th>
                <th style="text-align: center; border: 1px solid black;" rowspan="2">Tên hàng</th>
                <th style="text-align: center; border: 1px solid black;" rowspan="2">Mã hàng</th>
                <th style="text-align: center; border: 1px solid black;" rowspan="2">ĐVT</th>
                <th style="text-align: center; border: 1px solid black;" rowspan="2">Số lượng</th>
                <th style="text-align: center; border: 1px solid black;" rowspan="2">DSTC tối thiểu</th>
                <th style="text-align: center; border: 1px solid black;" rowspan="2">Hệ số thưởng</th>
                <th style="text-align: center; border: 1px solid black;" colspan="2">Phòng ban phát triển</th>
            </tr>
            <tr>
                <td style="text-align: center; border: 1px solid black;"><b>Tên phòng</b></td>
                <td style="text-align: center; border: 1px solid black;"><b>Quý áp dụng</b></td>
            </tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';

        return $result;
    }
}
