<?php


namespace App\Services\Sale\Firm\Quotation;

use App\Model\Accounting\Cost;
use App\Model\Division\Employee\DivisionMarketEmployee;
use App\Model\Division\Employee\DivisionMarketEmployeeProvince;
use App\Model\Product\Manufacture;
use App\Model\Product\TmpProduct;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\Firm\Quotation\FirmQuotationCost;
use App\Model\Sale\Firm\Quotation\FirmQuotationGroup;
use App\Model\Sale\Firm\Quotation\FirmQuotationGroupProduct;
use App\Model\Sale\Firm\Quotation\FirmQuotationTab;
use App\Model\Sale\Firm\Quotation\FirmQuotationTabProduct;
use App\Model\Sale\ComboCampaign;
use App\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Model\Sale\ComboCampaignGroup;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Helpers\CmcS3Helper;
use App\Model\Common\Province;
use Tymon\JWTAuth\Claims\Custom;

class FirmQuotationService
{

    /**
     * @param Request $request
     * @return array
     */
    public function validateDifferenceVat(Request $request): array
    {
        $price = [];
        $vat = [];
        $product_has_not_vat = [];
        if (isset($request->tabs)) {
            foreach ($request->tabs as $t) {
                if(!empty($t['products'])) {
                    foreach ($t['products'] as $p) {
                        if (!$t['vat_percent']) {
                            $product_has_not_vat[] = $p['product_id'];
                        }
                        if (isset($p['product_id'])) {
                            $key = $p['product_id'] . "-" . $p['unit_id'];
                        } else {
                            $key = 'tmp' . $p['tmp_product_id'] . "-" . $p['unit_id'];
                        }
                        if (!isset($vat[$key])) {
                            $vat[$key] = $t['vat_percent'];
                        } else {
                            if ($vat[$key] != $t['vat_percent']) {
                                $message = isset($p['product_id']) ?
                                    Product::find($p['product_id'])->name . " có chênh lệch VAT" :
                                    TmpProduct::find($p['tmp_product_id'])->name . " có chênh lệch VAT";
                                return [true, $message];
                            }
                        }
                        $price_with_extra = round(($p['quantity'] * $p['price']) / $p['quantity']);
                        if (!isset($price[$key])) {
                            $price[$key] = $price_with_extra;
                        } else {
                            if ($price[$key] != $price_with_extra) {
                                $message = isset($p['product_id']) ?
                                    Product::find($p['product_id'])->name . " có chênh lệch giá" :
                                    TmpProduct::find($p['tmp_product_id'])->name . " có chênh lệch giá";
                                return [true, $message];
                            }
                        }
                    }
                }
            }
        }

        if (isset($request->groups)) {
            foreach ($request->groups as $g) {
                if(!empty($g['products'])) {
                    foreach ($g['products'] as $p) {
                        if (isset($p['product_id'])) {
                            $key = $p['product_id'] . "-" . $p['unit_id'];
                        } else {
                            $key = 'tmp' . $p['tmp_product_id'] . "-" . $p['unit_id'];
                        }
                        if (!isset($vat[$key])) {
                            $vat[$key] = $g['vat_percent'];
                        } else {
                            if ($vat[$key] != $g['vat_percent']) {
                                $message = isset($p['product_id']) ?
                                    Product::find($p['product_id'])->name . " có chênh lệch VAT" :
                                    TmpProduct::find($p['tmp_product_id'])->name . " có chênh lệch VAT";
                                return [true, $message];
                            }
                        }
                        $price_with_extra = round(($p['quantity'] * $p['price']) / $p['quantity']);
                        if (!isset($price[$key])) {
                            $price[$key] = $price_with_extra;
                        } else {
                            if ($price[$key] != $price_with_extra) {
                                $message = isset($p['product_id']) ?
                                    Product::find($p['product_id'])->name . " có chênh lệch giá" :
                                    TmpProduct::find($p['tmp_product_id'])->name . " có chênh lệch giá";
                                return [true, $message];
                            }
                        }
                    }
                }
            }
        }

        if (count($product_has_not_vat)) {
            $customer = Customer::findOrFail($request->customer_id);
            if (!$customer->no_require_vat) {
                $manufacture_ids = Product::query()->whereIn('id',
                    $product_has_not_vat)->pluck('manufacture_id')->toArray();
                $need_vat = Manufacture::query()->whereIn('id', $manufacture_ids)->where('has_vat', true)->first();
                if ($need_vat) {
                    return [true, "Hàng hóa thuộc hãng " . $need_vat->name . " cần VAT khi bán"];
                }
            }
        }

        // $config_overdue_date_export_direct = auth()->user()->info->company->overdue_date_export_direct;
        // if (isset($config_overdue_date_export_direct) && $config_overdue_date_export_direct >= 0) {
        //     $has_product_export_direct = (new ProductImportDirectDetail())->checkHasProductExportDirect();
        //     if ($has_product_export_direct) {
        //         return [$has_product_export_direct, "Đang có hàng xuất nhập thẳng quá hạn, cần xuất hàng nhập thẳng!"];
        //     }
        // }

        return [false, null];
    }

    public function validateEmployeeAgent($customer_id)
    {
        $customer = Customer::query()->where('id', $customer_id)->first();
        if (!$customer->employee_agent_id) {
            return [true, "Khách hàng chưa được cập nhật nhân viên phụ trách đại lý"];
        }
        if ($customer->employee_agent_id != auth()->user()->id) {
            return [true, "Nhân viên không phụ trách đại lý khách hàng này!"];
        }
        return [false, ''];
    }

    /**
     * @param $data
     * @return FirmQuotation
     */
    public function store($data)
    {
        $quotation = new FirmQuotation();
        if (isset($data['customer_demands'])) {
            $quotation->customer_demand_ids = json_encode($data['customer_demands']);
            unset($data['customer_demands']);
        }
        $quotation->fill($data);
        $quotation->generateCode();
        return $this->saveData($quotation, $data);
    }

    /**
     * @param $quotation
     * @param $data
     * @return mixed
     */
    public function update($quotation, $data)
    {
        $quotation->fill($data);
        return $this->saveData($quotation, $data);
    }

    /**
     * @param $quotation
     * @param $data
     * @return FirmQuotation
     */
    private function saveData($quotation, $data)
    {
        if (isset($data['attachments'])) {
            $s3Client = new CmcS3Helper();
            $results = $s3Client->putFiles($data['attachments'], 'firm_quotations');
            $results[] = $quotation->attachments;
            $quotation->attachments = join(', ', $results);
        }
        $quotation->delivery_vat = round($quotation->delivery_cost * $quotation->delivery_vat_percent / 100);
        $quotation->delivery_after_vat = $quotation->delivery_cost + $quotation->delivery_vat;
        if ($quotation->status == FirmQuotation::DA_DUYET) {
            $quotation->approver_id = auth()->id();
            $quotation->approved_time = Carbon::now();
        }
        /** @var FirmQuotation $quotation */
        $quotation->save();

        $firm_quotation_id = $quotation->id;
        if(!empty($data['firm_quotation_promotions'])) {
            $quotation->syncPromotions($data['firm_quotation_promotions']);
        }
        if(!empty($data['combo_categories'])) {
            $quotation->syncComboCategories($data['combo_categories']);
        }
        $this->syncTabs($firm_quotation_id, $data['tabs'] ?? null);
        $this->syncGroups($firm_quotation_id, $data['groups'] ?? null);

        $costs = array_merge($data['costs'] ?? [], $data['revenue_costs'] ?? []);
        $this->syncCosts($firm_quotation_id, $costs);
        return $quotation;
    }

    /**
     * @param $firm_quotation_id
     * @param $tabs
     * @return void
     */
    private function syncTabs($firm_quotation_id, $tabs)
    {
        FirmQuotationTab::query()->where('firm_quotation_id', $firm_quotation_id)->delete();
        FirmQuotationTabProduct::query()->where('firm_quotation_id', $firm_quotation_id)->delete();
        if (isset($tabs)) {
            foreach ($tabs as $tab) {
                $t = new FirmQuotationTab();
                $t->fill($tab);
                $t->vat_cost = round($t->total_cost * $t->vat_percent / 100);
                $t->total_after_vat = $t->total_cost + $t->vat_cost;
                $t->firm_quotation_id = $firm_quotation_id;
                $t->save();
                if(!empty($tab['products'])) {
                    $this->syncProducts($t->id, $firm_quotation_id, $tab['products']);
                }
            }
        }

    }

    /**
     * @param $firm_quotation_id
     * @param $groups
     * @return void
     */
    private function syncGroups($firm_quotation_id, $groups)
    {
        FirmQuotationGroup::query()->where('firm_quotation_id', $firm_quotation_id)->delete();
        FirmQuotationGroupProduct::query()->where('firm_quotation_id', $firm_quotation_id)->delete();
        if ($groups) {
            foreach ($groups as $group) {
                $t = new FirmQuotationGroup();
                $t->fill($group);
                $t->vat_cost = round($t->total_cost * $t->vat_percent / 100);
                $t->total_after_vat = $t->total_cost + $t->vat_cost;
                $t->firm_quotation_id = $firm_quotation_id;
                $t->save();
                $this->syncProducts($t->id, $firm_quotation_id, $group['products'], FirmQuotationGroupProduct::class);
            }
        }

    }

    /**
     * @param $firm_quotation_id
     * @param $costs
     * @return void
     */
    private function syncCosts($firm_quotation_id, $costs)
    {
        FirmQuotationCost::query()->where('firm_quotation_id', $firm_quotation_id)->delete();
        if ($costs) {
            foreach ($costs as $cost) {
                $cost_obj = Cost::where('id', $cost['cost_id'])->firstOrFail();
                $c = new FirmQuotationCost();
                $c->fill($cost);
                $c->vat_percent = $c->vat_percent ?: 0;
                $c->firm_quotation_id = $firm_quotation_id;
                $c->name = $cost_obj->name;
                $c->vat_cost = round($c->price * $c->vat_percent / 100);
                $c->value_after_vat = $c->price + $c->vat_cost;
                $c->revenue_calculation = $cost_obj->revenue_calculation;
                $c->save();
            }
        }
    }

    /**
     * @param $parent_id
     * @param $firm_quotation_id
     * @param $products
     * @param string $model_class
     * @return void
     */
    private function syncProducts(
        $parent_id,
        $firm_quotation_id,
        $products,
        string $model_class = FirmQuotationTabProduct::class
    ) {
        foreach ($products as $pro) {
            $p = new $model_class;
            $p->fill($pro);
            $p->parent_id = $parent_id;
            $p->firm_quotation_id = $firm_quotation_id;
            $p->total_cost = $p->quantity * $p->price;
            $unit = Unit::query()->findOrFail($p->unit_id);

            if ($p->product_id) {
                $product = Product::query()->find($p->product_id);
                $unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
            } else {
                $product = Product::query()->find($p->tmp_product_id);
                $unit_coefficient = TmpProduct::getUnitCoefficient($p->tmp_product_id, $p->unit_id);
            }
            $p->unit_coefficient = $unit_coefficient;

            $product_attributes = $product->attribute_product;
            $p->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;

            $p->product_name = $product->name;
            $p->model_name = $product->model->name;
            $p->model_id = $product->model_id;
            $p->extend_attributes = $product->product_attributes;
            $p->standard_accessories = $product->standard_accessories;
            $p->unit_name = $unit->name;
            $p->avatar = $product->avatar;
            $p->code = $product->code;
            $p->brand_id = $product->brand_id;
            $p->brand_name = $product->brand->name;
            $p->origin_id = $product->origin_id;
            $p->origin_name = $product->origin->name;
            $p->guarantee = $product->guarantee;
            $p->guarantee_type = $product->guarantee_type;
            $p->save();
        }
    }

    /**
     * @param $id
     * @return array
     */
    public function getDataForEdit($id)
    {
        $quotation = FirmQuotation::query()->where('id', $id)
            ->with([
                'tabs' => function($q) {
                    $q->with([
                        'products' => function($q) {
                            $q->with([
                                'real_product' => function($query) {
                                    $query->with(['brand', 'origin', 'group', 'model']);
                                },
                                'tmp_product' => function($query) {
                                    $query->with(['brand', 'origin', 'group', 'model']);
                                },
                            ]);
                        }
                    ]);
                },
                'costs',
                'revenue_costs',
                'customer' => function($q) {
                    $q->with([
                        'delivery_places' => function($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                },
                'contact',
                'approver' => withInfo(),
                'delivery_place_root',
                'combo_categories' => function ($qc) {
                    $qc->with([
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
                        }
                    ]);
                }
            ])
            ->first();

        for ($i = 0; $i < count($quotation->combo_categories); $i++) {
            $combo_campaigns = [];
            $gifts = [];
            for($j = 0; $j < count($quotation->combo_categories[$i]->combo_campaigns); $j++) {
                $c = $quotation->combo_categories[$i]->combo_campaigns[$j];
                $tmp = ComboCampaign::getDataForUse($c->combo_campaign_id);
                $tmp->calculated_combo = $c->calculated_combo;
                $tmp->setted_products = $c->products;
                if($c->type == '2') {
                    $tmp->group_ids = ComboCampaignGroup::where('parent_id', $c->combo_campaign_id)->pluck('combo_campaign_id')->toArray();
                    $tmp->group_texts = implode(', ', ComboCampaign::whereIn('id', $tmp->group_ids)->pluck('code')->toArray());
                    array_push($gifts, $tmp);
                } else {
                    array_push($combo_campaigns, $tmp);
                }
            }
            $quotation->combo_categories[$i]->combo_campaign_news = $combo_campaigns;
            $quotation->combo_categories[$i]->gifts = $gifts;
        }
        if ($quotation->approver && $quotation->approver->info) $quotation->approver->fullname = $quotation->approver->info->fullname;
        $quotation->customer->address = $quotation->customer_address;
        $result = $quotation->toArray();
        for ($i = 0; $i < count($result['combo_categories']); $i++) {
            $result['combo_categories'][$i]['combo_campaigns'] = $result['combo_categories'][$i]['combo_campaign_news'];
        }
        $tmp_products = [];
        $tmp_ids = [];
        foreach ($quotation->tabs as $index => $tab) {
            $products = [];
            foreach($tab->products as $product) {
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
        $result['customer_demands'] = json_decode($quotation->customer_demand_ids);
        return $result;
    }

    /**
     * @param $id
     * @return array
     */
    public function getDataForShow($id)
    {
        $quotation = FirmQuotation::query()->where('id', $id)
            ->with([
                'tabs' => function($q) {
                    $q->with([
                        'products' => function($q) {
                            $q->with([
                                'real_product' => function($query) {
                                    $query->with(['brand', 'origin', 'group', 'model']);
                                },
                                'tmp_product' => function($query) {
                                    $query->with(['brand', 'origin', 'group', 'model']);
                                }
                            ]);
                        }
                    ]);
                },
                'costs',
                'revenue_costs',
                'customer' => function($q) {
                    $q->with([
                        'delivery_places' => function($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                },
                'contact',
                'approver' => withInfo(),
                'combo_categories' => function ($qc) {
                    $qc->with([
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
                        }
                    ]);
                }
            ])
            ->first();
        for ($i = 0; $i < count($quotation->combo_categories); $i++) {
            $combo_campaigns = [];
            $gifts = [];
            for($j = 0; $j < count($quotation->combo_categories[$i]->combo_campaigns); $j++) {
                $c = $quotation->combo_categories[$i]->combo_campaigns[$j];
                $tmp = ComboCampaign::getDataForUse($c->combo_campaign_id);
                $tmp->calculated_combo = $c->calculated_combo;
                $tmp->setted_products = $c->products;
                if($c->type == '2') {
                    $tmp->group_ids = ComboCampaignGroup::where('parent_id', $c->combo_campaign_id)->pluck('combo_campaign_id')->toArray();
                    $tmp->group_texts = implode(', ', ComboCampaign::whereIn('id', $tmp->group_ids)->pluck('code')->toArray());
                    array_push($gifts, $tmp);
                } else {
                    array_push($combo_campaigns, $tmp);
                }
            }
            $quotation->combo_categories[$i]->combo_campaign_news = $combo_campaigns;
            $quotation->combo_categories[$i]->gifts = $gifts;
        }
        if ($quotation->approver && $quotation->approver->info) $quotation->approver->fullname = $quotation->approver->info->fullname;
        $quotation->customer->address = $quotation->customer_address;
        $result = $quotation->toArray();
        for ($i = 0; $i < count($result['combo_categories']); $i++) {
            $result['combo_categories'][$i]['combo_campaigns'] = $result['combo_categories'][$i]['combo_campaign_news'];
        }
        $tmp_products = [];
        $tmp_ids = [];
        foreach ($quotation->tabs as $index => $tab) {
            $products = [];
            foreach($tab->products as $product) {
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
        $result['customer_demands'] = json_decode($quotation->customer_demand_ids);

        return $result;
    }

    /**
     * @param $id
     * @param $price_type
     * @return array
     */
    public static function getDataForContract($id, $price_type) {
        $object = FirmQuotation::query()->where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'customer' => function($q) {
                    $q->with([
                        'deputies' => function($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        },
                        'customer_vehicle_manufacts'
                    ])
                    ->with([
                        'parent' => function($q1) {
                            $q1->with(['deputies' => function($q2) {
                                $q2->select(['name', 'role', 'id', 'customer_id']);
                            }]);
                        }
                    ]);
                },
                'tabs' => function($q) use($price_type) {
                    $q->select(['*', 'id as firm_quotation_tab_id'])
                        ->with([
                        'products' =>function($q) use($price_type) {
                            $q->select([
                                'firm_quotation_tab_products.*',
                                'firm_quotation_tab_products.product_attributes as attribute_products',
                                'firm_quotation_tab_products.id as firm_quotation_tab_product_id',
                                'pp.sale_max_percent'
                            ])
                                ->leftJoin('product_units as pu', function ($join) {
                                    $join->on('firm_quotation_tab_products.product_id', '=', 'pu.product_id')
                                    ->on('firm_quotation_tab_products.unit_id', '=', 'pu.unit_id');
                                })
                                ->leftJoin('product_unit_prices as pp', function ($join) use ($price_type) {
                                    $join->on('pp.product_unit_id', '=', 'pu.id')->where('pp.price_type_id', $price_type);
                                });
                        }
                    ]);
                },
                'groups' => function($q) {
                    $q->select(['*', 'id as firm_quotation_group_id'])
                        ->with([
                        'products' =>function($q) {
                            $q->select(['*', 'product_attributes as attribute_products', 'id as firm_quotation_group_product_id']);
                        }
                    ]);
                },
                'costs' => function($q) {
                    $q->select(['*', 'id as firm_quotation_cost_id']);
                },
                'revenue_costs' => function($q) {
                    $q->select(['*', 'id as firm_quotation_cost_id']);
                },
                'contact',
                'combo_categories' => function ($qc) {
                    $qc->with([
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
                        }
                    ]);
                }
            ])
            ->first();

        for ($i = 0; $i < count($object->combo_categories); $i++) {
            $combo_campaigns = [];
            $gifts = [];
            for($j = 0; $j < count($object->combo_categories[$i]->combo_campaigns); $j++) {
                $c = $object->combo_categories[$i]->combo_campaigns[$j];
                $tmp = ComboCampaign::getDataForUse($c->combo_campaign_id);
                $tmp->calculated_combo = $c->calculated_combo;
                $tmp->setted_products = $c->products;
                if($c->type == '2') {
                    $tmp->group_ids = ComboCampaignGroup::where('parent_id', $c->combo_campaign_id)->pluck('combo_campaign_id')->toArray();
                    $tmp->group_texts = implode(', ', ComboCampaign::whereIn('id', $tmp->group_ids)->pluck('code')->toArray());
                    array_push($gifts, $tmp);
                } else {
                    array_push($combo_campaigns, $tmp);
                }
            }
            $object->combo_categories[$i]->combo_campaign_news = $combo_campaigns;
            $object->combo_categories[$i]->gifts = $gifts;
        }
        if ($object->approver && $object->approver->info) $object->approver->fullname = $object->approver->info->fullname;
        $object->customer->address = $object->customer_address;
        $result = $object->toArray();
        for ($i = 0; $i < count($result['combo_categories']); $i++) {
            $result['combo_categories'][$i]['combo_campaigns'] = $result['combo_categories'][$i]['combo_campaign_news'];
        }

        if ($result['customer']['customer_type'] == 2 && !$result['customer']['tax_code'] && $result['customer']['parent']) {
            $result['customer'] = $result['customer']['parent'];
        }
        return $result;
    }

    public function marketDivisionContract($firmQuotation) {
        $provinceId = object_get($firmQuotation, 'delivery_place_root.province_id');
        if (!$provinceId) {
            $provincePositions = [];
            $provinces = Province::getForSelect();
            $address = object_get($firmQuotation, 'delivery_place');
            // Tách chuỗi thành mảng dựa trên dấu phẩy
            $addressParts = explode(',', $address);
            // Xóa các khoảng trắng dư thừa
            $addressParts = array_map('trim', $addressParts);
            // Lấy tên tỉnh (phần tử ngay trước "Việt Nam")
            $p = $addressParts[count($addressParts) - 2];
            // $address = strtolower($address);
            foreach ($provinces as $province) {
                // Chuyển tên tỉnh thành chữ thường và loại bỏ khoảng trắng
                $provinceName = $province->name;
                // Tìm kiếm vị trí của tỉnh trong địa chỉ
                if (strpos($p, $provinceName) !== false) {
                    // Lưu vị trí của tỉnh để có thể so sánh
                    $provinceId = $province->id;

                }
            }
        }
        // Khách hãng
        $customerLabel = object_get($firmQuotation, 'customer.is_manufacturer');
        $customer_vehicle_manufacts = object_get($firmQuotation, 'customer.customer_vehicle_manufacts');
        // Kinh doanh chỉ được phép lập hợp đồng nếu địa chỉ giao hàng trên báo giá thuộc Tỉnh/TP được phân công
        $data = DivisionMarketEmployee::where('employee_id', auth()->user()->id)
            ->select(['division_market_employees.employee_id', 'division_market_employee_provinces.province_id', 'division_market_employee_provinces.in_charge', 'division_market_employee_province_vehicles.vehicle_manufact_id'])
            ->leftJoin('division_market_department_employees as dmde', function($join1) {
                $join1->on('dmde.id', '=', 'division_market_employees.parent_id');
            })
            ->join('division_market_employee_provinces', 'division_market_employee_provinces.parent_id', '=', 'division_market_employees.id')
            ->leftjoin('division_market_employee_province_vehicles', 'division_market_employee_province_vehicles.parent_id', '=', 'division_market_employee_provinces.id')
            ->where('division_market_employee_provinces.province_id', $provinceId)
            ->where('dmde.status', 2)
            ->get();
        if ($data->count() < 1) {
            return false;
        }
        $customer_vehicle_manufact_ids = [];
        if ($customer_vehicle_manufacts) {
            $customer_vehicle_manufact_ids = $customer_vehicle_manufacts->pluck('id')->toArray();
        }
        if (!$customerLabel) {
            return true;
        }
        $isVehicle = false;
        foreach ($data as $d) {
            if (!$d->in_charge) {
                if (in_array($d->vehicle_manufact_id, $customer_vehicle_manufact_ids)) {
                    $isVehicle = true;
                }
            } else {
                $isVehicle = true;
            }
        }

        return $isVehicle;

    }

    public function marketDivisionCustomerContract($config, $firmQuotation) {
        // Khách hàng
        $customerGroup = object_get($firmQuotation, 'customer.customer_groups');
        $customer_groups = $config->customer_groups;
        if (!$config) {
            return false;
        }
        $customer_groups_ary = explode(',', $customer_groups);
        $is_flag = false;
        foreach (($customerGroup ?? []) as $item) {
            if (in_array($item->id, $customer_groups_ary)) {
                $is_flag = true;
                break;
            }
        }
        return $is_flag;

    }
}
