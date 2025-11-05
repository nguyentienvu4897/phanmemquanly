<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEnvironmentTaxToOrderImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->decimal('environment_tax', 16, 2)->nullable();
            $table->decimal('vat_percent', 6, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->dropColumn('environment_tax');
            $table->dropColumn('vat_percent');
        });
    }
}
