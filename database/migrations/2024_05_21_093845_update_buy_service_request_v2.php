<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBuyServiceRequestV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_service_requests', function (Blueprint $table) {
            // $table->bigInteger('department_approver_id')->nullable()->change();
            if (Schema::hasColumn('buy_service_requests', 'department_approve_id')) {
                $table->renameColumn('department_approve_id', 'department_approver_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_service_requests', function (Blueprint $table) {
            //
        });
    }
}
