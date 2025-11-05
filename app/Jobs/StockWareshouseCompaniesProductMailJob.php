<?php

namespace App\Jobs;

use App\ExcelExports\StockWareshouseCompaniesProductExcel;
use App\Mail\StockWareshouseCompaniesProductMail;
use App\Mail\StockWareshouseProductMail;
use App\Model\Common\Company;
use App\Model\Warehouse\AccountingWarehouse;
use App\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class StockWareshouseCompaniesProductMailJob implements ShouldQueue
{
    public $timeout = 60000;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $filter;
    protected $userIsBoss;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $userIsBoss)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->filter = $request->all();
        $this->userIsBoss = $userIsBoss;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $request = $this->request;
        $companies = Company::find($request->user_company_id);
        $promo_warehouse_ids = $companies->promo_warehouse_ids;
        $acc_com_warehouses = AccountingWarehouse::whereIn('warehouse_id', $request->filter['warehouses'])->where('company_id', $request->user_company_id)->pluck('id', 'name')->toArray();
        foreach ($promo_warehouse_ids as $k => $w) {
            if (!in_array($w, $acc_com_warehouses)) {
                unset($promo_warehouse_ids[$k]);
            }
        }
        $results = Product::stockCompaniesSearchData($request, $promo_warehouse_ids, $acc_com_warehouses);
        $filter = $this->filter;
        $data = $results->get();
        $summary = collect($results->get()->toArray());
        $summary_ary = [];
        $summary_ary['sum_stock_total'] = $summary->sum('warehouse_stock_total');
        $summary_ary['sum_stock_total_km'] = $summary->sum('warehouse_km_stock_total');
        $summary_ary['sum_stock_hold'] = $summary->sum('warehouse_hold_total');
        $summary_ary['sum_total_prepick'] = $summary->sum('total_prepick');
        $summary_ary['sum_wer_total'] = $summary->sum('wer_total') ?? 0;
        $summary_ary['sum_wer_km_total'] = $summary->sum('wer_km_total') ?? 0;
        $summary_ary['sum_wer_sale_total'] = $summary_ary['sum_wer_total'] - $summary_ary['sum_wer_km_total'];
        $summary_ary['summary_stock_sale'] = $summary->sum('stock_can_sale') ?? 0;
        $summary_ary['summary_stock_km_export'] = $summary->sum('stock_can_export') ?? 0;
        foreach($request->filter['warehouses'] ?? [] as $acc) {
            $summary_ary['sum_warehouse_' . $acc] = $summary->sum('warehouse_' . $acc) ?? 0;
            $summary_ary['sum_warehouse_km_' . $acc] = $summary->sum('warehouse_km_' . $acc) ?? 0;
            $summary_ary['sum_hold_detail_' . $acc] = $summary->sum('hold_detail_' . $acc) ?? 0;
            $summary_ary['sum_wer_sale_' . $acc] = $summary->sum('wer_sale_' . $acc) ?? 0;
            $summary_ary['sum_wer_km_' . $acc] = $summary->sum('wer_km_' . $acc) ?? 0;
        }
        $file = (new StockWareshouseCompaniesProductExcel)
            ->forData($data, $filter, $summary_ary, $this->user)
            ->download('bao_cao_tra_cuu_ton_kho_theo_cong_ty.xlsx')->getFile();

        Mail::to($this->user->email)->send(new StockWareshouseCompaniesProductMail($file));
    }
}
