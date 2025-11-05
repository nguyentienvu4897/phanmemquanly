<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnOverDue extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->tinyInteger('over_date')->default(0);
        });
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->tinyInteger('over_date')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->dropColumn('over_date');
        });
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->dropColumn('over_date');
        });
    }
}
