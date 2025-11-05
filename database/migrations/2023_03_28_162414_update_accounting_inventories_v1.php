<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAccountingInventoriesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accounting_inventories', function (Blueprint $table) {
            $table->unsignedBigInteger('resulted_by')->nullable();
            $table->dateTime('resulted_time')->nullable();
            $table->tinyInteger('is_resulted')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('accounting_inventories', function (Blueprint $table) {
            $table->dropColumn('resulted_by');
            $table->dropColumn('resulted_time');
            $table->dropColumn('is_resulted');
        });
    }
}
