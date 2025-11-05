<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrServiceContractItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_contract_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_contract_id');
            $table->integer('type')->default(0)->comment('0: bảo hanh, 1: sửa chữa bảo dưỡng');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->bigInteger('unit_id');
            $table->integer('root_qty')->default(0);
            $table->integer('qty')->default(0);
            $table->integer('exported_qty')->default(0);
            $table->float('price', 16, 2)->default(0);
            $table->float('price_extra', 16, 2)->default(0)->comment('số tiền gửi giá');
            $table->float('price_after_extra', 16, 2)->default(0);
            $table->float('sale_percent', 16, 2)->default(0);
            $table->float('price_after_discount', 16, 2)->default(0);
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
        Schema::dropIfExists('wr_service_contract_items');
    }
}
