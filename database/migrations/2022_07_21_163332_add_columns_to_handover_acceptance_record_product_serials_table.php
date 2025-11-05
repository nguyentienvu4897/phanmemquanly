<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToHandoverAcceptanceRecordProductSerialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('handover_acceptance_record_product_serials', function (Blueprint $table) {
            $table->date('handover_date');
            $table->date('guarantee_date_expired')->nullable();
            $table->integer('guarantee_day')->nullable();
            $table->string('note')->nullable();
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
            $table->dropColumn('handover_date');
            $table->dropColumn('guarantee_day');
            $table->dropColumn('note');
            $table->dropColumn('guarantee_date_expired');
        });
    }
}
