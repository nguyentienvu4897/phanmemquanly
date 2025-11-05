<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldSchoolEmployeeInfos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_infos', function (Blueprint $table) {
            $table->text('school')->nullable();
            $table->text('type_of_education')->nullable();
            $table->string('national')->nullable();
            $table->string('religion')->nullable();
            $table->string('social_insurance_code')->nullable();
            $table->longText('working_process')->nullable();
            $table->unsignedBigInteger('position_id')->nullable();
           
        });
        Schema::table('family_members', function (Blueprint $table) {            
            $table->string('relation')->after('birthday')->nullable();
           
           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_infos', function (Blueprint $table) { 
            $table->dropColumn('school');
            $table->dropColumn('type_of_education');
            $table->dropColumn('national');
            $table->dropColumn('religion');
            $table->dropColumn('social_insurance_code');
            $table->dropColumn('working_process');
            $table->dropColumn('position_id');
        });
        Schema::table('family_members', function (Blueprint $table) { 
            $table->dropColumn('relation');
        });
    }
}
