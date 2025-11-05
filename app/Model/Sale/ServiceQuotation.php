<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Common\Company;
use App\Product;
use App\Employee;
use App\Model\Accounting\Cost;
use App\Traits\PrintDataModelTrait;
use Auth;
use \Carbon\Carbon;
use App\Model\Product\Unit;
use App\Model\Common\ReportTemplate;
use App\Model\Common\EmployeeInfo;
use App\CustomClasses\Report;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use Illuminate\Support\Facades\DB;

class ServiceQuotation extends BaseModel
{
    use PrintDataModelTrait;

    public const DA_DUYET = 1;
    public const CHO_DUYET = 2;
    public const DANG_TAO = 3;
    public const HET_HIEU_LUC = 4;

    public const STATUSES = [
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::HET_HIEU_LUC,
            'name' => 'Hết hiệu lực',
            'type' => 'danger'
        ]
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->part_id = \Auth::user()->info->part_id;
            $model->save();
        });
    }

    public function items()
    {
        return $this->hasMany('App\Model\Sale\ServiceQuotationItem', 'parent_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Sale\ServiceQuotationItemProduct', 'service_quotation_id', 'id');
    }

    public function quotation_products()
    {
        return $this->hasMany('App\Model\Sale\ServiceQuotationItemProduct', 'service_quotation_id', 'id')->whereNull('parent_id');
    }

    public function costs()
    {
        return $this->hasMany('App\Model\Sale\ServiceQuotationCost', 'parent_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function contact()
    {
        return $this->belongsTo('App\Model\Sale\CustomerContact', 'customer_contact_id', 'id');
    }

    public function getQuotationHeaderAttribute($value)
    {
        return $this->header ? $this->header : '/images/maubaogia.png';
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function delivery_place_root()
    {
        return $this->belongsTo(DeliveryPlace::class, 'delivery_place_id');
    }

    public static function getDataForEdit($id)
    {
        $object = self::where('id', $id)
            ->with([
                'items' => function ($q) {
                    $q->with([
                        'products'
                    ]);
                },
                'costs',
                'costs.cost',
                'customer' => function ($q) {
                    $q->with([
                        'delivery_places' => function ($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                },
                'contact',
                'employee_create' => withInfo(),
                'quotation_products',
                'delivery_place_root'
            ])
            ->firstOrFail();
        $quotation_products = [];
        foreach ($object->quotation_products as $p) {
            array_push($quotation_products, $p->getDataForQuotationEdit($object->customer_id));
        }
        $items = [];
        foreach ($object->items as $i) {
            /** @var ServiceQuotationItem $i */
            array_push($items, $i->getDataForQuotationEdit($object->customer_id));
        }

        $costs = [];
        $revenue_costs = [];
        foreach ($object->costs as $c) {
            if ($c->cost->revenue_calculation) {
                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }
        }

        $result = $object->toArray();
        $result['items'] = $items;
        $result['quotation_products'] = $quotation_products;
        $result['costs'] = $costs;
        $result['revenue_costs'] = $revenue_costs;

        return $result;
    }

    public static function getDataForShow($id)
    {
        return self::where('id', $id)
            ->with([
                'items' => function ($q) {
                    $q->with([
                        'products'
                    ]);
                },
                'costs',
                'costs.cost',
                'customer' => function ($q) {
                    $q->with([
                        'delivery_places' => function ($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                },
                'contact',
                'employee_create' => withInfo(),
                'quotation_products',
                'delivery_place_root'
            ])
            ->firstOrFail();
    }

    public static function getDataForContract($id)
    {
        $object = self::where('id', $id)
            ->with([
                'items' => function ($q) {
                    $q->with([
                        'products' => function ($q1) {
                            $q1->select(['*', 'id as quotation_item_product_id']);
                        },
                        'service_levels',
                        'service_level.level'
                    ])->select(['*', 'id as quotation_item_id']);
                },
                'costs',
                'costs.cost',
                'customer' => function ($q) {
                    $q->with(['deputies' => function ($query) {
                        $query->select(['name', 'role', 'id', 'customer_id']);
                    }])
                        ->with([
                            'parent' => function ($q1) {
                                $q1->with(['deputies' => function ($q2) {
                                    $q2->select(['name', 'role', 'id', 'customer_id']);
                                }]);
                            }
                        ]);
                },
                'contact',
                'quotation_products' => function ($q1) {
                    $q1->select(['*', 'id as quotation_item_product_id']);
                }
            ])
            ->firstOrFail();

        $result = $object->toArray();
        if ($result['customer']['customer_type'] == 2 && !$result['customer']['tax_code'] && $result['customer']['parent']) {
            $result['customer'] = $result['customer']['parent'];
        }

        return $result;
    }

    public function createdBy()
    {
        return $this->belongsTo(Employee::class, 'created_by');
    }

    public function canEdit()
    {
        return Auth::user()->id == $this->created_by && $this->status == 3;
    }

    public function canView()
    {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != 0 && $this->status != 3) {
            if (Auth::user()->can('Xem tất cả báo giá')) return true;
            if (Auth::user()->can('Xem báo giá công ty') && in_array($this->created_by, Auth::user()->company_members)) return true;
            if (Auth::user()->can('Xem báo giá phòng') && in_array($this->created_by, Auth::user()->department_members)) return true;
            if (Auth::user()->can('Xem báo giá bộ phận') && in_array($this->created_by, Auth::user()->part_members)) return true;
        }
        return false;
    }

    public function canCreateContract()
    {
        return Auth::user()->id == $this->created_by && $this->status == 1;
    }

    public static function searchByFilter($request)
    {
        $result = self::with([
            'employee_create' => withInfo(),
        ])->where('status', '!=', 0);
        $logged_user = Auth::user();
        if ($request->type == 'department') {
            if ($logged_user->isRole('Trưởng phòng'))
                $result = $result->whereIn('created_by', $logged_user->department_members)->where('status', '!=', 3);
        } else if ($request->type == 'all') {
            if ($logged_user->can('Xem tất cả báo giá')) {

            } else if ($logged_user->can('Xem báo giá công ty')) {
                $result = $result->where('company_id', $logged_user->info->company_id);
            } else if ($logged_user->can('Xem báo giá phòng')) {
                $department_ids = EmployeeManageDepartment::where('employee_id', $logged_user->id)->pluck('department_id')->toArray();
                $result = $result->whereIn('department_id', $department_ids);
            } else if ($logged_user->can('Xem báo giá bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id', $logged_user->id)->pluck('part_id')->toArray();
                $result = $result->whereIn('part_id', $part_ids);
            } else {
                $result->where('created_by', $logged_user->id);
            }
            $result->where('status', '!=', 3)
                ->where('created_by', '!=', config('admin'));

            if (!empty($request->company)) {
                $result = $result->where('company_id', $request->company);
            }

            if (!empty($request->department)) {
                $result = $result->where('department_id', $request->department);
            }

        } else if ($request->type == 'contract') {
            $result = $result->where('created_by', Auth::user()->id)->where('status', 1);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->service)) {
            $ids = ServiceQuotationItem::where('service_name', 'like', '%' . $request->service . '%')
                ->orWhere('service_code', 'like', '%' . $request->service . '%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->product)) {
            $ids = ServiceQuotationItemProduct::where('product_name', 'like', '%' . $request->product . '%')
                ->orWhere('code', 'like', '%' . $request->product . '%')->pluck('service_quotation_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->customer)) {
            $result = $result->where('customer_id', $request->customer);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->customer_phone)) {
            $phone = $request->customer_phone;
            $result = $result->where(function ($q) use ($phone) {
                $q->where('customer_contact_phone', 'like', '%' . $phone . '%')
                    ->orWhere('customer_mobile', 'like', '%' . $phone . '%');
            });
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }


        return $result;
    }

    public function getPrintTemplateAttribute()
    {
        $template = ReportTemplate::where('id', ReportTemplate::BAO_GIA_DICH_VU)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    public function getPrintDataAttribute($value)
    {
        $result = [];
        $result['HEADER'] = $this->quotation_header;
        $result['SO_BAO_GIA'] = $this->code;
        $result['TEN_KHACH_HANG'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        $result['TEN_DON_VI'] = $this->customer_type == 1 ? $this->gara_name : ($this->customer_short_name ? $this->customer_short_name : $this->customer_name);
        $result['DIA_CHI'] = $this->customer_address;
        if ($this->customer_type == 1) {
            $result['LIEN_HE'] = $this->customer_mobile ? $this->customer_mobile : $this->customer_email;
        } else {
            $result['LIEN_HE'] = $this->customer_contact_phone;
        }
        $result['NGAY_BAO_GIA'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['NGAY'] = Carbon::parse($this->created_at)->format("d");
        $result['THANG'] = Carbon::parse($this->created_at)->format("m");
        $result['NAM'] = Carbon::parse($this->created_at)->format("Y");

        $result['TINH_TP_CTY'] = $this->company->name_province;
        $result['QUAN_HUYEN_CTY'] = $this->company->name_district;
        $result['PHUONG_XA_CTY'] = $this->company->name_ward;
        $result['DUONG_THON_XOM_CTY'] = $this->company->name_hamlet;

        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        $result['EMAIL_NGUOI_BAO_GIA'] = $this->employee_create->info->email;
        $result['HIEU_LUC_BAO_GIA'] = $this->date_of_entering ? Carbon::parse($this->created_at->addDays($this->date_of_entering))->format("d/m/Y") : '';
        $result['MA_KHACH_HANG'] = $this->customer_name;
        $result['CHI_TIET_BAO_GIA'] = $this->product_table;
        $result['CHI_PHI_THIET_BI'] = formatCurrency($this->product_price);
        $result['CHI_PHI_NHAN_CONG'] = formatCurrency($this->work_price);
        $result['CHI_PHI_KHAC'] = formatCurrency($this->sum_cost);
        $result['TONG_TRUOC_THUE'] = formatCurrency($this->total_price);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['TONG_CONG'] = formatCurrency($this->payed_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['GIA_TRI_BAO_GIA'] = '
            <table class="block no-border" style="margin-left: 15%; width:85%">
                <tbody>' .
            (
            $this->product_price > 0 ?
                '<tr style="border-bottom:1px solid #cccccc">
                            <td style="text-align:left"><strong>Chi phí thiết bị:</strong></td>
                            <td style="text-align:right">' . $result['CHI_PHI_THIET_BI'] . '</td>
                        </tr>'
                : ''
            ) .
            (
            $this->work_price > 0 ?
                '<tr style="border-bottom:1px solid #cccccc">
                            <td style="text-align:left"><strong>Chi phí nhân công:</strong></td>
                            <td style="text-align:right">' . $result['CHI_PHI_NHAN_CONG'] . '</td>
                        </tr>'
                : ''
            ) .
            (
            $this->sum_cost > 0 ?
                '<tr style="border-bottom:1px solid #cccccc">
                            <td style="text-align:left"><strong>Chi phí khác:</strong></td>
                            <td style="text-align:right">' . $result['CHI_PHI_KHAC'] . '</td>
                        </tr>'
                : ''
            ) .
            (
            $this->total_price != $this->payed_cost > 0 ?
                '<tr style="border-bottom:1px solid #cccccc">
                            <td style="text-align:left"><strong>Tổng trước thuế:</strong></td>
                            <td style="text-align:right">' . $result['THANH_TIEN'] . '</td>
                        </tr>'
                : ''
            ) .
            (
            $this->vat_percent > 0 ?
                '<tr style="border-bottom:1px solid #cccccc">
                            <td style="text-align:left"><strong>Thuế VAT (' . $result['VAT'] . '%):</strong></td>
                            <td style="text-align:right">' . $result['THUE_VAT'] . '</td>
                        </tr>'
                : ''
            ) .
            '<tr style="border-bottom:1px solid #cccccc">
                        <td style="text-align:left"><strong>Tổng cộng:</strong></td>
                        <td style="text-align:right">' . $result['TONG_CONG'] . '</td>
                    </tr>
                    <tr>
                        <td style="text-align:left; width: 25%"><strong>Bằng chữ:</strong></td>
                        <td style="text-align:right">' . $result['BANG_CHU'] . ' đồng</td>
                    </tr>
                </tbody>
            </table>';
        return $result;
    }

    public function getProductTableAttribute($value)
    {
        $data = '';
        foreach ($this->items as $index_item => $item) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . (convertToRoman($index_item + 1)) . '</td>';
            $data = $data . '<td>
                <div>
                    <b>' . $item->service_name . '</b>
                </div>
                <i style="font-size: 0.8em">' . $item->note . '</i>
            </td>';
            $data = $data . '<td style="vertical-align: top"></td>';
            $data = $data . '<td style="vertical-align: top; text-align: center"></td>';
            $data = $data . '<td style="vertical-align: top; text-align: right"></td>';
            $data = $data . '<td style="vertical-align: top"></td>';
            $data = $data . '<td style="vertical-align: top; text-align: center"></td>';
            $data = $data . '</tr>';
            foreach ($item->products as $index_product => $product) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($index_product + 1) . '</td>';
                $data = $data . '<td>
                    <div>
                        <b>' . $product->product_name . '</b>
                    </div>
                    <i style="font-size: 0.8em">' . $product->note . '</i>
                    <div>
                        Model: ' . $product->model_name . '</br>
                    </div>
                    <div>
                        Mã: ' . $product->code . '</br>
                    </div>
                </td>';
                $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->qty) . " " . ($product->unit_name) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: center">' . formatCurrency($product->price) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($product->price * $product->qty) . '</td>';
                $data = $data . '<td style="vertical-align: top">' . $product->guarantee_data . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: center">' . ($product->avatar ? '<img width="75" height="75" src="' . $product->avatar . '">' : '') . '</td>';
                $data = $data . '</tr>';
            }
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . (count($item->products) + 1) . '</td>';
            $data = $data . '<td><b>Nhân công</b></td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($item->workdays) . ' công</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">' . formatCurrency($item->price) . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($item->workdays * $item->price) . '</td>';
            $data = $data . '<td style="vertical-align: top"></td>';
            $data = $data . '<td style="vertical-align: top; text-align: center"></td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm, dịch vụ</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function syncItems($items)
    {
        ServiceQuotationItemProduct::where('service_quotation_id', $this->id)->delete();
        ServiceQuotationItem::where('parent_id', $this->id)->delete();
        foreach ($items as $i) {
            $service = Service::find($i['service_id']);
            $item = new ServiceQuotationItem();
            $item->parent_id = $this->id;
            $item->product_id = isset($i['product_id']) ? $i['product_id'] : null;

            if ($item->product_id) {
                $product = Product::query()->where('id', $item->product_id)->firstOrFail();
                $item->product_name = $product->name;
                $item->product_code = $product->code;
            }
            $item->service_id = $i['service_id'];
            $item->service_level_id = $i['service_level_id'];
            $item->service_name = $service->name;
            $item->service_code = $service->code;
            $item->qty = $i['qty'];
            $item->base_workdays = $i['base_workdays'];
            $item->workdays = $i['workdays'];
            $item->discount = $i['discount'];
            $item->origin_price = array_key_exists('origin_price', $i) ? $i['origin_price'] : 0;
            $item->is_tp_product = array_key_exists('is_tp_product', $i) && $i['is_tp_product'] == 'true';
            $item->price = $i['price'];
            $item->cost_price = $i['cost_price'] ?? 0;
            $item->note = isset($i['note']) ? $i['note'] : '';
            $item->save();
            if (isset($i['products'])) {
                foreach ($i['products'] as $pro) {
                    $p = new ServiceQuotationItemProduct();
                    $p->parent_id = $item->id;
                    $p->service_quotation_id = $this->id;

                    $product = Product::where('id', $pro['product_id'])->firstOrFail();

                    $product_attributes = $product->attribute_product;

                    $unit = Unit::findOrFail($pro['unit_id']);

                    $p->product_id = $pro['product_id'];
                    $p->product_name = $product->name;
                    $p->model_name = $product->model->name;
                    $p->model_id = $product->model_id;
                    $p->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;
                    $p->extend_attributes = $product->product_attributes;
                    $p->standard_accessories = $product->standard_accessories;
                    $p->unit_id = $unit->id;
                    $p->unit_name = $unit->name;
                    $p->qty = $pro['qty'];
                    $p->discount = $pro['discount'];
                    $p->origin_price = array_key_exists('origin_price', $pro) ? $pro['origin_price'] : 0;
                    $p->price = $pro['price'];
                    $p->note = isset($pro['note']) ? $pro['note'] : null;
                    $p->avatar = $product->avatar;
                    $p->code = $product->code;
                    $p->brand_id = $product->brand_id;
                    $p->brand_name = $product->brand->name;
                    $p->origin_id = $product->origin_id;
                    $p->origin_name = $product->origin->name;
                    $p->guarantee = $product->guarantee;
                    $p->guarantee_type = $product->guarantee_type;
                    $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
                    $p->save();
                }
            }
        }
    }

    public function syncCosts($costs)
    {
        ServiceQuotationCost::where('parent_id', '=', $this->id)
            ->delete();
        if ($costs) {
            foreach ($costs as $c) {
                $cost = new ServiceQuotationCost();
                $cost->parent_id = $this->id;
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value = $c['value'] ?? 0;
                $cost->note = $c['note'] ?? '';
                $cost->save();
            }
        }
    }

    public function syncQuotationProducts($products)
    {
        ServiceQuotationItemProduct::query()->where('service_quotation_id', $this->id)->whereNull('parent_id')->delete();
        if ($products) {
            foreach ($products as $pro) {
                $p = new ServiceQuotationItemProduct();
                $p->parent_id = null;
                $p->service_quotation_id = $this->id;

                $product = Product::where('id', $pro['product_id'])->firstOrFail();

                $product_attributes = $product->attribute_product;

                $unit = Unit::findOrFail($pro['unit_id']);

                $p->product_id = $pro['product_id'];
                $p->product_name = $product->name;
                $p->model_name = $product->model->name;
                $p->model_id = $product->model_id;
                $p->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;
                $p->extend_attributes = $product->product_attributes;
                $p->standard_accessories = $product->standard_accessories;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->name;
                $p->qty = $pro['qty'];
                $p->price = $pro['price'];
                $p->note = isset($pro['note']) ? $pro['note'] : null;
                $p->avatar = $product->avatar;
                $p->code = $product->code;
                $p->brand_id = $product->brand_id;
                $p->brand_name = $product->brand->name;
                $p->origin_id = $product->origin_id;
                $p->origin_name = $product->origin->name;
                $p->guarantee = $product->guarantee;
                $p->guarantee_type = $product->guarantee_type;
                $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
                $p->save();
            }
        }
    }

    /**
     * @param $customer
     * @return array
     */
    public static function getServiceQuotationReport($customer)
    {
        $rsp = ServiceQuotation::query()
            ->selectRaw(DB::raw('COUNT(*) as total, SUM(payed_cost) as total_cost'))
            ->where('customer_id', $customer->id)
            ->where('status', 1)
            ->first();
        $total_quotation = $rsp->total;
        $total_cost_quotation = $rsp->total_cost;

        $quotations = ServiceQuotation::query()
            ->where('customer_id', $customer->id)
            ->where('status', 1)
            ->get();

        return [
            'title' => 'Báo giá dịch vụ',
            'total' => $total_quotation,
            'cost' => $total_cost_quotation,
            'quotations' => $quotations,
        ];
    }

    public function getPrintTemplate($type)
    {
        $result = [];
        $result['HEADER'] = $this->quotation_header;
        $result['SO_BAO_GIA'] = $this->code;
        $result['TEN_KHACH_HANG'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        $result['TEN_DON_VI'] = $this->customer_type == 1 ? $this->gara_name : ($this->customer_short_name ? $this->customer_short_name : $this->customer_name);
        $result['DIA_CHI'] = $this->customer_address;
        if ($this->customer_type == 1) {
            $result['DIEN_THOAI_LIEN_HE'] = $this->customer_mobile;
            $result['EMAIL_LIEN_HE'] = $this->customer_email;
        } else {
            $result['DIEN_THOAI_LIEN_HE'] = $this->customer_contact_phone;
        }
        $result['NGAY_BAO_GIA'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        $result['EMAIL_NGUOI_BAO_GIA'] = $this->employee_create->info->email;
        $result['HIEU_LUC_BAO_GIA'] = $this->date_of_entering ? Carbon::parse($this->created_at->addDays($this->date_of_entering))->format("d/m/Y") : '';
        $result['MA_KHACH_HANG'] = $this->customer_name;

        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        if ($type == 2) {
            $result['CHI_TIET_BAO_GIA'] = $this->getServiceTableTemplate2();
        } else {
            $result['CHI_TIET_BAO_GIA'] = $this->getServiceTableTemplate1();
        }
        $result['VAT_NOTE'] = formatCurrency($this->vat_percent) ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';

        $result = array_merge($result, $this->getDataCommonPrint());

        return $result;
    }

    public function getServiceTableTemplate1()
    {
        $services = $this->items;
        $html = '
            <table width="100%">
                <thead>
                <tr>
                    <th>TT</th>
                    <th>Tên sản phẩm, dịch vụ</th>
                    <th>ĐVT</th>
                    <th>SL</th>
                    <th>Đơn giá(VNĐ)</th>
                    <th>Thành tiền</th>
                    <th>Hình ảnh tham khảo</th>
                </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><b>I</b></td>
                        <td colspan="6"><b>DỊCH VỤ</b></td>
                    </tr>
                    ';
        foreach ($services as $index => $service) {
            $html .= '
                <tr>
                    <td>' . ($index + 1) . '</td>
                    <td>' . $service->service_name . ' - ' . ($service->service_level->level->name ?? '') . '
                     <br> Ghi chú: '.$service->note.'
                    </td>
                    <td>Gói</td>
                    <td>' . truncate_number($service->qty) . '</td>
                    <td style="text-align: right;">' . formatCurrency($service->price) . '</td>
                    <td style="text-align: right;">' . formatCurrency($service->qty * $service->price) . '</td>
                    <td></td>
                </tr>
            ';
        }

        $products = ServiceQuotationItemProduct::query()->where('service_quotation_id', $this->id)->get();

        $productGroup = $products->groupBy('product_id')->map(function ($products) {
            $products->first()->total_qty = $products->sum('qty');
            return $products->first();
        })->values();

        if (count($productGroup) > 0) {
            $html .= '<tr>
                <td><b>II</b></td>
                <td colspan="6"><b>VẬT TƯ HÀNG HOÁ</b></td>
            </tr>';

            foreach ($productGroup as $index => $product) {
                $html .= '
                <tr>
                    <td>' . ($index + 1) . '</td>
                    <td style="word-break: break-word;">
                        <div><b>' . $product->product_name . '</b></div>' . ($product->note ? ('Ghi chú: ' . $product->note . '<br>') : '') . '
                        <span>Model: ' . $product->model_name . '</span><br>
                        <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                        <span>Xuất xứ: ' . $product->origin_name . '</span><br>';
                if ($product->attribute_extra_content) {
                    $html .= '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>';
                }

                $html .= '</td>
                    <td>' . $product->unit_name . '</td>
                    <td>' . intVal($product->total_qty) . '</td>
                    <td style="text-align: right;">' . formatCurrency($product->price) . '</td>
                    <td style="text-align: right;">' . formatCurrency($product->total_qty * $product->price) . '</td>
                    <td class="text-center">' . ($product->product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '') . '</td>
                </tr>
            ';
            }
        }

        $costs = $this->costs;

        if(count($costs) > 0) {
            $cost_service = [];
            $cost_other = [];
            foreach ($costs as $serviceQuotationCost) {
                if($serviceQuotationCost->cost->revenue_calculation) {
                    $cost_service[] = $serviceQuotationCost;
                } else {
                    $cost_other[] = $serviceQuotationCost;
                }
            }

            if (count($cost_service) > 0) {
                $html .= '<tr>
                <td><b>III</b></td>
                 <td colspan="6"><b>CHI PHÍ DỊCH VỤ ĐI KÈM</b></td>
                </tr>

                <tr>
                    <td></td>
                    <td style="text-align: center" colspan="3"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

                foreach ($cost_service as $index => $cost) {
                    $html .= '
                <tr>
                    <td>' . ($index + 1) . '</td>
                    <td colspan="3" style="text-align: center">' . $cost->name . '</td>
                    <td colspan="2" style="text-align: center">' . formatCurrency($cost->value) . '</td>
                    <td colspan="2" style="text-align: center">' . ($cost->note) . '</td>
                </tr>
            ';
                }
            }

            if (count($cost_other) > 0) {
                $html .= '<tr>
                <td><b>IV</b></td>
                 <td colspan="6"><b>CHI PHÍ KHÁC</b></td>
                </tr>

                <tr>
                    <td></td>
                    <td style="text-align: center" colspan="3"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

                foreach ($cost_other as $index => $cost) {
                    $html .= '
                <tr>
                    <td>' . ($index + 1) . '</td>
                    <td colspan="3" style="text-align: center">' . $cost->name . '</td>
                    <td colspan="2" style="text-align: center">' . formatCurrency($cost->value) . '</td>
                    <td colspan="2" style="text-align: center">' . ($cost->note) . '</td>
                </tr>
            ';
                }
            }
        }

//        if (count($costs) > 0) {
//
//            $html .= '<tr>
//                <td><b>III</b></td>
//                 <td colspan="6"><b>CHI PHÍ DỊCH VỤ</b></td>
//                </tr>
//
//                <tr>
//                    <td></td>
//                    <td style="text-align: center" colspan="3"><b>Tên chi phí</b></td>
//                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
//                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
//                </tr>
//                ';
//
//            foreach ($costs as $index => $cost) {
//                $html .= '
//                <tr>
//                    <td>' . ($index + 1) . '</td>
//                    <td colspan="3" style="text-align: center">' . $cost->name . '</td>
//                    <td colspan="2" style="text-align: center">' . formatCurrency($cost->value) . '</td>
//                    <td colspan="2" style="text-align: center">' . ($cost->note) . '</td>
//                </tr>
//            ';
//            }
//        }

        $html .= '
                <tr>
                    <td><b>V</b></td>
                    <td colspan="6"><b>TỔNG THANH TOÁN</b></td>
                </tr>';

        if($this->delivery_cost > 0 ){
            $html .=
                '<tr>
                    <td></td>
                    <td colspan="5">Chi phí vận chuyển</td>
                    <td colspan="2" style="text-align: right;">' . formatCurrency($this->delivery_cost) . '</td>
                </tr>
               ';
        }


        $html .= '<tr>
                    <td></td>
                    <td colspan="5">Tổng thành tiền</td>
                    <td colspan="2" style="text-align: right;">' . formatCurrency($this->total_price) . '</td>
                </tr>';


        if ($this->vat_cost > 0) {
            $html .=
                '<tr>
                    <td></td>
                    <td colspan="5">Thuế VAT</td>
                    <td colspan="2" style="text-align: right;">' . formatCurrency($this->vat_cost) . '</td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="5">Tổng thanh toán</td>
                    <td colspan="2" style="text-align: right;">' . formatCurrency($this->payed_cost) . '</td>
                </tr>';
        }

        $html .= '
                <tr>
                    <td></td>
                    <td colspan="6"><b>Bằng chữ: ' . ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng</b></td>
                </tr>
            </tbody>
        </table>
        ';
        return $html;
    }

    public function getServiceTableTemplate2()
    {
        $services = $this->items;
        $html = '
            <p><b>I - DỊCH VỤ</b></p>
            <table width="100%">
                <thead>
                <tr>
                    <th width="5%">TT</th>
                    <th>Tên dịch vụ</th>
                    <th>SL</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
                </thead>
                <tbody>';
        $total_service_cost = 0;

        foreach ($services as $index => $service) {
            $total_service_cost += $service->qty * $service->price;
            $html .= '<tr>
                        <td>' . ($index + 1) . '</td>
                        <td>' . $service->service_name . ' - ' . ($service->service_level->level->name ?? '') . '
                        <br> Ghi chú: '.$service->note.'
                        </td>
                        <td>' . truncate_number($service->qty) . '</td>
                        <td style="text-align: right;">' . formatCurrency($service->price) . '</td>
                        <td style="text-align: right;">' . formatCurrency($service->qty * $service->price) . '</td>
                    </tr>';
        }
        $html .= '
                <tr>
                    <td></td>
                    <td colspan="3"><b>Tổng dịch vụ</b></td>
                    <td style="text-align: right;"><b>' . formatCurrency($total_service_cost) . '</b></td>
                </tr>
            </tbody>
        </table>';
        $products = ServiceQuotationItemProduct::query()->where('service_quotation_id', $this->id)->get();

        $productGroup = $products->groupBy('product_id')->map(function ($products) {
            $products->first()->total_qty = $products->sum('qty');
            return $products->first();
        })->values();

        $product_total_cost = 0;
        if (count($productGroup) > 0) {
            $html .= '
            <p><b>II - VẬT TƯ HÀNG HOÁ</b></p>
            <table width="100%">
                <thead>
                <tr>
                    <th width="5%">TT</th>
                    <th>Tên sản phẩm dịch vụ</th>
                    <th>ĐVT</th>
                    <th>SL</th>
                    <th>Đơn giá(VNĐ)</th>
                    <th>Thành tiền</th>
                    <th>Hình ảnh tham khảo</th>
                </tr>
                </thead>
                <tbody>';

            foreach ($productGroup as $index => $product) {
                $product_total_cost += $product->total_qty * $product->price;
                $html .= '<tr>
                                <td>' . ($index + 1) . '</td>
                                <td style="word-break: break-word;">
                                    <div><b>' . $product->product_name . '</b></div>' . ($product->note ? ('Ghi chú: ' . $product->note . '<br>') : '') . '
                                    <span>Model: ' . $product->model_name . '</span><br>
                                    <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                                    <span>Xuất xứ: ' . $product->origin_name . '</span><br>';
                if ($product->attribute_extra_content) {
                    $html .= '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>';
                }

                $html .= '</td>
                                <td>' . $product->unit_name . '</td>
                                <td>' . intVal($product->total_qty) . '</td>
                                <td style="text-align: right;">' . formatCurrency($product->price) . '</td>
                                <td style="text-align: right;">' . formatCurrency($product->total_qty * $product->price) . '</td>
                                <td class="text-center">' . ($product->product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '') . '</td>
                            </tr>';
            }

            $html .= ' <tr>
                        <td></td>
                        <td colspan="5"><b>Tổng vật tư hàng hoá</b></td>
                        <td style="text-align: right;"><b>' . formatCurrency($product_total_cost) . '</b></td>
                    </tr>
                </tbody>
            </table>';
        }
        $costs = $this->costs;
        $total_cost_other = 0;

        if(count($costs) > 0) {
            $cost_service = [];
            $cost_other = [];
            foreach ($costs as $serviceQuotationCost) {
                if($serviceQuotationCost->cost->revenue_calculation) {
                    $cost_service[] = $serviceQuotationCost;
                } else {
                    $cost_other[] = $serviceQuotationCost;
                }
            }

            if (count($cost_service) > 0) {
                $total_cost = 0;
                $html .=
                    '<p><b>III - CHI PHÍ DỊCH VỤ ĐI KÈM</b></p>
            <table width="100%">
                <thead>
                <tr>
                    <th width="5%">TT</th>
                    <th width="50%">Tên chi phí</th>
                    <th width="16%">Thành tiền</th>
                    <th>Ghi chú</th>
                </tr>
                </thead>
                <tbody>';
                foreach ($cost_service as $index => $cost) {
                    $html .= ' <tr>
                                <td>' . ($index + 1) . '</td>
                                <td>' . $cost->name . '</td>
                                <td style="text-align: right">' . formatCurrency($cost->value) . '</td>
                                <td>' . $cost->note . '</td>
                            </tr>';

                    $total_cost += $cost->value;
                }

            $html .= '<tr>
                        <td></td>
                        <td><b>Tổng chi phí</b></td>
                        <td style="text-align: right;"><b>' . formatCurrency($total_cost) . '</b></td>
                        <td></td>
                    </tr> </table>';
            }

            if (count($cost_other) > 0) {
                $total_cost = 0;
                $html .=
                    '<p><b>IV - CHI PHÍ KHÁC</b></p>
            <table width="100%">
                <thead>
                <tr>
                    <th width="5%">TT</th>
                    <th  width="50%">Tên chi phí</th>
                    <th width="16%">Thành tiền</th>
                    <th>Ghi chú</th>
                </tr>
                </thead>
                <tbody>';
                foreach ($cost_other as $index => $cost) {
                    $html .= ' <tr>
                                <td>' . ($index + 1) . '</td>
                                <td>' . $cost->name . '</td>
                                <td style="text-align: right">' . formatCurrency($cost->value) . '</td>
                                <td>' . $cost->note . '</td>
                            </tr>';

                    $total_cost += $cost->value;
                }

                $html .= '<tr>
                        <td></td>
                        <td><b>Tổng chi phí</b></td>
                        <td style="text-align: right;"><b>' . formatCurrency($total_cost) . '</b></td>
                        <td></td>
                    </tr> </table>';
            }
        }

//        if (count($costs) > 0) {
//            $html .=
//                '<p><b>III - CHI PHÍ DỊCH VỤ</b></p>
//            <table width="100%">
//                <thead>
//                <tr>
//                    <th width="5%">TT</th>
//                    <th>Tên chi phí</th>
//                    <th width="16%">Thành tiền</th>
//                    <th>Ghi chú</th>
//                </tr>
//                </thead>
//                <tbody>';
//            foreach ($costs as $index => $cost) {
////                dd($costs);
//                $total_cost_other += $cost->value;
//                $html .= ' <tr>
//                                <td>' . ($index + 1) . '</td>
//                                <td>' . $cost->name . '</td>
//                                <td style="text-align: right">' . formatCurrency($cost->value) . '</td>
//                                <td>' . $cost->note . '</td>
//                            </tr>';
//            }
//
//            $html .= '<tr>
//                        <td></td>
//                        <td><b>Tổng chi phí khác</b></td>
//                        <td style="text-align: right;"><b>' . formatCurrency($total_cost_other) . '</b></td>
//                        <td></td>
//                    </tr>
//                </tbody>
//            </table>';
//        }

        $html .=
            '<p><b>V - TỔNG THANH TOÁN</b></p>
            <table width="100%">
                <tbody>';

        if ($this->delivery_cost > 0) {
            $html .= '<tr>
                                    <td width="5%"></td>
                                    <td colspan="4"><b>Chi phí vận chuyển</b></td>
                                    <td style="text-align: right;"><b>' . formatCurrency($this->delivery_cost) . '</b></td>
                                </tr>
                              ';
        }

        $html .= '<tr>
                        <td width="5%"></td>
                        <td colspan="4"><b>Tổng thành tiền</b></td>
                        <td style="text-align: right;"><b>' . formatCurrency($this->total_price) . '</b></td>
                    </tr>';

        if ($this->vat_cost > 0) {
            $html .= '<tr>
                                    <td width="5%"></td>
                                    <td colspan="4"><b>Thuế VAT</b></td>
                                    <td style="text-align: right;"><b>' . formatCurrency($this->vat_cost) . '</b></td>
                                </tr>
                                <tr>
                                    <td width="5%"></td>
                                    <td colspan="4"><b>Tổng thanh toán</b></td>
                                    <td style="text-align: right;"><b>' . formatCurrency($this->payed_cost) . '</b></td>
                                </tr>';
        }
        $html .= '
                    <tr>
                        <td width="5%"></td>
                        <td colspan="5"><b>Bằng chữ: ' . ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng</b></td>
                    </tr>
                </tbody>
            </table>';

        return $html;
    }

    public function printListServiceMaintain($items)
    {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['NOI_DUNG_BAO_DUONG'] = $this->getServiceMaintainTable($items);
        $result['TEN_DICH_VU'] = @Service::query()->find($items[0]->service_id) ?
            mb_strtoupper(Service::query()->find($items[0]->service_id)->name, "UTF-8") : '';

        return $result;
    }

    public function getServiceMaintainTable($items)
    {
        $data = '';
        $service_maintains = ServiceMaintain::query()->where('service_id', $items[0]->service_id)->get();

        $service_levels = ServiceLevel::query()->whereIn('id', $items->pluck('service_level_id'))->get();

        $levels = Level::query()->whereIn('id', $service_levels->pluck('level_id'))->get();

        $rowLevels = '';
        $tdLevels = '';

        if (count($levels)) {
            $tdLevels .= '<td style="text-align: center" colspan="' . count($levels) . '"><b>Cấp bảo dưỡng</b></td>';
            foreach ($levels as $level) {
                $rowLevels .= '<td style="text-align: center"">' . $level->name . '</td>';
            }
        }

        foreach ($service_maintains as $index => $val) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . $val->name . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">' . $val->quantity . '</td>';

            $service_maintains_levels = ServiceMaintainLevel::query()->whereIn('service_maintain_id',
                $service_maintains->pluck('id')->toArray())
                ->whereIn('level_id', $service_levels->pluck('level_id'));

            foreach ($service_maintains_levels->where('service_maintain_id', $val->id)->get()
                         ->groupBy('level_id') as $maintainLevel) {

                $stringNote = NoteMaintenance::query()
                    ->whereIn('id', $maintainLevel->pluck('note_maintenance_id'))
                    ->get()->implode('key_name', ', ');

                $data = $data . '<td style="vertical-align: top; text-align: center">' . $stringNote . '</td>';
            }

            $data = $data . '<td style="vertical-align: top"> </td>';
            $data = $data . '<td style="vertical-align: top"> </td>';
            $data = $data . '<td style="vertical-align: top; width: 20%"> </td>';

            $data = $data . '</td>';
            $data = $data . '</tr>';
        }

        $data = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center" rowspan="2"><b>Nội dung kiểm tra bảo dưỡng</b></td>
                    <td style="text-align: center" rowspan="2"><b>SL</b></td>
                    ' . $tdLevels . '
                    <td style="text-align: center" colspan="2"><b>Kiểm tra</b></td>
                    <td style="text-align: center" rowspan="2"><b>Ghi chú</b></td>
                </tr>

                <tr>
                  ' . $rowLevels . '
                   <td style="text-align: center; width: 8%">Có</td>
                   <td style="text-align: center; width: 8%">Không</td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';

        $result['GHI_CHU'] = Service::getNote();

        $noteService = Service::query()->find($items[0]->service_id)->note;

        if ($noteService) {
            $data .= '<br><br> <span style="font-size: 16px">Ghi chú: ' . $noteService . '</span>' . $result['GHI_CHU'];
        } else {
            $data .= $result['GHI_CHU'];
        }

        return $data;
    }

}
