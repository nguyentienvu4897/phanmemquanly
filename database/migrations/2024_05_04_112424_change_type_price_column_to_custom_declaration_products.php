<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTypePriceColumnToCustomDeclarationProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('custom_declaration_products', function (Blueprint $table) {
            $table->decimal('price', 16, 4)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('custom_declaration_products', function (Blueprint $table) {
            $table->decimal('price', 16, 2)->change();
        });
    }
}
