<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldRootValueImportCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('import_costs', function (Blueprint $table) {
            $table->float('root_value', 16, 2)->nullable()->default(0);
            $table->float('discount_value', 16, 2)->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropColumn('root_value');
            $table->dropColumn('discount_value');
        });
    }
}
