<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeSerialToHandoverAcceptanceRecordProductSerialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('handover_acceptance_record_product_serials', function (Blueprint $table) {
            $table->string('serial')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('handover_acceptance_record_product_serials', function (Blueprint $table) {
            $table->string('serial')->change();
        });
    }
}
