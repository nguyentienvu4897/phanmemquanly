<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandFastDeliveries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_fast_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_purchase_invoice_id');
            $table->bigInteger('employee_id');
            $table->string('employee_name')->nullable();
            $table->string('employee_code')->nullable();
            $table->float('amount', 16, 2)->default(0);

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
        Schema::dropIfExists('inland_fast_deliveries');
    }
}
