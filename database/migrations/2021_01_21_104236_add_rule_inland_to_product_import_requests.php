<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRuleInlandToProductImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('rule_inland_product_arrived_notify_id')->nullable();
            $table->foreign('rule_inland_product_arrived_notify_id', 'pir_ripan')->references('id')->on('rule_inland_product_arrived_notifies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropForeign('pir_ripan');
            $table->dropColumn('rule_inland_product_arrived_notify_id');
        });
    }
}
