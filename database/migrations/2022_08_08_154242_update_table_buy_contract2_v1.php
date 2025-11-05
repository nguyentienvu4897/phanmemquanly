<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContract2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract2', function (Blueprint $table) {
            $table->bigInteger('parent_id')->nullable();
            $table->string('parent_code')->nullable();
            $table->integer('type')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract2', function (Blueprint $table) {
            $table->dropColumn('parent_id');
            $table->dropColumn('parent_code');
            $table->dropColumn('type');
        });
    }
}
