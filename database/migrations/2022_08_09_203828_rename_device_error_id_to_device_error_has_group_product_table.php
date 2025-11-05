<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameDeviceErrorIdToDeviceErrorHasGroupProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('device_error_has_group_product', function (Blueprint $table) {
            $table->renameColumn('device_error_id', 'device_error_group_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('device_error_has_group_product', function (Blueprint $table) {
            $table->renameColumn('device_error_group_id', 'device_error_id');

        });
    }
}
