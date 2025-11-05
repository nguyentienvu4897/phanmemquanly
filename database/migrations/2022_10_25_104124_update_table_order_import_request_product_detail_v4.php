<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderImportRequestProductDetailV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_request_product_details', function (Blueprint $table) {
            $table->bigInteger('order_request2_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable()->change();
            $table->string('request_note')->nullable();
            $table->dateTime('date_needed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_request_product_details', function (Blueprint $table) {
            $table->dropColumn('order_request2_id');
            $table->bigInteger('customer_id')->change();
            $table->dropColumn('request_note');
            $table->dropColumn('date_needed');
        });
    }
}
