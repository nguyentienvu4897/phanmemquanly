<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiffToDeliveryTrips extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_trips', function (Blueprint $table) {
            $table->decimal('diff_cost', 16, 2)->default(0);
            $table->string('diff_note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_trips', function (Blueprint $table) {
            $table->dropColumn('diff_cost');
            $table->dropColumn('diff_note');
        });
    }
}
