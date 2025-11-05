<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldQuotationTypeToFirmQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_quotations', function (Blueprint $table) {
            $table->unsignedTinyInteger('quotation_type')->default(1)->after('price_type')->comment('Loại báo giá');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_quotations', function (Blueprint $table) {
            $table->dropColumn('quotation_type');
        });
    }
}
