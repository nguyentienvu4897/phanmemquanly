<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallSummaryMemberDates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('install_summary_member_dates', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'ismd_ism')->references('id')->on('install_summary_members');

            $table->unsignedBigInteger('install_summary_id');
            $table->foreign('install_summary_id', 'ismd_is')->references('id')->on('install_summaries');

            $table->date('day');
            $table->string('value')->nullable();
            $table->decimal('work_day', 10, 2)->nullable()->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('install_summary_employee_dates');
    }
}
