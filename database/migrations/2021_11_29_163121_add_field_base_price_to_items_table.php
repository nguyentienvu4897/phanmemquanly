<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldBasePriceToItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_quotation_items', function (Blueprint $table) {
            $table->decimal('cost_price',16)->nullable()->after('price');
        });

        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->decimal('cost_price',16)->nullable()->after('price');
        });

        Schema::table('service_export_request_items', function (Blueprint $table) {
            $table->decimal('cost_price',16)->nullable()->after('price');
        });

        Schema::table('service_accounting_request_items', function (Blueprint $table) {
            $table->decimal('cost_price', 16)->nullable()->after('price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_quotation_items', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });

        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });

        Schema::table('service_export_request_items', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });

        Schema::table('service_accounting_request_items', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });
    }
}
