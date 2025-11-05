<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroup2Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pi_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->tinyInteger('status');
            $table->string('name');
            $table->string('icon')->nullable();
            $table->integer('sort_order')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('position');
            $table->tinyInteger('can_retail');
            $table->integer('barcode_template_type');
            $table->string('warning')->nullable();
            $table->string('user_manual')->nullable();
            $table->string('ingredient')->nullable();
            $table->double('rate_liquidation',8,2)->nullable();
            $table->integer('long_stock_days')->nullable();
            $table->integer('checksheet_id')->nullable();
            $table->decimal('vat_percent',5,2);
            $table->tinyInteger('must_serial');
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
        Schema::dropIfExists('group2');
    }
}
