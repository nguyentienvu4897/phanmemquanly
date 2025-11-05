<?php

use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Database\Seeder;

class UpdateHasInvoicePrincipleOrderToFirmContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $objects = FirmContract::where('type', FirmContract::DON_HANG_NGUYEN_TAC)->get();
        foreach ($objects as $key => $obj) {
            if ($obj->has_invoice == null) {
                $obj->has_invoice = 1;
                $obj->save();
            }
        }
    }
}
