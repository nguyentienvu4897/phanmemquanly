<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProvinceIdResidenceToEmployeeInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_infos', function (Blueprint $table) {
            $table->integer('province_id_residence')->nullable();
            $table->integer('district_id_residence')->nullable();
            $table->integer('ward_id_residence')->nullable();
            $table->string('hamlet_residence')->nullable();
            $table->integer('province_id_address')->nullable();
            $table->integer('district_id_address')->nullable();
            $table->integer('ward_id_address')->nullable();
            $table->string('hamlet_address')->nullable();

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
            $table->dropColumn('province_id_residence');
            $table->dropColumn('district_id_residence');
            $table->dropColumn('ward_id_residence');
            $table->dropColumn('province_id_address');
            $table->dropColumn('district_id_address');
            $table->dropColumn('ward_id_address');
            $table->dropColumn('hamlet_residence');
            $table->dropColumn('hamlet_address');
        });
    }
}
