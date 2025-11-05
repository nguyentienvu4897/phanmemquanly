<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractProductItemsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE wr_service_contract_product_items MODIFY COLUMN `amount_after_discount` DOUBLE(16,2) DEFAULT 0');
        DB::statement('ALTER TABLE wr_service_contract_extend_product_services MODIFY COLUMN `price_after_extra` DOUBLE(16,2) DEFAULT 0');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
