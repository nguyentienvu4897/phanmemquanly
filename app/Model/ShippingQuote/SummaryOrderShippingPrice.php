<?php

namespace App\Model\ShippingQuote;

use App\BaseModel;
use App\Constant;
use App\Model\Accounting\Cost;
use App\Model\Order\BuyContract2;
use App\Model\Order\Invoice2;
use App\Model\Order\Port;
use App\Model\Order\ShippingCondition;
use App\Model\Sale\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SummaryOrderShippingPrice extends BaseModel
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
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 4,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];


    public const DANG_TAO = 1;
	public const CHO_DUYET = 2;
    public const DA_DUYET = 3;
	public const DA_HUY = 4;

    public function shipping_prices() {
        return $this->belongsTo(SummaryShippingPrice::class, 'summary_shipping_prices_id', 'id');
    }

    public function shipping_supplier() {
        return $this->belongsTo(SummaryShippingSupplierPrice::class, 'summary_shipping_supplier_prices_id', 'id');
    }

    public static function searchByFilter($request)
    {
        $select = ['*'];
        $query = self::from('summary_order_shipping_prices')
            ->with([
                'employee_create' => withInfo(true),
                'shipping_supplier',
                'shipping_prices' => function($query){
                    return $query->with([
                        'buy_contract2',
                        'invoice2',
                    ]);
                },
            ]);
            if ($request->type == 'approve' && Auth::user()->can('Lập đơn hàng vận chuyển quốc tế')) {
                $query = $query->whereIn('status', [self::CHO_DUYET]);
            }  else if (auth()->user()->can('Xem theo tổng công ty')) {
            } else if (auth()->user()->can('Xem theo công ty')) {
                $query->where('company_id', auth()->user()->info->company_id);
            }else $query->where('created_by', auth()->user()->id);

        if ($request->code) {
            $query->where('code', $request->code);
        }

        if ($request->approved_by) {
            $query->where('approved_by', $request->approved_by);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if($request->supplier_id){
            $query->whereHas('shipping_supplier', function ($subquery) use ($request) {
                $subquery->where('name', $request->supplier_id);
            });
        }

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->contract_id) {
            $contract_id = $request->contract_id;
            $query->whereHas('shipping_prices.buy_contract2', function ($subquery) use ($contract_id) {
                $subquery->where('id', $contract_id);
            });
        }

        if ($request->invoice_id) {
            $invoice_id = $request->invoice_id;
            $query->whereHas('shipping_prices.invoice2', function ($subquery) use ($invoice_id) {
                $subquery->where('id', $invoice_id);
            });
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
        $this->code = auth()->user()->info->company->code . "_DHVCQT-".generateCode(5, $this->id);
        $this->save();
    }

    public static function getDataForEdit($object) {
        $summary_shipping_supplier_prices_id = $object->summary_shipping_supplier_prices_id;
        $object = self::where('id', $object->id)->with([
            'shipping_prices' => function ($q) use ($summary_shipping_supplier_prices_id) {
                $q->select(['*', 'id as summary_shipping_prices_id'])
                ->with([
                    'tabs' => function ($t) use ($summary_shipping_supplier_prices_id) {
                        $t->with([
                            'cont_nation' => function($q) {
                                $q->select('*', 'quantity as qty', 'delivery_specification_id as cont_delivery')
                                ->with('fees');
                            },
                            'cont' => function($q) {
                                $q->select('*', 'quantity as qty', 'delivery_specification_id as cont_delivery')
                                ->with('fees');
                            },
                            'separate' => function($q) {
                                $q->select('*', 'quantity as qty', 'delivery_specification_id as cont_delivery')
                                ->with('fees');
                            },
                            'separate_port' => function($q) {
                                $q->select('*', 'quantity as qty', 'delivery_specification_id as cont_delivery')
                                ->with('fees');
                            },
                        ])->where('summary_shipping_supplier_prices.id', $summary_shipping_supplier_prices_id)->first();
                    },
                ]);
            }
            ])->first();
        // Get suppliers
        $supplier = Supplier::find($object->shipping_prices->supplier_id);
        $supliers[] = [
            'id' => $supplier->id ?? '',
            'name' => $supplier->fullname ?? ''
        ];
        $object->shipping_prices->supliers = $supliers;
        $object->shipping_prices->method = $object->shipping_prices->order_shipping_id;
        $object->shipping_prices->date_deadline = $object->shipping_prices->date_deadline ? Carbon::parse($object->shipping_prices->date_deadline)->format('d/m/Y') : '';
        $object->shipping_prices->summary_shipping_supplier_prices_id = $object->shipping_prices->tabs ? $object->shipping_prices->tabs[0]->id : '';
        return $object;
    }

    public function canEdit() {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
    }

    public function canView() {
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Lập đơn hàng vận chuyển quốc tế')) return true;
        return false;
    }

    public function canApprove() {
        if ($this->status == 2 && Auth::user()->can('Lập đơn hàng vận chuyển quốc tế')) return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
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
            $supplier = '';
            if ($item->shipping_prices) {
                $supplier = Supplier::find($item->shipping_prices->supplier_id);
                $supplier = $supplier->fullname ?? '';
            }
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black;text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. $item->code .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. $supplier .'</td>';
            $rows .= '<td style="border: 1px solid black;r">'. ($item->shipping_prices->buy_contract2->code ?? '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($item->shipping_prices->invoice2 ? $item->shipping_prices->invoice2->code : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. formatCurrency($item->price_before_vat) .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($item->created_at ? Carbon::parse($item->created_at)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px;"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Số đơn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px;"><b>NCC vẫn chuyển</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Invoice</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Tổng tiền</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px;"><b>Người lập</b></td>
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

    public function getPrintTable($object) {
        // dd($object);
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['SO_PHIEU'] = $object->code;
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format("d/m/Y");
        $result['TONG_HOP_GVC'] = $object->shipping_prices->code;
        $result['NHA_CUNG_CAP'] = array_find_el($object->shipping_prices->supliers, function($el) use ($object) {
            return $el['id'] == $object->shipping_prices->supplier_id;
        })['name'];
        $result['DON_VI_TIEN'] = $object->shipping_prices->currency_id;
        $result['INVOICE'] = '';
        $result['HOP_DONG'] = '';
        if (isset($object->shipping_prices->buy_contract2_id)) {
            $buy_contract2 = BuyContract2::getDataForInvoice($object->shipping_prices->buy_contract2_id);
            $result['HOP_DONG'] = $buy_contract2 ? $buy_contract2->code : '';
        }
        if (isset($object->shipping_prices->invoice2_id)) {
            $invoice2 = Invoice2::getDataForShow($object->shipping_prices->invoice2_id);
            $result['HOP_DONG'] = $invoice2 ? $invoice2->buy_contract2_code : '';
            $result['INVOICE'] = $invoice2 ? $invoice2->code : '';
        }
        $result['CANG_XUAT'] = (Port::where('id', $object->shipping_prices->start_port_id)->first()) ? (Port::where('id', $object->shipping_prices->start_port_id)->first())->name : '';
        $result['CANG_NHAP'] = (Port::where('id', $object->shipping_prices->end_port_id)->first()) ? (Port::where('id', $object->shipping_prices->end_port_id)->first())->name : '';
        $result['DELIVERY_TIME'] = $object->shipping_prices->delivery_time;
        $result['DELIVERY_ADDRESS'] = $object->shipping_prices->address;
        $shipping_condition = ShippingCondition::where('id', $object->shipping_prices->delivery_condition_id)->first();
        $result['DIEU_KHOAN'] = $shipping_condition->code .' - '. $shipping_condition->name;
        $result['PHUONG_THUC'] = (Constant::SHIPPING_METHODS[$object->shipping_prices->order_shipping_id]);
        $result['HAN_BAO_GIA'] = $object->shipping_prices->date_deadline;
        $result['GHI_CHU'] = $object->shipping_prices->note;
        $result['TITLE'] = 'ĐƠN HÀNG VẬN CHUYỂN QUỐC TẾ';
        $result['type'] = 'delivery_international_order';
        $result['CHI_TIET'] = $this->getProductTableByDetail($object);
        $result['COLSPAN'] = 6;

        return $result;
    }

    public function getProductTableByDetail($object) {
        $result = '';
        $result_ = '';
        foreach ($object->shipping_prices->tabs as $tab) {
            $data = '';
            if (isset($tab->supplier_id)) {
                $suppliers = Supplier::getForSelect();
                $name = $suppliers->first(function ($val) use ($tab) {
                    return $val->id == $tab->supplier_id;
                })->fullname;
            }
            $sum_cont_nation = $tab->cont_nation->reduce(function ($acc, $cur) {
                return $cur->fees->reduce(function ($acc1, $cur1) use ($cur) {
                    return $acc1 + ($cur1->price * $cur->qty);
                }, $acc);
            }, 0);
            $sum_cont = $tab->cont->reduce(function ($acc, $cur) {
                return $cur->fees->reduce(function ($acc1, $cur1) use ($cur) {
                    return $acc1 + ($cur1->price * $cur->qty);
                }, $acc);
            }, 0);
            $sum_separate = $tab->separate->reduce(function ($acc, $cur) {
                return $cur->fees->reduce(function ($acc1, $cur1) use ($cur) {
                    return $acc1 + ($cur1->price * $cur->qty);
                }, $acc);
            }, 0);
            $sum_separate_port = $tab->separate_port->reduce(function ($acc, $cur) {
                return $cur->fees->reduce(function ($acc1, $cur1) use ($cur) {
                    return $acc1 + ($cur1->price * $cur->qty);
                }, $acc);
            }, 0);
            $sum_in_cont = $sum_cont_nation + $sum_cont;
            $sum_in_separate = $sum_separate + $sum_separate_port;
            $total_sum_fee = $sum_in_cont + $sum_in_separate;

            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black;"><b>I</b></td>';
            $data .= '<td style="border: 1px solid black;"><b>Nguyên cont</b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_in_cont).'</b></td>';
            $data .= '</tr>';
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black;"><b>1</b></td>';
            $data .= '<td style="border: 1px solid black;"><b>Phí quốc tế</b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont_nation).'</b></td>';
            $data .= '</tr>';
            foreach ($tab->cont_nation as $index => $cont) {
                $sum_cont_fees = $cont->fees->reduce(function ($acc, $cur) use ($cont) {
                    return $acc + ($cur['price'] * $cont['qty']);
                }, 0);
                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black;"><b>1.'.($index +1).'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>'.$cont->name.'</b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($cont->qty).'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>'.$cont->unit_name.'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont_fees).'</b></td>';
                $data .= '</tr>';
                foreach ($cont->fees as $indexItem => $item) {
                    $cost = Cost::findOrFail($item->cost_id);
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;">1.'.($index + 1).'.'.($indexItem + 1).'</td>';
                    $data .= '<td style="border: 1px solid black;">'.$cost->name.'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($cont->qty).'</td>';
                    $data .= '<td style="border: 1px solid black;">'.$cont->unit_name.'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price).'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price * $cont->qty).'</td>';
                    $data .= '</tr>';
                }
            }
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black;"><b>2</b></td>';
            $data .= '<td style="border: 1px solid black;"><b>Phí tại cảng</b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont).'</b></td>';
            $data .= '</tr>';
            foreach ($tab->cont as $index => $cont) {
                $sum_cont_fees = $cont->fees->reduce(function ($acc, $cur) use ($cont) {
                    return $acc + ($cur['price'] * $cont['qty']);
                }, 0);
                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black;"><b>2.'.($index +1).'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>'.$cont->name.'</b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($cont->qty).'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>'.$cont->unit_name.'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont_fees).'</b></td>';
                $data .= '</tr>';
                foreach ($cont->fees as $indexItem => $item) {
                    $cost = Cost::findOrFail($item->cost_id);
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;">2.'.($index + 1).'.'.($indexItem + 1).'</td>';
                    $data .= '<td style="border: 1px solid black;">'.$cost->name.'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($cont->qty).'</td>';
                    $data .= '<td style="border: 1px solid black;">'.$cont->unit_name.'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price).'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price * $cont->qty).'</td>';
                    $data .= '</tr>';
                }
            }

            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black;"><b>II</b></td>';
            $data .= '<td style="border: 1px solid black;"><b>Hàng rời, lẻ</b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_in_separate).'</b></td>';
            $data .= '</tr>';
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black;"><b>1</b></td>';
            $data .= '<td style="border: 1px solid black;"><b>Phí quốc tế</b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_separate).'</b></td>';
            $data .= '</tr>';
            foreach ($tab->separate as $index => $cont) {
                $sum_cont_fees = $cont->fees->reduce(function ($acc, $cur) use ($cont) {
                    return $acc + ($cur['price'] * $cont['qty']);
                }, 0);
                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black;"><b>1.'.($index +1).'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>'.$cont->name.'</b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($cont->qty).'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>'.$cont->unit_name.'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont_fees).'</b></td>';
                $data .= '</tr>';
                foreach ($cont->fees as $indexItem => $item) {
                    $cost = Cost::findOrFail($item->cost_id);
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;">1.'.($index + 1).'.'.($indexItem + 1).'</td>';
                    $data .= '<td style="border: 1px solid black;">'.$cost->name.'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($cont->qty).'</td>';
                    $data .= '<td style="border: 1px solid black;">'.$cont->unit_name.'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price).'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price * $cont->qty).'</td>';
                    $data .= '</tr>';
                }
            }
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black;"><b>2</b></td>';
            $data .= '<td style="border: 1px solid black;"><b>Phí tại cảng</b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black;"><b></b></td>';
            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_separate_port).'</b></td>';
            $data .= '</tr>';
            foreach ($tab->separate_port as $index => $cont) {
                $sum_cont_fees = $cont->fees->reduce(function ($acc, $cur) use ($cont) {
                    return $acc + ($cur['price'] * $cont['qty']);
                }, 0);
                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black;"><b>2.'.($index +1).'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>'.$cont->name.'</b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($cont->qty).'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>'.$cont->unit_name.'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont_fees).'</b></td>';
                $data .= '</tr>';
                foreach ($cont->fees as $indexItem => $item) {
                    $cost = Cost::findOrFail($item->cost_id);
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;">2.'.($index + 1).'.'.($indexItem + 1).'</td>';
                    $data .= '<td style="border: 1px solid black;">'.$cost->name.'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($cont->qty).'</td>';
                    $data .= '<td style="border: 1px solid black;">'.$cont->unit_name.'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price).'</td>';
                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price * $cont->qty).'</td>';
                    $data .= '</tr>';
                }
            }

            $result_ = '<div><b>'.$name.'</b></div><br>';
            $result_ .= '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 140px"><b>Quy cách vận chuyển</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 70px"><b>Số lượng</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 70px"><b>Đơn vị</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 100px"><b>Đơn giá</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 140px"><b>Thành tiền (Chưa VAT)</b></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; text-align: center; width: 70px"><b></b></td>
                        <td style="border: 1px solid black; text-align: center; width: 240px"><b>Tổng cộng</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 70px"></td>
                        <td style="border: 1px solid black; text-align: center; width: 70px"></td>
                        <td style="border: 1px solid black; text-align: center; width: 100px"></td>
                        <td style="border: 1px solid black; text-align: right; width: 140px"><b>'.formatCurrency($total_sum_fee).'</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '</tbody>
            </table>';
        }
        if (count($object->shipping_prices->tabs) > 1) {
            $result .= '<br><div class="page-break active"></div>'. $result_;
        } else {
            $result .= $result_;
        }

        return $result;
    }
}
