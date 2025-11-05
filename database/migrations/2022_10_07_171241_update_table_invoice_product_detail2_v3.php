<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoiceProductDetail2V3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice_product_detail2', function (Blueprint $table) {
            $table->tinyInteger('type')->default(1);
            $table->dateTime('date_needed')->nullable();
            $table->text('request_note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice_product_detail2', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('date_needed');
            $table->dropColumn('request_note');
        });
    }
}
