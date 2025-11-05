<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApproverCommentColumnToFirmWarrantyRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_warranty_requests', function (Blueprint $table) {
            $table->text('approver_comment')->after('approved_time')->nullable();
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
            $table->dropColumn('approver_comment');
        });
    }
}
