<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeApproverIdColumnToFirmWarrantyRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_warranty_requests', function (Blueprint $table) {
            $table->bigInteger('approver_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_warranty_requests', function (Blueprint $table) {
            $table->bigInteger('approver_id')->nullable(false)->change();
        });
    }
}
