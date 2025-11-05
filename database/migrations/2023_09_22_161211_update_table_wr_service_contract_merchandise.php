<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractMerchandise extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE wr_service_contract_merchandises MODIFY COLUMN allocated_price DOUBLE(16, 2) DEFAULT 0");
        DB::statement("ALTER TABLE wr_service_contract_product_items MODIFY COLUMN allocated_price DOUBLE(16, 2) DEFAULT 0");
        DB::statement("ALTER TABLE wr_service_contract_extend_product_service_items MODIFY COLUMN allocated_price DOUBLE(16, 2) DEFAULT 0");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {

        });
    }
}
