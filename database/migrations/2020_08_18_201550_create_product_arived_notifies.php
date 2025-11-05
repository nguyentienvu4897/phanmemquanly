<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductArivedNotifies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_arrived_notifies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();

            $table->unsignedBigInteger('buy_contract_id');
            $table->foreign('buy_contract_id')->references('id')->on('buy_contracts');

            $table->unsignedBigInteger('supplier_id');
            $table->foreign('supplier_id')->references('id')->on('suppliers');
            $table->string('supplier_name');

            $table->string('currency')->default('VNĐ');
            $table->string('note')->nullable();

            $table->decimal('total_cost', 16, 4);
            $table->integer('vat_percent');
            $table->decimal('vat_cost', 16, 4);
            $table->decimal('payed_cost', 16, 4);

            $table->integer('status');

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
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
        Schema::dropIfExists('product_arrived_notifies');
    }
}
