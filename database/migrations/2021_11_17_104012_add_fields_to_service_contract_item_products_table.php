<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToServiceContractItemProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_item_products', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable()->change();
            $table->decimal('value_discount', 16)->default(0)->after('price');
            $table->decimal('value_extra', 16)->default(0)->after('value_discount');
            $table->decimal('allocated_price', 16)->default(0)->after('total_price');
            $table->dropColumn('extra_cost');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contract_item_products', function (Blueprint $table) {
            $table->dropColumn('value_discount');
            $table->dropColumn('value_extra');
            $table->dropColumn('allocated_price');
            $table->decimal('extra_cost', 16)->default(0)->after('price');
        });
    }
}
