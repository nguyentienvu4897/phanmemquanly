<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->bigInteger('part_id')->nullable()->change();
        });

        Schema::table('service_accounting_costs', function (Blueprint $table) {
            $table->index(['service_accounting_id']);
            $table->index(['cost_id']);
        });

        Schema::table('service_accounting', function (Blueprint $table) {
            $table->index(['contractable_id', 'contractable_type'], 'idx_contractable');
            $table->index(['contractable_id']);
            $table->index(['contractable_type']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            //
        });
    }
}
