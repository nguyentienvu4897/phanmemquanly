<?php

namespace App\Model\Sale;

use App\Helpers\FileHelper;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\Cost;
use App\BaseModel;
use App\Model\Common\File;
use App\Model\Product\ProductUnit;
use App\Employee;
use App\Model\Accounting\CompanyCost;
use App\Model\Sale\ProjectAnalysis\ProjectAnalysis;
use App\Services\Sale\SupportAccountingService;
use App\Traits\GenerateCodeTrait;
use App\Traits\ImplementDepartmentTrait;
use Carbon\Carbon;
use App\Model\Common\ModelCost;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class ProjectQuotation extends BaseModel
{
    use GenerateCodeTrait, ImplementDepartmentTrait;

    protected $prefix = "BGDA";

    const CO_HIEU_LUC = 1;
    const CHO_HIEU_LUC = 2;
    const DANG_TAO = 3;
    const CHO_DUYET = 4;
    const DA_DUYET = 5;
    const TU_CHOI = 6;
    const TU_CHOI_DUYET_HIEU_LUC = 7;
    const HET_HIEU_LUC = 8;

    const TYPE_FIRM = 4; // báo giá hãng
    const TYPE_PROJECT = 5; // báo giá dự án

    public const STATUSES = [
        [
            'id' => self::CO_HIEU_LUC,
            'name' => 'Có hiệu lực',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_HIEU_LUC,
            'name' => 'Chờ hiệu lực',
            'type' => 'warning'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::TU_CHOI,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::TU_CHOI_DUYET_HIEU_LUC,
            'name' => 'Không duyệt hiệu lực',
            'type' => 'danger'
        ],
        [
            'id' => self::HET_HIEU_LUC,
            'name' => 'Hết hiệu lực',
            'type' => 'danger'
        ]
    ];

    public static function getConst($name)
    {
        return constant("self::{$name}");
    }

    public function tabs()
    {
        return $this->hasMany(ProjectQuotationTab::class, 'parent_id', 'id');
    }

    public function products()
    {
        return $this->hasMany(ProjectQuotationGroupProduct::class, 'project_quotation_id', 'id');
    }

    public function groups()
    {
        return $this->hasMany(ProjectQuotationGroup::class, 'parent_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    public function valid_approver()
    {
        return $this->belongsTo(Employee::class, 'valid_approver_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function contact()
    {
        return $this->belongsTo(CustomerContact::class, 'customer_contact_id', 'id');
    }

    public function project_analysis()
    {
        return $this->hasOne(ProjectAnalysis::class, 'project_quotation_id');
    }

    public function project_quotation_template()
    {
        return $this->belongsTo(ProjectQuotation::class, 'project_quotation_template_id');
    }

    public function costs()
    {
        return $this->hasMany(ProjectQuotationCost::class, 'project_quotation_id', 'id')->where('revenue_calculation', false);
    }

    public function revenue_costs()
    {
        return $this->hasMany(ProjectQuotationCost::class, 'project_quotation_id', 'id')->where('revenue_calculation', true);
    }

    public function support_accounting()
    {
        return $this->morphOne(SupportAccounting::class, 'contractable');
    }

    /**
     * @return MorphMany
     */
    public function valid_approve_documents()
    {
        return $this->morphMany(File::class, 'fileable')->where('type', 2);
    }

    /**
     * @return MorphMany
     */
    public function template_attachments()
    {
        return $this->morphMany(File::class, 'fileable')->where('type', 1);
    }

    public function syncAttachments($attachments, $delete_attachments)
    {
        if ($delete_attachments) {
            FileHelper::deleteFiles($delete_attachments, $this->id, self::class);
        }

        if ($attachments) {
            FileHelper::uploadFiles($attachments, 'project_quotation_template_attachments', $this->id, self::class, 1);
        }
    }

    /**
     * @param $id
     * @return array
     */
    public static function getDataForEdit($id)
    {
        $quotation = self::where('id', $id)
            ->with([
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->with([
                                'real_product' => function ($query) {
                                    $query->with(['brand', 'origin', 'group', 'model']);
                                },
                                'tmp_product' => function ($query) {
                                    $query->with(['brand', 'origin', 'group', 'model']);
                                },
                            ]);
                        },
                        'quotation_template' => function ($q) {
                            $q->with([
                                'attachments'
                            ]);
                        }
                    ]);
                },
                'costs',
                'revenue_costs',
                'customer' => function ($q) {
                    $q->with([
                        'delivery_places' => function ($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                },
                'contact',
                'approver' => withInfo(),
                'template_attachments',
                'project_quotation_template',
                'project_quotation_template.template_attachments'
            ])
            ->first();

        if ($quotation->approver && $quotation->approver->info) $quotation->approver->fullname = $quotation->approver->info->fullname;

        $result = $quotation->toArray();
        $result['market_costs'] = $result['market_costs'] ? json_decode($result['market_costs']) : null;
        $tmp_products = [];
        $tmp_ids = [];
        foreach ($quotation->tabs as $index => $tab) {
            $products = [];
            foreach ($tab->products as $product) {
                $data = $product->getDataForQuotationEdit();
                array_push($products, $data);
                if ($product->tmp_product_id && !in_array($product->tmp_product_id, $tmp_ids)) {
                    array_push($tmp_ids, $product->tmp_product_id);
                    array_push($tmp_products, $data);
                }
            }
            $result['tabs'][$index]['products'] = $products;
        }
        $result['tmp_products'] = $tmp_products;
        if (isset($result['project_quotation_template'])) {
            $result['template_attachments'] = $result['project_quotation_template']['template_attachments'];
        }
        return $result;
    }

    /**
     * @param $id
     * @return mixed
     */
    public static function getDataForShow($id)
    {
        $quotation = self::where('id', $id)
            ->with([
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        },
                        'quotation_template' => function ($q) {
                            $q->with([
                                'attachments'
                            ]);
                        }
                    ]);
                },
                'costs',
                'revenue_costs',
                'valid_approve_documents',
                'project_quotation_template',
                'project_quotation_template.template_attachments'
            ])
            ->first();

        $data = $quotation->toArray();
        $data['market_costs'] = $data['market_costs'] ? json_decode($data['market_costs']) : null;
        return $data;
    }

    /**
     * @return Builder[]|Collection
     */
    public static function getTemplateQuotationForSelect()
    {
        $logged_user = auth()->user();
        $company_id = $logged_user->info->company_id;

        return self::query()
            ->select(['id', 'template_quotation_name as name'])
            ->where('is_template', true)
            ->orderBy('name', 'ASC')
            ->get()
            ->toArray();
    }

    /**
     * @param $value
     * @return mixed|string
     */
    public function getQuotationHeaderAttribute($value)
    {
        return $this->header ? $this->header : '/images/maubaogia.png';
    }

    /**
     * @param $price
     * @param $type
     * @return array
     */
    public function getExtraContent($price = 0, $type)
    {
        $result = [];
        $result['HEADER'] = $this->quotation_header;
        $result['NGAY_BAO_GIA'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['SO_BAO_GIA'] = $this->code;
        if ($type == 'detail') {
            $chi_tiet = $price != 1 ? $this->product_tab_table_for_extra_content : $this->product_tab_table_for_extra_content_with_price;
            $tong_hop = $price != 1 ? $this->product_group_table_for_extra_content : $this->product_group_table_for_extra_content_with_price;
            $tab_id = app()->request->get('tab_id');
            $result['CHI_TIET'] = $tab_id ? $chi_tiet : $chi_tiet . $tong_hop;
        } else if ($type == 'vat') {
            $chi_tiet = $price != 1 ? $this->product_group_table_for_extra_content : $this->product_group_table_for_extra_content_with_price;
            $result['CHI_TIET'] = $chi_tiet;
        } else if ($type == 'other') {
            $result['CHI_TIET'] = $this->product_cost_table_for_extra_content;
        } else {
            $tong_hop = $price != 1 ? $this->product_group_table_for_extra_content : $this->product_group_table_for_extra_content_with_price;
            $result['CHI_TIET'] = $tong_hop;
        }
        $result['NGUOI_BAO_GIA'] = $this->employee_create->info->fullname;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $this->employee_create->info->telephone;
        return $result;
    }

    /**
     * @return array
     */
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

    /**
     * @param $value
     * @return string
     */
    public function getProductTableForExtraInfoAttribute($value)
    {
        $data = '';
        $tabs = $this->tabs;
        $index = 1;
        foreach ($tabs as $tab) {
            foreach ($tab->products as $index => $product) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($index++) . '</td>';
                $data = $data .
                    '<td>
                        <div><b>' . $product->product_name . '</b></div>
                        <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                        <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                    ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                    . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                    . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                    '</td>';
                $data = $data . '<td style="vertical-align: top">' . $product->model_name . '</td>';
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
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    /**
     * @param $template_type
     * @param $print_group
     * @return array
     */
    public function getPrintSyntheTemplate($template_type, $print_short)
    {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TEMPLATE_NAME'] = mb_strtoupper($this->template_quotation_name, "UTF-8");
        $result['SO_BAO_GIA'] = $this->code;
        $result['TEN_KHACH_HANG'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        $result['TEN_DON_VI'] = $this->customer_type == 1 ? $this->gara_name : ($this->customer_short_name ? $this->customer_short_name : $this->customer_name);
        $result['DIA_CHI'] = $this->customer_address;
        $result['GHI_CHU'] = $this->note;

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

        if ($template_type == 1 && !$print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->product_table_extra_content_by_group;
        }
        if ($template_type == 2 && !$print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->product_table_extra_content2;
        }

        if ($template_type == 1 && $print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->product_table_extra_content_by_group;
        }
        if ($template_type == 2 && $print_short) {
            $result['CHI_TIET_BAO_GIA'] = $this->product_table_extra_content2;
        }

        $result['VAT_NOTE'] = formatCurrency($this->total_vat_cost) ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';
        return $result;
    }

    /**
     * @return string
     */
    public function getProductTableExtraContentAttribute()
    {
        $extend = app()->request->get('extend');
        $print_short = app()->request->get('print_short');

        $data = '<tr>
                <td style="text-align: center"><b>I</b></td>
                <td style="text-align: left" colspan="7"><b>HÀNG HÓA</b></td>
            </tr>';
        $total_cost_after_extra = 0;
        $tabs = $this->tabs;
        $index = 1;
        foreach ($tabs as $tab) {
            foreach ($tab->products as $product) {
                $total_cost_after_extra += $product->cost_after_extra;
                $data .= '<tr>';
                $data .= '<td style="text-align: center">' . ($index++) . '</td>';
                $data .=
                    '<td style="word-break: break-word;">
                            <div><b>' . $product->product_name . '</b></div>
                            <span>Model: ' . $product->model_name . '</span><br>
                            <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                            <span>Xuất xứ: ' . $product->origin_name . '</span><br>';

                if ($print_short != 1) {
                    $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>' : '');
                }

                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                        . ($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '');
                }
                $data .= '</td>';
                $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
                $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->qty) . '</td>';
                $data .= '<td style="vertical-align:  center; text-align: right">' . formatCurrency($product->price_with_extra) . '</td>';
                $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->cost_after_extra) . '</td>';
                $data .= '<td style="vertical-align: center">' . $product->guarantee_data . '</td>';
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
        }

        $costs = $this->costs;
        $revenue_costs = $this->revenue_costs;

        $total_value_cost = 0;
        $total_value_revenue_cost = 0;

        $str = 'II';
        if (count($costs)) {
            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left"colspan="7"><b>CHI PHÍ DỊCH VỤ</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="4"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($costs as $key => $cost) {
                $total_value_cost += $cost->value_before_discount + $cost->value_extra;
                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="4">' . ($cost->name) . '</td>';
                $data .= '<td style="text-align: center" colspan="2">' . formatCurrency($cost->value_before_discount + $cost->value_extra) . '</td>';
                $data .= '<td style="text-align: center" colspan="1">' . ($cost->note) . '</td>';
                $data .= '</tr>';
            }
            $str = 'III';
        }

        if (count($revenue_costs)) {
            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left"colspan="7"><b>DỊCH VỤ ĐI KÈM</b></td>
                </tr>

                 <tr>
                    <td></td>
                    <td style="text-align: center" colspan="4"><b>Tên chi phí</b></td>
                    <td style="text-align: center" colspan="2"><b>Thành tiền</b></td>
                    <td style="text-align: center" colspan="1"><b>Ghi chú</b></td>
                </tr>
                ';

            foreach ($revenue_costs as $key => $revenue_cost) {
                $total_value_revenue_cost += $revenue_cost->value_before_discount + $revenue_cost->value_extra;
                $data .= '<tr>';
                $data .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data .= '<td colspan="4">' . ($revenue_cost->name) . '</td>';
                $data .= '<td style="text-align: center" colspan="2">' . formatCurrency($revenue_cost->value_before_discount + $revenue_cost->value_extra) . '</td>';
                $data .= '<td style="text-align: center" colspan="1">' . ($revenue_cost->note) . '</td>';
                $data .= '</tr>';
            }
            $str = 'IV';
        }

        if (floatval($this->delivery_cost_after_extra) > 0) {
            $data .= '<tr>
                <td style="text-align: center"><b>' . $str . '</b></td>
                <td style="text-align: left" colspan="4"><b>VẬN CHUYỂN</b></td>
                <td style="text-align: right"colspan="3">' . formatCurrency($this->delivery_cost + $this->delivery_cost_extra) . '</td>
                </tr>';
            if ($str === 'III') {
                $str = 'IV';
            } else {
                $str = 'V';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($total_cost_after_extra + $this->delivery_cost + $this->delivery_cost_extra + $total_value_cost + $total_value_revenue_cost);
        $result['TONG_GIAM_GIA'] = formatCurrency($this->total_discount_price);
        $result['TONG_TIEN_SAU_GIAM_GIA'] = formatCurrency($total_cost_after_extra + $this->delivery_cost + $this->delivery_cost_extra + $total_value_cost + $total_value_revenue_cost - $this->total_discount_price);
        $result['TONG_THUE'] = formatCurrency($this->total_vat_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng';

        $data .= '<tr>
                    <td style="text-align: center"><b>' . $str . '</b></td>
                    <td style="text-align: left"colspan="7"><b>TỔNG THANH TOÁN</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';

        if ($result['TONG_GIAM_GIA']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng giảm giá</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['TONG_GIAM_GIA'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng tiền sau giảm giá</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_TIEN_SAU_GIAM_GIA'] . '</b></td>
                </tr>';
        }
        if ($result['TONG_THUE']) {
            $data .= '
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['TONG_THUE'] . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>';
        }

        $data .= '<tr>
                    <td> </td>
                    <td colspan="7" style="text-align:left"><strong>Bằng chữ: ' . $result['BANG_CHU'] . '</strong></td>
                </tr>';


        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá<br />(VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền<br />(VNĐ)</b></td>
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

    /**
     * @return string
     */
    public function getProductTableExtraContent2Attribute()
    {
        // hàng hoá sản phẩm
        $extend = app()->request->get('extend');
        $print_short = app()->request->get('print_short');

        $data = '<b style="margin-bottom: 10px; display: block">I. HÀNG HÓA</b>';
        $tabs = $this->tabs;
        $index = 1;
        $total_cost_after_extra = 0;
        foreach ($tabs as $tab) {
            $products = $tab->products;
            foreach ($products as $product) {
                $total_cost_after_extra += $product->cost_after_extra;
                $data .= '<tr>';
                $data .= '<td style="text-align: center">' . ($index++) . '</td>';
                $data .=
                    '<td style="word-break: break-word;">
                            <div><b>' . $product->product_name . '</b></div>
                            <span>Model: ' . $product->model_name . '</span><br>
                            <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                            <span>Xuất xứ: ' . $product->origin_name . '</span><br>';

                if ($print_short != 1) {
                    $data .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>' : '');
                }

                if ($extend == 1) {
                    $data .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                        . ($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '');
                }
                $data .= '</td>';

                $data .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
                $data .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->qty) . '</td>';
                $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price_with_extra) . '</td>';
                $data .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->cost_after_extra) . '</td>';
                $data .= '<td style="vertical-align: center">' . $product->guarantee_data . '</td>';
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
        }

        $data .= '<tr>
            <td></td>
            <td colspan="4" style="text-align: left"><b>Tổng tiền hàng</b></td>
            <td colspan="3" style="text-align: right"><b>' . formatCurrency($total_cost_after_extra) . '</b></td>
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
                    <td style="text-align: center"><b>Bảo hành</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table><br/>';
        $str = 'II';

        $costs = $this->costs;
        $revenue_costs = $this->revenue_costs;

        $total_value_cost = 0;
        $total_value_revenue_cost = 0;

        if (count($costs)) {
            $data_cost = '<b style="margin-bottom: 10px; display: block">' . $str . ' - DỊCH VỤ</b>';
            $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td colspan="4" style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td colspan="2" style="text-align: center"><b>Ghi chú</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                        </tr>
                    </thead>
                    <tbody>';
            foreach ($costs as $key => $cost) {
                $total_value_cost += $cost->value_before_discount + $cost->value_extra;
                $data_cost .= '<tr>';
                $data_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data_cost .= '<td colspan="4" style="vertical-align: top">' . ($cost->name) . '</td>';
                $data_cost .= '<td colspan="2" >' . ($cost->note) . '</td>';
                $data_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost->value_before_discount + $cost->value_extra) . '</td>';
                $data_cost .= '</tr>';
            }

            $data_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí dịch vụ</b></td>
                    <td colspan="3" style="text-align: right"><b>' . formatCurrency($total_value_cost) . '</b></td>
                </tr>';
            $data_cost .= '</tbody></table><br/>';
            $data .= $data_cost;
            $str = 'III';
        }

        if (count($revenue_costs)) {
            $data_cost = '<b style="margin-bottom: 10px; display: block">' . $str . ' - DỊCH VỤ ĐI KÈM</b>';
            $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td colspan="4" style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td colspan="2" style="text-align: center"><b>Ghi chú</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                        </tr>
                    </thead>
                    <tbody>';
            foreach ($revenue_costs as $key => $revenue_cost) {
                $total_value_revenue_cost += $revenue_cost->value_before_discount + $revenue_cost->value_extra;
                $data_cost .= '<tr>';
                $data_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
                $data_cost .= '<td colspan="4" style="vertical-align: top">' . ($revenue_cost->name) . '</td>';
                $data_cost .= '<td colspan="2" >' . ($revenue_cost->note) . '</td>';
                $data_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($revenue_cost->value_before_discount + $revenue_cost->value_extra) . '</td>';
                $data_cost .= '</tr>';
            }

            $data_cost .= '<tr>
                    <td></td>
                    <td colspan="4" style="text-align: left"><b>Tổng chi phí đi kèm</b></td>
                    <td colspan="3" style="text-align: right"><b>' . formatCurrency($total_value_revenue_cost) . '</b></td>
                </tr>';
            $data_cost .= '</tbody></table><br/>';
            $data .= $data_cost;
            $str = 'IV';
        }

        if (floatval($this->delivery_cost_after_extra) > 0) {
            $data .= '
            <b style="margin-bottom: 10px; display: block">' . $str . '. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 40px"></td>
                    <td colspan="4" style="text-align: left"><b>Chi phí vận chuyển</b></td>
                    <td colspan="3" style="vertical-align: top; text-align: right"><b>' . formatCurrency($this->delivery_cost + $this->delivery_cost_extra) . '</b></td>
                </tr>
            </table><br/>';
            if ($str === 'III') {
                $str = 'IV';
            } else {
                $str = 'V';
            }
        }

        $result['TONG_THANH_TIEN'] = formatCurrency($total_cost_after_extra + $this->delivery_cost + $this->delivery_cost_extra + $total_value_cost + $total_value_revenue_cost);
        $result['TONG_GIAM_GIA'] = formatCurrency($this->total_discount_price);
        $result['TONG_TIEN_SAU_GIAM_GIA'] = formatCurrency($total_cost_after_extra + $this->delivery_cost + $this->delivery_cost_extra + $total_value_cost + $total_value_revenue_cost - $this->total_discount_price);
        $result['TONG_THUE'] = formatCurrency($this->total_vat_cost);
        $result['THANH_TIEN'] = formatCurrency($this->payed_cost);
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng';

        $data .= '
            <b style="margin-bottom: 10px; display: block">' . $str . '. TỔNG THANH TOÁN</b>
            <table style="width: 100%">
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thành tiền</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_THANH_TIEN'] . '</b></td>
                </tr>';
        if ($result['TONG_GIAM_GIA']) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng giảm giá</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_GIAM_GIA'] . '</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng sau giảm giá</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['TONG_TIEN_SAU_GIAM_GIA'] . '</b></td>
                </tr>';
        }
        if (($result['TONG_THUE'])) {
            $data .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT </strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . $result['TONG_THUE'] . '</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . $result['THANH_TIEN'] . '</b></td>
                </tr>';
        }


        $data .= '<tr >
                    <td> </td>
                    <td colspan="7" style="text-align:left"><strong>Bằng chữ: <b>' . $result['BANG_CHU'] . '</b></strong></td>
                </tr> </table>';

        return $data;
    }

    /**
     * @return string
     */
    public function getProductTableExtraContentByGroupAttribute()
    {
        // hàng hoá sản phẩm
        $extend = app()->request->get('extend');
        $print_short = app()->request->get('print_short');

        $data = '';
        $tabs = $this->tabs;
        $index = 0;
        $tab_costs = [];
        foreach ($tabs as $tab) {
            $index += 1;
            list($tab_cost, $tab_cost_final, $sale_invoice, $vat_cost, $table_str) = $this->getTableProductTab($index, $tab, $extend, $print_short);
            $data .= $table_str;
            $tab_costs[] = [
                'name' => $tab->name,
                'total_cost' => $tab_cost_final
            ];
        }
        $costs = $this->costs;
        $revenue_costs = $this->revenue_costs;

        $total_value_cost_final = $total_discount_cost = $total_vat_cost = 0;
        $total_value_revenue_cost_final = 0;

        if (count($costs)) {
            $index += 1;
            list($total_value_cost, $total_value_cost_final, $total_discount_cost, $total_vat_cost, $table_str) = $this->getTableProductCost($index, $costs);
            $data .= $table_str;
        }

        if (count($revenue_costs)) {
            $index += 1;
            list($total_value_revenue_cost, $total_value_revenue_cost_final, $total_discount_cost, $total_vat_cost, $table_str) = $this->getTableRevenueProductCost($index, $revenue_costs);
            $data .= $table_str;
        }

        if (floatval($this->delivery_cost) > 0) {
            $index += 1;
            $data .= $this->getTableProductDelivery($index);
        }

        $index += 1;
        $data .= '
            <b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. TỔNG HỢP THANH TOÁN</b>
            <table style="width: 100%">
                ';
        foreach ($tab_costs as $tab_cost) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>' . $tab_cost['name'] . '</td>
                    <td colspan="3" style="text-align:right"><strong>' . formatCurrency($tab_cost['total_cost']) . '</strong></td>
                </tr>';
        }
        if ($total_value_cost_final) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>Tổng chi phí khác</td>
                    <td colspan="3" style="text-align:right"><strong>' . formatCurrency($total_value_cost_final) . '</strong></td>
                </tr>';
        }
        if ($total_value_revenue_cost_final) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>Tổng chi phí dịch vụ đi kèm</td>
                    <td colspan="3" style="text-align:right"><strong>' . formatCurrency($total_value_revenue_cost_final) . '</strong></td>
                </tr>';
        }
        if ($total_value_cost_final || $total_value_revenue_cost_final) {
            $data .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong>Tổng chi vận chuyển</td>
                    <td colspan="3" style="text-align:right"><strong>' . formatCurrency($this->delivery_cost + $this->delivery_cost_extra - $this->delivery_cost_discount + $this->delivery_vat_cost) . '</strong></td>
                </tr>';
        }
        $data .= '
            <tr >
                <td style="text-align: center; width: 40px"> </td>
                <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                <td colspan="3" style="text-align:right"><b>' . formatCurrency($this->payed_cost) . '</b></td>
            </tr>';
        $data .= '<tr >
                    <td> </td>
                    <td colspan="7" style="text-align:left"><strong>Bằng chữ: <b>' . ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng</b></strong></td>
                </tr> </table>';

        return $data;
    }

    /**
     * @return string
     */
    public function getProductTableExtraContentByGroup2Attribute()
    {
        // hàng hoá sản phẩm
        $extend = app()->request->get('extend');
        $print_short = app()->request->get('print_short');
        $data = '';
        $index = 0;
        $total_cost = 0;
        $total_discount = 0;
        $total_vat = 0;
        $tabs = $this->tabs;
        $tab_costs = [];
        foreach ($tabs as $tab) {
            $index += 1;
            list($tab_cost, $tab_cost_final, $sale_invoice, $vat_cost, $table_str) = $this->getTableProductTab($index, $tab, $extend, $print_short);
            $data .= $table_str;
            $tab_costs[] = [
                'name' => $tab->name,
                'total_cost' => $tab_cost_final
            ];
            $total_cost += $tab_cost;
            $total_discount += $sale_invoice;
            $total_vat += $vat_cost;
        }
        $costs = $this->costs;
        $revenue_costs = $this->revenue_costs;

        $total_value_cost = $total_discount_cost = $total_vat_cost = $total_discount_revenue_cost = 0;
        $total_value_revenue_cost = 0;
        $total_vat_revenue_cost = 0;

        if (count($costs)) {
            $index += 1;
            list($total_value_cost, $total_value_cost_final, $total_discount_cost, $total_vat_cost, $table_str) = $this->getTableProductCost($index, $costs);
            $data .= $table_str;
        }

        if (count($revenue_costs)) {
            $index += 1;
            list($total_value_revenue_cost, $total_value_cost_revenue_final, $total_discount_revenue_cost, $total_vat_revenue_cost, $table_str) = $this->getTableRevenueProductCost($index, $revenue_costs);
            $data .= $table_str;
        }

        $total_cost += ($total_value_cost + $total_value_revenue_cost);
        $total_discount += ($total_discount_cost + $total_discount_revenue_cost);
        $total_vat += ($total_vat_cost + $total_vat_revenue_cost);

        if (floatval($this->delivery_cost) > 0) {
            $index += 1;
            $data .= $this->getTableProductDelivery($index);

            $total_cost += ($this->delivery_cost + $this->delivery_cost_extra);
            $total_discount += $this->delivery_cost_discount;
            $total_vat += $this->delivery_vat_cost;
        }

        $index += 1;
        $data .= '
            <b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. TỔNG HỢP THANH TOÁN</b>
            <table style="width: 100%">
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Tổng thành tiền</strong></td>
                    <td style="text-align:right"><strong>' . formatCurrency($total_cost) . '</strong></td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Tổng giảm giá</strong></td>
                    <td style="text-align:right"><strong>' . formatCurrency($total_discount) . '</strong></td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Tổng thành tiền sau giảm giá</strong></td>
                    <td style="text-align:right"><strong>' . formatCurrency($total_cost - $total_discount) . '</td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong>Thuế VAT</strong></td>
                    <td style="text-align:right"><strong>' . formatCurrency($total_vat) . '</strong></td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td style="text-align:left"><strong style="white-space: nowrap">Tổng cộng thanh toán</strong></td>
                    <td style="text-align:right"><b>' . formatCurrency($this->payed_cost) . '</b></td>
                </tr>
                <tr >
                    <td> </td>
                    <td colspan="2" style="text-align:left"><strong>Bằng chữ: <b>' . ucfirst(convertNumberToWords($this->payed_cost)) . ' đồng</b></strong></td>
                </tr>
            </table>';

        return $data;
    }

    /**
     * @param $index
     * @param $tab
     * @param $extend
     * @return array
     */
    public function getTableProductTab($index, $tab, $extend, $print_short)
    {
        $table_str = '';
        $products = $tab->products;
        $total_cost_after_extra = 0;
        foreach ($products as $k => $product) {
            $k += 1;
            $total_cost_after_extra += $product->cost_after_extra;
            $table_str .= '<tr>';
            $table_str .= '<td style="text-align: center">' . ($k) . '</td>';
            $table_str .=
                '<td style="word-break: break-word;">
                            <div><b>' . $product->product_name . '</b></div>
                            <span>Model: ' . $product->model_name . '</span><br>
                            <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                            <span>Xuất xứ: ' . $product->origin_name . '</span><br>';

            if ($print_short != 1) {
                $table_str .= ($product->attribute_extra_content ? '<span><b><i>Thông số cơ bản: </i></b><br>' . $product->attribute_extra_content . '</span>' : '');
            }

            if ($extend == 1) {
                $table_str .= ($product->extend_attributes ? '<span><b><i>- Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                    . ($product->standard_accessories ? '<span><b><i>- Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '');
            }
            $table_str .= '</td>';

            $table_str .= '<td style="vertical-align: center">' . ($product->unit_name) . '</td>';
            $table_str .= '<td style="vertical-align: center ; text-align: right">' . formatCurrency($product->qty) . '</td>';
            $table_str .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->price_with_extra) . '</td>';
            $table_str .= '<td style="vertical-align: center; text-align: right">' . formatCurrency($product->cost_after_extra) . '</td>';
            $table_str .= '<td style="vertical-align: center">' . $product->guarantee_data . '</td>';
            $table_str .= '<td style="vertical-align: center; text-align: center">';
            $table_str .= ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '');
            if ($extend && $product->product_galleries) {
                $galleries = json_decode($product->product_galleries);
                foreach ($galleries as $img) {
                    $table_str .= '<div><img width="75" height="75" src="' . $img->url . '"></div>';
                }
            }
            $table_str .= '</td> <tr>';
        }

        $table_str .= '
            <tr>
                <td></td>
                <td colspan="4" style="text-align: left"><b>Thành tiền</b></td>
                <td colspan="3" style="text-align: right"><b>' . formatCurrency($total_cost_after_extra) . '</b></td>
            </tr>
        ';

        if (intval($tab->sale_invoice)) {
            $table_str .= '<tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Giảm giá</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . formatCurrency($tab->sale_invoice) . '</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thành tiền sau giảm giá</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . formatCurrency($total_cost_after_extra - $tab->sale_invoice) . '</b></td>
                </tr>';
        }
        if (intval($tab->vat_cost)) {
            $table_str .= '
                <tr>
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Thuế VAT (' . truncate_number($tab->vat_percent) . '%)</strong></td>
                    <td colspan="3"  style="text-align:right"><b>' . formatCurrency($tab->vat_cost) . '</b></td>
                </tr>
                <tr >
                    <td style="text-align: center; width: 40px"> </td>
                    <td colspan="4" style="text-align:left"><strong style="white-space: nowrap">Tổng thanh toán</strong></td>
                    <td colspan="3" style="text-align:right"><b>' . formatCurrency($tab->cost_after_vat) . '</b></td>
                </tr>';
        }

        return [
            $total_cost_after_extra,
            $tab->cost_after_vat,
            $tab->sale_invoice,
            $tab->vat_cost,
            '
            <b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. ' . $tab->name . '</b>
            <table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Tên sản phẩm</b></td>
                        <td style="text-align: center"><b>ĐVT</b></td>
                        <td style="text-align: center"><b>SL</b></td>
                        <td style="text-align: center"><b>Đơn giá<br />(VNĐ)</b></td>
                        <td style="text-align: center"><b>Thành tiền<br />(VNĐ)</b></td>
                        <td style="text-align: center"><b>Bảo hành</b></td>
                        <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                    </tr>
                </thead>
                <tbody>'
            . $table_str .
            '</tbody>

            </table>
            <br/>'
        ];
    }

    /**
     * @param $index
     * @param $costs
     * @return array
     */
    public function getTableProductCost($index, $costs)
    {
        $total_value_cost = 0;
        $total_discount_cost = 0;
        $total_vat_cost = 0;
        $data_cost = '<b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. DỊCH VỤ</b>';
        $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td style="text-align: center"><b>Ghi chú</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($costs as $key => $cost) {
            $total_discount_cost += $cost->value_discount;
            $total_vat_cost += $cost->vat_cost;
            $total_value_cost += $cost->value_before_discount + $cost->value_extra;
            $data_cost .= '<tr>';
            $data_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
            $data_cost .= '<td style="vertical-align: top">' . ($cost->name) . '</td>';
            $data_cost .= '<td>' . ($cost->note) . '</td>';
            $data_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($cost->value_before_discount + $cost->value_extra) . '</td>';
            $data_cost .= '</tr>';
        }

        $data_cost .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_cost) . '</b></td>
                </tr>';

        if ($total_discount_cost) {
            $data_cost .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Giảm giá</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_discount_cost) . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền sau giảm giá</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_cost - $total_discount_cost) . '</b></td>
                </tr>';
        }
        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thuế VAT</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_vat_cost) . '</b></td>
                </tr>
                ';
        }
        if ($total_discount_cost || $total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Tổng cộng chi phí</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_cost - $total_discount_cost + $total_vat_cost) . '</b></td>
                </tr>';
        }

        $data_cost .= '</tbody></table><br/>';

        return [
            $total_value_cost,
            $total_value_cost - $total_discount_cost + $total_vat_cost,
            $total_discount_cost,
            $total_vat_cost,
            $data_cost
        ];
    }

    public function getTableRevenueProductCost($index, $revenue_costs)
    {
        $total_value_revenue_cost = 0;
        $total_discount_cost = 0;
        $total_vat_cost = 0;
        $data_cost = '<b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. DỊCH VỤ ĐI KÈM</b>';
        $data_cost .= '
                    <table style="width: 100%">
                    <thead>
                        <tr>
                            <td style="text-align: center"><b></b></td>
                            <td style="text-align: center"><b>Tên dịch vụ</b></td>
                            <td style="text-align: center"><b>Ghi chú</b></td>
                            <td style="text-align: center"><b>Thành tiền</b></td>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($revenue_costs as $key => $revenue_cost) {
            $total_discount_cost += $revenue_cost->value_discount;
            $total_vat_cost += $revenue_cost->vat_cost;
            $total_value_revenue_cost += $revenue_cost->value_before_discount + $revenue_cost->value_extra;
            $data_cost .= '<tr>';
            $data_cost .= '<td style="text-align: center; width: 40px">' . ($key + 1) . '</td>';
            $data_cost .= '<td style="vertical-align: top">' . ($revenue_cost->name) . '</td>';
            $data_cost .= '<td>' . ($revenue_cost->note) . '</td>';
            $data_cost .= '<td style="vertical-align: top; text-align: right">' . formatCurrency($revenue_cost->value_before_discount + $revenue_cost->value_extra) . '</td>';
            $data_cost .= '</tr>';
        }

        $data_cost .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_revenue_cost) . '</b></td>
                </tr>';

        if ($total_discount_cost) {
            $data_cost .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Giảm giá</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_discount_cost) . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền sau giảm giá</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_revenue_cost - $total_discount_cost) . '</b></td>
                </tr>';
        }
        if ($total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thuế VAT</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_vat_cost) . '</b></td>
                </tr>
                ';
        }
        if ($total_discount_cost || $total_vat_cost) {
            $data_cost .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Tổng cộng chi phí</b></td>
                    <td colspan="2" style="text-align: right"><b>' . formatCurrency($total_value_revenue_cost - $total_discount_cost + $total_vat_cost) . '</b></td>
                </tr>';
        }

        $data_cost .= '</tbody></table><br/>';

        return [
            $total_value_revenue_cost,
            $total_value_revenue_cost - $total_discount_cost + $total_vat_cost,
            $total_discount_cost,
            $total_vat_cost,
            $data_cost
        ];
    }

    /**
     * @param $index
     * @return string
     */
    public function getTableProductDelivery($index)
    {
        $table_str = '
            <b style="margin-bottom: 10px; display: block">' . (intToNumberRoman($index)) . '. VẬN CHUYỂN</b>
            <table  style="width: 100%; boder-top:none">
                <tr>
                    <td style="text-align: center; width: 40px"></td>
                    <td style="text-align: left"><b>Thành tiền</b></td>
                    <td style="vertical-align: top; text-align: right"><b>' . formatCurrency($this->delivery_cost + $this->delivery_cost_extra) . '</b></td>
                </tr>';

        if ($this->delivery_cost_discount) {
            $table_str .= '<tr>
                    <td></td>
                    <td style="text-align: left"><b>Giảm giá</b></td>
                    <td style="text-align: right"><b>' . formatCurrency($this->delivery_cost_discount) . '</b></td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thành tiền sau giảm giá</b></td>
                    <td style="text-align: right"><b>' . formatCurrency($this->delivery_cost + $this->delivery_cost_extra - $this->delivery_cost_discount) . '</b></td>
                </tr>';
        }
        if ($this->delivery_vat_cost) {
            $table_str .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Thuế VAT (' . truncate_number($this->delivery_vat_percent) . '%)</b></td>
                    <td style="text-align: right"><b>' . formatCurrency($this->delivery_vat_cost) . '</b></td>
                </tr>
                ';
        }
        if ($this->delivery_cost_discount || $this->delivery_vat_cost) {
            $table_str .= '
                <tr>
                    <td></td>
                    <td style="text-align: left"><b>Tổng cộng chi phí vận chuyển</b></td>
                    <td style="text-align: right"><b>' . formatCurrency($this->delivery_cost + $this->delivery_cost_extra - $this->delivery_cost_discount + $this->delivery_vat_cost) . '</b></td>
                </tr>';
        }

        $table_str .= '</table><br/>';
        return $table_str;
    }

    /**
     * @param $value
     * @return string
     */
    public function getProductTabTableForExtraContentAttribute($value)
    {
        $tab_id = app()->request->get('tab_id');
        $tabs = $tab_id ? $this->tabs->where('id', $tab_id) : $this->tabs;
        $result = '';
        foreach ($tabs as $index => $tab) {
            $data = '';
            $result = $result . '<div style="margin:10px 0; font-size:20px"><b>' . $tab->name . '</b></div>';
            $products = $tab->products;
            foreach ($products as $index => $product) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $data = $data .
                    '<td>
                        <div><b>' . $product->product_name . '</b></div>
                        <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                        <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                    ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                    . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                    . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                    '</td>';
                $data = $data . '<td style="vertical-align: top">' . $product->model_name . '</td>';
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
            $result = $result . '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                        <td style="text-align: center"><b>Model</b></td>
                        <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $data .
                '</tbody>
            </table>';
        }
        return $result;
    }

    /**
     * @param $value
     * @return string
     */
    public function getProductGroupTableForExtraContentAttribute($value)
    {
        $vat_percent = app()->request->get('vat_percent');
        $groups = $vat_percent ? $this->groups->where('vat_percent', $vat_percent) : $this->groups;
        $result = '<div style="margin:10px 0; font-size:20px"><b> ' . ($vat_percent ? round($vat_percent) . '% VAT' : 'Tổng hợp') . '</b></div>';
        $data = '';
        $indexD = 0;
        foreach ($groups as $group) {
            $products = $group->products;
            foreach ($products as $index => $product) {
                $indexD += 1;
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($indexD) . '</td>';
                $data = $data .
                    '<td>
                        <div><b>' . $product->product_name . '</b></div>
                        <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                        <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                    ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                    . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                    . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                    '</td>';
                $data = $data . '<td style="vertical-align: top">' . $product->model_name . '</td>';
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
        }
        $result = $result . '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data .
            '</tbody>
        </table>';
        return $result;
    }

    /**
     * @param $value
     * @return string
     */
    public function getProductGroupTableForExtraContentWithPriceAttribute($value)
    {
        $vat_percent = app()->request->get('vat_percent');
        $groups = $vat_percent ? $this->groups->where('vat_percent', $vat_percent) : $this->groups;
        $result = '<div style="margin:10px 0; font-size:20px"><b> ' . ($vat_percent ? round($vat_percent) . '% VAT' : 'Tổng hợp') . '</b></div>';
        $data = '';
        $indexD = 0;
        foreach ($groups as $group) {
            $products = $group->products;
            foreach ($products as $product) {
                $indexD += 1;
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($indexD) . '</td>';
                $data = $data .
                    '<td>
                        <div><b>' . $product->product_name . '</b></div>
                        <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                        <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                    ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                    . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                    . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                    '</td>';
                $data = $data . '<td style="vertical-align: top">' . $product->model_name . '</td>';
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
        }
        $result = $result . '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                    <td style="text-align: center"><b>Model</b></td>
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

    /**
     * @param $value
     * @return string
     */
    public function getProductTabTableForExtraContentWithPriceAttribute($value)
    {
        $tab_id = app()->request->get('tab_id');
        $tabs = $tab_id ? $this->tabs->where('id', $tab_id) : $this->tabs;
        $result = '';
        foreach ($tabs as $index => $tab) {
            $data = '<div style="margin:10px 0; font-size:20px"><b>' . $tab->name . '</b></div>';
            $products = $tab->products;
            foreach ($products as $index => $product) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($index + 1) . '</td>';
                $data = $data .
                    '<td>
                        <div><b>' . $product->product_name . '</b></div>
                        <span>Thương hiệu: ' . $product->brand_name . '</span><br>
                        <span>Xuất xứ: ' . $product->origin_name . '</span><br>' .
                    ($product->attribute_extra_content ? '<span>Thông số kỹ thuật: <br>' . $product->attribute_extra_content . '</span>' : '')
                    . ($product->extend_attributes ? '<span><b><i>Đặc điểm:</i></b> <br>' . $product->extend_attributes . '</span>' : '')
                    . ($product->standard_accessories ? '<span><b><i>Phụ kiện tiêu chuẩn:</i></b> <br>' . $product->standard_accessories . '</span>' : '') .
                    '</td>';
                $data = $data . '<td style="vertical-align: top">' . $product->model_name . '</td>';
                $data = $data . '<td style="vertical-align: top">' . formatCurrency($product->qty) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right;">' . formatCurrency($product->price_with_extra) . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: right;">' . formatCurrency($product->cost_after_extra) . '</td>';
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
            $result = $result . '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Tên sản phẩm và thông số kỹ thuật</b></td>
                        <td style="text-align: center"><b>Model</b></td>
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
        }
        return $result;
    }

    /**
     * @param $value
     * @return string
     */
    public function getProductCostTableForExtraContentAttribute($value)
    {
        $vat_percent = app()->request->get('vat_percent');
        $costs = $vat_percent ? $this->costs->where('discount', $vat_percent) : $this->costs;
        $result = '';
        if ($costs) {
            $cost_before_vat = 0;
            $vat_cost = 0;
            $cost_after_vat = 0;
            $data = '<div style="margin:10px 0; font-size:24px"><b>VAT ' . ($vat_percent) . '%</b></div>';
            foreach ($costs as $indexP => $cost) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($indexP + 1) . '</td>';
                $data = $data . '<td>' . $cost->name . '</td>';
                $data = $data . '<td style="text-align: right">' . formatCurrency($cost->value_discount) . '</td>';
                $data = $data . '<td style="text-align: right">' . formatCurrency($cost->value_before_vat) . '</td>';
                $data = $data . '</tr>';
                $cost_before_vat += $cost->value_before_vat;
                $vat_cost += $cost->vat_cost;
                $cost_after_vat += $cost->value;
            }
            $footer = '';
            $footer = $footer . '<tr>
                <td colspan="3" style="text-align: right"><b>Thành tiền trước VAT</b></td>
                <td style="text-align: right">' . formatCurrency($cost_before_vat) . '</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right"><b>VAT(' . formatCurrency($vat_percent) . '%)</b></td>
                <td style="text-align: right">' . formatCurrency($vat_cost) . '</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right"><b>Thành tiền sau thuế</b></td>
                <td style="text-align: right">' . formatCurrency($cost_after_vat) . '</td>
            </tr>';
            $result = $result . '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Chi phí</b></td>
                        <td style="text-align: center"><b>Giảm giá</b></td>
                        <td style="text-align: center"><b>Thành tiền</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $data . $footer .
                '</tbody>
            </table>';
        }
        return $result;
    }

    /**
     * @param $object
     * @param $type
     * @return array
     */
    public static function printData($object, $type)
    {
        $result = [];
        $result['HEADER'] = $object->employee_create->info->company->header;
        $result['SO_BAO_GIA'] = $object->code;
        $result['NGAY_BAO_GIA'] = Carbon::parse($object->created_at)->format("d/m/Y");
        $result['NGUOI_BAO_GIA'] = $object->employee_create->fullname;
        $result['NGUOI_LIEN_HE'] = $object->customer_contact_name;
        $result['EMAIL_NGUOI_BAO_GIA'] = $object->employee_create->info->email;
        $result['DIEN_THOAI_NGUOI_BAO_GIA'] = $object->employee_create->info->telephone;
        $result['TEN_KHACH_HANG'] = $object->customer_type == 1 ? $object->customer_name : $object->customer_contact_name;
        $result['TEN_DON_VI'] = $object->customer_type == 1 ? $object->gara_name : ($object->customer_short_name ? $object->customer_short_name : $object->customer_name);
        if ($object->customer_type == 1) {
            $result['LIEN_HE'] = $object->customer_mobile ? $object->customer_mobile : $object->customer_email;
        } else {
            $result['LIEN_HE'] = $object->customer_contact_phone;
        }

        $result['HIEU_LUC_BAO_GIA'] = $object->date_of_entering ? Carbon::parse($object->created_at->addDays($object->date_of_entering))->format("d/m/Y") : '';
        $result['DIA_CHI'] = $object->customer_address;
        $result['DIEU_KHOAN_BAO_GIA'] = preg_replace('/<\/?br\s*\/?>/', '<br>', $object->footer);
        $result['DIA_CHI_GIAO_HANG'] = $object->delivery_place;
        if ($type == 'detail') {
            $result['CHI_TIET'] = $object->product_tab;
            $result['TONG_HOP'] = $object->product_group_tab;
        } else {
            $result['TONG_HOP'] = $object->product_group_tab;
        }

        return $result;
    }

    /**
     * @return string
     */
    public function getProductGroupTabAttribute()
    {
        $groups = $this->groups;
        $result = '<div style="margin:10px 0; font-size:24px"><b>Tổng hợp</b></div>';
        $data = '';
        $indexD = 1;
        foreach ($groups as $group) {
            $products = $group->products;
            foreach ($products as $indexP => $product) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($indexD) . '</td>';
                $data = $data . '<td>' . $product->product_name . '</td>';
                $data = $data . '<td>' . $product->code . '</td>';
                $data = $data . '<td>' . $product->unit_name . '</td>';
                $data = $data . '<td>' . formatCurrency($product->qty) . '</td>';
                $data = $data . '<td>' . formatCurrency($product->price_with_extra) . '</td>';
                $data = $data . '<td>' . formatCurrency($product->cost_after_extra) . '</td>';
                $data = $data . '<td style="vertical-align: top">' . $product->guarantee_data . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: center">' . ($product->avatar ? '<img width="75" height="75" src="' . $product->product->avatar . '">' : '') . '</td>';
                $data = $data . '</tr>';
                $indexD = $indexD + 1;
            }
        }
        $footer = '';
        $footer = $footer . '<tr>
            <td colspan="7" style="text-align: right"><b>Thành tiền trước VAT</b></td>
            <td colspan="2" style="text-align: right">' . formatCurrency($this->cost_before_vat) . '</td>
        </tr>
        <tr>
            <td colspan="7" style="text-align: right"><b>VAT</b></td>
            <td colspan="2" style="text-align: right">' . formatCurrency($this->vat_cost) . '</td>
        </tr>
        <tr>
            <td colspan="7" style="text-align: right"><b>Thành tiền sau thuế</b></td>
            <td colspan="2" style="text-align: right">' . formatCurrency($this->cost_after_vat) . '</td>
        </tr>
        <tr>
            <td colspan="7" style="text-align: right"><b>Chi phí vận chuyển</b></td>
            <td colspan="2" style="text-align: right">' . formatCurrency($this->delivery_cost) . '</td>
        </tr>
        <tr>
            <td colspan="7" style="text-align: right"><b>VAT vận chuyển(' . formatCurrency($this->delivery_vat_percent) . '%)</b></td>
            <td colspan="2" style="text-align: right">' . formatCurrency($this->delivery_vat_cost) . '</td>
        </tr>
        <tr>
            <td colspan="7" style="text-align: right"><b>Tổng thanh toán</b></td>
            <td colspan="2" style="text-align: right">' . formatCurrency($this->payed_cost) . '</td>
        </tr>';
        $result = $result . '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên</b></td>
                    <td style="text-align: center"><b>Mã</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data . $footer .
            '</tbody>
        </table>';
        return $result;
    }

    /**
     * @return string
     */
    public function getProductTabAttribute()
    {
        $tabs = $this->tabs;
        $result = '';
        foreach ($tabs as $index => $tab) {
            $data = '<div style="margin:10px 0; font-size:24px"><b>Nhóm ' . ($index + 1) . '</b></div>';
            $products = $tab->products;
            foreach ($products as $indexP => $product) {
                $data = $data . '<tr>';
                $data = $data . '<td style="text-align: center">' . ($indexP + 1) . '</td>';
                $data = $data . '<td>' . $product->product_name . '</td>';
                $data = $data . '<td>' . $product->unit_name . '</td>';
                $data = $data . '<td>' . formatCurrency($product->qty) . '</td>';
                $data = $data . '<td>' . formatCurrency($product->cost_after_extra) . '</td>';
                $data = $data . '<td style="vertical-align: top">' . $product->guarantee_data . '</td>';
                $data = $data . '<td style="vertical-align: top; text-align: center">' . ($product->avatar ? '<img width="75" height="75" src="' . $product->avatar . '">' : '') . '</td>';
                $data = $data . '</tr>';
            }
            $footer = '';
            $footer = $footer . '
            <tr>
                <td colspan="5" style="text-align: right"><b>Thành tiền</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($tab['cost_after_extra']) . '</td>
            </tr>
            <tr>
                <td colspan="5" style="text-align: right"><b>Giảm giá đơn hàng</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($tab['sale_invoice']) . '</td>
            </tr>
            <tr>
                <td colspan="5" style="text-align: right"><b>Thành tiền sau giảm giá</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($tab['cost_after_sale']) . '</td>
            </tr>
            <tr>
                <td colspan="5" style="text-align: right"><b>VAT(' . formatCurrency($tab['vat_percent']) . '%)</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($tab['vat_cost']) . '</td>
            </tr>
            <tr>
                <td colspan="5" style="text-align: right"><b>Thành tiền sau VAT</b></td>
                <td colspan="2" style="text-align: right">' . formatCurrency($tab['cost_after_vat']) . '</td>
            </tr>';
            $result = $result . '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Tên</b></td>
                        <td style="text-align: center"><b>ĐVT</b></td>
                        <td style="text-align: center"><b>Số lượng</b></td>
                        <td style="text-align: center"><b>Thành tiền</b></td>
                        <td style="text-align: center"><b>Bảo hành</b></td>
                        <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $data . $footer .
                '</tbody>
            </table>';
        }
        return $result;
    }

    /**
     * @param $id
     * @return mixed
     */
    public static function getDataForAnalysis($id)
    {
        $quotation = self::where('id', $id)
            ->with([
                'tabs' => function ($q) {
                    $q->with([
                        'products',
                    ]);
                },
                'products',
                'revenue_costs.cost',
                'costs.cost'
            ])
            ->first();

        foreach ($quotation->tabs as $t) {
            foreach ($t->products as $p) {
                $pu = ProductUnit::where('product_id', $p->product_id)->where('unit_id', $p->unit_id)->first();
                $p->import_price = $pu ? $pu->cost_price : 0;
            }
        }
        $result = $quotation->toArray();
        $department = $quotation->employee_create->info->department;
        $result['cost_price'] = $quotation->cost_price;
        $result['vat_cost_price'] = $quotation->vat_cost_price;
        $result['project_department_percent'] = $department->project_department_percent ?: 0;
        $quotation->costs = $quotation->costs->merge($quotation->revenue_costs);
        $accounting = SupportAccountingService::getAccountingInfo($quotation, ProjectQuotation::class);
        return array_merge($result, $accounting);
    }

    /**
     * @return float|int
     */
    public function getCostPriceAttribute()
    {
        $sum = 0;
        foreach ($this->products as $p) {
            $sum += $p->cost_price * $p->qty;
        }
        foreach ($this->costs as $cost) {
            $cost = $cost->cost;
            $sum += ($cost->rate_value_capital * $cost->value_before_vat / 100);
        }
        return $sum;
    }

    /**
     * @return float|int
     */
    public function getVatCostPriceAttribute()
    {
        $sum = 0;
        foreach ($this->groups as $group) {
            foreach ($group->products as $p) {
                $sum += ($p->cost_price * $p->qty * $group->vat_percent / 100);
            }
        }

        foreach ($this->costs as $cost) {
            $cost = $cost->cost;
            $sum += ($cost->rate_value_capital * $cost->value_before_vat / 100) * $cost->vat_percent / 100;
        }

        return $sum;
    }

    /**
     * @return float|int
     */
    public function getNetPriceAttribute()
    {
        $net_price = 0;
        foreach ($this->products as $p) {
            $net_price += $p->qty * ($p->price * (100 - $p->sale_max_percent) / 100);
        }
        return $net_price;
    }

    /**
     * @return float|int
     */
    public function getTotalPriceAttribute()
    {
        $price = 0;
        foreach ($this->products as $p) {
            $price += $p->qty * $p->price;
        }
        return $price;
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        return ($this->created_by == Auth::user()->id || Auth::user()->can('Quản lý báo giá mẫu')) && ($this->status == self::DANG_TAO || $this->status == self::TU_CHOI || $this->status == self::TU_CHOI_DUYET_HIEU_LUC);
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == Auth::user()->id && ($this->status == self::DANG_TAO || $this->status == self::TU_CHOI);
    }

    /**
     * @return bool
     */
    public function canCreateAnalysis()
    {
        return in_array($this->status, [self::CHO_DUYET, self::DA_DUYET, self::CHO_HIEU_LUC]) && Auth::user()->can('Duyệt báo giá dự án') && !$this->project_analysis;
    }

    /**
     * @return bool
     */
    public function canCreateContract()
    {
        return $this->created_by == Auth::user()->id && $this->status == self::CO_HIEU_LUC;
    }

    /**
     * @return bool
     */
    public function canApprove()
    {
        if ($this->status == self::CHO_DUYET) {
            if ($this->approver_id == Auth::user()->id || Auth::user()->can('Duyệt báo giá dự án')
                || Auth::user()->isRole('Tổng giám đốc')
                || Auth::user()->isRole('Giám đốc')) {
                return true;
            }
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canCopy()
    {
        if(auth()->user()->can('Xem tất cả báo giá') ||auth()->user()->can('Xem báo giá công ty') || auth()->user()->can('Xem báo giá phòng') || auth()->user()->can('Xem báo giá bộ phận')) return true;
        return false;
    }

    /**
     * @return bool
     */
    public function canApproveValid()
    {
        if ($this->status == self::CHO_HIEU_LUC) {
            if ($this->valid_approver_id == Auth::user()->id
                || Auth::user()->isRole('Tổng giám đốc')
                || Auth::user()->isRole('Giám đốc')) {
                return true;
            }
        }
        return false;
    }

    /**
     * @return bool
     */
    public function canView()
    {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->is_template) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != 0 && $this->status != 3) {
            if (Auth::user()->can('Duyệt báo giá dự án')) return true;
            if (Auth::user()->can('Xem tất cả báo giá')) return true;
            if (Auth::user()->can('Xem báo giá công ty') && in_array($this->created_by, Auth::user()->company_members)) return true;
            if (Auth::user()->can('Xem báo giá phòng') && in_array($this->created_by, Auth::user()->department_members)) return true;
            if (Auth::user()->can('Xem báo giá bộ phận') && in_array($this->created_by, Auth::user()->part_members)) return true;
        }
        return false;
    }

    /**
     * @return void
     * @throws Exception
     */
    public function removeFromDB()
    {
        ModelCost::where('model_id', $this->id)->where('model_type', self::class)->delete();
        ProjectQuotationGroupProduct::where('project_quotation_id', $this->id)->delete();
        ProjectQuotationGroup::where('parent_id', $this->id)->delete();
        ProjectQuotationTabProduct::where('project_quotation_id', $this->id)->delete();
        ProjectQuotationCost::where('project_quotation_id', $this->id)->delete();
        ProjectQuotationTab::where('parent_id', $this->id)->delete();
        $this->delete();
    }

    /**
     * @param $tabs
     * @return void
     */
    public function syncTabs($tabs)
    {
        ProjectQuotationTabProduct::where('project_quotation_id', $this->id)->delete();
        ProjectQuotationTab::where('parent_id', $this->id)->delete();
        foreach ($tabs as $tab) {
            $t = new ProjectQuotationTab();
            $t->parent_id = $this->id;
            $t->name = $tab['name'];
            $t->quotation_template_id = setDefault($tab, 'quotation_template_id');
            $t->total_cost = $tab['total_cost'];
            $t->total_extra_cost = $tab['total_extra_cost'];
            $t->cost_after_extra = $tab['cost_after_extra'];
            $t->sale_invoice = $tab['sale_invoice'];
            $t->cost_after_sale = $tab['cost_after_sale'];
            $t->cost_before_vat = $tab['cost_before_vat'];
            $t->vat_percent = $tab['vat_percent'];
            $t->vat_cost = $tab['vat_cost'];
            $t->cost_after_vat = $tab['cost_after_vat'];
            $t->save();
            $t->syncProducts($tab['products']);
        }
    }

    /**
     * @param $groups
     * @return void
     */
    public function syncGroups($groups)
    {
        ProjectQuotationGroupProduct::where('project_quotation_id', $this->id)->delete();
        ProjectQuotationGroup::where('parent_id', $this->id)->delete();
        foreach ($groups as $group) {
            $g = new ProjectQuotationGroup();
            $g->parent_id = $this->id;
            $g->total_cost = $group['total_cost'];
            $g->total_extra_cost = $group['total_extra_cost'];
            $g->cost_after_extra = $group['cost_after_extra'];
            $g->sale_invoice = $group['sale_invoice'];
            $g->cost_after_sale = $group['cost_after_sale'];
            $g->cost_before_vat = $group['cost_before_vat'];
            $g->vat_percent = $group['vat_percent'];
            $g->vat_cost = $group['vat_cost'];
            $g->cost_after_vat = $group['cost_after_vat'];
            $g->save();
            $g->syncProducts($group['products']);
        }
    }

    /**
     * @param $costs
     * @return void
     */
    public function syncCosts($costs)
    {
        ProjectQuotationCost::query()->where('project_quotation_id', $this->id)->delete();
        $employee = Auth::user()->info;
        $company_id = $employee->company_id;
        if ($costs) {
            foreach ($costs as $cost) {
                $cost_obj = Cost::where('id', $cost['cost_id'])->firstOrFail();
                $company_cost = CompanyCost::query()->where(['cost_id' => $cost['cost_id'], 'company_id' => $company_id])->first();
                $c = new ProjectQuotationCost();
                $c->project_quotation_id = $this->id;
                $c->cost_id = $cost['cost_id'];
                $c->name = $cost_obj->name;
                $c->discount = $company_cost ? $company_cost->discount : 0;

                $c->price = $cost['price'];
                $c->value_extra = $cost['value_extra'] ?? 0;
                $c->value_discount = $cost['value_discount'] ?? 0;
                $c->value_before_vat = $c->price + $c->value_extra - $c->value_discount;
                $c->vat_percent = $cost['vat_percent'] ?? 0;
                $c->vat_cost = round($c->value_before_vat * $c->vat_percent / 100);
                $c->value_after_vat = $c->value_before_vat + $c->vat_cost;
                $c->note = setDefault($cost, 'note');
                $c->revenue_calculation = $cost_obj->revenue_calculation;
                $c->save();
            }
        }
    }

    /**
     * @return void
     */
    public function send()
    {
        $this->received_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("ProjectQuotation.show", $this->id, false);
        $notification->content = 'Bạn có báo giá dự án cần duyệt từ ' . $this->employee_create->fullname;
        $notification->status = 0;
        $notification->receiver_id = $this->approver_id;
        $notification->created_by = $this->created_by;

        $notification->save();

        Redis::publish("user_notification_" . $this->approver_id, messageFromNotification($notification));
    }

    /**
     * @param $id
     * @return mixed
     */
    public static function getDataForContract($id)
    {
        $object = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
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
                'tabs' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        },
                        'quotation_template' => function ($q) {
                            $q->with([
                                'attachments'
                            ]);
                        }
                    ]);
                },
                'groups' => function ($q) {
                    $q->with([
                        'products' => function ($q) {
                            $q->select(['*', 'product_attributes as attribute_products']);
                        }
                    ]);
                },
                'costs',
                'revenue_costs',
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
        $result['market_costs'] = $result['market_costs'] ? json_decode($result['market_costs']) : null;
        if ($result['customer']['customer_type'] == 2 && !$result['customer']['tax_code'] && $result['customer']['parent']) {
            $result['customer'] = $result['customer']['parent'];
        }
        $result['total_market_costs'] = $result['commission_cost'];
        $result['total_market_costs_percent'] = $result['commission_cost_percent'];
        return $result;
    }

    /**
     * @return void
     */
    public function approve()
    {
        if ($this->status == self::CHO_DUYET) {
            $this->status = self::DA_DUYET;
            $this->approved_time = Carbon::now();
            $this->save();
        }
    }

    /**
     * @param $comment
     * @return void
     */
    public function rejectApprove($comment)
    {
        if ($this->status == self::CHO_DUYET) {
            $this->status = self::TU_CHOI;
            $this->approved_comment = $comment;
            $this->approved_time = Carbon::now();
            $this->save();

            $content = "Báo giá dự án " . $this->code . " không được duyệt";
            NotificationHelper::sendNotify($this->created_by, route("ProjectQuotation.show", $this->id), $content);
        }
    }

    /**
     * @return void
     */
    public function sendApproveValid()
    {
        if ($this->status == self::CHO_DUYET || $this->status == self::DA_DUYET || $this->status == self::CHO_HIEU_LUC) {
            $this->status = self::CHO_HIEU_LUC;
            $this->save();
        }
    }

    /**
     * @return void
     */
    public function approveValid()
    {
        $this->approved_time = !$this->approved_time ? Carbon::now() : $this->approved_time;
        $this->status = self::CO_HIEU_LUC;
        $this->valid_date = Carbon::now();
        $this->save();

        $content = "Báo giá dự án " . $this->code . " đã có hiệu lực";
        NotificationHelper::sendNotify($this->created_by, route("ProjectQuotation.show", $this->id), $content);
    }

    /**
     * @param $comment
     * @return void
     */
    public function rejectValid($comment)
    {
        $this->status = self::TU_CHOI_DUYET_HIEU_LUC;
        $this->valid_comment = $comment;
        $this->valid_date = Carbon::now();
        $this->save();

        $project_analysis = $this->project_analysis;
        if ($project_analysis) $project_analysis->reject();

        $content = "Báo giá dự án " . $this->code . " không được duyệt hiệu lực.";
        NotificationHelper::sendNotify($this->created_by, route("ProjectQuotation.show", $this->id), $content);
    }

    public static function getTableQuotationTemplate()
    {
        $data = self::query()->where('is_template', true)->latest()->get();

        $table_str = '';
        foreach ($data as $k => $item) {
            $table_str .= '
                <tr>
                    <td style="text-align: center;"> '.($k + 1).' </td>
                    <td style="text-align: left;">'.$item->template_quotation_name.' </td>
                    <td style="text-align: left;">'.$item->code.' </td>
                    <td style="text-align: left;">'.formatCurrency($item->payed_cost).' </td>
                    <td style="text-align: left;">'.$item->created_at->format('d/m/Y').' </td>
                    <td style="text-align: left;">'.$item->employee_create->fullname.' </td>
                    <td style="text-align: left;">'.$item->updated_at->format('d/m/Y').' </td>

                </tr>
               ';
        }

        return '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Tên mẫu báo giá</b></td>
                        <td style="text-align: center"><b>Số báo giá</b></td>
                        <td style="text-align: center"><b>Tổng thanh toán</b></td>
                        <td style="text-align: center"><b>Ngày lập</b></td>
                        <td style="text-align: center"><b>Người lập</b></td>
                        <td style="text-align: center"><b>Ngày sửa</b></td>
                    </tr>
                </thead>
                <tbody>'
            . $table_str .
            '</tbody>

            </table>';
    }
}
