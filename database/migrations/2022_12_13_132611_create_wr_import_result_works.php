<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrImportResultWorks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_import_result_works', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_import_result_id');
            $table->string('work_name');
            $table->tinyInteger('is_completed')->default(0);
            $table->float('rate_effort')->default(0);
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
        Schema::dropIfExists('wr_import_result_works');
    }
}
