<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldSeriNo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_request_products', function (Blueprint $table) {
            $table->string('serial_number')->nullable()->after('model_name');
        });
        Schema::table('warranty_work_products', function (Blueprint $table) {
            $table->string('serial_number')->nullable()->after('model_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_request_products', function (Blueprint $table) {
            $table->dropColumn('serial_number');
        });
        Schema::table('warranty_work_products', function (Blueprint $table) {
            $table->dropColumn('serial_number');
        });
    }
}
