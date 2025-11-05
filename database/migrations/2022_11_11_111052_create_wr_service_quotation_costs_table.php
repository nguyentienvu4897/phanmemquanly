<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrServiceQuotationCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_quotation_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_quotation_id');

            $table->bigInteger('cost_id');
            $table->decimal('price', 16, 2)->default(0);
            $table->decimal('warranty_price', 16, 2)->default(0);
            $table->decimal('free_price', 16, 2)->default(0);
            $table->decimal('not_free_price', 16, 2)->default(0);
            $table->decimal('repair_price', 16, 2)->default(0);
            $table->decimal('total_price', 16, 2)->default(0);

            $table->string('note')->nullable();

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
        Schema::dropIfExists('wr_service_quotation_costs');
    }
}
