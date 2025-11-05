<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExportedQtyToSplitExportRequestRecipes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('split_export_request_product_recipes', function (Blueprint $table) {
            $table->decimal('exported_qty', 12, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('split_export_request_product_recipes', function (Blueprint $table) {
            $table->dropColumn('exported_qty');
        });
    }
}
