<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('name');
            $table->decimal('value', 16, 4);
            $table->integer('type');
            $table->integer('index');
            $table->string('sum_field')->nullable();
            $table->string('attachment');
            $table->unsignedBigInteger('product_import_request_id')->nullable();
            $table->foreign('product_import_request_id')->references('id')->on('product_import_requests');
            $table->unsignedBigInteger('product_import_id')->nullable();
            $table->foreign('product_import_id')->references('id')->on('product_imports');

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
        Schema::dropIfExists('import_costs');
    }
}
