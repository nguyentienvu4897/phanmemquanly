<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBaseCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('model_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('model_id');
            $table->string('model_type');
            $table->unsignedBigInteger('cost_id');
            $table->foreign('cost_id')->references('id')->on('costs');
            $table->string('name');
            $table->decimal('value_before_vat', 16, 4);
            $table->decimal('vat_percent', 5, 2)->default(0);
            $table->decimal('vat_cost', 16, 4)->default(0);
            $table->decimal('value', 16, 4);
            $table->string('note')->nullable();
            $table->string('custom_field')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id')->references('id')->on('suppliers');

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
        Schema::dropIfExists('model_costs');
    }
}
