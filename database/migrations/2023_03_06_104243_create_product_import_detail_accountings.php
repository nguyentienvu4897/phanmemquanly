<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductImportDetailAccountings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_import_detail_accountings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('product_import_detail_id');
            $table->bigInteger('product_import_id');
            $table->bigInteger('accounting_warehouse_id');
            $table->bigInteger('product_id');
            $table->integer('qty')->default(0);
            $table->float('import_price', 16, 2)->default(0);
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
        Schema::dropIfExists('product_import_detail_accountings');
    }
}
