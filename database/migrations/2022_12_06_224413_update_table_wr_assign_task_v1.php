<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrAssignTaskV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_tasks', function (Blueprint $table) {
            $table->text('product_export_requests')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_assign_tasks', function (Blueprint $table) {
            $table->dropColumn('product_export_requests');
        });
    }
}
