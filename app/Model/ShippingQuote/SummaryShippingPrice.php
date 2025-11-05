<?php

namespace App\Model\ShippingQuote;

use App\BaseModel;
use App\Constant;
use App\Model\Accounting\Cost;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\BuyContract2;
use App\Model\Order\Invoice2;
use App\Model\Order\Port;
use App\Model\Order\ShippingCondition;
use App\Model\Sale\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SummaryShippingPrice extends BaseModel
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
            'name' => 'Chờ TP duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'TP đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 6,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];


    public const DANG_TAO = 1;
	public const CHO_TP_DUYET = 2;
    public const TP_DA_DUYET = 3;
	public const DA_DUYET = 5;
	public const DA_HUY = 6;

    public function shipping_quote() {
        return $this->belongsTo(ShippingQuote::class, 'shipping_quote_id', 'id');
    }

    public function tabs() {
        return $this->hasMany(SummaryShippingSupplierPrice::class, 'summary_shipping_price_id', 'id');
    }

    public function buy_contract2() {
        return $this->belongsTo(BuyContract2::class, 'buy_contract2_id', 'id');
    }

    public function invoice2() {
        return $this->belongsTo(Invoice2::class, 'invoice2_id', 'id');
    }

    public function employee_approved(){
        return $this->belongsTo('App\Employee', 'approved_by', 'id');
    }

    public function employee_department_approver(){
        return $this->belongsTo('App\Employee', 'department_approver_id', 'id');
    }

    public static function searchByFilter($request)
    {
        $select = ['*'];
        $query = self::from('summary_shipping_prices')
            ->with([
                'employee_create' => withInfo(true),
                'buy_contract2',
                'invoice2',
                'shipping_quote',
                'employee_approved',
            ]);
            if ($request->type == 'approve' && Auth::user()->can('Ban kiểm soát duyệt giá vận chuyển quốc tế')) {
                $query = $query->whereIn('status', [self::TP_DA_DUYET]);
            } else if ($request->type == 'department_approve' && Auth::user()->can('Trưởng phòng duyệt giá vận chuyển quốc tế')) {
                $department_ids =  EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
                $query = $query->whereIn('status',[self::CHO_TP_DUYET])->whereIn('department_id', $department_ids);
            } else if($request->type == 'employee') {
                if (auth()->user()->can('Xem theo tổng công ty')) {
                } else if (auth()->user()->can('Xem theo công ty')) {
                    $query->where('company_id', auth()->user()->info->company_id);
                }else $query->where('created_by', auth()->user()->id);
            }else {
                if ($request->created_by) {
                    $query = $query->where('created_by', Auth::user()->id);
                }
            }

        if ($request->code) {
            $query->where('id', $request->code);
        }

        if ($request->approved_by) {
            $query->where('approved_by', $request->approved_by);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if($request->supplier_id){
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->shipping_quote_id) {
            $query->where('shipping_quote_id', $request->shipping_quote_id);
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
        $this->code = auth()->user()->info->company->code . "_THGVCQT-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncTabs($tabs) {
        $tab_ids = SummaryShippingSupplierPrice::where('summary_shipping_price_id', $this->id)->pluck('id')->toArray();
        SummaryShippingSpecificationPrice::whereIn('summary_shipping_supplier_price_id', $tab_ids)->delete();
        SummaryShippingDetailSpecificationPrice::whereIn('summary_shipping_supplier_price_id', $tab_ids)->delete();
        SummaryShippingSupplierPrice::where('summary_shipping_price_id', $this->id)->delete();
        foreach ($tabs as $t) {
            $object = new SummaryShippingSupplierPrice();
            $object->summary_shipping_price_id = $this->id;
            $object->supplier_id = $t['supplier_id'];
            $object->name = $t['name'];
            $object->save();
            // Save cont nation
            $this->syncContNation($t['cont_nation'] ?? [], $object->id);
            $this->syncCont($t['cont'] ?? [], $object->id);
            $this->syncSeparate($t['separate'] ?? [], $object->id);
            $this->syncSeparatePort($t['separate_port'] ?? [], $object->id);
        }
    }

    public function syncContNation($conts, $id) {
        foreach ($conts as $c) {
            $object = new SummaryShippingSpecificationPrice();
            $object->summary_shipping_price_id = $this->id;
            $object->summary_shipping_supplier_price_id = $id;
            $object->type_id = 1;
            $object->fee_id = 1;
            $object->delivery_specification_id = $c['delivery_specification_id'];
            $object->name = $c['name'];
            $object->unit_name = $c['unit_name'];
            $object->unit_id = $c['unit_id'];
            $object->quantity = $c['quantity'];
            $object->price_before_vat = $c['sum_total_fee'] ?? '';
            $object->save();
            if ($c['fees'] ?? '') {
                $this->syncFee($c['fees'], $id, $object->id);
            }
        }
    }

    public function syncCont($conts, $id) {
        foreach ($conts as $c) {
            $object = new SummaryShippingSpecificationPrice();
            $object->summary_shipping_price_id = $this->id;
            $object->summary_shipping_supplier_price_id = $id;
            $object->type_id = 1;
            $object->fee_id = 2;
            $object->delivery_specification_id = $c['delivery_specification_id'];
            $object->name = $c['name'];
            $object->unit_name = $c['unit_name'];
            $object->unit_id = $c['unit_id'];
            $object->quantity = $c['quantity'];
            $object->price_before_vat = $c['sum_total_fee'] ?? '';
            $object->save();
            if ($c['fees'] ?? '') {
                $this->syncFee($c['fees'], $id, $object->id);
            }
        }
    }

    public function syncSeparate($separates, $id) {
        foreach ($separates as $c) {
            $object = new SummaryShippingSpecificationPrice();
            $object->summary_shipping_price_id = $this->id;
            $object->summary_shipping_supplier_price_id = $id;
            $object->type_id = 2;
            $object->fee_id = 1;
            $object->delivery_specification_id = $c['delivery_specification_id'];
            $object->name = $c['name'];
            $object->unit_name = $c['unit_name'];
            $object->unit_id = $c['unit_id'];
            $object->quantity = $c['quantity'];
            $object->price_before_vat = $c['sum_total_fee'] ?? '';
            $object->save();
            if ($c['fees'] ?? '') {
                $this->syncFee($c['fees'], $id, $object->id);
            }
        }
    }

    public function syncSeparatePort($separates, $id) {
        foreach ($separates as $c) {
            $object = new SummaryShippingSpecificationPrice();
            $object->summary_shipping_price_id = $this->id;
            $object->summary_shipping_supplier_price_id = $id;
            $object->type_id = 2;
            $object->fee_id = 2;
            $object->delivery_specification_id = $c['delivery_specification_id'];
            $object->name = $c['name'];
            $object->unit_name = $c['unit_name'];
            $object->unit_id = $c['unit_id'];
            $object->quantity = $c['quantity'];
            $object->price_before_vat = $c['sum_total_fee'] ?? '';
            $object->save();
            if ($c['fees'] ?? '') {
                $this->syncFee($c['fees'], $id, $object->id);
            }
        }
    }

    public function syncFee($fees, $supplier_id, $id) {
        foreach ($fees as $f) {
            $object = new SummaryShippingDetailSpecificationPrice();
            $object->summary_shipping_price_id = $this->id;
            $object->summary_shipping_supplier_price_id = $supplier_id;
            $object->summary_shipping_specification_id = $id;
            $object->cost_id = $f['cost_id'];
            $object->price = $f['price'];
            $object->price_before_vat = $f['total_fee'] ?? '';
            $object->save();

        }
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'tabs' => function ($t) {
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
                    ]);
                },
                'shipping_quote' => function($q1) {
                    $q1->with([
                        'cont' => function ($q2) {
                            $q2->select('id','delivery_specification_id as cont_delivery','unit_name','unit_id', 'name', 'note', 'quantity as qty', 'shipping_quote_id');
                        },
                        'separate' => function ($q3) {
                            $q3->select('id','delivery_specification_id as cont_delivery','unit_name','unit_id', 'name', 'note', 'quantity as qty', 'shipping_quote_id');
                        },
                    ]);
                }
        ])->first();
        $object->code = $object->shipping_quote->code;
        $object->date_deadline = $object->date_deadline ? Carbon::parse($object->date_deadline)->format('d/m/Y') : '';
        $object->cont = $object->shipping_quote ? $object->shipping_quote->cont ?? [] : [];
        $object->separate = $object->shipping_quote ? $object->shipping_quote->separate ?? [] : [];
        $object->method = $object->order_shipping_id;
        return $object;
    }

    public static function getDataForShow($id) {
        $object = self::where('id', $id)
            ->with([
                'tabs' => function ($t) {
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
                    ]);
                },
                'shipping_quote' => function($q1) {
                    $q1->with([
                        'cont' => function ($q2) {
                            $q2->select('id','delivery_specification_id as cont_delivery','unit_name','unit_id', 'name', 'note', 'quantity as qty', 'shipping_quote_id');
                        },
                        'separate' => function ($q3) {
                            $q3->select('id','delivery_specification_id as cont_delivery','unit_name','unit_id', 'name', 'note', 'quantity as qty', 'shipping_quote_id');
                        },
                    ]);
                },
                'employee_create' => withInfo(true),
                'employee_approved' => withInfo(true),
                'employee_department_approver' => withInfo(true)
        ])->first();
        $object->shipping_quote_code = $object->shipping_quote->code;
        $object->date_deadline = $object->date_deadline ? Carbon::parse($object->date_deadline)->format('d/m/Y') : '';
        $object->cont = $object->shipping_quote ? $object->shipping_quote->cont ?? [] : [];
        $object->separate = $object->shipping_quote ? $object->shipping_quote->separate ?? [] : [];
        $object->method = $object->order_shipping_id;
        return $object;
    }

    public function canEdit() {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
    }

    public function canView() {
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Trưởng phòng duyệt giá vận chuyển quốc tế')) return true;
        if (Auth::user()->can('Ban kiểm soát duyệt giá vận chuyển quốc tế')) return true;
        return false;
    }

    public function canDepartmentApprove() {
        if ($this->status == 2 && Auth::user()->can('Trưởng phòng duyệt giá vận chuyển quốc tế')) return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canApprove() {
        if ($this->status == 3 && Auth::user()->can('Ban kiểm soát duyệt giá vận chuyển quốc tế')) return true;
        if ($this->status == 3 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function getCaculatorTab($request)
    {
        $tabs = $request->tabs;
        $data = [];
        foreach ($tabs as $t) {
            $data[] = [
                'name' => $t['name'],
                'sum' => $t['sum_in_cont'] + $t['sum_in_separate'],
                'cont' => $t['sum_in_cont'],
                'fee_nation' => $t['sum_cont_nation'],
                'fee_station' => $t['sum_cont'],
                'separate' => $t['sum_in_separate'],
                'separate_fee_nation' => $t['sum_separate'],
                'separate_fee_station' => $t['sum_separate_port'],
            ];
        }
        return $data;
    }

    public static function getDataForCopy($object) {
        $object = self::select(['*', 'id as summary_shipping_prices_id'])
        ->where('id', $object->id)
        ->with([
            'tabs' => function ($t) use ($object) {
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
                ])->where('supplier_id', $object->supplier_id)->first();
            },
    ])->first();
    $object->method = $object->order_shipping_id;
    $object->date_deadline = $object->date_deadline ? Carbon::parse($object->date_deadline)->format('d/m/Y') : '';
    $object->summary_shipping_supplier_prices_id = $object->tabs ? $object->tabs[0]->id : '';
    return $object;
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
            $rows .= '<td style="border: 1px solid black;r">'. ($item->shipping_quote->code ?? '') .'</td>';
            $rows .= '<td style="border: 1px solid black;r">'. ($item->buy_contract2->code ?? '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($item->invoice2 ? $item->invoice2->code : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($item->received_time ? Carbon::parse($item->received_time)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($item->employee_approved ? $item->employee_approved->fullname : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($item->approved_time ? Carbon::parse($item->approved_time)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="border: 1px solid black;">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px;"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Số phiếu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>YC vẫn chuyển</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px;"><b>Hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Invoice</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Người lập</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Ngày gửi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Người duyệt</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Ngày duyệt</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getPrintTable($object, $request) {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['SO_PHIEU'] = $object->code;
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format("d/m/Y");
        $result['YCBG'] = $object->shipping_quote_code;
        $result['NHA_CUNG_CAP'] = Supplier::find($object->supplier_id)->fullname;
        $result['DON_VI_TIEN'] = $object->currency_id;
        $result['INVOICE'] = '';
        $result['HOP_DONG'] = '';
        if (isset($object->buy_contract2_id)) {
            $buy_contract2 = BuyContract2::getDataForInvoice($object->buy_contract2_id);
            $result['HOP_DONG'] = $buy_contract2 ? $buy_contract2->code : '';
        } else if (isset($object->invoice2_id)) {
            $invoice2 = Invoice2::getDataForShow($object->invoice2_id);
            $result['HOP_DONG'] = $invoice2 ? $invoice2->buy_contract2_code : '';
            $result['INVOICE'] = $invoice2 ? $invoice2->code : '';
        }
        $result['CANG_XUAT'] = (Port::where('id', $object->start_port_id)->first()) ? (Port::where('id', $object->start_port_id)->first())->name : '';
        $result['CANG_NHAP'] = (Port::where('id', $object->end_port_id)->first()) ? (Port::where('id', $object->end_port_id)->first())->name : '';
        $result['DELIVERY_TIME'] = $object->delivery_time;
        $result['DELIVERY_ADDRESS'] = $object->address;
        $shipping_condition = ShippingCondition::where('id', $object->delivery_condition_id)->first();
        $result['DIEU_KHOAN'] = $shipping_condition->code .' - '. $shipping_condition->name;
        $result['PHUONG_THUC'] = (Constant::SHIPPING_METHODS[$object->order_shipping_id]);
        $result['HAN_BAO_GIA'] = $object->date_deadline;
        $result['GHI_CHU'] = $object->note;
        $result['TITLE'] = 'TỔNG HỢP GIÁ VẬN CHUYỂN QUỐC TẾ';
        $result['type'] = 'delivery_international_general';
        if ($request->template == 1) {
            $tabs = $object->tabs->where('supplier_id', $request->supplier_id);
            $result['CHI_TIET'] = $this->getProductTableByDetail($tabs);
            $result['COLSPAN'] = 6;
        } else {
            $result['CHI_TIET'] = $this->getProductTableByTotal($object);
            $result['COLSPAN'] = 3 + count($object->tabs);
        }
        $result['BAN_KIEM_SOAT'] = $object->employee_approved ? $object->employee_approved->fullname . '<br /> Đã duyệt' : '';
        $result['TRUONG_PHONG'] = $object->employee_department_approver ? $object->employee_department_approver->fullname   . '<br /> Đã duyệt': '';
        $result['NGUOI_DE_NGHI'] = $object->employee_create ? $object->employee_create->fullname : '';

        // $result['TRUONG_PHONG'] = $object->employee_create->info->department->lead->fullname;
        // $result['NGUOI_DE_NGHI'] = $object->employee_create->fullname;

        return $result;
    }

    public function getProductTableByTotal($object) {
        foreach ($object->tabs as $tab) {
            if (isset($tab->supplier_id)) {
                $suppliers = Supplier::getForSelect();
                $tab->name = $suppliers->first(function ($val) use ($tab) {
                    return $val->id == $tab->supplier_id;
                })->fullname;
            }
            $tab->sum_cont_nation = $tab->cont_nation->reduce(function ($acc, $cur) {
                return $cur->fees->reduce(function ($acc1, $cur1) use ($cur) {
                    return $acc1 + ($cur1->price * $cur->qty);
                }, $acc);
            }, 0);
            $tab->sum_cont = $tab->cont->reduce(function ($acc, $cur) {
                return $cur->fees->reduce(function ($acc1, $cur1) use ($cur) {
                    return $acc1 + ($cur1->price * $cur->qty);
                }, $acc);
            }, 0);
            $tab->sum_separate = $tab->separate->reduce(function ($acc, $cur) {
                return $cur->fees->reduce(function ($acc1, $cur1) use ($cur) {
                    return $acc1 + ($cur1->price * $cur->qty);
                }, $acc);
            }, 0);
            $tab->sum_separate_port = $tab->separate_port->reduce(function ($acc, $cur) {
                return $cur->fees->reduce(function ($acc1, $cur1) use ($cur) {
                    return $acc1 + ($cur1->price * $cur->qty);
                }, $acc);
            }, 0);
            $tab->sum_in_cont = $tab->sum_cont_nation + $tab->sum_cont;
            $tab->sum_in_separate = $tab->sum_separate + $tab->sum_separate_port;
            $tab->total_sum_fee = $tab->sum_in_cont + $tab->sum_in_separate;
        }
        $result = (new SummaryShippingPrice())->getCaculatorTab($object);
        $data = '';

        $title = '';
        $total_title = '';
        $cont = '';
        $fee_nation = '';
        $fee_station = '';
        $separate = '';
        $separate_fee_nation = '';
        $separate_fee_station = '';
        $cont_status = false;
        $fee_nation_status = false;
        $fee_station_status = false;
        $separate_status = false;
        $separate_fee_nation_status = false;
        $separate_fee_station_status = false;
        foreach ($result as $key => $item) {
            if ($item['cont'] != 0) {
                $cont_status = true;
                break;
            }
        }
        foreach ($result as $key => $item) {
            if ($item['fee_nation'] != 0) {
                $fee_nation_status = true;
                break;
            }
        }
        foreach ($result as $key => $item) {
            if ($item['fee_station'] != 0) {
                $fee_station_status = true;
                break;
            }
        }
        foreach ($result as $key => $item) {
            if ($item['separate'] != 0) {
                $separate_status = true;
                break;
            }
        }
        foreach ($result as $key => $item) {
            if ($item['separate_fee_nation'] != 0) {
                $separate_fee_nation_status = true;
                break;
            }
        }
        foreach ($result as $key => $item) {
            if ($item['separate_fee_station'] != 0) {
                $separate_fee_station_status = true;
                break;
            }
        }
        foreach ($result as $item) {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>'.$item['name'].'</b></td>';
            $total_title .= '<td style="border: 1px solid black; text-align: right; width: 240px"><b>'.formatCurrency($item['sum']).'</b></td>';
            if ($cont_status) {
                $cont .= '<td style="border: 1px solid black; text-align: right; width: 240px"><b>'.formatCurrency($item['cont']).'</b></td>';
            }
            if ($fee_nation_status) {
                $fee_nation .= '<td style="border: 1px solid black; text-align: right; width: 240px">'.formatCurrency($item['fee_nation']).'</td>';
            }
            if ($fee_station_status) {
                $fee_station .= '<td style="border: 1px solid black; text-align: right; width: 240px">'.formatCurrency($item['fee_station']).'</td>';
            }
            if ($separate_status) {
                $separate .= '<td style="border: 1px solid black; text-align: right; width: 240px"><b>'.formatCurrency($item['separate']).'</b></td>';
            }
            if ($separate_fee_nation_status) {
                $separate_fee_nation .= '<td style="border: 1px solid black; text-align: right; width: 240px">'.formatCurrency($item['separate_fee_nation']).'</td>';
            }
            if ($separate_fee_station_status) {
                $separate_fee_station .= '<td style="border: 1px solid black; text-align: right; width: 240px">'.formatCurrency($item['separate_fee_station']).'</td>';
            }
        }

        $no_title_1 = 'I';
        $no_title_2 = 'I';

        if ($cont_status) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center"><b>'.$no_title_1.'</b></td>';
            $data .= '<td style="border: 1px solid black;"><b>Nguyên cont</b></td>';
            $data .= $cont;
            $data .= '</tr>';

            $no_title_2 = 'II';
        }
        if ($fee_nation_status) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center"></td>';
            $data .= '<td style="border: 1px solid black;">Phí quốc tế</td>';
            $data .= $fee_nation;
            $data .= '</tr>';
        }
        if ($fee_station_status) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center"></td>';
            $data .= '<td style="border: 1px solid black;">Phí tại cảng</td>';
            $data .= $fee_station;
            $data .= '</tr>';
        }
        if ($separate_status) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center"><b>'.$no_title_2.'</b></td>';
            $data .= '<td style="border: 1px solid black;"><b>Hàng rời, lẻ</b></td>';
            $data .= $separate;
            $data .= '</tr>';
        }
        if ($separate_fee_nation_status) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center"></td>';
            $data .= '<td style="border: 1px solid black;">Phí quốc tế</td>';
            $data .= $separate_fee_nation;
            $data .= '</tr>';
        }
        if ($separate_fee_station_status) {
            $data .= '<tr>';
            $data .= '<td style="border: 1px solid black; text-align: center"></td>';
            $data .= '<td style="border: 1px solid black;">Phí tại cảng</td>';
            $data .= $separate_fee_station;
            $data .= '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>Quy cách vận chuyển</b></td>
                    '.$title.'
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b></b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px"><b>Tổng cộng</b></td>
                    '.$total_title.'
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductTableByDetail($tabs) {
        $result = '';
        foreach ($tabs as $tab) {
            $data = '';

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

            $no_title_1 = 'I';
            $no_title_2 = 'I';
            if ($sum_in_cont != 0) {
                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black;"><b>'.$no_title_1.'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>Nguyên cont</b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_in_cont).'</b></td>';
                $data .= '</tr>';

                $no2_title_1 = '1';
                $no2_title_2 = '1';
                if ($sum_cont_nation != 0) {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;"><b>'.$no2_title_1.'</b></td>';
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
                        if ($sum_cont_fees != 0) {
                            $data .= '<tr>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$no2_title_1.'.'.($index +1).'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$cont->name.'</b></td>';
                            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($cont->qty).'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$cont->unit_name.'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b></b></td>';
                            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont_fees).'</b></td>';
                            $data .= '</tr>';
                            foreach ($cont->fees as $indexItem => $item) {
                                $cost = Cost::findOrFail($item->cost_id);
                                if ($item->price * $cont->qty != 0) {
                                    $data .= '<tr>';
                                    $data .= '<td style="border: 1px solid black;">'.$no2_title_1.'.'.($index + 1).'.'.($indexItem + 1).'</td>';
                                    $data .= '<td style="border: 1px solid black;">'.$cost->name.'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($cont->qty).'</td>';
                                    $data .= '<td style="border: 1px solid black;">'.$cont->unit_name.'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price).'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price * $cont->qty).'</td>';
                                    $data .= '</tr>';
                                }
                            }
                        }
                    }

                    $no2_title_2 = '2';
                }

                if ($sum_cont != 0) {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;"><b>'.$no2_title_2.'</b></td>';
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
                        if ($sum_cont_fees != 0) {
                            $data .= '<tr>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$no2_title_2.'.'.($index +1).'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$cont->name.'</b></td>';
                            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($cont->qty).'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$cont->unit_name.'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b></b></td>';
                            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont_fees).'</b></td>';
                            $data .= '</tr>';
                            foreach ($cont->fees as $indexItem => $item) {
                                $cost = Cost::findOrFail($item->cost_id);
                                if ($item->price * $cont->qty != 0) {
                                    $data .= '<tr>';
                                    $data .= '<td style="border: 1px solid black;">'.$no2_title_2.'.'.($index + 1).'.'.($indexItem + 1).'</td>';
                                    $data .= '<td style="border: 1px solid black;">'.$cost->name.'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($cont->qty).'</td>';
                                    $data .= '<td style="border: 1px solid black;">'.$cont->unit_name.'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price).'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price * $cont->qty).'</td>';
                                    $data .= '</tr>';
                                }
                            }
                        }
                    }
                }

                $no_title_2 = 'II';
            }

            if ($sum_in_separate != 0) {
                $data .= '<tr>';
                $data .= '<td style="border: 1px solid black;"><b>'.$no_title_2.'</b></td>';
                $data .= '<td style="border: 1px solid black;"><b>Hàng rời, lẻ</b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black;"><b></b></td>';
                $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_in_separate).'</b></td>';
                $data .= '</tr>';

                $no3_title_1 = '1';
                $no3_title_2 = '1';

                if ($sum_separate != 0) {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;"><b>'.$no3_title_1.'</b></td>';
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
                        if ($sum_cont_fees != 0) {
                            $data .= '<tr>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$no3_title_1.'.'.($index +1).'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$cont->name.'</b></td>';
                            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($cont->qty).'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$cont->unit_name.'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b></b></td>';
                            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont_fees).'</b></td>';
                            $data .= '</tr>';
                            foreach ($cont->fees as $indexItem => $item) {
                                $cost = Cost::findOrFail($item->cost_id);
                                if ($item->price * $cont->qty != 0) {
                                    $data .= '<tr>';
                                    $data .= '<td style="border: 1px solid black;">'.$no3_title_1.'.'.($index + 1).'.'.($indexItem + 1).'</td>';
                                    $data .= '<td style="border: 1px solid black;">'.$cost->name.'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($cont->qty).'</td>';
                                    $data .= '<td style="border: 1px solid black;">'.$cont->unit_name.'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price).'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price * $cont->qty).'</td>';
                                    $data .= '</tr>';
                                }
                            }
                        }
                    }

                    $no3_title_2 = '2';
                }

                if ($sum_separate_port != 0) {
                    $data .= '<tr>';
                    $data .= '<td style="border: 1px solid black;"><b>'.$no3_title_2.'</b></td>';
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
                        if ($sum_cont_fees != 0) {
                            $data .= '<tr>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$no3_title_2.'.'.($index +1).'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$cont->name.'</b></td>';
                            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($cont->qty).'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b>'.$cont->unit_name.'</b></td>';
                            $data .= '<td style="border: 1px solid black;"><b></b></td>';
                            $data .= '<td style="border: 1px solid black; text-align: right;"><b>'.formatCurrency($sum_cont_fees).'</b></td>';
                            $data .= '</tr>';
                            foreach ($cont->fees as $indexItem => $item) {
                                $cost = Cost::findOrFail($item->cost_id);
                                if ($item->price * $cont->qty != 0) {
                                    $data .= '<tr>';
                                    $data .= '<td style="border: 1px solid black;">'.$no3_title_1.'.'.($index + 1).'.'.($indexItem + 1).'</td>';
                                    $data .= '<td style="border: 1px solid black;">'.$cost->name.'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($cont->qty).'</td>';
                                    $data .= '<td style="border: 1px solid black;">'.$cont->unit_name.'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price).'</td>';
                                    $data .= '<td style="border: 1px solid black; text-align: right;">'.formatCurrency($item->price * $cont->qty).'</td>';
                                    $data .= '</tr>';
                                }
                            }
                        }
                    }
                }
            }

            $result = '<div><b>'.$tab->name.'</b></div><br>';
            $result .= '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Quy cách vận chuyển</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>Số lượng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>Đơn vị</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Đơn giá</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Thành tiền (Chưa VAT)</b></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; text-align: center; width: 70px"><b></b></td>
                        <td style="border: 1px solid black; text-align: center; width: 240px"><b>Tổng cộng</b></td>
                        <td style="border: 1px solid black; text-align: center;"></td>
                        <td style="border: 1px solid black; text-align: center;"></td>
                        <td style="border: 1px solid black; text-align: center;"></td>
                        <td style="border: 1px solid black; text-align: right; width: 140px"><b>'.formatCurrency($total_sum_fee).'</b></td>
                    </tr>
                </thead>
                <tbody>'
                .$data.
                '</tbody>
            </table>';
        }

        return $result;
    }

}
