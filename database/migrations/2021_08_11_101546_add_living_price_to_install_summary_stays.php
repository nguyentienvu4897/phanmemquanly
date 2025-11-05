<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLivingPriceToInstallSummaryStays extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('install_summary_stays', function (Blueprint $table) {
            $table->decimal('living_price', 16, 2)->default(0);
			$table->decimal('total_living_price', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('install_summary_stays', function (Blueprint $table) {
            $table->dropColumn('living_price');
			$table->dropColumn('total_living_price');
        });
    }
}
