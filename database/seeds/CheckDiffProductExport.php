<?php

use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class CheckDiffProductExport extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $logs = [];
        $product_exports = ProductExport::query()->where('type', 1)->where('created_at', '>=', '2022-01-01 00:00:00')->get();
        foreach ($product_exports as $product_export) {
            $product_export_request = $product_export->product_export_request;
            if ($product_export->sum_amount_after_extra_after_vat != $product_export_request->sum_amount_after_extra_after_vat) {
                $logs[] = $product_export->code;
            }
        }
        Log::info(implode(', ', $logs));
    }
}
