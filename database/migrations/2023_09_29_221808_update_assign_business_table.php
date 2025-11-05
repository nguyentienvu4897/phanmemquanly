<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAssignBusinessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_business', function (Blueprint $table) {
            $table->tinyInteger('type')->after('place_lng')->default(1);
            $table->text('cost_stay_attachments')->after('cost_stay')->nullable();
            $table->decimal('approved_total_cost_trip',16)->after('total_cost_trip')->nullable();
            $table->decimal('approved_total_cost_stay',16)->after('total_cost_stay')->nullable();
            $table->decimal('approved_total_cost_other',16)->after('total_cost_other')->nullable();
            $table->decimal('approved_total_cost_business',16)->after('total_cost_business')->nullable();
            $table->decimal('toll_cost',16)->nullable();
            $table->text('toll_cost_attachments')->after('toll_cost')->nullable();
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
