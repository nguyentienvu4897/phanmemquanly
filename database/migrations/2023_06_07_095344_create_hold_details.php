<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHoldDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hold_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('employee_id');
            $table->foreign('employee_id')->references('id')->on('employees');

            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');

            $table->unsignedBigInteger('import_lot_id');
            $table->foreign('import_lot_id')->references('id')->on('warehouse_import_lots');
            $table->float('qty', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('hold_detail_logs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('hold_detail_id');
            $table->foreign('hold_detail_id')->references('id')->on('hold_details');

            $table->float('qty_before', 12, 2)->default(0)->unsigned();
            $table->float('change', 12, 2)->default(0);
            $table->float('qty_after', 12, 2)->default(0)->unsigned();

            $table->bigInteger('objectable_id');
            $table->string('objectable_type');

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
        Schema::dropIfExists('hold_details');
        Schema::dropIfExists('hold_detail_logs');
    }
}
