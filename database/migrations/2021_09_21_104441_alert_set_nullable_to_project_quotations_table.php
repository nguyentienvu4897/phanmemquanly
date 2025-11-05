<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertSetNullableToProjectQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->change();
            $table->string('customer_name')->nullable()->change();
            $table->integer('customer_type')->nullable()->change();
            $table->unsignedBigInteger('delivery_place_id')->nullable()->change();
            $table->unsignedBigInteger('delivery_ward')->nullable()->change();
            $table->string('delivery_place')->nullable()->change();
            $table->unsignedBigInteger('approver_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            //
        });
    }
}
