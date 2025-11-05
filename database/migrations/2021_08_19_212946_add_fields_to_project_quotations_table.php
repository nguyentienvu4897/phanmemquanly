<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProjectQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            $table->string('approved_comment')->nullable()->after('approved_time');
            $table->dateTime('valid_date')->nullable()->after('approved_comment');
            $table->unsignedBigInteger('valid_approver_id')->nullable()->after('valid_date');
            $table->foreign('valid_approver_id')->references('id')->on('employees');
            $table->string('valid_comment')->nullable()->after('valid_approver_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            $table->dropColumn('approved_comment');
            $table->dropColumn('valid_date');
            $table->dropColumn('valid_comment');
            $table->dropForeign(['valid_approver_id']);
            $table->dropColumn('valid_approver_id');
        });
    }
}
