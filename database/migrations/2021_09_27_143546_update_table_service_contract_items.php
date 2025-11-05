<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableServiceContractItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->integer('product_id')->nullable();
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->integer('service_level_id')->nullable();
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
            $table->dropColumn('product_id');
            $table->dropColumn('product_name');
            $table->dropColumn('product_code');
            $table->dropColumn('service_level_id');
        });
    }
}
