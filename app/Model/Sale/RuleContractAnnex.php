<?php

namespace App\Model\Sale;

use App\Contract;
use App\Helpers\NotificationHelper;
use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class RuleContractAnnex extends Contract
{
    protected $table = "contracts";

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->where('type', '=', self::PL_HDNT);
        return $query;
    }

    /**
     * @return HasMany
     */
    public function final_products()
    {
        return $this->hasMany(ContractProduct::class, 'contract_id', 'parent_contract_id');
    }

    /**
     * @param $req_products
     */
    public function syncProducts($req_products)
    {
        RootContractProduct::where('contract_id', $this->id)->delete();
        $payed_cost = 0;
        $products = QuotationProduct::where('quotation_id', $this->quotations[0]->id)->get();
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

            $payed_cost += $item->adjusted_price;
        }
        $this->payed_cost = $payed_cost;
        $this->save();
    }

    public function syncFinalProducts()
    {
        $products = $this->products;
        foreach ($products as $item) {
            $final_product = ContractProduct::query()
                ->where([
                    'product_id' => $item->product_id,
                    'contract_id' => $this->parent_contract_id
                ])
                ->first();
            if (!$final_product) {
                $final_product = new ContractProduct();
                $final_product->contract_id = $this->parent_contract_id;
            }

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

    /**
     * @param $id
     * @return mixed
     */
    public static function getDataForShow($id)
    {
        return self::where('id', $id)
            ->with([
                'identity_card_place_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'customer' => function($q) {
                    $q->select(['id', 'code', 'fullname']);
                },
                'bank_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'parent_contract' => function ($q) {
                    $q->with('quotations')->select(['id', 'code', 'type', 'payed_cost', 'price_type']);
                },
                'parent_contract.final_products',
                'products' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'employee_create' => withInfo()
            ])
            ->first();
    }

    /**
     * @param $id
     * @return mixed
     */
    public static function getDataForEdit($id)
    {
        $object = self::where('id', $id)
            ->with([
                'parent_contract',
                'parent_contract.final_products',
                'approver' => function ($q) {
                    $q->with(['info' => function ($query) {
                        $query->select(['fullname', 'id']);
                    }])
                        ->with(['roles' => function ($query) {
                            $query->select(['id', 'display_name']);
                        }]);
                },
                'products' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
            ])
            ->first();
        if ($object->approver && $object->approver->info) $object->approver->fullname = $object->approver->info->fullname;
        $products = [];
        foreach ($object->products as $product) {
            array_push($products, $product->getDataForAnnexEdit());
        }
        $result = $object->toArray();
        $result['products'] = $products;

        return $result;
    }

    /**
     * Gửi thông báo
     */
    public function send()
    {
        $url = route("RuleContractAnnex.show", $this->id, false);
        $content = Auth::user()->fullname . ' vừa gửi phụ lục hợp đồng: <b>' . $this->code . '</b>';
        NotificationHelper::sendNotify($this->approver_id, $url, $content);
    }

    /**
     * @param $comment
     */
    public function approve($comment)
    {
        $this->status = self::DA_DUYET;
        $this->approved_date = Carbon::now();
        $this->approve_comment = $comment;
        $this->save();

        $url = route("RuleContractAnnex.show", $this->id, false);
        $content = Auth::user()->fullname . ' vừa duyệt phụ lục hợp đồng: <b>' . $this->code . '</b>';
        NotificationHelper::sendNotify($this->created_by, $url, $content);

    }

    /**
     * @param $comment
     */
    public function reject($comment)
    {
        $this->status = self::DANG_TAO;
        $this->approve_comment = $comment;
        $this->save();

        $url = route("RuleContractAnnex.show", $this->id, false);
        $content = Auth::user()->fullname . ' không duyệt phụ lục hợp đồng: <b>' . $this->code . '</b>';
        NotificationHelper::sendNotify($this->created_by, $url, $content);
    }

    /**
     * @return bool
     */
    public function hasAdjustedPrice()
    {
        foreach ($this->products as $root_contract_product) {
            if ($root_contract_product->adjusted_price != $root_contract_product->price) {
                return true;
            }
        }
        return false;
    }
}
