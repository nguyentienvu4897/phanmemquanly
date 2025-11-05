<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBenefitCoefficientColumnToServiceLevels extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_levels', function (Blueprint $table) {
            $table->decimal('benefit_coefficient', 8, 2);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_levels', function (Blueprint $table) {
            $table->dropColumn('benefit_coefficient');
        });
    }
}
