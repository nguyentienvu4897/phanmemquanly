<?php

namespace App;

use App\Model\Common\Company;
use App\Model\Sale\DeliveryPlace;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\CustomClasses\Format;
use \Carbon\Carbon;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\QuotationProduct;
use App\Model\Sale\QuotationProductPromoGroupOption;
use App\Model\Sale\QuotationProductPromoGroup;
use App\Model\Sale\PromoCampaign;
use App\Model\Sale\PromoCampaignProduct;
use App\Model\Sale\QuotationCost;
use App\Model\Accounting\Cost;
use Auth;
use App\Employee;
use App\Model\Common\EmployeeHasRole;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\RootContractProduct;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\CustomClasses\Report;
use App\Model\Common\ReportTemplate;
use App\Model\Product\TmpProduct;
use App\Model\Product\Unit;
use App\Product;
use App\Model\Common\File;
use App\Helpers\FileHelper;

class Quotation extends BaseModel
{
    public const THIET_BI = 1;
    public const VAT_TU = 2;

    public const THUONG = 1;
    public const THANH_LY = 2;
    public const SUA_CHUA = 3;

    const DA_DUYET = 1;
    const CHO_DUYET = 2;
    const DANG_TAO = 3;
    const HET_HIEU_LUC = 4;

    // bổ sung status đã lập hợp đồng cho hợp đồng thúc đẩy
    const DA_LAP_HOP_DONG = 5;

    // trạng thái này không có define thêm để làm chức năng tìm kiếm theo trạng thái all báo giá
    const CO_HIEU_LUC = 0;
    const CHO_HIEU_LUC = 0;
    const TU_CHOI = 0;
    const TU_CHOI_DUYET_HIEU_LUC = 0;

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
            $model->save();
        });
    }

    protected $fillable = [
        'id', 'code', 'date_of_entering', 'price_type', 'customer_id', 'customer_name', 'customer_email', 'customer_mobile', 'customer_address', 'note', 'parent_id',
        'path', 'sale_cost', 'sale_invoice', 'total_extra_cost', 'extra_cost_type', 'vat_extra_cost_percent', 'vat_extra_cost', 'commission_cost_percent', 'commission_cost',
        'total_cost', 'cost_after_sale', 'cost_after_commission', 'vat_percent', 'vat_cost', 'payed_cost', 'status', 'approver_id', 'approved_date', 'created_by',
        'extra_cost_total', 'customer_contact_id', 'customer_contact_name', 'customer_contact_phone', 'approve_comment', 'customer_type', 'identity_card_number', 'quotation_type'
    ];

    public static function getConst($name) {
        return constant("self::{$name}");
    }

    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function contact()
    {
        return $this->belongsTo('App\Model\Sale\CustomerContact', 'customer_contact_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function parent()
    {
        return $this->belongsTo('App\Quotation', 'parent_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Sale\QuotationProduct', 'quotation_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function root()
    {
        return $this->belongsTo('App\Quotation', 'root_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany('App\Model\Sale\QuotationCost', 'parent_id', 'id');
    }

    public function child()
    {
        return $this->hasOne('App\Quotation', 'root_id', 'id');
    }

    public function delivery_place_root()
    {
        return $this->belongsTo(DeliveryPlace::class, 'delivery_place_id');
    }

    public function getQuotationHeaderAttribute($value)
    {
        return $this->header ?: '/images/maubaogia.png';
    }

    public function getExtraContent($price = 0)
    {
        $result = [];
        $result['HEADER'] = $this->quotation_header;
        $result['NGAY_BAO_GIA'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['SO_BAO_GIA'] = $this->code;
        $result['CHI_TIET'] = $price != 1 ? $this->product_table_for_extra_content : $this->product_table_for_extra_content_with_price;
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        return $result;
    }

    public static function getDataForShow($id)
    {
        $quotation = self::where('id', $id)
            ->with([
                'root' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'products' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products'])
                        ->with([
                            'calculated_promo' => function ($q1) {
                                $q1->with([
                                    'options' => function ($q3) {
                                        $q3->with([
                                            'product' => function ($q4) {
                                                $q4->with([
                                                    'brand' => function ($q5) {
                                                        $q5->select(['id', 'name']);
                                                    }
                                                ])->select(['id', 'brand_id', 'avatar']);
                                            },
                                        ])->where('is_selected', true);
                                    }
                                ]);
                            },
                            'promo_campaign' => function ($q1) {
                                $q1->select(['id', 'name']);
                            }
                        ]);
                },
                'customer',
                'costs.cost',
                'delivery_place_root'
            ])
            ->first();

        $costs = [];
        $revenue_costs = [];
        foreach ($quotation->costs as $c) {
            if ($c->cost->revenue_calculation) {
                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }
        }

        $result = $quotation->toArray();
        $result['costs'] = $costs;
        $result['revenue_costs'] = $revenue_costs;
        return $result;
    }

    public static function getDataForEdit($id)
    {
        $quotation = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->with([
                        'real_product' => function ($query) {
                            $query->with(['unit', 'brand', 'origin', 'group', 'product_galleries', 'model']);
                        },
                        'tmp_product' => function ($query) {
                            $query->with(['unit', 'brand', 'origin', 'group', 'product_galleries', 'model']);
                        },
                        'calculated_promo' => function ($q1) {
                            $q1->with([
                                'options' => function ($q3) {
                                    $q3->with([
                                        'product' => function ($q4) {
                                            $q4->select(['id', 'brand_id', 'avatar']);
                                        },
                                    ]);
                                }
                            ]);
                        }
                    ]);
                },
                'customer' => function ($q) {
                    $q->with([
                        'delivery_places' => function ($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                },
                'contact',
                'parent' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'costs.cost',
                'attachments',
                'delivery_place_root'
            ])
            ->first();
        $products = [];
        foreach ($quotation->products as $product) {
            if ($product->promo_campaign_id && PromoCampaign::checkActive($product->promo_campaign_id, $quotation->customer_id, $quotation->created_by)) {
                $product->promo_campaign = PromoCampaign::getDataForUse($product->promo_campaign_id);
                $product->has_promo_campaign = true;
            }

            array_push($products, $product->getDataForQuotationEdit());
        }
        if ($quotation->approver && $quotation->approver->info) $quotation->approver->fullname = $quotation->approver->info->fullname;

        $costs = [];
        $revenue_costs = [];
        foreach ($quotation->costs as $c) {
            if ($c->cost->revenue_calculation) {
                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }
        }

        $result = $quotation->toArray();
        $result['products'] = $products;
        $result['costs'] = $costs;
        $result['revenue_costs'] = $revenue_costs;
        return $result;
    }

    public static function getDataForContract($id)
    {
        $object = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->with(['real_product.image', 'real_product.thumbnails'])->select(['*', 'product_attributes as attribute_products']);
                },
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
                'costs.cost',
                'contact'
            ])
            ->firstOrFail();
        foreach ($object->products as $product) {
            $exist = PromoCampaignProduct::from('promo_campaign_products as pcp')
                ->join('promo_campaigns as pc', 'pcp.parent_id', '=', 'pc.id')
                ->where('pcp.product_id', $product->product_id)
                ->where('pc.status', 1)
                ->where('pc.from_date', '<=', date('Y-m-d'))
                ->where('pc.to_date', '>=', date('Y-m-d'))
                ->first();
            $product->has_promo_campaign = !!$exist;
        }
        $result = $object->toArray();
        if ($result['customer']['customer_type'] == 2 && !$result['customer']['tax_code'] && $result['customer']['parent']) {
            $result['customer'] = $result['customer']['parent'];
        }
        return $result;
    }

    public static function getDataForTmpProductChange($id)
    {
        $quotation = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->with([
                        'real_product' => function ($query) {
                            $query->with(['unit', 'brand', 'origin', 'group', 'model', 'product_galleries']);
                        },
                        'tmp_product' => function ($query) {
                            $query->with([
                                'unit', 'brand', 'origin', 'group', 'model', 'product_galleries',
                                'product' => function ($q1) {
                                    $q1->with(['unit', 'brand', 'origin', 'group', 'product_galleries']);
                                }
                            ]);
                        }
                    ]);
                },
                'customer' => function ($q) {
                    $q->with([
                        'delivery_places' => function ($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                },
                'contact',
                'costs',
                'child' => function ($q) {
                    $q->select(['id', 'code', 'root_id']);
                },
            ])
            ->first();
        $products = [];
        foreach ($quotation->products as $product) {
            array_push($products, $product->getDataForTmpProductChange($quotation));
        }
        if ($quotation->approver && $quotation->approver->info) $quotation->approver->fullname = $quotation->approver->info->fullname;
        $result = $quotation->toArray();
        $result['products'] = $products;
        return $result;
    }

    public function getHasTmpProductAttribute()
    {
        foreach ($this->products as $p) {
            if ($p->tmp_product_id) return true;
        }
        return false;
    }

    public function getPrintDataAttribute($value)
    {
        $result = $this->getPrintData(0);
        return $result;
    }

    public function getPrintData($print_type)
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
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        $result['EMAIL_NGUOI_BAO_GIA'] = $this->employee_create->info->email;
        $result['HIEU_LUC_BAO_GIA'] = $this->date_of_entering ? Carbon::parse($this->created_at->addDays($this->date_of_entering))->format("d/m/Y") : '';
        $result['MA_KHACH_HANG'] = $this->customer_name;
        if ($print_type == 2) $result['CHI_TIET_BAO_GIA'] = $this->product_table_for_extra_content_with_price;
        else $result['CHI_TIET_BAO_GIA'] = $this->product_table;
        $result['CHI_TIET_CHI_PHI'] = $this->cost_table;
        $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['THANH_TIEN'] = formatCurrency($this->total_cost);
        $result['TONG_CHI_PHI'] = formatCurrency($this->sum_cost);
        $result['TONG_TRUOC_THUE'] = formatCurrency($this->cost_before_vat);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['TONG_CONG'] = formatCurrency($this->payed_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['VAT_NOTE'] = formatCurrency($this->vat_percent) ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';
        $result['GIA_TRI_BAO_GIA'] = '
			<table class="block no-border" style="width:100%">
				<tbody>' .
            (
            $this->delivery_cost > 0 ?
                '<tr style="border-bottom:1px solid #cccccc">
							<td style="text-align:left"><strong style="white-space: nowrap">Chi phí vận chuyển:</strong></td>
							<td style="text-align:right">' . $result['CHI_PHI_VAN_CHUYEN'] . '</td>
						</tr>'
                : ''
            ) .
            (
            $this->total_liquidation_sale > 0 ?
                '<tr style="border-bottom:1px solid #cccccc">
							<td style="text-align:left"><strong style="white-space: nowrap">Thành tiền:</strong></td>
							<td style="text-align:right">' . formatCurrency($this->total_cost_before_liquidation) . '</td>
						</tr>
						<tr style="border-bottom:1px solid #cccccc">
							<td style="text-align:left"><strong style="white-space: nowrap">Giảm giá:</strong></td>
							<td style="text-align:right">' . formatCurrency($this->total_liquidation_sale) . '</td>
						</tr>'
                : ''
            ) .
            (
            ($result['THANH_TIEN'] != $result['TONG_CONG'] && $print_type != 1) ?
                '<tr style="border-bottom:1px solid #cccccc">
							<td style="text-align:left"><strong style="white-space: nowrap">' . ($this->total_liquidation_sale > 0 ? 'Thành tiền sau giảm giá' : 'Thành tiền') . ':</strong></td>
							<td style="text-align:right">' . $result['THANH_TIEN'] . '</td>
						</tr>'
                : ''
            ) .
            (
            $this->sum_cost > 0 ?
                '<tr style="border-bottom:1px solid #cccccc">
							<td style="text-align:left"><strong style="white-space: nowrap">Tổng chi phí:</strong></td>
							<td style="text-align:right">' . $result['TONG_CHI_PHI'] . '</td>
						</tr>'
                : ''
            ) .
            (
            ($this->delivery_cost > 0 && $print_type != 1) ?
                '<tr style="border-bottom:1px solid #cccccc">
							<td style="text-align:left"><strong style="white-space: nowrap">Tổng trước thuế:</strong></td>
							<td style="text-align:right">' . $result['TONG_TRUOC_THUE'] . '</td>
						</tr>'
                : ''
            ) .
            (
            ($result['VAT'] && $print_type != 1) ?
                '<tr style="border-bottom:1px solid #cccccc">
							<td style="text-align:left"><strong style="white-space: nowrap">Thuế VAT (' . $result['VAT'] . '%):</strong></td>
							<td style="text-align:right">' . $result['THUE_VAT'] . '</td>
						</tr>'
                : ''
            ) .
            '<tr style="border-bottom:1px solid #cccccc">
						<td style="text-align:left"><strong style="white-space: nowrap">Tổng cộng:</strong></td>
						<td style="text-align:right">' . $result['TONG_CONG'] . '</td>
					</tr>
					<tr>
						<td style="text-align:left; width: 25%"><strong style="white-space: nowrap">Bằng chữ:</strong></td>
						<td style="text-align:right">' . $result['BANG_CHU'] . ' đồng</td>
					</tr>
				</tbody>
			</table>';
        return $result;
    }

    public function getProductTableAttribute($value)
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center; width: 40px">' . ($index + 1) . '</td>';
            $data = $data . '<td>
                <div>
                    <b>' . $product->product_name . '</b>
                </div>
                <i style="font-size: 0.8em">' . $product->note . '</i>
                <div>
                    Model: ' . $product->model_name . '</br>' . $product->attribute . '
                </div>
            </td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->quantity) . " " . ($product->unit_name) . '</td>';
            if ($this->quotation_type == self::THANH_LY) {
                $data = $data . '<td style="vertical-align: top; text-align: center">' . formatCurrency($product->price_before_liquidation) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($product->total_amount_before_liquidation) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($product->total_liquidation_sale) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($product->total_amount) . '</td>';
            } else {
                $data = $data . '<td style="vertical-align: top; text-align: center">' . formatCurrency($product->price) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right">' . formatCurrency($product->total_amount) . '</td>';
            }
            if ($this->type == self::THIET_BI && $this->quotation_type != self::THANH_LY) $data = $data . '<td style="vertical-align: top">' . $product->guarantee_data . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">' . ($product->avatar ? '<img width="75" height="75" src="' . $product->avatar . '">' : '') . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>'
            . ($this->quotation_type == self::THANH_LY ? '<td style="text-align: center"><b>Giảm giá</b></td><td style="text-align: center"><b>Thành tiền sau giảm giá</b></td>' : '')
            . ($this->type == self::THIET_BI && $this->quotation_type != self::THANH_LY ? '<td style="text-align: center"><b>Bảo hành</b></td>' : '') .
            '<td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function getCostTableAttribute($value)
    {
        if (!count($this->costs)) return '';
        $data = '';
        foreach ($this->costs as $index => $c) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center; width: 40px">' . ($index + 1) . '</td>';
            $data = $data . '<td>' . $c->name . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($c->value) . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b></td>
                    <td style="text-align: center"><b>Chi phí</b></td>
                    <td style="text-align: center"><b>Giá trị</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function getExcelDataAttribute($value)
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
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        $result['EMAIL_NGUOI_BAO_GIA'] = $this->employee_create->info->email;
        $result['HIEU_LUC_BAO_GIA'] = $this->date_of_entering ? Carbon::parse($this->created_at->addDays($this->date_of_entering))->format("d/m/Y") : '';
        $result['MA_KHACH_HANG'] = $this->customer_name;
        $result['CHI_TIET_BAO_GIA'] = preg_replace('/<\/?br\s*>/', '<br>', $this->excel_product_table);
        $result['HANG_HOA'] = $this->products;
        $result['THANH_TIEN'] = formatCurrency($this->total_cost);
        $result['TONG_CHI_PHI'] = formatCurrency($this->sum_cost);
        $result['TONG_TRUOC_THUE'] = formatCurrency($this->cost_before_vat);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['TONG_CONG'] = formatCurrency($this->payed_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['DIEU_KHOAN_BAO_GIA'] = parseHTMLForExcel($this->footer);
        $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['PRODUCT_COUNT'] = count($this->products);
        $result['LOAI'] = $this->type;
        return $result;
    }

    public function getExcelExtraContentAttribute($value)
    {
        $result = [];
        $result['HEADER'] = $this->quotation_header;
        $result['NGAY_BAO_GIA'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['SO_BAO_GIA'] = $this->code;
        $result['HANG_HOA'] = QuotationProduct::where('quotation_id', $this->id)->get();
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        return $result;
    }

    public function getExtraContentAttribute($value)
    {
        $result = [];
        $result['HEADER'] = $this->quotation_header;
        $result['NGAY_BAO_GIA'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['SO_BAO_GIA'] = $this->code;
        $result['CHI_TIET'] = $this->product_table_for_extra_content;
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        return $result;
    }

    public function getProductTableForExtraContentAttribute($value)
    {
        $data = '';
        $products = QuotationProduct::where('quotation_id', $this->id)->get();
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data .
                '<td>
                    <div><b>' . $product->product_name . '</b></div>
                    <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                    <span>Model: ' . $product->model_name . '</span><br>
                    <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">';
            $data = $data . ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
            if ($product->product_galleries) {
                $galleries = json_decode($product->product_galleries);
                foreach ($galleries as $img) {
                    $data = $data . '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                }
            }
            $data = $data . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductTableForExtraContentWithPriceAttribute($value)
    {
        $data = '';
        $products = QuotationProduct::where('quotation_id', $this->id)->get();
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data .
                '<td>
                    <div><b>' . $product->product_name . '</b></div>
                    <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                    <span>Model: ' . $product->model_name . '</span><br>
                    <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                '</td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->quantity) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->price) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->price * $product->quantity) . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">';
            $data = $data . ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
            if ($product->product_galleries) {
                $galleries = json_decode($product->product_galleries);
                foreach ($galleries as $img) {
                    $data = $data . '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                }
            }
            $data = $data . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function productTableForExtraContentWithPrice($contract_id)
    {
        $data = '';
        $products = QuotationProduct::where('quotation_id', $this->id)->get();
        foreach ($products as $index => $product) {
            $contract_product = RootContractProduct::where('contract_id', $contract_id)
                ->where('product_id', $product->product_id)
                ->where('unit_id', $product->unit_id)
                ->firstOrFail();
            $price = $contract_product->price + $contract_product->extra_cost / $contract_product->quantity;
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data .
                '<td>
                    <div><b>' . $product->product_name . '</b></div>
                    <span>Model: ' . $product->model_name . '</span><br>
                    <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                    <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                '</td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->quantity) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($price) . '</td>';
            $data = $data . '<td style="vertical-align: top">' . formatCurrency($price * $product->quantity) . '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">';
            $data = $data . ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
            if ($product->product_galleries) {
                $galleries = json_decode($product->product_galleries);
                foreach ($galleries as $img) {
                    $data = $data . '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                }
            }
            $data = $data . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public function getExcelProductTableAttribute($value)
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="vertical-align: center; text-align: center">' . ($index + 1) . '</td>';
            $data = $data . '<td colspan="2" style="vertical-align: center; word-wrap: break-word">' . excelSafe($product->product_name) . '<br>' . excelSafe($product->note) . '<br>' . $product->attribute_excel . '</td>';
            $data = $data . '<td style="vertical-align: center;">' . excelSafe($product->model_name) . '</td>';
            $data = $data . '<td style="vertical-align: center;">' . formatCurrency($product->quantity) . " " . ($product->unit ? $product->unit->name : '') . '</td>';
            $data = $data . '<td style="vertical-align: center;">' . formatCurrency($product->price) . '</td>';
            $data = $data . '<td style="vertical-align: center;">' . formatCurrency($product->total_amount) . '</td>';
            if ($this->type == self::THIET_BI) $data = $data . '<td style="vertical-align: center;">' . $product->guarantee_data . '</td>';
            $data = $data . '<td style="vertical-align: center;">' . ($product->avatar ? '<img width="50" height="50" src="' . safeImage($product->avatar) . '">' : '') . '</td>';
            $data = $data . '</tr>';
        }
        return $data;
    }

    public function canCreateContract()
    {
        return in_array($this->quotation_type, [self::THUONG, self::SUA_CHUA]) && Auth::user()->id == $this->created_by && $this->status == 1 && !$this->has_tmp_product;
    }

    public function canCreateSaleOrder()
    {
        return in_array($this->quotation_type, [self::THUONG, self::SUA_CHUA]) && Auth::user()->id == $this->created_by && $this->status == 1 && $this->can_retail && !$this->has_tmp_product;
    }

    public function canCreateRuleContract()
    {
        return $this->quotation_type == self::THUONG && Auth::user()->id == $this->created_by && $this->status == 1 && !$this->has_tmp_product;
    }

    public function canCreateLiquidationOrder()
    {
        return true;
        return $this->quotation_type == self::THANH_LY && Auth::user()->id == $this->created_by && $this->status == 1 && $this->can_retail && !$this->has_tmp_product;
    }

    public function canCreateLiquidationContract()
    {
        return $this->quotation_type == self::THANH_LY && Auth::user()->id == $this->created_by && $this->status == 1;
    }

    public function getCanRetailAttribute()
    {
        if ($this->price_type != 1) return false;
        foreach ($this->products as $p) {
            if (!$p->can_retail) return false;
        }
        return true;
    }

    /**
     * @return bool
     */
    public function canCopy()
    {
        if(auth()->user()->can('Xem tất cả báo giá') ||auth()->user()->can('Xem báo giá công ty') || auth()->user()->can('Xem báo giá phòng') || auth()->user()->can('Xem báo giá bộ phận')) return true;
        return false;
    }

    public static function searchByFilter($request)
    {
        $quotations = Quotation::from('quotations as q')
            ->join('employees as e', 'q.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->select([
                'q.id',
                'q.created_at',
                'q.code',
                'q.customer_id',
                'q.payed_cost',
                'q.created_by',
                'q.approved_date',
                'q.status',
                'q.customer_contact_phone',
                'q.customer_mobile',
                'q.customer_name',
                'q.root_id',
                'q.price_type',
                'q.quotation_type'
            ])->with([
                'employee_create' => withInfo(true),
                'products' => function ($q) {
                    $q->select(['id', 'quotation_id', 'product_id', 'tmp_product_id']);
                },
                'child' => function ($q) {
                    $q->select(['id', 'root_id']);
                },
                'root' => function ($q) {
                    $q->select(['id', 'code']);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code']);
                }
            ])->where('q.status', '!=', 0);

        if ($request->type == 'approved') {
            $quotations = $quotations->where('q.status', 1)->where('q.approver_id', Auth::user()->id);
        } else if ($request->type == 'department') {
            if (Auth::user()->isRole('Trưởng phòng'))
                $quotations = $quotations->where('ei.department_id', Auth::user()->info->department_id)->where('q.status', '!=', 3);
        } else if ($request->type == 'all') {
            if (Auth::user()->can('Xem tất cả báo giá')) {
                if (!empty($request->company)) {
                    $quotations = $quotations->where('ei.company_id', $request->company);
                }
            } else if (Auth::user()->can('Xem báo giá công ty')) {
                $quotations = $quotations->where('ei.company_id', Auth::user()->info->company_id);
            } else if (Auth::user()->can('Xem báo giá phòng')) {
                $department_ids = EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
                $quotations = $quotations->whereIn('ei.department_id', $department_ids);
            } else if (Auth::user()->can('Xem báo giá bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id', Auth::user()->id)->pluck('part_id')->toArray();
                $quotations = $quotations->whereIn('ei.part_id', $part_ids);
            } else $quotations = $quotations->where('q.created_by', Auth::user()->id);
            $quotations->where('q.status', '!=', 3)->where('q.created_by', '!=', config('admin'));
            if (!empty($request->department)) {
                $quotations = $quotations->where('ei.department_id', $request->department);
            }
        } else if ($request->type == 'count_report') {
        } else $quotations = $quotations->where('q.created_by', Auth::user()->id);

        if (!empty($request->quotation_type)) {
            $quotations = $quotations->where('q.quotation_type', $request->quotation_type);
        }

        if (!empty($request->quataion_types)) {
            $quotations = $quotations->whereIn('q.quotation_type', $request->quataion_types);
        }

        if (!empty($request->startDate)) {
            $quotations = $quotations->where('q.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $quotations = $quotations->where('q.created_at', '<', addDay($request->endDate));
        }

        if (!empty($request->companies)) {
            $quotations = $quotations->whereIn('ei.company_id', $request->companies);
        }

        if (!empty($request->departments)) {
            $quotations = $quotations->whereIn('ei.department_id', $request->departments);
        }

        if (!empty($request->parts)) {
            $request->parts = array_filter($request->parts);
            if (in_array('not_in_part', $request->parts)) {
                $request->parts = array_diff($request->parts, ['not_in_part']);
                $quotations = $quotations->where(function ($q) use ($request) {
                    return $q->whereIn('ei.part_id', $request->parts)->orWhereNull('ei.part_id');
                });
            } else {
                if (count($request->parts)) {
                    $quotations = $quotations->whereIn('ei.part_id', $request->parts);
                }
            }
        }

        if (!empty($request->employees)) {
            $quotations = $quotations->whereIn('q.created_by', $request->employees);
        }

        if (!empty($request->productName)) {
            $ids = QuotationProduct::where('product_name', 'like', '%' . $request->productName . '%')->pluck('quotation_id')->toArray();
            $quotations = $quotations->whereIn('q.id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = QuotationProduct::where('code', 'like', '%' . $request->productCode . '%')->pluck('quotation_id')->toArray();
            $quotations = $quotations->whereIn('q.id', array_unique($ids));
        }

        if (!empty($request->code)) {
            $quotations = $quotations->where('q.code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->customer)) {
            $quotations = $quotations->where('q.customer_id', $request->customer);
        }

        if (!empty($request->customer_name)) {
            $quotations = $quotations->where('q.customer_name', 'like', '%' . $request->customer_name . '%');
        }

        if (!empty($request->created_by)) {
            $quotations = $quotations->where('q.created_by', $request->created_by);
        }

        if (!empty($request->customer_phone)) {
            $phone = $request->customer_phone;
            $quotations = $quotations->where(function ($q) use ($phone) {
                $q->where('q.customer_contact_phone', 'like', '%' . $phone . '%')
                    ->orWhere('q.customer_mobile', 'like', '%' . $phone . '%');
            });
        }

        if (!empty($request->status)) {
            if (is_array($request->status)) {
                $quotations = $quotations->whereIn('q.status', $request->status);
            } else {
                $quotations = $quotations->where('q.status', $request->status);
            }
        }

        if (!empty($request->payed_cost_from)) {
            $money = str_replace(',', '', $request->payed_cost_from);
            $quotations = $quotations->where('payed_cost', '>=', $money);
        }

        if (!empty($request->payed_cost_to)) {
            $money = str_replace(',', '', $request->payed_cost_to);
            $quotations = $quotations->where('payed_cost', '<=', $money);
        }

        if (empty($request->get('order'))) {
            $quotations = $quotations->orderBy('q.created_at', 'DESC');
        }

        return $quotations;
    }

    public function getPrintTemplateAttribute()
    {
        return $this->getPrintTemplate(0);
    }

    public function getPrintTemplate($print_type)
    {
        if ($this->type == self::THIET_BI) {
            $template = ReportTemplate::where('id', ReportTemplate::BAO_GIA_THIET_BI)->firstOrFail();
        } else if ($this->type == self::VAT_TU) {
            $template = ReportTemplate::where('id', ReportTemplate::BAO_GIA_VAT_TU)->firstOrFail();
        } else return '';
        $template = fillReport($template->template, $this->getPrintData($print_type));
        $template = clearNull($template);

        return $template;
    }

    public function syncAttachments($fileIds)
    {
        FileHelper::copyFiles($fileIds, $this->id, self::class, 'quotations');
    }

    public function syncProducts($products)
    {
        QuotationProductPromoGroupOption::where('quotation_id', $this->id)->delete();
        QuotationProductPromoGroup::where('quotation_id', $this->id)->delete();
        QuotationProduct::where('quotation_id', $this->id)->delete();
        foreach ($products as $quotation_product) {
            if (isset($quotation_product['product_id'])) {
                $product = Product::where('id', $quotation_product['product_id'])->with(['videos', 'product_galleries', 'categories'])->firstOrFail();
            } else {
                $product = TmpProduct::where('id', $quotation_product['tmp_product_id'])->with(['videos', 'product_galleries', 'categories'])->firstOrFail();
            }
            $product_videos = $product->videos;
            $product_attributes = $product->attribute_product;
            $product_galleries = $product->product_galleries;
            $product_categories = $product->categories;
            $unit = Unit::findOrFail($quotation_product['unit_id']);
            $item = new QuotationProduct();

            $item->product_id = isset($quotation_product['product_id']) ? $quotation_product['product_id'] : null;
            $item->tmp_product_id = (!$item->product_id && isset($quotation_product['tmp_product_id'])) ? $quotation_product['tmp_product_id'] : null;
            $item->product_name = $product->name;
            $item->model_name = $product->model->name;
            $item->model_id = $product->model_id;
            $item->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;
            $item->product_videos = isset($product_videos) ? json_encode($product_videos) : null;
            $item->product_galleries = isset($product_galleries) ? json_encode($product_galleries) : null;
            $item->product_categories = isset($product_categories) ? json_encode($product_categories) : null;
            $item->extend_attributes = $product->product_attributes;
            $item->standard_accessories = $product->standard_accessories;
            $item->unit_id = $unit->id;
            $item->unit_name = $unit->name;
            $item->quantity = $quotation_product['quantity'];
            $item->price_before_liquidation = setDefault($quotation_product, 'price_before_liquidation');
            $item->rate_liquidation = setDefault($quotation_product, 'rate_liquidation', 0);
            $item->liquidation_sale = setDefault($quotation_product, 'liquidation_sale', 0);
            $item->total_liquidation_sale = setDefault($quotation_product, 'total_liquidation_sale', 0);
            $item->total_amount_before_liquidation = setDefault($quotation_product, 'total_amount_before_liquidation');
            $item->price = $quotation_product['price'];
            $item->total_amount = $quotation_product['total_amount'];
            $item->note = isset($quotation_product['note']) ? $quotation_product['note'] : null;
            $item->created_by = Auth::user()->id;
            $item->quotation_id = $this->id;
            $item->avatar = $product->avatar;
            $item->product_type = $product->product_type;
            $item->serial_number = $product->serial_number;
            $item->code = $product->code;
            $item->brand_id = $product->brand_id;
            $item->manufacture_id = $product->manufacture_id;
            $item->brand_name = $product->brand->name;
            $item->manufacture_name = $product->manufacture->name;
            $item->origin_id = $product->origin_id;
            $item->origin_name = $product->origin->name;
            $item->group_id = $product->group_id;
            $item->norm = $product->norm;
            $item->guarantee = $product->guarantee;
            $item->guarantee_type = $product->guarantee_type;
            $item->promo_campaign_id = isset($quotation_product['promo_campaign_id']) ? $quotation_product['promo_campaign_id'] : null;
            if ($item->product_id) $item->unit_coefficient = Product::getUnitCoefficient($item->product_id, $item->unit_id);
            $item->save();

            if ($item->promo_campaign_id && isset($quotation_product['calculated_promo'])) {
                $item->syncPromoGroups($quotation_product['calculated_promo']);
            }
        }
    }

    public static function getCommonQuotationReport($customer, $quotation_type)
    {
        $rsp = Quotation::query()
            ->selectRaw(DB::raw('COUNT(*) as total, SUM(payed_cost) as total_cost'))
            ->where('customer_id', $customer->id)
            ->where('quotation_type', $quotation_type)
            ->where('status', 1)
            ->first();
        $total_quotation = $rsp->total;
        $total_cost_quotation = $rsp->total_cost;

        $quotations = Quotation::query()
            ->where('customer_id', $customer->id)
            ->where('quotation_type', $quotation_type)
            ->where('status', 1)
            ->get();

        return [
            'title' => $quotation_type == Quotation::THANH_LY ? 'Báo giá thanh lý' : 'Báo giá hàng hóa',
            'total' => $total_quotation,
            'cost' => $total_cost_quotation,
            'quotations' => $quotations,
        ];
    }

    public function syncCosts($costs)
    {
        QuotationCost::where('parent_id', $this->id)->delete();
        if ($costs) {
            foreach ($costs as $c) {
                $cost = new QuotationCost();
                $cost->parent_id = $this->id;
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->value = $c['value'];
                $cost->note = setDefault($c, 'note');
                $cost->save();
            }
        }
    }

    public function getSumCostAttribute()
    {
        $sum = 0;
        foreach ($this->costs as $c) {
            $sum += $c->value;
        }
        return $sum;
    }

    public function getCostBeforeVatAttribute()
    {
        return $this->total_cost + $this->delivery_cost + $this->sum_cost;
    }

    public function getPrintMerchandiseTemplate($template_type)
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
        $result['NGAY'] = Carbon::parse($this->created_at)->format("d");
        $result['THANG'] = Carbon::parse($this->created_at)->format("m");
        $result['NAM'] = Carbon::parse($this->created_at)->format("Y");

        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        $result['EMAIL_NGUOI_BAO_GIA'] = $this->employee_create->info->email;
        $result['HIEU_LUC_BAO_GIA'] = $this->date_of_entering ? Carbon::parse($this->created_at->addDays($this->date_of_entering))->format("d/m/Y") : '';
        $result['MA_KHACH_HANG'] = $this->customer_name;

        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        $result['TINH_TP_CTY'] = $this->company->name_province;
        $result['QUAN_HUYEN_CTY'] = $this->company->name_district;
        $result['PHUONG_XA_CTY'] = $this->company->name_ward;
        $result['DUONG_THON_XOM_CTY'] = $this->company->name_hamlet;

        if ($template_type == 2) {
            $result['CHI_TIET_BAO_GIA'] = $this->product_table_extra_content2;
        } elseif ($template_type == 3) {
            $result['CHI_TIET_BAO_GIA'] = $this->product_table_extra_3;
        } else {
            $result['CHI_TIET_BAO_GIA'] = $this->product_table_extra_content;
        }

        $result['VAT_NOTE'] = formatCurrency($this->vat_percent) ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';
        $result['VAN_CHUYEN_NOTE'] = formatCurrency($this->delivery_cost) ? 'Đã bao gồm chi phí vận chuyển' : 'Chưa bao gồm chi phí vận chuyển';
        return $result;
    }

    public function getProductTableExtraContentAttribute()
    {
        $extend = app()->request->get('extend');
        $not_show_attribute = app()->request->get('not_show_attribute');
        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="' . ($not_show_attribute ? '6' : '7') . '"><b>HÀNG HÓA</b></td>
            </tr>';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data .= '<tr>';
            $data .= '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data .=
                '<td style="word-break: break-word;">
                        <div><b>' . $product->product_name . '</b></div>' . ($product->note ? ('Ghi chú: ' . $product->note . '<br>') : '') . '
                        <span>Model: ' . $product->model_name . '</span><br>
                        <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                        <span>Xuất xứ: ' . $product->origin_name . '</span><br>';
            if (!$not_show_attribute) {
                $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>' : '');
                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                        . ($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '');
                }
            }
            $data .= '</td>';
            $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
            $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->quantity) . '</td>';
            $data .= '<td style="vertical-align:  center; text-align: right">' . formatCurrency($product->price) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price * $product->quantity) . '</td>';
            if (!$not_show_attribute) {
                $data .= '<td style="vertical-align: center">' . $product->guarantee_data . '</td>';
            }
            $data .= '<td style="vertical-align: center; text-align: center">';
            $data .= ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
            if ($extend && $product->product_galleries) {
                $galleries = json_decode($product->product_galleries);
                foreach ($galleries as $img) {
                    $data .= '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                }
            }
            $data .= '</td> <tr>';
        }

        $costs = $this->costs;
        $total_value_cost = 0;
        $str = 'II';
        if (count($costs)) {
            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left" colspan="' . ($not_show_attribute ? '6' : '7') . '"><b>CHI PHÍ DỊCH VỤ</b></td>
                </tr>

                <tr>
                    <td></td>
                    <td style="text-align: center" colspan="' . ($not_show_attribute ? '3' : '4') . '"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($costs as $key => $cost) {
                $total_value_cost += $cost->value;
                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="' . ($not_show_attribute ? '3' : '4') . '" >' . ($cost->name) . '</td>';
                $data .= '<td style="text-align: right" colspan="2" >' . formatCurrency($cost->value) . '</td>';
                $data .= '<td style="text-align: center" colspan="1">' . ($cost->note) . '</td>';
                $data .= '</tr>';
            }
            $str = 'III';
        }
        if (floatval($this->delivery_cost) > 0) {
            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left" colspan="4"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right"colspan="3">' . formatCurrency($this->delivery_cost) . '</td>
                </tr>';
            if ($str === 'II') {
                $str = 'III';
            } else {
                $str = 'IV';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($this->total_cost + $this->delivery_cost + $total_value_cost);
        $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['TONG_CHI_PHI'] = formatCurrency($this->sum_cost);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng';
        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        $footer_table = '<div class="page-break"></div><table style="width: 100%">
                <tr>
                    <td style="text-align: center; width: 45px" class="no-border-top"><b>' . $str . '</b></td>
                    <td style="text-align: left"colspan="7" class="no-border-top"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';
        if ($result['VAT']) {
            $footer_table .= '
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT (' . $result['VAT'] . '%):</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['THUE_VAT'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>';
        }
        $footer_table .= '</table>';

        return '<div class="page-break"></div><table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; width: 45px"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    ' . ($not_show_attribute ? '' : '<td style="text-align: center"><b>Bảo hành</b></td> ') . '
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>' . $footer_table . '<p style="text-align:center"><strong>(Bằng chữ: ' . $result['BANG_CHU'] . ')</strong></p>';
    }

    public function getProductTableExtra3Attribute()
    {
        $extend = app()->request->get('extend');
        $not_show_attribute = app()->request->get('not_show_attribute');
        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="7"><b>HÀNG HÓA</b></td>
            </tr>';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data .= '<tr>';
            $data .= '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data .=
                '<td style="word-break: break-word;">
                        <div><b>' . $product->product_name . '</b></div>' . ($product->note ? ('Ghi chú: ' . $product->note . '<br>') : '') . '
                        <span>Model: ' . $product->model_name . '</span><br>
                        <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                        <span>Xuất xứ: ' . $product->origin_name . '</span><br>';
            if (!$not_show_attribute) {
                $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>' : '');
                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                        . ($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '');
                }
            }
            $data .= '</td>';
            $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
            $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->quantity) . '</td>';
            $data .= '<td style="vertical-align:  center; text-align: right">' . formatCurrency($product->price) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price * $product->quantity) . '</td>';
            if (!$not_show_attribute) {
                $data .= '<td style="vertical-align: center">' . $product->guarantee_data . '</td>';
            }
            $data .= '<td style="vertical-align: center; text-align: center">';
            $data .= ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
            if ($extend && $product->product_galleries) {
                $galleries = json_decode($product->product_galleries);
                foreach ($galleries as $img) {
                    $data .= '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                }
            }
            $data .= '</td> <tr>';
        }

        $costs = $this->costs;
        $total_value_cost = 0;
        $str = 'II';

        if (count($costs)) {

            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left" colspan="' . ($not_show_attribute ? '6' : '7') . '"><b>CHI PHÍ DỊCH VỤ</b></td>
                </tr>

                <tr>
                    <td></td>
                    <td style="text-align: center" colspan="' . ($not_show_attribute ? '3' : '4') . '"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($costs as $key => $cost) {
                $total_value_cost += $cost->value;

                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="' . ($not_show_attribute ? '3' : '4') . '" >' . ($cost->name) . '</td>';
                $data .= '<td style="text-align: right" colspan="2" >' . formatCurrency($cost->value) . '</td>';
                $data .= '<td style="text-align: center" colspan="1">' . ($cost->note) . '</td>';
                $data .= '</tr>';


            }
            $str = 'III';
        }

        if (floatval($this->delivery_cost) > 0) {
            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left" colspan="4"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right"colspan="3">' . formatCurrency($this->delivery_cost) . '</td>
                </tr>';
            if ($str === 'II') {
                $str = 'III';
            } else {
                $str = 'IV';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($this->total_cost + $this->delivery_cost + $total_value_cost);
        $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['TONG_CHI_PHI'] = formatCurrency($this->sum_cost);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng';
        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        $footer_table = '<div class="page-break"></div><table style="width: 100%">
                <tr>
                    <td style="text-align: center; width: 45px" class="no-border-top"><b>' . $str . '</b></td>
                    <td style="text-align: left"colspan="7" class="no-border-top"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';
        if ($result['VAT']) {
            $footer_table .= '
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT (' . $result['VAT'] . '%):</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['THUE_VAT'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>';
        }
        $footer_table .= '</table>';

        return '<div class="page-break"></div><table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; width: 45px"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    ' . ($not_show_attribute ? '' : '<td style="text-align: center"><b>Bảo hành</b></td> ') . '
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>' . $footer_table . '<p style="text-align:center"><strong>(Bằng chữ: ' . $result['BANG_CHU'] . ')</strong></p>';
    }

    public function getProductTableExtraContent2Attribute()
    {
        $extend = app()->request->get('extend');
        $not_show_attribute = app()->request->get('not_show_attribute');
        $data = '<div class="page-break"></div><b style="margin-bottom: 10px; display: block">I. HÀNG HÓA</b>';
        $products = QuotationProduct::where('quotation_id', $this->id)->get();
        foreach ($products as $index => $product) {
            $data .= '<tr>';
            $data .= '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data .=
                '<td style="word-break: break-word;">
                        <div><b>' . $product->product_name . '</b></div>' . ($product->note ? ('Ghi chú: ' . $product->note . '<br>') : '') . '
                        <span>Model: ' . $product->model_name . '</span><br>
                        <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                        <span>Xuất xứ: ' . $product->origin_name . '</span><br>';
            if (!$not_show_attribute) {
                $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>' : '');
                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                        . ($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '');
                }
            }
            $data .= '</td>';

            $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
            $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->quantity) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price) . '</td>';
            $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price * $product->quantity) . '</td>';
            if (!$not_show_attribute) {
                $data .= '<td style="vertical-align: center">' . $product->guarantee_data . '</td>';
            }
            $data .= '<td style="vertical-align: center; text-align: center">';
            $data .= ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
            if ($extend && $product->product_galleries) {
                $galleries = json_decode($product->product_galleries);
                foreach ($galleries as $img) {
                    $data .= '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                }
            }
            $data .= '</td> <tr>';
        }
        $data .= '<tr>
            <td></td>
            <td colspan="4" style="text-align: left"><b>Tổng tiền hàng</b></td>
            <td colspan="3" style="text-align: right"><b>' . formatCurrency($this->total_cost) . '</b></td>
        </tr>';

        $data = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                    ' . ($not_show_attribute ? '' : '<td style="text-align: center"><b>Bảo hành</b></td> ') . '
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        $str = 'II';

        $costs = $this->costs;
        $total_value_cost = 0;
        if (count($costs)) {
            $data_cost = '<br><div class="page-break"></div><b style="margin-bottom: 10px; display: block">' . $str . ' - DỊCH VỤ</b>';
            $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td colspan="4" style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                            <td colspan="2" style="text-align: center"><b>Ghi chú</b></td>
                        </tr>
                    </thead>
                    <tbody>';
            foreach ($costs as $key => $cost) {
                $total_value_cost += $cost->value;
                $data_cost .= '<tr>';
                $data_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data_cost .= '<td colspan="4" style="vertical-align: top">' . ($cost->name) . '</td>';

                $data_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost->value) . '</td>';
                $data_cost .= '<td colspan="2" >' . ($cost->note) . '</td>';
                $data_cost .= '</tr>';
            }

            $data_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: center"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="3" style="text-align: right"><b>' . formatCurrency($total_value_cost) . '</b></td>
                </tr>';
            $data_cost .= '</tbody></table>';
            $data .= $data_cost;
            $str = 'III';
        }

        if (floatval($this->delivery_cost) > 0) {
            $data .= '
            <br><div class="page-break"></div><b style="margin-bottom: 10px; display: block">' . $str . '. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 40px"></td>
                    <td colspan="4" style="text-align: left"><b>Chi phí vận chuyển</b></td>
                    <td colspan="3" style="vertical-align: top; text-align: right"><b>' . formatCurrency($this->delivery_cost) . '</b></td>
                </tr>
            </table>';
            if ($str === 'II') {
                $str = 'III';
            } else {
                $str = 'IV';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($this->total_cost + $this->delivery_cost + $total_value_cost);
        $result['CHI_PHI_VAN_CHUYEN'] = formatCurrency($this->delivery_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['TONG_CHI_PHI'] = formatCurrency($this->sum_cost);
        $result['VAT'] = formatCurrency($this->vat_percent);
        $result['THUE_VAT'] = formatCurrency($this->vat_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng';
        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $this->footer);
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;

        if ($result['VAT']) {
            $data .= '
            <br><div class="page-break"></div><b style="margin-bottom: 10px; display: block">' . $str . '. TỔNG THANH TOÁN</b>
            <table style="width: 100%">
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT (' . $result['VAT'] . '%)</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['THUE_VAT'] . '</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>
            </table>';
        }
        $data .= '<p style="text-align: center;"><strong>(Bằng chữ: <b>' . $result['BANG_CHU'] . ')</b></strong></p>';

        return $data;
    }

    public function getPrintSpecifications()
    {
        $result = [];
        $result['HEADER'] = $this->quotation_header;
        $result['NGAY_BAO_GIA'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['SO_BAO_GIA'] = $this->code;
        $result['CHI_TIET'] = $this->product_table_for_extra_info;
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        return $result;
    }

    public function getProductTableForExtraInfoAttribute($value)
    {
        $data = '';
        $products = QuotationProduct::where('quotation_id', $this->id)->get();
        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
            $data = $data .
                '<td>
                    <div><b>' . $product->product_name . '</b></div>
                    <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                    <span>Model: ' . $product->model_name . '</span><br>
                    <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                '</td>';
            $data = $data . '<td style="vertical-align: top; text-align: center">';
            $data = $data . ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
            if ($product->product_galleries) {
                $galleries = json_decode($product->product_galleries);
                foreach ($galleries as $img) {
                    $data = $data . '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                }
            }
            $data = $data . '</td>';
            $data = $data . '</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    public static function updateStatusQuotations($ids = [], $status) {
        self::query()->whereIn('id', $ids)->update(['status' => $status]);
    }

}
