<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceExportRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_export_request_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('service_export_request_id');
            $table->unsignedBigInteger('service_contract_item_id');
            $table->unsignedBigInteger('service_id');
            $table->string('service_name');
            $table->string('service_code');
            $table->unsignedBigInteger('service_level_id');
            $table->string('service_level_name');
            $table->decimal('qty', 4)->default(0);
            $table->decimal('price', 16)->default(0);
            $table->decimal('value_discount', 16)->default(0);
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
        Schema::dropIfExists('service_export_request_items');
    }
}
