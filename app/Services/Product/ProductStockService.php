<?php
namespace App\Services\Product;

use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\Warehouse;
use App\Product;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Log;

class ProductStockService {
    public function getStockQty(Request $request, $user = null) {
        $data = [];
        $user = auth()->user();
        $employee_id = $request->employee_id ?? $user->id;

        if ($request->warehouse_group_id) {
            $warehouse_ids = Warehouse::where('warehouse_group_id', $request->warehouse_group_id)->pluck('id')->toArray();
        } else if ($request->get_by_company) {
            $warehouse_ids = Warehouse::getByCompany()->pluck('id')->toArray();
        } else if ($request->warehouses) {
            $warehouse_ids = $request->warehouses;
        } else if ($request->warehouse_id) {
            $warehouse_ids = $request->warehouse_id ? [$request->warehouse_id] : [];
        } else if ($request->company_id) {
            $warehouse_ids = Warehouse::getByCompany(null, $request->company_id)->pluck('id')->toArray();
        } else {
            $warehouse_ids = [];
        }

        $accounting_warehouse_ids = AccountingWarehouse::query()
            ->whereIn('warehouse_id', $warehouse_ids);
        if (!$request->get_by_company && !$request->company_id) {
            $accounting_warehouse_ids->where('company_id', $user->info->company_id);
        }

        // if(! $request->company_id && ! $request->warehouse_id) {
        //     $infoEmployee = auth()->user()->info;

        //     $accounting_warehouse_ids = $accounting_warehouse_ids
        //         ->where('company_id', $infoEmployee->company_id);
        // }

        if ($request->is_export_direct) {

            $company_id = $request->company_id ? $request->company_id : $user->info->company_id;

            $accounting_warehouse_ids = AccountingWarehouse::query()
            ->where('company_id', $company_id)
            ->where('is_import_export_direct', 1);
        }

        $accounting_warehouse_ids = $accounting_warehouse_ids->pluck('id')->toArray();

        if ($request->accounting_warehouse_id) {
            $accounting_warehouse_ids = [$request->accounting_warehouse_id];
        }

        if ($request->is_export_direct && count($accounting_warehouse_ids) == 0) {
            return [];
        }

        if ($request->products) {
            foreach($request->products as $p) {

                if (isset($p['product_id'])) {
                    $unit_id = isset($p['unit_id']) ? $p['unit_id'] : null;
                    $firm_contract = FirmContract::query()->where('id', $request->firm_contract_id)->first();
                    if ($firm_contract && $firm_contract->is_zt) {
                        $product = Product::getStockByContract($p['product_id'], $accounting_warehouse_ids, $unit_id, $employee_id, $request->firm_contract_id);
                    } else {
                        $params = [
                            'unit_id' => $unit_id,
                            'employee_id' => $employee_id,
                            'customer_id' => $request->customer_id,
                            'get_by_company' => !!$request->get_by_company,
                            'company_id' => $request->company_id
                        ];
                        $product = Product::getAccountingStockDetail($p['product_id'], $accounting_warehouse_ids, $params);

                    }

                    if ($request->is_export_direct && isset($product['in_stock'])) {
                        $product['in_stock'] = min($product['in_warehouse'], $product['import_direct']);
                    }
                    array_push($data, $product);
                } else {
                    array_push($data, null);
                }
            }
        }

        return $data;
    }
}
