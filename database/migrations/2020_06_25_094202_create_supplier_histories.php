<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierHistories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_histories', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('table_name');
            $table->string('column_name');
            $table->string('old_value')->nullable();
            $table->string('new_value')->nullable();
            $table->string('action');

            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->unsignedBigInteger('supplier_version_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('supplier_id')->references('id')->on('suppliers');
            $table->foreign('supplier_version_id')->references('id')->on('supplier_versions');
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
        Schema::dropIfExists('supplier_histories');
    }
}
