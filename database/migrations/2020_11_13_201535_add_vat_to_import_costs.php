<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVatToImportCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('import_costs', function (Blueprint $table) {
            $table->decimal('value_before_vat', 16, 2)->nullable();
            $table->decimal('vat_percent', 5, 2)->default(0);
            $table->decimal('vat_cost', 16, 2)->default(0);
            $table->text('note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('import_costs', function (Blueprint $table) {
            $table->dropColumn('value_before_vat');
            $table->dropColumn('vat_percent');
            $table->dropColumn('vat_cost');
            $table->dropColumn('note');
        });
    }
}
