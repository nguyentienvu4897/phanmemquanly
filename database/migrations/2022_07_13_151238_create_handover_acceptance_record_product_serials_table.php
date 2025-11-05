<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHandoverAcceptanceRecordProductSerialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('handover_acceptance_record_product_serials', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('handover_acceptance_record_product_id');
            $table->foreign('handover_acceptance_record_product_id', 'serial_handover_acceptance_record_product_foreign')->references('id')->on('handover_acceptance_record_products');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
            $table->string('serial');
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
        Schema::dropIfExists('handover_acceptance_record_product_serials');
    }
}
