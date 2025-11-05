<?php

use App\Model\Warehouse\AccountingStock;
use App\Model\Warehouse\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CheckStock extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $query = AccountingStock::fromSub(function ($q) {
            $q->from('accounting_stocks as as')
            ->select([
                DB::raw('SUM(as.qty) as in_stock'),
                'aw.company_id as company_id',
                'as.product_id as product_id',
            ])
            ->whereNotNull('as.stock_id')
            ->leftJoin('accounting_warehouses as aw', 'aw.id', '=', 'as.accounting_warehouse_id')
            ->groupBy('as.product_id', 'aw.company_id');
        }, 'sub')


        ->leftJoinSub(function ($q) {
            $q->from('prepick_details as pd')
            ->select([
                'pd.product_id',
                'pd.company_id',
                DB::raw('SUM(pd.qty) as qty')
            ])
            ->groupBy('pd.product_id', 'pd.company_id');
        }, 'pd_sub', function ($join) {
            $join->on('pd_sub.product_id', '=', 'sub.product_id')->on('pd_sub.company_id', '=', 'sub.company_id');
        })
        ->leftJoinSub(function ($q) {
            $q->from('hold_details as hd')
            ->select([
                'hd.product_id',
                'hd.company_id',
                DB::raw('SUM(hd.qty) as qty')
            ])
            ->groupBy('hd.product_id', 'hd.company_id');
        }, 'hd_sub', function ($join) {
            $join->on('hd_sub.product_id', '=', 'sub.product_id')->on('hd_sub.company_id', '=', 'sub.company_id');
        });
        $data = $query->select([
            'sub.in_stock',
            DB::raw('COALESCE(pd_sub.qty, 0) as prepick_qty'),
            DB::raw('COALESCE(hd_sub.qty, 0) as hold_qty'),
            'sub.product_id',
            'sub.company_id'
        ])
        ->whereRaw('sub.in_stock < (COALESCE(pd_sub.qty, 0) + COALESCE(hd_sub.qty, 0))')
        ->get()->toArray();
        dd($data);
    }
}
