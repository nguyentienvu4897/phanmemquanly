<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHandoverRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('handover_records', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('approved_time')->nullable();
            $table->smallInteger('status')->unsigned();
            $table->dateTime('start_warranty_date')->nullable();
            $table->string('attachment')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
            $table->timestamps();
        });

        Schema::create('handover_record_warehouse_exports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('handover_record_id');
            $table->foreign('handover_record_id')->references('id')->on('handover_records');

            $table->unsignedBigInteger('warehouse_export_id');
            $table->foreign('warehouse_export_id')->references('id')->on('warehouse_exports');
            $table->timestamps();
        });

        Schema::create('handover_record_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('handover_record_id');
            $table->foreign('handover_record_id')->references('id')->on('handover_records');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');
            $table->string('product_name');

            $table->string('code');

            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands');
            $table->string('brand_name');

            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('model_name');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');
            $table->string('unit_name');

            $table->decimal('qty', 16, 4);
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
        Schema::dropIfExists('handover_records');
        Schema::dropIfExists('handover_record_warehouse_exports');
        Schema::dropIfExists('handover_record_products');
    }
}
