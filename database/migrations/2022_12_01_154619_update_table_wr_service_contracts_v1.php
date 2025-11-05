<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->float('warranty_discount', 16, 2)->default(0);
            $table->float('repair_maintain_discount', 16, 2)->default(0);
            $table->float('merchandise_discount', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->dropColumn('warranty_discount');
            $table->dropColumn('repair_maintain_discount');
            $table->dropColumn('merchandise_discount');
        });
    }
}
