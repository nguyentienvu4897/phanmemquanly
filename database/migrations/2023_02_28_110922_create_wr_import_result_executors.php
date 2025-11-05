<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrImportResultExecutors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_import_result_executors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_import_result_id');
            $table->bigInteger('employee_id');
            $table->string('employee_code')->nullable();
            $table->string('employee_name')->nullable();
            $table->float('rate_effort')->default(0);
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
        Schema::dropIfExists('wr_import_result_executors');
    }
}
