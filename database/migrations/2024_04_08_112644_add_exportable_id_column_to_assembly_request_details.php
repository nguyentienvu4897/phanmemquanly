<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExportableIdColumnToAssemblyRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assembly_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('exportable_id');
            $table->string('exportable_code', 255);
            $table->string('exportable_type', 255);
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
            $table->dropColumn('exportable_id');
            $table->dropColumn('exportable_code');
            $table->dropColumn('exportable_type');
        });
    }
}
