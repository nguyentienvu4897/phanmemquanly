<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportRecordProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_record_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('parent_id');
            $table->integer('purchase_invoice_product_id');
            $table->string('pi_number')->nullable();
            $table->dateTime('pi_date')->nullable();
            $table->integer('product_id');
            $table->string('product_name');
            $table->integer('model_id');
            $table->string('model_name')->nullable();
            $table->integer('unit_id');
            $table->string('unit_name');
            $table->integer('brand_id');
            $table->string('brand_name');
            $table->integer('origin_id');
            $table->string('origin_name');
            $table->integer('manufacture_id');
            $table->string('manufacture_name');
            $table->string('all_barcodes')->nullable();
            $table->string('hs_code')->nullable();
            $table->string('product_code');
            $table->decimal('qty',10,2);
            $table->string('note')->nullable();
            $table->integer('type');
            $table->integer('guarantee')->nullable();
            $table->double('annex_qty',8, 2);
            $table->double('available_qty',8, 2);
            $table->double('invoice_qty',8, 2);
            $table->tinyInteger('status');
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
        Schema::dropIfExists('import_record_products');
    }
}
