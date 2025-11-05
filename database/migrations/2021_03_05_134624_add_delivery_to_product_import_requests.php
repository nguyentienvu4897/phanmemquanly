<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryToProductImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->integer('transition_type')->default(1)->nullable();
            $table->decimal('total_km_expected', 12, 2)->nullable();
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
            $table->dropColumn('transition_type');
            $table->dropColumn('total_km_expected');
        });
    }
}
