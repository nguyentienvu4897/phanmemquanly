<?php

namespace App\Model\Sale;

use Auth;
use App\Contract;
use App\Product;
use DB;
use App\Model\Common\Notification;
use App\Model\Product\Unit;
use App\Model\Sale\ContractCombo;
use App\Model\Sale\ContractComboGroup;
use App\Model\Sale\ContractComboGroupOption;
use App\Model\Sale\ContractComboGroupOptionProduct;
use App\Model\Sale\ContractComboProduct;
use App\Model\Sale\ContractPromotion;
use \Carbon\Carbon;

class ContractAdditionAnnex extends Contract
{
    protected $table = "contracts";

    public function promotions()
    {
        return $this->hasMany('App\Model\Sale\ContractPromotion', 'contract_id', 'id');
    }

    public function combo_campaigns()
    {
        return $this->hasMany('App\Model\Sale\ContractCombo', 'parent_id', 'id');
    }

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->where('type', '=', self::PL_BO_SUNG);
        return $query;
    }

	public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'promotions',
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
                'costs.cost',
                'combo_campaigns' => function ($q) {
                    $q->with([
                        'calculated_combo' => function ($q1) {
                            $q1->with([
                                'options' => function ($q3) {
                                    $q3->with([
                                        'products' => function ($q4) {
                                            $q4->with([
                                                'product' => function ($q5) {
                                                    $q5->with([
                                                        'brand' => function ($q6) {
                                                            $q6->select(['id', 'name']);
                                                        }
                                                    ])->select(['id', 'brand_id', 'avatar']);
                                                },
                                            ]);
                                        }
                                    ]);
                                }
                            ]);
                        },
                        'products'
                    ]);
                },
            ])
            ->first();
        for ($i = 0; $i < count($object->combo_campaigns); $i++) {
            $c = $object->combo_campaigns[$i];
            $object->combo_campaigns[$i] = ComboCampaign::getDataForUse($c->combo_campaign_id);
            $object->combo_campaigns[$i]->calculated_combo = $c->calculated_combo;
            $object->combo_campaigns[$i]->setted_products = $c->products;
        }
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

    public function validateComboCampaigns($campaigns)
    {
        if (!$campaigns) return true;
        foreach ($campaigns as $c) {
            if (isset($c['combo_campaign_id'])) {
                if (!ComboCampaign::checkActive($c['combo_campaign_id'], $this->customer_id, $this->created_by)) return false;
            }
        }
        return true;
    }

    public function syncComboCampaigns($campaigns)
    {
        if (!$campaigns) return;
        ContractComboGroupOptionProduct::where('contract_id', $this->id)->delete();
        ContractComboGroupOption::where('contract_id', $this->id)->delete();
        ContractComboGroup::where('contract_id', $this->id)->delete();
        ContractComboProduct::where('contract_id', $this->id)->delete();
        ContractCombo::where('parent_id', $this->id)->delete();
        foreach ($campaigns as $c) {
            $campaign = new ContractCombo();
            $campaign->parent_id = $this->id;
            $campaign->combo_campaign_id = $c['combo_campaign_id'];
            $campaign->save();
            if (isset($c['groups'])) $campaign->syncComboGroups($c['groups']);
            if (isset($c['products'])) $campaign->syncComboProducts($c['products']);
        }
    }

    public function syncPromotions($promotions)
    {
        ContractPromotion::where('contract_id', $this->id)->delete();
        $objects = [];
        if ($promotions) {
            foreach ($promotions as $promotion) {
                $product = Product::findOrFail($promotion['product_id']);
                $product_attributes = $product->attribute_product;
                $product_videos = $product->videos;
                $product_galleries = $product->product_galleries;
                $product_categories = $product->categories;
                $unit = Unit::findOrFail($promotion['unit_id']);
                $item = new ContractPromotion();
                $item->product_id = $promotion['product_id'];
                $item->product_name = $product->name;
                $item->avatar = $product->avatar;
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
                $item->quantity = $promotion['quantity'];
                $item->price = Product::getPriceByUnitAndType($item->product_id, $item->unit_id, $this->price_type)->price;
                $item->total_amount = $item->price * $item->quantity;
                $item->sale_percent = 100;
                $item->sale_amount = $item->total_amount;
                $item->amount_after_sale = 0;
                $item->contract_id = $this->id;
                $item->product_type = $product->product_type;
                $item->serial_number = $product->serial_number;
                $item->code = $product->code;
                $item->brand_id = $product->brand_id;
                $item->manufacture_id = $product->manufacture_id;
                $item->origin_id = $product->origin_id;
                $item->brand_name = $product->brand->name;
                $item->manufacture_name = $product->manufacture->name;
                $item->origin_name = $product->origin->name;
                $item->group_id = $product->group_id;
                $item->norm = $product->norm;
                $item->guarantee = $product->guarantee;
                $item->guarantee_type = $product->guarantee_type;
                $item->unit_coefficient = Product::getUnitCoefficient($item->product_id, $item->unit_id);
                $item->sale_max_percent = Product::getPriceByUnitAndType($item->product_id, $item->unit_id, $this->price_type)->sale_max_percent;
                $item->net_price = $item->price - ($item->price * $item->sale_max_percent / 100);
                $item->created_by = Auth::user()->id;
                $item->save();
            }
        }
    }

    public static function getDataForShow($id) {
        $object = self::where('id', $id)
            ->with([
                'identity_card_place_province' => function($q) {
                    $q->select(['id', 'name']);
                },
                'bank_province' => function($q) {
                    $q->select(['id', 'name']);
                },
                'parent_contract' => function($q) {
					$q->select(['id', 'code', 'type', 'payed_cost'])
						->with([
							'decrease_annexes' => function($q) {
								$q->select(['id', 'code', 'total_decrease_after_vat', 'contract_id']);
							},
							'addition_annexes' => function($q) {
								$q->select(['id', 'code', 'payed_cost', 'parent_contract_id']);
							},
						]);

				},
                'promotions' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'combo_campaigns' => function ($q) {
                    $q->with([
                        'calculated_combo' => function ($q1) {
                            $q1->with([
                                'options' => function ($q3) {
                                    $q3->with([
                                        'products' => function ($q4) {
                                            $q4->with([
                                                'product' => function ($q5) {
                                                    $q5->with([
                                                        'brand' => function ($q6) {
                                                            $q6->select(['id', 'name']);
                                                        }
                                                    ])->select(['id', 'brand_id', 'avatar']);
                                                },
                                            ]);
                                        }
                                    ])->where('is_selected', true);
                                }
                            ]);
                        },
                        'products',
                        'combo_campaign'
                    ]);
                },
                'products' => function($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'final_products',
                'customer',
                'employee_create' => withInfo()
            ])
            ->first();
		if ($object->status != self::DA_DUYET) $object->contract_value_before_annex = $object->parent_contract->final_value;
		$object->contract_value_after_annex = $object->contract_value_before_annex + $object->payed_cost;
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
//		$notification->url = route("ContractAdditionAnnex.show", $this->id, false);
		$notification->url = route("ContractAdditionAnnex.approver", $this->id, false);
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

        $parent_contract = $this->parent_contract;
        if ($parent_contract->type === self::HOP_DONG_THANH_LY) {
            $this->prepickAll($parent_contract->warehouse_liquidation_id);
        }

		$notification = new Notification();
		$notification->url = route("ContractAdditionAnnex.show", $this->id, false);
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
		$notification->url = route("ContractAdditionAnnex.show", $this->id, false);
		$notification->content = Auth::user()->fullname.' không duyệt phụ lục hợp đồng: <b>'.$this->code.'</b>';
		$notification->status = 0;
		$notification->receiver_id = $this->created_by;
		$notification->created_by = Auth::user()->id;
		$notification->save();

		$notification->send();
	}

	public function syncProducts($products) {
		RootContractProduct::where('contract_id', $this->id)->delete();
        ContractProduct::where('contract_id', $this->id)->delete();

        $rate = 0;
        if($this->cost_after_commission != 0 ) {
            $rate = $this->sale_invoice / $this->cost_after_commission;
        }

        foreach ($products as $p) {
			$product = Product::where('id', $p['product_id'])->with(['videos', 'product_galleries', 'categories'])->firstOrFail();
            $product_videos = $product->videos;
            $product_attributes = $product->attribute_product;
            $product_galleries = $product->product_galleries;
            $product_categories = $product->categories;
            $unit = Unit::findOrFail($p['unit_id']);

			$item = new RootContractProduct();
            $item->product_name = $product->name;
            $item->avatar = $product->avatar;
            $item->model_name = $product->model->name;
            $item->model_id = $product->model_id;
			$item->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;
            $item->product_videos = isset($product_videos) ? json_encode($product_videos) : null;
            $item->product_galleries = isset($product_galleries) ? json_encode($product_galleries) : null;
            $item->extend_attributes = $product->product_attributes;
            $item->standard_accessories = $product->standard_accessories;
            $item->unit_id = $unit->id;
            $item->unit_name = $unit->name;
            $item->quantity = $p['quantity'];
            $item->price = $p['price'];
            $item->adjusted_price = $p['price'];
            $item->total_amount = $p['total_amount'];
            $item->extra_cost = setDefault($p, 'extra_cost', 0);
            $item->extra_price = $item->extra_cost / $item->quantity;
            $item->allocated_price = ($item->adjusted_price + $item->extra_price) * (1 - $rate); // đơn giá hàng hóa sau gửi - Số tiền giảm theo đơn giá
            $item->product_id = $product->id;
            $item->contract_id = $this->id;
            $item->product_type = $product->product_type;
            $item->code = $product->code;
            $item->brand_id = $product->brand_id;
            $item->manufacture_id = $product->manufacture_id;
            $item->origin_id = $product->origin_id;
            $item->brand_name = $product->brand->name;
            $item->manufacture_name = $product->manufacture->name;
            $item->origin_name = $product->origin->name;
            $item->group_id = $product->group_id;
            $item->norm = $product->norm;
            $item->guarantee = $product->guarantee;
            $item->guarantee_type = $product->guarantee_type;
			$item->note = setDefault($p, 'note');
            $item->sale_max_percent = Product::getPriceByUnitAndType($item->product_id, $item->unit_id, $this->price_type)->sale_max_percent;
            $item->unit_coefficient = Product::getUnitCoefficient($item->product_id, $item->unit_id);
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
            $final_product->adjusted_price = $item->price;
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
}
