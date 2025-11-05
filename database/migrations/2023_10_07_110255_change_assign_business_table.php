<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeAssignBusinessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_business', function (Blueprint $table) {
            $table->integer('customer_id')->nullable()->change();
            $table->string('customer_name')->nullable()->change();
            $table->string('customer_code')->nullable()->change();
            $table->integer('contract_id')->nullable()->change();
            $table->string('contract_code')->nullable()->change();
            $table->string('contract_type')->nullable()->change();
            $table->string('job_note')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assign_business', function (Blueprint $table) {
            $table->integer('customer_id')->change();
            $table->string('customer_name')->change();
            $table->string('customer_code')->change();
            $table->integer('contract_id')->change();
            $table->string('contract_code')->change();
            $table->string('contract_type')->change();
            $table->string('job_note')->change();
        });
    }
}
