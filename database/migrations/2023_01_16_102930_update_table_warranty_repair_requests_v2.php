<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarrantyRepairRequestsV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_repair_requests', function (Blueprint $table) {
            $table->dropColumn('receiver_department_id');
            $table->dropColumn('receiver_department_name');
            $table->dropColumn('receiver_id');
            $table->dropColumn('receiver_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_repair_requests', function (Blueprint $table) {
            $table->bigInteger('receiver_department_id');
            $table->string('receiver_department_name');
            $table->bigInteger('receiver_id');
            $table->string('receiver_name');
        });
    }
}
