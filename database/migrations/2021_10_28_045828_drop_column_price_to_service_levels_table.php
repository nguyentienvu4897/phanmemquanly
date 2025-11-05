<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnPriceToServiceLevelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_levels', function (Blueprint $table) {
            $table->dropColumn('price');
            $table->decimal('cost_price', 16, 2);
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
            $table->decimal('price');
            $table->dropColumn('cost_price');
        });
    }
}
