<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnAssemblyRequestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assembly_request_details', function (Blueprint $table) {
            $table->bigInteger('exportable_id')->nullable()->change();
            $table->string('exportable_code', 255)->nullable()->change();
            $table->string('exportable_type', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assembly_request_details', function (Blueprint $table) {
            $table->bigInteger('exportable_id')->nullable()->change();
            $table->string('exportable_code', 255)->nullable()->change();
            $table->string('exportable_type', 255)->nullable()->change();
        });
    }
}
