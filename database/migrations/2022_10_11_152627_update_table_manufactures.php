<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableManufactures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('manufactures', function (Blueprint $table) {
            $table->float('since_delivery_time')->nullable();
            $table->float('since_approved_time')->nullable();
            $table->float('since_PO_time')->nullable();
            $table->float('since_PI_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('manufactures', function (Blueprint $table) {
            $table->dropColumn('since_delivery_time');
            $table->dropColumn('since_approved_time');
            $table->dropColumn('since_PO_time');
            $table->dropColumn('since_PI_time');
        });
    }
}
