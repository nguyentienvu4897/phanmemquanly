<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAssignBusinessTableV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_business', function (Blueprint $table) {
            $table->decimal('reality_total_cost_trip', 16)->after('total_cost_trip')->nullable();
            $table->decimal('reality_total_cost_stay', 16)->after('total_cost_stay')->nullable();
            $table->decimal('reality_total_cost_other', 16)->after('total_cost_other')->nullable();
            $table->decimal('reality_total_cost_business', 16)->after('total_cost_business')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
