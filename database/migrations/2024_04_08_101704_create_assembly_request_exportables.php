<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssemblyRequestExportables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assembly_request_exportables', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('assembly_request_id');
            $table->unsignedBigInteger('exportable_id');
            $table->string('exportable_code', 255);
            $table->string('exportable_type', 255);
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
        Schema::dropIfExists('assembly_request_exportables');
    }
}
