<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Order\BuyContract2ProductDiscrepancy;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InventoryDiscrepancyHandlingImportProductPlan extends Model
{
    public function inventory_discrepancy_handling_import_product () {
        return $this->belongsTo(InventoryDiscrepancyHandlingImportProduct::class, 'inventory_discrepancy_handling_import_product_id', 'id');
    }

    public function getContractingQty ($ignore_contract_id = null) {
        $query = BuyContract2ProductDiscrepancy::query()->from('buy_contract2_discrepancies as bc2d')
        ->select(['bc2d.*' ,DB::raw('SUM(bc2d.qty) as qty')])
        ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bc2d.buy_contract2_id')
        ->where('bc2.status', 3)
        ->where('bc2d.idhipp_id', $this->id);

        if ($ignore_contract_id) {
            $query->where('bc2.id', '!=', $ignore_contract_id);
        }
        
        $qty = $query->value('qty');

        return $qty ?? 0;
    }
}
