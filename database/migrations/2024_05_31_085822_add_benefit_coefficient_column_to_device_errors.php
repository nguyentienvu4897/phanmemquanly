<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBenefitCoefficientColumnToDeviceErrors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('device_errors', function (Blueprint $table) {
            $table->decimal('benefit_coefficient', 8, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('device_errors', function (Blueprint $table) {
            $table->dropColumn('benefit_coefficient');
        });
    }
}
