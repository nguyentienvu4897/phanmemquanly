<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableServiceContractItemV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->dropForeign('service_contract_items_quotation_item_id_foreign');
        });
        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->bigInteger('quotation_item_id')->nullable()->change();
            $table->decimal('root_qty', 10, 2);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->bigInteger('quotation_item_id')->change();
            $table->dropColumn('root_qty');
        });
    }
}
