<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToBuyContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contracts', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_bank_id')->nullable();
            $table->foreign('supplier_bank_id')->references('id')->on('supplier_banks');
            $table->string('swift_code')->nullable();
            $table->string('bic_code')->nullable();
            $table->string('iban')->nullable();
            $table->string('bank_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contracts', function (Blueprint $table) {
            $table->dropForeign(['supplier_bank_id']);
            $table->dropColumn('supplier_bank_id');
            $table->dropColumn('swift_code');
            $table->dropColumn('bic_code');
            $table->dropColumn('iban');
            $table->dropColumn('bank_address');
        });
    }
}
