<?php

namespace App\Model\Sale;

use App\BaseModel;
use Auth;
use App\Model\Common\ReportTemplate;
use App\Contract;
use App\Product;
use DB;
use App\Employee;
use App\CustomClasses\Report;
use App\Model\Common\Notification;
use App\Model\Product\Unit;
use \Carbon\Carbon;

class ServiceContractAdditionAnnex extends ServiceContract
{
    protected $table = "service_contracts";

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->where('type', '=', self::PL_BO_SUNG);
        return $query;
    }

	public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'parent_contract' => function($q) {
					$q->with([
						'decrease_annexes' => function($q) {
							$q->select(['id', 'code', 'total_decrease_after_vat', 'contract_id']);
						},
						'addition_annexes' => function($q) {
							$q->select(['id', 'code', 'payed_cost', 'parent_contract_id']);
						},
					]);
				},
                'approver' => function($q) {
                    $q->with(['info' => function($query) {
                        $query->select(['fullname', 'id']);
                    }])
                    ->with(['roles' => function($query) {
                        $query->select(['id', 'display_name']);
                    }]);
                },
                'products' => function($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'costs.cost'
            ])
            ->first();
        if ($object->approver && $object->approver->info) $object->approver->fullname = $object->approver->info->fullname;
		$products = [];
        foreach($object->products as $product) {
            array_push($products, $product->getDataForAnnexEdit());
        }
		$object->parent_contract->final_value = $object->parent_contract->final_value;
        $costs = [];
        $revenue_costs = [];
        foreach ($object->costs as $c) {
            if ($c->revenue_calculation) {
                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }
        }
		$result = $object->toArray();
		$result['products'] = $products;
        $result['costs'] = $costs;
        $result['revenue_costs'] = $revenue_costs;
        return $result;
    }

    public static function getDataForShow($id) {
        $contract = self::where('id', $id)
            ->with([
                'company_account.currency',
                'identity_card_place_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'bank_province' => function ($q) {
                    $q->select(['id', 'name']);
                },
                'payments',
                'costs.cost',
                'quotations.costs.cost',
                'items' => function ($q1) {
                    $q1->with([
                        'products',
                        'service_level.level'
                    ]);
                },
                'contract_products',
                'employee_create.info'
            ])
            ->first();
		if ($contract->status != self::DA_DUYET) $contract->contract_value_before_annex = $contract->parent_contract->final_value;
        $contract->contract_value_after_annex = $contract->contract_value_before_annex + $contract->payed_cost;
        $costs = [];
        $revenue_costs = [];
        foreach ($contract->costs as $c) {
            if ($c->cost->revenue_calculation) {
                $revenue_costs[] = $c;
            } else {
                $costs[] = $c;
            }
        }
        $result = $contract->toArray();
        $result['costs'] = $costs;
        $result['revenue_costs'] = $revenue_costs;
        return $result;
    }

    public function getPrintTemplateAttribute() {
        $template = fillReport($this->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

	public function send() {
		$notification = new Notification();
		$notification->url = route("ServiceContractAdditionAnnex.show", $this->id, false);
		$notification->content = Auth::user()->fullname.' vừa gửi phụ lục hợp đồng: <b>'.$this->code.'</b>';
		$notification->status = 0;
		$notification->receiver_id = $this->approver_id;
		$notification->created_by = Auth::user()->id;
		$notification->save();

		$notification->send();
	}

	public function approve($comment) {
		$this->status = self::DA_DUYET;
		$this->approved_date = Carbon::now();
		$this->approve_comment = $comment;
		$this->contract_value_before_annex = $this->parent_contract->final_value;
		$this->contract_value_after_annex = $this->contract_value_before_annex + $this->payed_cost;
		$this->save();

//        $parent_contract = $this->parent_contract;
//        if ($parent_contract->type === self::HOP_DONG_THANH_LY) {
//            $this->prepickAll($parent_contract->warehouse_liquidation_id);
//        }

		$notification = new Notification();
		$notification->url = route("ServiceContractAdditionAnnex.show", $this->id, false);
		$notification->content = Auth::user()->fullname.' vừa duyệt phụ lục hợp đồng: <b>'.$this->code.'</b>';
		$notification->status = 0;
		$notification->receiver_id = $this->created_by;
		$notification->created_by = Auth::user()->id;
		$notification->save();

		$notification->send();
	}

	public function reject($comment) {
		$this->status = self::DANG_TAO;
		$this->approve_comment = $comment;
		$this->save();

		$notification = new Notification();
		$notification->url = route("ServiceContractAdditionAnnex.show", $this->id, false);
		$notification->content = Auth::user()->fullname.' không duyệt phụ lục hợp đồng: <b>'.$this->code.'</b>';
		$notification->status = 0;
		$notification->receiver_id = $this->created_by;
		$notification->created_by = Auth::user()->id;
		$notification->save();

		$notification->send();
	}

    public function syncItems($items)
    {
        ServiceContractItemProduct::where('service_contract_id', $this->id)->delete();
        ServiceContractItem::where('parent_id', $this->id)->delete();
        foreach ($items as $i) {
            if (isset($i['product_id'])) {
                $product = Product::query()->where('id', $i['product_id'])->first();
            }
            $item = new ServiceContractItem();
            $item->parent_id = $this->id;
            $item->service_id = $i['service_id'] ?? null;
            $item->service_name = $i['service_name'] ?? null;
            $item->service_code = $i['service_code'] ?? null;
            $item->qty = $i['qty'] ?? null;
            $item->root_qty = $i['qty'] ?? null;
            $item->base_workdays = $i['base_workdays'] ?? null;
            $item->workdays = $i['workdays'] ?? null;
            $item->price = $i['price'] ?? null;
            $item->cost_price = $i['cost_price'] ?? null;
            $item->total_discount = $i['total_discount'] ?? 0;
            $item->value_discount = $i['total_discount'] / $i['qty'];
            $item->sale_max_percent = $i['sale_max_percent'] ?? null;
            $item->coefficient_cost_price = $i['coefficient_cost_price_service'] ?? 0;
            $item->product_code = $product->code ?? null;
            $item->product_name = $product->name ?? null;
            $item->product_id = $i['product_id'] ?? null;
            $item->service_level_id = $i['service_level_id'] ?? null;
            $item->save();
            if (isset($i['products'])) {
                $this->syncProducts($i['products'], $item->id);
            }
        }
    }

	public function syncProducts($products, $parent_id = null) {
        foreach ($products as $pro) {
            $p = new ServiceContractItemProduct();
            $p->parent_id = $parent_id;
            $p->service_contract_id = $this->id;

            $product = Product::where('id', $pro['product_id'])->firstOrFail();

            $product_attributes = $product->attribute_product;

            $unit = Unit::findOrFail($pro['unit_id']);

            $p->product_id = $pro['product_id'];
            $p->product_name = $product->name;
            $p->model_name = $product->model->name;
            $p->model_id = $product->model_id;
            $p->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;
            $p->extend_attributes = $product->extend_attributes;
            $p->standard_accessories = $product->standard_accessories;
            $p->unit_id = $unit->id;
            $p->unit_name = $unit->name;
            $p->qty = $pro['qty'];
            $p->root_qty = $pro['qty'];
            $p->price = $pro['price'];
            $p->total_price = $p->qty * $p->price;
            $p->total_extra = $pro['total_extra'] ?? 0;
            $p->value_extra = round($p->total_extra / $p->qty);
            $p->total_discount = $pro['total_discount'] ?? 0;
            $p->value_discount = round($p->total_discount / $p->qty);
            $p->allocated_price = $p->price + $p->value_extra - $p->value_discount;
            $p->sale_max_percent = Product::getPriceByUnitAndType($p->product_id, $p->unit_id, $this->price_type)->sale_max_percent;
            $p->avatar = $product->avatar;
            $p->code = $product->code;
            $p->brand_id = $product->brand_id;
            $p->brand_name = $product->brand->name;
            $p->origin_id = $product->origin_id;
            $p->origin_name = $product->origin->name;
            $p->guarantee = $product->guarantee;
            $p->guarantee_type = $product->guarantee_type;
            $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
            $p->net_price = $product->price - ($product->price * $p->sale_max_percent / 100);
            $p->save();
        }
	}
}
