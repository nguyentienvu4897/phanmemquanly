<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\ProductExportDetail;

class FixExportPrice extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $change = [];
        DB::beginTransaction();
        try {
            $export_details = ProductExportDetail::orderBy('created_at', 'ASC')->get();
            foreach($export_details as $d) {
                $old = (string) round($d->export_price, 2);
                $d->calculateExportPrice();
                $new = (string) round($d->export_price, 2);
                if ($old != $new) array_push($change, $d);
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
        dd($change);
    }
}
