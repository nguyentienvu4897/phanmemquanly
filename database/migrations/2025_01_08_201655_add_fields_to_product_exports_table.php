<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProductExportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->text('attachments')->nullable();
            $table->bigInteger('account_has')->nullable();
            $table->bigInteger('account_debt')->nullable();
            $table->integer('work')->nullable();
            $table->integer('cost_debt_id')->nullable();
            $table->dateTime('accounting_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropColumn([
                'attachments',
                'account_has',
                'account_debt',
                'work',
                'cost_debt_id',
                'accounting_date'
            ]);
        });
    }
}
