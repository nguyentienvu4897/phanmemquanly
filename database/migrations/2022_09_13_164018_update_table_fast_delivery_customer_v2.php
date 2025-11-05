<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableFastDeliveryCustomerV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fast_delivery_customers', function (Blueprint $table) {
            $table->renameColumn('attachments', 'attachment');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fast_delivery_customers', function (Blueprint $table) {
            $table->renameColumn('attachment', 'attachments');
        });
    }
}
