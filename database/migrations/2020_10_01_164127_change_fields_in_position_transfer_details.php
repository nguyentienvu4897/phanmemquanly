<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInPositionTransferDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('position_transfer_details', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->change();
            $table->decimal('transfer_qty', 12, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('position_transfer_details', function (Blueprint $table) {
            $table->integer('qty')->change();
            $table->integer('transfer_qty')->change();
        });
    }
}
