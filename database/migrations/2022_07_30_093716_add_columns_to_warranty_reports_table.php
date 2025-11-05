<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToWarrantyReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_reports', function (Blueprint $table) {
            $table->dropColumn('description');
            $table->dropColumn('description_problem');
            $table->dropColumn('cause_analysis');
            $table->dropColumn('how_to_fix');
            $table->dropColumn('result');
            $table->dropColumn('to_improve_and_prevent');
            $table->dropColumn('recommendation');
            $table->dropColumn('customer_review');
            $table->dropColumn('execution_time_start');
            $table->dropColumn('execution_time_end');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_reports', function (Blueprint $table) {
            $table->text('description')->nullable();
            $table->text('description_problem')->nullable();
            $table->string('cause_analysis')->nullable();
            $table->string('how_to_fix')->nullable();
            $table->string('result')->nullable();
            $table->string('to_improve_and_prevent')->nullable();
            $table->string('recommendation');
            $table->string('customer_review');
            $table->dateTime('execution_time_start')->nullable();
            $table->dateTime('execution_time_end')->nullable();
        });
    }
}
