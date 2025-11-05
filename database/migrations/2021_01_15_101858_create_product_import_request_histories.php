<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductImportRequestHistories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_import_request_histories', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('version_id');
            $table->foreign('version_id', 'pirh_pirv')->references('id')->on('product_import_request_versions');
            $table->unsignedBigInteger('product_import_request_id');
            $table->foreign('product_import_request_id', 'pirh_pir')->references('id')->on('product_import_requests');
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
        Schema::dropIfExists('product_import_request_histories');
    }
}
