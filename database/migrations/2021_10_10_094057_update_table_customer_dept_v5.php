<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableCustomerDeptV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_depts', function (Blueprint $table) {
            $table->integer('type_dept_id')->nullable()->change();
            $table->integer('indenture_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_depts', function (Blueprint $table) {
            $table->integer('type_dept_id');
            $table->integer('indenture_id');
        });
    }
}
