<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrAssignTaskP3WorkV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_task_p3_works', function (Blueprint $table) {
            $table->tinyInteger('is_completed')->default(0);
        });
        Schema::table('wr_assign_task_extend_product_services', function (Blueprint $table) {
            $table->tinyInteger('is_completed')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_assign_task_p3_works', function (Blueprint $table) {
            $table->dropColumn('is_completed');
        });
        Schema::table('wr_assign_task_extend_product_services', function (Blueprint $table) {
            $table->dropColumn('is_completed');
        });
    }
}
