<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldTypeToServiceAccountingRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_accounting_requests', function (Blueprint $table) {
            $table->unsignedSmallInteger('type')->after('code')->default(1);
            $table->unsignedBigInteger('service_export_request_id')->nullable()->change();
        });

        Schema::table('service_accounting_request_items', function (Blueprint $table) {
            $table->unsignedBigInteger('service_export_request_item_id')->nullable()->change();
        });

        Schema::table('service_accounting_request_costs', function (Blueprint $table) {
            $table->unsignedBigInteger('service_export_request_cost_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_accounting_requests', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
}
