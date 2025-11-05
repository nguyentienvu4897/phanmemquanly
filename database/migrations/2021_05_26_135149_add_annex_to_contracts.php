<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAnnexToContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_contract_id')->nullable();
            $table->foreign('parent_contract_id')->references('id')->on('contracts');
			$table->decimal('contract_value_before_annex', 16, 2)->nullable();
			$table->decimal('contract_value_after_annex', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropforeign(['parent_contract_id']);
			$table->dropColumn('parent_contract_id');
			$table->dropColumn('contract_value_before_annex');
			$table->dropColumn('contract_value_after_annex');
        });
    }
}
