<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehouseImportRequestHistories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_import_request_histories', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('version_id');
            $table->foreign('version_id', 'wirh_pirv')->references('id')->on('warehouse_import_request_versions');
            $table->unsignedBigInteger('warehouse_import_request_id');
            $table->foreign('warehouse_import_request_id', 'wirh_pir')->references('id')->on('warehouse_import_requests');
            $table->string('column_name');
            $table->string('old_value')->nullable();
            $table->string('new_value')->nullable();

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
        Schema::dropIfExists('warehouse_import_request_histories');
    }
}
