<?php

namespace App\Model\Sale;

use App\Contract;
use App\Model\Common\ReportTemplate;
use App\Product;
use Auth;
use DB;

class RuleContract extends Contract
{
    protected $table = "contracts";

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->where('type', '=', self::HOP_DONG_NGUYEN_TAC);
        return $query;
    }

    public function annexes() {
        return $this->hasMany(RuleContractAnnex::class, 'parent_contract_id');
    }

    /**
     * @param $id
     * @return mixed
     */
    public static function getDataForShow($id)
    {
        return self::where('id', $id)
            ->with([
                'company_account.currency',
                'identity_card_place_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'quotations',
                'products',
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                },
                'final_products',
                'employee_create' => withInfo(),
                'annexes' => function ($q) {
                    $q->where('status', self::DA_DUYET);
                },
                'annexes.employee_create' => withInfo(),
                'annexes.approver' => withInfo()
            ])
            ->first()
            ->toArray();
    }

    /**
     * @param $req_products
     */
    public function syncProducts($req_products)
    {
        $products = QuotationProduct::where('quotation_id', $this->quotations[0]->id)->get();
        ContractProduct::where('contract_id', $this->id)->delete();
        RootContractProduct::where('contract_id', $this->id)->delete();
        foreach ($products as $product) {
            $p = null;
            foreach ($req_products as $rp) {
                if ($rp['product_id'] == $product->product_id && $rp['unit_id'] == $product->unit_id) {
                    $p = $rp;
                    break;
                }
            }
            $item = new RootContractProduct();
            $item->product_name = $product->product_name;
            $item->avatar = $product->avatar;
            $item->model_name = $product->model_name;
            $item->model_id = $product->model_id;
            $item->product_attributes = $product->product_attributes;
            $item->product_videos = $product->product_videos;
            $item->product_galleries = $product->product_galleries;
            $item->extend_attributes = $product->extend_attributes;
            $item->standard_accessories = $product->standard_accessories;
            $item->unit_id = $product->unit_id;
            $item->unit_name = $product->unit_name;
            $item->quantity = $product->quantity;
            $item->price = $product->price;
            $item->adjusted_price = $p ? $p['adjusted_price'] : $product->price;
            $item->allocated_price = $item->adjusted_price;
            $item->total_amount = $item->adjusted_price * $item->quantity;
            $item->extra_cost = 0;
            $item->product_id = $product->product_id;
            $item->contract_id = $this->id;
            $item->product_type = $product->product_type;
            $item->code = $product->code;
            $item->brand_id = $product->brand_id;
            $item->manufacture_id = $product->manufacture_id;
            $item->origin_id = $product->origin_id;
            $item->brand_name = $product->brand_name;
            $item->manufacture_name = $product->manufacture_name;
            $item->origin_name = $product->origin_name;
            $item->group_id = $product->group_id;
            $item->norm = $product->norm;
            $item->guarantee = $product->guarantee;
            $item->guarantee_type = $product->guarantee_type;
            $item->sale_max_percent = Product::getPriceByUnitAndType($product->product_id, $product->unit_id,
                $this->price_type)->sale_max_percent;
            $item->unit_coefficient = Product::getUnitCoefficient($product->product_id, $product->unit_id);
            $item->save();

            $final_product = new ContractProduct();
            $final_product->product_name = $item->product_name;
            $final_product->avatar = $item->avatar;
            $final_product->model_name = $item->model_name;
            $final_product->model_id = $item->model_id;
            $final_product->product_attributes = $item->product_attributes;
            $final_product->product_videos = $item->product_videos;
            $final_product->product_galleries = $item->product_galleries;
            $final_product->extend_attributes = $item->extend_attributes;
            $final_product->standard_accessories = $item->standard_accessories;
            $final_product->unit_id = $item->unit_id;
            $final_product->unit_name = $item->unit_name;
            $final_product->root_quantity = $item->quantity;
            $final_product->quantity = $item->quantity;
            $final_product->price = $item->price;
            $final_product->allocated_price = $item->allocated_price;
            $final_product->adjusted_price = $item->adjusted_price;
            $final_product->total_amount = $item->total_amount;
            $final_product->extra_cost = $item->extra_cost;
            $final_product->product_id = $item->product_id;
            $final_product->contract_id = $this->id;
            $final_product->product_type = $item->product_type;
            $final_product->code = $item->code;
            $final_product->brand_id = $item->brand_id;
            $final_product->manufacture_id = $item->manufacture_id;
            $final_product->origin_id = $item->origin_id;
            $final_product->brand_name = $item->brand_name;
            $final_product->manufacture_name = $item->manufacture_name;
            $final_product->origin_name = $item->origin_name;
            $final_product->group_id = $item->group_id;
            $final_product->norm = $item->norm;
            $final_product->guarantee = $item->guarantee;
            $final_product->guarantee_type = $item->guarantee_type;
            $final_product->sale_max_percent = $item->sale_max_percent;
            $final_product->unit_coefficient = $item->unit_coefficient;
            $final_product->save();
        }
    }

    public function generateCode()
    {
        $count = 1;
        if (self::whereIn('created_by', Auth::user()->department_members)->whereYear('created_at',
                date('Y'))->count() > 0) {
            $count = self::whereIn('created_by', Auth::user()->department_members)->whereYear('created_at',
                    date('Y'))->max('count') + 1;
        }
        $code = "HDNT_" . Auth::user()->info->department->code . '_' . date("Y") . '.' . $count;
        $this->count = $count;
        $this->code = $code;
        $this->save();
    }

    /**
     * @return string
     */
    public function getExtraContentTemplateAttribute()
    {
        $template = '';
        if ($this->contract_type == ReportTemplate::HDNT_HANG_HOA) {
            $template = ReportTemplate::findOrFail(ReportTemplate::PLHDNT_HANG_HOA)->template;
        }
        if ($this->contract_type == ReportTemplate::HDNT_DAU_MO) {
            $template = ReportTemplate::findOrFail(ReportTemplate::PLHDNT_DAU_MO)->template;
        }
        if ($this->contract_type == ReportTemplate::HDNT_DAI_LY) {
            $template = ReportTemplate::findOrFail(ReportTemplate::PLHDNT_DAI_LY)->template;
        }
        return $template;
    }

    /**
     * @return string
     */
    public function getProductTableForExtraContentProductAttribute()
    {
        $data = '';
        $products = $this->products;

        foreach ($products as $index => $product) {
            $data = $data . '<tr>';
            $data = $data . '<td>' . ($index + 1) . '</td>';
            $data = $data . '<td><b>'
                . $product->product_name .
                '</b><br>Model: ' . $product->model_name .
                '</td>';
            $data = $data . '<td>' . $product->unit_name . '</td>';
            $data = $data . '<td>' . formatCurrency($product->quantity) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->adjusted_price) . '</td>';
            $data = $data . '<td style="text-align: right">' . formatCurrency($product->total_amount) . '</td>';
            $data = $data . '<td>' . ($product->avatar ? '<div><img width="75" height="75" src="' . $product->avatar . '"></div>' : '') . '</td>';
            $data = $data . '</tr>';
        }
        $footer = '<tr>
			<td colspan="5" style="text-align: center"><b>Tổng thành tiền</b></td>
			<td style="text-align: right"><b>' . formatCurrency($this->total_cost) . '</b></td>
			<td></td>
		</tr>';
        if (intval($this->vat_percent) > 0) {
            $footer .= '<tr>
				<td colspan="5" style="text-align: center"><b>VAT (' . formatCurrency($this->vat_percent) . '%)</b></td>
				<td style="text-align: right"><b>' . formatCurrency($this->total_cost * $this->vat_percent / 100) . '</b></td>
				<td></td>
			</tr>';
            $footer .= '<tr>
				<td colspan="5" style="text-align: center"><b>Tổng thanh toán</b></td>
				<td style="text-align: right"><b>' . formatCurrency($this->total_cost * (100 + $this->vat_percent) / 100) . '</b></td>
				<td></td>
			</tr>';
        }
        return '<table style="width: 100%">
            <thead>
                <tr>
                    <td><b>STT</b></td>
                    <td><b>Tên, model sản phẩm</b></td>
                    <td><b>Đóng gói</b></td>
                    <td><b>Số lượng</b></td>
                    <td><b>Đơn giá</b></td>
                    <td><b>Thành tiền</b></td>
                    <td><b>Hình ảnh</b></td>
                </tr>
            </thead>
            <tbody>'
            . $data . $footer .
            '</tbody>
        </table>';
    }

}
