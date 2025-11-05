<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldServiceContractIdToBorrowSellRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->dropForeign(['contract_id']);
            $table->renameColumn('contract_id', 'contractable_id');
            $table->string('contractable_type')->after('contract_id');
        });
        \App\Model\Warehouse\BorrowSellRequest::query()->update(['contractable_type' => \App\Contract::class]);

        Schema::table('borrow_sell_request_products', function (Blueprint $table) {
            $table->dropForeign(['contract_product_id']);
            $table->renameColumn('contract_product_id', 'objectable_id');
            $table->string('objectable_type')->after('contract_product_id');
        });
        \App\Model\Warehouse\BorrowSellRequestProduct::query()->update(['objectable_type' => \App\Model\Sale\ContractProduct::class]);

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->dropForeign(['contract_id']);
            $table->renameColumn('contract_id', 'contractable_id');
            $table->string('contractable_type')->after('contract_id');
        });
        \App\Model\Warehouse\BorrowSell::query()->update(['contractable_type' => \App\Contract::class]);

        Schema::table('borrow_sell_products', function (Blueprint $table) {
            $table->dropForeign(['contract_product_id']);
            $table->renameColumn('contract_product_id', 'objectable_id');
            $table->string('objectable_type')->after('contract_product_id');
        });
        \App\Model\Warehouse\BorrowSellProduct::query()->update(['objectable_type' => \App\Model\Sale\ContractProduct::class]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->renameColumn('contractable_id', 'contract_id');
            $table->dropColumn('contractable_type');
        });

        Schema::table('borrow_sell_request_products', function (Blueprint $table) {
            $table->renameColumn('objectable_id', 'contract_product_id');
            $table->dropColumn('objectable_type');
        });

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->renameColumn('contractable_id', 'contract_id');
            $table->dropColumn('contractable_type');
        });

        Schema::table('borrow_sell_products', function (Blueprint $table) {
            $table->renameColumn('objectable_id', 'contract_product_id');
            $table->dropColumn('objectable_type');
        });
    }
}
