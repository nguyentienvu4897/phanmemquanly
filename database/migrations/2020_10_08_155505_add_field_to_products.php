<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('customs_name')->nullable();
            $table->string('hs_code')->nullable();
            $table->decimal('import_tax', 6, 2)->nullable();
            $table->decimal('min_buy_qty', 12, 2)->nullable();
            $table->dropForeign(['unit_id']);
            $table->dropColumn('unit_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('customs_name');
            $table->dropColumn('hs_code');
            $table->dropColumn('import_tax');
            $table->dropColumn('min_buy_qty');
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->foreign('unit_id')->references('id')->on('units');
        });
    }
}
