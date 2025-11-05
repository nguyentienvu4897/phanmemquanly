<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAllBarcodesToSummaryAnnexProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('summary_annex_products', function (Blueprint $table) {
            $table->string('all_barcodes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('summary_annex_products', function (Blueprint $table) {
            $table->dropColumn('all_barcodes');
        });
    }
}
