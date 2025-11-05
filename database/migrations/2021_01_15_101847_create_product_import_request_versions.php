<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductImportRequestVersions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_import_request_versions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('product_import_request_id');
            $table->foreign('product_import_request_id', 'pirv_pir')->references('id')->on('product_import_requests');
            $table->unsignedBigInteger('employee_id');
            $table->foreign('employee_id')->references('id')->on('employees');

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
        Schema::dropIfExists('product_import_request_versions');
    }
}
