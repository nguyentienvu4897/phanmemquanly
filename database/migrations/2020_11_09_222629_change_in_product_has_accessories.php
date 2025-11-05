<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeInProductHasAccessories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_has_accessories', function (Blueprint $table) {
            $table->decimal('qty', 12, 2);
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_has_accessories', function (Blueprint $table) {
            $table->dropColumn('qty');
            $table->dropForeign(['unit_id']);
            $table->dropColumn('unit_id');
        });
    }
}
