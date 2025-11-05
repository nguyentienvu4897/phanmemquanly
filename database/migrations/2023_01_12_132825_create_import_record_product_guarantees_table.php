<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportRecordProductGuaranteesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_record_product_guarantees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('import_record_id');
            $table->integer('product_id');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->integer('unit_id');
            $table->string('unit_name');
            $table->integer('model_id');
            $table->string('model_name')->nullable();
            $table->double('price',16,2);
            $table->double('qty',8,2);
            $table->double('amount',16,2);
            $table->double('price_after_discount',16,2);
            $table->double('amount_after_discount',16,2);
            $table->tinyInteger('customs_declaration');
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
        Schema::dropIfExists('import_record_product_guarantees');
    }
}
