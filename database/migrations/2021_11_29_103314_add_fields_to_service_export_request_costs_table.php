<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToServiceExportRequestCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_export_request_costs', function (Blueprint $table) {
            $table->decimal('sale_max_percent', 5)->default(0)->nullable();
            $table->decimal('coefficient_cost_price', 5)->default(0)->nullable();
        });

        Schema::table('service_export_request_items', function (Blueprint $table) {
            $table->decimal('sale_max_percent', 5)->default(0)->nullable();
            $table->decimal('coefficient_cost_price', 5)->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_export_request_costs', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
            $table->dropColumn('coefficient_cost_price');
        });

        Schema::table('service_export_request_items', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
            $table->dropColumn('coefficient_cost_price');
        });
    }
}
