<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertToFirmQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_quotations', function (Blueprint $table) {
            $table->decimal('delivery_cost', 16)->default(0)->nullable()->change();
            $table->decimal('delivery_vat_percent', 5)->default(0)->nullable()->change();
            $table->decimal('delivery_vat', 16)->default(0)->nullable()->change();
            $table->decimal('delivery_after_vat', 16)->default(0)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_quotations', function (Blueprint $table) {
            //
        });
    }
}
