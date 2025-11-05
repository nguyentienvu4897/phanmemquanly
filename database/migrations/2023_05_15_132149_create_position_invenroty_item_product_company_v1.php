<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePositionInvenrotyItemProductCompanyV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('position_inventory_item_product_companies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('position_inventory_item_product_id');
            $table->unsignedBigInteger('position_inventory_item_id');
            $table->unsignedBigInteger('position_inventory_id');
            $table->unsignedBigInteger('company_id');
            $table->string('company_code')->nullable();
            $table->float('qty')->unsigned()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('position_inventory_item_product_companies');
    }
}
