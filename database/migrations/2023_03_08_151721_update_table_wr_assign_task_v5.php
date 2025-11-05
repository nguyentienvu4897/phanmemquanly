<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrAssignTaskV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_tasks', function (Blueprint $table) {
            $table->bigInteger('parent_id')->after('id')->nullable();
            $table->float('work_price', 16, 2)->nullable();
            $table->bigInteger('performent_work')->nullable();
        });

        Schema::table('wr_assign_task_product_services', function (Blueprint $table) {
            $table->float('payed_price', 16, 2)->default(0);
            $table->float('outsourcing_price', 16, 2)->default(0);
            $table->float('cost_price', 16, 2)->default(0);
            $table->float('sell_price', 16, 2)->default(0);
            $table->string('note_import_result')->nullable();
        });

        Schema::table('wr_assign_task_product_items', function (Blueprint $table) {
            $table->string('note_import_result')->nullable();
            $table->integer('delivery_customer_qty')->default(0);
        });

        Schema::table('wr_assign_task_extend_product_services', function (Blueprint $table) {
            $table->string('note_import_result')->nullable();
            $table->string('note_approve_result')->nullable();
        });

        Schema::table('wr_assign_task_extend_product_service_items', function (Blueprint $table) {
            $table->integer('delivery_customer_qty')->default(0);
        });

        Schema::table('wr_assign_task_merchandises', function (Blueprint $table) {
            $table->integer('export_warehouse_qty')->default(0);
            $table->integer('delivery_staff_qty')->default(0);
            $table->integer('delivery_customer_qty')->default(0);
            $table->integer('staff_reimport_qty')->default(0);
            $table->integer('department_reimport_qty')->default(0);
        });

        Schema::table('wr_assign_task_executors', function (Blueprint $table) {
            $table->float('real_work', 16, 2)->default(0);
            $table->float('real_work_exchange', 16, 2)->default(0);
            $table->float('rate_benefit', 16, 2)->default(0);
            $table->float('real_work_income', 16, 2)->default(0);
            $table->float('work_money_p3', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('wr_assign_tasks', function (Blueprint $table) {
        //     $table->dropColumn('parent_id');
        // });
    }
}
