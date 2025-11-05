<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBriefInfosToEmployeeInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        Schema::table('employee_infos', function (Blueprint $table) {
            $table->string('job_application_file')->nullable();
            $table->string('curriculum_vitae_file')->nullable();
            $table->string('birth_certificate_file')->nullable();
            $table->string('health_certification_file')->nullable();
            $table->string('diplomas_file')->nullable();
            $table->string('identity_card_file')->nullable();
            $table->string('registration_book_file')->nullable();
            $table->string('certificate_of_no_criminal_record_file')->nullable();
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
            $table->dropColumn('job_application_file');
            $table->dropColumn('curriculum_vitae_file');
            $table->dropColumn('birth_certificate_file');
            $table->dropColumn('health_certification_file');
            $table->dropColumn('diplomas_file');
            $table->dropColumn('identity_card_file');
            $table->dropColumn('registration_book_file');
            $table->dropColumn('certificate_of_no_criminal_record_file');
        });
    }
}
