<?php

use Illuminate\Database\Seeder;

class GetListProductImportDirectDetailHaveNotEmployee extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Nhập cho Hà nội
        $acc_stocks = DB::table('accounting_stocks as acc')
        ->join('accounting_stock_logs as acc_logs', 'acc.id', '=', 'acc_logs.accounting_stock_id')
        ->join('accounting_warehouses', function($join) {
            $join->on('accounting_warehouses.id', '=', 'acc.accounting_warehouse_id')
            ->where('accounting_warehouses.is_import_export_direct', '=', 1)
             ->where('accounting_warehouses.company_id', '=', 1); // Công ty hà nội
        })
        ->join('products', 'products.id', '=', 'acc.product_id')
        ->select(['acc.product_id as product_id', 'products.code as product_code', 'products.name as product_name', DB::raw('SUM(acc_logs.change) as qty')])
        ->groupBy(['acc.product_id', 'acc_logs.company_id'])
        ->where('qty', '>', 0)->get();

        $products = [];
        foreach ($acc_stocks as $acc_stock) {
            $product_imports = DB::table('product_import_direct_details')
            ->where('company_id', 1)
            ->where('product_id', $acc_stock->product_id)
            ->select(['product_id', DB::raw('SUM(qty) as qty')])
            ->groupBy(['product_id'])
            ->first();

            if ($product_imports) {
                if ($acc_stock->qty > $product_imports->qty) {
                    $products[] = $acc_stock;
                }
            } else {
                $products[] = $acc_stock;
            }
        }

        dd($products);
    }
}
