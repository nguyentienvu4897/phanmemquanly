<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrimeCostColumnToServiceLevelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_levels', function (Blueprint $table) {
            $table->decimal('prime_cost', 16, 2)->nullable();
            $table->decimal('recipe_cost', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_level', function (Blueprint $table) {
            $table->dropColumn('prime_cost');
            $table->dropColumn('recipe_cost');
        });
    }
}
