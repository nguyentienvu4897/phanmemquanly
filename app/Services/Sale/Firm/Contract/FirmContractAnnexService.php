<?php


namespace App\Services\Sale\Firm\Contract;

use App\Helpers\NotificationHelper;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ProductExportRequestTabProduct;
use App\Model\Warehouse\WarehouseExportRequestTabProduct;
use Illuminate\Support\Facades\DB;

class FirmContractAnnexService
{
    /**
     * @return array
     */
    public function prepareDataForCreate(): array
    {
        $templates = ReportTemplate::query()
            ->whereIn('id', ReportTemplate::getFirmContractTemplates())
            ->select(['id', 'template', 'name'])->get();
        $provinces = Province::query()->where('status', 1)->get();
        return [$templates, $provinces];
    }

    /**
     * @param $id
     * @return array
     */
    public function getDataForAnnex($id): array
    {
        $contract = FirmContract::query()
            ->where([
                'id' => $id
            ])
            ->with([
                'all_annexes' => function ($q) {
                    $q->select([
                        'id', 'code', 'total_after_vat', 'parent_contract_id', 'status', 'type',
                        'accounted_delivery_cost', 'delivery_cost', 'delivery_extra', 'delivery_decrease_annex',
                        'delivery_after_decrease_annex'
                    ]);
                },
                'customer' => function ($q) {
                    $q->select(['id', 'code', 'mobile']);
                },
                'signer.info',
                'signer.roles'
            ])
            ->first();
        $product_request_qty = ProductExportRequestTabProduct::from('product_export_request_tab_products as perd')
            ->select([
                DB::raw('SUM(perd.qty) as qty'),
                'per.firm_contract_id',
                'perd.firm_contract_tab_id',
                'perd.product_id'
            ])
            ->join('product_export_requests as per', 'perd.product_export_request_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.type', ExportModel::XUAT_BAN_HD_HANG)
            ->where('per.is_completed', false)
            ->whereIn('per.status', [7, 2])
            ->where(function ($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.need_export', true)
            ->where('per.firm_contract_id', $id)
            ->groupBy(['perd.product_id', 'perd.firm_contract_tab_id']);

        $warehouse_request_qty = WarehouseExportRequestTabProduct::from('warehouse_export_request_tab_products as werd')
            ->select([
                DB::raw('werd.qty as qty'),
                'wer.firm_contract_id',
                'werd.firm_contract_tab_id',
                'werd.product_id'
            ])
            ->join('warehouse_export_requests as wer', 'werd.warehouse_export_request_id', '=', 'wer.id')
            ->where('wer.type', ExportModel::XUAT_BAN_HD_HANG)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.need_export', true)
            ->where('wer.firm_contract_id', $id)
            ->groupBy(['werd.firm_contract_tab_id', 'werd.product_id']);
        $final_products = FirmContractTabProduct::query()->from('firm_contract_tab_products as fctp')
            ->select([
                'fctp.product_id', 'fctp.product_name', 'fctp.code', 'fctp.unit_name', 'fctp.price', 'fctp.price_extra', 'fctp.price_with_extra',
                'fctp.total_cost', 'fctp.root_quantity', 'fctp.allocated_price', 'firm_contract_tabs.name as group_name',
                'fctp.parent_id as root_firm_contract_tab_id', 'fctp.vat_percent',
                DB::raw('(fctp.quantity - (fctp.exported_qty + fctp.returned_qty) - (COALESCE(wr.qty, 0) + COALESCE(pr.qty, 0))) as contract_quantity')
            ])
            ->join('firm_contract_tabs', 'fctp.parent_id', '=', 'firm_contract_tabs.id')
            ->leftJoinSub($warehouse_request_qty, 'wr', function ($join) {
                $join->on('wr.firm_contract_tab_id', '=', 'fctp.parent_id')
                ->on('wr.product_id', '=', 'fctp.product_id');
            })
            ->leftJoinSub($product_request_qty, 'pr', function ($join) {
                $join->on('pr.firm_contract_tab_id', '=', 'fctp.parent_id')
                ->on('pr.product_id', '=', 'fctp.product_id');
            })
            ->where('fctp.firm_contract_id', $id)
            ->get()
            ->toArray();
        $contract->final_products = $final_products;

        $all_costs = FirmContractCost::query()
            ->where([
                'firm_contract_id' => $id,
                'is_decrease' => false,
                'exported' => false
            ])
            ->get()
            ->toArray();
        $costs = $revenue_costs = [];
        foreach ($all_costs as $cost) {
            $cost['value_after_vat'] = $cost['value_before_vat'] + $cost['vat_cost'];
            if (!$cost['revenue_calculation']) {
                $costs[] = $cost;
            } else {
                $revenue_costs[] = $cost;
            }
        }
        $contract->costs = array_values($costs);
        $contract->revenue_costs = array_values($revenue_costs);

        $delivery_before_vat = $contract->accounted_delivery_cost ? 0 : $contract->delivery_before_vat;
        $total_after_vat = $contract->total_after_vat;
        $all_annexes = $contract->all_annexes;
        foreach ($all_annexes as $a) {
            if ($a->status == FirmContract::CO_HIEU_LUC) {
                if ($a->type == FirmContract::PL_BO_SUNG || $a->type == FirmContract::HDDA_PLBS) {
                    $total_after_vat += $a->total_after_vat;
                    $delivery_before_vat += ($a->accounted_delivery_cost ? 0 : $a->delivery_before_vat);
                } else {
                    if($delivery_before_vat > 0) {
                        $total_after_vat -= $a->total_after_vat;
                        $delivery_before_vat -= $a->delivery_decrease_annex;
                    }
                }
            }
        }
        $contract->final_total_after_vat = $total_after_vat;
        $contract->contract_delivery_cost = $delivery_before_vat;
        return $contract->toArray();
    }

    /**
     * @param $data
     * @return FirmContract
     */
    public function store($data): FirmContract
    {
        $contract = new FirmContract();
        $data = $this->copyDataFromParentContract($data);
        return $this->saveFirmContractData($contract, $data);
    }

    /**
     * @param $contract
     * @param $data
     * @return FirmContract
     */
    public function update($contract, $data): FirmContract
    {
        return $this->saveFirmContractData($contract, $data);
    }

    /**
     * @param $data
     * @return mixed
     */
    private function copyDataFromParentContract($data)
    {
        $keys = [
            'signer_id',
            'signer_role_id',

            'price_type',
            'guarantee',
            'need_install',
            'has_invoice',

            'customer_id',
            'customer_name',
            'customer_type',
            'customer_address',
            'customer_mobile',
            'customer_fax',
            'customer_contact_name',
            'contact_address',
            'customer_contact_phone',

            'customer_deputy_id',
            'deputy_name',
            'deputy_role',

            'account_number',
            'account_name',
            'bank_name',
            'bank_branch',
            'bank_province_id',

            'identity_card_number',
            'identity_card_date',
            'identity_card_place',

            'company_account_id',
            'company_account_number',
            'company_account_name',
            'company_bank_name',
            'company_bank_branch'
        ];
        $parentContract = FirmContract::query()->select($keys)->find($data['parent_contract_id'])->toArray();
        return array_merge($data, $parentContract);
    }

    /**
     * @param $contract
     * @param $data
     * @return mixed
     */
    private function saveFirmContractData($contract, $data)
    {
        $contract->fill($data);
        $contract->total_extra = 0;
        $contract->total_cost = 0;
        $contract->save();
        $this->syncData($data, $contract);

        // tính tổng giá trị hợp đồng và lưu về hợp đồng gốc
        if ($contract->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::PL_GIAM
            || $contract->type == FirmContract::HDDA_PLBS || $contract->type == FirmContract::HDDA_PLG) {
            $parent_contract = $contract->parent_contract;
            if ($contract->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::HDDA_PLBS) {
                $contract->total_after_adjustment = $contract->total_before_adjustment + $contract->total_after_vat;
            } else {
                $contract->total_after_adjustment = $contract->total_before_adjustment - $contract->total_after_vat;
            }
            $parent_contract->payed_cost = $contract->total_after_adjustment;
            $parent_contract->save();
        }
        $contract->save();

        if ($contract->status == FirmContract::CHO_DUYET) {
            $user_info = auth()->user()->info;
            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('department_id', $contract->department_id)
                ->pluck('employee_id')
                ->toArray();
            if ($department_employee_ids) {
                if ($contract->type == FirmContract::DHNT_PLG) {
                    $content = "Bạn có một phụ lục giảm đơn hàng nguyên tắc cần duyệt từ " . $user_info->fullname;
                } else {
                    $content = "Bạn có một phụ lục giảm của hợp đồng hãng cần duyệt từ " . $user_info->fullname;
                }
                $url = route("firmContractAnnexes.show", $contract->id, false);
                foreach ($department_employee_ids as $department_employee_id) {
                    NotificationHelper::sendNotify($department_employee_id, $url, $content);
                }
            }
        }

        return $contract;
    }

    /**
     * @param $data
     * @param $contract
     * @return void
     */
    private function syncData($data, $contract)
    {
        $this->syncProducts($data['products'] ?? [], $contract);
        $costs = array_merge($data['costs'] ?? [], $data['revenue_costs'] ?? []);
        $this->syncCosts($costs, $contract);
    }

    /**
     * @param $products
     * @param $contract
     * @return void
     */
    private function syncProducts($products, $contract)
    {
        if (count($products)) {
            FirmContractTabProduct::query()->where('firm_contract_id', $contract->id)->delete();
            foreach ($products as $product) {
                $firm_contract_product = FirmContractTabProduct::query()
                    ->where([
                        'firm_contract_id' => $contract->parent_contract_id,
                        'parent_id' => $product['root_firm_contract_tab_id'],
                        'product_id' => $product['product_id']
                    ])
                    ->first();

                $p_attributes = $firm_contract_product->replicate();
                $p_attributes['parent_id'] = 0;
                $p_attributes['firm_contract_id'] = $contract->id;
                $p_attributes['quantity'] = $product['quantity'];
                $p_attributes['contract_quantity'] = $product['contract_quantity'];
                $p_attributes['root_firm_contract_tab_id'] = $product['root_firm_contract_tab_id'];
                $p_attributes['group_name'] = $product['group_name'];
                $p_attributes['total_cost'] = $product['quantity'] * $p_attributes['price'];
                $new_firm_contract_product = new FirmContractTabProduct();
                $new_firm_contract_product->fill($p_attributes->toArray());
                $new_firm_contract_product->root_quantity = $firm_contract_product->quantity;
                $new_firm_contract_product->save();
            }
        }
    }

    /**
     * @param $costs
     * @param $contract
     * @return void
     */
    public function syncCosts($costs, $contract)
    {
        FirmContractCost::query()->where('firm_contract_id', $contract->id)->delete();
        foreach ($costs as $cost) {
            $f_costs = FirmContractCost::query()
                ->where([
                    'firm_contract_id' => $contract->parent_contract_id,
                    'cost_id' => $cost['cost_id'],
                    'exported' => false
                ])->get();
            $c_attributes = $f_costs[0]->replicate();
            $c_attributes['price'] = 0;
            $c_attributes['value_extra'] = 0;
            $c_attributes['value_discount'] = 0;
            $c_attributes['vat_cost'] = 0;
            foreach ($f_costs as $c) {
                $c_attributes['price'] += $c->price;
                $c_attributes['value_extra'] += $c->value_extra;
                $c_attributes['value_discount'] += $c->value_discount;
                $c_attributes['vat_cost'] += $c->vat_cost;
            }
            $c_attributes['value_before_vat'] = $c_attributes['price'] + $c_attributes['value_extra'] - $c_attributes['value_discount'];
            $c_attributes['value_after_vat'] = $c_attributes['value_before_vat'] + $c_attributes['vat_cost'] ;
            $c_attributes['firm_contract_id'] = $contract->id;
            $firm_contract_cost = new FirmContractCost();
            $firm_contract_cost->fill($c_attributes->toArray());
            $firm_contract_cost->save();
        }
    }

    /**
     * @param $id
     * @return array
     */
    public function getDataForShow($id): array
    {
        $contract = FirmContract::query()
            ->where('id', $id)
            ->with([
                'parent_contract',
                'products' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'costs',
                'revenue_costs',
                'payments',
                'customer' => function ($q) {
                    $q->select(['id', 'code', 'mobile']);
                },
                'signer.info',
                'signer.roles'
            ])
            ->first();

        return $contract->toArray();
    }

    /**
     * @param $id
     * @param $parent_contract
     * @return array
     */
    public function getDataForEdit($id, $parent_contract): array
    {
        $contract = FirmContract::query()
            ->where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->select(['*', 'product_attributes as attribute_products']);
                },
                'costs',
                'revenue_costs',
                'payments',
                'customer' => function ($q) {
                    $q->with([
                        'deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        }
                    ]);
                },
                'signer' => function ($q) {
                    $q->with([
                        'info' => function ($query) {
                            $query->select(['fullname', 'id']);
                        },
                        'roles' => function ($query) {
                            $query->select(['id', 'display_name'])->where('company_id',
                                auth()->user()->info->company_id);
                        }
                    ]);
                },
            ])
            ->first();
        $contract = $contract->toArray();
        // nếu plg bị từ chối và chỉnh sửa lại thì cập nhật lại số lượng hh, dịch vụ chi phí
        if ($contract['status'] == FirmContract::TU_CHOI) {
            if (count($contract['products'])) {
                $products = [];
                $contract_products = $contract['products'];
                $final_products = collect($parent_contract['final_products']);
                foreach ($contract_products as $product) {
                    $p = $final_products->first(function ($p_) use ($product) {
                        return $p_['product_id'] == $product['product_id'] && $p_['root_firm_contract_tab_id'] == $product['root_firm_contract_tab_id'];
                    });

                    if($p) {
                        $product['contract_quantity'] = $p['contract_quantity'];
                        $product['quantity'] = min($product['quantity'], $product['contract_quantity']);
                        $products[] = $product;
                    }

                }
                $contract['products'] = $products;
            }

            if (count($contract['costs'])) {
                $costs = [];
                $contract_costs = $contract['costs'];
                $parent_contract_costs = collect($parent_contract['costs']);
                foreach ($contract_costs as $cost) {
                    $c = $parent_contract_costs->first(function ($c) use ($cost) {
                        return $c['cost_id'] == $cost['cost_id'];
                    });
                    if ($c) {
                        $costs[] = $cost;
                    }
                }
                $contract['costs'] = $costs;
            }

            if (count($contract['revenue_costs'])) {
                $revenue_costs = [];
                $contract_revenue_costs = $contract['revenue_costs'];
                $parent_contract_revenue_costs = collect($parent_contract['revenue_costs']);
                foreach ($contract_revenue_costs as $cost) {
                    $c = $parent_contract_revenue_costs->first(function ($c) use ($cost) {
                        return $c['cost_id'] == $cost['cost_id'];
                    });
                    if ($c) {
                        $revenue_costs[] = $cost;
                    }
                }
                $contract['revenue_costs'] = $revenue_costs;
            }
        }
        return $contract;
    }

    /**
     * @param $firm_contract_id
     * @param array $products
     * @param array $costs
     * @return array
     */
    public function validateProductsAndCosts($firm_contract_id, array $products = [], array $costs = []): array
    {
        $status = true;
        $message = null;
        if (count($products)) {
            foreach ($products as $p) {
                $contract_product = FirmContractTabProduct::query()
                    ->where([
                        'firm_contract_id' => $firm_contract_id,
                        'parent_id' => $p['root_firm_contract_tab_id'],
                        'product_id' => $p['product_id']
                    ])
                    ->first();

                if (!$contract_product) {
                    $status = false;
                    $message = "Có hàng hóa không hợp lệ";
                    break;
                } elseif ($contract_product->quantity < $p['quantity']) {
                    $status = false;
                    $message = "Hàng " . $contract_product->product_name . " không đủ số lượng";
                    break;
                }
            }
        }

        if (count($costs)) {
            foreach($costs as $c) {
                $contract_cost = FirmContractCost::query()
                    ->where([
                        'firm_contract_id' => $firm_contract_id,
                        'cost_id' => $c['cost_id'],
                        'exported' => false
                    ])
                    ->first();
                if (!$contract_cost) {
                    $status = false;
                    $message = "Có dịch vụ, chi phí không hợp lệ";
                    break;
                }
            }
        }
        return [$status, $message];
    }

    /**
     * @param $contract
     * @return void
     */
    public function approve($contract)
    {
        // update products
        $products = $contract->products;
        foreach ($products as $product) {
            $firm_contract_products = FirmContractTabProduct::query()
                ->where([
                    'firm_contract_id' => $contract->parent_contract_id,
                    'parent_id' => $product['root_firm_contract_tab_id'],
                    'product_id' => $product['product_id']
                ])
                ->get();
            $quantity = $product['quantity'];
            foreach ($firm_contract_products as $firm_contract_product) {
                if ($quantity <= 0) {
                    break;
                }
                if ($quantity >= $firm_contract_product->quantity) {
                    $quantity -= $firm_contract_product->quantity;
                    $firm_contract_product->quantity = 0;
                } else {
                    $firm_contract_product->quantity -= $quantity;
                    $quantity = 0;
                }
                $firm_contract_product->quantity = max($firm_contract_product->quantity, 0);
                $firm_contract_product->save();
            }
        }

        // update costs
        $cost_ids = $contract->all_costs->pluck('cost_id')->toArray();
        FirmContractCost::query()
            ->where([
                'firm_contract_id' => $contract->parent_contract_id,
                'exported' => false
            ])
            ->whereIn('cost_id', $cost_ids)
            ->update(['is_decrease' => true]);

        // update delivery
        if ($contract->delivery_decrease_annex) {
            $delivery_decrease_annex = $contract->delivery_decrease_annex;
            $parent_contract = $contract->parent_contract;
            $this->updateDeliveryDecreaseAnnex($parent_contract, $delivery_decrease_annex);
        }
    }

    /**
     * @param $contract
     * @param $delivery_decrease_annex
     * @return void
     */
    private function updateDeliveryDecreaseAnnex($contract, $delivery_decrease_annex)
    {
        $delivery_cost = floatval($contract->delivery_decrease_annex) ? $contract->delivery_after_decrease_annex : $contract->delivery_before_vat;
        if ($delivery_decrease_annex >= $delivery_cost) {
            $contract->delivery_decrease_annex = $contract->delivery_before_vat;
            $contract->delivery_after_decrease_annex = 0;
        } else {
            $contract->delivery_decrease_annex += $delivery_decrease_annex;
            $contract->delivery_after_decrease_annex = $delivery_cost - $delivery_decrease_annex;
        }
        $contract->save();
    }
}
