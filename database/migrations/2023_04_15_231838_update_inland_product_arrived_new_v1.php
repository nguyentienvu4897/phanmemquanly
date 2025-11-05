<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateInlandProductArrivedNewV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_product_arrived_news', function (Blueprint $table) {
            $table->tinyInteger('is_import_direct')->default(0);
            $table->unsignedBigInteger('warehouse_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_product_arrived_news', function (Blueprint $table) {
            $table->dropColumn('is_import_direct');
        });
    }
}
