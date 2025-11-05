<?php

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Illuminate\Database\Seeder;

class UpdateDataAccounting extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // AccountDetail::query()->where('contractable_type', Contract::class)
        // ->update(['contractable_type' => WrServiceContract::class]);

        $acs = AccountDetail::query()->from('account_details as ac')
        ->select(['ac.*', 'wr.parent_id as parent_id', 'wr1.code as parent_code'])
        ->where('ac.contractable_type', WrServiceContract::class)
        ->whereIn('ac.invoiceable_type', [ProductImport::class, ProductExport::class, BorrowSell::class, WrAccountingService::class])
        ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'ac.contractable_id')
        ->leftJoin('wr_service_contracts as wr1', 'wr1.id', '=', 'wr.parent_id')
        ->where('wr.type', WrServiceContract::PL_BO_SUNG)->get();
        foreach ($acs as $ac) {
            $ac->contractable_id = $ac->parent_id;
            $ac->contractable_code = $ac->parent_code;
            $ac->save();
        }
    }
}
