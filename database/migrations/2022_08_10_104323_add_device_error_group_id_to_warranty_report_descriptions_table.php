<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeviceErrorGroupIdToWarrantyReportDescriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_report_descriptions', function (Blueprint $table) {
            $table->integer('device_error_group_id')->after('device_error_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_report_descriptions', function (Blueprint $table) {
            //
        });
    }
}
