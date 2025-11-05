<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldNoteInlandBuyContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_buy_contracts', function (Blueprint $table) {
            $table->integer('signer_id')->nullable()->after('contract_type');
            $table->integer('signer_role_id')->nullable()->after('signer_id');
            $table->text('note')->nullable()->after('signer_role_id');
            $table->date('date')->nullable()->after('note');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_buy_contracts', function (Blueprint $table) {
            $table->dropColumn('signer_id');
            $table->dropColumn('signer_role_id');
            $table->dropColumn('note');
            $table->dropColumn('date');
        });
    }
}
