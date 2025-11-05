<?php

use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddFieldRootQuantityToFirmContractTabProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->decimal('root_quantity', 10)->after('guarantee_type')->default(0);
        });
        FirmContractTabProduct::query()
            ->update(['root_quantity' => DB::raw( 'quantity')]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->dropColumn('root_quantity');
        });
    }
}
