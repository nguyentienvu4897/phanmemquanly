<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToEmployees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('code');
            $table->bigInteger('part_id')->nullable()->references('id')->on('parts');
            $table->bigInteger('team_id')->nullable()->references('id')->on('teams');
            $table->string('academic_level');
            $table->bigInteger('major_id')->nullable()->references('id')->on('majors');
            $table->bigInteger('permanent_residence')->nullable();
            $table->date('birthday');
            $table->string('id_card');
            $table->date('grant_date');
            $table->string('grant_location');
            $table->string('tax_code')->nullable();
            $table->integer('gender');
            $table->string('marital_status');
            $table->date('enter_date');
            $table->integer('phone_payment_by_company');
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('province')->nullable();
            $table->string('branch')->nullable();
            $table->date('insurance_start_date')->nullable();
            $table->date('vacation_start_date')->nullable();
            $table->decimal('deposit')->nullable();
            $table->decimal('deposit_per_month')->nullable();
            $table->integer('keep_degree')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->dropColumn('part_id');
            $table->dropColumn('team_id');
            $table->dropColumn('academic_level');
            $table->dropColumn('major_id');
            $table->dropColumn('permanent_residence');
            $table->dropColumn('birthday');
            $table->dropColumn('id_card');
            $table->dropColumn('grant_date');
            $table->dropColumn('grant_location');
            $table->dropColumn('tax_code');
            $table->dropColumn('gender');
            $table->dropColumn('marital_status');
            $table->dropColumn('enter_date');
            $table->dropColumn('phone_payment_by_company');
            $table->dropColumn('account_number');
            $table->dropColumn('bank_name');
            $table->dropColumn('province');
            $table->dropColumn('branch');
            $table->dropColumn('insurance_start_date');
            $table->dropColumn('vacation_start_date');
            $table->dropColumn('deposit');
            $table->dropColumn('deposit_per_month');
            $table->dropColumn('keep_degree');
        });
    }
}
