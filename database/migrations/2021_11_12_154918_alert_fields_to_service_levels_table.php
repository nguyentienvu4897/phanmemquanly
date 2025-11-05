<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertFieldsToServiceLevelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_levels', function (Blueprint $table) {
            $table->dropColumn('prime_cost');
            $table->dropColumn('recipe_cost');
            $table->dropColumn('cost_price');
            $table->decimal('base_price', 16, 2)->nullable();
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
            $table->dropColumn('base_price');
        });
    }
}
