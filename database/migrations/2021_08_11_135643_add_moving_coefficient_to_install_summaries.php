<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMovingCoefficientToInstallSummaries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('install_summaries', function (Blueprint $table) {
            $table->decimal('moving_coefficient', 10, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('install_summaries', function (Blueprint $table) {
            $table->dropColumn('moving_coefficient');
        });
    }
}
