<?php

namespace App\Model\ShippingQuote;

use App\BaseModel;
use App\Constant;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\BuyContract2;
use App\Model\Order\Invoice2;
use App\Model\Order\Port;
use App\Model\Order\ShippingCondition;
// use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class ShippingQuote extends BaseModel
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->department_id = auth()->user()->info->department_id;
                $model->part_id = auth()->user()->info->part_id;
                $model->created_by = auth()->user()->id;
                $model->save();
            }
        });
    }

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Đang tổng hợp giá',
            'type' => 'success'
        ],
        [
            'id' => 3,
            'name' => 'Đã tổng hợp giá',
            'type' => 'success'
        ],
    ];


    public const DANG_TAO = 1;
	public const DANG_TOP_HOP_GIA = 2;
    public const DA_TONG_HOP_GIA = 3;
	public const HUY = 4;

    public function cont() {
        return $this->hasMany(ShippingDetailQuote::class, 'shipping_quote_id', 'id')->where('type_id', 1);
    }

    public function separate() {
        return $this->hasMany(ShippingDetailQuote::class, 'shipping_quote_id', 'id')->where('type_id', 2);
    }

    public function buy_contract2() {
        return $this->belongsTo(BuyContract2::class, 'buy_contract2_id', 'id');
    }

    public function invoice2() {
        return $this->belongsTo(Invoice2::class, 'invoice2_id', 'id');
    }

    public static function searchByFilter($request)
    {
        $select = ['*'];
        $query = self::from('shipping_quotes')
            ->with([
                'employee_create' => withInfo(true),
                'buy_contract2',
                'invoice2',
            ]);

        if (auth()->user()->can('Xem theo tổng công ty')) {
        } else if (auth()->user()->can('Xem theo công ty')) {
            $query->where('company_id', auth()->user()->info->company_id);
        }else $query->where('created_by', auth()->user()->id);


        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->code) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->contract_id) {
            $query->where('buy_contract2_id', $request->contract_id);
        }

        if ($request->invoice_id) {
            $query->where('invoice2_id', $request->invoice_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->startDate) {
            $query->where('created_at', '=>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<=', $request->endDate);
        }

        return $query->orderBy('created_at', 'desc')->select($select);
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_YCVCQT-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncCont($cont) {
        ShippingDetailQuote::where('shipping_quote_id', $this->id)->where('type_id', 1)->delete();
        foreach ($cont as $c) {
            $object = new ShippingDetailQuote();
            $object->type_id = 1;
            $object->shipping_quote_id = $this->id;
            $object->delivery_specification_id = $c['delivery_specification_id'];
            $object->name = $c['name'];
            $object->unit_name = $c['unit_name'];
            $object->unit_id = $c['unit_id'];
            $object->note = $c['note'] ?? '';
            $object->quantity = $c['quantity'];
            $object->save();
        }
    }

    public function syncSeparate($separate) {
        ShippingDetailQuote::where('shipping_quote_id', $this->id)->where('type_id', 2)->delete();
        foreach ($separate as $c) {
            $object = new ShippingDetailQuote();
            $object->type_id = 2;
            $object->delivery_specification_id = $c['delivery_specification_id'];
            $object->shipping_quote_id = $this->id;
            $object->name = $c['name'];
            $object->unit_name = $c['unit_name'];
            $object->unit_id = $c['unit_id'];
            $object->quantity = $c['quantity'];
            $object->note = $c['note'] ?? '';
            $object->save();
        }
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
        ->with([
            'cont' => function ($q) {
                $q->select('id','delivery_specification_id as cont_delivery', 'unit_name', 'name', 'note', 'quantity as qty', 'shipping_quote_id');
            },
            'separate' => function ($q) {
                $q->select('id','delivery_specification_id as cont_delivery', 'name','unit_name', 'note', 'quantity as qty', 'shipping_quote_id');
            },
            'employee_create' => withInfo(true),
        ])->first();

        $object->method = $object->order_shipping_id;
        $object->date_deadline = $object->date_deadline ? Carbon::parse($object->date_deadline)->format('d/m/Y') : '';
        return $object;
    }

    public static function getDataForCopy($id) {
        $object = self::select(['*', 'id as shipping_quote_id'])
        ->where('id', $id)
        ->with([
            'cont' => function ($q) {
                $q->select('id','delivery_specification_id as cont_delivery','unit_name','unit_id', 'name', 'note', 'quantity as qty', 'shipping_quote_id');
            },
            'separate' => function ($q) {
                $q->select('id','delivery_specification_id as cont_delivery','unit_name','unit_id', 'name', 'note', 'quantity as qty', 'shipping_quote_id');
            },
        ])->first();
        $object->shipping_quote_id = $object->id;
        $object->method = $object->order_shipping_id;
        $object->date_deadline = $object->date_deadline ? Carbon::parse($object->date_deadline)->format('d/m/Y') : '';
        $tabs = [];
        $tabs[] = [
            'name' => 'Nhà cung cấp 1',
            'cont_nation' => $object->cont ?? [],
            'cont' => $object->cont ?? [],
            'separate' => $object->separate ?? [],
            'separate_port' => $object->separate ?? []
        ];
        $object->tabs = $tabs;
        return $object;
    }

    public function canEdit() {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
        return true;
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. $item->code .'</td>';
            $rows .= '<td style="border: 1px solid black;r">'. ($item->buy_contract2->code ?? '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($item->invoice2 ? $item->invoice2->code : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($item->delivery_time ?? '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($item->date_deadline ? Carbon::parse($item->date_deadline)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($item->created_at ? Carbon::parse($item->created_at)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px;"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Số phiếu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Invoice</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px;"><b>Thời gian giao</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px;"><b>Hạn báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Người lập</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Ngày lập</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getPrintTable($object, $type) {
        // dd($object);
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['SO_PHIEU'] = $object->code;
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format("d/m/Y");
        $result['HOP_DONG'] = $object->buy_contract2->code;
        $result['CANG_XUAT'] = (Port::where('id', $object->start_port_id)->first())->name;
        $result['INVOICE'] = $object->invoice2 ? $object->invoice2->code : '';
        $result['CANG_NHAP'] = (Port::where('id', $object->end_port_id)->first())->name;
        $result['DELIVERY_TIME'] = $object->delivery_time;
        $result['DELIVERY_ADDRESS'] = $object->address;
        $result['DIEU_KHOAN'] = (ShippingCondition::where('id', $object->delivery_condition_id)->first())->name;
        $result['PHUONG_THUC'] = (Constant::SHIPPING_METHODS[$object->order_shipping_id]);
        $result['HAN_BAO_GIA'] = $object->date_deadline ?? '';
        $result['GHI_CHU'] = $object->note;
        if ($type == 1) {
            $result['CHI_TIET'] = $this->getProductTableByTv($object);
        } else {
            $result['CHI_TIET'] = $this->getProductTableByTa($object);
        }

        return $result;
    }

    public function getProductTableByTv($object) {
        $data = '';

        $data .= '<tr>';
        $data .= '<td style="border: 1px solid black; text-align: center"><b>I</b></td>';
        $data .= '<td style="border: 1px solid black;" colspan="4"><b>Nguyên cont</b></td>';
        $data .= '</tr>';
        foreach ($object->cont as $cont) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center;"></td>';
            $data .= '<td style="border: 1px solid black;">' . $cont->name . '</td>';
            $data .= '<td style="border: 1px solid black; text-align: right;">' . $cont->qty . '</td>';
            $data .= '<td style="border: 1px solid black;">' . $cont->unit_name . '</td>';
            $data .= '<td style="border: 1px solid black;">' . $cont->note . '</td>';
            $data .= '</tr>';
        }
        $data .= '<tr>';
        $data .= '<td style="border: 1px solid black; text-align: center"><b>II</b></td>';
        $data .= '<td style="border: 1px solid black;" colspan="4"><b>Hàng rời, lẻ</b></td>';
        $data .= '</tr>';
        foreach ($object->separate as $separate) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center;"></td>';
            $data .= '<td style="border: 1px solid black;">' . $separate->name . '</td>';
            $data .= '<td style="border: 1px solid black; text-align: right;">' . $separate->qty . '</td>';
            $data .= '<td style="border: 1px solid black;">' . $separate->unit_name . '</td>';
            $data .= '<td style="border: 1px solid black;">' . $separate->note . '</td>';
            $data .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px"><b>Quy cách vận chuyển</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Số lượng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Đơn vị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductTableByTa($object) {
        $data = '';

        $data .= '<tr>';
        $data .= '<td style="border: 1px solid black; text-align: center"><b>I</b></td>';
        $data .= '<td style="border: 1px solid black;" colspan="4"><b>Full container load</b></td>';
        $data .= '</tr>';
        foreach ($object->cont as $cont) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center;"></td>';
            $data .= '<td style="border: 1px solid black;">' . $cont->name . '</td>';
            $data .= '<td style="border: 1px solid black; text-align: right;">' . $cont->qty . '</td>';
            $data .= '<td style="border: 1px solid black;">' . $cont->unit_name . '</td>';
            $data .= '<td style="border: 1px solid black;">' . $cont->note . '</td>';
            $data .= '</tr>';
        }
        $data .= '<tr>';
        $data .= '<td style="border: 1px solid black; text-align: center"><b>II</b></td>';
        $data .= '<td style="border: 1px solid black;" colspan="4"><b>Less than container load</b></td>';
        $data .= '</tr>';
        foreach ($object->separate as $separate) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center;"></td>';
            $data .= '<td style="border: 1px solid black;">' . $separate->name . '</td>';
            $data .= '<td style="border: 1px solid black; text-align: right;">' . $separate->qty . '</td>';
            $data .= '<td style="border: 1px solid black;">' . $separate->unit_name . '</td>';
            $data .= '<td style="border: 1px solid black;">' . $separate->note . '</td>';
            $data .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Serial</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px"><b>Transportation mode</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Quantity</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Unit</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Note</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
