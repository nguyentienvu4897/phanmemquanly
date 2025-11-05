<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnAdditionAccountingRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('addition_accounting_requests', function (Blueprint $table) {
            $table->bigInteger('inventory_discrepancy_handling_import_id')->nullable();
            $table->string('inventory_discrepancy_handling_import_code')->nullable();
            $table->string('currency')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('addition_accounting_requests', function (Blueprint $table) {
            $table->dropColumn('inventory_discrepancy_handling_import_id');
            $table->dropColumn('inventory_discrepancy_handling_import_code');
            $table->dropColumn('currency');
        });
    }
}
