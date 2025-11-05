<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldAccountedToServiceExportRequestItemCostTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_export_request_items', function (Blueprint $table) {
            $table->boolean('accounted')->default(false);
        });

        Schema::table('service_export_request_costs', function (Blueprint $table) {
            $table->boolean('accounted')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_export_request_items', function (Blueprint $table) {
            $table->dropColumn('accounted');
        });

        Schema::table('service_export_request_costs', function (Blueprint $table) {
            $table->dropColumn('accounted');
        });
    }
}
