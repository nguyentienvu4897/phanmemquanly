<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderSummaryInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_summary_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('order_summary2_id');
            $table->integer('supplier_id');
            $table->integer('contact_id');
            $table->string('lang');
            $table->tinyInteger('export_type');
            $table->text('note')->nullable();
            $table->text('attachment')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by');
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
        Schema::dropIfExists('order_summary_infos');
    }
}
