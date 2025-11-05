<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountingPrepickCancelDetailCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounting_prepick_cancel_detail_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('accounting_prepick_cancel_detail_id');
            $table->integer('product_id');
            $table->decimal('qty',12,2);
            $table->decimal('cancel_qty',12,2);
            $table->integer('unit_id');
            $table->string('unit_name');
            $table->decimal('unit_coefficient', 12, 2);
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
        Schema::dropIfExists('accounting_prepick_cancel_detail_customers');
    }
}
