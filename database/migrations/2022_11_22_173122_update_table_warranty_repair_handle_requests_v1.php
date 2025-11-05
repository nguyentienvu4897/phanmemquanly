<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarrantyRepairHandleRequestsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_repair_handle_requests', function (Blueprint $table) {
            $table->dropColumn('receiver_department_id');
            $table->dropColumn('receiver_department_name');
            $table->dropColumn('receiver_id');
            $table->dropColumn('receiver_name');
            $table->dateTime('approved_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_repair_handle_requests', function (Blueprint $table) {
            $table->dropColumn('approved_time');
        });
    }
}
