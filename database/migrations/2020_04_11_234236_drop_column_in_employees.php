<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnInEmployees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            $table->dropForeign(['bank_province']);
            $table->dropColumn('fullname');
            $table->dropColumn('code');
            $table->dropColumn('image');
            $table->dropColumn('telephone');
            $table->dropColumn('department_id');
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
            $table->dropColumn('bank_province');
            $table->dropColumn('bank_branch');
            $table->dropColumn('insurance_start_date');
            $table->dropColumn('vacation_start_date');
            $table->dropColumn('deposit');
            $table->dropColumn('deposit_per_month');
            $table->dropColumn('keep_degree');
            $table->dropColumn('address');
            $table->dropColumn('description');
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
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
            $table->string('code');
            $table->string('fullname');
            $table->string('image')->nullable();
            $table->string('telephone');
            $table->bigInteger('department_id')->references('id')->on('departments');
            $table->bigInteger('part_id')->nullable()->references('id')->on('parts');
            $table->bigInteger('team_id')->nullable()->references('id')->on('teams');
            $table->string('academic_level');
            $table->bigInteger('major_id')->nullable()->references('id')->on('majors');
            $table->text('permanent_residence')->nullable();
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
            $table->bigInteger('bank_province')->nullable();
            $table->foreign('bank_province')->references('id')->on('provinces');
            $table->string('bank_branch')->nullable();
            $table->date('insurance_start_date')->nullable();
            $table->date('vacation_start_date')->nullable();
            $table->decimal('deposit', 16, 4)->nullable();
            $table->decimal('deposit_per_month', 16, 4)->nullable();
            $table->integer('keep_degree')->nullable();
            $table->string('address')->nullable();
            $table->text('description')->nullable();
        });
    }
}
