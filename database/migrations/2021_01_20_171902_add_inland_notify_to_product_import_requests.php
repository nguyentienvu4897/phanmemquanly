<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInlandNotifyToProductImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('inland_product_arrived_notify_id')->nullable();
            $table->foreign('inland_product_arrived_notify_id', 'pir_ipan')->references('id')->on('inland_product_arrived_notifies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropForeign('pir_ipan');
            $table->dropColumn('inland_product_arrived_notify_id');
        });
    }
}
