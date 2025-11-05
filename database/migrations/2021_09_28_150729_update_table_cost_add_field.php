<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableCostAddField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('costs', function (Blueprint $table) {
            $table->tinyInteger('kind_of')->comment('kieu');
            $table->float('rate_value_capital', 12, 2)->comment('% tinh gia von')->nullable();
            $table->tinyInteger('revenue_calculation')->comment('tinh doanh thu')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('costs', function (Blueprint $table) {
            $table->dropColumn('kind_of');
            $table->dropColumn('rate_value_capital');
            $table->dropColumn('revenue_calculation');
        });
    }
}
